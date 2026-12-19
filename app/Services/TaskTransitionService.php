<?php
namespace App\Services;
use App\Models\{User,Task};
use App\Policies\TaskPolicy;
use App\Domain\Tasks\TaskStatus as S;
use Illuminate\Support\Facades\DB;
use Illuminate\Auth\Access\AuthorizationException;
use InvalidArgumentException;
class TaskTransitionService {
 public function execute(User $actor,int $taskId,S $next,?string $reason=null): Task {
 return DB::transaction(function() use($actor,$taskId,$next,$reason){
 $actor=User::query()->findOrFail($actor->id);
 $task=Task::query()->lockForUpdate()->findOrFail($taskId);
 if(!(new TaskPolicy)->transition($actor,$task,$next)) throw new AuthorizationException();
 if(in_array($next,[S::Returned,S::Cancelled,S::Submitted],true) && trim($reason??'')==='') throw \Illuminate\Validation\ValidationException::withMessages(['reason'=>'يجب إدخال السبب أو دليل الإنجاز']);
 if(in_array($next,[S::InProgress,S::Submitted,S::Approved],true) && DB::table('task_dependencies')->join('tasks','tasks.id','=','task_dependencies.prerequisite_id')->where('task_dependencies.task_id',$task->id)->whereNotIn('tasks.status',['approved','closed'])->exists())throw \Illuminate\Validation\ValidationException::withMessages(['status'=>'يجب اعتماد المهام السابقة أولاً']);
 if($next===S::Approved && DB::table('approval_gates')->where('task_id',$task->id)->whereNull('approved_at')->exists())throw \Illuminate\Validation\ValidationException::withMessages(['status'=>'يجب استكمال الاعتمادات المتخصصة أولاً']);
 if(in_array($next,[S::Returned,S::Cancelled],true) && DB::table('approval_gates')->where('task_id',$task->id)->whereIn('kind',['supplier_payment','salary_advance_within_limit','salary_advance_over_limit'])->whereNotNull('approved_at')->exists())throw \Illuminate\Validation\ValidationException::withMessages(['status'=>'لا يمكن إرجاع أو إلغاء مهمة بعد اعتماد مالي؛ يلزم إجراء تسوية مستقل']);
 if($next===S::Returned)DB::table('approval_gates')->where('task_id',$task->id)->update(['approved_at'=>null,'evidence'=>null,'updated_at'=>now()]);
 $previous=$task->status;
 $task->status=$next;
 if($next===S::Approved) $task->approved_at=now();
 if($next===S::Closed) $task->closed_at=now();
 $task->save();
 DB::table('task_events')->insert(['task_id'=>$task->id,'actor_id'=>$actor->id,'from_status'=>$previous->value,'to_status'=>$next->value,'reason'=>$reason,'created_at'=>now()]);
 $notifications=new EmployeeNotificationService;
 if(in_array($next,[S::Assigned,S::Returned,S::Approved,S::Cancelled],true) && $task->assignee_id)$notifications->task($task->assignee_id,$task->id,'تحديث حالة المهمة: '.$next->value);
 if($next===S::Submitted && $task->reviewer_id)$notifications->task($task->reviewer_id,$task->id,'مهمة بانتظار مراجعتك');
 if($next===S::Approved){$ready=DB::table('task_dependencies')->join('tasks','tasks.id','=','task_dependencies.task_id')->where('prerequisite_id',$task->id)->where('tasks.status','assigned')->select('tasks.id','tasks.assignee_id','tasks.title')->get();foreach($ready as $dependent){if(!DB::table('task_dependencies')->join('tasks','tasks.id','=','task_dependencies.prerequisite_id')->where('task_dependencies.task_id',$dependent->id)->whereNotIn('tasks.status',['approved','closed'])->exists())$notifications->task($dependent->assignee_id,$dependent->id,'مرحلة جاهزة للتنفيذ: '.$dependent->title);}}
 return $task;
 });
 }
}
