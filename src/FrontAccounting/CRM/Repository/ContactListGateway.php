<?php

declare(strict_types=1);

namespace ksfraser\FrontAccounting\CRM\Repository;

/**
 * SRP gateway for native FA person table lookups.
 *
 * Encapsulates all raw SQL against FA core's 0_crm_persons table used by
 * ContactOptionsService. Query construction is split from execution:
 * `sqlListContacts()` returns the SQL string, `listContacts()` executes it
 * via FA's native `db_*` calls through `FaRepositoryTrait`.
 *
 * This follows the same discipline as `ContactsRepository` and
 * `NotesRepository`: SQL building and SQL execution live in separate methods
 * so the SQL can be asserted in unit tests without a database.
 *
 * @package ksfraser\FrontAccounting\CRM\Repository
 * @since   1.1.0
 */
final class ContactListGateway
{
    use FaRepositoryTrait;

    /**
     * Build SELECT id, name, name2, email FROM 0_crm_persons.
     *
     * @param bool $activeOnly Skip inactive persons when true
     * @return string SQL statement
     * @since  1.1.0
     */
    public function sqlListContacts(bool $activeOnly): string
    {
        $sql = 'SELECT id, name, name2, email FROM ' . TB_PREF . 'crm_persons';

        if ($activeOnly) {
            $sql .= ' WHERE inactive = 0';
        }

        $sql .= ' ORDER BY name';

        return $sql;
    }

    /**
     * Execute sqlListContacts() and return person rows.
     *
     * @param bool $activeOnly Skip inactive persons when true
     * @return array<int, array> Person rows with id, name, name2, email keys
     * @since  1.1.0
     */
    public function listContacts(bool $activeOnly): array
    {
        if (!function_exists('db_query') || !defined('TB_PREF') || !function_exists('db_fetch_assoc')) {
            return array();
        }

        $result = $this->dbQuery($this->sqlListContacts($activeOnly));
        if ($result === false) {
            return array();
        }

        $rows = array();
        while (($row = db_fetch_assoc($result)) !== false && $row !== null) {
            $rows[] = $row;
        }

        return $rows;
    }
}
