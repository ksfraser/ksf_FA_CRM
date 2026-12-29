# BR-CRM-015: Insurance Submodule — Customer Note to Meeting Record Trapping

### Purpose
Enable the insurance submodule to trap customer notes and convert them to meeting records, triggering downstream actions (workflow, email, calendar integration) as needed for insurance business processes.

### Scope
- Customer note creation/update interception (pre/post handlers)
- Meeting record creation from customer note content
- Meeting attendee resolution (contact/customer linkage)
- Workflow triggering on note→meeting conversion
- Email/SMS notification on meeting creation
- Calendar integration for meeting scheduling

### Stakeholders
- Insurance agents (create notes that become meetings)
- CSRs (process customer notes)
- Meeting coordinators (schedule meetings from notes)
- Workflow engine (trigger actions on meeting creation)

### Dependencies
- `ksf_FA_CRM` main module (customer/note infrastructure)
- `ksf_FA_CRM_Meetings` or `ksf_FA_Calendar` (meeting record storage)
- `ksf_FA_Logging` (audit log of note→meeting conversions)
- `ksf_FA_RBAC` (access control on notes and meetings)
- Pre/post handler framework (WorkflowHooksTrait / CrudOperationsTrait)

### Requirements
- FR-CRM-015-001: Customer note creation triggers pre-handler trap
- FR-CRM-015-002: Pre-handler can convert note to meeting record
- FR-CRM-015-003: Post-handler logs conversion and triggers workflow
- FR-CRM-015-004: Meeting attendees resolved from note context (customer, contact)
- FR-CRM-015-005: Workflow actions triggered after meeting creation (email, SMS, calendar)
- FR-CRM-015-006: Conversion audit logged via `ksf_FA_Logging`
- FR-CRM-015-007: RBAC checked on both note access and meeting creation

### Status
Draft

## Relationships

**Parent:** _none_
**Use Cases:** `UC-CRM-015-001-insurance-note-to-meeting.md`
**Tests:** `UAT-CRM-015-001-insurance-meeting-trap.md`
**Unit Tests:** `UT-CRM-015-001-001-001-note-to-meeting-trap.md`
