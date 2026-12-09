# UAT-CRM-021 — Automate and chain CRM activities

@BABOK Related: UC-CRM-008-001, BR-CRM-08
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-008-001-automate-and-chain-crm-activities.md`

## Objective

Prove chains execute in order, cycles are rejected, failures are retried and logged, and pause/cancel stops execution.

## Preconditions

- A chain definition and trigger exist.

## Test Cases

### TC1 — Ordered steps

- **Given** a multi-step chain
- **When** the trigger fires
- **Then** steps execute in declared order

### TC2 — Cycle rejected

- **Given** a chain with a cycle
- **When** it is saved
- **Then** it is rejected

### TC3 — Step failure retried

- **Given** a step is configured to fail
- **When** the chain runs
- **Then** the step is retried and the chain is marked failed with a reason

### TC4 — Pause and cancel

- **Given** a chain is running
- **When** it is paused or cancelled
- **Then** no further steps run

### TC5 — Activity log

- **Given** a chain runs
- **When** it completes
- **Then** every step has an activity-log entry

## Traceability

- **Use Case(s):** UC-CRM-008-001
- **Business Requirements:** BR-CRM-08
- **Functional Requirements:** _none_

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-008-001-automate-and-chain-crm-activities.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-008-001-automate-and-chain-crm-activities.md`
**Children:** _none_
**Requirements tested:** BR-CRM-08
