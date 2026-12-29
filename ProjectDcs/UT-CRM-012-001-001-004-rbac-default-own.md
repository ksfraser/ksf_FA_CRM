# Unit Test Requirement — RBAC Default OWN Without HRM

## UT-CRM-012-001-001-004: RBAC Default OWN When HRM Not Active

### Purpose
Verify that when HRM is not active, all records default to OWN ownership and team-level checks are skipped.

### Traces to
- FR-CRM-012-004 (Default OWN Ownership When HRM Not Active)
- BR-CRM-012 (Record-Level RBAC)

### Test Cases
1. When HRM not active, new record defaults to ownership_level = 'OWN' → PASS
2. When HRM not active, owned_by_team_id is null → PASS
3. When HRM not active, team-level RBAC returns no opinion → PASS
4. When HRM not active, person-level RBAC is primary access control → PASS
5. When HRM not active, manager can still delete any record → PASS
6. When HRM activated later, existing OWN records remain functional → PASS
7. `get_company_extensions` check correctly detects HRM absence → PASS
8. No fatal errors when HRM/Teams tables are absent → PASS

### Status
Draft
