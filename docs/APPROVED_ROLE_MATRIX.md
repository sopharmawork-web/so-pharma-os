# Approved operational access matrix — 2026-12-19
CEO-approved business requirements, not a claim of implemented access.
Permissions attach to job functions, not employee names. CEO alone administers assignments, department moves, temporary/permanent delegation, substitutes and deactivation. Preserve history and audit changes.

| Function | Scope | Approval |
|---|---|---|
| CEO | All | All, subject to separation of duties |
| Executive assistant / HR | All departments' task/project monitoring, HR, export documents; no financial details | No financial approval or permission administration |
| Accounting / manufacturing follow-up | All financial and operational data | Advances up to one third of approved salary; supplier payments and higher advances CEO only |
| Packaging / design | Related manufacturing, suppliers/printers, quotations, purchase requests | Technical designs, specifications and agreements only |
| Scientific manager | Scientific team, registration/development oversight, manufacturing technical review; no general client files | Technical release and scientific approvals |
| Registration officer | Registration client files, products, documents, deadlines, communications and read-only approved service prices | Execution only; reports to scientific manager |
| Secretary / local shipping | Correspondence, local shipping, online orders/returns, minimum delivery contact data, recording shipping costs and COD | No financial approval |

## Implementation gates
- Existing coarse roles and individual grants do not yet implement this entire matrix.
- Implement function-based access with server-side object and field restrictions; do not grant CEO role as a shortcut.
- Test direct URLs, exports, dashboards, notifications, temporary delegation expiry, revocation and account deactivation.
- Financial rules and audit records remain intact.
- Use synthetic accounts in CI. Actual employee identities and assignments require private staging verification.
- No Zoho access or integration. No production data in Git.
