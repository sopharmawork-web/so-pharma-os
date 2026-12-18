<?php
namespace App\Services;
use App\Domain\Workflows\WorkflowTemplates;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
final class ProjectWorkflowService {
 public function generate(User $actor,int $projectId,array $steps):void {
 DB::transaction(function()use($actor,$projectId,$steps){
 abort_unless(User::query()->whereKey($actor->id)->where('active',true)->where('role','ceo')->exists(),403);
 $p=DB::table('projects')->lockForUpdate()->find($projectId);abort_unless($p&&$p->status==='active',404);
 $titles=(new WorkflowCatalog)->steps($p->workflow_type,$p->workflow_version_id);
 if(!$titles||count($steps)!==count($titles)||DB::table('tasks')->where('project_id',$projectId)->exists())throw ValidationException::withMessages(['steps'=>'القالب غير صالح أو سبق توليد المهام']);
 $previous=null;$previousDue=null;
 foreach($titles as $i=>$title){
 $s=$steps[$i]??[];$a=(int)($s['assignee_id']??0);$r=(int)($s['reviewer_id']??0);
 $employee=DB::table('users')->where('id',$a)->where('active',true)->first();
 if(!$employee||!$employee->department_id||$a===$r||!DB::table('users')->where('id',$r)->where('active',true)->exists())throw ValidationException::withMessages(['steps'=>'يجب اختيار مسؤول ومراجع مختلفين ونشطين لكل مرحلة']);
 $due=\Carbon\Carbon::parse($s['due_at'],'Africa/Cairo')->utc();
 if($previousDue&&$due->lt($previousDue))throw ValidationException::withMessages(['steps'=>'مواعيد المراحل يجب أن تكون مرتبة']);
 if($p->due_date&&$due->copy()->timezone('Africa/Cairo')->toDateString()>$p->due_date)throw ValidationException::withMessages(['steps'=>'موعد المرحلة يتجاوز موعد المشروع']);
 $id=DB::table('tasks')->insertGetId(['project_id'=>$p->id,'client_id'=>$p->client_id,'department_id'=>$employee->department_id,'title'=>$title,'assignee_id'=>$a,'reviewer_id'=>$r,'created_by'=>$actor->id,'status'=>'assigned','priority'=>'normal','due_at'=>$due,'created_at'=>now(),'updated_at'=>now()]);
 if($previous)DB::table('task_dependencies')->insert(['task_id'=>$id,'prerequisite_id'=>$previous]);
 DB::table('task_events')->insert(['task_id'=>$id,'actor_id'=>$actor->id,'from_status'=>'draft','to_status'=>'assigned','reason'=>'توليد من قالب المشروع','created_at'=>now()]);
 if(!$previous)(new EmployeeNotificationService)->task($a,$id,'مرحلة مشروع جاهزة للتنفيذ: '.$title);
 $previous=$id;$previousDue=$due;
 }
 });
 }
}
