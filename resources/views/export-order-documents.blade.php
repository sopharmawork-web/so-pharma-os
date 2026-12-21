<!doctype html>
<html lang="ar" dir="rtl"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>مستندات أوردر التصدير</title>
<link rel="stylesheet" href="{{ asset('css/enterprise.css') }}">
<style>
.doc-card{border:1px solid #c9d9d2;border-radius:12px;padding:1rem;margin:1rem 0;background:#fff}.doc-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,190px),1fr));gap:.75rem}.doc-grid label{display:grid;gap:.4rem;margin:0}.doc-grid :is(input,select,textarea){width:100%;min-width:0}.doc-notice{color:#1b553c;background:#e8f4ee;padding:.7rem;border-radius:8px}.doc-error{color:#9d2525}.doc-line{margin:.6rem 0;padding:.7rem;border:1px solid #dce6e1;border-radius:8px}.doc-card [hidden]{display:none!important}
</style></head><body>
@include('partials.enterprise-admin-shell')
<div class="os-workspace"><a href="{{ url('/projects') }}">المشروعات</a>
<h1>مستندات أوردر التصدير #{{ $p->id }}</h1><p>{{ $p->title }}</p>
@if(session('status')) <p role="status" class="doc-notice">{{ session('status') }}</p> @endif
@if($errors->any()) <ul class="doc-error" role="alert">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul> @endif
@php($active=$p->status==='active')
<section class="doc-card"><h2>1. عرض السعر</h2>
@if($d)
<p>{{ $types[$d->service_type] }} · {{ $papers[$d->paperwork] }} · {{ $modes[$q['mode']] }} · صلاحيته لغاية {{ $q['valid_until'] }}.</p>
<p>الإجمالي <b>{{ number_format(intdiv($q['total_minor'],10**$q['places']),0).'.'.str_pad((string)($q['total_minor']%(10**$q['places'])),$q['places'],'0',STR_PAD_LEFT) }} {{ $q['currency'] }}</b></p>
@endif
@if($d?->quote_approved_at)
<p>عرض معتمد ومسجّل باسم العميل عند الاعتماد.</p>
<a href="{{ route('export-documents.print',['project'=>$p->id,'kind'=>'quote']) }}">فتح العرض للطباعة أو الحفظ PDF</a>
@elseif($ceo && $active)
<form method="post" action="{{ route('export-documents.quote',$p->id) }}" id="export-quote-form">
@csrf
<div class="doc-grid">
<label>نوع الأوردر<select name="service_type" required>@foreach($types as $key=>$label)<option value="{{ $key }}" @selected(old('service_type',$d?->service_type)===$key)>{{ $label }}</option>@endforeach</select></label>
<label>الأوراق المستخدمة<select name="paperwork" required><option value="">اختر</option>@foreach($papers as $key=>$label)<option value="{{ $key }}" @selected(old('paperwork',$d?->paperwork)===$key)>{{ $label }}</option>@endforeach</select></label>
<label>وسيلة الشحن<select name="mode" id="export-mode" required>@foreach($modes as $key=>$label)<option value="{{ $key }}" @selected(old('mode',$q['mode']??'air')===$key)>{{ $label }}</option>@endforeach</select></label>
<label>العملة<select name="currency" required>@foreach($currencies as $currency)<option @selected(old('currency',$q['currency']??'EGP')===$currency)>{{ $currency }}</option>@endforeach</select></label>
<label>بلد المنشأ<input name="origin_country" maxlength="80" required value="{{ old('origin_country',$q['origin_country']??'') }}"></label>
<label>المنشأ / مطار أو ميناء أو نقطة استلام<input name="origin" maxlength="150" required value="{{ old('origin',$q['origin']??'') }}"></label>
<label>بلد الوجهة<input name="destination_country" maxlength="80" required value="{{ old('destination_country',$q['destination_country']??'') }}"></label>
<label>الوجهة / مطار أو ميناء أو نقطة تسليم<input name="destination" maxlength="150" required value="{{ old('destination',$q['destination']??'') }}"></label>
<label>عدد الطرود<input type="number" name="package_count" min="1" max="100000" required value="{{ old('package_count',$q['package_count']??'') }}"></label>
<label>مدة النقل التقديرية<input name="transit" maxlength="120" value="{{ old('transit',$q['transit']??'') }}"></label>
<label>صلاحية العرض حتى<input type="date" name="valid_until" required value="{{ old('valid_until',$q['valid_until']??'') }}"></label>
<label>شروط ونطاق التسليم<input name="delivery_terms" maxlength="300" required value="{{ old('delivery_terms',$q['delivery_terms']??'') }}"></label>
<label>شروط الدفع<input name="payment_terms" maxlength="400" required value="{{ old('payment_terms',$q['payment_terms']??'') }}"></label>
</div>
<fieldset data-export-mode="air" class="doc-grid"><legend>تفاصيل الشحن الجوي</legend>
<label>الوزن الفعلي بالكيلو<input type="number" step=".001" min=".001" name="actual_kg" data-required value="{{ old('actual_kg',$q['actual_kg']??'') }}"></label>
<label>الوزن الحجمي بالكيلو<input type="number" step=".001" min=".001" name="volumetric_kg" data-required value="{{ old('volumetric_kg',$q['volumetric_kg']??'') }}"></label>
<label>أبعاد الطرود وطريقة الاحتساب إن لزم<input name="air_dimensions" maxlength="250" value="{{ old('air_dimensions',$q['air_dimensions']??'') }}"></label>
<p>العرض يبيّن الوزن المحتسب، وهو الأكبر من الفعلي والحجمي. أضف سعر الشحن والمصاريف كبنود منفصلة.</p></fieldset>
<fieldset data-export-mode="sea" class="doc-grid"><legend>تفاصيل الشحن البحري</legend>
<label>نوع الحمولة<select name="sea_load" data-required><option value="FCL" @selected(old('sea_load',$q['sea_load']??'')==='FCL')>حاوية كاملة (FCL)</option><option value="LCL" @selected(old('sea_load',$q['sea_load']??'')==='LCL')>شحن مجمّع (LCL)</option></select></label>
<label>الحاويات: العدد والمقاس للـFCL<input name="sea_container" maxlength="100" value="{{ old('sea_container',$q['sea_container']??'') }}"></label>
<label>الحجم بالمتر المكعب للـLCL<input type="number" min=".001" step=".001" name="sea_cbm" value="{{ old('sea_cbm',$q['sea_cbm']??'') }}"></label>
<label>الوزن الإجمالي بالكيلو<input type="number" min=".001" step=".001" name="sea_gross_kg" data-required value="{{ old('sea_gross_kg',$q['sea_gross_kg']??'') }}"></label></fieldset>
<fieldset data-export-mode="road" class="doc-grid"><legend>تفاصيل الشحن البري</legend>
<label>نوع الحمولة<select name="road_load" data-required><option value="FTL" @selected(old('road_load',$q['road_load']??'')==='FTL')>سيارة كاملة (FTL)</option><option value="LTL" @selected(old('road_load',$q['road_load']??'')==='LTL')>شحن مجمّع (LTL)</option></select></label>
<label>نوع السيارة وظروف النقل<input name="road_vehicle" data-required maxlength="120" value="{{ old('road_vehicle',$q['road_vehicle']??'') }}"></label>
<label>الوزن الإجمالي بالكيلو<input type="number" min=".001" step=".001" name="road_gross_kg" data-required value="{{ old('road_gross_kg',$q['road_gross_kg']??'') }}"></label></fieldset>
<label>بنود مشمولة أو مستثناة وأي ملاحظات<textarea name="terms" maxlength="1500">{{ old('terms',$q['terms']??'') }}</textarea></label>
<h3>بنود العرض</h3><p>كل مصروف في بند منفصل. «شحن فقط» لا يتضمن ثمن بضاعة العميل.</p>
<div id="export-line-list">
@foreach(old('lines',$q['lines']??[[]]) as $i=>$row)
<div class="doc-line doc-grid">
<label>نوع البند<select name="lines[{{ $i }}][kind]"><option value="service" @selected(($row['kind']??'')==='service')>خدمة / مصروف</option><option value="goods" @selected(($row['kind']??'')==='goods')>منتج</option></select></label>
<label>البيان<input name="lines[{{ $i }}][label]" maxlength="180" required value="{{ $row['label']??'' }}"></label>
<label>الكمية<input type="number" min=".001" step=".001" required name="lines[{{ $i }}][quantity]" value="{{ $row['quantity']??'' }}"></label>
<label>الوحدة<input name="lines[{{ $i }}][unit]" maxlength="28" required value="{{ $row['unit']??'' }}"></label>
<label>سعر الوحدة<input type="number" min="0" step=".001" required name="lines[{{ $i }}][price]" value="{{ $row['price']??'' }}"></label>
<button type="button" data-remove-line>حذف البند من المسودة</button>
</div>
@endforeach
</div>
<button type="button" id="export-new-line">أضف بند</button>
<button type="submit">حفظ المسودة</button>
</form>
@if($d)
<form method="post" action="{{ route('export-documents.approve',$p->id) }}">@csrf
<p>راجع الإجمالي والشروط قبل الاعتماد. القيم لن تتغير بعد الاعتماد.</p><button>اعتماد عرض السعر المحفوظ</button>
</form>
@endif
@else <p>لا يوجد عرض معتمد.</p> @endif
</section>
<section class="doc-card"><h2>2. موافقة العميل والفاتورة المبدئية</h2>
@if($d?->accepted_at)<p>الموافقة مسجّلة: {{ $d->acceptance_reference }}</p>
@elseif($ceo && $active && $d?->quote_approved_at)
<form method="post" action="{{ route('export-documents.acceptance',$p->id) }}">@csrf<label>مرجع موافقة العميل (مثل تاريخ الرسالة أو رقمها)<input name="acceptance_reference" required maxlength="255"></label><button>تسجيل الموافقة</button></form>
@else<p>يلزم اعتماد عرض السعر ثم تسجيل موافقة العميل.</p>@endif
@if($d?->proforma_at)
<a href="{{ route('export-documents.print',['project'=>$p->id,'kind'=>'proforma']) }}">فتح البروفورما للطباعة أو الحفظ PDF</a>
@elseif($ceo && $active && $d?->accepted_at)
<form method="post" action="{{ route('export-documents.proforma',$p->id) }}">@csrf<button>تجهيز البروفورما</button></form>
@endif
</section>
<section class="doc-card"><h2>3. الفاتورة النهائية الصادرة من الحسابات</h2>
<p>السيستم يسجّل رقم الفاتورة ومرفقها فقط، ولا يصدر فاتورة محاسبية جديدة.</p>
@if($d?->invoice_number)
<p>رقم {{ $d->invoice_number }} · {{ $d->invoice_date }}</p><a href="{{ route('export-documents.download',$p->id) }}">تنزيل مرفق الفاتورة</a>
@elseif($active && $d?->proforma_at)
<form method="post" enctype="multipart/form-data" action="{{ route('export-documents.invoice',$p->id) }}">@csrf
<div class="doc-grid"><label>رقم الفاتورة<input name="invoice_number" maxlength="80" required></label>
<label>تاريخ الإصدار<input type="date" name="invoice_date" required></label>
<label>ملف الفاتورة PDF<input type="file" name="invoice_file" accept="application/pdf,.pdf" required></label></div>
<button>ربط الفاتورة بالأوردر</button></form>
@endif
</section>
</div></main></div>
<script>
(() => {
const form=document.getElementById('export-quote-form'); if(!form) return;
const mode=document.getElementById('export-mode'), list=document.getElementById('export-line-list'), add=document.getElementById('export-new-line');
const refresh=()=>{form.querySelectorAll('[data-export-mode]').forEach(group=>{const active=group.dataset.exportMode===mode.value;group.hidden=!active;group.disabled=!active;group.querySelectorAll('[data-required]').forEach(e=>e.required=active);});};
mode.addEventListener('change',refresh);refresh();
const rename=()=>{[...list.children].forEach((line,i)=>line.querySelectorAll('[name]').forEach(e=>{e.name=e.name.replace(/^lines\[\d+\]/,'lines['+i+']');}));add.disabled=list.children.length>=20;};
const lineTemplate=list.firstElementChild.cloneNode(true);
add.addEventListener('click',()=>{if(list.children.length>=20)return;const el=lineTemplate.cloneNode(true);el.querySelectorAll('input').forEach(x=>x.value='');el.querySelectorAll('select').forEach(x=>x.selectedIndex=0);list.append(el);rename();el.querySelector('input').focus();});
list.addEventListener('click',e=>{if(e.target.matches('[data-remove-line]')&&list.children.length>1){e.target.closest('.doc-line').remove();rename();}});rename();
})();
</script></body></html>
