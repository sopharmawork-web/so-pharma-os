<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Hash,Auth};
use Illuminate\Validation\ValidationException;
use App\Models\User;
final class ChangePasswordController {
 public function update(Request $r){
 $d=$r->validate(['current_password'=>'required|string','password'=>'required|string|min:8|max:72|confirmed|different:current_password']);
 DB::transaction(function()use($r,$d){
 $u=User::query()->lockForUpdate()->findOrFail($r->user()->id);
 abort_unless($u->active && (int)$u->auth_version===(int)$r->session()->get('auth_version',0),403);
 if(!Hash::check($d['current_password'],$u->password))throw ValidationException::withMessages(['current_password'=>'كلمة المرور الحالية غير صحيحة']);
 $u->forceFill(['password'=>Hash::make($d['password']),'must_change_password'=>false,'auth_version'=>(int)$u->auth_version+1,'remember_token'=>null])->save();
 DB::table('password_reset_tokens')->where('email',$u->email)->delete();
 DB::table('account_audit')->insert(['actor_id'=>$u->id,'user_id'=>$u->id,'changes'=>json_encode(['event'=>'password_changed'],JSON_THROW_ON_ERROR),'created_at'=>now()]);
 });
 Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();
 return redirect()->route('login')->with('status','تم تغيير كلمة المرور. سجل الدخول مجدداً.');
 }
}