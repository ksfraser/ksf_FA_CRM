# UC-CRM-007-004 — Read CRM dashboards and KPIs

Status: Draft — proposed
Scope : ksf_FA_CRM
Author: KSF (BABOK-v2 modeled)
@BABOK Related: BR-CRM-07

## Use Case
View accurate customer/opportunity/lead counts, the weighted forecast and expiring contracts, scoped by RBAC, with drill-through.

## Actors
- **Primary:** CRM user or Manager

## Preconditions
1. Opportunity, lead, contract and follow-up data exist.
2. The forecast resolver (BR-CRM-01) and contract tracking (BR-CRM-06) are available.

## Flow
1. Open the dashboard.
2. The system computes the customer, opportunity and lead counts (replacing the three-counter stub).
3. It shows upcoming follow-ups and recent opportunities.
4. It shows the weighted forecast and expiring contracts.
5. The user drills from a KPI to the filtered underlying list.

## Alternative / Exception Flows
- A1 **No data** — zero-state cards are shown, not errors.
- A2 **Limited user scope** — every KPI respects RBAC.
- A3 **Slow query** — results are cached or limited with an indicator.

## Acceptance
1. Counts match the underlying tables for the user’s scope.
2. The forecast card equals the pipeline forecast resolver.
3. The expiring-contract card matches contracts within the window.
4. Drill-through preserves the filter.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-07-crm-dashboards-kpis.md`
**Children:** _none_
**Requirements covered:** BR-CRM-07
**Tests:** UAT-CRM-015
