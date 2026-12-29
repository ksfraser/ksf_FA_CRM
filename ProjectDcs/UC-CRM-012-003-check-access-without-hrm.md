# Use Case — Check Access Without HRM

## UC-CRM-012-003: Check Access Without HRM Active

### Purpose
Verify that when HRM is not active, all records default to OWN ownership and team-level checks are skipped.

### Actors
- CSR
- System Administrator

### Preconditions
- HRM module is NOT active
- CRM records exist with default OWN ownership

### Postconditions
- Records default to OWN ownership
- Person-level access is the primary control
- Manager-only delete still works
- No errors occur when HRM tables are absent

### Steps
1. Verify HRM module is not active
2. Create a new customer record
3. Verify it defaults to OWN ownership
4. Attempt to view as a non-owner — verify denied
5. Attempt to delete as the owner — verify denied (manager-only)
6. Log in as manager and delete — verify granted

### Expected Results
- No fatal errors when HRM tables are absent
- Default OWN ownership applied
- Person-level access control works without teams
- Manager-only delete enforced

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-012-record-level-rbac.md`
**Functional Requirements:** `FR-CRM-012-004`
**Tests:** `UAT-CRM-012-003-rbac-default-own-no-hrm.md`
