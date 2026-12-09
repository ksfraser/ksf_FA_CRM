# UC-CRM-010-001 — Adopt the front controller and verify deployed vendor health

Status: Draft — proposed
Scope : ksf_FA_CRM
Author: KSF (BABOK-v2 modeled)
@BABOK Related: BR-CRM-010, FR-CRM-010-001, FR-CRM-010-002

## Use Case
Serve CRM pages through the shared AbstractFrontController and confirm deployed vendor integrity for the pinned shared library.

## Actors
- **Primary:** Developer or system administrator

## Preconditions
1. `ksfraser/ksf-fa-common` v1.0.14 is the pinned dependency.
2. A deployment manifest/hash set exists.

## Flow
1. CRM pages route through the shared front controller with the correct `$path_to_root`.
2. The namespace/autoloader resolves `ksfraser/ksf-fa-common` v1.0.14.
3. A health check verifies the deployed vendor files against the expected integrity manifest.
4. The health check reports pass/fail and lists missing or modified files.
5. On failure the deployment is flagged and the app remains guarded.

## Alternative / Exception Flows
- A1 **Wrong `$path_to_root` depth** — pages 500 and the health check points at the depth error.
- A2 **Vendor missing or modified** — the check fails with the list.
- A3 **Shared-lib version mismatch** — loading is blocked with a version message.

## Acceptance
1. All CRM pages load through the front controller without 500 errors.
2. The correct shared-lib version is loaded.
3. The integrity check detects a tampered or missing vendor file.
4. Health status is visible to an administrator.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-010-front-controller-adoption-and-vendor-health.md`
**Children:** _none_
**Requirements covered:** BR-CRM-010, FR-CRM-010-001, FR-CRM-010-002
**Tests:** UAT-CRM-023
