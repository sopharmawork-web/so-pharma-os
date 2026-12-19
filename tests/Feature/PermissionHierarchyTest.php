<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Services\PermissionService;
final class PermissionHierarchyTest extends TestCase {
 use RefreshDatabase;
 private function user(string $role, ?int $dept=null): User {
 $id=DB::table('users')->insertGetId(['name'=>$role,'email'=>uniqid().'@example.test','password'=>Hash::make('TestPassword123!'),'role'=>$role,'department_id'=>$dept,'active'=>true,'created_at'=>now(),'updated_at'=>now()]);
 return User::findOrFail($id);
 }
 public function test_financial_approvals_are_ceo_only():void {
 $ceo=$this->user('ceo');$accountant=$this->user('accountant');$service=new PermissionService;
 foreach(['supplier_payment','salary_advance_over_limit'] as $p){
 $this->assertTrue($service->allows($ceo,$p));$this->assertFalse($service->allows($accountant,$p));
 }
 }
 public function test_advance_grant_cannot_override_financial_role_boundary():void {
 $ceo=$this->user('ceo');$service=new PermissionService;
 foreach(['employee','manager','accountant'] as $role){
 $u=$this->user($role);
 DB::table('permission_grants')->insert(['user_id'=>$u->id,'permission'=>'salary_advance_within_limit','granted_by'=>$ceo->id,'created_at'=>now(),'updated_at'=>now()]);
 $this->assertSame($role==='accountant',$service->allows($u,'salary_advance_within_limit'));
 }
 }
 public function test_financial_delegation_endpoint_enforces_role_and_ceo_authority():void {
 $ceo=$this->user('ceo');$accountant=$this->user('accountant');
 $data=['user_id'=>$accountant->id,'permission'=>'salary_advance_within_limit'];
 $this->actingAs($accountant)->post('/permissions',$data)->assertForbidden();
 $this->actingAs($ceo);
 foreach(['employee','manager'] as $role){
 $target=$this->user($role);
 $this->post('/permissions',array_replace($data,['user_id'=>$target->id]))->assertStatus(422);
 }
 $this->assertDatabaseCount('permission_grants',0);
 $this->from('/permissions')->post('/permissions',$data)->assertRedirect('/permissions')->assertSessionHasNoErrors();
 $this->assertDatabaseHas('permission_grants',['user_id'=>$accountant->id,'permission'=>'salary_advance_within_limit','granted_by'=>$ceo->id]);
 $id=DB::table('permission_grants')->where('user_id',$accountant->id)->value('id');
 $this->actingAs($accountant)->post('/permissions/'.$id.'/revoke')->assertForbidden();
 $this->actingAs($ceo)->post('/permissions/'.$id.'/revoke')->assertRedirect();
 $this->assertFalse((new PermissionService)->allows($accountant,'salary_advance_within_limit'));
 }
 public function test_operational_delegations_are_separate_and_audited():void {
 $ceo=$this->user('ceo');$service=new PermissionService;
 $kinds=['technical_release','design','administrative'];
 foreach($kinds as $kind){
 $target=$this->user('employee');
 $this->actingAs($target)->post('/permissions',['user_id'=>$target->id,'permission'=>$kind])->assertForbidden();
 $this->actingAs($ceo)->from('/permissions')->post('/permissions',['user_id'=>$target->id,'permission'=>$kind,'days'=>30])->assertRedirect('/permissions')->assertSessionHasNoErrors();
 foreach($kinds as $other)$this->assertSame($kind===$other,$service->allows($target,$other));
 $this->assertFalse($service->allows($target,'supplier_payment'));
 $id=DB::table('permission_grants')->where('user_id',$target->id)->value('id');
 $this->post('/permissions/'.$id.'/revoke')->assertRedirect();
 $this->post('/permissions/'.$id.'/revoke')->assertRedirect();
 $this->assertFalse($service->allows($target,$kind));
 $audit=DB::table('account_audit')->where('user_id',$target->id)->where('actor_id',$ceo->id)->orderBy('id')->get();
 $this->assertCount(2,$audit);
 $this->assertSame($kind,json_decode($audit[0]->changes,true)['permission_granted']);
 $this->assertSame($kind,json_decode($audit[1]->changes,true)['permission_revoked']);
 }
 }
 public function test_grant_expiry_and_revocation():void {
 $ceo=$this->user('ceo');$u=$this->user('employee');$s=new PermissionService;
 $this->assertFalse($s->allows($u,'technical_release'));
 $id=DB::table('permission_grants')->insertGetId(['user_id'=>$u->id,'permission'=>'technical_release','granted_by'=>$ceo->id,'expires_at'=>now()->addDay(),'created_at'=>now(),'updated_at'=>now()]);
 $this->assertTrue($s->allows($u,'technical_release'));
 DB::table('permission_grants')->where('id',$id)->update(['expires_at'=>now()->subDay()]);
 $this->assertFalse($s->allows($u,'technical_release'));
 DB::table('permission_grants')->where('id',$id)->update(['expires_at'=>null,'revoked_at'=>now()]);
 $this->assertFalse($s->allows($u,'technical_release'));
 }
 public function test_reporting_cycle_is_rejected_and_valid_update_audited():void {
 $dept=DB::table('departments')->insertGetId(['name_ar'=>'اختبار','name_en'=>'Test','active'=>true,'created_at'=>now(),'updated_at'=>now()]);
 $ceo=$this->user('ceo');$a=$this->user('manager',$dept);$b=$this->user('manager',$dept);
 foreach([$a,$b] as $u)DB::table('employees')->insert(['user_id'=>$u->id,'job_title'=>'Manager','manager_id'=>$u->id===$b->id?$a->id:$ceo->id,'created_at'=>now(),'updated_at'=>now()]);
 $data=['name'=>$a->name,'email'=>$a->email,'role'=>'manager','department_id'=>$dept,'job_title'=>'Manager','active'=>1,'manager_id'=>$b->id];
 $this->actingAs($ceo)->from('/directory')->post('/directory/employees/'.$a->id,$data)->assertSessionHasErrors('manager_id');
 $data['manager_id']=$ceo->id;
 $this->post('/directory/employees/'.$a->id,$data)->assertRedirect('/directory')->assertSessionHasNoErrors();
 $this->assertDatabaseHas('account_audit',['actor_id'=>$ceo->id,'user_id'=>$a->id]);
 }
}
