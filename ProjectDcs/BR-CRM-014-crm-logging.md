# BR-CRM-014: CRM Audit Logging via ksf_FA_Logging

### Purpose
Ensure all CRM module actions (create, edit, delete, view, RBAC decisions, state transitions) are logged via the `ksf_FA_Logging` hook-based logging system rather than native PHP `error_log()`.

### Scope
- `ksf_log` hook payload: module, level, message, context, timestamp, hostname, pid, user_id
- Log levels: debug, info, notice, warning, error, critical, alert, emergency
- Per-module log level threshold configuration
- Log files written to `company/<n>/logs/<module>_YYYY-MM-DD.log`
- CRM-specific log events: record_created, record_updated, record_deleted, record_viewed, rbac_decision, state_transition

### Stakeholders
- CRM Administrators (review audit logs)
- Compliance officers (CASL/DNC audit trail)
- Support staff (troubleshoot CRM issues)
- Developers (debug CRM module issues)

### Dependencies
- `ksf_FA_Logging` (provides `ksf_log` hook handler and log writer)
- All ksf_FA_CRM_* submodules (emit `ksf_log` events)
- `ksf_FA_RBAC` (log RBAC authorization decisions)

### Requirements
- FR-CRM-014-001: All CRM CRUD actions emit `ksf_log` events
- FR-CRM-014-002: RBAC authorization decisions are logged (allow/deny with reason)
- FR-CRM-014-003: Log levels configurable per module via admin UI
- FR-CRM-014-004: Log files rotated daily (`<module>_YYYY-MM-DD.log`)
- FR-CRM-014-005: No native `error_log()` calls in CRM module code
- FR-CRM-014-006: Log viewer UI accessible to users with `SA_LOG_VIEW`

### Status
Draft

## Relationships

**Parent:** _none_
**Use Cases:** `UC-CRM-014-001-view-activity-log.md`
**Tests:** `UAT-CRM-014-001-log-capture.md`
**Unit Tests:** `UT-CRM-014-001-001-001-logging-emission.md`
