<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\CarbonImmutable;
use App\Domain\Performance\KpiScore;
class PerformanceController {
 public function __invoke(Request $r){
 $u=$r->user();abort_unless($u->active && $u->role==='ceo',403);
 $d=$r->validate(['month'=>'nullable|date_format:Y-m']);
 $month=$d['month']??now('Africa/Cairo')->format('Y-m');
 $start=CarbonImmutable::createFromFormat('!Y-m',$month,'Africa/Cairo')->startOfMonth();
 $end=$start->addMonth();$cutoff=$end->utc()->min(CarbonImmutable::now('UTC'));
 $rows=DB::table('users')->join('employees','employees.user_id','=','users.id')->select('users.id','users.name','employees.job_title','employees.id as employee_id','users.department_id')->orderBy('users.name')->get()->map(function($e)use($start,$cutoff){
 $q=DB::table('tasks')->where('assignee_id',$e->id)->where('due_at','>=',$start->utc())->where('due_at','<',$cutoff)->where('status','!=','cancelled');
 $e->due=(clone $q)->count();
 $e->on_time=(clone $q)->whereNotNull('approved_at')->where('approved_at','<',$cutoff)->whereColumn('approved_at','<=','due_at')->count();
 $e->timeliness=KpiScore::percentage($e->on_time,$e->due);
 $targets=DB::table('kpi_targets')->join('kpi_definitions','kpi_definitions.id','=','kpi_targets.kpi_definition_id')->where('employee_id',$e->employee_id)->where('period_start',$start->toDateString())->select('kpi_targets.id','kpi_targets.target','kpi_definitions.category')->get();
 $e->scores=['timeliness'=>$e->timeliness];
 foreach(['quality','targets','process','collaboration'] as $category){
 $items=$targets->where('category',$category)->map(function($t){return ['target'=>(float)$t->target,'actual'=>DB::table('kpi_measurements')->where('kpi_target_id',$t->id)->whereNotNull('approved_at')->orderByDesc('id')->value('actual')];})->values()->all();
 $e->scores[$category]=\App\Domain\Performance\CategoryScore::calculate($items);
 }
 $e->overall=KpiScore::overall($e->scores);
 return $e;
 });
 $departments=DB::table('departments')->where('active',true)->get()->map(function($d)use($rows){$members=$rows->where('department_id',$d->id);$complete=$members->filter(fn($e)=>$e->overall!==null);$d->total=$members->count();$d->complete=$complete->count();$d->average=$d->complete?round($complete->avg('overall'),2):null;return $d;});
 return view('performance',compact('rows','month','departments'));
 }
}
