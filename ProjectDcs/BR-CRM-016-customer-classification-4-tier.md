# BR-CRM-016: Customer Classification — 4-Tier (Individual/Family/Small Business/Large Business)

### Purpose
Extend the customer concept to include a 4-tier customer classification indicator: Individual, Family, Small Business, Large Business. This extends the existing I/F/B (Individual/Family/Business) 3-tier model in BR-CRM-09 to distinguish Small Business from Large Business.

### Scope
- Customer classification field: Individual, Family, Small Business, Large Business
- Default classification: Individual
- Classification stored in side table keyed by debtor_no (per BR-CRM-09 pattern)
- Classification affects: communication preferences, marketing eligibility, service level
- Migration path from I/F/B 3-tier to 4-tier classification

### Stakeholders
- CRM Administrators (configure classification rules)
- CSRs (set classification on customer records)
- Marketing (target campaigns by classification)
- Insurance (risk assessment by business size)

### Dependencies
- `BR-CRM-09` (Account Classification and Consent — existing I/F/B 3-tier)
- `ksf_FA_NativeResponder` (debtor/customer data access)
- `ksf_FA_RBAC` (access control on classification changes)
- `ksf_FA_Logging` (audit log of classification changes)

### Requirements
- FR-CRM-016-001: 4-tier customer classification (Individual/Family/Small Business/Large Business)
- FR-CRM-016-002: Default classification is Individual
- FR-CRM-016-003: Classification stored in side table keyed by debtor_no
- FR-CRM-016-004: Migration from I/F/B 3-tier to 4-tier (Business → Small Business or Large Business)
- FR-CRM-016-005: Classification displayed on customer record
- FR-CRM-016-006: RBAC on classification changes (manage-level required)
- FR-CRM-016-007: Classification changes logged via `ksf_FA_Logging`

### Status
Draft

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-09-account-classification-and-consent.md` (extends)
**Use Cases:** `UC-CRM-016-001-classify-customer-by-tier.md`
**Tests:** `UAT-CRM-016-001-customer-classification-4-tier.md`
**Unit Tests:** `UT-CRM-016-001-001-001-classification-tier.md`
