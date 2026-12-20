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
 public function test_employee_creation_password_minimum_and_audit():void {
  $ceo=$this->account('ceo');
  $dept=DB::table('departments')->insertGetId(['name_ar'=>'اختبار','name_en'=>'Test']);
  $data=['name'=>'New employee','email'=>'new@example.test','password'=>'Abc1234','role'=>'employee','department_id'=>$dept,'job_title'=>'Test'];
  $this->actingAs($ceo)->from('/directory')->post('/directory/employees',$data)->assertSessionHasErrors('password');
  $this->assertDatabaseMissing('users',['email'=>$data['email']]);
  $data['password']='Abc12345';
  $this->from('/directory')->post('/directory/employees',$data)->assertRedirect('/directory')->assertSessionHasNoErrors();
  $id=DB::table('users')->where('email',$data['email'])->value('id');
  $this->assertNotNull($id);
  $audit=DB::table('account_audit')->where('user_id',$id)->where('actor_id',$ceo->id)->first();
  $this->assertNotNull($audit);
  $this->assertSame('account_created',json_decode($audit->changes,true)['event']);
  $this->assertStringNotContainsString($data['password'],$audit->changes);
 }
 public function test_employee_dashboard_prioritizes_personal_tasks_without_ceo_panels():void {
  $this->actingAs($this->account('employee'))->get('/dashboard')->assertOk()
   ->assertSee('مساحة عمل الموظف')->assertSee('مهام اليوم')->assertSee('التنبيهات والأداء')
   ->assertDontSee('قرارات تحتاج تدخلك')->assertDontSee('متابعة فريق الإدارة');
 }
 public function test_manager_keeps_team_panel_without_ceo_panels():void {
  $this->actingAs($this->account('manager'))->get('/dashboard')->assertOk()
   ->assertSee('لوحة مدير الإدارة')->assertSee('متابعة فريق الإدارة')
   ->assertDontSee('قرارات تحتاج تدخلك');
 }
 public function test_ceo_can_render_core_pages():void {
  $this->actingAs($this->account('ceo'));
  foreach(['/dashboard','/tasks','/projects','/directory','/clients','/partners','/performance','/permissions','/automation','/recurring','/workflows','/data-center','/kpi','/approvals','/notifications'] as $path) $this->get($path)->assertOk();
 }
}
