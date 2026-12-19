<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
final class CatalogLifecycleTest extends TestCase {
 use RefreshDatabase;
 private function user(string $role):User {
 return User::findOrFail(DB::table('users')->insertGetId(['name'=>$role,'email'=>uniqid().'@example.test','password'=>Hash::make('TestPassword123!'),'role'=>$role,'active'=>true,'created_at'=>now(),'updated_at'=>now()]));
 }
 public function test_catalog_and_price_lifecycle():void {
 $ceo=$this->user('ceo');$employee=$this->user('employee');
 $item=['code'=>'svc-test','kind'=>'service','name_ar'=>'خدمة اختبار','category'=>'registration','active'=>1];
 $this->actingAs($employee)->get('/catalog')->assertForbidden();
 $this->post('/catalog',$item)->assertForbidden();
 $this->actingAs($ceo)->get('/catalog')->assertOk();
 $this->from('/catalog')->post('/catalog',$item)->assertRedirect('/catalog')->assertSessionHasNoErrors();
 $id=DB::table('catalog_items')->where('code','SVC-TEST')->value('id');$this->assertNotNull($id);
 $url='/catalog/'.$id;
 $this->from('/catalog')->post('/catalog',$item)->assertSessionHasErrors('code');
 $this->get($url)->assertOk()->assertSee('خدمة اختبار');
 $price=['currency'=>'EGP','price'=>'1000.00','cost'=>'600.00','fee_policy'=>'excluded','commission_percent'=>0,'effective_from'=>now()->subDay()->toDateString(),'source_reference'=>'Test only'];
 $this->actingAs($employee)->get($url)->assertForbidden();
 $this->post($url.'/prices',$price)->assertForbidden();
 $this->post($url.'/update',$item)->assertForbidden();
 $this->actingAs($ceo)->from($url)->post($url.'/prices',$price)->assertRedirect($url)->assertSessionHasNoErrors();
 $this->from($url)->post($url.'/prices',$price)->assertSessionHasErrors('effective_from');
 $future=$price;$future['effective_from']=now()->addDay()->toDateString();$future['price']='2000.00';
 $this->from($url)->post($url.'/prices',$future)->assertSessionHasNoErrors();
 $this->get($url)->assertOk()->assertSee('40.00%');
 $this->assertDatabaseCount('catalog_prices',2);
 $this->assertDatabaseHas('catalog_prices',['catalog_item_id'=>$id,'approved_by'=>$ceo->id,'price'=>1000]);
 $this->assertDatabaseHas('catalog_audit',['catalog_item_id'=>$id,'actor_id'=>$ceo->id,'event'=>'price_approved']);
 $item['active']=0;$this->from($url)->post($url.'/update',$item)->assertSessionHasNoErrors();
 $this->post($url.'/prices',$price)->assertStatus(422);
 $this->assertDatabaseCount('catalog_prices',2);
 $this->assertDatabaseCount('catalog_audit',4);
 }
}
