<link rel="stylesheet" href="{{ asset('css/enterprise.css') }}?v=workspace-top-20261220">
<header class="os-top"><div class="os-row"><button hidden type="button" class="os-button os-nav-toggle" aria-controls="os-navigation" aria-expanded="false" id="os-nav-open">☰ القائمة</button><span class="os-brand" dir="ltr">SO PHARMA <b>OS</b></span></div><div class="os-row"><a class="os-header-link" href="{{ url('notifications') }}">التنبيهات</a><span class="os-user">{{ auth()->user()->name }}</span><form method="post" action="{{ route('logout') }}">@csrf<button class="os-button">خروج</button></form></div></header>
<div class="os-shell" id="os-layout">
<button type="button" hidden class="os-nav-shade" id="os-nav-shade" aria-label="إغلاق القائمة" tabindex="-1"></button>
<nav id="os-navigation" class="os-sidebar" aria-label="مساحة العمل"><button type="button" hidden class="os-button os-nav-dismiss" id="os-nav-dismiss">إغلاق القائمة</button>
@php
$groups=['مساحة العمل'=>['dashboard'=>['نظرة عامة','M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z'],'projects'=>['المشروعات','M3 7h18v14H3z M8 7V3h8v4'],'tasks'=>['المهام','M4 6h16 M4 12h16 M4 18h16'],'kpi'=>['مؤشرات الأداء','M4 20V10 M12 20V4 M20 20v-7'],'approvals'=>['الاعتمادات','M4 12l5 5L20 6'],'notifications'=>['التنبيهات','M5 17h14l-2-4V8a5 5 0 0 0-10 0v5z M10 21h4']]];
if(auth()->user()->role==='ceo')$groups+=['إدارة المؤسسة'=>['directory'=>['دليل الشركة','M3 4h18v16H3z M8 8h8 M8 12h8 M8 16h5'],'clients'=>['العملاء','M8 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M2 21v-3a6 6 0 0 1 12 0v3 M17 4a4 4 0 0 1 0 8 M17 15q5 0 5 6'],'partners'=>['الموردون والمصانع','M3 21V9l6 4V9l6 4V3h6v18z'],'catalog'=>['المنتجات والخدمات','M3 4h18v16H3z M7 8h10 M7 12h10'],'performance'=>['الأداء','M3 20h18 M4 15l5-5 4 3 7-8'],'permissions'=>['الصلاحيات','M12 3l8 4v6q0 5-8 8-8-3-8-8V7z'],'workflows'=>['مسارات العمل','M3 3h6v6H3z M15 15h6v6h-6z M6 9v9h9'],'automation'=>['الأتمتة','M13 2L4 14h7l-1 8 10-12h-7z'],'recurring'=>['المهام الدورية','M20 7H7a4 4 0 0 0-4 4 M16 3l4 4-4 4 M4 17h13a4 4 0 0 0 4-4 M8 13l-4 4 4 4'],'data-center'=>['مركز البيانات','M4 6a8 3 0 1 0 16 0 8 3 0 1 0-16 0 M4 6v12a8 3 0 0 0 16 0V6 M4 12a8 3 0 0 0 16 0']]];
// V1: keep existing advanced tools accessible to CEO, but outside daily navigation.
$role=auth()->user()->role;
$daily=$groups['مساحة العمل'];
unset($daily['notifications']);
$groups=['مساحة العمل'=>$daily];
if($role==='ceo'){
 $groups['التشغيل']=[
 'clients'=>['العملاء','M8 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M2 21v-3a6 6 0 0 1 12 0v3'],
 'partners'=>['المصانع والموردون','M3 21V9l6 4V9l6 4V3h6v18z'],
 'catalog'=>['المنتجات والخدمات','M3 4h18v16H3z M7 8h10 M7 12h10'],
 'performance'=>['تقارير الأداء','M3 20h18 M4 15l5-5 4 3 7-8']];
 $groups['إعدادات الإدارة']=[
 'directory'=>['الموظفون والأقسام','M3 4h18v16H3z M8 8h8 M8 12h8'],
 'permissions'=>['الصلاحيات','M12 3l8 4v6q0 5-8 8-8-3-8-8V7z'],
 'payroll'=>['الرواتب المعتمدة','M3 5h18v14H3z M8 12h8']];
}
if($role==='accountant')$groups['الحسابات']=['payroll'=>['الرواتب المعتمدة','M3 5h18v14H3z M8 12h8']];
@endphp
@foreach($groups as $group=>$items)<small>{{ $group }}</small>@foreach($items as $url=>[$label,$path])<a href="{{ url($url) }}" title="{{ $label }}" aria-label="{{ $label }}" @if(request()->is($url,$url.'/*')) aria-current="page" @endif><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $path }}"/></svg><span>{{ $label }}</span></a>@endforeach @endforeach
@if($role==='ceo')
<details @if(request()->is('workflows*','automation*','recurring*','data-center*')) open @endif>
<summary style="cursor:pointer;padding:10px">أدوات إدارية متقدمة</summary>
@foreach(['workflows'=>'مسارات العمل','automation'=>'الأتمتة','recurring'=>'المهام الدورية','data-center'=>'مركز البيانات'] as $url=>$label)
<a href="{{ url($url) }}" @if(request()->is($url,$url.'/*')) aria-current="page" @endif><span>{{ $label }}</span></a>
@endforeach
</details>
@endif
</nav>
<script>
(function () {
 const layout = document.getElementById('os-layout');
 const nav = document.getElementById('os-navigation');
 const show = document.getElementById('os-nav-open');
 const close = document.getElementById('os-nav-dismiss');
 const shade = document.getElementById('os-nav-shade');
 const range = window.matchMedia('(max-width: 900px)');
 function setOpen(active, restore) {
  layout.classList.toggle('os-nav-open', active);
  show.setAttribute('aria-expanded', String(active));
  show.hidden = close.hidden = !range.matches;
  shade.hidden = !active;
  nav.inert = range.matches && !active;
  if (active) close.focus();
  else if (restore && range.matches) show.focus();
 }
 show.addEventListener('click', () => setOpen(!layout.classList.contains('os-nav-open'), true));
 close.addEventListener('click', () => setOpen(false, true));
 shade.addEventListener('click', () => setOpen(false, true));
 document.addEventListener('keydown', event => {
  if (!layout.classList.contains('os-nav-open')) return;
  if (event.key === 'Escape') { event.preventDefault(); setOpen(false, true); }
  if (event.key === 'Tab') {
   const controls = Array.from(nav.querySelectorAll('a, button, summary')).filter(e => e.getClientRects().length);
   if (!controls.length) return;
   const first = controls[0], last = controls[controls.length - 1];
   if (event.shiftKey && (document.activeElement === first || !nav.contains(document.activeElement))) { event.preventDefault(); last.focus(); }
   else if (!event.shiftKey && (document.activeElement === last || !nav.contains(document.activeElement))) { event.preventDefault(); first.focus(); }
  }
 });
 range.addEventListener('change', () => setOpen(false, false));
 setOpen(false, false);
 layout.classList.add('os-nav-ready');
 document.documentElement.classList.add('os-nav-enabled');
}());
</script>
<main class="os-main">