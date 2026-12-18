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
 return view('dashboard',compact('metrics','late','departments'));
 }
}
