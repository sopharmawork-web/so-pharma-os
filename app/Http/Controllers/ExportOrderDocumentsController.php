<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

final class ExportOrderDocumentsController
{
    private const DECIMALS = ['EGP'=>2, 'USD'=>2, 'EUR'=>2, 'SAR'=>2, 'AED'=>2, 'OMR'=>3];
    private const TYPES = ['shipping_only'=>'شحن فقط لبضاعة العميل', 'full_export'=>'تصدير متكامل'];
    private const MODES = ['air'=>'جوي', 'sea'=>'بحري', 'road'=>'بري'];
    private const PAPERS = ['client'=>'أوراق العميل', 'company'=>'أوراق سو فارما'];

    public function show(Request $r, int $project)
    {
        [$p, $a] = $this->project($r, $project);
        $d = $this->record($project);
        return response()->view('export-order-documents', [
            'p'=>$p, 'd'=>$d, 'q'=>$this->data($d), 'ceo'=>$a->role==='ceo',
            'types'=>self::TYPES, 'papers'=>self::PAPERS, 'modes'=>self::MODES, 'currencies'=>array_keys(self::DECIMALS),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function quote(Request $r, int $project)
    {
        $this->project($r, $project, true);
        $v = $r->validate([
            'service_type'=>['required',Rule::in(array_keys(self::TYPES))],
            'paperwork'=>['required',Rule::in(array_keys(self::PAPERS))],
            'currency'=>['required',Rule::in(array_keys(self::DECIMALS))],
            'mode'=>['required',Rule::in(array_keys(self::MODES))],
            'origin_country'=>'required|string|max:80',
            'origin'=>'required|string|max:150',
            'destination_country'=>'required|string|max:80',
            'destination'=>'required|string|max:150',
            'package_count'=>'required|integer|min:1|max:100000',
            'transit'=>'nullable|string|max:120',
            'actual_kg'=>'exclude_unless:mode,air|required|numeric|gt:0|max:1000000|decimal:0,3',
            'volumetric_kg'=>'exclude_unless:mode,air|required|numeric|gt:0|max:1000000|decimal:0,3',
            'air_dimensions'=>'nullable|exclude_unless:mode,air|string|max:250',
            'sea_load'=>'exclude_unless:mode,sea|required|in:FCL,LCL',
            'sea_container'=>'exclude_unless:mode,sea|nullable|required_if:sea_load,FCL|string|max:100',
            'sea_cbm'=>'exclude_unless:mode,sea|nullable|required_if:sea_load,LCL|numeric|gt:0|max:1000000|decimal:0,3',
            'sea_gross_kg'=>'exclude_unless:mode,sea|required|numeric|gt:0|max:1000000|decimal:0,3',
            'road_load'=>'exclude_unless:mode,road|required|in:FTL,LTL',
            'road_vehicle'=>'exclude_unless:mode,road|required|string|max:120',
            'road_gross_kg'=>'exclude_unless:mode,road|required|numeric|gt:0|max:1000000|decimal:0,3',
            'delivery_terms'=>'required|string|max:300',
            'payment_terms'=>'required|string|max:400',
            'terms'=>'nullable|string|max:1500',
            'valid_until'=>'required|date_format:Y-m-d|after_or_equal:today',
            'lines'=>'required|array|min:1|max:20',
            'lines.*'=>'required|array:kind,label,quantity,unit,price',
            'lines.*.kind'=>'required|in:goods,service',
            'lines.*.label'=>'required|string|max:180',
            'lines.*.quantity'=>['required','regex:/^(?:0|[1-9][0-9]{0,5})(?:\.[0-9]{1,3})?$/D'],
            'lines.*.unit'=>'required|string|max:28',
            'lines.*.price'=>['required','regex:/^(?:0|[1-9][0-9]{0,7})(?:\.[0-9]{1,3})?$/D'],
        ]);
        if ($v['mode']==='air') $v['chargeable_kg']=max((float)$v['actual_kg'],(float)$v['volumetric_kg']);
        $places = self::DECIMALS[$v['currency']];
        $total = 0;
        foreach ($v['lines'] as $i => &$l) {
            if ($v['service_type']==='shipping_only' && $l['kind']==='goods') {
                $this->invalid("lines.$i.kind", 'أوردر الشحن فقط لا يشمل بيع بضاعة العميل.');
            }
            $qty=$this->scaled($l['quantity'],3);
            if ($qty<1) $this->invalid("lines.$i.quantity", 'الكمية لازم تكون أكبر من صفر.');
            if (strlen(explode('.', $l['price'], 2)[1] ?? '')>$places) {
                $this->invalid("lines.$i.price", 'عدد الكسور أكبر من المسموح للعملة المختارة.');
            }
            $l['price_minor']=$this->scaled($l['price'],$places);
            $l['total_minor']=intdiv($qty,1000)*$l['price_minor']+intdiv(($qty%1000)*$l['price_minor']+500,1000);
            $total+=$l['total_minor'];
        }
        unset($l);
        if ($total<1) $this->invalid('lines','إجمالي العرض لازم يكون أكبر من صفر.');
        $v['total_minor']=$total;
        $v['places']=$places;
        DB::transaction(function () use ($r,$project,$v) {
            [$p,$a]=$this->project($r,$project,true,true);
            $d=$this->record($project);
            if ($d?->quote_approved_at) $this->invalid('quote','العرض المعتمد محفوظ ولا يمكن تعديله.');
            $v['client_name']=DB::table('clients')->where('id',$p->client_id)->value('name');
            $v['project_title']=$p->title;
            $fields=[
                'quote'=>json_encode($v,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),
                'service_type'=>$v['service_type'], 'paperwork'=>$v['paperwork'],
                'prepared_by'=>$a->id, 'updated_at'=>now(),
            ];
            if ($d) DB::table('export_order_documents')->where('project_id',$project)->update($fields);
            else DB::table('export_order_documents')->insert($fields+['project_id'=>$project,'created_at'=>now()]);
        });
        return $this->done($project,'حُفظت مسودة عرض السعر.');
    }

    public function approve(Request $r,int $project)
    {
        DB::transaction(function () use ($r,$project) {
            [, $a]=$this->project($r,$project,true,true);
            $d=$this->record($project);
            if (!$d || $d->quote_approved_at) $this->invalid('quote','لا يوجد عرض في انتظار الاعتماد.');
            $this->requireCurrent($d);
            $this->update($project,['quote_approved_at'=>now(),'quote_approved_by'=>$a->id]);
        });
        return $this->done($project,'اعتُمد عرض السعر.');
    }

    public function acceptance(Request $r,int $project)
    {
        $this->project($r,$project,true);
        $v=$r->validate(['acceptance_reference'=>'required|string|max:255']);
        DB::transaction(function () use ($r,$project,$v) {
            [, $a]=$this->project($r,$project,true,true);
            $d=$this->record($project);
            if (!$d?->quote_approved_at || $d->accepted_at) $this->invalid('acceptance','اعتمد العرض أولًا ولا تسجل الموافقة مرتين.');
            $this->requireCurrent($d);
            $this->update($project,['acceptance_reference'=>$v['acceptance_reference'],'accepted_at'=>now(),'accepted_by'=>$a->id]);
        });
        return $this->done($project,'سُجلت موافقة العميل ومرجعها.');
    }

    public function proforma(Request $r,int $project)
    {
        DB::transaction(function () use ($r,$project) {
            [, $a]=$this->project($r,$project,true,true);
            $d=$this->record($project);
            if (!$d?->accepted_at || !$d->quote_approved_at || $d->proforma_at) $this->invalid('proforma','سجّل موافقة العميل على العرض قبل تجهيز البروفورما.');
            $this->update($project,['proforma_at'=>now(),'proforma_by'=>$a->id]);
        });
        return $this->done($project,'جُهزت الفاتورة المبدئية.');
    }

    public function invoice(Request $r,int $project)
    {
        $this->project($r,$project);
        $v=$r->validate([
            'invoice_number'=>['required','string','max:80','regex:/^[\pL\pN][\pL\pN._\/-]*$/uD'],
            'invoice_date'=>'required|date_format:Y-m-d|before_or_equal:today',
            'invoice_file'=>'required|file|mimes:pdf|max:8192',
        ]);
        $key=mb_strtoupper($v['invoice_number'],'UTF-8');
        $file=$r->file('invoice_file');
        $stored=null;
        try {
            DB::transaction(function () use ($r,$project,$v,$key,$file,&$stored) {
                [, $a]=$this->project($r,$project,false,true);
                $d=$this->record($project);
                if (!$d?->proforma_at || $d->invoice_number) $this->invalid('invoice_number','جهز البروفورما أولًا. لا يمكن تسجيل فاتورة ثانية داخل نفس الأوردر.');
                if (DB::table('export_order_documents')->where('invoice_key',$key)->exists()) $this->invalid('invoice_number','رقم الفاتورة مسجل على أوردر آخر.');
                $stored=$file->storeAs('export-invoices/'.$project, Str::uuid().'.pdf', 'local');
                if (!$stored) $this->invalid('invoice_file','الملف لم يُحفظ. أعد المحاولة.');
                $this->update($project,['invoice_number'=>$v['invoice_number'],'invoice_key'=>$key,
                    'invoice_date'=>$v['invoice_date'],'invoice_path'=>$stored,'invoice_recorded_at'=>now(),'invoice_recorded_by'=>$a->id]);
            });
        } catch (\Throwable $e) {
            if ($stored) Storage::disk('local')->delete($stored);
            if ($e instanceof \Illuminate\Database\UniqueConstraintViolationException) $this->invalid('invoice_number','رقم الفاتورة مسجل بالفعل.');
            throw $e;
        }
        return $this->done($project,'سُجلت فاتورة الحسابات ومرفقها. لم تُصدر فاتورة جديدة.');
    }

    public function download(Request $r,int $project)
    {
        $this->project($r,$project);
        $d=$this->record($project);
        abort_unless($d?->invoice_path && Storage::disk('local')->exists($d->invoice_path),404);
        return Storage::disk('local')->download($d->invoice_path,'final-invoice-project-'.$project.'.pdf',
            ['Content-Type'=>'application/pdf','X-Content-Type-Options'=>'nosniff','Cache-Control'=>'private, no-store']);
    }

    public function printable(Request $r,int $project,string $kind)
    {
        [$p]=$this->project($r,$project);
        $d=$this->record($project);
        abort_unless($d && ($kind==='quote' ? $d->quote_approved_at : $d->proforma_at),404);
        $q=$this->data($d);
        return response()->view('export-order-print', [
            'p'=>$p,'d'=>$d,'q'=>$q,'kind'=>$kind,'type'=>self::TYPES[$d->service_type],
            'paper'=>self::PAPERS[$d->paperwork],'mode'=>self::MODES[$q['mode']],
        ])->header('Cache-Control','private, no-store');
    }

    private function project(Request $r,int $id,bool $ceo=false,bool $mutating=false):array
    {
        $a=$r->user();
        abort_unless($a->active && in_array($a->role,['ceo','accountant'],true) && (!$ceo || $a->role==='ceo'),403);
        $query=DB::table('projects')->where('workflow_type','export');
        if ($mutating) $query->lockForUpdate();
        $p=$query->find($id);
        abort_unless($p,404);
        if ($a->role!=='ceo') {
            $assigned=(int)$p->owner_id===(int)$a->id || DB::table('tasks')->where('project_id',$id)
                ->where(fn($q)=>$q->where('assignee_id',$a->id)->orWhere('reviewer_id',$a->id))->exists();
            abort_unless($assigned,403);
        }
        if ($mutating && $p->status!=='active') $this->invalid('project','الأوردر مغلق.');
        return [$p,$a];
    }

    private function record(int $p):?object { return DB::table('export_order_documents')->where('project_id',$p)->first(); }
    private function data(?object $d):array { return $d ? json_decode($d->quote,true,512,JSON_THROW_ON_ERROR) : []; }
    private function update(int $p,array $v):void { DB::table('export_order_documents')->where('project_id',$p)->update($v+['updated_at'=>now()]); }
    private function done(int $p,string $s) { return redirect()->route('export-documents.show',['project'=>$p])->with('status',$s); }
    private function invalid(string $k,string $s):never { throw ValidationException::withMessages([$k=>$s]); }
    private function requireCurrent(object $d):void
    {
        if ($this->data($d)['valid_until'] < now('Africa/Cairo')->toDateString()) $this->invalid('quote','انتهت صلاحية عرض السعر.');
    }
    private function scaled(string $s,int $places):int
    {
        [$whole,$fraction]=array_pad(explode('.',$s,2),2,'');
        return (int)$whole*(10**$places)+(int)str_pad($fraction,$places,'0');
    }
}
