# UAT — CRM Logging Capture

## UAT-CRM-014-001: CRM Actions Logged via ksf_FA_Logging

### Purpose
Verify that CRM CRUD actions and RBAC decisions are logged via ksf_FA_Logging.

### Preconditions
- ksf_FA_Logging module is active
- CRM modules are active
- Log Viewer is accessible

### Test Steps
1. Navigate to CRM Customers page
2. Create a new customer record
3. Navigate to System > Log Viewer
4. Filter by module "ksf_FA_Customer"
5. Verify a log entry exists for the create action
6. Edit the customer record
7. Verify a log entry exists for the update action
8. Delete the customer record
9. Verify a log entry exists for the delete action
10. Attempt an action without proper permissions
11. Verify RBAC denial is logged at warning level

### Expected Results
- Create action logged at info level
- Update action logged at info level
- Delete action logged at info level
- RBAC denial logged at warning level with user id
- Log entries contain module, level, message, context, timestamp, user_id
- No native error_log() calls in CRM module PHP files

### Pass/Fail Criteria
**PASS:** All 11 steps produce expected results
**FAIL:** Any step produces unexpected result

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/FR-CRM-014-001-log-levels-events.md`
**Unit Tests:** `UT-CRM-014-001-001-001-logging-emission.md`
