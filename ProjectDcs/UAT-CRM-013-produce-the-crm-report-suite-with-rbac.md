# UAT-CRM-013 — Produce the CRM report suite with RBAC

@BABOK Related: UC-CRM-001-005, BR-CRM-001, FR-CRM-001-001, FR-CRM-001-002, FR-CRM-001-003, FR-CRM-001-004, FR-CRM-001-005, FR-CRM-001-006, FR-CRM-001-007, FR-CRM-001-008
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-001-005-produce-customer-and-sales-reports.md`

## Objective

Prove all eight reports are reachable, honour RBAC and reconcile to the ledger, and that exports match the screen.

## Preconditions

- A Salesperson, a Manager and customer/ledger data exist.

## Test Cases

### TC1 — All eight reports listed

- **Given** a user with reporting rights opens CRM Reports
- **When** the menu is shown
- **Then** all eight reports are reachable

### TC2 — Salesperson scope

- **Given** a Salesperson is logged in
- **When** the Customer List is run
- **Then** only their own customers appear

### TC3 — Manager sees all

- **Given** a Manager is logged in
- **When** the Customer List is run
- **Then** all customers appear

### TC4 — Statement reconciles

- **Given** a customer with ledger activity exists
- **When** the Statement is run
- **Then** the closing balance reconciles to the ledger

### TC5 — Export matches totals

- **Given** a report is on screen
- **When** it is exported
- **Then** the export totals match the screen

## Traceability

- **Use Case(s):** UC-CRM-001-005
- **Business Requirements:** BR-CRM-001
- **Functional Requirements:** FR-CRM-001-001, FR-CRM-001-002, FR-CRM-001-003, FR-CRM-001-004, FR-CRM-001-005, FR-CRM-001-006, FR-CRM-001-007, FR-CRM-001-008

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-001-005-produce-customer-and-sales-reports.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-001-005-produce-customer-and-sales-reports.md`
**Children:** _none_
**Requirements tested:** BR-CRM-001, FR-CRM-001-001, FR-CRM-001-002, FR-CRM-001-003, FR-CRM-001-004, FR-CRM-001-005, FR-CRM-001-006, FR-CRM-001-007, FR-CRM-001-008
