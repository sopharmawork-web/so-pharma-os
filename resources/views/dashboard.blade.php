<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>SO PHARMA OS</title><link rel="stylesheet" href="{{ asset('css/enterprise.css') }}"></head><body>@include('partials.enterprise-admin-shell')<h1>{{ auth()->user()->role==='ceo'?'لوحة المتابعة التنفيذية':(auth()->user()->role==='manager'?'لوحة مدير الإدارة':'مساحة عمل الموظف') }}</h1><p>{{ auth()->user()->name }}</p>
@if(auth()->user()->role!=='ceo')
<section class="os-panel"><h2>مهامي الشخصية</h2><div class="os-grid">
@foreach(['open'=>'مهامي المفتوحة','today'=>'المطلوب اليوم','overdue'=>'المتأخرة','closed'=>'المغلقة'] as $k=>$label)
<div class="os-metric">{{ $label }}<strong>{{ $personalMetrics[$k] }}</strong></div>
@endforeach
</div><h3>مهام اليوم</h3><div class="os-table"><table><thead><tr><th>المهمة</th><th>الموعد</th><th>الحالة</th></tr></thead><tbody>
@forelse($today as $t)
<tr><td><a href="/tasks/{{ $t->id }}">{{ $t->title }}</a></td><td>{{ $t->due_at->timezone('Africa/Cairo')->format('H:i') }}</td><td>{{ $t->status->value }}</td></tr>
@empty
<tr><td colspan="3">لا توجد مهام مستحقة اليوم.</td></tr>
@endforelse
</tbody></table></div><p><a href="/tasks">إدارة المهام</a> | <a href="/kpi">مستهدفاتي ومؤشرات الأداء</a></p></section>
@if(auth()->user()->role==='manager')
<section class="os-panel"><h2>متابعة فريق الإدارة</h2><div class="os-table"><table><thead><tr><th>الموظف</th><th>إجمالي المهام</th><th>المعتمدة والمغلقة</th><th>المتأخرة</th></tr></thead><tbody>
@forelse($team as $member)
<tr><td>{{ $member->name }}</td><td>{{ $member->total }}</td><td>{{ $member->completed }}</td><td>{{ $member->overdue }}</td></tr>
@empty
<tr><td colspan="4">لا يوجد فريق مرتبط بالإدارة.</td></tr>
@endforelse
</tbody></table></div></section>
@endif
<section class="os-panel"><h2>آخر التنبيهات</h2>
@forelse($recentNotifications as $n)
<p>{{ $n->message }}</p>
@empty
<p>لا توجد تنبيهات.</p>
@endforelse
<a href="/notifications">جميع التنبيهات</a></section>
@endif
<div class="os-muted">ملخص العمليات ضمن نطاق صلاحياتك</div><div class="os-grid">@foreach(['total'=>'إجمالي المهام','open'=>'المهام المفتوحة','overdue'=>'المتأخرة','review'=>'بانتظار المراجعة','closed'=>'المغلقة'] as $key=>$label)<div class="os-metric">{{ $label }}<strong>{{ $metrics[$key] }}</strong></div>@endforeach</div><p><a href="/notifications">التنبيهات غير المقروءة: {{ $unread }}</a></p>@if($executive!==null)<section class="os-panel"><h2>مركز القيادة التنفيذية</h2><div class="os-grid">@foreach(['projects'=>'المشروعات النشطة','late_projects'=>'المشروعات المتأخرة','blocked'=>'المهام المحجوبة بتبعيات','approvals'=>'اعتمادات جاهزة للقرار','clients'=>'العملاء النشطون','employees'=>'الموظفون النشطون'] as $k=>$label)<div class="os-metric">{{ $label }}<strong>{{ $executive[$k] }}</strong></div>@endforeach</div><h3>القرارات المطلوبة</h3>@forelse($executive['decisions'] as $d)<p>{{ $d->title }} — {{ \App\Http\Controllers\ApprovalController::KINDS[$d->kind]??$d->kind }} — {{ $d->name }}</p>@empty<p>لا توجد اعتمادات جاهزة للقرار.</p>@endforelse<a href="/approvals">مركز الاعتمادات</a><h3>المشروعات المتأخرة</h3>@forelse($executive['delayed'] as $p)<p>{{ $p->title }} — {{ $p->name }} — {{ $p->due_date }}</p>@empty<p>لا توجد مشروعات متأخرة.</p>@endforelse<a href="/projects">مركز المشروعات</a></section>@endif<section class="os-panel"><h2>المهام المتأخرة</h2>@forelse($late as $t)<p>{{ $t->title }} — {{ $t->due_at->timezone('Africa/Cairo')->format('Y-m-d H:i') }}</p>@empty<p>لا توجد مهام متأخرة ضمن نطاق صلاحياتك.</p>@endforelse</section>@if(auth()->user()->role==='ceo')<section class="os-panel"><h2>متابعة الإدارات (كل الفترات)</h2><div class="os-table"><table><tr><th>الإدارة</th><th>إجمالي المهام</th><th>المعتمدة والمغلقة</th><th>المتأخرة</th><th>بانتظار المراجعة</th></tr>@foreach($departments as $d)<tr><td>{{ $d->name_ar }}</td><td>{{ $d->total }}</td><td>{{ $d->closed }} / {{ $d->total }} @if($d->total>0)<progress class="os-progress" value="{{ $d->closed }}" max="{{ $d->total }}" aria-label="نسبة إنجاز الإدارة"></progress><span class="os-progress-label">{{ round(100*$d->closed/$d->total) }}%</span>@else<span class="os-progress-label">لا توجد مهام</span>@endif</td><td>{{ $d->overdue }}</td><td>{{ $d->review }}</td></tr>@endforeach</table></div></section>@endif</main></div></body></html>