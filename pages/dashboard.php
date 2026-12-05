<?php
/**
 * CRM Dashboard
 *
 * Main landing page for the CRM module.
 *
 * @package ksf_FA_CRM
 * @since   1.0.0
 */

$path_to_root = "../../..";

include_once($path_to_root . "/includes/session.inc");
add_access_extensions();
include_once($path_to_root . "/includes/ui.inc");
include_once($path_to_root . "/modules/ksf_FA_CRM/includes/crm_db.inc");
include_once($path_to_root . "/modules/ksf_FA_CRM/includes/crm_ui.inc");

require_once __DIR__ . '/../vendor/autoload.php';

page(_("CRM Dashboard"));

$controller = new \ksfraser\FrontAccounting\CRM\Controller\DashboardTabController();
$controller->run();

end_page();
