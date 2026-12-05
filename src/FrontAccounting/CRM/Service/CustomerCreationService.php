<?php
declare(strict_types=1);

namespace ksfraser\FrontAccounting\CRM\Service;

use ksfraser\FrontAccounting\NativeResponder\Native\FaCustomerBranchNative;
use ksfraser\FrontAccounting\NativeResponder\Native\FaCustomerNative;
use ksfraser\FrontAccounting\NativeResponder\Response\ErrorResult;

/**
 * CustomerCreationService — creates FA customers via NativeResponder wrappers.
 *
 * Routes add_customer() through FaCustomerNative (CREATE_CUSTOMER) and
 * add_branch() through FaCustomerBranchNative (CREATE_BRANCH). CRM person
 * and contact creation (add_crm_person / add_crm_contact) have no
 * NativeResponder wrapper yet and remain as direct FA core calls.
 *
 * @package ksfraser\FrontAccounting\CRM\Service
 * @since 1.0.0
 * @BABOK Related: FR-CRM-001-001
 */
class CustomerCreationService
{
    public function createCustomer(array $data): array
    {
        // Create debtor via NativeResponder CREATE_CUSTOMER → add_customer()
        $customerWrapper = new FaCustomerNative();
        $customerResult = $customerWrapper->dispatch('CREATE_CUSTOMER', [
            'CustName' => $data['name'],
            'cust_ref' => $data['name'],
            'address' => $data['address'] ?? '',
            'tax_id' => $data['tax_id'] ?? '',
            'curr_code' => 'CAD',
            'dimension_id' => 1,
            'dimension2_id' => 4,
            'credit_status' => '1',
            'payment_terms' => 1,
            'discount' => 1000.0,
            'pymt_discount' => 0.0,
            'credit_limit' => 0.0,
            'sales_type' => 1,
            'notes' => '',
        ]);
        if ($customerResult instanceof ErrorResult) {
            return ['success' => false, 'error' => $customerResult->message()];
        }
        $debtorNo = (int)$customerResult->row();

        // Create default branch via NativeResponder CREATE_BRANCH → add_branch()
        $branchWrapper = new FaCustomerBranchNative();
        $branchResult = $branchWrapper->dispatch('CREATE_BRANCH', [
            'customer_id' => $debtorNo,
            'br_name' => $data['name'],
            'br_ref' => $data['name'],
            'br_address' => $data['address'] ?? '',
            'salesman' => 1,
            'area' => 1,
            'tax_group_id' => 1,
            'sales_account' => '',
            'sales_discount_account' => '',
            'receivables_account' => '',
            'payment_discount_account' => '',
            'default_location' => 1,
            'br_post_address' => $data['address'] ?? '',
            'group_no' => 1,
            'default_ship_via' => 1,
            'notes' => '',
            'bank_account' => 0,
        ]);
        if ($branchResult instanceof ErrorResult) {
            return ['success' => false, 'error' => $branchResult->message()];
        }
        $branchCode = (int)$branchResult->row();

        // CRM person/contact have no NativeResponder wrapper yet — direct FA calls
        require_once dirname(__FILE__, 6) . '/includes/db/crm_contacts_db.inc';
        $contactId = add_crm_person(
            $data['first_name'] ?? '',
            $data['last_name'] ?? '',
            '', '', '', '', '', '', ''
        );
        add_crm_contact('customer', $debtorNo, $contactId);

        return [
            'success' => true,
            'fa_debtor_no' => $debtorNo,
            'branch_code' => $branchCode,
            'contact_id' => $contactId,
        ];
    }
}
