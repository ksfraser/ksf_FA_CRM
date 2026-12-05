<?php
/**
 * CRM Tags
 *
 * Tag management: summary table + entry form.
 *
 * @package ksf_FA_CRM
 * @since   1.0.0
 */

$path_to_root = "../../..";

include_once($path_to_root . "/includes/session.inc");
add_access_extensions();
include_once($path_to_root . "/includes/ui.inc");
include_once($path_to_root . "/admin/db/tags_db.inc");
include_once($path_to_root . "/modules/ksf_FA_CRM/includes/crm_tags.inc");

require_once __DIR__ . '/../vendor/autoload.php';

page(_("CRM Tags"));

$controller = new \ksfraser\FrontAccounting\CRM\Controller\TagsTabController();
$controller->run();

end_page();
