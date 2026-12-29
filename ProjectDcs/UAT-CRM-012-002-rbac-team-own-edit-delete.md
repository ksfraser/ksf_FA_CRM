# UAT — RBAC Team Dimension

## UAT-CRM-012-002: Team Dimension — Team Members Can View/Edit

### Purpose
Verify team-level RBAC: team members can view/edit records assigned to their team; non-members cannot.

### Preconditions
- ksf_FA_CRM module is active
- ksf_FA_HRM or ksf_FA_Teams module may or may not be active
- Test records assigned to teams exist

### Test Steps
1. Log in as CSR who is a member of team "Sales"
2. Navigate to a record assigned to team "Sales" — verify view access granted
3. Click Edit — verify edit access granted
4. Log in as CSR who is NOT a member of team "Sales"
5. Attempt to view a record assigned to team "Sales" — verify access denied
6. Click Edit on team "Sales" record — verify access denied
7. Click Delete on team "Sales" record — verify access denied (manager-only)
8. Log in as Manager — verify delete access granted

### Expected Results
- Team members can view/edit team records
- Non-team-members cannot access team records
- Delete is manager-only regardless of team membership
- When HRM not active, team checks return no opinion, fall through to OWN

### Pass/Fail Criteria
**PASS:** All 8 steps produce expected results
**FAIL:** Any step produces unexpected result

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/FR-CRM-012-002-rbac-team-dimension.md`
**Unit Tests:** `UT-CRM-012-001-001-002-rbac-team-dimension.md`
