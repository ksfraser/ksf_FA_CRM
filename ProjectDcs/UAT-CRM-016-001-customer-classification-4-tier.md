# UAT — Customer Classification 4-Tier

## UAT-CRM-016-001: Customer Classification 4-Tier

### Purpose
Verify that the 4-tier customer classification (Individual/Family/Small Business/Large Business) works correctly.

### Preconditions
- ksf_FA_Customer module is active
- User has SA_KSF_FA_CUSTOMER_MANAGE access

### Test Steps
1. Create a new customer record
2. Verify classification defaults to "Individual"
3. Change classification to "Small Business"
4. Verify classification is stored in 0_ksf_customer_classification
5. Change classification to "Large Business"
6. Verify change is logged via ksf_FA_Logging
7. Change classification to "Family"
8. Verify all 4 tiers are distinct and stored correctly
9. Attempt to change classification without MANAGE access — verify denied

### Expected Results
- New customer defaults to "Individual"
- Customer can be classified as "Small Business" or "Large Business" (distinct tiers)
- Classification stored in side table keyed by debtor_no
- Classification displayed on customer record
- Classification change requires MANAGE access
- Classification change logged via ksf_FA_Logging

### Pass/Fail Criteria
**PASS:** All 9 steps produce expected results
**FAIL:** Any step produces unexpected result

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/FR-CRM-016-001-customer-classification-4-tier.md`
**Unit Tests:** `UT-CRM-016-001-001-001-classification-tier.md`
