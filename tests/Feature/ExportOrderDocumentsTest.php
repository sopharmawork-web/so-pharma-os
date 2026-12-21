<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

final class ExportOrderDocumentsTest extends TestCase
{
    use RefreshDatabase;

    private function fixture(): array
    {
        $dept=DB::table('departments')->insertGetId(['name_ar'=>'التصدير','name_en'=>'Export','active'=>true]);
        $make=fn($role,$email)=>User::findOrFail(DB::table('users')->insertGetId([
            'name'=>$role,'email'=>$email,'password'=>'fixture','role'=>$role,'department_id'=>$dept,'active'=>true,
        ]));
        $ceo=$make('ceo','owner@example.test');
        $accountant=$make('accountant','finance@example.test');
        $other=$make('accountant','otherfinance@example.test');
        $hr=$make('hr','hr@example.test');
        $client=DB::table('clients')->insertGetId(['name'=>'Sample Client','department_id'=>$dept,'identity_key'=>str_repeat('a',64),'active'=>true]);
        $project=DB::table('projects')->insertGetId(['title'=>'Pilot order','client_id'=>$client,'department_id'=>$dept,'owner_id'=>$accountant->id,'workflow_type'=>'export','status'=>'active']);
        return [$ceo,$accountant,$other,$hr,$project];
    }

    private function quote(string $mode='air'): array
    {
        $base=[
            'service_type'=>'shipping_only','paperwork'=>'client','currency'=>'EGP',
            'mode'=>$mode,'origin_country'=>'مصر','origin'=>'القاهرة','destination_country'=>'العراق','destination'=>'بغداد','package_count'=>30,
            'transit'=>'3 أيام تقديري','valid_until'=>now('Africa/Cairo')->addDays(7)->toDateString(),
            'delivery_terms'=>'المطار إلى المطار','payment_terms'=>'مقدم حسب الاتفاق',
            'terms'=>'التخليص غير مشمول','lines'=>[['kind'=>'service','label'=>'أجرة نقل','quantity'=>'300','unit'=>'كجم','price'=>'85.50']],
        ];
        return $base+match($mode) {
            'air'=>['actual_kg'=>'240','volumetric_kg'=>'300'],
            'sea'=>['sea_load'=>'LCL','sea_gross_kg'=>'240','sea_cbm'=>'1.50'],
            'road'=>['road_load'=>'FTL','road_gross_kg'=>'240','road_vehicle'=>'سيارة مغلقة'],
        };
    }

    private function pdf(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('issued.pdf',"%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF\n");
    }

    public function test_shipping_only_terms_validation_and_detailed_air_quote(): void
    {
        [$ceo,,,,$id]=$this->fixture();
        $p="/projects/$id/export-documents";
        $this->actingAs($ceo)->get($p)->assertOk()->assertSee('بلد المنشأ')->assertSee('شحن فقط لبضاعة العميل');
        $q=$this->quote();
        $goods=$q;
        $goods['lines'][0]['kind']='goods';
        $this->post($p.'/quote',$goods)->assertSessionHasErrors('lines.0.kind');
        $missing=$q;unset($missing['origin_country']);
        $this->post($p.'/quote',$missing)->assertSessionHasErrors('origin_country');
        $this->post($p.'/quote',$q)->assertRedirect($p)->assertSessionHasNoErrors();
        $this->get($p.'/print/quote')->assertNotFound();
        $this->post($p.'/approve')->assertRedirect($p)->assertSessionHasNoErrors();
        $this->get($p.'/print/quote')->assertOk()->assertSee('مصر')->assertSee('العراق')->assertSee('25,650.00')->assertSee('محتسب 300');
        $this->post($p.'/quote',$q)->assertSessionHasErrors('quote');
    }

    public function test_sea_and_road_have_separate_required_details(): void
    {
        [$ceo,,,,$id]=$this->fixture();
        $p="/projects/$id/export-documents";
        $this->actingAs($ceo);
        $sea=$this->quote('sea');$no=$sea;unset($no['sea_cbm']);
        $this->post($p.'/quote',$no)->assertSessionHasErrors('sea_cbm');
        $this->post($p.'/quote',$sea)->assertRedirect($p)->assertSessionHasNoErrors();
        $road=$this->quote('road');$no=$road;unset($no['road_vehicle']);
        $this->post($p.'/quote',$no)->assertSessionHasErrors('road_vehicle');
        $this->post($p.'/quote',$road)->assertRedirect($p)->assertSessionHasNoErrors();
        $this->get($p)->assertOk()->assertSee('بري');
    }

    public function test_approval_acceptance_and_private_accounting_reference(): void
    {
        Storage::fake('local');
        [$ceo,$accountant,$other,$hr,$id]=$this->fixture();
        $p="/projects/$id/export-documents";
        $this->actingAs($hr)->get($p)->assertForbidden();
        $this->actingAs($other)->get($p)->assertForbidden();
        $this->actingAs($accountant)->post($p.'/approve')->assertForbidden();
        $this->actingAs($ceo)->post($p.'/quote',$this->quote())->assertRedirect($p)->assertSessionHasNoErrors();
        $this->post($p.'/approve')->assertRedirect($p)->assertSessionHasNoErrors();
        $this->post($p.'/proforma')->assertSessionHasErrors('proforma');
        $this->post($p.'/acceptance',['acceptance_reference'=>'Customer confirmation fixture'])->assertRedirect($p)->assertSessionHasNoErrors();
        $this->post($p.'/proforma')->assertRedirect($p)->assertSessionHasNoErrors();
        $this->get($p.'/print/proforma')->assertOk()->assertSee('فاتورة مبدئية');
        $fields=['invoice_number'=>'FIN-001','invoice_date'=>now()->toDateString()];
        $this->actingAs($other)->post($p.'/invoice-reference',$fields+['invoice_file'=>$this->pdf()])->assertForbidden();
        $this->actingAs($accountant)->post($p.'/invoice-reference',$fields+['invoice_file'=>$this->pdf()])->assertRedirect($p)->assertSessionHasNoErrors();
        $d=DB::table('export_order_documents')->where('project_id',$id)->first();
        $this->assertEquals($accountant->id,$d->invoice_recorded_by);
        Storage::disk('local')->assertExists($d->invoice_path);
        $this->post($p.'/invoice-reference',$fields+['invoice_file'=>$this->pdf()])->assertSessionHasErrors('invoice_number');
        $this->get($p.'/invoice-file')->assertDownload('final-invoice-project-'.$id.'.pdf');
        $this->actingAs($other)->get($p.'/invoice-file')->assertForbidden();
    }
}
