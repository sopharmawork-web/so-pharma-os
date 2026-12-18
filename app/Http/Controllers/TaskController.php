<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Task;
use App\Domain\Tasks\TaskStatus;
use App\Policies\TaskPolicy;
use App\Services\TaskTransitionService;
class TaskController {
 public function index(Request $r){
 $u=$r->user();abort_unless($u->active,403);
 $q=Task::query();
 if($u->role!=='ceo') $q->where(function($q)use($u){$q->where('assignee_id',$u->id)->orWhere('reviewer_id',$u->id);if($u->role==='manager')$q->orWhere('department_id',$u->department_id);});
 $admin=$u->role==='ceo';
 return view('tasks',['tasks'=>$q->latest()->paginate(30),'admin'=>$admin,'departments'=>$admin?DB::table('departments')->where('active',true)->get():collect(),'users'=>$admin?DB::table('users')->where('active',true)->select('id','name')->get():collect(),'clients'=>$admin?DB::table('clients')->where('active',true)->get():collect(),'policy'=>new TaskPolicy]);
 }
 public function store(Request $r){
 $u=$r->user();abort_unless($u->active && $u->role==='ceo',403);
 $d=$r->validate(['title'=>'required|string|max:255','description'=>'nullable|string|max:10000','department_id'=>['required',Rule::exists('departments','id')->where('active',true)],'assignee_id'=>['required',Rule::exists('users','id')->where('active',true)],'reviewer_id'=>['required','different:assignee_id',Rule::exists('users','id')->where('active',true)],'client_id'=>['nullable',Rule::exists('clients','id')->where('active',true)->where('department_id',$r->input('department_id'))],'priority'=>['required',Rule::in(['low','normal','high','urgent'])],'due_at'=>'required|date']);
 $d['due_at']=\Carbon\Carbon::parse($d['due_at'],'Africa/Cairo')->utc()->format('Y-m-d H:i:s');
 DB::table('tasks')->insert($d+['created_by'=>$u->id,'status'=>'draft','created_at'=>now(),'updated_at'=>now()]);return back();
 }
 public function transition(Request $r,int $task,TaskTransitionService $service){
 $d=$r->validate(['status'=>['required',Rule::enum(TaskStatus::class)],'reason'=>'nullable|string|max:2000|required_if:status,returned,cancelled']);
 $service->execute($r->user(),$task,TaskStatus::from($d['status']),$d['reason']??null);return back();
 }
}
