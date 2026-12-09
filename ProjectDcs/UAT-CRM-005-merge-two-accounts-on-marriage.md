# UAT-CRM-005 — Merge two accounts on marriage

@BABOK Related: UC-CRM-011-001, BR-CRM-011, FR-CRM-011-002
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-011-001-merge-two-accounts-on-marriage.md`

## Objective

Prove an account merge keeps one active account, preserves the absorbed account’s ledger, keeps persons distinct and links successor/predecessor.

## Preconditions

- Two active accounts with separate ledger history and one shared contact role exist.

## Test Cases

### TC1 — Merge keeps one account

- **Given** two active accounts
- **When** they are merged
- **Then** one active account remains and the absorbed one is deactivated with its ledger untouched

### TC2 — Persons stay distinct

- **Given** the merge is performed
- **When** the persons are inspected
- **Then** they are still two separate persons

### TC3 — Role collision resolved

- **Given** a contact holds the same role on both accounts
- **When** the merge runs
- **Then** the absorbed role is ended, not duplicated or deleted

### TC4 — Debtor-ref collision refused

- **Given** the supplied reference collides with an existing `debtor_ref`
- **When** the merge is attempted
- **Then** it is refused and nothing is written

### TC5 — Successor/predecessor links

- **Given** the merge completes
- **When** the links are inspected
- **Then** both accounts reference each other

## Traceability

- **Use Case(s):** UC-CRM-011-001
- **Business Requirements:** BR-CRM-011
- **Functional Requirements:** FR-CRM-011-002

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-001-merge-two-accounts-on-marriage.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-001-merge-two-accounts-on-marriage.md`
**Children:** _none_
**Requirements tested:** BR-CRM-011, FR-CRM-011-002
