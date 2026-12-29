# Unit Test Requirement — CRM Logging

## UT-CRM-014-001-001-001: CRM Logging Emission via ksf_log

### Purpose
Verify that CRM CRUD actions emit `ksf_log` events with correct payload structure and that RBAC decisions are logged.

### Traces to
- FR-CRM-014-001 (CRM Actions Emit ksf_log Events)
- BR-CRM-014 (CRM Audit Logging via ksf_FA_Logging)

### Test Cases
1. Record creation emits `ksf_log` with level 'info' and message 'record_created' → PASS
2. Record update emits `ksf_log` with changed fields in context → PASS
3. Record deletion emits `ksf_log` with deleted record id → PASS
4. RBAC allow decision logged at level 'info' → PASS
5. RBAC deny decision logged at level 'warning' with user id → PASS
6. Log payload contains module, level, message, context, timestamp, hostname, pid, user_id → PASS
7. `hook_invoke_all('ksf_log', $payload)` called after state is committed → PASS
8. No `error_log()` calls in CRM module PHP files → PASS
9. Log level threshold filtering works (debug dropped when threshold is 'info') → PASS

### Status
Draft
