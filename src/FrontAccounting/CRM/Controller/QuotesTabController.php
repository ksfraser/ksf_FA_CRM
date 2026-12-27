<?php

declare(strict_types=1);

namespace ksfraser\FrontAccounting\CRM\Controller;

use ksfraser\FrontAccounting\Common\App\AbstractTabController;
use ksfraser\FrontAccounting\CRM\Service\QuotesService;

/**
 * QuotesTabController — controller SRP for the CRM Quotes tab.
 *
 * Manages the single-row quote header (0_ksf_crm_quotes). No line-item
 * subeditor (see APP_TAB_ARCHITECTURE.md §11).
 *
 * Adds accept→sales-order conversion (BR-CRM-03) via a `convert_<pk>`
 * submit button handled in handlePost() and a Convert column in the table.
 *
 * PHP 7.3 compatible.
 *
 * @package ksf_FA_CRM
 * @since   1.0.0
 *
 * @UML Note: APP_TAB_ARCHITECTURE.md §11 (controller SRP)
 * @BABOK Related: FR-CRM-001, FR-006-007
 */
class QuotesTabController extends AbstractTabController
{
    /** @var QuotesService */
    private $service;

    public function __construct($context = null, array $options = [])
    {
        parent::__construct($context, $options);
        $this->service = new QuotesService();
    }

    /** {@inheritDoc} */
    protected function getPkField(): string
    {
        return 'id';
    }

    /** {@inheritDoc} */
    protected function getFieldMetadata(): array
    {
        return QuotesService::getFieldMetadata();
    }

    /** {@inheritDoc} */
    protected function listRows(int $page, int $perPage): array
    {
        $offset = ($page - 1) * $perPage;
        return array_slice($this->service->listAll(), $offset, $perPage);
    }

    /** {@inheritDoc} */
    protected function countRows(): int
    {
        return count($this->service->listAll());
    }

    /** {@inheritDoc} */
    protected function findRecord(string $pk): ?array
    {
        return $this->service->getById((int) $pk);
    }

    /** {@inheritDoc} */
    protected function createRecord(array $data)
    {
        if (empty($data['quote_date'])) {
            $data['quote_date'] = date('Y-m-d');
        }
        if (empty($data['quote_no'])) {
            $data['quote_no'] = '';
        }
        return $this->service->create($data);
    }

    /** {@inheritDoc} */
    protected function updateRecord(string $pk, array $data): void
    {
        unset($data['quote_no']);
        $this->service->update((int) $pk, $data);
    }

    /** {@inheritDoc} */
    protected function deleteRecord(string $pk): void
    {
        $this->service->delete((int) $pk);
    }

    /** {@inheritDoc} */
    protected function fkOptions(): array
    {
        return [
            'debtor_no' => $this->service->customerOptions(),
            'status'    => QuotesService::statusOptions(),
        ];
    }

    /**
     * Handle POST actions, including quote convert (convert_<pk>).
     *
     * @return void
     */
    protected function handlePost(): void
    {
        $post = $_POST;

        $action = null;
        $actionPk = '';
        foreach (['delete', 'edit', 'convert'] as $candidate) {
            foreach ($post as $key => $value) {
                if (strpos((string) $key, $candidate . '_') === 0 && $value !== '') {
                    $action = $candidate;
                    $actionPk = substr((string) $key, strlen($candidate) + 1);
                    break 2;
                }
            }
        }

        if ($action === 'convert' && $actionPk !== '') {
            $result = $this->service->convertQuote((int) $actionPk);
            if ($result['success'] ?? false) {
                if (!empty($result['skipped'])) {
                    $this->notify($this->localise('Quote already converted.'));
                } else {
                    $this->notify($this->localise('Quote converted to sales order #') . (int) ($result['trans_no'] ?? 0));
                }
            } else {
                $this->notify($this->localise('Conversion failed: ') . ($result['error'] ?? 'unknown error'));
            }
            return;
        }

        parent::handlePost();
    }

    /**
     * Render the summary table with an extra Convert column.
     *
     * @return void
     */
    protected function renderSummaryTable(): void
    {
        if (!function_exists('start_table')) {
            return;
        }

        $page = max(1, $this->page());
        $rows = $this->listRows($page, $this->perPage);
        $total = $this->countRows();

        $columns = [];
        foreach ($this->getFields('showInTable') as $name => $field) {
            $columns[] = ['key' => $name, 'label' => $field['label'] ?? $name];
        }
        $columns[] = ['key' => 'convert', 'label' => $this->localise('Action')];

        $pk = $this->getPkField();
        $summary = new \ksfraser\FrontAccounting\Common\HTML\Crud\MasterSummaryTable(
            $columns,
            $rows,
            ['edit' => true, 'delete' => true],
            [
                'record_id_field'  => $pk,
                'row_id_field'     => $pk,
                'record_id'        => $this->context->getRecordId(),
                'tab_sel'          => $this->tabSel(),
                'page'             => $page,
                'per_page'         => $this->perPage,
                'total'            => $total,
                'form_action'      => $this->formAction(),
                'notification_div' => $pk,
                'submit_button_name' => $this->getSubmitName(),
                'cancel_button_name' => $this->getCancelName(),
                'title'            => $this->getTitle(),
                'show_footer'      => false,
                'empty_message'    => $this->localise('No records yet.'),
                'action_labels'    => $this->getActionLabels(),
                'delete_confirm_message' => $this->getDeleteConfirmMessage(),
                'ajax'             => false,
                'preserve_params'  => $this->preserveParams(),
            ]
        );
        $summary->render();

        // Convert column buttons (MasterSummaryTable only renders edit/delete).
        echo '<table width="95%">';
        $convertLabel = $this->localise('Convert');
        $confirmMsg = $this->localise('Convert this quote to a sales order?');
        foreach ($rows as $row) {
            $id = (string) ($row[$pk] ?? '');
            $converted = !empty($row['converted']);
            echo '<tr>';
            echo '<td colspan="' . (count($columns) - 1) . '">&nbsp;</td>';
            if ($converted) {
                echo '<td><em>' . $this->localise('Converted') . '</em></td>';
            } else {
                $btnName = 'convert_' . $id;
                echo '<td><form method="post" style="margin:0;">';
                echo '<button type="submit" name="' . $btnName . '">' . $convertLabel . '</button>';
                echo '<input type="hidden" name="record_id" value="' . $id . '">';
                echo '</form></td>';
            }
            echo '</tr>';
        }
        echo '</table>';
    }
}
