# UAT-CRM-019 — Work a helpdesk ticket

@BABOK Related: UC-CRM-005-001, BR-CRM-05
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-005-001-work-a-helpdesk-ticket.md`

## Objective

Prove tickets can be created and routed, replies logged, escalations notified, and closed with history; reopening resets state.

## Preconditions

- Mail routing and ticket states exist.

## Test Cases

### TC1 — Create manual or from mail

- **Given** a mail rule and a manual user exist
- **When** a ticket is created
- **Then** it is created with owner and priority

### TC2 — Reply and state advance

- **Given** a ticket exists
- **When** an agent replies
- **Then** the reply is logged and the state advances

### TC3 — Escalation notifies

- **Given** an SLA threshold is crossed
- **When** the escalation fires
- **Then** the correct owner is notified

### TC4 — Resolve then close

- **Given** a ticket is resolved
- **When** it is closed
- **Then** resolution notes are stored and history is retained

### TC5 — Reopen resets state

- **Given** a resolved ticket exists
- **When** it is reopened
- **Then** the state resets for rework

## Traceability

- **Use Case(s):** UC-CRM-005-001
- **Business Requirements:** BR-CRM-05
- **Functional Requirements:** _none_

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-005-001-work-a-helpdesk-ticket.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-005-001-work-a-helpdesk-ticket.md`
**Children:** _none_
**Requirements tested:** BR-CRM-05
