# UC-CRM-001-005 — Produce the CRM customer and sales reports

Status: Draft — proposed
Scope : ksf_FA_CRM
Author: KSF (BABOK-v2 modeled)
@BABOK Related: BR-CRM-001, FR-CRM-001-001, FR-CRM-001-002, FR-CRM-001-003, FR-CRM-001-004, FR-CRM-001-005, FR-CRM-001-006, FR-CRM-001-007, FR-CRM-001-008

## Use Case
Generate and export the eight CRM reports, each honouring RBAC visibility so a user only ever sees customers and values they are entitled to.

## Actors
- **Primary:** CRM user with a reporting role (Salesperson, Sales Manager or CRM Admin)

## Preconditions
1. User is logged in and holds a CRM reporting capability.
2. Base customer, ledger and product data exist for the reporting period.
3. Optional filters (salesman, area, dates) are known.

## Flow
1. Open the CRM Reports area and pick a report: Customer List, Transaction Listing, Statement, Low GP, Product Labels, Spec Sheet, Sales Commission or Work Order.
2. Enter the report parameters (salesman, area, date range, include-inactive, comments).
3. The system applies RBAC: a Salesperson is scoped to their own customers; a Manager or Admin sees all; a user without the capability is denied.
4. The system queries the FA tables and renders the report with company header and the chosen parameters.
5. The user prints or exports (PDF/CSV); the run and parameters are recorded.

## Alternative / Exception Flows
- A1 **No rows** — an explicit empty result is shown, never a blank or misleading page.
- A2 **Capability missing** — access is denied and no partial data is exposed.
- A3 **Invalid date range** — a validation error is shown and previously entered parameters are preserved.

## Acceptance
1. All eight reports are reachable and each enforces RBAC.
2. A Salesperson cannot see another salesman’s customers or values.
3. The Customer Statement reconciles to the ledger for the selected period.
4. An export matches the on-screen totals exactly.
5. A denied user receives no partial data.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-001.md`
**Children:** _none_
**Requirements covered:** BR-CRM-001, FR-CRM-001-001, FR-CRM-001-002, FR-CRM-001-003, FR-CRM-001-004, FR-CRM-001-005, FR-CRM-001-006, FR-CRM-001-007, FR-CRM-001-008
**Tests:** UAT-CRM-013
