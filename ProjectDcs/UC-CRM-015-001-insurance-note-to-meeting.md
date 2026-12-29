# Use Case — Insurance Note to Meeting

## UC-CRM-015-001: Insurance Note to Meeting Conversion

### Purpose
Trap a customer note in the insurance submodule and convert it to a meeting record with workflow actions.

### Actors
- Insurance Agent
- CSR

### Preconditions
- ksf_FA_CRM_Customer module is active
- ksf_FA_CRM_Meetings module is active
- Customer record exists

### Postconditions
- Meeting record is created from customer note
- Meeting links to customer and contact
- Workflow actions (email/SMS) are triggered
- Conversion is logged via ksf_FA_Logging

### Steps
1. Open a customer record in CRM
2. Add a customer note with date/time information
3. Verify note is trapped by pre-handler
4. Verify meeting record is created
5. Verify meeting links to customer/contact
6. Verify workflow actions triggered

### Expected Results
- Note content is converted to meeting record
- Meeting attendees resolved from note context
- Conversion logged via ksf_FA_Logging
- RBAC enforced on note access and meeting creation

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-015-insurance-note-meeting.md`
**Functional Requirements:** `FR-CRM-015-001`
**Tests:** `UAT-CRM-015-001-insurance-meeting-trap.md`
