<?php

declare(strict_types=1);

namespace ksfraser\FrontAccounting\CRM\Controller;

use ksfraser\FrontAccounting\Common\App\AbstractTabController;

/**
 * DashboardTabController — controller SRP for the CRM Dashboard tab.
 *
 * Read-only dashboard: quick stats, upcoming follow-ups, recent opportunities.
 * No entry form — overrides renderEntryForm() to return '' and renders the
 * dashboard sections in renderSummaryTable().
 *
 * PHP 7.3 compatible.
 *
 * @package ksf_FA_CRM
 * @since   1.0.0
 *
 * @UML Note: APP_TAB_ARCHITECTURE.md §11 (controller SRP)
 * @BABOK Related: FR-CRM-001 (dashboard)
 */
class DashboardTabController extends AbstractTabController
{
    /** @var string[] Dashboard query result rows (lazy-loaded). */
    private $followups = null;

    /** @var string[] Recent opportunities (lazy-loaded). */
    private $opportunities = null;

    /** {@inheritDoc} */
    protected function getPkField(): string
    {
        return 'id';
    }

    /** {@inheritDoc} */
    protected function getFieldMetadata(): array
    {
        return [
            'labelPlural' => 'Dashboard',
        ];
    }

    /** {@inheritDoc} */
    protected function listRows(int $page, int $perPage): array
    {
        return [];
    }

    /** {@inheritDoc} */
    protected function countRows(): int
    {
        return 0;
    }

    /** {@inheritDoc} */
    protected function findRecord(string $pk): ?array
    {
        return null;
    }

    /** {@inheritDoc} */
    protected function createRecord(array $data)
    {
        throw new \RuntimeException('Dashboard is read-only.');
    }

    /** {@inheritDoc} */
    protected function updateRecord(string $pk, array $data): void
    {
        throw new \RuntimeException('Dashboard is read-only.');
    }

    /** {@inheritDoc} */
    protected function deleteRecord(string $pk): void
    {
        throw new \RuntimeException('Dashboard is read-only.');
    }

    /** {@inheritDoc} */
    protected function renderEntryForm(): string
    {
        return '';
    }

    /** {@inheritDoc} */
    protected function renderSummaryTable(): void
    {
        if (!function_exists('start_table')) {
            return;
        }

        $this->renderStats();
        $this->renderFollowups();
        $this->renderRecentOpportunities();
    }

    /**
     * Quick stat cards.
     *
     * @return void
     */
    private function renderStats(): void
    {
        start_table(TABLESTYLE_NOBORDER);
        start_row();
        label_cell(_("Customers: ") . "<b>" . $this->numCustomers() . "</b>");
        label_cell(_("Opportunities: ") . "<b>" . $this->numOpportunities() . "</b>");
        label_cell(_("Leads: ") . "<b>" . $this->numLeads() . "</b>");
        end_row();
        end_table();

        echo '<br>';
    }

    /**
     * Upcoming follow-ups (next 30 days).
     *
     * @return void
     */
    private function renderFollowups(): void
    {
        $followups = $this->upcomingFollowups(10);

        if (count($followups) > 0) {
            echo '<h3>' . _("Upcoming Follow-ups") . '</h3>';
            start_table(TABLESTYLE);
            table_header(array(_("Customer"), _("Follow-up Date"), _("Account Manager")));
            foreach ($followups as $row) {
                start_row();
                label_cell($row['name']);
                label_cell(sql2date($row['next_followup_date']));
                label_cell($row['account_manager'] ? $row['account_manager'] : _('Not set'));
                end_row();
            }
            end_table();
        } else {
            echo '<p>' . _("No upcoming follow-ups.") . '</p>';
        }

        echo '<br>';
    }

    /**
     * Recent opportunities.
     *
     * @return void
     */
    private function renderRecentOpportunities(): void
    {
        $opportunities = $this->recentOpportunities(5);

        if (count($opportunities) > 0) {
            echo '<h3>' . _("Recent Opportunities") . '</h3>';
            start_table(TABLESTYLE);
            table_header(array(_("Opportunity"), _("Value"), _("Stage"), _("Expected Close")));
            foreach ($opportunities as $row) {
                start_row();
                label_cell($row['opportunity_name']);
                amount_cell($row['estimated_value']);
                label_cell($row['stage']);
                label_cell(sql2date($row['expected_close_date']));
                end_row();
            }
            end_table();
        } else {
            echo '<p>' . _("No opportunities found.") . '</p>';
        }
    }

    // ─── Dashboard data helpers (moved from the old procedural page) ───

    private function numCustomers(): int
    {
        $sql = "SELECT COUNT(*) AS cnt FROM `0_ksf_crm_customers` WHERE inactive = 0";
        $result = db_query($sql, false);
        if (!$result) {
            return 0;
        }
        $row = db_fetch_assoc($result);
        return $row ? (int) $row['cnt'] : 0;
    }

    private function numOpportunities(): int
    {
        $sql = "SELECT COUNT(*) AS cnt FROM `0_ksf_crm_opportunities` WHERE inactive = 0";
        $result = db_query($sql, false);
        if (!$result) {
            return 0;
        }
        $row = db_fetch_assoc($result);
        return $row ? (int) $row['cnt'] : 0;
    }

    private function numLeads(): int
    {
        $sql = "SELECT COUNT(*) AS cnt FROM `0_ksf_crm_leads`";
        $result = db_query($sql, false);
        if (!$result) {
            return 0;
        }
        $row = db_fetch_assoc($result);
        return $row ? (int) $row['cnt'] : 0;
    }

    private function upcomingFollowups($limit = 10)
    {
        $sql = "SELECT c.id, c.debtor_no, d.name, c.next_followup_date, c.account_manager
                FROM `0_ksf_crm_customers` c
                JOIN `0_debtors_master` d ON d.debtor_no = c.debtor_no
                WHERE c.next_followup_date >= DATE(NOW())
                  AND c.next_followup_date <= DATE_ADD(DATE(NOW()), INTERVAL 30 DAY)
                  AND c.inactive = 0
                ORDER BY c.next_followup_date ASC
                LIMIT " . (int) $limit;

        $result = db_query($sql, false);
        if (!$result) {
            return array();
        }

        $rows = array();
        while ($row = db_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    private function recentOpportunities($limit = 5)
    {
        $sql = "SELECT opportunity_name, estimated_value, stage, expected_close_date
                FROM `0_ksf_crm_opportunities`
                WHERE inactive = 0
                ORDER BY created_at DESC
                LIMIT " . (int) $limit;

        $result = db_query($sql, false);
        if (!$result) {
            return array();
        }

        $rows = array();
        while ($row = db_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }
}
