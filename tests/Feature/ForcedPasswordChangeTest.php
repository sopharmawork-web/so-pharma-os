<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{DB,Hash};
final class ForcedPasswordChangeTest extends TestCase {
 use RefreshDatabase;
 public function test_temporary_password_blocks_application_until_changed():void {
 $id=DB::table('users')->insertGetId(['name'=>'Temporary test','email'=>'temporary@example.test','password'=>Hash::make('Temporary123'),'role'=>'employee','active'=>true,'must_change_password'=>true,'created_at'=>now(),'updated_at'=>now()]);
 $this->post('/login',['email'=>'temporary@example.test','password'=>'Temporary123'])->assertRedirect();
 $this->get('/dashboard')->assertRedirect(route('password.change'));
 $this->get('/projects')->assertRedirect(route('password.change'));
 $this->get(route('password.change'))->assertOk();
 $this->from(route('password.change'))->post(route('password.change.update'),['current_password'=>'wrong','password'=>'Replacement123','password_confirmation'=>'Replacement123'])->assertSessionHasErrors('current_password');
 $this->post(route('password.change.update'),['current_password'=>'Temporary123','password'=>'Replacement123','password_confirmation'=>'Replacement123'])->assertRedirect(route('login'));
 $this->assertGuest();
 $this->assertDatabaseHas('users',['id'=>$id,'must_change_password'=>false,'auth_version'=>1]);
 $this->assertDatabaseHas('account_audit',['user_id'=>$id,'actor_id'=>$id]);
 $this->post('/login',['email'=>'temporary@example.test','password'=>'Replacement123'])->assertRedirect(route('dashboard'));
 $this->get('/dashboard')->assertOk();
 }
}
