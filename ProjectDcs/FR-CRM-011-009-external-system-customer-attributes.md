# FR-CRM-011-009 — External System Customer Attribute Requirements (WooCommerce & Square)

@BABOK Related: BR-CRM-011; FR-CRM-007-002; FR-CRM-011-001; NATIVE-FA-CONTACTS-REFERENCE.md
Status: Draft — requirements captured
Module: ksf_FA_CRM (documents cross-module consumer obligations from ksf_FA_Woocommerce and ksf_FA_Square)
Date: 2026-11-23

---

## 1. Purpose

This document records **what WooCommerce and Square require / expect from customer
records**, so that `ksf_FA_CRM` can:

1. Know which fields **must** be populated before a customer record can be pushed
   to WooCommerce (the hard requirement is **email**).
2. Map Square customer attributes into CRM person / contact records without
   silent data loss.
3. Know which fields are **optional** but useful when present.

It is written from the perspective of **ksf_FA_CRM as the source of truth for
persons / customers** and WooCommerce / Square as external systems that consume
CRM customer data via their respective APIs.

---

## 2. WooCommerce Customer Requirements

WooCommerce exposes customers via `GET /wp-json/wc/v3/customers` and accepts
customer creation / update via `POST /wp-json/wc/v3/customers` and
`PUT /wc/v3/customers/{id}`.

### 2.1 Mandatory fields

| Field | Type | Notes |
|-------|------|-------|
| `email` | string | **Required.** WooCommerce rejects customer creation / update without a valid email address. |
| `first_name` | string | Required by WooCommerce UI / business logic; a customer record with empty first name is effectively unusable. |
| `last_name` | string | Required by WooCommerce UI / business logic. |

### 2.2 Commonly populated fields

| Field | Type | Source in FA CRM |
|-------|------|------------------|
| `company` | string | `0_cust_branch.br_name` |
| `billing.address_1` | string | `0_debtors_master.address` |
| `billing.phone` | string | `0_crm_persons.phone` |
| `billing.email` | string | `0_crm_persons.email` |
| `shipping.address_1` | string | `0_cust_branch.br_address` |
| `shipping.phone` | string | `0_crm_persons.phone` |

### 2.3 What NOT to send

- `password` — never transmit from CRM; WooCommerce handles password resets independently.
- `meta_data` — reserved for WooCommerce internal use unless a specific integration contract exists.

### 2.4 Import direction (WooCommerce → FA CRM)

WooCommerce can push customer create / update events. When WooCommerce is the
source of truth, CRM should:

- Map `woo_customer.id` → `0_crm_persons.ref` (or a dedicated mapping table).
- Map `first_name` / `last_name` → `0_crm_persons.name` / `name2`.
- Map `email` → `0_crm_persons.email`.
- Map `billing.address_1` → `0_crm_persons.address`.
- Map `billing.phone` → `0_crm_persons.phone`.
- Map `company` → `0_cust_branch.br_name` (via `crm_contacts` xref `type='customer'`).

---

## 3. Square Customer Attribute Requirements

Square exposes customers via `Customers API` (`/v2/customers/search`,
`/v2/customers/{customer_id}`).

### 3.1 Square Customer fields (from `Square\Models\Customer`)

| Square field | Type | CRM mapping | Notes |
|--------------|------|-------------|-------|
| `id` | string | `square_customer_id` in `0_woo_brand_map`-style mapping table | Square-assigned customer ID; **stable identifier** |
| `given_name` | string | `crm_persons.name` | First name |
| `family_name` | string | `crm_persons.name2` | Last name |
| `nickname` | string | Not mapped by default | Optional display name |
| `company_name` | string | `cust_branch.br_name` | Business name |
| `email_address` | string | `crm_persons.email` | **Required for WooCommerce sync** |
| `phone_number` | string | `crm_persons.phone` | |
| `birthday` | string | Not mapped by default | `YYYY-MM-DD` |
| `reference_id` | string | `debtors_master.debtor_ref` | Optional external reference |
| `note` | string | `0_debtors_master.notes` | Free-form note |
| `preferences.email_unsubscribed` | bool | Not mapped | Read-only from WooCommerce perspective |
| `creation_source` | string | Not mapped | How the customer profile was created |
| `group_ids` | string[] | Not mapped | Customer group memberships |
| `segment_ids` | string[] | Not mapped | Customer segment memberships |
| `tax_ids.eu_vat` | string | Not mapped | EU / UK only |
| `address` | Address object | `0_cust_branch.br_address` | Square `Address` object — see below |

### 3.2 Square Address fields (mapped to CRM)

| Square Address field | CRM target |
|----------------------|------------|
| `address_line_1` | `0_debtors_master.address` (line 1) |
| `address_line_2` | Not stored in FA core `debtors_master` — consider CRM extension |
| `locality` (city) | Not stored in FA core — consider CRM extension |
| `administrative_district_level_1` (state) | Not stored in FA core — consider CRM extension |
| `postal_code` | Not stored in FA core — consider CRM extension |
| `country` | Not stored in FA core — consider CRM extension |

### 3.3 Square → CRM import rules

| Rule | Description |
|------|-------------|
| Email required for WooCommerce push | A Square customer without `email_address` cannot be forwarded to WooCommerce |
| Square customer ID is stable | Map `square_customer.id` → `0_woo_brand_map`-style mapping table (`square_customer_id` → `debtor_no`) |
| Square creates customers without email | These can exist in Square but **cannot** be pushed to WooCommerce |

---

## 4. CRM Module Obligations

### 4.1 `0_debtors_master` additions (recommended)

The CRM module **should** add (or ensure via migration) an `email` column to
`0_debtors_master` so that customer email captured from Square / WooCommerce can
be persisted:

```sql
ALTER TABLE `0_debtors_master` ADD COLUMN `email` VARCHAR(100) AFTER `notes`;
```

### 4.2 `0_cust_branch` considerations

`0_cust_branch` already exists and carries `br_address`, `br_name`,
`phone`, etc. Customer-level contact data should primarily live on the **person**
(`0_crm_persons`), while branch-level data lives on `0_cust_branch`. Do not
duplicate contact data across both.

### 4.3 CRM → WooCommerce sync contract

When the CRM pushes a customer to WooCommerce:

| CRM source | WooCommerce field | Required? |
|------------|-----------------|-----------|
| `crm_persons.name` / `name2` | `first_name` / `last_name` | Yes |
| `crm_persons.email` | `email` | **Yes — required** |
| `crm_persons.phone` | `billing.phone` / `shipping.phone` | Recommended |
| `cust_branch.br_address` | `billing.address_1` / `shipping.address_1` | Recommended |
| `cust_branch.br_name` | `company` | Recommended |

If `email` is empty, the customer **must not** be pushed to WooCommerce.

---

## 4. FAQ

### Q: Does WooCommerce require `email`?
**A:** Yes. `email` is a mandatory field for creating or updating a WooCommerce customer. A customer without an email address cannot be created via the REST API.

### Q: Does Square require `email`?
**A:** No. Square customers can exist without an email address. However, such
customers cannot be forwarded to WooCommerce.

### Q: Does CRM store email on the debtor or the contact?
**A:** Native FA `0_debtors_master` does **not** have an email column. Email lives
on `0_crm_persons.email` (the person/contact). The CRM module is responsible for
keeping `0_crm_persons.email` in sync with WooCommerce / Square.

### Q: What about `company_name` vs `br_name`?
**A:** Square `customer.company_name` maps to `0_cust_branch.br_name`.
WooCommerce `company` maps to `0_cust_branch.br_name`.

---

## 5. Cross-reference

- `AGENTS_ARCH.md` §11 — Inter-module communication (hooks, capabilities)
- `NATIVE-FA-CONTACTS-REFERENCE.md` — Native FA contact / person model
- `FR-CRM-011-001-party-person-account-role-separation.md` — Party / person / account / role separation
- `FR-CRM-007-001-contact-classification-responder.md` — Contact classification
- `ksf_FA_Woocommerce/src/Woocommerce/CustomerExporter.php` — WooCommerce customer export implementation
- `ksf_FA_Square/src/Pull/CustomerImporter.php` — Square customer import implementation
- `ksf_FA_Square/src/Staging/SquareToDtoMapper.php` — Square → DTO mapping

## Relationships

**Parent:** `ksf_FA_CRM/ProjectDcs/BR-CRM-011-party-account-lifecycle.md`
**Use Cases:** `ksf_FA_CRM/ProjectDcs/UC-CRM-011-008-map-external-customer-attributes.md`
**Tests:** UAT-CRM-012
