# FR-CRM-014-001 — CRM Actions Emit ksf_log Events

**Issue:** ksf_FA_CRM #LOGGING-001
**Related BR:** BR-CRM-014 (CRM Audit Logging via ksf_FA_Logging)
**Modules:** ksf_FA_CRM, all ksf_FA_CRM_* submodules, ksf_FA_Logging
**Status:** DESIGN (draft — no code yet)
**Traces to:** BR-CRM-014

## Decision Summary

All CRM module actions must emit standardized `ksf_log` events via `hook_invoke_all('ksf_log', $payload)`. The `ksf_FA_Logging` module listens for these events, checks the per-module log level threshold, and writes to `company/<n>/logs/<module>_YYYY-MM-DD.log`.

## Functional Requirements

1. **Log payload structure.** Every `ksf_log` payload contains:
   ```php
   $payload = [
       'module'    => 'ksf_FA_CRM_Customer',   // emitting module
       'level'     => 'info',                   // debug|info|notice|warning|error|critical|alert|emergency
       'message'   => 'Customer created',       // human-readable message
       'context'   => [                         // structured context data
           'record_id' => 123,
           'record_type' => 'customer',
           'action' => 'create',
           'user_id' => 5,
       ],
       'timestamp' => '2026-01-15 14:30:00',
       'hostname'  => php_uname('n'),
       'pid'       => getmypid(),
       'user_id'   => 5,
   ];
   hook_invoke_all('ksf_log', $payload);
   ```

2. **CRUD event emission.** After a record is created, updated, or deleted, the module emits:
   - `record_created` — context includes new record id and data
   - `record_updated` — context includes record id, changed fields, old/new values
   - `record_deleted` — context includes deleted record id
   - `record_viewed` — context includes record id (info level, sampled)

3. **RBAC decision logging.** Every `authorize` hook result is logged:
   - Allow: level 'info', message "RBAC allow: <action> on <module>.<resource>"
   - Deny: level 'warning', message "RBAC deny: <action> on <module>.<resource> for user <id>"

4. **Log level threshold.** The `ksf_FA_Logging` `ksf_log` handler checks `ksf_get_min_log_level($module)` against the payload level. Events below the threshold are silently dropped.

5. **No native error_log.** CRM module code must not use PHP's `error_log()` directly. All diagnostics go through `ksf_log` or `ksf_FA_Logging`.

## Acceptance

- Creating a customer writes a `record_created` log entry to `company/<n>/logs/ksf_FA_Customer_YYYY-MM-DD.log`.
- An RBAC denial writes a `warning` level log entry with the user id and reason.
- Log level threshold filtering works: debug events are dropped when threshold is 'info'.
- No `error_log()` calls exist in CRM module PHP files.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-014-crm-logging.md`
**Use Cases:** `UC-CRM-014-001-view-activity-log.md`
**Tests:** `UAT-CRM-014-001-log-capture.md`
**Unit Tests:** `UT-CRM-014-001-001-001-logging-emission.md`
