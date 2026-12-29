<?php

declare(strict_types=1);

namespace ksfraser\FrontAccounting\CRM\Controller;

use ksfraser\FrontAccounting\Common\App\AbstractTabController;

/**
 * RbacOwnershipTabController — controller SRP for the CRM RBAC ownership tab.
 *
 * Assigns ownership_level, owned_by_person_id and owned_by_team_id on CRM
 * records across submodules. Reached through the CRM front controller/router
 * (index.php?view=rbac_ownership) rather than a standalone pages/*.php script.
 *
 * PHP 7.3 compatible.
 *
 * @package ksf_FA_CRM
 * @since 1.0.0
 *
 * @UML Note: APP_TAB_ARCHITECTURE.md §11 (controller SRP)
 * @BABOK Related: BR-CRM-012, FR-CRM-012-001, FR-CRM-012-002, FR-CRM-012-003, FR-CRM-012-004
 */
class RbacOwnershipTabController extends AbstractTabController
{
    /** @var array<string, array<string, string>> Module key => table/label config. */
    private const OWNERSHIP_TABLES = array(
        'customer'      => array('table' => 'ksf_customer_classification', 'label' => 'Customers'),
        'lead'          => array('table' => 'ksf_crm_leads',              'label' => 'Leads'),
        'quote'         => array('table' => 'ksf_crm_quotes',             'label' => 'Quotes'),
        'meeting'       => array('table' => 'ksf_crm_meetings',           'label' => 'Meetings'),
        'communication' => array('table' => 'ksf_crm_communications',     'label' => 'Communications'),
        'opportunity'   => array('table' => 'ksf_crm_opportunities',      'label' => 'Opportunities'),
        'customertype'  => array('table' => 'ksf_crm_customer_types',     'label' => 'Customer Types'),
        'realm'         => array('table' => 'ksf_crm_realms',             'label' => 'Realms'),
        'territory'     => array('table' => 'ksf_crm_territories',        'label' => 'Territories'),
        'tag'           => array('table' => 'ksf_crm_tags',               'label' => 'Tags'),
        'contracts'     => array('table' => 'ksf_crm_contracts',          'label' => 'Contracts'),
        'helpdesk'      => array('table' => 'ksf_crm_helpdesk_cases',     'label' => 'Helpdesk Cases'),
    );

    /** {@inheritDoc} */
    protected function getPkField(): string
    {
        return 'id';
    }

    /** {@inheritDoc} */
    protected function getFieldMetadata(): array
    {
        return array('labelPlural' => 'RBAC Record Ownership', 'fields' => array());
    }

    /** {@inheritDoc} */
    protected function listRows(int $page, int $perPage): array
    {
        return array();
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
        throw new \RuntimeException('Ownership is updated per existing record.');
    }

    /** {@inheritDoc} */
    protected function updateRecord(string $pk, array $data): void
    {
        $table = $this->getSelectedTable();
        $sql = 'UPDATE ' . TB_PREF . $table
            . ' SET ownership_level = ' . db_escape($data['ownership_level'])
            . ', owned_by_person_id = ' . ((int) $data['owned_by_person_id'] > 0 ? (int) $data['owned_by_person_id'] : 'NULL')
            . ', owned_by_team_id = ' . ((int) $data['owned_by_team_id'] > 0 ? (int) $data['owned_by_team_id'] : 'NULL')
            . ' WHERE id = ' . (int) $pk;
        db_query($sql, 'Cannot update record ownership');

        $this->logOwnershipChange($this->getSelectedModule(), (int) $pk, $data);
    }

    /** {@inheritDoc} */
    protected function deleteRecord(string $pk): void
    {
        throw new \RuntimeException('Ownership cannot be deleted.');
    }

    /** {@inheritDoc} */
    protected function renderEntryForm(): string
    {
        return '';
    }

    /**
     * Handle the ownership save verb, then render the module bar, record list
     * and edit form.
     *
     * @return void
     *
     * @since 1.0.0
     */
    public function run(): void
    {
        $this->handlePost();
        $this->renderModuleBar();

        $table = $this->getSelectedTable();
        if (!$this->tableExists($table)) {
            $this->notify(sprintf($this->localise('Table %s does not exist yet. Activate the module first.'), $table));
            return;
        }
        if (!$this->hasOwnershipColumns($table)) {
            $this->notify(sprintf($this->localise('Table %s has no RBAC ownership columns yet. Run the RBAC ownership migration.'), $table));
            return;
        }

        $this->renderSummaryTable();
        $this->renderOwnershipForm();
    }

    /**
     * Process the save_ownership POST verb.
     *
     * @return void
     *
     * @since 1.0.0
     */
    protected function handlePost(): void
    {
        if (empty($_POST['save_ownership'])) {
            return;
        }

        $recordId = (int) ($_POST['record_id'] ?? 0);
        $level = (string) ($_POST['ownership_level'] ?? 'OWN');
        if (!in_array($level, array('OWN', 'MANAGED', 'SHARED'), true)) {
            $level = 'OWN';
        }

        $data = array(
            'ownership_level'    => $level,
            'owned_by_person_id' => (int) ($_POST['owned_by_person_id'] ?? 0),
            'owned_by_team_id'   => (int) ($_POST['owned_by_team_id'] ?? 0),
        );

        if ($recordId > 0) {
            $this->updateRecord((string) $recordId, $data);
            $this->notify($this->localise('Record ownership updated.'));
        }
    }

    /**
     * Render the per-module selector bar.
     *
     * @return void
     *
     * @since 1.0.0
     */
    private function renderModuleBar(): void
    {
        $selected = $this->getSelectedModule();
        echo '<div class="center"><strong>' . $this->localise('Module') . ': </strong>';
        foreach (self::OWNERSHIP_TABLES as $key => $cfg) {
            $label = htmlspecialchars($this->localise($cfg['label']), ENT_QUOTES);
            $url = 'index.php?view=rbac_ownership&amp;module=' . rawurlencode($key);
            if ($key === $selected) {
                echo '<strong>[' . $label . ']</strong> ';
            } else {
                echo '<a href="' . $url . '">' . $label . '</a> ';
            }
        }
        echo '</div><br>';
    }

    /**
     * Render the summary table of the latest 100 records for the selected table.
     *
     * @return void
     *
     * @since 1.0.0
     */
    protected function renderSummaryTable(): void
    {
        if (!function_exists('start_table')) {
            return;
        }

        $table = $this->getSelectedTable();
        $users = $this->getUsers();
        $teams = $this->getTeams();

        $rows = db_query('SELECT id, ownership_level, owned_by_person_id, owned_by_team_id FROM '
            . TB_PREF . $table . ' ORDER BY id DESC LIMIT 100', 'Cannot list CRM records');

        start_table(TABLESTYLE, "width='95%'");
        table_header(array($this->localise('ID'), $this->localise('Ownership Level'),
            $this->localise('Owner (Person)'), $this->localise('Owner (Team)'), $this->localise('Action')));
        while ($row = db_fetch_assoc($rows)) {
            $id = (int) $row['id'];
            $personId = (int) ($row['owned_by_person_id'] ?? 0);
            $teamId = (int) ($row['owned_by_team_id'] ?? 0);
            $editUrl = 'index.php?view=rbac_ownership&amp;module=' . rawurlencode($this->getSelectedModule())
                . '&amp;edit=' . $id;
            start_row();
            label_cell($id);
            label_cell(htmlspecialchars((string) ($row['ownership_level'] ?? 'OWN'), ENT_QUOTES));
            label_cell($personId > 0 && isset($users[$personId])
                ? htmlspecialchars($users[$personId], ENT_QUOTES) : $this->localise('None'));
            label_cell($teamId > 0 && isset($teams[$teamId])
                ? htmlspecialchars($teams[$teamId], ENT_QUOTES) : $this->localise('None'));
            echo '<td><a href="' . $editUrl . '">' . $this->localise('Edit') . '</a></td>';
            end_row();
        }
        end_table();
    }

    /**
     * Render the ownership edit form for the requested record id.
     *
     * @return void
     *
     * @since 1.0.0
     */
    private function renderOwnershipForm(): void
    {
        $editId = isset($_GET['edit']) ? (int) $_GET['edit'] : (int) ($_POST['record_id'] ?? 0);
        if ($editId <= 0 || !function_exists('start_form')) {
            return;
        }

        $rec = db_fetch_assoc(db_query('SELECT * FROM ' . TB_PREF . $this->getSelectedTable()
            . ' WHERE id = ' . $editId, 'Cannot load record'));
        if (!$rec) {
            return;
        }

        $users = $this->getUsers();
        $teams = $this->getTeams();

        echo '<br>';
        start_form(false, '', $this->formAction());
        start_table(TABLESTYLE2);
        label_row($this->localise('Record ID'), (int) $rec['id']);

        echo '<tr><td class="label">' . $this->localise('Ownership Level') . '</td><td><select name="ownership_level">';
        foreach (array('OWN', 'MANAGED', 'SHARED') as $lvl) {
            $sel = (($rec['ownership_level'] ?? 'OWN') === $lvl) ? ' selected="selected"' : '';
            echo '<option value="' . $lvl . '"' . $sel . '>' . $lvl . '</option>';
        }
        echo '</select></td></tr>';

        echo '<tr><td class="label">' . $this->localise('Owner (Person)') . '</td><td><select name="owned_by_person_id">';
        echo '<option value="0">' . $this->localise('None') . '</option>';
        foreach ($users as $uid => $uname) {
            $sel = ((int) ($rec['owned_by_person_id'] ?? 0) === $uid) ? ' selected="selected"' : '';
            echo '<option value="' . $uid . '"' . $sel . '>' . htmlspecialchars($uname, ENT_QUOTES) . '</option>';
        }
        echo '</select></td></tr>';

        echo '<tr><td class="label">' . $this->localise('Owner (Team)') . '</td><td><select name="owned_by_team_id">';
        echo '<option value="0">' . $this->localise('None') . '</option>';
        foreach ($teams as $tid => $tname) {
            $sel = ((int) ($rec['owned_by_team_id'] ?? 0) === (int) $tid) ? ' selected="selected"' : '';
            echo '<option value="' . (int) $tid . '"' . $sel . '>' . htmlspecialchars($tname, ENT_QUOTES) . '</option>';
        }
        echo '</select></td></tr>';

        end_table(1);
        echo '<input type="hidden" name="save_ownership" value="1">';
        echo '<input type="hidden" name="record_id" value="' . $editId . '">';
        echo '<input type="hidden" name="module" value="' . htmlspecialchars($this->getSelectedModule(), ENT_QUOTES) . '">';
        submit_center('save_ownership', $this->localise('Save Ownership'));
        end_form();
    }

    /** @return string Selected module key. */
    private function getSelectedModule(): string
    {
        $module = isset($_GET['module']) ? (string) $_GET['module']
            : (isset($_POST['module']) ? (string) $_POST['module'] : 'customer');
        return isset(self::OWNERSHIP_TABLES[$module]) ? $module : 'customer';
    }

    /** @return string Bare table name for the selected module. */
    private function getSelectedTable(): string
    {
        return self::OWNERSHIP_TABLES[$this->getSelectedModule()]['table'];
    }

    /** @param string $table Bare table name. @return bool */
    private function tableExists(string $table): bool
    {
        $res = db_query("SHOW TABLES LIKE '" . TB_PREF . $table . "'", 'Cannot check CRM table');
        return (bool) db_fetch_row($res);
    }

    /** @param string $table Bare table name. @return bool */
    private function hasOwnershipColumns(string $table): bool
    {
        $res = db_query('SHOW COLUMNS FROM ' . TB_PREF . $table . " LIKE 'ownership_level'", 'Cannot check ownership columns');
        return (bool) db_fetch_row($res);
    }

    /** @return array<int, string> FA user id => label. */
    private function getUsers(): array
    {
        $users = array();
        $res = db_query('SELECT id, user_id, real_name FROM ' . TB_PREF . 'users ORDER BY user_id', 'Cannot read users');
        while ($row = db_fetch_assoc($res)) {
            $users[(int) $row['id']] = $row['user_id'] . ' (' . $row['real_name'] . ')';
        }
        return $users;
    }

    /** @return array<int, string> RBAC team id => display name. */
    private function getTeams(): array
    {
        $teams = array();
        if (!$this->tableExists('rbac_teams')) {
            return $teams;
        }
        $res = db_query('SELECT id, display_name FROM ' . TB_PREF . 'rbac_teams ORDER BY display_name', 'Cannot read teams');
        while ($row = db_fetch_assoc($res)) {
            $teams[(int) $row['id']] = $row['display_name'];
        }
        return $teams;
    }

    /**
     * Emit the ksf_log hook for ownership changes.
     *
     * @param string               $module
     * @param int                  $recordId
     * @param array<string, mixed> $data
     * @return void
     *
     * @since 1.0.0
     */
    private function logOwnershipChange(string $module, int $recordId, array $data): void
    {
        if (!function_exists('hook_invoke_all')) {
            return;
        }
        $payload = array(
            'module'  => 'ksf_FA_CRM',
            'level'   => 'info',
            'message' => 'RBAC ownership updated',
            'context' => array(
                'module'             => $module,
                'record_id'          => $recordId,
                'ownership_level'    => $data['ownership_level'],
                'owned_by_person_id' => $data['owned_by_person_id'],
                'owned_by_team_id'   => $data['owned_by_team_id'],
            ),
        );
        hook_invoke_all('ksf_log', $payload);
    }
}
