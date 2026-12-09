# UAT-CRM-006 — Split a household account on divorce

@BABOK Related: UC-CRM-011-002, BR-CRM-011, FR-CRM-011-003
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-011-002-split-a-household-account-on-divorce.md`

## Objective

Prove a household account can be split into separate accounts with balances and allocations distributed correctly.

## Preconditions

- A household account with two members and shared balances exists.

## Test Cases

### TC1 — Balances split

- **Given** a household account is split
- **When** the split completes
- **Then** balances and allocations are distributed as selected

### TC2 — Household updated

- **Given** the split completes
- **When** the household party is inspected
- **Then** its membership reflects the split

### TC3 — Audit event written

- **Given** the split completes
- **When** the event log is inspected
- **Then** one event records the split and the actor

### TC4 — Invalid selection refused

- **Given** an invalid allocation split is supplied
- **When** the split is attempted
- **Then** it is refused with no partial write

## Traceability

- **Use Case(s):** UC-CRM-011-002
- **Business Requirements:** BR-CRM-011
- **Functional Requirements:** FR-CRM-011-003

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-002-split-a-household-account-on-divorce.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-002-split-a-household-account-on-divorce.md`
**Children:** _none_
**Requirements tested:** BR-CRM-011, FR-CRM-011-003
