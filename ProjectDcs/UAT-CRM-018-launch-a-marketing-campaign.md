# UAT-CRM-018 — Launch a marketing campaign

@BABOK Related: UC-CRM-004-001, BR-CRM-04
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-004-001-run-a-marketing-campaign.md`

## Objective

Prove a campaign can be created, consent is respected, sends are attributed and ROI is computed.

## Preconditions

- Contacts with mixed consent and a template exist.

## Test Cases

### TC1 — Create campaign and audience

- **Given** a manager
- **When** a campaign with an audience is saved
- **Then** it persists

### TC2 — Consent exclusion

- **Given** the audience contains an opted-out contact
- **When** the campaign is sent
- **Then** the contact is excluded

### TC3 — Send and attribution

- **Given** eligible recipients exist
- **When** the campaign is sent
- **Then** a resulting lead/opportunity carries `campaign_id`

### TC4 — Empty audience warning

- **Given** the audience resolves to none
- **When** send is attempted
- **Then** the user is warned and nothing is sent

### TC5 — ROI metrics

- **Given** attributed pipeline exists
- **When** the campaign report is opened
- **Then** ROI metrics are computed from attributed pipeline

## Traceability

- **Use Case(s):** UC-CRM-004-001
- **Business Requirements:** BR-CRM-04
- **Functional Requirements:** _none_

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-004-001-run-a-marketing-campaign.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-004-001-run-a-marketing-campaign.md`
**Children:** _none_
**Requirements tested:** BR-CRM-04
