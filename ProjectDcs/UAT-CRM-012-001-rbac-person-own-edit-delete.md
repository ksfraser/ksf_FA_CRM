# UAT — RBAC Person Dimension

## UAT-CRM-012-001: Person Dimension — Own Can View/Edit, Manager Can Delete

### Purpose
Verify person-level RBAC: the record owner can view and edit their own records, but only managers can delete.

### Preconditions
- ksf_FA_CRM module is active
- Test customer records exist with known owners
- Test users have appropriate security areas

### Test Steps
1. Log in as CSR who owns record #100
2. Navigate to record #100 — verify view access granted
3. Click Edit on record #100 — verify edit access granted
4. Click Delete on record #100 — verify access denied (manager-only)
5. Log in as Manager with SA_KSF_CRM_CUSTOMER_ADMIN
6. Navigate to record #100 — verify delete access granted
7. Log in as CSR who does NOT own record #100
8. Attempt to view record #100 — verify access denied

### Expected Results
- Record owner can view and edit their own record
- Record owner cannot delete their own record
- Manager can delete any record
- Non-owner cannot view another person's record
- All access decisions are logged via ksf_FA_Logging

### Pass/Fail Criteria
**PASS:** All 8 steps produce expected results
**FAIL:** Any step produces unexpected result

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/FR-CRM-012-001-rbac-person-dimension.md`
**Unit Tests:** `UT-CRM-012-001-001-001-rbac-person-dimension.md`
