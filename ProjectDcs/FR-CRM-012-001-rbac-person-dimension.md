# FR-CRM-012-001 — Person-Level View/Edit/Delete Access on CRM Records

**Issue:** ksf_FA_CRM #RBAC-001
**Related BR:** BR-CRM-012 (Record-Level RBAC)
**Modules:** ksf_FA_CRM, ksf_FA_RBAC, all ksf_FA_CRM_* submodules
**Status:** DESIGN (draft — no code yet)
**Traces to:** BR-CRM-012

## Decision Summary

CRM records must support person-level ownership: a record is owned by a specific person (the creator or an assigned owner). That person has view, edit, and delete rights on the record they own. Other persons have no access unless granted through team or ownership dimensions.

Person-level RBAC is the most granular dimension and takes precedence when the accessing user is the record owner.

## Functional Requirements

1. **Record ownership assignment.** Every CRM record (customer, contact, opportunity, activity, quote, etc.) has an `owned_by_person_id` column referencing `crm_persons.id`. The record creator is the default owner.

2. **Person-level view access.** A user with `SA_<MODULE>_VIEW` can view a record if:
   - They are the record owner (`owned_by_person_id` matches their person id), OR
   - They have team-level or ownership-level access (see FR-CRM-012-002, FR-CRM-012-003)

3. **Person-level edit access.** A user with `SA_<MODULE>_MANAGE` can edit a record if:
   - They are the record owner, OR
   - They have team-level or ownership-level edit rights

4. **Person-level delete access.** Only managers (users with the manager role) can delete records, regardless of ownership. Person-level ownership does NOT confer delete rights.

5. **RBAC authorization hook.** Before every CRUD action on a CRM record, the module calls `hook_invoke_first('ksf_FA_RBAC', 'authorize', $data)` with:
   - `user_id` — the FA user id
   - `action` — 'view' | 'edit' | 'delete' | 'create'
   - `module` — the CRM submodule name (e.g. 'customer', 'contact', 'opportunity')
   - `resource_type` — the record type
   - `resource_id` — the record id (null for create)

6. **Default deny.** If no RBAC voter returns true and FA's `page_security` area check also fails, access is denied. Default is deny.

## Acceptance

- A CSR can view and edit a customer record they created.
- A CSR cannot view a customer record owned by another CSR (unless team/ownership grants access).
- A manager can delete any customer record regardless of ownership.
- A CSR cannot delete a customer record they own (delete is manager-only).
- The `authorize` hook is called before every CRUD action and its return value is honored.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-012-record-level-rbac.md`
**Use Cases:** `UC-CRM-012-001-assign-record-ownership.md`, `UC-CRM-012-002-check-record-access.md`
**Tests:** `UAT-CRM-012-001-rbac-person-own-edit-delete.md`
**Unit Tests:** `UT-CRM-012-001-001-001-rbac-person-dimension.md`
