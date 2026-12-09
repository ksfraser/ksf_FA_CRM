# UAT-CRM-020 — Track a contract and renew it

@BABOK Related: UC-CRM-006-001, BR-CRM-06
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-006-001-track-contracts-and-renewals.md`

## Objective

Prove contract states transition, reminders fire, renewals extend atomically and terminations require a reason.

## Preconditions

- A contract nearing expiry exists.

## Test Cases

### TC1 — Lifecycle states

- **Given** a contract is created
- **When** its dates are processed
- **Then** it moves through draft/active/expiring/expired states

### TC2 — Reminder at lead time

- **Given** a contract is inside the reminder window
- **When** the scheduler runs
- **Then** a reminder is raised

### TC3 — Renew extends

- **Given** an expiring contract
- **When** it is renewed
- **Then** dates extend and it re-activates atomically

### TC4 — Termination requires reason

- **Given** an active contract
- **When** it is terminated without a reason
- **Then** it is rejected

### TC5 — End before start

- **Given** a contract with end before start
- **When** it is saved
- **Then** it is rejected

## Traceability

- **Use Case(s):** UC-CRM-006-001
- **Business Requirements:** BR-CRM-06
- **Functional Requirements:** _none_

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-006-001-track-contracts-and-renewals.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-006-001-track-contracts-and-renewals.md`
**Children:** _none_
**Requirements tested:** BR-CRM-06
