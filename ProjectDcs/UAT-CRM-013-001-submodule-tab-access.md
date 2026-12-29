# UAT — Submodule Tab Access

## UAT-CRM-013-001: Submodule Tab Access Enforcement

### Purpose
Verify that CRM submodule tabs are registered with correct security areas and access is enforced.

### Preconditions
- ksf_FA_CRM main module is active
- ksf_FA_Customer submodule is active

### Test Steps
1. Navigate to CRM menu
2. Verify "Customers" tab appears
3. Click "Customers" tab — verify page loads under SA_KSF_FA_CUSTOMER_VIEW
4. Log in as user without SA_KSF_FA_CUSTOMER_VIEW
5. Attempt to access Customers tab directly via URL
6. Verify FA denial message is shown
7. Verify 4-method discovery contract responds to capability requests

### Expected Results
- Submodule tab appears in CRM menu
- Tab has string-based security area ('SA_KSF_FA_CUSTOMER_VIEW')
- Tab access enforced against submodule's own area, not CRM default
- Users without the tab's area get FA denial message
- Discovery contract returns capabilities, constants, has:<cap> correctly

### Pass/Fail Criteria
**PASS:** All 7 steps produce expected results
**FAIL:** Any step produces unexpected result

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/FR-CRM-013-001-submodule-register-tab.md`
**Unit Tests:** `UT-CRM-013-001-001-001-submodule-registration.md`
