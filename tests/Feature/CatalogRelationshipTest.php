<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
final class CatalogRelationshipTest extends TestCase {
 use RefreshDatabase;
 private function user($role){return User::findOrFail(DB::table('users')->insertGetId(['name'=>$role,'email'=>uniqid().'@example.test','password'=>Hash::make('TestPassword123!'),'role'=>$role,'active'=>1,'created_at'=>now(),'updated_at'=>now()]));}
 public function test_relationships():void{
 $ceo=$this->user('ceo');$employee=$this->user('employee');
 $dept=DB::table('departments')->insertGetId(['name_ar'=>'اختبار','name_en'=>'Test','created_at'=>now(),'updated_at'=>now()]);
 $this->actingAs($ceo)->post('/clients',['name'=>'Link Client','department_id'=>$dept,'active'=>1])->assertSessionHasNoErrors();
 $this->post('/partners',['name'=>'Link Factory','type'=>'factory','active'=>1])->assertSessionHasNoErrors();
 $client=DB::table('clients')->value('id');$partner=DB::table('partners')->value('id');
 $project=DB::table('projects')->insertGetId(['title'=>'Link Project','client_id'=>$client,'department_id'=>$dept,'owner_id'=>$ceo->id,'workflow_type'=>'manufacturing','status'=>'active','created_at'=>now(),'updated_at'=>now()]);
 $this->post('/catalog',['code'=>'LINK-TEST','kind'=>'service','name_ar'=>'Test service','category'=>'test','active'=>1])->assertSessionHasNoErrors();
 $id=DB::table('catalog_items')->value('id');$url='/catalog/'.$id;
 foreach(['clients'=>$client,'partners'=>$partner,'projects'=>$project] as $target=>$targetId){
 $data=['target'=>$target,'target_id'=>$targetId];
 $this->actingAs($employee)->post($url.'/link',$data)->assertForbidden();
 $this->actingAs($ceo)->from($url)->post($url.'/link',$data)->assertRedirect($url);
 $this->post($url.'/link',$data)->assertSessionHasNoErrors();
 $this->assertDatabaseCount('catalog_'.$target,1);
 }
 $this->get($url)->assertOk()->assertSee('Link Client')->assertSee('Link Factory')->assertSee('Link Project');
 $this->assertDatabaseCount('catalog_audit',4);
 $this->post($url.'/link',['target'=>'users','target_id'=>$ceo->id])->assertSessionHasErrors('target');
 $this->post($url.'/link',['target'=>'clients','target_id'=>999999])->assertNotFound();
 DB::table('partners')->where('id',$partner)->update(['active'=>0]);
 $this->post($url.'/link',['target'=>'partners','target_id'=>$partner])->assertStatus(422);
 }
}
