# Use Case — Classify Customer by Tier

## UC-CRM-016-001: Classify Customer by 4-Tier

### Purpose
Classify a customer record using the 4-tier classification: Individual, Family, Small Business, Large Business.

### Actors
- CSR
- CRM Administrator

### Preconditions
- ksf_FA_Customer module is active
- Customer record exists

### Postconditions
- Customer has a 4-tier classification stored
- Default classification is Individual
- Classification change is logged via ksf_FA_Logging

### Steps
1. Open a customer record
2. Set classification to "Small Business"
3. Save the record
4. Verify classification is stored in 0_ksf_customer_classification
5. Change classification to "Large Business"
6. Verify change is logged

### Expected Results
- 4 tiers are available: Individual, Family, Small Business, Large Business
- Default is Individual for new customers
- Classification stored in side table keyed by debtor_no
- Classification changes require MANAGE access
- Changes are logged via ksf_FA_Logging

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-016-customer-classification-4-tier.md`
**Functional Requirements:** `FR-CRM-016-001`
**Tests:** `UAT-CRM-016-001-customer-classification-4-tier.md`
