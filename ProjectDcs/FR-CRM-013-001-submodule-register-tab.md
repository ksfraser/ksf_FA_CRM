# FR-CRM-013-001 — Submodule Registers Tab via crm_register_tabs Hook

**Issue:** ksf_FA_CRM #SUBMOD-001
**Related BR:** BR-CRM-013 (CRM Submodule Registration Protocol)
**Modules:** ksf_FA_CRM, all ksf_FA_CRM_* submodules
**Status:** DESIGN (draft — no code yet)
**Traces to:** BR-CRM-013

## Decision Summary

CRM submodules register their UI tabs with the main CRM module by implementing the `crm_register_tabs(&$data)` hook method. The main module's `CrmAppShell::boot()` fires `hook_invoke_all('crm_register_tabs', $data)` and merges whatever responders push into `$data['tabs']`.

## Functional Requirements

1. **Hook signature.** Each submodule's hooks class implements:
   ```php
   public function crm_register_tabs(&$data)
   {
       if (!isset($data['tabs']) || !is_array($data['tabs'])) {
           $data['tabs'] = [];
       }
       $data['tabs'][] = [
           'key'             => '<submodule_key>',
           'label'           => _('<Tab Label>'),
           'security'        => 'SA_<MODULE>_VIEW',   // string, not integer
           'controller_class'=> '<Submodule>\Controller\<TabController>',
           'page'            => 'pages/<page>.php',
           'fa_type'         => MENU_INQUIRY,
       ];
   }
   ```

2. **Security as string.** The `security` field must be a quoted string (`'SA_<MODULE>_VIEW'`), never an integer constant. Passing an integer causes `$security_areas[$code]` to be null and `can_access()` always returns false.

3. **Boot ordering.** `index.php` must call `$fc->getSecurityArea()` and set `$page_security` BEFORE `include_once($path_to_root . "/includes/session.inc")` and `add_access_extensions()`, then call `$fc->run()` after `add_access_extensions()` and `include_once($path_to_root . "/includes/ui.inc")`.

4. **Tab access enforcement.** Each tab's security area is enforced independently. A user without the tab's area sees FA's denial message, not the CRM default view.

5. **Discovery contract.** Each submodule implements:
   - `getModuleConstants(&$data, $opts)` — returns module constants (SS_*, SA_*)
   - `getModuleCapabilities(&$data, $opts)` — returns capability names
   - `hasCapability(&$data, $opts)` — checks for a specific capability
   - `respondToCapabilityRequest(&$data, $opts)` — generic responder for 'capabilities', 'constants', 'has:<cap>' requests

## Acceptance

- A submodule tab appears in the CRM menu after the submodule is activated.
- Clicking the tab loads the submodule's page under its own security area.
- A user without the tab's area gets FA's denial message ("The security settings on your account do not permit you to access this function").
- The 4-method discovery contract responds correctly to capability requests.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-013-submodule-registration.md`
**Use Cases:** `UC-CRM-013-001-register-submodule-tab.md`
**Tests:** `UAT-CRM-013-001-submodule-tab-access.md`
**Unit Tests:** `UT-CRM-013-001-001-001-submodule-registration.md`
