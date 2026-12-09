# UAT-CRM-007 — Spin off and sell a subsidiary

@BABOK Related: UC-CRM-011-003, BR-CRM-011, FR-CRM-011-004
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-011-003-spin-off-and-sell-a-subsidiary.md`

## Objective

Prove a subsidiary account can be spun off and sold, preserving history and archiving prior links.

## Preconditions

- A parent account with a subsidiary relationship exists.

## Test Cases

### TC1 — Spin-off creates account

- **Given** a subsidiary relationship exists
- **When** it is spun off
- **Then** a separate account is created

### TC2 — Sale records new owner

- **Given** the spun-off account is sold
- **When** the sale is recorded
- **Then** the new ownership is captured with the effective date

### TC3 — Prior links archived

- **Given** the sale completes
- **When** the links are inspected
- **Then** the old relationships are archived, not deleted

### TC4 — Partial data rolls back

- **Given** an invalid step is encountered mid-process
- **When** the process runs
- **Then** it rolls back atomically

## Traceability

- **Use Case(s):** UC-CRM-011-003
- **Business Requirements:** BR-CRM-011
- **Functional Requirements:** FR-CRM-011-004

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-003-spin-off-and-sell-a-subsidiary.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-003-spin-off-and-sell-a-subsidiary.md`
**Children:** _none_
**Requirements tested:** BR-CRM-011, FR-CRM-011-004
