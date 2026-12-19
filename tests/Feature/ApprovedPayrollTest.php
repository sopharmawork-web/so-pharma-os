<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
final class ApprovedPayrollTest extends TestCase {
 use RefreshDatabase;
 private function user(string $role): User {
  return User::findOrFail(DB::table('users')->insertGetId(['name'=>$role,'email'=>uniqid().'@example.test','password'=>Hash::make('TestPassword123!'),'role'=>$role,'active'=>true,'created_at'=>now(),'updated_at'=>now()]));
 }
 public function test_payroll_registry_authorization_and_integrity():void {
  $ceo=$this->user('ceo');$employee=$this->user('employee');$accountant=$this->user('accountant');
  $id=DB::table('employees')->insertGetId(['user_id'=>$employee->id,'job_title'=>'Test','created_at'=>now(),'updated_at'=>now()]);
  $data=['employee_id'=>$id,'period'=>now()->format('Y-m'),'monthly_salary'=>'9000.00'];
  $this->actingAs($employee)->get('/payroll')->assertForbidden();
  $this->post('/payroll',$data)->assertForbidden();
  $this->actingAs($accountant)->get('/payroll')->assertOk();
  $this->from('/payroll')->post('/payroll',array_replace($data,['monthly_salary'=>0]))->assertSessionHasErrors('monthly_salary');
  $this->post('/payroll',$data)->assertRedirect('/payroll')->assertSessionHasNoErrors();
  $this->assertDatabaseHas('approved_payroll',['employee_id'=>$id,'monthly_salary'=>9000,'approved_by'=>$accountant->id]);
  $this->from('/payroll')->post('/payroll',array_replace($data,['monthly_salary'=>12000]))->assertSessionHasErrors('period');
  $this->assertDatabaseCount('approved_payroll',1);
  $this->assertDatabaseHas('approved_payroll',['employee_id'=>$id,'monthly_salary'=>9000]);
 }
}
