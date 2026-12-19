<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
final class AutomationEngine {
 public const DEFAULTS=['reminder'=>24,'overdue'=>0,'escalation'=>24];
 public function run():int {
 $local=Carbon::now('Africa/Cairo');if(in_array($local->dayOfWeek,[5,6],true)||$local->hour<8||$local->hour>=16)return 0;
 $now=$local->copy()->utc();$count=0;
 $settings=DB::table('automation_settings')->pluck('value','key');
 foreach(self::DEFAULTS as $event=>$default){
 if(!(int)($settings[$event.'_enabled']??0))continue;
 $hours=(int)($settings[$event.'_hours']??$default);
 $q=DB::table('tasks')->whereIn('status',['assigned','in_progress','returned','submitted'])->whereNotNull('due_at');
 if($event==='reminder')$q->where('due_at','>',$now)->where('due_at','<=',$now->copy()->addHours($hours));
 else $q->where('due_at','<=',$now->copy()->subHours($hours));
 $q->chunkById(100,function($tasks)use($event,$now,$hours,&$count){foreach($tasks as $task)DB::transaction(function()use($task,$event,$now,$hours,&$count){
 $t=DB::table('tasks')->lockForUpdate()->find($task->id);
 if(!$t||!$t->due_at||!in_array($t->status,['assigned','in_progress','returned','submitted'],true))return;
 $due=Carbon::parse($t->due_at,'UTC');
 if($event==='reminder'?($due->lte($now)||$due->gt($now->copy()->addHours($hours))):$due->gt($now->copy()->subHours($hours)))return;
 if(DB::table('task_dependencies')->join('tasks','tasks.id','=','task_dependencies.prerequisite_id')->where('task_dependencies.task_id',$t->id)->whereNotIn('tasks.status',['approved','closed'])->exists())return;
 $recipient=$t->status==='submitted'?$t->reviewer_id:$t->assignee_id;
 if($event==='escalation'){$recipient=DB::table('employees')->where('user_id',$recipient)->value('manager_id');if(!$recipient||!DB::table('users')->where('id',$recipient)->where('active',true)->exists())$recipient=DB::table('users')->where('role','ceo')->where('active',true)->orderBy('id')->value('id');}
 if(!$recipient||!DB::table('users')->where('id',$recipient)->where('active',true)->exists())return;
 if(DB::table('automation_events')->insertOrIgnore(['task_id'=>$t->id,'user_id'=>$recipient,'event'=>$event,'due_at'=>$t->due_at,'created_at'=>now()])){
 $label=['reminder'=>'اقتراب الموعد','overdue'=>'تأخر المهمة','escalation'=>'تصعيد تأخر المهمة'][$event];(new EmployeeNotificationService)->task($recipient,$t->id,$label.': '.mb_substr($t->title,0,200));$count++;}
 });});
 }return $count;
 }
}
