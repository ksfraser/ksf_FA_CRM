# Unit Test Requirement — Customer Classification 4-Tier

## UT-CRM-016-001-001-001: Customer Classification Tier Storage and Retrieval

### Purpose
Verify that the 4-tier customer classification (Individual/Family/Small Business/Large Business) is stored correctly, defaults to Individual, and supports migration from I/F/B 3-tier.

### Traces to
- FR-CRM-016-001 (4-Tier Customer Classification)
- BR-CRM-016 (Customer Classification 4-Tier)
- BR-CRM-09 (Account Classification and Consent — existing 3-tier)

### Test Cases
1. New customer defaults to 'Individual' classification → PASS
2. Customer can be classified as 'Small Business' → PASS
3. Customer can be classified as 'Large Business' → PASS
4. Customer can be classified as 'Family' → PASS
5. Classification stored in `0_ksf_crm_customer_classification` keyed by debtor_no → PASS
6. Classification displayed on customer record view → PASS
7. Migration from 'Business' to 'Small Business' or 'Large Business' → PASS
8. Changing classification requires SA_<MODULE>_MANAGE → PASS
9. Classification change logged via `ksf_FA_Logging` → PASS

### Status
Draft
