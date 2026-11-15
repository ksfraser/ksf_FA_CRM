<?php

declare(strict_types=1);

namespace ksfraser\FrontAccounting\CRM\Service;

use ksfraser\FrontAccounting\Common\ContactResolver\ContactListGateway;

/**
 * Read-only listing of native FA contacts, for other modules' dropdowns.
 *
 * A contact is a row in FA core's crm_persons. HRM employees and other
 * extension contact types are the same person with extra tables keyed on
 * person_id, so one query covers customer contacts and staff alike — which is
 * why this deliberately does not read the legacy flat ksf_crm_contacts table.
 *
 * @BABOK Related: FR-NT-001-002
 * @since   1.1.0
 */
class ContactOptionsService
{
    /** @var ContactListGateway Gateway for native FA person table lookups */
    private $contacts;

    public function __construct(?ContactListGateway $contacts = null)
    {
        $this->contacts = $contacts ?? new ContactListGateway();
    }
    /**
     * Contacts as id => display label.
     *
     * @param bool     $activeOnly Skip inactive persons
     * @param string   $blankLabel Leading blank option label; '' for none
     * @param string   $format    Label template using {id}, {name}, {email}
     * @param int|null $selectedId Mark this person selected
     * @return array<int, array{value:string,label:string,selected:bool}>
     * @since 1.1.0
     */
    public function getHtmlOptions(
        bool $activeOnly = true,
        string $blankLabel = '',
        string $format = '{name} {name2}',
        ?int $selectedId = null
    ): array {
        $options = array();

        if ($blankLabel !== '') {
            $options[] = array('value' => '', 'label' => $blankLabel, 'selected' => false);
        }

        foreach ($this->listContacts($activeOnly) as $contact) {
            $options[] = array(
                'value' => (string) $contact['id'],
                'label' => $this->formatLabel($contact, $format),
                'selected' => $selectedId !== null && (int) $contact['id'] === $selectedId,
            );
        }

        return $options;
    }

    /**
     * Contacts as a flat value => label map.
     *
     * @param bool $activeOnly Skip inactive persons
     * @return array<string, string>
     * @since 1.1.0
     */
    public function getOptionMap(bool $activeOnly = true): array
    {
        $map = array();

        foreach ($this->listContacts($activeOnly) as $contact) {
            $map[(string) $contact['id']] = $this->formatLabel($contact, '{name} {name2}');
        }

        return $map;
    }

    /**
     * Number of contacts offered.
     *
     * @param bool $activeOnly Skip inactive persons
     * @return int
     * @since 1.1.0
     */
    public function count(bool $activeOnly = true): int
    {
        return count($this->listContacts($activeOnly));
    }

    /**
     * Read the person rows this service is willing to offer.
     *
     * @param bool $activeOnly Skip inactive persons
     * @return array[]
     * @since 1.1.0
     */
    private function listContacts(bool $activeOnly): array
    {
        return $this->contacts->listContacts($activeOnly);
    }

    /**
     * @param array  $contact Person row
     * @param string $format  Label template
     * @return string
     * @since 1.1.0
     */
    private function formatLabel(array $contact, string $format): string
    {
        return str_replace(
            array('{id}', '{name}', '{name2}', '{email}'),
            array(
                (string) $contact['id'],
                (string) $contact['name'],
                (string) ($contact['name2'] ?? ''),
                (string) ($contact['email'] ?? ''),
            ),
            $format
        );
    }

    // ─── Hook responders ────────────────────────────────────────────────

    /**
     * Broadcast seam: value => label map of native persons.
     *
     * @param array      $data Modified by reference; 'options' is populated
     * @param array|null $opts active_only
     * @return array
     * @since 1.1.0
     */
    public function hookGetContactOptions(array &$data, $opts = null): array
    {
        $activeOnly = $opts['active_only'] ?? ($data['active_only'] ?? true);

        return $data['options'] = $this->getOptionMap((bool) $activeOnly);
    }

    /**
     * Broadcast seam: option records with selection state.
     *
     * @param array      $data Modified by reference; 'options' is populated
     * @param array|null $opts active_only, blank_label, format, selected_id
     * @return array
     * @since 1.1.0
     */
    public function hookGetContactOptionsHtmlOptions(array &$data, $opts = null): array
    {
        return $data['options'] = $this->getHtmlOptions(
            (bool) ($opts['active_only'] ?? ($data['active_only'] ?? true)),
            (string) ($opts['blank_label'] ?? ($data['blank_label'] ?? '')),
            (string) ($opts['format'] ?? ($data['format'] ?? '{name} {name2}')),
            isset($data['selected_id']) ? (int) $data['selected_id'] : null
        );
    }
}