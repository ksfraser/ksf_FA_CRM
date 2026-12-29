# Unit Test Requirement — RBAC Person Dimension

## UT-CRM-012-001-001-001: RBAC Person Dimension — Own Can View/Edit, Manager Can Delete

### Purpose
Verify person-level RBAC: the record owner can view and edit their own records, but only managers can delete.

### Traces to
- FR-CRM-012-001 (Person-Level View/Edit/Delete Access)
- BR-CRM-012 (Record-Level RBAC)

### Test Cases
1. Record owner with SA_<MODULE>_VIEW can view their own record → PASS
2. Record owner with SA_<MODULE>_MANAGE can edit their own record → PASS
3. Non-owner user cannot view another person's record → PASS
4. Record owner cannot delete their own record (delete is manager-only) → PASS
5. Manager can delete any record regardless of ownership → PASS
6. `authorize` hook returns true for owner view/edit → PASS
7. `authorize` hook returns false for non-owner view → PASS
8. `authorize` hook returns true for manager delete → PASS

### Status
Draft
