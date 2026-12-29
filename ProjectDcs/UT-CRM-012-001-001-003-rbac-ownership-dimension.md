# Unit Test Requirement — RBAC Ownership Dimension

## UT-CRM-012-001-001-003: RBAC Ownership Dimension — OWN/MANAGED/SHARED

### Purpose
Verify ownership-level RBAC: OWN records are owner-controlled, MANAGED records are manager-controlled, SHARED records follow the shares table.

### Traces to
- FR-CRM-012-003 (Ownership-Level View/Edit/Delete Access)
- BR-CRM-012 (Record-Level RBAC)

### Test Cases
1. OWN record: owner can view/edit → PASS
2. OWN record: non-owner cannot view → PASS
3. MANAGED record: any user with VIEW can view → PASS
4. MANAGED record: only manager can edit → PASS
5. MANAGED record: only manager can delete → PASS
6. SHARED record: shared user can view/edit per share rights → PASS
7. SHARED record: non-shared user cannot access → PASS
8. `authorize` hook checks ownership_level column → PASS

### Status
Draft
