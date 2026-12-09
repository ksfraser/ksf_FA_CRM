# UAT-CRM-017 — Convert an approved quote to a sales order

@BABOK Related: UC-CRM-003-001, BR-CRM-03, FR-CRM-002-001
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-003-001-convert-approved-quote-to-sales-order.md`

## Objective

Prove conversion creates exactly one order matching the quote, blocks double conversion and expired quotes, and is atomic.

## Preconditions

- An accepted valid quote, an expired quote and a converted quote exist.

## Test Cases

### TC1 — Convert creates one order

- **Given** an accepted valid quote exists
- **When** it is converted
- **Then** one sales order with matching lines and totals is created

### TC2 — Double conversion blocked

- **Given** the quote is already converted
- **When** conversion is attempted
- **Then** it is blocked and the existing order is linked

### TC3 — Expired quote refused

- **Given** the quote is past `valid_until`
- **When** conversion is attempted
- **Then** it is refused

### TC4 — Atomic failure

- **Given** a line/tax mapping is invalid
- **When** conversion runs
- **Then** it aborts with no orphan order

## Traceability

- **Use Case(s):** UC-CRM-003-001
- **Business Requirements:** BR-CRM-03
- **Functional Requirements:** FR-CRM-002-001

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-003-001-convert-approved-quote-to-sales-order.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-003-001-convert-approved-quote-to-sales-order.md`
**Children:** _none_
**Requirements tested:** BR-CRM-03, FR-CRM-002-001
