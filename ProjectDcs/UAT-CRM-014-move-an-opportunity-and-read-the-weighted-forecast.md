# UAT-CRM-014 — Move an opportunity through the funnel and read the weighted forecast

@BABOK Related: UC-CRM-001-001, BR-CRM-01
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-001-001-manage-sales-pipeline-funnel-and-forecast.md`

## Objective

Prove stage moves persist and notify, and the forecast equals the probability-weighted sum excluding lost opportunities.

## Preconditions

- Opportunities exist across stages, including one lost and one won.

## Test Cases

### TC1 — Stage move persists

- **Given** an opportunity is on a stage
- **When** the card is moved
- **Then** the new stage and timestamp are persisted

### TC2 — Probability reconciled

- **Given** a stage has a probability policy
- **When** the card is moved
- **Then** the probability is reconciled or the override is flagged

### TC3 — Forecast sum

- **Given** open opportunities with value and probability
- **When** the forecast is opened
- **Then** it equals Σ(value × probability) for the period

### TC4 — Won and lost handled

- **Given** one won and one lost opportunity exist
- **When** the forecast is opened
- **Then** won counts at 100% and lost is excluded

### TC5 — Stage-change notice

- **Given** a card is moved
- **When** the move completes
- **Then** the substrate stage-change notice is emitted

## Traceability

- **Use Case(s):** UC-CRM-001-001
- **Business Requirements:** BR-CRM-01
- **Functional Requirements:** _none_

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-001-001-manage-sales-pipeline-funnel-and-forecast.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-001-001-manage-sales-pipeline-funnel-and-forecast.md`
**Children:** _none_
**Requirements tested:** BR-CRM-01
