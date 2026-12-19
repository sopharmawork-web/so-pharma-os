# CEO-approved V1 release policy — 2026-12-19
These are approved requirements, not implementation status.

## Hosting and launch
Private authenticated HTTPS site os.sopharmaegypt.com, independent database and project, no search indexing. GitHub is source of truth; no undocumented hosting edits. Test branch on SQLite and MySQL before merging, retest main. Stage with synthetic data, verify security/UI and restore, then import approved data privately. All staff pilot for seven working days, fix defects, CEO final acceptance. Rollback required. No Zoho access or integration.

## Initial data (temporary scope)
Current staff/departments, deduplicated clients, suppliers/factories, approved 2027 service prices, active registration/manufacturing/export projects, 2026/2027 correspondence. Exclude closed historical tasks and historical accounts/balances. Preserve future import option. No private records in Git.

## Work policy
Each task has assignee, reviewer, due date and priority. No self approval. Direct manager reviews, returns or approves. Late tasks visible to manager and executive assistant; escalate after one working day to CEO. Cairo working hours Sunday–Thursday 08:00–16:00. Preserve approved task history; support vacation delegation. Performance based on timeliness, quality and completion.

## Reports and messaging
Cairo working days: 08:00 personal tasks, 08:15 manager overdue summary, 09:00 CEO summary, 15:30 completion/pending report. Sunday weekly report; first working day monthly performance; urgent issues and approval notifications on occurrence. In-app notifications. WhatsApp Click-to-Chat only, user confirms send; no API or unofficial automation. Role-scoped text, no financial or confidential document contents.

## Backup
Daily database and document backups, daily retention 30 days, monthly retention 12 months, encrypted offsite weekly copy, mandatory pre-update backup, monthly restore test, CEO-only download, permanent audit retention and archive rather than hard delete. Verify hosting capacity and offsite destination before activation.

## Authentication
Individual accounts; minimum password length 8, mandatory change of temporary password at first login, no account lockout for failed attempts, no 2FA per CEO decision. Preserve request throttling without disabling accounts as security recommendation pending explicit confirmation. Idle timeout 30 minutes. Audit login successes/failures and admin resets without credentials. CEO can disable accounts while retaining history. Remote/mobile access permitted. No periodic password rotation unless compromise suspected.
Password recovery via expiring single-use email link and CEO administrative reset. SMTP setup and verification required; no Zoho. Never store plaintext credentials.

## Release gates
Implement approved role matrix separately. Verify authentication, permissions, reports, backups, WhatsApp and UI on staging. Do not claim implementation from this document. No production deployment until hosting compatibility and acceptance gates pass.

## Approved email sender
Use info@sopharmaegypt.com as the system sender for password recovery, email notifications and reports. Configure SMTP credentials privately on hosting; never commit secrets. Verify sender authorization and test delivery before launch.

## Password reset details
CEO selects employee and sets temporary password; invalidate all prior sessions, require password change on next login, audit reset without secrets. Self-service email reset token expires after 30 minutes and is single-use. Verify both paths before deployment.

## Offboarding
Disable access immediately even with open obligations; retain historical records. CEO explicitly reassigns open tasks, projects, recurring tasks and direct reports, and pending approvals only to eligible replacements. Never automatically transfer financial approvals. Preserve completed attribution and audit each transfer. Show outstanding obligations to CEO. Do not delete accounts.

## Leave delegation
CEO approves eligible substitute, explicit task and permission scope, start/end dates. No automatic financial delegation. Expire access automatically; record actual actor. HR/executive assistant monitors leave. Preserve original attribution.

## Monthly performance
Default score out of 100: timeliness 40%, quality 30%, completion 20%, direct manager assessment 10%. Exclude externally caused delays only after authorized approval. CEO may configure weights per job function. Preserve historical scores and weight versions. Missing evidence must not be silently treated as zero or full marks.

Performance bands: >=90 excellent, >=80 very good, >=70 good, >=60 acceptable, below 60 poor. Employee sees own score and reasons; manager direct reports; HR/executive assistant all employee scores; CEO all employees, departments and monthly comparisons. No automatic financial rewards or deductions.

## Essential attachments
PDF, Word, Excel and images, maximum 25 MB per file. Classify by client/project/department/task; search by document, client or project. Preserve prior versions, archive rather than hard delete. Private storage, authorized download by function and project; audit upload, update and archive. Validate file type server-side; no public URLs. Keep within V1 essential attachment scope.

## Concurrent sessions
Allow simultaneous desktop and mobile sessions. Invalidate all existing sessions on password change or account disable; enforce on every authenticated request, including after reactivation. Do not rely solely on remember-token rotation.

## Employee profile
Employee may update own photo, phone and password only. Official email, job, department, manager and permissions are CEO-managed. Validate photo and keep private. Audit administrative changes.

## Employee dashboard
Show today's, overdue, upcoming and returned tasks with reasons, assigned projects, own monthly performance, notifications and instructions, own leave/advance requests and approval status, and authorized work attachments. Hide unauthorized modules; enforce access on server as well as UI.

## CEO dashboard
Eight sections: staff/performance, tasks/approvals, registration/R&D, manufacturing, export, clients, financial approvals, executive reports. Urgent decisions and exceptions at top. Keep V1 operational rather than ERP.

## Executive exception alerts
Critical: immediate export issues, financial approval requests, delivery risk and security incidents. Important: daily report for overdue tasks, registration deficiencies and supplier delays. Normal: end-of-day completion and operational updates. Deduplicate until state changes or escalation threshold is crossed. Respect role visibility.

## Global search
Provide a basic global search in the shared authenticated layout for clients, contacts, factories, suppliers, products, services, projects, tasks, documents, employees and departments. Apply existing object-level authorization before matching or returning results, including counts and snippets. No external search service or Zoho integration.

## Customer 360
Unified customer profile with company/contact details, requested products/services, registration/manufacturing/export projects, communications and follow-ups, documents, responsible employee, last/next follow-up, open issues/tasks, status prospect/active/inactive/stopped. Reuse existing relationships, enforce department and object permissions on all sections. No Zoho access or integration.

## Operational project tracking
Each registration, manufacturing and export project has client, owner, milestones, approved completion progress, start and expected delivery dates, assigned tasks, required documents and approvals, blockers and responsible party, next action. Health: green on track, yellow at risk, red overdue, gray paused with reason, blue completed and approved. Closure requires all mandatory milestones and approvals. Reuse existing project lifecycle and authorization; do not rebuild.

## Audit coverage
Extend existing audit records to material creates, updates, approvals, rejections, deadline changes, permissions and archival, recording actor, timestamp and safe before/after values. CEO full authorized audit, managers scoped departmental history, employees own task history. No application user may edit/delete audit records. Exclude passwords, reset tokens, session secrets and other authentication secrets; enforce server-side scope. Preserve existing audit architecture.
