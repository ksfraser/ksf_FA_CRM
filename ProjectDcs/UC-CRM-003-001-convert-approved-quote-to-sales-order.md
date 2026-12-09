# UC-CRM-003-001 — Convert an approved quote to a sales order

Status: Draft — proposed
Scope : ksf_FA_CRM
Author: KSF (BABOK-v2 modeled)
@BABOK Related: BR-CRM-03, FR-CRM-002-001

## Use Case
Convert an accepted, valid quote into a native FA sales order without re-keying and without double conversion.

## Actors
- **Primary:** Salesperson or Sales Manager

## Preconditions
1. A quote exists with status accepted/approved and is within `valid_until`.
2. The debtor exists in FA Sales.

## Flow
1. Open the accepted quote.
2. Choose Convert to Order.
3. The system validates the quote is not expired and not already converted.
4. The system creates a `sales_order` and its details from the quote lines, mapping prices and tax.
5. The quote is marked converted with the order reference and the opportunity is advanced.
6. Quote and order cross-reference each other.

## Alternative / Exception Flows
- A1 **Quote not approved or expired** — conversion is refused.
- A2 **Already converted** — conversion is prevented and the existing order is linked.
- A3 **Line/tax mapping invalid** — the conversion aborts atomically with no partial order.

## Acceptance
1. Exactly one sales order is created with matching lines and totals.
2. A quote cannot be double-converted.
3. The order is visible in FA Sales and totals reconcile.
4. A failure leaves no orphan order.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-03-quote-to-order-conversion.md`
**Children:** _none_
**Requirements covered:** BR-CRM-03, FR-CRM-002-001
**Tests:** UAT-CRM-017
