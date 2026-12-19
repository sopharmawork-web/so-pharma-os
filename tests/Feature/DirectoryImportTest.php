<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\UploadedFile;
use App\Models\User;
final class DirectoryImportTest extends TestCase {
 use RefreshDatabase;
 public function test_import_skips_normalized_duplicates_and_preserves_audit():void {
 $ceo=User::findOrFail(DB::table('users')->insertGetId(['name'=>'CEO','email'=>'ceo@example.test','password'=>Hash::make('TestPassword123!'),'role'=>'ceo','active'=>true,'created_at'=>now(),'updated_at'=>now()]));
 $dept=DB::table('departments')->insertGetId(['name_ar'=>'اختبار','name_en'=>'Test','created_at'=>now(),'updated_at'=>now()]);
 $csv="name,country,email,phone,department_id\nExample,Egypt,,,{$dept}\n example , EGYPT ,,,{$dept}\n";
 $this->actingAs($ceo)->post('/data-center/preview',['entity'=>'clients','file'=>UploadedFile::fake()->createWithContent('clients.csv',$csv)])->assertRedirect('/data-center')->assertSessionHasNoErrors();
 $preview=session('data_preview');
 $this->post('/data-center/commit',['token'=>$preview['token']])->assertRedirect('/data-center');
 $this->assertDatabaseCount('clients',1);
 $this->assertDatabaseHas('import_batches',['entity'=>'clients','inserted'=>1,'skipped'=>1]);
 $this->assertDatabaseCount('directory_audit',1);
 $row=(array)DB::table('clients')->first();unset($row['id']);
 $this->assertNotEmpty($row['identity_key']);
 $this->expectException(\Illuminate\Database\UniqueConstraintViolationException::class);
 DB::table('clients')->insert($row);
 }
}
