<?php
namespace App\Services;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
final class RecurringTaskService {
 public function run():int{
 $now=Carbon::now('Africa/Cairo');if(in_array($now->dayOfWeek,[5,6],true))return 0;$date=$now->toDateString();$count=0;
 DB::table('recurring_tasks')->where('active',true)->chunkById(100,function($rows)use($now,$date,&$count){foreach($rows as $row)DB::transaction(function()use($row,$now,$date,&$count){
 $r=DB::table('recurring_tasks')->lockForUpdate()->find($row->id);if(!$r||!$r->active||$now->format('H:i:s')<$r->start_time)return;
 if($r->frequency==='weekly'&&$now->dayOfWeek!=$r->day)return;
 if($r->frequency==='monthly'){ $scheduled=$now->copy()->startOfMonth()->addDays($r->day-1);while(in_array($scheduled->dayOfWeek,[5,6],true))$scheduled->addDay();if($scheduled->toDateString()!==$date)return;}
 if(DB::table('recurring_occurrences')->where('recurring_task_id',$r->id)->where('local_date',$date)->exists())return;
 if(!DB::table('departments')->where('id',$r->department_id)->where('active',true)->exists()||DB::table('users')->whereIn('id',[$r->assignee_id,$r->reviewer_id])->where('active',true)->count()!==2||!DB::table('users')->where('id',$r->created_by)->where('active',true)->where('role','ceo')->exists())return;
 $id=DB::table('tasks')->insertGetId(['title'=>$r->title,'department_id'=>$r->department_id,'assignee_id'=>$r->assignee_id,'reviewer_id'=>$r->reviewer_id,'created_by'=>$r->created_by,'status'=>'assigned','priority'=>'normal','due_at'=>Carbon::parse($date.' '.$r->due_time,'Africa/Cairo')->utc(),'created_at'=>now(),'updated_at'=>now()]);
 DB::table('recurring_occurrences')->insert(['recurring_task_id'=>$r->id,'local_date'=>$date,'task_id'=>$id]);DB::table('task_events')->insert(['task_id'=>$id,'actor_id'=>$r->created_by,'from_status'=>'draft','to_status'=>'assigned','reason'=>'توليد دوري آلي','created_at'=>now()]);(new EmployeeNotificationService)->task($r->assignee_id,$id,'مهمة دورية جديدة: '.mb_substr($r->title,0,200));$count++;
 });});return $count;
 }
}
