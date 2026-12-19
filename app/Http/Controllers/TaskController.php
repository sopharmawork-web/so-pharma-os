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
 if($u->role!=='ceo') $q->where(function($q)use($u){$q->where('assignee_id',$u->id)->orWhere('reviewer_id',$u->id);if($u->role==='manager' && $u->department_id!==null)$q->orWhere('department_id',$u->department_id);});
 $filters=$r->validate(['search'=>'nullable|string|max:100','status'=>['nullable',Rule::enum(TaskStatus::class)],'priority'=>['nullable',Rule::in(['low','normal','high','urgent'])],'assignee'=>'nullable|integer|min:1','late'=>'nullable|in:1','view'=>'nullable|in:list,board']);
 if(!empty($filters['search']))$q->where('title','like','%'.$filters['search'].'%');
 foreach(['status'=>'status','priority'=>'priority','assignee'=>'assignee_id'] as $key=>$column)if(!empty($filters[$key]))$q->where($column,$filters[$key]);
 if(!empty($filters['late']))$q->whereNotIn('status',['approved','closed','cancelled'])->where('due_at','<',now());
 $admin=$u->role==='ceo'||($u->role==='manager' && $u->department_id!==null);
 $scope=fn($q)=>$u->role==='ceo'?$q:$q->where('department_id',$u->department_id);
 return view('tasks',['tasks'=>$q->orderByRaw("CASE WHEN status IN ('closed','cancelled','approved') THEN 1 ELSE 0 END")->orderByRaw("CASE priority WHEN 'urgent' THEN 0 WHEN 'high' THEN 1 WHEN 'normal' THEN 2 ELSE 3 END")->orderBy('due_at')->orderBy('id')->paginate(30)->withQueryString(),'filters'=>$filters,'admin'=>$admin,'departments'=>$admin?DB::table('departments')->where('active',true)->when($u->role!=='ceo',fn($q)=>$q->where('id',$u->department_id))->get():collect(),'users'=>$admin?$scope(DB::table('users')->where('active',true))->select('id','name')->get():collect(),'clients'=>$admin?$scope(DB::table('clients')->where('active',true))->get():collect(),'policy'=>new TaskPolicy]);
 }
 public function store(Request $r){
 $u=$r->user();abort_unless($u->active && in_array($u->role,['ceo','manager'],true),403);
 $d=$r->validate(['title'=>'required|string|max:255','description'=>'nullable|string|max:10000','department_id'=>['required',Rule::exists('departments','id')->where('active',true)],'assignee_id'=>['required',Rule::exists('users','id')->where('active',true)],'reviewer_id'=>['required','different:assignee_id',Rule::exists('users','id')->where('active',true)],'client_id'=>['nullable',Rule::exists('clients','id')->where('active',true)->where('department_id',$r->input('department_id'))],'priority'=>['required',Rule::in(['low','normal','high','urgent'])],'due_at'=>'required|date']);
 abort_unless((new TaskPolicy)->manage($u,(int)$d['department_id']),403);
 if($u->role!=='ceo')abort_unless(DB::table('users')->whereIn('id',[$d['assignee_id'],$d['reviewer_id']])->where('department_id',$u->department_id)->where('active',true)->count()===2,403);
 $d['due_at']=\Carbon\Carbon::parse($d['due_at'],'Africa/Cairo')->utc()->format('Y-m-d H:i:s');
 DB::table('tasks')->insert($d+['created_by'=>$u->id,'status'=>'draft','created_at'=>now(),'updated_at'=>now()]);return back();
 }
 public function transition(Request $r,int $task,TaskTransitionService $service){
 $d=$r->validate(['status'=>['required',Rule::enum(TaskStatus::class)],'reason'=>'nullable|string|max:2000|required_if:status,returned,cancelled,submitted']);
 $service->execute($r->user(),$task,TaskStatus::from($d['status']),$d['reason']??null);return back();
 }
}
