# UAT-CRM-022 — Classify, capture consent and migrate the legacy store

@BABOK Related: UC-CRM-009-001, BR-CRM-09, FR-CRM-007-003
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-009-001-classify-accounts-capture-consent-and-migrate-legacy-stores.md`

## Objective

Prove classification/consent are audited, duplicates migrate to one canonical row, consumers see current consent, and rollback is resumable.

## Preconditions

- Legacy and shared rows and an ambiguous duplicate exist.

## Test Cases

### TC1 — Classification audited

- **Given** an account is classified
- **When** it is saved
- **Then** the classification persists with an audit entry

### TC2 — Migrate duplicates

- **Given** legacy and shared rows for one person
- **When** migration runs
- **Then** one canonical row remains and the legacy row is retired

### TC3 — Consent to consumers

- **Given** consent changes
- **When** consumers are queried
- **Then** they see the current consent and suppression applies

### TC4 — Ambiguous queued

- **Given** an ambiguous duplicate exists
- **When** migration runs
- **Then** it is queued, not auto-merged

### TC5 — Rollback resumable

- **Given** a migration step fails
- **When** migration runs
- **Then** it rolls back and can resume

## Traceability

- **Use Case(s):** UC-CRM-009-001
- **Business Requirements:** BR-CRM-09
- **Functional Requirements:** FR-CRM-007-003

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-009-001-classify-accounts-capture-consent-and-migrate-legacy-stores.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-009-001-classify-accounts-capture-consent-and-migrate-legacy-stores.md`
**Children:** _none_
**Requirements tested:** BR-CRM-09, FR-CRM-007-003
