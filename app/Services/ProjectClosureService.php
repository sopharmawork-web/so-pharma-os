<?php
namespace App\Services;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
final class ProjectClosureService {
 public function close(User $actor,int $id,string $evidence):void {
 DB::transaction(function()use($actor,$id,$evidence){
 abort_unless(User::query()->whereKey($actor->id)->where('active',true)->where('role','ceo')->exists(),403);
 $p=DB::table('projects')->lockForUpdate()->find($id);abort_unless($p,404);
 if($p->status!=='active'||trim($evidence)==='')throw ValidationException::withMessages(['project'=>'المشروع غير نشط أو دليل الإغلاق غير موجود']);
 $tasks=DB::table('tasks')->where('project_id',$id)->orderBy('id')->lockForUpdate()->get();
 if($tasks->isEmpty()||$tasks->contains(fn($t)=>$t->status!=='closed'))throw ValidationException::withMessages(['project'=>'يجب إغلاق جميع مراحل المشروع أولاً']);
 if(DB::table('approval_gates')->whereIn('task_id',$tasks->pluck('id'))->whereNull('approved_at')->exists())throw ValidationException::withMessages(['project'=>'توجد اعتمادات غير مكتملة']);
 DB::table('projects')->where('id',$id)->update(['status'=>'closed','closed_at'=>now(),'closed_by'=>$actor->id,'closure_evidence'=>$evidence,'updated_at'=>now()]);
 });
 }
}
