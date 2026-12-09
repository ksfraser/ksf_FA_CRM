# UC-CRM-004-001 — Run a marketing campaign and attribute the results

Status: Draft — proposed
Scope : ksf_FA_CRM
Author: KSF (BABOK-v2 modeled)
@BABOK Related: BR-CRM-04

## Use Case
Create a campaign, build a consent-aware audience, send through the CRM mail path and attribute resulting leads/opportunities to the campaign.

## Actors
- **Primary:** Marketing or Sales Manager

## Preconditions
1. The CRM mail send path and templates (BR-CRM-02) are available.
2. Consent records (BR-CRM-09) are current for the audience.

## Flow
1. Create a campaign (name, dates, budget, channel).
2. Select the audience from persons/contacts.
3. Choose a template and schedule or send via the CRM mail path.
4. The system records recipients, sends and bounces.
5. A lead or opportunity created from a response is attributed to the campaign.
6. A report shows responses and attributed pipeline per campaign.

## Alternative / Exception Flows
- A1 **Audience includes non-consenting contacts** — they are excluded automatically.
- A2 **Per-recipient send failure** — the recipient is retried/logged and the batch continues.
- A3 **Empty audience** — the user is warned and nothing is sent.

## Acceptance
1. The campaign and its audience are persisted.
2. Consent is respected (no send to opted-out contacts).
3. Attribution records `campaign_id` on resulting leads/opportunities.
4. Campaign ROI metrics are computed from attributed pipeline.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-04-marketing-campaigns.md`
**Children:** _none_
**Requirements covered:** BR-CRM-04
**Tests:** UAT-CRM-018
