<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{DB,Hash};
use App\Models\User;
final class SessionRevocationTest extends TestCase {
 use RefreshDatabase;
 public function test_current_session_version_is_accepted_and_old_version_is_rejected():void {
 $id=DB::table('users')->insertGetId(['name'=>'Session test','email'=>'session@example.test','password'=>Hash::make('TestPassword123'),'role'=>'employee','active'=>true,'auth_version'=>2,'created_at'=>now(),'updated_at'=>now()]);
 $u=User::findOrFail($id);
 $this->actingAs($u)->withSession(['auth_version'=>2])->get('/dashboard')->assertOk();
 $this->withSession(['auth_version'=>2])->get('/dashboard')->assertOk();
 $this->withSession(['auth_version'=>1])->get('/dashboard')->assertRedirect(route('login'));
 $this->assertGuest();
 }
 public function test_login_stores_current_version():void {
 DB::table('users')->insert(['name'=>'Login test','email'=>'loginversion@example.test','password'=>Hash::make('TestPassword123'),'role'=>'employee','active'=>true,'auth_version'=>3,'created_at'=>now(),'updated_at'=>now()]);
 $this->post('/login',['email'=>'loginversion@example.test','password'=>'TestPassword123'])->assertRedirect(route('dashboard'))->assertSessionHas('auth_version',3);
 }
}
