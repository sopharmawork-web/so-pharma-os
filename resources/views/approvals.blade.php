<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>الاعتمادات</title><link rel="stylesheet" href="{{ asset('css/enterprise.css') }}"></head><body>@include('partials.enterprise-admin-shell')
<div class="os-workspace">
<header class="os-workspace-head"><div><p class="os-section-label">مساحة العمل</p><h1>الاعتمادات</h1><p class="os-muted">الاعتماد وتسجيل الصرف خطوتان منفصلتان.</p></div>
@if($admin)<a class="os-workspace-primary" href="#new-record" onclick="document.getElementById('new-record').open=true">طلب اعتماد جديد</a>@endif</header>
@if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
<div class="os-workspace-panel">
<header class="os-panel-title"><h2>قائمة الاعتمادات</h2><span class="os-muted">{{ $gates->total() }} سجل</span></header>
<div class="os-workspace-table" role="region" aria-label="جدول الاعتمادات" tabindex="0">
<table role="table"><thead role="rowgroup"><tr role="row"><th scope="col">الطلب</th><th scope="col">النوع</th><th scope="col">الحالة</th><th scope="col">الإجراءات</th></tr></thead><tbody role="rowgroup">
@forelse($gates as $g)
<tr role="row">
<th role="rowheader" scope="row" class="os-record-title">{{ $g->title }}</th>
<td role="cell"><span class="os-mobile-label" aria-hidden="true">النوع</span>{{ $kinds[$g->kind] ?? $g->kind }}</td>
<td role="cell"><span class="os-mobile-label" aria-hidden="true">الحالة</span>@php($paid = $g->approved_at && $admin && in_array($g->kind,['supplier_payment','salary_advance_over_limit','salary_advance_within_limit'],true) && $g->disbursed_at)
<span class="os-pill" data-state="{{ $paid ? 'closed' : ($g->approved_at ? 'approved' : 'submitted') }}">{{ $paid ? 'تم تسجيل الصرف' : ($g->approved_at ? 'معتمد' : 'بانتظار الاعتماد') }}</span></td>
<td role="cell" class="os-action-cell"><details class="os-record-actions"><summary>التفاصيل والإجراءات<span class="os-sr-only">: {{ $g->title }}</span></summary><div class="os-action-body">
@if($g->kind==='supplier_payment')<p>{{ $g->supplier_name }} — {{ $g->supplier_amount }} EGP — {{ $g->supplier_reference }}</p>@endif @if($g->approved_at)<p>معتمد {{ $g->approved_at }}</p>@if($admin && in_array($g->kind,['supplier_payment','salary_advance_over_limit','salary_advance_within_limit'],true)) @if($g->disbursed_at)<p>تم تسجيل الصرف {{ $g->disbursed_at }}</p>@else<form method="post" action="/approvals/{{ $g->id }}/disburse">@csrf<label>مرجع الصرف<input name="reference" required maxlength="200"></label><button>تسجيل الصرف</button></form>@endif @endif@elseif($g->approver_id==auth()->id())<form method="post" action="/approvals/{{ $g->id }}">@csrf<textarea name="evidence" required placeholder="دليل الاعتماد"></textarea><button>اعتماد</button></form>@else<p>بانتظار الاعتماد</p>@endif
</div></details></td>
</tr>
@empty
<tr role="row"><td role="cell" class="os-empty" colspan="4">لا توجد سجلات للعرض.</td></tr>
@endforelse
</tbody></table></div>
<div class="os-workspace-footer">{{ $gates->links() }}</div>
</div>
@if($admin)<details class="os-workspace-form" id="new-record" @if($errors->any()) open @endif><summary>طلب اعتماد جديد</summary>
<form method="post" action="/approvals">@csrf<select name="task_id" required>@foreach($tasks as $t)<option value="{{ $t->id }}">{{ $t->title }}</option>@endforeach</select><select name="kind">@foreach($requestKinds as $k=>$v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select><select name="approver_id">@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach</select><label>قيمة السلفة (للسلف فقط)<input name="advance_amount" type="number" min="0.01" step="0.01"></label><fieldset><legend>بيانات دفعة المورد (بالجنيه المصري)</legend><label>المورد أو المصنع<select name="supplier_id"><option value="">اختر</option>@foreach($suppliers as $supplier)<option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach</select></label><label>المبلغ<input name="supplier_amount" type="number" min="0.01" step="0.01"></label><label>مرجع الفاتورة أو الطلب<input name="supplier_reference" maxlength="200"></label></fieldset><p>يتم احتساب حد السلفة من الراتب المعتمد للشهر الحالي.</p><a href="/payroll">سجل الرواتب المعتمدة</a><button>إضافة اعتماد إلزامي</button></form>
</details>@endif
</div></main></div></body></html>
