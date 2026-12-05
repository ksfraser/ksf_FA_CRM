<?php
/**
 * Sales Territories Management
 *
 * Territory management: summary table + entry form.
 *
 * @package ksf_FA_CRM
 * @since   1.0.0
 */

$path_to_root = "../../..";

include_once($path_to_root . "/includes/session.inc");
add_access_extensions();
include_once($path_to_root . "/includes/ui.inc");
include_once($path_to_root . "/modules/ksf_FA_CRM/includes/crm_db.inc");

require_once __DIR__ . '/../vendor/autoload.php';

page(_("Sales Territories"));

$controller = new \ksfraser\FrontAccounting\CRM\Controller\TerritoriesTabController();
$controller->run();

end_page();
