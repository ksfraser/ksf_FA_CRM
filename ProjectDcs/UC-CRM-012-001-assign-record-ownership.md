# Use Case — RBAC Record-Level Access

## UC-CRM-012-001: Assign Record Ownership

### Purpose
Assign ownership of a CRM record to a specific person, establishing person-level access control.

### Actors
- CRM Administrator
- Record Owner

### Preconditions
- User is logged in with SA_KSF_FA_CUSTOMER_MANAGE or SA_KSF_CRM_CUSTOMER_ADMIN
- Record exists in the system

### Postconditions
- Record's owned_by_person_id is set to the assigned person
- Person has view/edit rights on the record
- Assignment is logged via ksf_FA_Logging

### Steps
1. Navigate to the CRM record detail page
2. Click "Assign Owner"
3. Select a person from the person selector
4. Save the assignment

### Expected Results
- Record displays the assigned owner
- Owner can view and edit the record
- Other users cannot view/edit unless granted via team/ownership dimensions
- Audit log entry is created

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-012-record-level-rbac.md`
**Functional Requirements:** `FR-CRM-012-001`, `FR-CRM-012-003`
**Tests:** `UAT-CRM-012-001-rbac-person-own-edit-delete.md`
