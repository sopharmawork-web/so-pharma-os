<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>المشروعات</title><link rel="stylesheet" href="{{ asset('css/enterprise.css') }}"></head><body>@include('partials.enterprise-admin-shell')
<div class="os-workspace">
<header class="os-workspace-head"><div><p class="os-section-label">مساحة العمل</p><h1>المشروعات</h1><p class="os-muted">تابع إنجاز كل مشروع ومواعيد التسليم.</p></div>
@if($admin)<a class="os-workspace-primary" href="#new-record" onclick="document.getElementById('new-record').open=true">مشروع جديد</a>@endif</header>
@if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
<div class="os-workspace-panel">
<header class="os-panel-title"><h2>قائمة المشروعات</h2><span class="os-muted">{{ $projects->total() }} سجل</span></header>
<div class="os-workspace-table" role="region" aria-label="جدول المشروعات" tabindex="0">
<table role="table"><thead role="rowgroup"><tr role="row"><th scope="col">المشروع</th><th scope="col">العميل</th><th scope="col">الحالة</th><th scope="col">موعد التسليم</th><th scope="col">المهام المعتمدة</th><th scope="col">الإجراءات</th></tr></thead><tbody role="rowgroup">
@forelse($projects as $p)
<tr role="row">
<th role="rowheader" scope="row" class="os-record-title">{{ $p->title }}<small>{{ ['registration'=>'تسجيل','manufacturing'=>'تصنيع','export'=>'تصدير'][$p->workflow_type] ?? $p->workflow_type }}</small></th>
<td role="cell"><span class="os-mobile-label" aria-hidden="true">العميل</span>{{ $p->client_name }}</td>
<td role="cell"><span class="os-mobile-label" aria-hidden="true">الحالة</span><span class="os-pill" data-state="{{ $p->status }}">{{ $p->status==='closed'?'مغلق':'نشط' }}</span></td>
<td role="cell"><span class="os-mobile-label" aria-hidden="true">موعد التسليم</span><bdi>{{ $p->due_date ?? '—' }}</bdi></td>
<td role="cell"><span class="os-mobile-label" aria-hidden="true">المهام المعتمدة</span><bdi>{{ $p->completed_count }} / {{ $p->task_count }}</bdi>@if($p->task_count>0)<progress class="os-progress" value="{{ $p->completed_count }}" max="{{ $p->task_count }}" aria-label="إنجاز المشروع"></progress><small class="os-muted">{{ round(100*$p->completed_count/$p->task_count) }}%</small>@endif</td>
<td role="cell" class="os-action-cell"><details class="os-record-actions"><summary>التفاصيل والإجراءات<span class="os-sr-only">: {{ $p->title }}</span></summary><div class="os-action-body">
@if($p->workflow_type==='export' && ($admin || auth()->user()->role==='accountant'))<p><a href="{{ route('export-documents.show',$p->id) }}">مستندات العرض والفاتورة</a></p>@endif
@if($admin && !$p->task_count && $p->status==='active')<details><summary>توليد مراحل المشروع</summary><form method="post" action="{{ url('/projects/'.$p->id.'/generate') }}">@csrf @foreach((new \App\Services\WorkflowCatalog)->steps($p->workflow_type,$p->workflow_version_id) as $i=>$step)<fieldset><legend>{{ $step }}</legend><label>المسؤول<select required name="steps[{{ $i }}][assignee_id]">@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach</select></label><label>المراجع<select required name="steps[{{ $i }}][reviewer_id]">@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach</select></label><label>الموعد بتوقيت القاهرة<input required type="datetime-local" name="steps[{{ $i }}][due_at]"></label></fieldset>@endforeach<button>اعتماد وتوليد المهام</button></form></details>@endif<p><span class="os-status {{ $p->status==='closed'?'closed':'' }}">{{ $p->status==='closed'?'مغلق':'نشط' }}</span></p>@if($p->status==='closed')<p>دليل الإغلاق: {{ $p->closure_evidence }}</p>@elseif($admin && $p->task_count)<form method="post" action="{{ url('/projects/'.$p->id.'/close') }}">@csrf<label>دليل الإغلاق النهائي<textarea name="evidence" required maxlength="4000"></textarea></label><button>إغلاق المشروع</button></form>@endif
</div></details></td>
</tr>
@empty
<tr role="row"><td role="cell" class="os-empty" colspan="6">لا توجد سجلات للعرض.</td></tr>
@endforelse
</tbody></table></div>
<div class="os-workspace-footer">{{ $projects->links() }}</div>
</div>
@if($admin)<details class="os-workspace-form" id="new-record" @if($errors->any()) open @endif><summary>مشروع جديد</summary>
<form method="post" action="/projects">@csrf<input name="title" required placeholder="اسم المشروع"><label>العميل<select name="client_id" required>@foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></label><label>المسؤول<select name="owner_id" required>@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach</select></label><select name="workflow_type"><option value="registration">تسجيل</option><option value="manufacturing">تصنيع</option><option value="export">تصدير</option></select><input type="date" name="due_date"><button>إنشاء مشروع</button></form>
</details>@endif
</div></main></div></body></html>
