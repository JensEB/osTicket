<?php

require_once('client.inc.php');
if(!defined('INCLUDE_DIR')) die('Fatal Error');
// CLIENTINC_DIR / OSTCLIENTINC are already defined (bootstrap.php, client.inc.php)
if (!defined('CLIENTINC_DIR'))
    define('CLIENTINC_DIR',INCLUDE_DIR.'client/');
if (!defined('OSTCLIENTINC'))
    define('OSTCLIENTINC',TRUE); //make includes happy

require_once(INCLUDE_DIR.'class.client.php');

$inc = 'pwreset.request.php';
if($_POST) {
    if (!$ost->checkCSRFToken()) {
        Http::response(400, __('Valid CSRF Token Required'));
        exit;
    }
    switch ($_POST['do']) {
        case 'sendmail':
            $start = microtime(true);
            $userid = (string) $_POST['userid'];
            if (Validator::is_userid($userid)
                    && ($acct=ClientAccount::lookupByUsername($userid))) {
                if (!$acct->isPasswdResetEnabled()) {
                    $banner = __('Password reset is not enabled for your account. Contact your administrator');
                }
                elseif (!$acct->hasPassword()
                        || (($bk=$acct->backend) && ($bk !== 'client')))
                    $banner = __('Unable to reset password. Contact your administrator');
                elseif ($acct->sendResetEmail()) {
                    $inc = 'pwreset.sent.php';
                }
                else
                    $banner = __('Unable to send reset email.')
                        .' '.__('Internal error occurred');
            }
            else
                $inc = 'pwreset.sent.php';

            $min = 1.4;
            $jitter = random_int(0, 250) / 1000;
            $target = $min + $jitter;

            $elapsed = microtime(true) - $start;
            if ($elapsed < $target)
                usleep((int)(($target - $elapsed) * 1_000_000));

            break;
        case 'reset':
            $inc = 'pwreset.login.php';
            $errors = array();
            if ($client = UserAuthenticationBackend::processSignOn($errors)) {
                Http::redirect('index.php');
            }
            elseif (isset($errors['msg'])) {
                $banner = $errors['msg'];
            }
// Anpassung Anfang: Passwort zurücksetzen - Grund der Ablehnung anzeigen
            // processSignOn() schreibt den Grund in $errors['err'] (z. B.
            // gesperrtes oder nicht bestätigtes Konto), bisher blieb er
            // stumm. Den allgemeinen Rückfall "Unknown user" (ungültiger Link
            // bzw. Benutzer) wie auf der Agentenseite als "Invalid reset
            // token" anzeigen: Er soll nicht nach fehlendem Konto klingen.
            elseif (isset($errors['err'])) {
                $banner = ($errors['err'] === __('Unknown user'))
                    ? __('Invalid reset token') : $errors['err'];
            }
// Anpassung Ende: Passwort zurücksetzen - Grund der Ablehnung anzeigen
            break;
    }
}
elseif (($_GET['token'] ?? null)) {
    $banner = __('Re-enter your username or email');
    $inc = 'pwreset.login.php';
    $_config = new Config('pwreset');
    if (!($ts = $_config->lastModified($_GET['token']))
// Anpassung Anfang: token expiry in GMT (Misc::db2gmtime) - links expired immediately on DB servers west of UTC (osTicket 1.18.5)
// || ($ost->getConfig()->getPwResetWindow() < (time() - strtotime($ts))))
            || ($ost->getConfig()->getPwResetWindow() < (time() - Misc::db2gmtime($ts))))
// Anpassung Ende: token expiry in GMT (Misc::db2gmtime)
        Http::redirect('index.php');
    if (($id = $_config->get($_GET['token']))
            && ($acct = ClientAccount::lookup(array('user_id'=>substr($id,1))))) {
        if (!$acct->isConfirmed()) {
            $inc = 'register.confirmed.inc.php';
            $acct->confirm();
            // FIXME: The account has to be uncached in order for the lookup
            // in the ::processSignOn to detect the confirmation
            ModelInstanceManager::uncache($acct);
            // Log the user in
            if ($client = UserAuthenticationBackend::processSignOn($errors)) {
                if ($acct->hasPassword() && !$acct->get('backend')) {
                    $acct->cancelResetTokens();
                }
                // No password setup yet -- force one to be created
                else {
                    $_SESSION['_client']['reset-token'] = $_GET['token'];
                    $acct->forcePasswdReset();
                }
                Http::redirect('account.php?confirmed');
            }
        }
    }
    elseif ($id && ($user = User::lookup($id)))
        $inc = 'pwreset.create.php';
    else
        Http::redirect('index.php');
}
else {
    $banner = __('Enter your username or email address below');
}

$nav = new UserNav();
$nav->setActiveNav('status');
require CLIENTINC_DIR.'header.inc.php';
require CLIENTINC_DIR.$inc;
require CLIENTINC_DIR.'footer.inc.php';
?>
