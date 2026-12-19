<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
final class DirectoryManagementTest extends TestCase {
 use RefreshDatabase;
 private function user(string $role):User {
 return User::findOrFail(DB::table('users')->insertGetId(['name'=>$role,'email'=>uniqid().'@example.test','password'=>Hash::make('TestPassword123!'),'role'=>$role,'active'=>true,'created_at'=>now(),'updated_at'=>now()]));
 }
 public function test_client_and_partner_directory_lifecycle():void {
 $ceo=$this->user('ceo');$employee=$this->user('employee');
 $dept=DB::table('departments')->insertGetId(['name_ar'=>'اختبار','name_en'=>'Test','created_at'=>now(),'updated_at'=>now()]);
 foreach(['clients'=>['name'=>'Test Client','country'=>'Egypt','department_id'=>$dept,'active'=>1],'partners'=>['name'=>'Test Partner','country'=>'Egypt','type'=>'factory','active'=>1]] as $table=>$data){
 $url='/'.$table;
 $this->actingAs($employee)->get($url)->assertForbidden();
 $this->post($url,$data)->assertForbidden();
 $this->actingAs($ceo)->from($url)->post($url,$data)->assertRedirect($url)->assertSessionHasNoErrors();
 $id=DB::table($table)->where('name',$data['name'])->value('id');
 $this->assertNotNull($id);
 $this->get($url.'/'.$id)->assertOk();
 $duplicate=$data;$duplicate['name']=' '.strtolower($data['name']).' ';
 $this->from($url)->post($url,$duplicate)->assertSessionHasErrors('name');
 $this->assertDatabaseCount($table,1);
 $data['active']=0;
 $this->actingAs($employee)->post($url.'/'.$id.'/update',$data)->assertForbidden();
 $this->get($url.'/'.$id)->assertForbidden();
 $this->actingAs($ceo)->from($url.'/'.$id)->post($url.'/'.$id.'/update',$data)->assertRedirect($url.'/'.$id)->assertSessionHasNoErrors();
 $this->assertDatabaseHas($table,['id'=>$id,'active'=>0]);
 $key=$table==='clients'?'client_id':'partner_id';
 $this->assertDatabaseHas('directory_audit',[$key=>$id,'actor_id'=>$ceo->id,'event'=>'created']);
 $this->assertDatabaseHas('directory_audit',[$key=>$id,'actor_id'=>$ceo->id,'event'=>'updated']);
 $entry=DB::table('directory_audit')->where($key,$id)->where('event','updated')->first();
 $this->assertEquals(1,json_decode($entry->before,true)['active']);
 $this->assertEquals(0,json_decode($entry->after,true)['active']);
 $this->get($url.'/'.$id)->assertOk()->assertSee('سجل التعديلات');
 $this->assertDatabaseCount($table,1);
 }
 }
}
