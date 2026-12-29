# FR-CRM-012-003 — Ownership-Level View/Edit/Delete Access on CRM Records

**Issue:** ksf_FA_CRM #RBAC-003
**Related BR:** BR-CRM-012 (Record-Level RBAC)
**Modules:** ksf_FA_CRM, ksf_FA_RBAC, all ksf_FA_CRM_* submodules
**Status:** DESIGN (draft — no code yet)
**Traces to:** BR-CRM-012

## Decision Summary

CRM records must support three ownership levels: OWN, MANAGED, and SHARED. These determine the baseline access for all users regardless of person or team dimension.

- OWN: The record creator/owner has full rights; others have none unless granted
- MANAGED: Admin-assigned ownership; managers have full rights, others have view-only
- SHARED: Explicitly shared with specific users/teams; access granted per-share

Ownership-level RBAC is the broadest dimension and sets the default policy.

## Functional Requirements

1. **Ownership level column.** Every CRM record has an `ownership_level` column with values: 'OWN', 'MANAGED', 'SHARED'. Default is 'OWN'.

2. **OWN access.** The record owner has view/edit rights. Other users have no access unless granted through person/team dimensions. Delete is manager-only.

3. **MANAGED access.** Managers (users with manager role) have full view/edit/delete rights. Non-managers have view-only rights. Create rights depend on `SA_<MODULE>_MANAGE`.

4. **SHARED access.** Access is granted per-share via a `ksf_FA_CRM_record_shares` table linking records to users/teams with specific rights (view/edit/delete).

5. **RBAC authorization hook.** Ownership-level checks are performed by the `ksf_FA_RBAC` `authorize` hook responder, checking the `ownership_level` column and the user's role against the policy.

6. **Admin configuration.** Admin screens per submodule allow setting default ownership level and managing shares.

## Acceptance

- An OWN record is viewable/editable only by its owner (delete by manager only).
- A MANAGED record is viewable by all users with `SA_<MODULE>_VIEW`, editable by managers only.
- A SHARED record is accessible only to users/teams listed in the shares table.
- Admin screens allow changing a record's ownership level and managing shares.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-012-record-level-rbac.md`
**Use Cases:** `UC-CRM-012-001-assign-record-ownership.md`, `UC-CRM-012-002-check-record-access.md`
**Tests:** `UAT-CRM-012-001-rbac-person-own-edit-delete.md`, `UAT-CRM-012-003-rbac-default-own-no-hrm.md`
**Unit Tests:** `UT-CRM-012-001-001-003-rbac-ownership-dimension.md`
