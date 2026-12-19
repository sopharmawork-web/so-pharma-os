# SO PHARMA OS — Master Completion Plan

## CEO-approved V1.0 scope reset — 2026-12-19

**Controlling decision:** Deliver a Business Operations Management System, not a full ERP. This section supersedes earlier sequencing and expansion requirements for V1.0; historical evidence and unresolved security gates remain intact.

### In scope
- CEO, manager and employee dashboards; departments, reporting lines and role/object-level access.
- Daily tasks, assignments, deadlines, escalation, basic notifications and KPI reports.
- Client, factory and supplier directories; registration, manufacturing and export project tracking.
- Basic service/product catalog and approved prices; simple operational and financial approval records under existing CEO-approved rules.
- Arabic RTL interface; essential attachments only if existing and secure.

### Deferred (not deleted)
- Advanced document center, complex automation, full bilingual UI, comprehensive accounting/ERP, advanced pricing and unnecessary architectural rewrites.
- Existing modules remain in repository; hide or disable nonessential UI/routes where appropriate after security review. No destructive migrations or removal of historical records.
- No Zoho access or integration; SO EXPO remains independent.

### Release gates (mandatory)
1. Freeze feature expansion; inventory existing functionality and map it to V1 scope.
2. Close phase 03 security gaps: actual organization and object-level authorization, financial approval and audit integrity, supplier payment amount/identity, technical/design responsibilities. Do not relax financial controls to simplify UX.
3. Pin dependencies with composer.lock; fix critical security and maintainability defects only. Refactor incrementally when justified by risk; no blanket Eloquent rewrite.
4. Simplify navigation and Arabic user workflows; verify direct URLs and role isolation.
5. Verify MySQL and SQLite regression suites, browser role workflows, backup/restore and cPanel installation with synthetic data.
6. Obtain independent financial/security review and CEO acceptance before any live data import or limited production pilot.
7. Expand only from documented operational feedback after pilot.

### Current evidence
- Phase 04 development gate previously passed; phase 05 catalog tests previously passed; private operational import remains deferred until release security gates.
- Client architecture refactor 5a08fb188ce91a840607f5f9b9d1f08e4d789612; new scope security test e093cd60aa91c10f3ee3f54849f3599a3f045d07. Verify CI before acceptance.
- No production readiness claim. This scope decision is not evidence of implemented UI changes or closed security gaps.


Recovered from approved conversation, 2026-12-19. Existing Laravel 12 project; do not rebuild. Independent from SO EXPO (repository, database, users, deployment). No fictitious operational data.

| Phase | Scope | Status |
|---|---|---|
| 01 | CEO and employee dashboards | Existing implementation reported; verification pending |
| 02 | Department manager dashboard | Existing implementation reported; verification pending |
| 03 | Employee records, hierarchy, permissions and governance | DEFERRED — open gaps retained by CEO direction |
| 04 | Clients, factories and suppliers | COMPLETE — CI 308 verified |
| 05 | Products, services and prices | Development tests passed; private production import pending |
| 06 | Document center | Open |
| 07 | Performance and reports | Verify existing implementation |
| 08 | Notifications, automation and escalation | Verify existing implementation |
| 09 | Unified design and Arabic/English | Open |
| 10 | Security and backup/restore | Open |
| 11 | Comprehensive integration and acceptance tests | Open |
| 12 | cPanel installation package | Open |

## Phase 03 closure checklist
- [ ] Verify approved organization structure, direct managers, department scope and employee records.
- [ ] Complete server-side role and object-level permission matrix; deny unauthorized direct requests.
- [ ] Supplier payments require CEO approval; finance manager may approve salary advances up to one third of approved salary; larger advances require CEO approval.
- [ ] Link advances to authoritative approved payroll records; do not trust manually submitted salary amounts.
- [ ] Record financial approval details and actors in audit trail; verify access and integrity.
- [ ] Verify final product technical release and packaging/design approval responsibilities.
- [ ] Test permitted and denied cases, cross-department access, threshold boundaries, missing salary, tampering, duplicate approvals and audit records.

## Completion gate for every phase
Review existing code; implement gaps; run relevant automated tests and fix failures; commit to GitHub; verify commit and successful test results; update this checklist with commit SHA and test evidence. Never mark complete from a report alone. Start with phase 03 as explicitly requested, then resume remaining phases in approved order, verifying phases 01 and 02 rather than rebuilding them. No production readiness claim until deployment prerequisites and acceptance tests are verified.

## Initial evidence
README.md describes Laravel 12 / PHP 8.2+, Blade, Arabic RTL and outstanding modules/tests. Commit aaaf489f211a3f596970e46638a74cec01d81fc0 adds manual salary and advance inputs to approval form; authoritative payroll linkage remains to be verified. No new functional changes or successful test runs are asserted by this baseline.

## Phase 03 progress — 2026-12-19
- Added 23 parameterized financial authorization regression cases in tests/Unit/FinancialPermissionBoundaryTest.php (commit faca732f764eda9589d2f5b318349548ee94828d). File verified on main. GitHub Actions returned no push runs at verification time; execution remains unverified. Phase remains open.

- Verified GitHub Actions PHP checks run 233 (50489780827): completed successfully for commit faca732f764eda9589d2f5b318349548ee94828d. Financial permission regression suite passed CI; payroll linkage and audit remain open.

- Payroll schema, controller, Arabic view and routes implemented; manual salary input removed. CI run 242 (50490295825) succeeded at 9f22f5ce1029fb57557163128943bac359419559. Added dedicated payroll authorization, validation and duplicate protection test at b44773430e6177851158a95136463c3dfd3be3c9; execution pending. Financial integration edge cases and full permission matrix still require verification; phase 03 remains open.

## CEO-approved financial policy — 2026-12-19
- Accountant may register and approve monthly payroll, prepare supplier payment requests and register advances.
- Supplier payment approval is CEO-only.
- Accountant may approve advances only up to one third of the employee's approved monthly salary in aggregate per month; exceeding that cumulative limit requires CEO approval. Prevent splitting requests and self-approval.
- Disbursement only after approval; record request, approval, disbursement, actors and timestamps in protected audit records. Neither role may delete audit records.
- This supersedes the provisional CEO-only payroll registry policy. Implementation and regression tests pending; phase 03 remains open.

## Phase 03 verified financial regression evidence
- Accountant payroll access and financial request preparation implemented. CI 250 succeeded (50490972208).
- Disbursement endpoint and UI implemented. CI 254 succeeded (50491227770).
- Supplier payment lifecycle integration test passed CI 255 (50491319394), commit ccc46dc52e3e79427bf971b3e837e75d23223da2.
- Cumulative advance threshold, missing payroll and tampered salary integration tests passed CI 256 (50491381221), commit e00b4a1ff7102485540d57dae3bb23b5f5b40042.
- Financial regression milestone verified. Full phase closure remains blocked by organization assignment verification, complete object-level authorization matrix, technical/design responsibility verification, and supplier payment amount capture and reconciliation. Disbursement records are internal, not bank transfers. No production acceptance asserted.

## CEO sequencing decision
Phase 03 remains incomplete and is deferred, not accepted. Begin phase 04 without removing its outstanding governance gates.
## Phase 04 acceptance checklist
- [x] Verify client and factory/supplier CRUD and validation.
- [x] Verify department-scoped access and direct URL authorization.
- [x] Verify duplicate handling, contact records, status and history.
- [x] Verify links to tasks and follow-ups, and protect referenced records.
- [x] Run integration tests and record successful CI before closure.

## Phase 04 implementation evidence
- Partner duplicate validation, editing, activation and Arabic form: commits 374be2c, 693c148, b8fcb47, 5563136.
- Client creation, editing, activation and Arabic forms: commits 6740fd2, 7961b76, 78fd3e1, 495ff45.
- CI 266 (50492869016) passed on 495ff453416ad041d394ccc519e11b871245a0b9.
- DirectoryManagementTest.php added at 26471ed93887e65dc8633175a43629a4ea8e658c; targeted test execution pending verification.
- Remaining: department-scoped access policy (currently CEO-only), concurrent duplicate prevention, change history and relationship protection tests. Phase remains open.

## CEO-approved next sequence
Complete phase 04 acceptance gates before implementing phase 05. Phase 05 must use the previously approved SO PHARMA service and pricing guide as source of truth; verify the original guide and distinguish inclusive/exclusive official fees, currency and effective dates. Do not modify Zoho CRM or Books. Preserve deferred phase 03 gates.

## Phase 04 verified regression checkpoint
- CI 296 (50494492842) succeeded at 1f830deacc7216007045a6035f2ca51314fa337c: directory lifecycle, department isolation, assigned employee visibility, relationship deletion protection and CSV import tests passed.
- Normalized identity checks and concurrent unique-conflict handling implemented at 597b8d7 and f4f2bc1. XLSX partner fixture corrected at 8955903; CI 300 (50495138569) pending at checkpoint.
- Remaining: verify CI 300; enforce non-null identity keys across all writers and fixtures; verify MySQL concurrency. Do not mark phase 04 complete until gates pass.
- Phase 05 acceptance scope: product/service master, versioned prices with currency and effective dates, fee inclusion, cost and margin, project/client/partner links, CEO-authorized changes and audit, regression tests. No Zoho access. No unverified price seed data.

## Phase 04 verified database checkpoint
- CI 300 (50495138569) passed including actual XLSX partner import.
- CI 305 (50513009256) passed at f686cbe45773c28849bdfe512e100e476c311549: 51 tests, 274 assertions, migration 000021 completed. Non-null unique directory identity keys implemented and verified on SQLite.
- Remaining closure gate: MySQL concurrent insert and migration verification; no production acceptance yet.

## Phase 04 closure — verified
CI 308 (50513287558), commit ecc36e5aa607aa02ec0a3ca61b539f7266ecced1: MySQL 8 and SQLite both passed 51 tests / 274 assertions; two-session concurrent duplicate inserts rejected for clients and partners; NULL identity rejected. Phase 04 development gate complete. Production deployment acceptance remains phase 11/12. Phase 05 begins; phase 03 remains deferred. No Zoho access.

## Phase 05 checkpoint — 2026-12-19
- [x] Catalog master, versioned prices, currency, effective dates, fee policy, commission, basic cost margin and audit; CEO-only access.
- [x] CI 316 (50515314699): MySQL and SQLite each passed 52 tests / 303 assertions, including catalog lifecycle.
- [x] Client, partner and project relationship schema, audited endpoint and RTL UI implemented (603039b, 5ff95da, b88b6cd, 3defd5f).
- [x] Private local CSV importer with dry run, explicit CEO attribution, transaction and idempotency (d7f5119); import regression test b48b1bb; CI 322 (50516306979) succeeded.
- [x] Relationship regression test b66d17d9a080d7f7a8bc312981548d82e5ef5c1d: CI 323 (50516841083), both MySQL and SQLite passed 54 tests / 341 assertions.
- [ ] Prepare confidential COM-01 V1.0 CSV outside repository; no actual commercial prices in Git history. Confirm effective date at deployment; quote-only services must have blank price.
- [ ] Run private import against authorized target database and reconcile counts, fees and source references. No production access asserted.
- [ ] Final acceptance and closure. Phase 03 remains deferred. No Zoho access.

## Operational migration sources — CEO supplied
Four source tabs across three existing spreadsheets: supplier directory; registration/manufacturing/export clients; factory contracts; incoming/outgoing shipments 2026–2027. Metadata access verified. Treat sources as read-only; stage private exports outside Git, normalize identities, reconcile duplicates and validate foreign keys before import. Do not store source URLs, credentials, actual commercial records or contracts in Git. Shipment sheet includes incoming and outgoing correspondence; classify before treating records as export shipments. Production import remains pending authorized target database access. No Zoho access.
