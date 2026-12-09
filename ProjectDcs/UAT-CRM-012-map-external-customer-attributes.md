# UAT-CRM-012 — Map external (WooCommerce/Square) customer attributes

@BABOK Related: UC-CRM-011-008, BR-CRM-011, FR-CRM-011-009, FR-CRM-011-001
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-011-008-map-external-customer-attributes.md`

## Objective

Prove external attributes are stored with provenance, CRM-owned fields are never overwritten, collisions soft-link and unmatched payloads are queued.

## Preconditions

- Source-mapping and external payload samples exist.

## Test Cases

### TC1 — Woo payload matched

- **Given** a WooCommerce payload with a known source id
- **When** it is imported
- **Then** externally-owned fields are stored with provenance

### TC2 — CRM identity preserved

- **Given** the external field conflicts with a CRM-owned field
- **When** it is imported
- **Then** the CRM value is kept and the conflict is logged

### TC3 — Square collision soft-links

- **Given** the same person has two source ids
- **When** the payload is imported
- **Then** both source ids are kept through a soft link

### TC4 — Unmatched queued

- **Given** a payload matches no CRM record
- **When** it is imported
- **Then** it is queued as pending, not dropped

### TC5 — Missing external id rejected

- **Given** a payload lacks its required external id
- **When** it is imported
- **Then** it is rejected with a reason

## Traceability

- **Use Case(s):** UC-CRM-011-008
- **Business Requirements:** BR-CRM-011
- **Functional Requirements:** FR-CRM-011-009, FR-CRM-011-001

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-008-map-external-customer-attributes.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-008-map-external-customer-attributes.md`
**Children:** _none_
**Requirements tested:** BR-CRM-011, FR-CRM-011-009, FR-CRM-011-001
