<?php

declare(strict_types=1);

/**
 * CLI entry point for CRM quote expiry (BR-CRM-03).
 *
 * Marks accepted quotes whose valid_until has passed as "expired".
 * Intended to be run from cron, e.g.:
 *
 *   * * * * * php /var/www/html/modules/ksf_FA_CRM/tools/expire_quotes.php >> /var/log/ksf_quote_expiry.log 2>&1
 *
 * Boots FA's DB connection directly (config_db.php + mysqli).
 *
 * PHP 7.3 compatible.
 *
 * @package ksf_FA_CRM
 * @since   1.0.0
 */

$path_to_root = dirname(__DIR__, 3);
if (!is_file($path_to_root . '/config_db.php')) {
    fwrite(STDERR, "FA config_db.php not found at $path_to_root\n");
    exit(2);
}

require_once $path_to_root . '/config_db.php';

if (!isset($db_connections[0])) {
    fwrite(STDERR, "BOOT FAIL: no db_connections\n");
    exit(2);
}

$connInfo = $db_connections[0];
$db = new mysqli(
    $connInfo['host'],
    $connInfo['dbuser'],
    $connInfo['dbpassword'],
    $connInfo['dbname'],
    $connInfo['port'] ?? 3306
);
if ($db->connect_errno) {
    fwrite(STDERR, "CONNECT FAIL: " . $db->connect_error . "\n");
    exit(2);
}
$db->query("SET sql_mode = ''");

if (!defined('TB_PREF')) {
    define('TB_PREF', $connInfo['tbpref'] ?? '0_');
}

function db_query($sql, $err_msg = null)
{
    global $db;
    $result = $db->query($sql);
    if ($result === false && $err_msg !== null) {
        fwrite(STDERR, "DB ERROR: $err_msg [" . $db->error . "] [$sql]\n");
    }
    return $result;
}

function db_escape($value)
{
    global $db;
    if ($value === null) {
        return 'NULL';
    }
    return "'" . $db->real_escape_string((string) $value) . "'";
}

$today = date('Y-m-d');

$sql = "UPDATE " . TB_PREF . "ksf_crm_quotes
    SET status = 'expired'
    WHERE status = 'accepted'
      AND valid_until IS NOT NULL
      AND valid_until <> ''
      AND valid_until < '" . db_escape($today) . "'
      AND converted = 0";

$result = db_query($sql, 'Cannot expire quotes');
$expired = $result ? $db->affected_rows : 0;

fwrite(STDOUT, sprintf("%s expired_quotes=%d\n", $today, (int) $expired));
exit(0);
