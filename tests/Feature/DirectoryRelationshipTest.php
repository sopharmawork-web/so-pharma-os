<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
final class DirectoryRelationshipTest extends TestCase {
 use RefreshDatabase;
 public function test_assigned_employee_sees_only_related_records():void {
 $d=DB::table('departments')->insertGetId(['name_ar'=>'اختبار','name_en'=>'Test']);
 $u=User::findOrFail(DB::table('users')->insertGetId(['name'=>'Employee','email'=>'employee@example.test','password'=>Hash::make('TestPassword123!'),'role'=>'employee','department_id'=>$d]));
 $c=DB::table('clients')->insertGetId(['name'=>'Assigned Client','identity_key'=>hash('sha256',json_encode(['assigned client','',''],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)),'department_id'=>$d]);
 $p=DB::table('projects')->insertGetId(['title'=>'Assigned Project','client_id'=>$c,'department_id'=>$d,'owner_id'=>$u->id,'workflow_type'=>'manufacturing']);
 $a=DB::table('partners')->insertGetId(['name'=>'Assigned Factory','identity_key'=>hash('sha256',json_encode(['assigned factory','','factory'],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)),'type'=>'factory']);
 $b=DB::table('partners')->insertGetId(['name'=>'Hidden Factory','identity_key'=>hash('sha256',json_encode(['hidden factory','','factory'],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)),'type'=>'factory']);
 DB::table('project_partners')->insert(['project_id'=>$p,'partner_id'=>$a,'assigned_by'=>$u->id,'created_at'=>now()]);
 DB::table('tasks')->insert(['title'=>'Assigned Task','department_id'=>$d,'client_id'=>$c,'project_id'=>$p,'assignee_id'=>$u->id,'reviewer_id'=>$u->id,'created_by'=>$u->id]);
 $this->actingAs($u)->get('/clients/'.$c)->assertOk()->assertSee('Assigned Task');
 $this->get('/partners')->assertOk()->assertSee('Assigned Factory')->assertDontSee('Hidden Factory');
 $this->get('/partners/'.$a)->assertOk()->assertDontSee('تعديل بيانات الشريك');
 $this->get('/partners/'.$b)->assertNotFound();
 $this->post('/partners/'.$a.'/update',[])->assertForbidden();
 foreach([['clients',$c],['partners',$a],['projects',$p]] as [$table,$id]){
 try{DB::table($table)->where('id',$id)->delete();$this->fail('Related record deletion must be rejected: '.$table);}
 catch(\Illuminate\Database\QueryException $e){$this->assertDatabaseHas($table,['id'=>$id]);}
 }
 }
}
