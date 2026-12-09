# UAT-CRM-002 — Resolve a family account’s shared contacts and consent, and migrate the legacy store

@BABOK Related: UC-CRM-007-002, UC-CRM-007-003, UC-CRM-009-001, BR-CRM-09, FR-CRM-007-002, FR-CRM-007-003, FR-CRM-007-004
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-007-002-family-account-contacts.md`
- `ksf_FA_CRM/ProjectDcs/UC-CRM-007-003-consent-resolution.md`
- `ksf_FA_CRM/ProjectDcs/UC-CRM-009-001-classify-accounts-capture-consent-and-migrate-legacy-stores.md`

## Objective

Prove shared persons/contacts are visible across a household without duplication, per-person consent is honoured, and legacy rows migrate to one canonical record.

## Preconditions

- A household with two members and shared contacts exists.
- Legacy person rows and shared-layer rows both exist for at least one person.

## Test Cases

### TC1 — Shared persons layer

- **Given** a household with two accounts
- **When** a shared contact is added
- **Then** it is visible to both accounts without a duplicate person row

### TC2 — Per-person consent

- **Given** two members with different consent
- **When** consent is resolved
- **Then** each member’s consent is honoured independently

### TC3 — Channel resolution

- **Given** consent exists for email but not SMS
- **When** a send is attempted
- **Then** email is allowed and SMS is suppressed

### TC4 — Legacy migration

- **Given** legacy and shared rows exist for one person
- **When** migration runs
- **Then** there is one canonical shared row and the legacy row is retired

### TC5 — Conflicting consent

- **Given** two consent records with different timestamps
- **When** consent is resolved
- **Then** the most recent wins and the conflict is flagged

## Traceability

- **Use Case(s):** UC-CRM-007-002, UC-CRM-007-003, UC-CRM-009-001
- **Business Requirements:** BR-CRM-09
- **Functional Requirements:** FR-CRM-007-002, FR-CRM-007-003, FR-CRM-007-004

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-007-002-family-account-contacts.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-007-002-family-account-contacts.md`, `ksf_FA_CRM/ProjectDcs/UC-CRM-007-003-consent-resolution.md`, `ksf_FA_CRM/ProjectDcs/UC-CRM-009-001-classify-accounts-capture-consent-and-migrate-legacy-stores.md`
**Children:** _none_
**Requirements tested:** BR-CRM-09, FR-CRM-007-002, FR-CRM-007-003, FR-CRM-007-004
