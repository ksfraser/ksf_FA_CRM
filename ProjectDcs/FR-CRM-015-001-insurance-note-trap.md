# FR-CRM-015-001 — Customer Note to Meeting Record Trap

**Issue:** ksf_FA_CRM #INSURANCE-001
**Related BR:** BR-CRM-015 (Insurance Note to Meeting Record Trapping)
**Modules:** ksf_FA_CRM, ksf_FA_CRM_Meetings, ksf_FA_CRM_Customer, ksf_FA_Logging
**Status:** DESIGN (draft — no code yet)
**Traces to:** BR-CRM-015

## Decision Summary

When a customer note is created or updated in the CRM, the insurance submodule's pre-handler intercepts the action and can convert the note into a meeting record. The meeting record captures the note content, links to the customer/contact, and triggers downstream workflow actions.

## Functional Requirements

1. **Pre-handler registration.** The insurance submodule registers a pre-handler for customer note creation via the pre/post handler framework (WorkflowHooksTrait). The hook name follows `{hookPrefix}_before_save` convention.

2. **Note content extraction.** The pre-handler extracts the note text, subject, customer id, contact id, and any date/time references from the note data.

3. **Meeting record creation.** If the note meets conversion criteria (e.g., contains a date/time, or is flagged for meeting conversion), the pre-handler creates a meeting record in `ksf_FA_CRM_Meetings` (or native `crm_meetings` via ksf_FA_NativeResponder).

4. **Meeting attendee resolution.** The meeting record's attendees are resolved from:
   - The customer associated with the note
   - The contact associated with the note
   - Any persons mentioned in the note text

5. **Post-handler actions.** After meeting creation, the post-handler:
   - Logs the conversion via `ksf_FA_Logging`
   - Triggers workflow actions (email/SMS notifications, calendar invites)
   - Links the meeting record back to the original note

6. **RBAC enforcement.** The user creating the note must have `SA_<MODULE>_MANAGE` on the customer record. The meeting creation inherits the same access level.

## Acceptance

- A customer note with a date/time is converted to a meeting record automatically.
- The meeting record links to the original customer and contact.
- The note→meeting conversion is logged via `ksf_FA_Logging`.
- RBAC is enforced on both note access and meeting creation.
- Workflow actions (email, SMS) are triggered after meeting creation.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-015-insurance-note-meeting.md`
**Use Cases:** `UC-CRM-015-001-insurance-note-to-meeting.md`
**Tests:** `UAT-CRM-015-001-insurance-meeting-trap.md`
**Unit Tests:** `UT-CRM-015-001-001-001-note-to-meeting-trap.md`
