<?php

declare(strict_types=1);

namespace ksfraser\FrontAccounting\CRM\Service;

use ksfraser\FrontAccounting\CRM\Repository\QuotesRepository;

/**
 * QuotesService — DAO-backed service for the CRM Quotes (header) tab.
 *
 * Adds quote lifecycle enforcement and accept→sales-order conversion
 * (BR-CRM-03).
 *
 * PHP 7.3 compatible.
 *
 * @package ksf_FA_CRM
 * @since   1.0.0
 *
 * @UML Note: APP_TAB_ARCHITECTURE.md §11 (service SRP)
 * @BABOK Related: FR-CRM-001, FR-006-007
 */
class QuotesService
{
    private QuotesRepository $repo;

    public function __construct(?QuotesRepository $repo = null)
    {
        $this->repo = $repo ?? new QuotesRepository();
    }

    public function listAll(): array
    {
        return $this->repo->findAll();
    }

    public function getById(int $id): ?array
    {
        return $this->repo->findById($id);
    }

    public function create(array $data): int
    {
        if (empty($data['quote_date'])) {
            $data['quote_date'] = date('Y-m-d');
        }
        if (empty($data['quote_no'])) {
            $data['quote_no'] = '';
        }
        return $this->repo->save($data);
    }

    public function update(int $id, array $data): void
    {
        unset($data['quote_no']);
        $this->repo->update($id, $data);
    }

    public function delete(int $id): void
    {
        $this->repo->delete($id);
    }

    public function customerOptions(): array
    {
        return $this->repo->customerOptions();
    }

    public function convertQuote(int $id): array
    {
        $quote = $this->getById($id);
        if (!$quote) {
            return ['success' => false, 'error' => 'Quote not found'];
        }
        if ((int) ($quote['converted'] ?? 0) === 1) {
            return ['success' => false, 'error' => 'Already converted', 'skipped' => true];
        }
        if ($quote['status'] !== 'accepted') {
            return ['success' => false, 'error' => 'Quote not accepted'];
        }
        if ($quote['valid_until'] !== null && $quote['valid_until'] !== ''
            && $quote['valid_until'] < date('Y-m-d')) {
            return ['success' => false, 'error' => 'Quote expired'];
        }

        $items = $this->repo->findItemsByQuoteId($id);
        $gaps = [];

        $orderNo = $this->createSalesOrder($quote);

        $orderTotal = 0.0;
        foreach ($items as $item) {
            $stkCode = $this->resolveStockCode($item['item_description'] ?? '');
            if ($stkCode === null) {
                $gaps[] = $item['item_description'];
                continue;
            }
            $this->createSalesOrderDetail($orderNo, $item, $stkCode);
            $orderTotal += (float) ($item['line_total'] ?? 0);
        }

        if ($orderNo > 0) {
            $sql = "UPDATE " . TB_PREF . "0_sales_orders
                SET total = " . $this->repo->numVal($orderTotal) . "
                WHERE order_no = " . (int) $orderNo;
            $this->repo->dbQuery($sql);
        }

        $this->repo->markConverted($id, $orderNo, $gaps);

        if (!empty($quote['opportunity_id'])) {
            $this->transitionOpportunityToWon((int) $quote['opportunity_id']);
        }

        return ['success' => true, 'trans_no' => $orderNo, 'gaps' => $gaps];
    }

    private function createSalesOrder(array $quote): int
    {
        $debtorNo = (int) ($quote['debtor_no'] ?? 0);
        $ref = $quote['quote_no'] ?? '';
        $notes = $quote['notes'] ?? '';
        $total = (float) ($quote['total'] ?? 0);
        $orderDate = $quote['quote_date'] ?? date('Y-m-d');
        $deliveryDate = $quote['valid_until'] ?? date('Y-m-d');

        $sql = 'INSERT INTO ' . TB_PREF . '0_sales_orders
            (trans_type, type, debtor_no, branch_code, reference, customer_ref,
             comments, ord_date, order_type, ship_via, delivery_address,
             contact_phone, contact_email, deliver_to, freight_cost,
             from_stk_loc, delivery_date, payment_terms, total, prep_amount, alloc)
            VALUES (
                30, 0, ' . $debtorNo . ', 1,
                ' . $this->repo->escape($ref) . ',
                ' . $this->repo->escape($ref) . ',
                ' . $this->repo->escape($notes) . ',
                ' . $this->repo->escape($orderDate) . ',
                1, 1, "",
                ' . $this->repo->escape('') . ',
                ' . $this->repo->escape('') . ',
                ' . $this->repo->escape('') . ',
                0, "", ' . $this->repo->escape($deliveryDate) . ',
                NULL, ' . $this->repo->numVal($total) . ', 0, 0)';
        $this->repo->dbQuery($sql);
        return (int) $this->repo->dbInsertId();
    }

    private function createSalesOrderDetail(int $orderNo, array $item, string $stkCode): void
    {
        $qty = (float) ($item['quantity'] ?? 1);
        $price = (float) ($item['unit_price'] ?? 0);
        $discount = (float) ($item['discount_percent'] ?? 0);
        $desc = $item['item_description'] ?? '';

        $sql = 'INSERT INTO ' . TB_PREF . '0_sales_order_details
            (order_no, trans_type, stk_code, description, qty_sent, unit_price,
             quantity, invoiced, discount_percent)
            VALUES (
                ' . (int) $orderNo . ', 30,
                ' . $this->repo->escape($stkCode) . ',
                ' . $this->repo->escape($desc) . ',
                0, ' . $this->repo->numVal($price) . ',
                ' . $this->repo->numVal($qty) . ',
                0, ' . $this->repo->numVal($discount) . ')';
        $this->repo->dbQuery($sql);
    }

    private function resolveStockCode(string $description)
    {
        if ($description === '') {
            return null;
        }
        $sql = 'SELECT stock_id FROM ' . TB_PREF . 'stock_master
            WHERE description = ' . $this->repo->escape($description) . '
            LIMIT 1';
        $result = $this->repo->dbQuery($sql);
        $row = $this->repo->dbFetchRow($result);
        return $row ? $row[0] : null;
    }

    private function transitionOpportunityToWon(int $opportunityId): void
    {
        $sql = 'UPDATE ' . TB_PREF . 'ksf_crm_opportunities
            SET status = \'won\'
            WHERE id = ' . (int) $opportunityId . ' AND status <> \'won\'';
        $this->repo->dbQuery($sql);
    }

    public static function getFieldMetadata(): array
    {
        return [
            'entity'       => 'quote',
            'table'        => '0_ksf_crm_quotes',
            'label'        => 'Quote',
            'labelPlural'  => 'Quotes',
            'hookPrefix'   => 'Quote',
            'pk'           => 'id',
            'fields'       => [
                'id' => [
                    'label' => 'ID', 'type' => 'text',
                    'showInForm' => false, 'showInTable' => true,
                ],
                'quote_no' => [
                    'label' => 'Quote #', 'type' => 'text', 'max' => 30,
                    'showInTable' => true, 'showInForm' => true,
                ],
                'customer_name' => [
                    'label' => 'Customer', 'type' => 'text',
                    'showInTable' => true, 'showInForm' => false,
                ],
                'debtor_no' => [
                    'label' => 'Customer', 'type' => 'select', 'required' => true,
                    'showInTable' => false, 'showInForm' => true,
                ],
                'opportunity_id' => [
                    'label' => 'Opportunity ID', 'type' => 'number',
                    'showInTable' => true, 'showInForm' => true,
                ],
                'contact_id' => [
                    'label' => 'Contact ID', 'type' => 'number',
                    'showInTable' => false, 'showInForm' => true,
                ],
                'quote_date' => [
                    'label' => 'Quote Date', 'type' => 'date', 'required' => true,
                    'showInTable' => true, 'showInForm' => true,
                ],
                'valid_until' => [
                    'label' => 'Valid Until', 'type' => 'date',
                    'showInTable' => true, 'showInForm' => true,
                ],
                'status' => [
                    'label' => 'Status', 'type' => 'select', 'default' => 'draft',
                    'showInTable' => true, 'showInForm' => true,
                ],
                'subtotal' => [
                    'label' => 'Subtotal', 'type' => 'number', 'step' => '0.01',
                    'showInTable' => true, 'showInForm' => true,
                ],
                'tax_rate' => [
                    'label' => 'Tax Rate %', 'type' => 'number', 'step' => '0.01',
                    'showInTable' => false, 'showInForm' => true,
                ],
                'tax_amount' => [
                    'label' => 'Tax Amount', 'type' => 'number', 'step' => '0.01',
                    'showInTable' => true, 'showInForm' => true,
                ],
                'total' => [
                    'label' => 'Total', 'type' => 'number', 'step' => '0.01',
                    'showInTable' => true, 'showInForm' => true,
                ],
                'notes' => [
                    'label' => 'Notes', 'type' => 'textarea',
                    'showInTable' => true, 'showInForm' => true,
                ],
                'terms' => [
                    'label' => 'Terms', 'type' => 'textarea',
                    'showInTable' => false, 'showInForm' => true,
                ],
                'inactive' => [
                    'label' => 'Inactive', 'type' => 'checkbox', 'default' => 0,
                    'showInTable' => true, 'showInForm' => true,
                ],
            ],
            'fk_ddls'  => [],
            'ddlHooks' => [],
            'tableSettings' => ['orderBy' => 'quote_date DESC, id DESC'],
        ];
    }

    public static function statusOptions(): array
    {
        return [
            'draft'     => 'Draft',
            'sent'      => 'Sent',
            'approved'  => 'Approved',
            'rejected'  => 'Rejected',
            'accepted'  => 'Accepted',
            'expired'   => 'Expired',
        ];
    }
}
