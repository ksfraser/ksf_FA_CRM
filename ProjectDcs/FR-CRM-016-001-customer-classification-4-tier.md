# FR-CRM-016-001 — 4-Tier Customer Classification (Individual/Family/Small Business/Large Business)

**Issue:** ksf_FA_CRM #CLASS-001
**Related BR:** BR-CRM-016 (Customer Classification 4-Tier), extends BR-CRM-09
**Modules:** ksf_FA_CRM, ksf_FA_Customer, ksf_FA_NativeResponder
**Status:** DESIGN (draft — no code yet)
**Traces to:** BR-CRM-016, BR-CRM-09

## Decision Summary

The customer classification is extended from the existing 3-tier I/F/B (Individual/Family/Business) to a 4-tier model: Individual, Family, Small Business, Large Business. The "Business" tier is split into "Small Business" and "Large Business" to support differentiated service levels, marketing targeting, and insurance risk assessment.

## Functional Requirements

1. **Classification values.** The `customer_classification` field accepts: 'Individual', 'Family', 'Small Business', 'Large Business'. Default is 'Individual'.

2. **Storage.** Classification is stored in a side table `0_ksf_crm_customer_classification` keyed by `debtor_no`, per the BR-CRM-09 side table pattern. This avoids writing to native `0_debtors_master` (owned by ksf_FA_NativeResponder).

3. **Default.** New customers default to 'Individual' classification unless specified otherwise.

4. **Migration from I/F/B.** Existing records with 'Business' classification are migrated to 'Small Business' or 'Large Business' based on admin decision or revenue threshold. Records with 'Individual' or 'Family' remain unchanged.

5. **Display.** Classification is displayed on the customer record view and in customer lists.

6. **RBAC.** Changing a customer's classification requires `SA_<MODULE>_MANAGE` on the customer module.

7. **Logging.** Classification changes are logged via `ksf_FA_Logging` (level 'info', context includes old and new classification).

## Acceptance

- A new customer defaults to 'Individual' classification.
- A customer can be classified as 'Small Business' or 'Large Business' (distinct tiers).
- Classification is stored in `0_ksf_crm_customer_classification` keyed by debtor_no.
- Changing classification requires manage-level access and is logged.
- Migration from 'Business' to 'Small Business'/'Large Business' is supported.

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-016-customer-classification-4-tier.md`
**Use Cases:** `UC-CRM-016-001-classify-customer-by-tier.md`
**Tests:** `UAT-CRM-016-001-customer-classification-4-tier.md`
**Unit Tests:** `UT-CRM-016-001-001-001-classification-tier.md`
