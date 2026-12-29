# Unit Test Requirement — Insurance Note to Meeting Trap

## UT-CRM-015-001-001-001: Insurance Customer Note to Meeting Record Trap

### Purpose
Verify that customer notes are trapped by the insurance pre-handler and converted to meeting records with proper attendee resolution and workflow triggering.

### Traces to
- FR-CRM-015-001 (Customer Note to Meeting Record Trap)
- BR-CRM-015 (Insurance Note to Meeting Record Trapping)

### Test Cases
1. Pre-handler intercepts customer note creation → PASS
2. Note with date/time is converted to meeting record → PASS
3. Meeting record links to original customer and contact → PASS
4. Meeting attendees resolved from note context → PASS
5. Post-handler logs conversion via `ksf_FA_Logging` → PASS
6. Workflow actions (email/SMS) triggered after meeting creation → PASS
7. RBAC enforced on note access (requires SA_<MODULE>_MANAGE) → PASS
8. RBAC enforced on meeting creation → PASS
9. Note↔meeting link stored for traceability → PASS

### Status
Draft
