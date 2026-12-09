# UAT-CRM-001 — Classify an event attendee as external

@BABOK Related: UC-CRM-007-001, BR-CRM-09, FR-CRM-007-001
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-007-001-contact-classification.md`

## Objective

Prove CRM classifies its known contacts as external on the event-close classification hook and never writes to other modules.

## Preconditions

- A CRM person exists with a known email.
- A caller invokes the classification hook with an attendee email list.

## Test Cases

### TC1 — Known email is external

- **Given** the attendee email is in `0_crm_persons`
- **When** classification is invoked
- **Then** the email is appended to the external list

### TC2 — Unknown email is indifferent

- **Given** the attendee email is unknown to CRM
- **When** classification is invoked
- **Then** the email is left unclassified and the options are otherwise unchanged

### TC3 — Never classified member

- **Given** any attendee email
- **When** classification is invoked
- **Then** CRM never puts anyone in the member list

### TC4 — No cross-module writes

- **Given** the hook is invoked
- **When** classification completes
- **Then** no timesheet or expense rows are written

### TC5 — Empty attendee list

- **Given** no attendee emails
- **When** classification is invoked
- **Then** the options are returned unchanged

## Traceability

- **Use Case(s):** UC-CRM-007-001
- **Business Requirements:** BR-CRM-09
- **Functional Requirements:** FR-CRM-007-001

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-007-001-contact-classification.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-007-001-contact-classification.md`
**Children:** _none_
**Requirements tested:** BR-CRM-09, FR-CRM-007-001
