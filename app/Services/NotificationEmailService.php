<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
final class NotificationEmailService {
 public function run():int{
 if(!config('notification_email.enabled'))return 0;
 if(!filter_var(config('mail.from.address'),FILTER_VALIDATE_EMAIL)||!config('mail.mailers.smtp.host'))throw new \RuntimeException('SMTP configuration incomplete');
 $sent=0;$ids=DB::table('employee_notifications')->where('email_status','pending')->where('email_attempts','<',3)->where('created_at','>=',now()->subDay())->where(fn($q)=>$q->whereNull('email_attempted_at')->orWhere('email_attempted_at','<=',now()->subMinutes(15)))->orderBy('id')->limit(50)->pluck('id');
 foreach($ids as $id){
 $n=DB::transaction(function()use($id){$n=DB::table('employee_notifications')->lockForUpdate()->find($id);if(!$n||$n->email_status!=='pending'||$n->email_attempts>=3)return null;$u=DB::table('users')->where('active',true)->find($n->user_id);if(!$u||!filter_var($u->email,FILTER_VALIDATE_EMAIL)){DB::table('employee_notifications')->where('id',$id)->update(['email_status'=>'skipped','updated_at'=>now()]);return null;}DB::table('employee_notifications')->where('id',$id)->update(['email_status'=>'sending','email_attempts'=>$n->email_attempts+1,'email_attempted_at'=>now(),'updated_at'=>now()]);$n->email=$u->email;return $n;});
 if(!$n)continue;
 try{Mail::raw("لديك تنبيه جديد في SO PHARMA OS.\nيرجى تسجيل الدخول لمراجعته.\n".rtrim(config('app.url'),'/').'/notifications',fn($m)=>$m->to($n->email)->subject('SO PHARMA OS — تنبيه جديد'));}
 catch(\Throwable $e){DB::table('employee_notifications')->where('id',$id)->update(['email_status'=>$n->email_attempts+1>=3?'failed':'pending','updated_at'=>now()]);continue;}
 DB::table('employee_notifications')->where('id',$id)->update(['email_status'=>'sent','email_sent_at'=>now(),'updated_at'=>now()]);$sent++;
 }return $sent;
 }
}
