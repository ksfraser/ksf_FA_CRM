# Use Case — View Activity Log

## UC-CRM-014-001: View CRM Activity Log

### Purpose
View audit log entries for CRM module actions captured via ksf_FA_Logging.

### Actors
- CRM Administrator
- Compliance Officer

### Preconditions
- ksf_FA_Logging module is active
- CRM actions have been performed (creating, editing, deleting records)

### Postconditions
- Log entries are visible in the Log Viewer
- Log entries include module, level, message, context, timestamp
- RBAC decisions are logged

### Steps
1. Navigate to System > Log Viewer
2. Select ksf_FA_CRM or specific submodule from module filter
3. View log entries for CRM actions
4. Verify RBAC allow/deny decisions are logged
5. Verify log levels are configurable

### Expected Results
- Log entries show CRM create/update/delete actions
- RBAC allow/deny decisions are captured
- Log levels can be configured per module
- No native error_log() calls in CRM code

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-014-crm-logging.md`
**Functional Requirements:** `FR-CRM-014-001`
**Tests:** `UAT-CRM-014-001-log-capture.md`
