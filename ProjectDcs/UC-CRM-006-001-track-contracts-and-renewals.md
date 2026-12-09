# UC-CRM-006-001 — Track contracts and renewals

Status: Draft — proposed
Scope : ksf_FA_CRM
Author: KSF (BABOK-v2 modeled)
@BABOK Related: BR-CRM-06

## Use Case
Manage a contract’s lifecycle and raise renewal reminders before expiry.

## Actors
- **Primary:** Account Manager

## Preconditions
1. Contract data or relationships exist to attach to.
2. The scheduled-reminder substrate (BR-COM-04) is available.

## Flow
1. Create a contract linked to an account/person with start/end, value and terms.
2. The system tracks draft/active/expiring/expired/terminated states.
3. A scheduler raises renewal reminders at the configured lead time.
4. The manager renews (extends) or terminates with a reason.
5. A renewal updates the dates, records the event and optionally creates a linked opportunity.

## Alternative / Exception Flows
- A1 **End before start** — validation rejects the contract.
- A2 **Renewal overlaps an existing term** — the user is warned.
- A3 **Reminder channel fails** — the failure is logged and retried.

## Acceptance
1. Contract states transition correctly.
2. A reminder fires at the configured lead time.
3. A renewal extends and re-activates atomically.
4. Terminations require a reason and are audited.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-06-contracts-renewal-lifecycle.md`
**Children:** _none_
**Requirements covered:** BR-CRM-06
**Tests:** UAT-CRM-020
