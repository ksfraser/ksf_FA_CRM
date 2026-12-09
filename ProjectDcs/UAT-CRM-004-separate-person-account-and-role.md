# UAT-CRM-004 — Separate person, account and role without over-merging

@BABOK Related: UC-CRM-011-001, BR-CRM-011, FR-CRM-011-001
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-011-001-merge-two-accounts-on-marriage.md`

## Objective

Prove the model keeps persons, accounts and roles distinct and refuses to merge solely on matching attributes.

## Preconditions

- A person who holds roles on two accounts exists.

## Test Cases

### TC1 — Distinct entities

- **Given** one person with two accounts
- **When** the records are inspected
- **Then** there is one person, two accounts and two roles

### TC2 — No automatic merge

- **Given** two persons share surname and address
- **When** records are saved
- **Then** they remain separate

### TC3 — Role edit is independent

- **Given** a person has two roles
- **When** one role is edited
- **Then** the other role is unchanged

### TC4 — Deleting a role

- **Given** a person has two roles
- **When** one role is deleted
- **Then** the person still exists with the other role

## Traceability

- **Use Case(s):** UC-CRM-011-001
- **Business Requirements:** BR-CRM-011
- **Functional Requirements:** FR-CRM-011-001

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-001-merge-two-accounts-on-marriage.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-001-merge-two-accounts-on-marriage.md`
**Children:** _none_
**Requirements tested:** BR-CRM-011, FR-CRM-011-001
