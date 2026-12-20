<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>المهام</title><link rel="stylesheet" href="{{ asset('css/enterprise.css') }}"></head><body>@include('partials.enterprise-admin-shell')
<div class="os-workspace">
<header class="os-workspace-head"><div><p class="os-section-label">مساحة العمل</p><h1>المهام</h1><p class="os-muted">تابع حالة المهمة والإسناد وموعد التسليم من مكان واحد.</p></div>
@if($admin)<a class="os-workspace-primary" href="#new-task" onclick="document.getElementById('new-task').open=true">مهمة جديدة</a>@endif</header>
@if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
@php
$labels=['draft'=>'مسودة','assigned'=>'مسندة','in_progress'=>'قيد التنفيذ','submitted'=>'للمراجعة','returned'=>'معادة','approved'=>'معتمدة','closed'=>'مغلقة','cancelled'=>'ملغاة'];
$taskPriorities=['low'=>'منخفضة','normal'=>'عادية','high'=>'عالية','urgent'=>'عاجلة'];
$taskOwners=$users->pluck('name','id');
@endphp
<div class="os-workspace-panel">
<header class="os-panel-title"><h2>قائمة المهام</h2><span class="os-muted">{{ $tasks->total() }} مهمة</span></header>
<details class="os-task-filter-panel" style="margin:0;padding:0 17px 8px" @if(!empty($filters['search']) || !empty($filters['status']) || !empty($filters['priority']) || !empty($filters['assignee']) || !empty($filters['late']) || ($filters['view']??'')==='board') open @endif>
<summary style="width:fit-content;font-weight:700;margin-bottom:6px">بحث وفلاتر وطريقة العرض</summary>
<form class="os-workspace-filters" method="get" action="{{ route('tasks.index') }}"><label class="os-search-field">البحث بالعنوان<input name="search" placeholder="بحث بالعنوان" value="{{ $filters['search']??'' }}"></label><label>الحالة<select name="status"><option value="">كل الحالات</option>@foreach($labels as $k=>$label)<option value="{{ $k }}" @selected(($filters['status']??'')===$k)>{{ $label }}</option>@endforeach</select></label><label>الأولوية<select name="priority"><option value="">كل الأولويات</option>@foreach(['low'=>'منخفضة','normal'=>'عادية','high'=>'عالية','urgent'=>'عاجلة'] as $k=>$label)<option value="{{ $k }}" @selected(($filters['priority']??'')===$k)>{{ $label }}</option>@endforeach</select></label>@if($admin)<label>المسؤول<select name="assignee"><option value="">كل المسؤولين</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(($filters['assignee']??'')==$u->id)>{{ $u->name }}</option>@endforeach</select></label>@endif<label class="os-check"><input type="checkbox" name="late" value="1" @checked(!empty($filters['late']))>المتأخرة فقط</label><label>طريقة العرض<select name="view"><option value="list">جدول</option><option value="board" @selected(($filters['view']??'')==='board')>لوحة الحالات</option></select></label><button>تطبيق</button><a href="{{ route('tasks.index') }}">مسح</a></form>
</details>
@if(($filters['view']??'')==='board')
<p class="os-board-tip">اللوحة تعرض المهام في الصفحة الحالية. استخدم الفلاتر والتنقل لعرض المزيد.</p><div class="board">@foreach($labels as $state=>$label)<section><h2>{{ $label }}</h2>@foreach($tasks->filter(fn($t)=>$t->status->value===$state) as $t)@include('partials.task-card')@endforeach</section>@endforeach</div>
@else
<div class="os-workspace-table" role="region" aria-label="جدول المهام" tabindex="0">
<table role="table"><thead role="rowgroup"><tr role="row"><th scope="col">المهمة</th><th scope="col">الحالة</th>@if($admin)<th scope="col">المسؤول</th>@endif<th scope="col">موعد التسليم</th><th scope="col">الأولوية</th><th scope="col">الإجراءات</th></tr></thead>
<tbody role="rowgroup">
@forelse($tasks as $t)
@php
$state=$t->status->value;
$late=$t->due_at && $t->due_at->isPast() && !in_array($state,['approved','closed','cancelled'],true);
@endphp
<tr role="row">
<th role="rowheader" scope="row" class="os-record-title"><a href="{{ url('/tasks/'.$t->id) }}">{{ $t->title }}</a></th>
<td role="cell"><span class="os-mobile-label" aria-hidden="true">الحالة</span><span class="os-pill" data-state="{{ $state }}">{{ $labels[$state] ?? $state }}</span></td>
@if($admin)<td role="cell"><span class="os-mobile-label" aria-hidden="true">المسؤول</span>{{ $taskOwners->get($t->assignee_id) ?? '—' }}</td>@endif
<td role="cell"><span class="os-mobile-label" aria-hidden="true">موعد التسليم</span><span @class(['os-late'=>$late])><bdi>{{ $t->due_at?->timezone('Africa/Cairo')->format('Y-m-d H:i') ?? '—' }}</bdi>@if($late) <small>متأخرة</small>@endif</span></td>
<td role="cell"><span class="os-mobile-label" aria-hidden="true">الأولوية</span><span class="os-pill" data-state="{{ $t->priority }}">{{ $taskPriorities[$t->priority] ?? $t->priority }}</span></td>
<td role="cell" class="os-action-cell"><details class="os-record-actions"><summary>عرض الإجراءات<span class="os-sr-only">: {{ $t->title }}</span></summary>@include('partials.task-card')</details></td>
</tr>
@empty
<tr role="row"><td role="cell" class="os-empty" colspan="{{ $admin ? 6 : 5 }}">لا توجد مهام مطابقة.</td></tr>
@endforelse
</tbody></table></div>
@endif
<div class="os-workspace-footer">{{ $tasks->links() }}</div>
</div>
@if($admin)<details class="os-workspace-form" id="new-task" @if($errors->any()) open @endif><summary>إنشاء مهمة جديدة</summary>
<form method="post" action="{{ route('tasks.store') }}">@csrf<label>عنوان المهمة<input name="title" required></label><label>التفاصيل<textarea name="description"></textarea></label><label>الإدارة<select name="department_id" required>@foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->name_ar }}</option>@endforeach</select></label><label>المسؤول<select name="assignee_id" required>@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach</select></label><label>المراجع<select name="reviewer_id" required>@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach</select></label><label>العميل<select name="client_id"><option value="">بدون عميل</option>@foreach($clients as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></label><label>الأولوية<select name="priority"><option value="normal">عادية</option><option value="low">منخفضة</option><option value="high">عالية</option><option value="urgent">عاجلة</option></select></label><label>الموعد بتوقيت القاهرة<input type="datetime-local" name="due_at" required></label><button>إنشاء</button></form>
</details>@endif
</div></main></div></body></html>
