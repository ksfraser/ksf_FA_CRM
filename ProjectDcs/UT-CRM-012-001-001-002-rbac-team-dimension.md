# Unit Test Requirement — RBAC Team Dimension

## UT-CRM-012-001-001-002: RBAC Team Dimension — Team Members Can View/Edit

### Purpose
Verify team-level RBAC: team members can view/edit records assigned to their team; non-members cannot.

### Traces to
- FR-CRM-012-002 (Team-Level View/Edit/Delete Access)
- BR-CRM-012 (Record-Level RBAC)

### Test Cases
1. Team member can view a record assigned to their team → PASS
2. Team member can edit a record assigned to their team → PASS
3. Non-team-member cannot view a record assigned to another team → PASS
4. Non-team-member cannot edit a record assigned to another team → PASS
5. Team member cannot delete a record (delete is manager-only) → PASS
6. Manager can delete a record assigned to any team → PASS
7. When HRM not active, team-level checks return no opinion → PASS
8. `authorize` hook checks team membership before granting access → PASS

### Status
Draft
