# Business Requirements - Record-Level RBAC

## BR-CRM-012: Record-Level RBAC with Person/Team/Ownership Breakout

### Purpose
Provide record-level access control for CRM records (customers, contacts, opportunities, activities, quotes, etc.) with three ownership dimensions: person, team, and ownership. Each dimension supports independent view/edit/delete permissions. When HRM is not active, default to "OWN" ownership since teams are not defined.

### Scope
- Person-level RBAC: a record can be owned by an individual person; that person has view/edit/delete rights
- Team-level RBAC: a record can be owned by a team; team members have view/edit rights per team policy
- Ownership-level RBAC: OWN (record creator/owner) vs MANAGED (admin-assigned) vs SHARED (explicitly shared)
- Default OWN resolution when HRM is not active (no teams defined)
- Separate FA access levels: OWN can create/edit/view; managers only can delete
- Admin screens per submodule for configuring RBAC roles and ownerships

### Stakeholders
- CRM Administrators (configure RBAC roles and ownerships)
- CSRs (create/edit/view own records)
- Managers (delete records, override ownership)
- Team leads (team-level access management)
- HRM integration (team membership source, optional)

### Dependencies
- `ksf_FA_RBAC` for record-level authorization (`authorize` hook)
- `ksf_FA_Logging` for audit logging of RBAC decisions
- `ksf_FA_Teams` for team definitions (optional; if not active, default to OWN)
- `ksf_FA_HRM` for person/team membership (optional; if not active, default to OWN)

### Requirements
- FR-CRM-012-001: Person-level view/edit/delete access on CRM records
- FR-CRM-012-002: Team-level view/edit/delete access on CRM records
- FR-CRM-012-003: Ownership-level (OWN/MANAGED/SHARED) view/edit/delete access
- FR-CRM-012-004: Default OWN ownership when HRM is not active
- FR-CRM-012-005: Separate FA access levels — OWN can create/edit/view; managers only can delete
- FR-CRM-012-006: Admin screens per submodule for RBAC role and ownership configuration
- FR-CRM-012-007: RBAC authorization checked via `authorize` hook before every CRUD action
- FR-CRM-012-008: Audit log of all RBAC access decisions via `ksf_FA_Logging`

### Status
Draft

## Relationships

**Parent:** _none_
**Use Cases:** `UC-CRM-012-001-assign-record-ownership.md`, `UC-CRM-012-002-check-record-access.md`
**Tests:** `UAT-CRM-012-001-rbac-person-own-edit-delete.md`, `UAT-CRM-012-002-rbac-team-own-edit-delete.md`, `UAT-CRM-012-003-rbac-default-own-no-hrm.md`
**Unit Tests:** `UT-CRM-012-001-001-001-rbac-person-dimension.md`, `UT-CRM-012-001-001-002-rbac-team-dimension.md`, `UT-CRM-012-001-001-003-rbac-ownership-dimension.md`
