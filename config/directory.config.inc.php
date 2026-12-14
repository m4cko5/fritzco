<?php
/*
 * @author Till Steinbach <till.steinbach@gmx.de>
 * @modified Christian Bartsch <cb AT dreinulldrei DOT de>
 * @copyright (c) Till Steinbach
 * @license GPL v2
 */

function fritzco_env($name, $default)
{
    $value = getenv($name);
    return $value === false ? $default : $value;
}

function fritzco_env_bool($name, $default)
{
    return filter_var(fritzco_env($name, $default ? 'true' : 'false'), FILTER_VALIDATE_BOOLEAN);
}

$fritzbox_ip = preg_replace(
    '#^https?://#',
    '',
    rtrim(fritzco_env('FRITZBOX_URL', 'fritz.box'), '/')
);
$fritzbox_user_env = getenv('FRITZBOX_USER');
if ($fritzbox_user_env !== false && $fritzbox_user_env !== '') {
    $fritzbox_user = $fritzbox_user_env;
}
$fritzbox_password = fritzco_env('FRITZBOX_PASSWORD', 'yourpassword');

$telefonbuch = (int) fritzco_env('FRITZBOX_PHONEBOOK', 0);

$show_MissedCalls   = fritzco_env_bool('FRITZCO_SHOW_MISSED_CALLS', true);
$show_ReceivedCalls = fritzco_env_bool('FRITZCO_SHOW_RECEIVED_CALLS', true);
$show_PlacedCalls   = fritzco_env_bool('FRITZCO_SHOW_PLACED_CALLS', true);
$show_BookSelection = fritzco_env_bool('FRITZCO_SHOW_BOOK_SELECTION', false);
$show_QuickDial     = fritzco_env_bool('FRITZCO_SHOW_QUICK_DIAL', true);
$runon_Fritzbox     = fritzco_env_bool('FRITZCO_RUN_ON_FRITZBOX', false);

define('QUICKDIAL_URL', fritzco_env('FRITZCO_QUICKDIAL_URL', 'http://192.168.178.33/cisco/quickdial.php'));
define('QUICKDIAL_NAME', fritzco_env('FRITZCO_QUICKDIAL_NAME', 'Kurzwahlen'));
define('FRITZBOX_LOCAL_PATH', fritzco_env('FRITZCO_LOCAL_PATH', '/var/media/ftp/###STICKNAME###/###PATH###/0.xml'));
