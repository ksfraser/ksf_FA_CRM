# Use Case — Register Submodule Tab

## UC-CRM-013-001: Register Submodule Tab with CRM

### Purpose
Register a CRM submodule tab with the main CRM module via the crm_register_tabs hook.

### Actors
- Submodule Developer
- CRM Administrator

### Preconditions
- ksf_FA_CRM main module is active
- Submodule is installed and activated

### Postconditions
- Submodule tab appears in CRM menu
- Tab has its own security area
- Tab access is enforced against submodule's area

### Steps
1. Implement crm_register_tabs() in submodule's hooks class
2. Activate the submodule
3. Navigate to CRM menu
4. Verify submodule tab appears
5. Click the tab — verify it loads under its own security area
6. Verify access denial for users without the tab's area

### Expected Results
- Tab is registered and visible in CRM menu
- Tab has string-based security area (not integer)
- Tab access is independently enforced
- 4-method discovery contract responds correctly

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-013-submodule-registration.md`
**Functional Requirements:** `FR-CRM-013-001`
**Tests:** `UAT-CRM-013-001-submodule-tab-access.md`
