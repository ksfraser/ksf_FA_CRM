# UAT-CRM-011 — Clone a contact card for a second role

@BABOK Related: UC-CRM-011-007, BR-CRM-011, FR-CRM-011-008
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-011-007-clone-a-contact-card-for-a-second-role.md`

## Objective

Prove cloning creates an independent card without duplicating the underlying person, and a clone of a retired card is blocked or flagged.

## Preconditions

- A contact card with one role exists.

## Test Cases

### TC1 — Clone creates a card

- **Given** a contact card exists
- **When** it is cloned
- **Then** a new card is created

### TC2 — Underlying person not duplicated

- **Given** the clone completes
- **When** the persons are inspected
- **Then** the underlying person is not duplicated

### TC3 — Edits are independent

- **Given** a clone exists
- **When** the clone is edited
- **Then** the original is unchanged

### TC4 — Retired clone blocked

- **Given** the source card is retired
- **When** a clone is attempted
- **Then** it is blocked or flagged

## Traceability

- **Use Case(s):** UC-CRM-011-007
- **Business Requirements:** BR-CRM-011
- **Functional Requirements:** FR-CRM-011-008

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-007-clone-a-contact-card-for-a-second-role.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-007-clone-a-contact-card-for-a-second-role.md`
**Children:** _none_
**Requirements tested:** BR-CRM-011, FR-CRM-011-008
