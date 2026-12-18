<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
final class EmployeeNotificationService {
 public function task(int $userId,int $taskId,string $message):void {
 DB::table('employee_notifications')->insert(['user_id'=>$userId,'task_id'=>$taskId,'message'=>$message,'created_at'=>now(),'updated_at'=>now()]);
 }
}
