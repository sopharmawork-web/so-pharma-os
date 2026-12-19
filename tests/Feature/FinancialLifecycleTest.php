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
 $data=['task_id'=>$task,'kind'=>'supplier_payment','approver_id'=>$accountant->id];
 $this->actingAs($accountant)->post('/approvals',$data)->assertForbidden();
 $data['approver_id']=$ceo->id;
 $this->from('/approvals')->post('/approvals',$data)->assertRedirect('/approvals')->assertSessionHasNoErrors();
 $gate=DB::table('approval_gates')->where('task_id',$task)->first();
 $this->assertNotNull($gate);
 $url='/approvals/'.$gate->id;
 $this->post($url.'/disburse',['reference'=>'TEST'])->assertStatus(422);
 $this->post($url,['evidence'=>'TEST'])->assertForbidden();
 $this->actingAs($ceo)->from('/approvals')->post($url,['evidence'=>'TEST'])->assertRedirect('/approvals');
 $this->actingAs($employee)->post($url.'/disburse',['reference'=>'TEST'])->assertForbidden();
 $this->actingAs($accountant)->from('/approvals')->post($url.'/disburse',['reference'=>'TEST'])->assertRedirect('/approvals');
 $this->post($url.'/disburse',['reference'=>'TEST'])->assertStatus(422);
 $this->assertDatabaseHas('financial_approval_audit',['approval_gate_id'=>$gate->id,'event'=>'approved','actor_id'=>$ceo->id]);
 $this->assertDatabaseHas('financial_approval_audit',['approval_gate_id'=>$gate->id,'event'=>'disbursed','actor_id'=>$accountant->id]);
 $this->assertDatabaseCount('financial_approval_audit',3);
 }
}
