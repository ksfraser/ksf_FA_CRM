# UAT-CRM-016 — Configure email, import and send templated mail

@BABOK Related: UC-CRM-002-001, BR-CRM-02
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-002-001-integrate-email-imap-smtp.md`

## Objective

Prove account setup/connection testing works, import is idempotent, templated and canned sends are logged, and bad credentials disable the account.

## Preconditions

- Mail server credentials and a template exist.

## Test Cases

### TC1 — Account CRUD and test

- **Given** a valid mailbox
- **When** the account is added and tested
- **Then** it is enabled and the connection succeeds

### TC2 — Idempotent import

- **Given** the same message is seen twice
- **When** import runs
- **Then** only one mail row exists

### TC3 — Templated send logged

- **Given** a contact and template exist
- **When** a templated email is sent
- **Then** it appears in Sent and the communications log

### TC4 — Canned reply

- **Given** an inbound mail exists
- **When** a canned reply is sent
- **Then** the reply is composed, sent and logged

### TC5 — Bad credentials

- **Given** invalid credentials
- **When** the account is tested
- **Then** it is saved disabled

### TC6 — Duplicate message skipped

- **Given** a message id already imported
- **When** import runs
- **Then** the duplicate is skipped

## Traceability

- **Use Case(s):** UC-CRM-002-001
- **Business Requirements:** BR-CRM-02
- **Functional Requirements:** _none_

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-002-001-integrate-email-imap-smtp.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-002-001-integrate-email-imap-smtp.md`
**Children:** _none_
**Requirements tested:** BR-CRM-02
