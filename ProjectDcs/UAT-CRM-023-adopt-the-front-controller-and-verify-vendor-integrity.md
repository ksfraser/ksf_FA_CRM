# UAT-CRM-023 — Adopt the front controller and verify vendor integrity

@BABOK Related: UC-CRM-010-001, BR-CRM-010, FR-CRM-010-001, FR-CRM-010-002
Status: Draft — not executed
Module: ksf_FA_CRM

## Use Cases

- `ksf_FA_CRM/ProjectDcs/UC-CRM-010-001-adopt-front-controller-and-verify-vendor-health.md`

## Objective

Prove CRM pages load via the front controller, the pinned shared-lib version loads, and tampering/missing vendor files are detected.

## Preconditions

- A deployed CRM instance and its vendor manifest exist.

## Test Cases

### TC1 — Pages load

- **Given** the front controller is deployed
- **When** CRM pages are opened
- **Then** they load without 500 errors

### TC2 — Correct version

- **Given** the shared lib is pinned to v1.0.14
- **When** the app boots
- **Then** v1.0.14 is loaded

### TC3 — Tampered vendor detected

- **Given** a vendor file is modified
- **When** the health check runs
- **Then** it fails and names the file

### TC4 — Missing vendor detected

- **Given** a vendor file is removed
- **When** the health check runs
- **Then** it fails and lists the missing file

### TC5 — Health visible

- **Given** the health check runs
- **When** an admin views status
- **Then** the pass/fail status is shown

## Traceability

- **Use Case(s):** UC-CRM-010-001
- **Business Requirements:** BR-CRM-010
- **Functional Requirements:** FR-CRM-010-001, FR-CRM-010-002

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/UC-CRM-010-001-adopt-front-controller-and-verify-vendor-health.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-010-001-adopt-front-controller-and-verify-vendor-health.md`
**Children:** _none_
**Requirements tested:** BR-CRM-010, FR-CRM-010-001, FR-CRM-010-002
