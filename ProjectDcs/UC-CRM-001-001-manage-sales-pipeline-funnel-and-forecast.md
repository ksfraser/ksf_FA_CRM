# UC-CRM-001-001 — Manage the sales pipeline, funnel and forecast

Status: Draft — proposed
Scope : ksf_FA_CRM
Author: KSF (BABOK-v2 modeled)
@BABOK Related: BR-CRM-01

## Use Case
Maintain opportunities across funnel stages and read a probability-weighted forecast that reconciles to the underlying opportunities.

## Actors
- **Primary:** Salesperson or Sales Manager

## Preconditions
1. Opportunity stage/probability columns exist on `0_fa_crm_opportunities`.
2. The substrate stage machine and `get_dto` schema are available.

## Flow
1. Open the pipeline board (kanban grouped by stage).
2. Create or edit an opportunity (value, probability, expected close date, owner, lead/quote link).
3. Move a card between stages; the system reconciles probability with the stage policy and emits a stage-change notice via the substrate.
4. Mark won or lost, capturing actual close date plus won notes or lost reason.
5. Open the forecast: sum(estimated_value × probability) by period and owner, excluding lost and counting won at 100%.
6. Drill from a stage or forecast cell to the underlying opportunities.

## Alternative / Exception Flows
- A1 **Move to won without a close date** — the user is prompted and the move is blocked until supplied.
- A2 **Lost without a reason** — validation blocks the transition.
- A3 **Manual probability override** — the override is flagged and audited.

## Acceptance
1. A stage move persists the stage and timestamps.
2. The forecast equals Σ(value × probability) for open opportunities in the period.
3. Lost opportunities are excluded and won opportunities count at 100%.
4. A stage change emits the substrate notice.
5. A non-owner salesperson cannot see another’s pipeline unless a manager.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-01-pipeline-funnel-forecast.md`
**Children:** _none_
**Requirements covered:** BR-CRM-01
**Tests:** UAT-CRM-014
