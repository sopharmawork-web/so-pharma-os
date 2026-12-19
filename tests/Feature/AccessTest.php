<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
final class AccessTest extends TestCase {
 use RefreshDatabase;
 private function account(string $role,bool $active=true):User {
  $id=DB::table('users')->insertGetId(['name'=>'Test '.$role,'email'=>uniqid().'@example.test','password'=>Hash::make('TestPassword123!'),'role'=>$role,'active'=>$active,'created_at'=>now(),'updated_at'=>now()]);
  return User::findOrFail($id);
 }
 public function test_guest_cannot_access_workspace():void {
  foreach(['/dashboard','/tasks','/projects','/directory','/data-center'] as $path) $this->get($path)->assertRedirect('/login');
 }
 public function test_employee_cannot_access_executive_modules():void {
  $this->actingAs($this->account('employee'));
  foreach(['/directory','/clients','/partners','/performance','/permissions','/automation','/recurring','/workflows','/data-center'] as $path) $this->get($path)->assertForbidden();
 }
 public function test_active_user_can_login_and_logout():void {
  $u=$this->account('employee');
  $this->post('/login',['email'=>$u->email,'password'=>'TestPassword123!'])->assertRedirect('/dashboard');
  $this->assertAuthenticatedAs($u);
  $this->post('/logout')->assertRedirect('/login');
  $this->assertGuest();
 }
 public function test_inactive_user_cannot_login():void {
  $u=$this->account('employee',false);
  $this->from('/login')->post('/login',['email'=>$u->email,'password'=>'TestPassword123!'])->assertRedirect('/login')->assertSessionHasErrors('email');
  $this->assertGuest();
 }
 public function test_role_dashboards_render_expected_arabic_sections():void {
  foreach(['ceo'=>'لوحة المتابعة التنفيذية','manager'=>'لوحة مدير الإدارة','employee'=>'مساحة عمل الموظف','accountant'=>'مساحة عمل الموظف'] as $role=>$heading){
   $this->actingAs($this->account($role))->get('/dashboard')->assertOk()->assertSee('dir="rtl"',false)->assertSee($heading);
   $response=$this->get('/dashboard');
   if($role==='ceo')$response->assertSee('مركز القيادة التنفيذية')->assertDontSee('مهامي الشخصية');
   else $response->assertSee('مهامي الشخصية')->assertDontSee('مركز القيادة التنفيذية');
   if($role==='manager')$response->assertSee('متابعة فريق الإدارة');
   else $response->assertDontSee('متابعة فريق الإدارة');
   $this->get('/tasks')->assertOk()->assertSee('dir="rtl"',false);
  }
 }
 public function test_ceo_can_render_core_pages():void {
  $this->actingAs($this->account('ceo'));
  foreach(['/dashboard','/tasks','/projects','/directory','/clients','/partners','/performance','/permissions','/automation','/recurring','/workflows','/data-center','/kpi','/approvals','/notifications'] as $path) $this->get($path)->assertOk();
 }
}
