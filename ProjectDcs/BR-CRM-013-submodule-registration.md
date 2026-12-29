# BR-CRM-013: CRM Submodule Registration Protocol

### Purpose
Define the protocol by which CRM submodules (ksf_FA_Customer, ksf_FA_Contact, ksf_FA_Insurance, etc.) register their tabs, security areas, and capabilities with the main ksf_FA_CRM module via the `crm_register_tabs` hook.

### Scope
- `crm_register_tabs(&$data)` hook fired by `CrmAppShell::boot()` after `session.inc`
- Submodule tabs appear in the CRM app shell menu with their own security area
- Each submodule tab is access-checked against its own `SA_*` area (not the CRM default)
- 4-method discovery contract: `getModuleConstants`, `getModuleCapabilities`, `hasCapability`, `respondToCapabilityRequest`
- Security areas declared as strings (not integers) for `add_rapp_function`/`add_lapp_function`

### Stakeholders
- CRM Administrators (manage which submodule tabs are visible)
- Submodule developers (register their tabs correctly)
- End users (navigate CRM submodules via the CRM menu)

### Dependencies
- `ksf_FA_CRM` main module (provides `crm_register_tabs` hook and `CrmAppShell`)
- `ksf_FA_RBAC` for security area enforcement
- `ksf_FA_Logging` for registration audit

### Requirements
- FR-CRM-013-001: Submodule registers tab via `crm_register_tabs` hook
- FR-CRM-013-002: Tab has its own security area string (e.g. 'SA_INSURANCE_VIEW')
- FR-CRM-013-003: Tab access enforced against its own area, not CRM default
- FR-CRM-013-004: 4-method discovery contract implemented by each submodule
- FR-CRM-013-005: `index.php` calls `boot()` before resolving `?view=` and assigning `$page_security`
- FR-CRM-013-006: `add_access_extensions()` called before `page()` and before `crm_register_tabs` hook
- FR-CRM-013-007: Registration audit logged via `ksf_FA_Logging`

### Status
Draft

## Relationships

**Parent:** _none_
**Use Cases:** `UC-CRM-013-001-register-submodule-tab.md`
**Tests:** `UAT-CRM-013-001-submodule-tab-access.md`
**Unit Tests:** `UT-CRM-013-001-001-001-submodule-registration.md`
