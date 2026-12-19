<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Domain\Workflows\WorkflowTemplates;
final class ProjectController {
 public function index(Request $r){
 $u=$r->user();abort_unless($u->active,403);
 $q=DB::table('projects')->join('clients','clients.id','=','projects.client_id')->select('projects.*','clients.name as client_name')->selectSub(DB::table('tasks')->selectRaw('count(*)')->whereColumn('tasks.project_id','projects.id'),'task_count')->selectSub(DB::table('tasks')->selectRaw('count(*)')->whereColumn('tasks.project_id','projects.id')->whereIn('status',['approved','closed']),'completed_count');
 if($u->role!=='ceo')$q->where(function($q)use($u){$q->where('projects.owner_id',$u->id)->orWhereExists(function($s)use($u){$s->selectRaw('1')->from('tasks')->whereColumn('tasks.project_id','projects.id')->where(fn($s)=>$s->where('assignee_id',$u->id)->orWhere('reviewer_id',$u->id));});if($u->role==='manager'&&$u->department_id!==null)$q->orWhere('projects.department_id',$u->department_id);});
 return view('projects',['projects'=>$q->orderByDesc('projects.id')->paginate(30),'admin'=>$u->role==='ceo','clients'=>$u->role==='ceo'?DB::table('clients')->where('active',true)->get():collect(),'users'=>$u->role==='ceo'?DB::table('users')->where('active',true)->get():collect()]);
 }
 public function generate(Request $r,int $project,\App\Services\ProjectWorkflowService $service){
 abort_unless($r->user()->active&&$r->user()->role==='ceo',403);
 $d=$r->validate(['steps'=>'required|array|max:30','steps.*.assignee_id'=>'required|integer','steps.*.reviewer_id'=>'required|integer','steps.*.due_at'=>'required|date_format:Y-m-d\TH:i']);
 $service->generate($r->user(),$project,$d['steps']);return back();
 }
 public function close(Request $r,int $project,\App\Services\ProjectClosureService $service){
 $d=$r->validate(['evidence'=>'required|string|max:4000']);$service->close($r->user(),$project,$d['evidence']);return back();
 }
 public function store(Request $r){
 $u=$r->user();abort_unless($u->active&&$u->role==='ceo',403);
 $d=$r->validate(['title'=>'required|string|max:255','client_id'=>['required',Rule::exists('clients','id')->where('active',true)],'owner_id'=>['required',Rule::exists('users','id')->where('active',true)],'workflow_type'=>['required',Rule::in(array_keys(WorkflowTemplates::TEMPLATES))],'due_date'=>'nullable|date_format:Y-m-d']);
 $client=DB::table('clients')->find($d['client_id']);DB::table('projects')->insert($d+['department_id'=>$client->department_id,'workflow_version_id'=>(new \App\Services\WorkflowCatalog)->latest($d['workflow_type'])->id??null,'status'=>'active','created_at'=>now(),'updated_at'=>now()]);return back();
 }
}
