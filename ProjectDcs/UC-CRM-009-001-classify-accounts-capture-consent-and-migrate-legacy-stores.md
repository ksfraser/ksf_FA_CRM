# UC-CRM-009-001 — Classify accounts, capture consent and migrate the legacy stores

Status: Draft — proposed
Scope : ksf_FA_CRM
Author: KSF (BABOK-v2 modeled)
@BABOK Related: BR-CRM-09, FR-CRM-007-003

## Use Case
Apply account classification and per-channel consent, unify the dual person/contact stores, and retire the legacy classification without data loss.

## Actors
- **Primary:** Data steward or CRM administrator

## Preconditions
1. Legacy and shared person/contact rows both exist.
2. Consent consumers (e.g. EmailManager) are known.

## Flow
1. Review the account classification (member/external/debtor-class).
2. Capture or refresh opt-in consent per channel, with source and timestamp.
3. Reconcile duplicate person/contact rows across the legacy and shared stores.
4. Migrate surviving rows into the shared layer and mark the legacy rows retired.
5. Emit current consent to consumers and suppress where consent is absent.
6. Record the migration outcome and any exceptions.

## Alternative / Exception Flows
- A1 **Conflicting consent** — the most recent record wins and the conflict is flagged.
- A2 **Ambiguous duplicate** — it is queued for manual resolution, never auto-merged.
- A3 **Migration step fails** — the transaction rolls back and can resume.

## Acceptance
1. Classification and consent are persisted with an audit trail.
2. After migration there is one canonical shared row per person with no data loss.
3. Consumers see current consent and non-consent is suppressed.
4. The legacy store is retired with a tombstone, not deleted.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-09-account-classification-and-consent.md`
**Children:** _none_
**Requirements covered:** BR-CRM-09, FR-CRM-007-003
**Tests:** UAT-CRM-002, UAT-CRM-022
