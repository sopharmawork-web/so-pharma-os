<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{DB,Hash,Password,Notification};
use Illuminate\Auth\Notifications\ResetPassword;
use App\Models\User;
final class PasswordRecoveryTest extends TestCase {
 use RefreshDatabase;
 private function account(bool $active=true):User {
 return User::findOrFail(DB::table('users')->insertGetId(['name'=>'Recovery test','email'=>uniqid().'@example.test','password'=>Hash::make('OldPassword123'),'role'=>'employee','active'=>$active,'created_at'=>now(),'updated_at'=>now()]));
 }
 private function payload(User $u,string $token):array {
 return ['email'=>$u->email,'token'=>$token,'password'=>'NewPassword123','password_confirmation'=>'NewPassword123'];
 }
 public function test_valid_link_works_at_29_minutes_and_cannot_be_reused():void {
 $u=$this->account();$token=Password::broker()->createToken($u);
 $this->travel(29)->minutes();
 $this->get(route('password.reset',['token'=>$token,'email'=>$u->email]))->assertOk();
 $this->post(route('password.update'),$this->payload($u,$token))->assertRedirect(route('login'))->assertSessionHasNoErrors();
 $this->assertTrue(Hash::check('NewPassword123',$u->fresh()->password));
 $this->assertDatabaseMissing('password_reset_tokens',['email'=>$u->email]);
 $this->from(route('password.request'))->post(route('password.update'),$this->payload($u,$token))->assertSessionHasErrors('email');
 }
 public function test_expired_link_is_rejected_after_30_minutes():void {
 $u=$this->account();$token=Password::broker()->createToken($u);
 $this->travel(31)->minutes();
 $this->from(route('password.request'))->post(route('password.update'),$this->payload($u,$token))->assertSessionHasErrors('email');
 $this->assertTrue(Hash::check('OldPassword123',$u->fresh()->password));
 }
 public function test_wrong_token_or_wrong_account_is_rejected():void {
 $u=$this->account();$other=$this->account();$token=Password::broker()->createToken($u);
 $this->from(route('password.request'))->post(route('password.update'),$this->payload($u,'invalid-token'))->assertSessionHasErrors('email');
 $this->post(route('password.update'),$this->payload($other,$token))->assertSessionHasErrors('email');
 $this->assertTrue(Hash::check('OldPassword123',$u->fresh()->password));
 $this->assertTrue(Hash::check('OldPassword123',$other->fresh()->password));
 }
 public function test_inactive_account_cannot_request_or_use_link():void {
 Notification::fake();$u=$this->account(false);
 $this->from(route('password.request'))->post(route('password.email'),['email'=>$u->email])->assertRedirect(route('password.request'));
 Notification::assertNothingSent();
 $token=Password::broker()->createToken($u);
 $this->post(route('password.update'),$this->payload($u,$token))->assertSessionHasErrors('email');
 $this->assertTrue(Hash::check('OldPassword123',$u->fresh()->password));
 }
 public function test_active_account_receives_reset_notification():void {
 Notification::fake();$u=$this->account();
 $this->from(route('password.request'))->post(route('password.email'),['email'=>$u->email])->assertRedirect(route('password.request'));
 Notification::assertSentTo($u,ResetPassword::class);
 $this->assertDatabaseHas('password_reset_tokens',['email'=>$u->email]);
 }
}
