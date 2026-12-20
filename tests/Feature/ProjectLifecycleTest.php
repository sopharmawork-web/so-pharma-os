<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Services\{ProjectWorkflowService,TaskTransitionService,WorkflowCatalog};
use App\Domain\Tasks\TaskStatus as S;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Access\AuthorizationException;
final class ProjectLifecycleTest extends TestCase {
 use RefreshDatabase;
 private function account(string $role,int $dept):User {
  return User::findOrFail(DB::table('users')->insertGetId(['name'=>$role,'email'=>uniqid().'@example.test','password'=>'unused-test-only','role'=>$role,'department_id'=>$dept,'active'=>true,'created_at'=>now(),'updated_at'=>now()]));
 }
 public function test_department_lists_and_direct_actions_are_isolated():void {
  $a=DB::table('departments')->insertGetId(['name_ar'=>'Dept A','name_en'=>'Dept A','active'=>true]);
  $b=DB::table('departments')->insertGetId(['name_ar'=>'Dept B','name_en'=>'Dept B','active'=>true]);
  $ceo=$this->account('ceo',$a);$manager=$this->account('manager',$a);$worker=$this->account('employee',$a);$peer=$this->account('employee',$a);$outsider=$this->account('employee',$b);$reviewer=$this->account('manager',$b);
  $ids=[];
  foreach([[$a,$worker,$manager,'Alpha'],[$b,$outsider,$reviewer,'Beta'],[$a,$peer,$manager,'Gamma']] as [$dept,$assignee,$review,$label]){
   $client=DB::table('clients')->insertGetId(['name'=>$label.' Client','identity_key'=>hash('sha256',$label),'department_id'=>$dept]);
   $project=DB::table('projects')->insertGetId(['title'=>$label.' Project','client_id'=>$client,'department_id'=>$dept,'owner_id'=>$ceo->id,'workflow_type'=>'registration','status'=>'active']);
   $task=DB::table('tasks')->insertGetId(['title'=>$label.' Task','department_id'=>$dept,'project_id'=>$project,'client_id'=>$client,'assignee_id'=>$assignee->id,'reviewer_id'=>$review->id,'created_by'=>$ceo->id,'status'=>'assigned','priority'=>'normal','due_at'=>now()->addDay(),'created_at'=>now(),'updated_at'=>now()]);
   $ids[$label]=[$project,$task,$client];
  }
  foreach(['/tasks'=>'Task','/projects'=>'Project'] as $path=>$noun){
   $this->actingAs($manager)->get($path)->assertOk()->assertSee('Alpha '.$noun)->assertSee('Gamma '.$noun)->assertDontSee('Beta '.$noun);
   $this->actingAs($worker)->get($path)->assertOk()->assertSee('Alpha '.$noun)->assertDontSee('Gamma '.$noun)->assertDontSee('Beta '.$noun);
   $this->actingAs($ceo)->get($path)->assertOk()->assertSee('Alpha '.$noun)->assertSee('Beta '.$noun)->assertSee('Gamma '.$noun);
  }
  $this->actingAs($worker)->get('/tasks')->assertOk()->assertSee('جدول المهام')->assertSee('os-navigation',false)
   ->assertSee('/tasks/'.$ids['Alpha'][1].'/transition',false)->assertDontSee('name="department_id"',false);
  $this->get('/tasks?view=board')->assertOk()->assertSee('اللوحة تعرض المهام')->assertSee('Alpha Task')->assertDontSee('Beta Task');
  $this->actingAs($manager)->get('/tasks?search=Gamma')->assertOk()->assertSee('Gamma Task')->assertDontSee('Alpha Task')
   ->assertSee('name="department_id"',false);
  $this->actingAs($ceo)->get('/projects')->assertOk()->assertSee('جدول المشروعات')->assertSee('/projects/'.$ids['Alpha'][0].'/close',false);
  $this->actingAs($worker)->get('/projects')->assertOk()->assertDontSee('/projects/'.$ids['Alpha'][0].'/close',false);
  $this->actingAs($manager)->post('/projects/'.$ids['Beta'][0].'/close',['evidence'=>'Unauthorized'])->assertForbidden();
  $this->actingAs($worker)->post('/projects/'.$ids['Gamma'][0].'/close',['evidence'=>'Unauthorized'])->assertForbidden();
  $this->assertDatabaseHas('projects',['id'=>$ids['Beta'][0],'status'=>'active']);
  $this->assertDatabaseHas('projects',['id'=>$ids['Gamma'][0],'status'=>'active']);
 }
 public function test_workflow_enforces_dependencies_and_independent_approval():void {
  $dept=DB::table('departments')->insertGetId(['name_ar'=>'اختبار','name_en'=>'Test','active'=>true]);
  $ceo=$this->account('ceo',$dept);$worker=$this->account('employee',$dept);$reviewer=$this->account('manager',$dept);
  $client=DB::table('clients')->insertGetId(['name'=>'Test client','identity_key'=>hash('sha256',json_encode(['test client','',''],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)),'department_id'=>$dept]);
  $project=DB::table('projects')->insertGetId(['title'=>'Test project','client_id'=>$client,'department_id'=>$dept,'owner_id'=>$ceo->id,'workflow_type'=>'registration','status'=>'active']);
  $titles=(new WorkflowCatalog)->steps('registration');
  $steps=array_fill(0,count($titles),['assignee_id'=>$worker->id,'reviewer_id'=>$reviewer->id,'due_at'=>'2027-01-10 12:00']);
  (new ProjectWorkflowService)->generate($ceo,$project,$steps);
  $tasks=DB::table('tasks')->where('project_id',$project)->orderBy('id')->get();
  $this->assertCount(count($titles),$tasks);
  $this->assertDatabaseCount('task_dependencies',count($titles)-1);
  $this->assertDatabaseCount('employee_notifications',1);
  $svc=new TaskTransitionService;
  try{$svc->execute($worker,$tasks[1]->id,S::InProgress);$this->fail('Blocked task started');}catch(ValidationException $e){$this->assertArrayHasKey('status',$e->errors());}
  $first=$tasks[0]->id;
  $svc->execute($worker,$first,S::InProgress);
  $svc->execute($worker,$first,S::Submitted,'Evidence');
  try{$svc->execute($worker,$first,S::Approved);$this->fail('Self approval allowed');}catch(AuthorizationException $e){$this->assertTrue(true);}
  $gate=DB::table('approval_gates')->insertGetId(['task_id'=>$first,'kind'=>'supplier_payment','approver_id'=>$ceo->id,'created_by'=>$ceo->id]);
  try{$svc->execute($reviewer,$first,S::Approved);$this->fail('Missing gate ignored');}catch(ValidationException $e){$this->assertArrayHasKey('status',$e->errors());}
  $this->actingAs($ceo)->post('/approvals/'.$gate,['evidence'=>'Test approval'])->assertStatus(422);
  $this->assertNull(DB::table('approval_gates')->find($gate)->approved_at);
  DB::table('approval_gates')->where('id',$gate)->delete();
  $supplier=DB::table('partners')->insertGetId(['name'=>'Test supplier','type'=>'supplier','active'=>true,'identity_key'=>hash('sha256','test-supplier')]);
  $this->post('/approvals',['task_id'=>$first,'kind'=>'supplier_payment','approver_id'=>$ceo->id,'supplier_id'=>$supplier,'supplier_amount'=>'100','supplier_reference'=>'INV-TEST'])->assertRedirect()->assertSessionHasNoErrors();
  $gate=DB::table('approval_gates')->where('task_id',$first)->where('kind','supplier_payment')->value('id');
  $this->post('/approvals/'.$gate,['evidence'=>'Test approval'])->assertRedirect();
  $this->assertNotNull(DB::table('approval_gates')->find($gate)->approved_at);
  $svc->execute($reviewer,$first,S::Approved);
  $svc->execute($reviewer,$first,S::Closed);
  $svc->execute($worker,$tasks[1]->id,S::InProgress);
  $this->assertDatabaseHas('tasks',['id'=>$first,'status'=>'closed']);
  $this->assertDatabaseHas('tasks',['id'=>$tasks[1]->id,'status'=>'in_progress']);
  $this->assertDatabaseHas('task_events',['task_id'=>$first,'to_status'=>'approved','actor_id'=>$reviewer->id]);
  $this->assertDatabaseHas('employee_notifications',['task_id'=>$tasks[1]->id,'user_id'=>$worker->id]);
  $this->actingAs($worker)->post('/projects/'.$project.'/close',['evidence'=>'Test'])->assertForbidden();
  $this->actingAs($ceo)->from('/projects')->post('/projects/'.$project.'/close',['evidence'=>'Test'])->assertSessionHasErrors('project');
  foreach($tasks->slice(1) as $task){
   if($task->id!==$tasks[1]->id)$svc->execute($worker,$task->id,S::InProgress);
   $svc->execute($worker,$task->id,S::Submitted,'Evidence');
   $svc->execute($reviewer,$task->id,S::Approved);
   $svc->execute($reviewer,$task->id,S::Closed);
  }
  $this->actingAs($ceo)->post('/projects/'.$project.'/close',['evidence'=>'All stages verified'])->assertRedirect();
  $this->assertDatabaseHas('projects',['id'=>$project,'status'=>'closed','closed_by'=>$ceo->id,'closure_evidence'=>'All stages verified']);
  $this->assertNotNull(DB::table('projects')->find($project)->closed_at);
  $this->post('/projects/'.$project.'/close',['evidence'=>'Duplicate'])->assertSessionHasErrors('project');
 }
}
