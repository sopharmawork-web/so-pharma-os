<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
final class CatalogGuideImportTest extends TestCase {
 use RefreshDatabase;
 public function test_private_guide_import():void {
 $ceo=DB::table('users')->insertGetId(['name'=>'CEO','email'=>'guide@example.test','password'=>Hash::make('TestPassword123!'),'role'=>'ceo','active'=>1,'created_at'=>now(),'updated_at'=>now()]);
 $file=tempnam(sys_get_temp_dir(),'guide');
 try{
 $header="code,name_ar,category,price,fee_policy,commission_percent,effective_from,terms,source_reference\n";
 $rows="TEST-01,Test service,TEST,123.45,excluded,3,2026-01-01,Test terms,Test reference\nTEST-02,Quote only,TEST,,not_applicable,0,2026-01-01,Quote required,Test reference\n";
 file_put_contents($file,$header.$rows);
 $args=['file'=>$file,'--ceo'=>$ceo];
 $this->artisan('catalog:import-guide',$args)->assertExitCode(0);
 $this->assertDatabaseCount('catalog_items',0);
 $this->artisan('catalog:import-guide',$args+['--apply'=>true])->assertExitCode(0);
 $this->assertDatabaseCount('catalog_items',2);
 $this->assertDatabaseCount('catalog_prices',1);
 $this->assertDatabaseCount('catalog_audit',3);
 $this->assertDatabaseHas('catalog_prices',['price'=>123.45,'commission_percent'=>3,'approved_by'=>$ceo]);
 $this->artisan('catalog:import-guide',$args+['--apply'=>true])->assertExitCode(0);
 $this->assertDatabaseCount('catalog_audit',3);
 file_put_contents($file,$header.$rows.$rows);
 $this->artisan('catalog:import-guide',$args+['--apply'=>true])->assertExitCode(1);
 $this->assertDatabaseCount('catalog_items',2);
 }finally{unlink($file);}
 }
}
