# UC-CRM-005-001 — Work a helpdesk ticket

Status: Draft — proposed
Scope : ksf_FA_CRM
Author: KSF (BABOK-v2 modeled)
@BABOK Related: BR-CRM-05

## Use Case
Capture, route, respond to and close a ticket created manually or from inbound mail, keeping the full history.

## Actors
- **Primary:** Support agent

## Preconditions
1. The ticket entity or mail-rule `ticket` action is available.
2. Mail routing and canned replies (BR-CRM-02) work.

## Flow
1. A ticket is created manually or by a mail-rule action.
2. The system sets the initial state, owner and priority.
3. The agent replies (canned or free) and the state advances per the ticket state machine.
4. SLA or priority escalation is notified via the substrate.
5. The agent resolves, then closes with resolution notes.
6. The full history is retained for audit.

## Alternative / Exception Flows
- A1 **Unmatched inbound mail** — a ticket is created with an unassigned owner.
- A2 **Reopen a resolved ticket** — the state resets for rework.
- A3 **Missing required fields** — validation blocks creation.

## Acceptance
1. Tickets transition only through valid states.
2. Replies are logged and visible on the ticket and in the communications log.
3. Escalations notify the correct owner.
4. A closed ticket preserves its full history.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-05-helpdesk-tickets.md`
**Children:** _none_
**Requirements covered:** BR-CRM-05
**Tests:** UAT-CRM-019
