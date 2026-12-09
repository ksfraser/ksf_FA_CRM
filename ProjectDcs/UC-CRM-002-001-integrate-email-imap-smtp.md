# UC-CRM-002-001 — Integrate email (IMAP/SMTP), import and send templated mail

Status: Draft — proposed
Scope : ksf_FA_CRM
Author: KSF (BABOK-v2 modeled)
@BABOK Related: BR-CRM-02

## Use Case
Configure mailboxes, import inbound mail idempotently, and send templated or canned email against CRM contacts.

## Actors
- **Primary:** CRM administrator and CRM user

## Preconditions
1. `0_fa_crm_email_accounts` exists with SMTP/IMAP and auto-import fields.
2. The periodic-job and notify substrate (BR-COM-04/03) is available.

## Flow
1. An administrator adds an email account (host, port, encryption, user, password, auto-import, frequency).
2. The system tests the connection and stores credentials securely; success enables the account.
3. The scheduler imports new mail at the configured frequency, de-duplicating by message id and linking to a person/lead where matched.
4. A user sends a templated email to a contact; the template is rendered and sent via SMTP.
5. A user selects a canned reply on inbound mail, which is composed, sent and logged.

## Alternative / Exception Flows
- A1 **Bad credentials** — the connection test fails and the account is saved disabled.
- A2 **Duplicate message id** — the message is skipped, keeping import idempotent.
- A3 **Missing template variable** — validation stops the send before transmission.

## Acceptance
1. Account CRUD and connection test work.
2. Import is idempotent (no duplicate mail rows).
3. Templated and canned sends appear in Sent and in the communications log.
4. Failures are logged with no silent data loss.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-02-email-integration-imap-smtp.md`
**Children:** _none_
**Requirements covered:** BR-CRM-02
**Tests:** UAT-CRM-016
