# Unit Test Requirement — Submodule Registration

## UT-CRM-013-001-001-001: Submodule Registration via crm_register_tabs

### Purpose
Verify that CRM submodules register their tabs via the `crm_register_tabs` hook with correct security areas and that tab access is enforced against the submodule's own area.

### Traces to
- FR-CRM-013-001 (Submodule Registers Tab via crm_register_tabs Hook)
- BR-CRM-013 (CRM Submodule Registration Protocol)

### Test Cases
1. Submodule's `crm_register_tabs` adds a tab entry to `$data['tabs']` → PASS
2. Tab entry has `security` as a string (e.g. 'SA_INSURANCE_VIEW') → PASS
3. Tab entry has `controller_class` pointing to submodule's controller → PASS
4. Tab entry has `page` pointing to submodule's page file → PASS
5. `index.php` calls `boot()` before resolving `?view=` → PASS
6. `add_access_extensions()` called before `page()` → PASS
7. Tab access enforced against tab's own security area → PASS
8. User without tab's area gets FA denial message → PASS
9. 4-method discovery contract responds to 'capabilities' request → PASS
10. 4-method discovery contract responds to 'constants' request → PASS
11. 4-method discovery contract responds to 'has:<cap>' request → PASS

### Status
Draft
