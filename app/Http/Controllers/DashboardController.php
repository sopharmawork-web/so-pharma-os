<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Task;
class DashboardController {
 public function __invoke(Request $r){
 $u=$r->user();abort_unless($u->active,403);
 $q=Task::query();
 if($u->role!=='ceo')$q->where(function($q)use($u){$q->where('assignee_id',$u->id)->orWhere('reviewer_id',$u->id);if($u->role==='manager' && $u->department_id!==null)$q->orWhere('department_id',$u->department_id);});
 $open=['draft','assigned','in_progress','submitted','returned'];
 $metrics=['total'=>(clone $q)->count(),'open'=>(clone $q)->whereIn('status',$open)->count(),'overdue'=>(clone $q)->whereIn('status',$open)->where('due_at','<',now())->count(),'review'=>(clone $q)->where('status','submitted')->count(),'closed'=>(clone $q)->where('status','closed')->count()];
 $late=(clone $q)->whereIn('status',$open)->where('due_at','<',now())->orderBy('due_at')->limit(10)->get();
 $departments=$u->role==='ceo'?DB::table('departments')->leftJoin('tasks','departments.id','=','tasks.department_id')->select('departments.id','departments.name_ar')->selectRaw("COUNT(tasks.id) as total, SUM(CASE WHEN tasks.status = 'closed' THEN 1 ELSE 0 END) as closed")->groupBy('departments.id','departments.name_ar')->get():collect();
 $executive=null;$unread=DB::table('employee_notifications')->where('user_id',$u->id)->whereNull('read_at')->count();
 if($u->role==='ceo'){
 $blocked=DB::table('tasks')->whereIn('status',$open)->whereExists(function($s){$s->selectRaw('1')->from('task_dependencies')->join('tasks as prerequisite','prerequisite.id','=','task_dependencies.prerequisite_id')->whereColumn('task_dependencies.task_id','tasks.id')->whereNotIn('prerequisite.status',['approved','closed']);});
 $projects=DB::table('projects')->where('status','active');
 $pending=DB::table('approval_gates')->join('tasks','tasks.id','=','approval_gates.task_id')->whereNull('approval_gates.approved_at')->where('tasks.status','submitted');
 $executive=['projects'=>(clone $projects)->count(),'late_projects'=>(clone $projects)->where('due_date','<',now('Africa/Cairo')->toDateString())->count(),'blocked'=>$blocked->count(),'approvals'=>(clone $pending)->count(),'clients'=>DB::table('clients')->where('active',true)->count(),'employees'=>DB::table('employees')->join('users','users.id','=','employees.user_id')->where('users.active',true)->count(),'decisions'=>(clone $pending)->join('users','users.id','=','approval_gates.approver_id')->select('tasks.title','approval_gates.kind','users.name')->orderBy('approval_gates.id')->limit(10)->get(),'delayed'=>(clone $projects)->join('clients','clients.id','=','projects.client_id')->where('projects.due_date','<',now('Africa/Cairo')->toDateString())->select('projects.title','projects.due_date','clients.name')->orderBy('projects.due_date')->limit(10)->get()];
 $departments=DB::table('departments')->leftJoin('tasks','departments.id','=','tasks.department_id')->select('departments.id','departments.name_ar')->selectRaw("COUNT(tasks.id) as total, SUM(CASE WHEN tasks.status IN ('approved','closed') THEN 1 ELSE 0 END) as closed, SUM(CASE WHEN tasks.status IN ('draft','assigned','in_progress','submitted','returned') AND tasks.due_at < ? THEN 1 ELSE 0 END) as overdue, SUM(CASE WHEN tasks.status='submitted' THEN 1 ELSE 0 END) as review",[now()])->groupBy('departments.id','departments.name_ar')->get();
 }
 $personal=Task::query()->where('assignee_id',$u->id);
 $start=now('Africa/Cairo')->startOfDay()->utc();$end=now('Africa/Cairo')->addDay()->startOfDay()->utc();
 $today=(clone $personal)->whereIn('status',$open)->where('due_at','>=',$start)->where('due_at','<',$end)->orderBy('due_at')->get();
 $personalMetrics=['open'=>(clone $personal)->whereIn('status',$open)->count(),'today'=>$today->count(),'overdue'=>(clone $personal)->whereIn('status',$open)->where('due_at','<',now())->count(),'closed'=>(clone $personal)->where('status','closed')->count()];
 $team=collect();
 if($u->role==='manager' && $u->department_id!==null){
 $team=DB::table('users')->leftJoin('tasks',function($j)use($u){$j->on('tasks.assignee_id','=','users.id')->where('tasks.department_id',$u->department_id);})->where('users.department_id',$u->department_id)->where('users.active',true)->select('users.id','users.name')->selectRaw("COUNT(tasks.id) as total, SUM(CASE WHEN tasks.status IN ('approved','closed') THEN 1 ELSE 0 END) as completed, SUM(CASE WHEN tasks.status IN ('draft','assigned','in_progress','submitted','returned') AND tasks.due_at < ? THEN 1 ELSE 0 END) as overdue",[now()])->groupBy('users.id','users.name')->orderBy('users.name')->get();
 }
 $recentNotifications=DB::table('employee_notifications')->where('user_id',$u->id)->orderByDesc('id')->limit(5)->get();
 return view('dashboard',compact('metrics','late','departments','executive','unread','today','personalMetrics','team','recentNotifications'));
 }
}
