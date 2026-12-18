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
 $rows=DB::table('users')->join('employees','employees.user_id','=','users.id')->select('users.id','users.name','employees.job_title')->orderBy('users.name')->get()->map(function($e)use($start,$cutoff){
 $q=DB::table('tasks')->where('assignee_id',$e->id)->where('due_at','>=',$start->utc())->where('due_at','<',$cutoff)->where('status','!=','cancelled');
 $e->due=(clone $q)->count();
 $e->on_time=(clone $q)->whereNotNull('approved_at')->whereColumn('approved_at','<=','due_at')->count();
 $e->timeliness=KpiScore::percentage($e->on_time,$e->due);
 return $e;
 });
 return view('performance',compact('rows','month'));
 }
}
