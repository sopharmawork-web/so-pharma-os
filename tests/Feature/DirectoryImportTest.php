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
 public function test_xlsx_partner_import_skips_duplicates_and_audits():void {
 $ceo=User::findOrFail(DB::table('users')->insertGetId(['name'=>'CEO','email'=>'ceo@example.test','password'=>Hash::make('TestPassword123!'),'role'=>'ceo','active'=>true]));
 $book=new \PhpOffice\PhpSpreadsheet\Spreadsheet();
 $book->getActiveSheet()->fromArray([['name','type','country','address','contact_name','email','phone','capabilities'],['Example Factory','factory','Egypt','','','','',''],[' example factory ','factory',' EGYPT ','','','','',''],['Example Factory','supplier','Egypt','','','','','']]);
 $path=tempnam(sys_get_temp_dir(),'directory');
 try {
 (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($book))->save($path);
 $file=new UploadedFile($path,'partners.xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',null,true);
 $this->actingAs($ceo)->post('/data-center/preview',['entity'=>'partners','file'=>$file])->assertRedirect('/data-center')->assertSessionHasNoErrors();
 $this->post('/data-center/commit',['token'=>session('data_preview')['token']])->assertRedirect('/data-center')->assertSessionHasNoErrors();
 $this->assertDatabaseCount('partners',2);
 $this->assertDatabaseHas('import_batches',['entity'=>'partners','inserted'=>2,'skipped'=>1]);
 $this->assertDatabaseCount('directory_audit',2);
 } finally {if(is_file($path))unlink($path);$book->disconnectWorksheets();}
 }
}
