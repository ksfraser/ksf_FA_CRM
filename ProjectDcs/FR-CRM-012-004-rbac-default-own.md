# FR-CRM-012-004 — Default OWN Ownership When HRM Not Active

**Issue:** ksf_FA_CRM #RBAC-004
**Related BR:** BR-CRM-012 (Record-Level RBAC)
**Modules:** ksf_FA_CRM, ksf_FA_RBAC, ksf_FA_HRM (optional), ksf_FA_Teams (optional), all ksf_FA_CRM_* submodules
**Status:** DESIGN (draft — no code yet)
**Traces to:** BR-CRM-012

## Decision Summary

When HRM is not active, teams are not defined and team-level RBAC cannot function. In this case, all CRM records default to OWN ownership, and the person dimension is the only active access control (besides manager-only delete).

## Functional Requirements

1. **HRM/Teams detection.** At module activation and at runtime, the module checks whether `ksf_FA_HRM` and/or `ksf_FA_Teams` is active via `get_company_extensions($company)` and `isset($Hooks['ksf_FA_HRM'])` / `isset($Hooks['ksf_FA_Teams'])`.

2. **Default OWN.** When HRM/Teams is not active:
   - All new records default to `ownership_level = 'OWN'`
   - `owned_by_team_id` is null
   - Team-level RBAC checks return no opinion (null)
   - Person-level RBAC is the primary access control

3. **Graceful degradation.** The module functions correctly without HRM/Teams. Person-level ownership, manager-only delete, and admin screens all work with OWN defaults.

4. **HRM activation later.** If HRM/Teams is activated after records exist with OWN defaults, those records can be migrated to team ownership via the admin screens.

5. **RBAC authorization hook.** The `authorize` hook responder checks HRM/Teams active status before evaluating team-level dimension.

## Acceptance

- When HRM is not active, a new customer record defaults to OWN ownership.
- When HRM is not active, only the record creator can view/edit the record (manager can delete).
- When HRM is activated later, existing OWN records remain functional and can be reassigned to teams.
- No errors or fatal conditions occur when HRM/Teams tables are absent.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-012-record-level-rbac.md`
**Use Cases:** `UC-CRM-012-003-check-access-without-hrm.md`
**Tests:** `UAT-CRM-012-003-rbac-default-own-no-hrm.md`
**Unit Tests:** `UT-CRM-012-001-001-004-rbac-default-own.md`
