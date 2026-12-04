<?php

require 'client.inc.php';
require_once INCLUDE_DIR.'class.emailchange.php';

header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store');

$errors = array();
$done = false;
$requested = false;
$confirming = isset($_GET['user'], $_GET['token'])
    || isset($_POST['user'], $_POST['token']);
$userId = isset($_POST['user']) ? $_POST['user']
    : (isset($_GET['user']) ? $_GET['user'] : null);
$token = isset($_POST['token']) ? $_POST['token']
    : (isset($_GET['token']) ? $_GET['token'] : null);

if ($_POST) {
    if (isset($_POST['do']) && $_POST['do'] === 'confirm' && $confirming)
        $done = ClientEmailChange::confirm($userId, $token, $errors);
    elseif (isset($_POST['do']) && $_POST['do'] === 'request'
            && $thisclient && !$thisclient->isGuest())
        $requested = ClientEmailChange::request($thisclient,
            $_POST['email'], $_POST['password'], $errors);
    else
        $errors['err'] = __('Access denied');
}

require(CLIENTINC_DIR.'header.inc.php');
require(CLIENTINC_DIR.'email-change.inc.php');
require(CLIENTINC_DIR.'footer.inc.php');
