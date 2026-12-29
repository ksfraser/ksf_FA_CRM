# Use Case — Check Record Access

## UC-CRM-012-002: Check Record-Level Access

### Purpose
Verify that a user's access to a CRM record is correctly evaluated against person, team, and ownership dimensions.

### Actors
- CSR
- Manager
- Administrator

### Preconditions
- User is logged in
- CRM records exist with various ownership levels

### Postconditions
- Access decision is correct for each dimension
- Denied access shows FA's denial message
- Access check is logged via ksf_FA_Logging

### Steps
1. Log in as a CSR
2. Attempt to view a record owned by another person
3. Verify access is denied
4. Log in as a manager
5. Attempt to delete a record they don't own
6. Verify access is granted

### Expected Results
- Person dimension: owner can view/edit; non-owner cannot
- Delete dimension: only managers can delete
- Team dimension: team members can access team records
- Ownership dimension: OWN/MANAGED/SHARED policies enforced

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-012-record-level-rbac.md`
**Functional Requirements:** `FR-CRM-012-001`, `FR-CRM-012-002`, `FR-CRM-012-003`
**Tests:** `UAT-CRM-012-001-rbac-person-own-edit-delete.md`, `UAT-CRM-012-002-rbac-team-own-edit-delete.md`
