<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Password,Hash,DB};
use Illuminate\Support\Str;
use App\Models\User;
final class PasswordRecoveryController {
 public function send(Request $r){
 $d=$r->validate(['email'=>'required|email|max:255']);
 Password::sendResetLink($d+['active'=>true]);
 return back()->with('status','إذا كان الحساب نشطاً ومسجلاً فسيتم إرسال رابط الاستعادة.');
 }
 public function reset(Request $r){
 $d=$r->validate(['email'=>'required|email|max:255','token'=>'required|string','password'=>'required|string|min:8|max:72|confirmed']);
 $status=Password::reset($d+['active'=>true],function(User $u,string $password){
 DB::transaction(function()use($u,$password){
 $locked=User::query()->lockForUpdate()->findOrFail($u->id);
 $locked->forceFill(['password'=>Hash::make($password),'remember_token'=>Str::random(60),'must_change_password'=>false,'auth_version'=>(int)$locked->auth_version+1])->save();
 DB::table('account_audit')->insert(['actor_id'=>$u->id,'user_id'=>$u->id,'changes'=>json_encode(['event'=>'password_recovered'],JSON_THROW_ON_ERROR),'created_at'=>now()]);
 });
 });
 if($status!==Password::PASSWORD_RESET)return back()->withErrors(['email'=>'رابط الاستعادة غير صالح أو منتهي.']);
 return redirect()->route('login')->with('status','تم تغيير كلمة المرور.');
 }
}
