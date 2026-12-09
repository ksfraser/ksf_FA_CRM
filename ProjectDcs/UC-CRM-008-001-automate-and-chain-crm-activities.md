# UC-CRM-008-001 — Automate and chain CRM activities

Status: Draft — proposed
Scope : ksf_FA_CRM
Author: KSF (BABOK-v2 modeled)
@BABOK Related: BR-CRM-08

## Use Case
Define and run ordered activity chains triggered by CRM events, with retries, logging and pause/cancel.

## Actors
- **Primary:** CRM administrator

## Preconditions
1. The step-table engine and activity log exist.
2. The state-machine/notify substrate is available.

## Flow
1. An administrator defines a chain: a trigger event followed by ordered steps (create task, send mail, wait, notify).
2. The system validates the chain (no cycles, valid actions).
3. On trigger, the engine executes the steps in order, persisting state in the step table.
4. Wait steps are scheduled; failures are retried and logged.
5. Every step is written to the activity/communications log.
6. The administrator can pause, resume or cancel a running chain.

## Alternative / Exception Flows
- A1 **Cycle detected** — the chain is rejected.
- A2 **A step fails** — it is retried, then the chain is marked failed with the reason.
- A3 **Cancel during a wait** — pending steps are cancelled.

## Acceptance
1. Steps execute in the declared order.
2. Every step is recorded in the activity log.
3. Failures are not silently dropped; the chain state reflects them.
4. Pause/cancel stops further steps.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-08-activity-automation-chaining.md`
**Children:** _none_
**Requirements covered:** BR-CRM-08
**Tests:** UAT-CRM-021
