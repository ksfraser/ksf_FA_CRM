# UAT-CRM-015 — Read CRM dashboards and KPIs

@BABOK Related: UC-CRM-007-004, BR-CRM-07
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-007-004-read-crm-dashboards-and-kpis.md`

## Objective

Prove dashboard counts match the underlying tables, the forecast and expiring-contract cards are correct, and drill-through preserves filters.

## Preconditions

- Customers, opportunities, leads and contracts exist; a Manager and a Salesperson exist.

## Test Cases

### TC1 — Counts match

- **Given** known table counts
- **When** the dashboard opens
- **Then** the customer/opportunity/lead counts match the tables

### TC2 — Forecast card

- **Given** a pipeline forecast exists
- **When** the dashboard opens
- **Then** the forecast card equals the resolver result

### TC3 — Expiring contracts

- **Given** a contract expires inside the window
- **When** the dashboard opens
- **Then** the expiring-contract card lists it

### TC4 — RBAC scope

- **Given** a Salesperson is logged in
- **When** the dashboard opens
- **Then** KPIs are scoped to their data

### TC5 — Drill-through filter

- **Given** a KPI card is shown
- **When** it is clicked
- **Then** the filtered list preserves the filter

## Traceability

- **Use Case(s):** UC-CRM-007-004
- **Business Requirements:** BR-CRM-07
- **Functional Requirements:** _none_

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-007-004-read-crm-dashboards-and-kpis.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-007-004-read-crm-dashboards-and-kpis.md`
**Children:** _none_
**Requirements tested:** BR-CRM-07
