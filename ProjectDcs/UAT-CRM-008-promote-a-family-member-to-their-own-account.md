# UAT-CRM-008 — Promote a family member to their own account

@BABOK Related: UC-CRM-011-004, BR-CRM-011, FR-CRM-011-005
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-011-004-promote-a-family-member-to-their-own-account.md`

## Objective

Prove a family member can be promoted to a first-class account that retains history and copies consent per policy.

## Preconditions

- A family member attached to a household exists.

## Test Cases

### TC1 — Promotion creates account

- **Given** a family member exists
- **When** they are promoted
- **Then** a new account is created for them

### TC2 — History retained

- **Given** the member had prior interactions
- **When** promotion completes
- **Then** the history is retained and visible

### TC3 — Consent copied per policy

- **Given** the household has channel consent
- **When** promotion completes
- **Then** consent is copied according to policy

### TC4 — Duplicate promotion blocked

- **Given** the member already has an account
- **When** promotion is attempted
- **Then** it is blocked

## Traceability

- **Use Case(s):** UC-CRM-011-004
- **Business Requirements:** BR-CRM-011
- **Functional Requirements:** FR-CRM-011-005

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-004-promote-a-family-member-to-their-own-account.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-004-promote-a-family-member-to-their-own-account.md`
**Children:** _none_
**Requirements tested:** BR-CRM-011, FR-CRM-011-005
