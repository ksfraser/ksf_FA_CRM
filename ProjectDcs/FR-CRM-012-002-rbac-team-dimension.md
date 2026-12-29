# FR-CRM-012-002 — Team-Level View/Edit/Delete Access on CRM Records

**Issue:** ksf_FA_CRM #RBAC-002
**Related BR:** BR-CRM-012 (Record-Level RBAC)
**Modules:** ksf_FA_CRM, ksf_FA_RBAC, ksf_FA_Teams (optional), all ksf_FA_CRM_* submodules
**Status:** DESIGN (draft — no code yet)
**Traces to:** BR-CRM-012

## Decision Summary

CRM records must support team-level ownership: a record can be assigned to a team, and team members have view/edit rights per team policy. When HRM is not active, teams are not defined and this dimension falls back to OWN ownership (see FR-CRM-012-004).

Team-level RBAC is the middle dimension: broader than person-level, narrower than ownership-level.

## Functional Requirements

1. **Team assignment.** Every CRM record has an optional `owned_by_team_id` column referencing `ksf_FA_Teams` team definitions. When HRM/kst_FA_Teams is not active, this column is null and the record defaults to OWN ownership.

2. **Team-level view access.** A user with `SA_<MODULE>_VIEW` can view a record if:
   - They are a member of the record's team, AND
   - The team policy grants view rights to team members

3. **Team-level edit access.** A user with `SA_<MODULE>_MANAGE` can edit a record if:
   - They are a member of the record's team, AND
   - The team policy grants edit rights to team members

4. **Team-level delete access.** Delete is manager-only regardless of team membership (see FR-CRM-012-005).

5. **HRM not active fallback.** When `ksf_FA_HRM` or `ksf_FA_Teams` is not active:
   - Team definitions do not exist
   - All records default to OWN ownership
   - Team-level checks return no opinion (null) and fall through to person/ownership dimensions

6. **RBAC authorization hook.** Team-level checks are performed by the `ksf_FA_RBAC` `authorize` hook responder when `resource_type` is a CRM record type and a team is assigned.

## Acceptance

- A CSR who is a member of team "Sales" can view/edit a customer record assigned to team "Sales".
- A CSR who is NOT a member of team "Sales" cannot view/edit a customer record assigned to team "Sales".
- When HRM is not active, all records default to OWN ownership and team-level checks are skipped.
- Team membership changes are reflected immediately in access decisions.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-012-record-level-rbac.md`
**Use Cases:** `UC-CRM-012-001-assign-record-ownership.md`
**Tests:** `UAT-CRM-012-002-rbac-team-own-edit-delete.md`
**Unit Tests:** `UT-CRM-012-001-001-002-rbac-team-dimension.md`
