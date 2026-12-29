# UAT — Insurance Note to Meeting Trap

## UAT-CRM-015-001: Insurance Customer Note to Meeting Trap

### Purpose
Verify that customer notes are trapped by the insurance pre-handler and converted to meeting records.

### Preconditions
- ksf_FA_CRM_Customer module is active
- ksf_FA_CRM_Meetings module is active
- Insurance agent user is logged in

### Test Steps
1. Open a customer record in CRM
2. Add a customer note containing a date/time (e.g., "Meeting on 2026-01-15 at 14:00")
3. Verify pre-handler intercepts the note creation
4. Verify a meeting record is automatically created
5. Verify meeting record links to the original customer
6. Verify meeting attendees are resolved from note context
7. Verify workflow actions (email/SMS) are triggered
8. Verify conversion is logged via ksf_FA_Logging
9. Verify RBAC is enforced on note access (requires MANAGE)
10. Verify RBAC is enforced on meeting creation

### Expected Results
- Customer note with date/time is converted to meeting record
- Meeting record links to customer and contact
- Meeting attendees resolved correctly
- Workflow actions triggered after meeting creation
- Conversion logged via ksf_FA_Logging
- RBAC enforced on both note access and meeting creation

### Pass/Fail Criteria
**PASS:** All 10 steps produce expected results
**FAIL:** Any step produces unexpected result

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/FR-CRM-015-001-insurance-note-trap.md`
**Unit Tests:** `UT-CRM-015-001-001-001-note-to-meeting-trap.md`
