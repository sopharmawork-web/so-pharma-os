<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
final class FinancialLifecycleTest extends TestCase {
 use RefreshDatabase;
 private function user(string $role): User {
 return User::findOrFail(DB::table('users')->insertGetId(['name'=>$role,'email'=>uniqid().'@example.test','password'=>Hash::make('TestPassword123!'),'role'=>$role,'active'=>true,'created_at'=>now(),'updated_at'=>now()]));
 }
 public function test_supplier_payment_requires_ceo_and_cannot_be_disbursed_twice():void {
 $ceo=$this->user('ceo');$accountant=$this->user('accountant');$employee=$this->user('employee');
 $dept=DB::table('departments')->insertGetId(['name_ar'=>'اختبار','name_en'=>'Test','created_at'=>now(),'updated_at'=>now()]);
 $task=DB::table('tasks')->insertGetId(['title'=>'Payment test','department_id'=>$dept,'assignee_id'=>$employee->id,'reviewer_id'=>$ceo->id,'created_by'=>$ceo->id,'status'=>'submitted','created_at'=>now(),'updated_at'=>now()]);
 $supplier=DB::table('partners')->insertGetId(['name'=>'Test supplier','type'=>'supplier','active'=>true,'identity_key'=>hash('sha256','test-supplier')]);
 $data=['task_id'=>$task,'kind'=>'supplier_payment','approver_id'=>$accountant->id,'supplier_id'=>$supplier,'supplier_amount'=>'1250.50','supplier_reference'=>'INV-TEST'];
 $this->actingAs($accountant)->post('/approvals',$data)->assertForbidden();
 $valid=$data;
 $valid['approver_id']=$ceo->id;
 foreach(['supplier_id','supplier_amount','supplier_reference'] as $field){
 $missing=$valid;unset($missing[$field]);
 $this->from('/approvals')->post('/approvals',$missing)->assertSessionHasErrors($field);
 }
 $this->post('/approvals',array_replace($valid,['supplier_amount'=>'0']))->assertSessionHasErrors('supplier_amount');
 DB::table('partners')->where('id',$supplier)->update(['active'=>false]);
 $this->post('/approvals',$valid)->assertStatus(422);
 DB::table('partners')->where('id',$supplier)->update(['active'=>true]);
 $this->assertDatabaseCount('approval_gates',0);
 $data['approver_id']=$ceo->id;
 $this->from('/approvals')->post('/approvals',$data)->assertRedirect('/approvals')->assertSessionHasNoErrors();
 $gate=DB::table('approval_gates')->where('task_id',$task)->first();
 $this->assertNotNull($gate);
 $url='/approvals/'.$gate->id;
 $this->post($url.'/disburse',['reference'=>'TEST'])->assertStatus(422);
 $this->post($url,['evidence'=>'TEST'])->assertForbidden();
 $this->actingAs($ceo)->from('/approvals')->post($url,['evidence'=>'TEST'])->assertRedirect('/approvals');
 try{(new \App\Services\TaskTransitionService)->execute($ceo,$task,\App\Domain\Tasks\TaskStatus::Returned,'Return test');$this->fail('Approved financial task returned');}catch(\Illuminate\Validation\ValidationException $e){$this->assertArrayHasKey('status',$e->errors());}
 $this->assertDatabaseHas('tasks',['id'=>$task,'status'=>'submitted']);
 $this->assertNotNull(DB::table('approval_gates')->find($gate->id)->approved_at);
 $this->actingAs($employee)->post($url.'/disburse',['reference'=>'TEST'])->assertForbidden();
 $this->actingAs($accountant)->from('/approvals')->post($url.'/disburse',['reference'=>'TEST'])->assertRedirect('/approvals');
 $this->post($url.'/disburse',['reference'=>'TEST'])->assertStatus(422);
 $this->assertDatabaseHas('financial_approval_audit',['approval_gate_id'=>$gate->id,'event'=>'approved','actor_id'=>$ceo->id]);
 $this->assertDatabaseHas('financial_approval_audit',['approval_gate_id'=>$gate->id,'event'=>'disbursed','actor_id'=>$accountant->id,'supplier_id'=>$supplier,'supplier_amount'=>1250.50,'supplier_reference'=>'INV-TEST']);
 $this->assertDatabaseCount('financial_approval_audit',3);
 foreach(['created','approved','disbursed'] as $event){
 $this->assertDatabaseHas('financial_approval_audit',['approval_gate_id'=>$gate->id,'event'=>$event,'supplier_id'=>$supplier,'supplier_name'=>'Test supplier','supplier_amount'=>1250.50,'supplier_reference'=>'INV-TEST']);
 }
 }

 public function test_cumulative_advance_limit_uses_approved_payroll():void {
 $ceo=$this->user('ceo');$accountant=$this->user('accountant');$employee=$this->user('employee');
 $dept=DB::table('departments')->insertGetId(['name_ar'=>'اختبار','name_en'=>'Test','created_at'=>now(),'updated_at'=>now()]);
 $eid=DB::table('employees')->insertGetId(['user_id'=>$employee->id,'job_title'=>'Test','created_at'=>now(),'updated_at'=>now()]);
 DB::table('permission_grants')->insert(['user_id'=>$accountant->id,'permission'=>'salary_advance_within_limit','granted_by'=>$ceo->id,'created_at'=>now(),'updated_at'=>now()]);
 $tasks=[];
 for($i=0;$i<2;$i++)$tasks[]=DB::table('tasks')->insertGetId(['title'=>'Advance test','department_id'=>$dept,'assignee_id'=>$employee->id,'reviewer_id'=>$ceo->id,'created_by'=>$ceo->id,'status'=>'submitted','created_at'=>now(),'updated_at'=>now()]);
 $data=['task_id'=>$tasks[0],'kind'=>'salary_advance_within_limit','approver_id'=>$accountant->id,'advance_amount'=>'3000.00','monthly_salary'=>'999999'];
 $this->actingAs($accountant)->from('/approvals')->post('/approvals',$data)->assertSessionHasErrors('advance_amount');
 $this->post('/payroll',['employee_id'=>$eid,'period'=>now()->format('Y-m'),'monthly_salary'=>'9000'])->assertRedirect('/payroll');
 $this->from('/approvals')->post('/approvals',$data)->assertRedirect('/approvals')->assertSessionHasNoErrors();
 $gate=DB::table('approval_gates')->where('task_id',$tasks[0])->first();
 $this->assertNotNull($gate);
 $this->assertDatabaseHas('financial_approval_audit',['approval_gate_id'=>$gate->id,'monthly_salary'=>9000,'advance_amount'=>3000]);
 $this->post('/approvals/'.$gate->id,['evidence'=>'TEST'])->assertRedirect('/approvals');
 $data['task_id']=$tasks[1];$data['advance_amount']='0.01';
 $this->post('/approvals',$data)->assertForbidden();
 $data['approver_id']=$ceo->id;
 $this->from('/approvals')->post('/approvals',$data)->assertRedirect('/approvals')->assertSessionHasNoErrors();
 $this->assertDatabaseHas('approval_gates',['task_id'=>$tasks[1],'kind'=>'salary_advance_over_limit','approver_id'=>$ceo->id]);
 }
}
