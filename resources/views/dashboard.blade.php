<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>SO PHARMA OS</title><link rel="stylesheet" href="{{ asset('css/enterprise.css') }}">
<style>
:is(.os-ceo-dashboard,.os-staff-dashboard) {--ceo-green:#0d3b33;--ceo-ink:#142f29;--ceo-muted:#536b63;--ceo-line:#dce7e2;background:#f0f4f2;color:var(--ceo-ink)}
:is(.os-ceo-dashboard,.os-staff-dashboard) .os-sidebar{background:#103a32;color:#d8e9e2;border-color:#103a32}
:is(.os-ceo-dashboard,.os-staff-dashboard) .os-sidebar small{color:#b5d4c7}
:is(.os-ceo-dashboard,.os-staff-dashboard) .os-sidebar a{color:#e5f2ec;border-radius:8px}
:is(.os-ceo-dashboard,.os-staff-dashboard) .os-sidebar a:hover,:is(.os-ceo-dashboard,.os-staff-dashboard) .os-sidebar a[aria-current=page]{color:#fff;background:#26574b;border-color:#8ed2b2}
:is(.os-ceo-dashboard,.os-staff-dashboard) .os-sidebar summary{color:#e5f2ec}
:is(.os-ceo-dashboard,.os-staff-dashboard) .os-sidebar a:focus-visible{outline-color:#a4dfc5}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-crumb{font-size:13px;color:var(--ceo-muted);margin:0 0 12px}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-crumb span{margin-inline:4px}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-hero{background:var(--ceo-green);color:white;border-radius:16px;padding:clamp(20px,3vw,36px);display:flex;align-items:flex-end;justify-content:space-between;gap:20px;flex-wrap:wrap}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-hero h1{font-size:clamp(25px,3vw,40px);line-height:1.35;color:white;margin:0 0 10px;letter-spacing:0}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-hero p{margin:0;color:#cce4d9;font-size:clamp(14px,1.45vw,17px)}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-cta{display:inline-flex;align-items:center;gap:12px;padding:10px 16px;color:var(--ceo-green);background:#e1f1e8;border-radius:9px;font-weight:700}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-focus{display:grid;grid-template-columns:minmax(0,1.3fr) minmax(0,1fr);gap:16px;margin-top:16px}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-card{min-width:0;margin:0;padding:clamp(17px,2.3vw,25px);border:1px solid var(--ceo-line);border-radius:15px;background:white}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-card h2{font-size:clamp(18px,2vw,24px);margin:0 0 5px}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-subtitle{font-size:13px;color:var(--ceo-muted);margin:0 0 12px}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-list{list-style:none;margin:12px 0;padding:0}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-list li{border-top:1px solid var(--ceo-line);display:flex;justify-content:space-between;align-items:center;gap:10px;padding:12px 0;min-height:56px}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-list li > div{min-width:0}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-list strong{font-size:15px}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-list small{display:block;font-size:12px;color:var(--ceo-muted)}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-empty{color:var(--ceo-muted)}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-badge{flex-shrink:0;font-size:12px;color:#884622;background:#f9ede4;border-radius:100px;padding:3px 10px}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-departments li{display:block;min-height:45px}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-dept-label{display:flex;justify-content:space-between;gap:8px;align-items:baseline}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-dept-label span{font-weight:700}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-dept-label span small{display:inline}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-dept-meta{margin-top:5px}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-departments progress{display:block;width:100%;height:8px;margin-top:8px;accent-color:#398366}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-link{color:#1b604c;font-weight:700;display:inline-block;margin-top:4px}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:16px 0}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-stats a{display:flex;flex-direction:column;justify-content:space-between;gap:10px;border:1px solid var(--ceo-line);border-radius:13px;background:white;padding:15px;color:var(--ceo-ink)}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-stats strong{font-size:clamp(23px,3vw,30px);font-variant-numeric:tabular-nums;color:var(--ceo-green);line-height:1.15}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-details{margin-top:16px}
:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-details>summary{font-weight:700;color:var(--ceo-green)}
@media(max-width:900px){:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-focus{grid-template-columns:minmax(0,1fr)}}
@media(max-width:540px){:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-stats{gap:7px}:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-stats a{padding:9px;font-size:12px}:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-list li:not(.ceo-empty){align-items:flex-start}:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-list bdi{font-size:12px}:is(.os-ceo-dashboard,.os-staff-dashboard) .ceo-hero{gap:14px}}
:is(.os-staff-dashboard) .staff-links{display:flex;flex-wrap:wrap;gap:8px 17px}
</style>
</head><body @if(auth()->user()->role === 'ceo' && $executive !== null) class="os-ceo-dashboard" @else class="os-staff-dashboard" @endif>
@include('partials.enterprise-admin-shell')
@if(auth()->user()->role === 'ceo' && $executive !== null)
<div class="ceo-crumb">المكتب التنفيذي <span aria-hidden="true">/</span> نظرة عامة</div>
<header class="ceo-hero">
    <div><h1>لوحة المتابعة التنفيذية</h1><p>القرارات والمهام التي تحتاج تدخلك، قبل الأرقام والتقارير.</p></div>
    <a class="ceo-cta" href="{{ url('approvals') }}">مركز الاعتمادات <span aria-hidden="true">←</span></a>
</header>
<div class="ceo-focus">
    <section class="ceo-card" aria-labelledby="ceo-decisions">
        <h2 id="ceo-decisions">قرارات تحتاج تدخلك</h2>
        <p class="ceo-subtitle">الاعتمادات الجاهزة للقرار</p>
        <ul class="ceo-list">
            @forelse($executive['decisions'] as $d)
                <li>
                    <div><strong>{{ $d->title }}</strong><small>{{ \App\Http\Controllers\ApprovalController::KINDS[$d->kind] ?? $d->kind }} @if($d->name) · {{ $d->name }} @endif</small></div>
                    <span class="ceo-badge">بانتظار القرار</span>
                </li>
            @empty
                <li class="ceo-empty">لا توجد اعتمادات جاهزة للقرار.</li>
            @endforelse
        </ul>
        <a class="ceo-link" href="{{ url('approvals') }}">كل الاعتمادات <span aria-hidden="true">←</span></a>
    </section>
    <section class="ceo-card" aria-labelledby="ceo-depts">
        <h2 id="ceo-depts">إنجاز الإدارات</h2>
        <p class="ceo-subtitle">نسبة المهام المعتمدة والمغلقة من الإجمالي، لكل الفترات</p>
        <ul class="ceo-list ceo-departments">
            @forelse($departments as $d)
                <li>
                    <div class="ceo-dept-label"><strong>{{ $d->name_ar }}</strong>
                    @if($d->total > 0)<span>{{ round(100*$d->closed/$d->total) }}% <small>(<bdi>{{ $d->closed }}/{{ $d->total }}</bdi>)</small></span>@else<small>لا توجد مهام</small>@endif</div>
                    @if($d->total > 0)
                        <progress value="{{ $d->closed }}" max="{{ $d->total }}" aria-label="نسبة إنجاز {{ $d->name_ar }}"></progress>
                        <small class="ceo-dept-meta">{{ $d->overdue }} متأخرة · {{ $d->review }} بانتظار المراجعة</small>
                    @endif
                </li>
            @empty
                <li class="ceo-empty">لا توجد إدارات مضافة بعد.</li>
            @endforelse
        </ul>
        <a class="ceo-link" href="{{ url('performance') }}">تقارير الأداء <span aria-hidden="true">←</span></a>
    </section>
</div>
<div class="ceo-stats" aria-label="ملخص المتابعة">
    <a href="{{ url('approvals') }}"><span>اعتمادات جاهزة للقرار</span><strong>{{ $executive['approvals'] }}</strong></a>
    <a href="{{ url('projects') }}"><span>المشروعات المتأخرة</span><strong>{{ $executive['late_projects'] }}</strong></a>
    <a href="{{ url('tasks') }}"><span>مهامي المستحقة اليوم</span><strong>{{ $today->count() }}</strong></a>
</div>
<div class="ceo-focus ceo-secondary">
    <section class="ceo-card" aria-labelledby="ceo-late-projects">
        <h2 id="ceo-late-projects">المشروعات المتأخرة</h2>
        <ul class="ceo-list">
        @forelse($executive['delayed'] as $p)
            <li><div><strong>{{ $p->title }}</strong><small>{{ $p->name }}</small></div><bdi>{{ $p->due_date }}</bdi></li>
        @empty
            <li class="ceo-empty">لا توجد مشروعات متأخرة.</li>
        @endforelse
        </ul>
        <a class="ceo-link" href="{{ url('projects') }}">مركز المشروعات <span aria-hidden="true">←</span></a>
    </section>
    <section class="ceo-card" aria-labelledby="ceo-late-tasks">
        <h2 id="ceo-late-tasks">المهام المتأخرة</h2>
        <ul class="ceo-list">
        @forelse($late as $t)
            <li><div><a href="{{ url('tasks/'.$t->id) }}">{{ $t->title }}</a></div><bdi>{{ $t->due_at->timezone('Africa/Cairo')->format('Y-m-d H:i') }}</bdi></li>
        @empty
            <li class="ceo-empty">لا توجد مهام متأخرة.</li>
        @endforelse
        </ul>
        <a class="ceo-link" href="{{ url('tasks') }}">مركز المهام <span aria-hidden="true">←</span></a>
    </section>
</div>
<details class="ceo-card ceo-details">
    <summary>ملخص العمليات وباقي المؤشرات</summary>
    <div class="os-grid">@foreach(['total'=>'إجمالي المهام','open'=>'المهام المفتوحة','overdue'=>'المتأخرة','review'=>'بانتظار المراجعة','closed'=>'المغلقة'] as $k=>$label)<div class="os-metric">{{ $label }}<strong>{{ $metrics[$k] }}</strong></div>@endforeach</div>
    <div class="os-grid">@foreach(['projects'=>'المشروعات النشطة','blocked'=>'المهام المحجوبة بتبعيات','clients'=>'العملاء النشطون','employees'=>'الموظفون النشطون'] as $k=>$label)<div class="os-metric">{{ $label }}<strong>{{ $executive[$k] }}</strong></div>@endforeach</div>
    <a class="ceo-link" href="{{ url('notifications') }}">التنبيهات غير المقروءة: {{ $unread }}</a>
</details>
@else
<div class="ceo-crumb">مساحة العمل <span aria-hidden="true">/</span> نظرة عامة</div>
<header class="ceo-hero">
    <div>
        <h1>{{ auth()->user()->role === 'manager' ? 'لوحة مدير الإدارة' : 'مساحة عمل الموظف' }}</h1>
        <p>{{ auth()->user()->name }} · مهام اليوم والمواعيد في مكان واحد.</p>
    </div>
    <a class="ceo-cta" href="{{ url('tasks') }}">فتح المهام <span aria-hidden="true">←</span></a>
</header>
<div class="ceo-focus">
    <section class="ceo-card" aria-labelledby="staff-today">
        <h2 id="staff-today">مهام اليوم</h2>
        <p class="ceo-subtitle">مهامك مرتبة حسب موعد التسليم بتوقيت القاهرة.</p>
        <ul class="ceo-list">
        @forelse($today as $t)
            <li>
                <div>
                    <strong><a href="{{ url('tasks/'.$t->id) }}">{{ $t->title }}</a></strong>
                    <small>{{ ['draft'=>'مسودة','assigned'=>'مُسندة','in_progress'=>'قيد التنفيذ','submitted'=>'بانتظار المراجعة','returned'=>'تحتاج تعديل'][$t->status->value] ?? $t->status->value }}</small>
                </div>
                <bdi class="ceo-badge">{{ $t->due_at->timezone('Africa/Cairo')->format('H:i') }}</bdi>
            </li>
        @empty
            <li class="ceo-empty">ما فيش مهام مستحقة النهارده.</li>
        @endforelse
        </ul>
        <a class="ceo-link" href="{{ url('tasks') }}">كل المهام <span aria-hidden="true">←</span></a>
    </section>
    <section class="ceo-card" aria-labelledby="staff-updates">
        <h2 id="staff-updates">التنبيهات والأداء</h2>
        <p class="ceo-subtitle">التنبيهات غير المقروءة: {{ $unread }}</p>
        <ul class="ceo-list">
        @forelse($recentNotifications as $n)
            <li>{{ $n->message }}</li>
        @empty
            <li class="ceo-empty">لا توجد تنبيهات.</li>
        @endforelse
        </ul>
        <div class="staff-links">
            <a class="ceo-link" href="{{ url('notifications') }}">كل التنبيهات</a>
            <a class="ceo-link" href="{{ url('kpi') }}">مستهدفاتي ومؤشرات أدائي <span aria-hidden="true">←</span></a>
        </div>
    </section>
</div>
<div class="ceo-stats" aria-label="ملخص مهامي">
    <a href="{{ url('tasks') }}"><span>مهامي المفتوحة</span><strong>{{ $personalMetrics['open'] }}</strong></a>
    <a href="{{ url('tasks') }}"><span>مهامي المتأخرة</span><strong>{{ $personalMetrics['overdue'] }}</strong></a>
    <a href="{{ url('tasks') }}"><span>مهامي المغلقة</span><strong>{{ $personalMetrics['closed'] }}</strong></a>
</div>
<div class="ceo-focus ceo-secondary">
    <section class="ceo-card" aria-labelledby="staff-late">
        <h2 id="staff-late">المهام المتأخرة</h2>
        <p class="ceo-subtitle">في نطاق صلاحياتك الحالية.</p>
        <ul class="ceo-list">
        @forelse($late as $t)
            <li><div><a href="{{ url('tasks/'.$t->id) }}">{{ $t->title }}</a></div><bdi>{{ $t->due_at->timezone('Africa/Cairo')->format('Y-m-d H:i') }}</bdi></li>
        @empty
            <li class="ceo-empty">لا توجد مهام متأخرة.</li>
        @endforelse
        </ul>
    </section>
    @if(auth()->user()->role === 'manager')
        <section class="ceo-card" aria-labelledby="staff-team">
            <h2 id="staff-team">متابعة فريق الإدارة</h2>
            <div class="os-table"><table>
                <thead><tr><th>الموظف</th><th>المهام</th><th>المعتمدة والمغلقة</th><th>المتأخرة</th></tr></thead>
                <tbody>@forelse($team as $member)
                    <tr><td>{{ $member->name }}</td><td>{{ $member->total }}</td><td>{{ $member->completed }}</td><td>{{ $member->overdue }}</td></tr>
                @empty
                    <tr><td colspan="4">لا يوجد فريق مرتبط بالإدارة.</td></tr>
                @endforelse</tbody>
            </table></div>
        </section>
    @endif
</div>
<details class="ceo-card ceo-details">
    <summary>ملخص العمليات ضمن نطاق صلاحياتك</summary>
    <div class="os-grid">@foreach(['total'=>'إجمالي المهام','open'=>'المهام المفتوحة','overdue'=>'المتأخرة','review'=>'بانتظار المراجعة','closed'=>'المغلقة'] as $key=>$label)<div class="os-metric">{{ $label }}<strong>{{ $metrics[$key] }}</strong></div>@endforeach</div>
</details>
@endif
</main></div></body></html>
