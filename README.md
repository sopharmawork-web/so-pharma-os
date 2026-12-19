# SO PHARMA OS

## Project charter — draft for approval
نظام تشغيل إداري مستقل لشركة SO PHARMA لمتابعة أداء الموظفين والإدارات والعملاء والمهام والخدمات.

- مستقل تماماً عن SO EXPO وأي مشروع آخر: مستودع وقاعدة بيانات ومستخدمون ونشر مستقل.
- التكاملات الخارجية اختيارية ولا يتوقف النظام عند تعطلها.
- الوحدات: لوحة الإدارة العليا، الهيكل التنظيمي، المهام والمشروعات، مؤشرات الأداء، العملاء والخدمات، إجراءات العمل والموافقات، التقارير والتنبيهات وسجل التدقيق، ومساعدو الذكاء الاصطناعي اختيارياً.
- دورة المهمة: إنشاء، إسناد، تنفيذ، مراجعة، اعتماد أو إعادة، إغلاق وقياس الأداء.
- التصميم التقني المقترح: Laravel/PHP، MySQL، Livewire، Tailwind، REST API، cPanel Cron. يعتمد نهائياً بعد فحص الاستضافة.
- واجهة عربية RTL وإنجليزية.
- مراحل التنفيذ: توثيق المتطلبات والهيكل والصلاحيات ومؤشرات الأداء وقاعدة البيانات، تصميم الواجهات، اعتماد الإدارة، البرمجة والاختبارات، ثم النشر.
- لا بيانات حساسة أو مفاتيح وصول في المستودع. صلاحيات حسب الدور وسجل تدقيق وموافقات بشرية على الإجراءات الحساسة.

## Implementation status
Laravel 12 / PHP 8.2+ application code exists. Current UI uses Blade and centralized CSS, Arabic RTL; full English localization is outstanding. Core directories, projects, tasks, approvals, KPI, notifications, recurring tasks, automation, client and partner records, CSV/XLSX data tools are implemented in initial form. WorkDrive is optional token exchange only. No production deployment verified.

Outstanding: document and product/service modules, comprehensive audit and authorization tests, project closure, backup/restore, MySQL and browser acceptance tests, SMTP/cron configuration, cPanel verification. Operational imports deferred by CEO. See docs/DESIGN-SYSTEM.md for approved design standard.

