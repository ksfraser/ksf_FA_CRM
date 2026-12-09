# UAT-CRM-009 — Soft-link two related accounts

@BABOK Related: UC-CRM-011-005, BR-CRM-011, FR-CRM-011-006
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-011-005-soft-link-two-related-accounts.md`

## Objective

Prove soft links are reciprocal and removable, self-links are refused, and relations appear in reports.

## Preconditions

- Two separate accounts exist.

## Test Cases

### TC1 — Link is reciprocal

- **Given** two accounts exist
- **When** they are soft-linked
- **Then** each shows the relation to the other

### TC2 — Unlink is reciprocal

- **Given** a soft link exists
- **When** it is removed
- **Then** both sides lose the relation

### TC3 — Self-link refused

- **Given** one account
- **When** a self-link is attempted
- **Then** it is refused

### TC4 — Reports show relation

- **Given** a soft link exists
- **When** a related-accounts report is run
- **Then** the link appears

## Traceability

- **Use Case(s):** UC-CRM-011-005
- **Business Requirements:** BR-CRM-011
- **Functional Requirements:** FR-CRM-011-006

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-005-soft-link-two-related-accounts.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-005-soft-link-two-related-accounts.md`
**Children:** _none_
**Requirements tested:** BR-CRM-011, FR-CRM-011-006
