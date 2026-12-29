# UAT — RBAC Default OWN Without HRM

## UAT-CRM-012-003: Default OWN When HRM Not Active

### Purpose
Verify that when HRM is not active, all records default to OWN ownership.

### Preconditions
- ksf_FA_CRM module is active
- HRM module is NOT active

### Test Steps
1. Verify HRM module is not active in Extensions page
2. Create a new customer record
3. Verify record defaults to OWN ownership
4. Log in as the record creator — verify view/edit access granted
5. Log in as a different CSR — verify view access denied
6. Log in as the record creator — verify delete access denied (manager-only)
7. Log in as Manager — verify delete access granted
8. Activate HRM module — verify existing OWN records still work

### Expected Results
- New records default to OWN ownership when HRM not active
- Person-level access control is primary without teams
- Manager-only delete still enforced
- No fatal errors when HRM tables absent
- HRM activation later doesn't break existing OWN records

### Pass/Fail Criteria
**PASS:** All 8 steps produce expected results
**FAIL:** Any step produces unexpected result

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/FR-CRM-012-004-rbac-default-own.md`
**Unit Tests:** `UT-CRM-012-001-001-004-rbac-default-own.md`
