# UAT-CRM-003 — Suppress non-consenting recipients

@BABOK Related: UC-CRM-007-003, BR-CRM-09, FR-CRM-007-004
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-007-003-consent-resolution.md`

## Objective

Prove the opt-in consent registry blocks sends without current consent and allows them once consent is given.

## Preconditions

- The consent registry is populated for at least one contact.
- A send path consults the registry.

## Test Cases

### TC1 — Opt-out is blocked

- **Given** a contact is opted out
- **When** a send is attempted
- **Then** the send is suppressed and logged

### TC2 — No consent defaults to deny

- **Given** a contact has no consent record
- **When** a send is attempted
- **Then** the send is denied

### TC3 — Expired consent is denied

- **Given** consent expired in the past
- **When** a send is attempted
- **Then** the send is denied with an expiry reason

### TC4 — Fresh opt-in allows

- **Given** a fresh opt-in exists
- **When** a send is attempted
- **Then** the send proceeds

## Traceability

- **Use Case(s):** UC-CRM-007-003
- **Business Requirements:** BR-CRM-09
- **Functional Requirements:** FR-CRM-007-004

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-007-003-consent-resolution.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-007-003-consent-resolution.md`
**Children:** _none_
**Requirements tested:** BR-CRM-09, FR-CRM-007-004
