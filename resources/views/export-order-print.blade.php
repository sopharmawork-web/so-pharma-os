<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $kind==='quote'?'عرض سعر':'فاتورة مبدئية' }} · SO PHARMA</title>
<style>
body{font-family:Tahoma,Arial,sans-serif;color:#152820;margin:1rem auto;padding:0 1rem;max-width:800px;line-height:1.5}
header{border-bottom:3px solid #19563c;margin-bottom:1rem;display:flex;justify-content:space-between;gap:.8rem;flex-wrap:wrap}
h1{font-size:1.65rem;margin:.5rem 0}table{border-collapse:collapse;width:100%;margin:1rem 0}
td,th{border:1px solid #cad5d0;padding:.45rem;text-align:start}th{background:#ebf2ee}
.amount{text-align:end;white-space:nowrap}dl{display:grid;grid-template-columns:auto 1fr;gap:.3rem .9rem}dd{margin:0}dt{font-weight:bold}
.box{overflow-x:auto}button{background:#19563c;color:white;padding:.55rem .8rem;border:0;border-radius:5px;cursor:pointer}
@media print{@page{size:A4;margin:14mm} .no-print{display:none}body{margin:0;padding:0}thead{display:table-header-group}tr{break-inside:avoid}}
</style></head><body>
@php($pro=$kind==='proforma')
@php($digits=$q['places'])
@php($amount=fn($v)=>number_format(intdiv($v,10**$digits),0).'.'.str_pad((string)($v%(10**$digits)),$digits,'0',STR_PAD_LEFT))
<header><div><strong>SO PHARMA</strong><h1>{{ $pro?'فاتورة مبدئية':'عرض سعر' }}</h1></div><div><p dir="ltr">{{ $pro?'PI':'QT' }}-{{ $p->id }}</p><p>{{ \Illuminate\Support\Carbon::parse($pro?$d->proforma_at:$d->quote_approved_at)->timezone('Africa/Cairo')->format('Y-m-d') }}</p></div></header>
<button type="button" class="no-print" onclick="window.print()">طباعة / حفظ PDF</button>
<dl>
<dt>العميل</dt><dd>{{ $q['client_name'] }}</dd>
<dt>الأوردر</dt><dd>{{ $q['project_title'] }}</dd>
<dt>الخدمة</dt><dd>{{ $type }} · {{ $paper }} · {{ $mode }}</dd>
<dt>من</dt><dd>{{ $q['origin_country'] }}، {{ $q['origin'] }}</dd>
<dt>إلى</dt><dd>{{ $q['destination_country'] }}، {{ $q['destination'] }}</dd>
<dt>عدد الطرود</dt><dd>{{ $q['package_count'] }}</dd>
@if(!empty($q['transit']))<dt>مدة النقل التقديرية</dt><dd>{{ $q['transit'] }}</dd>@endif
@if($q['mode']==='air')
<dt>أوزان الشحنة</dt><dd>فعلي {{ $q['actual_kg'] }} كجم / حجمي {{ $q['volumetric_kg'] }} كجم / محتسب {{ $q['chargeable_kg'] }} كجم</dd>
@if(!empty($q['air_dimensions']))<dt>أبعاد الطرود</dt><dd>{{ $q['air_dimensions'] }}</dd>@endif
@elseif($q['mode']==='sea')
<dt>تفاصيل الحمولة</dt><dd>{{ $q['sea_load'] }}، {{ $q['sea_gross_kg'] }} كجم. @if($q['sea_load']==='FCL'){{ $q['sea_container'] }}@else {{ $q['sea_cbm'] }} م³@endif</dd>
@else
<dt>تفاصيل الحمولة</dt><dd>{{ $q['road_load'] }}، {{ $q['road_vehicle'] }}، {{ $q['road_gross_kg'] }} كجم</dd>
@endif
<dt>التسليم</dt><dd>{{ $q['delivery_terms'] }}</dd>
<dt>الدفع</dt><dd>{{ $q['payment_terms'] }}</dd>
@if(!$pro)<dt>صالح حتى</dt><dd>{{ $q['valid_until'] }}</dd>@endif
<dt>العملة</dt><dd>{{ $q['currency'] }}</dd>
</dl>
<div class="box"><table><thead><tr><th>البند</th><th>الكمية</th><th>الوحدة</th><th class="amount">سعر الوحدة</th><th class="amount">الإجمالي</th></tr></thead>
<tbody>@foreach($q['lines'] as $l)<tr><td>{{ $l['label'] }}</td><td>{{ $l['quantity'] }}</td><td>{{ $l['unit'] }}</td><td class="amount">{{ $amount($l['price_minor']) }}</td><td class="amount">{{ $amount($l['total_minor']) }}</td></tr>@endforeach</tbody>
<tfoot><tr><th colspan="4">الإجمالي</th><th class="amount">{{ $amount($q['total_minor']) }} {{ $q['currency'] }}</th></tr></tfoot>
</table></div>
@if(!empty($q['terms']))<h2>ملاحظات ونطاق العرض</h2><p style="white-space:pre-line">{{ $q['terms'] }}</p>@endif
@if($pro)<p><strong>فاتورة مبدئية، وليست الفاتورة النهائية الصادرة من الحسابات.</strong></p>@endif
</body></html>
