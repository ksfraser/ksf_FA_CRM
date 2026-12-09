# UC-CRM-011-008 — Map external customer attributes without overwriting CRM truth

Status: Draft — proposed
Scope : ksf_FA_CRM
Author: KSF (BABOK-v2 modeled)
@BABOK Related: BR-CRM-011, FR-CRM-011-009, FR-CRM-011-001

## Use Case
Import WooCommerce and Square customer attributes, recording provenance and never overwriting CRM-owned identity fields.

## Actors
- **Primary:** Integration administrator

## Preconditions
1. A source-mapping table exists.
2. The external payload format for each source is known.

## Flow
1. Receive an external customer payload with its source identifier.
2. Match it to a CRM person/account through the source-mapping table.
3. Map only externally-owned fields (external ids, marketing opt-in source); never overwrite CRM-owned identity fields.
4. An unmatched payload becomes a pending/queued record, never a silent person.
5. Record provenance (source, timestamp) and any conflicts.
6. Surface a mapping report.

## Alternative / Exception Flows
- A1 **Identifier collision** (two sources, one person) — soft-link and keep both source ids.
- A2 **External field conflicts with CRM truth** — the CRM value wins and the conflict is logged.
- A3 **Missing required external id** — the payload is rejected with a reason.

## Acceptance
1. External attributes are stored with provenance.
2. CRM-owned fields are never overwritten by an import.
3. Unmatched payloads are queued, not dropped.
4. Conflicts are visible in the mapping report.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-011-party-account-lifecycle.md`
**Children:** _none_
**Requirements covered:** BR-CRM-011, FR-CRM-011-009, FR-CRM-011-001
**Tests:** UAT-CRM-012
