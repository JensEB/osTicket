<?php
/*********************************************************************
    view.php

    Ticket View.

    Peter Rotich <peter@osticket.com>
    Copyright (c)  2006-2010 osTicket
    http://www.osticket.com

    Released under the GNU General Public License WITHOUT ANY WARRANTY.
    See LICENSE.TXT for details.

    vim: expandtab sw=4 ts=4 sts=4:
    $Id: $
**********************************************************************/
require_once('client.inc.php');

$errors = array();
// Check if the client is already signed in. Don't corrupt their session!
if (($_GET['auth'] ?? null)
        && $thisclient
/* Anpassung Anfang: make authtoken  URL safe
        && ($u = TicketUser::lookupByToken($_GET['auth']))
*/
        // double check - some Browser decode the auth, some Browser not
        && ($u = TicketUser::lookupByToken($_GET['auth']) ?: TicketUser::lookupByToken(urldecode($_GET['auth'])) )
// Anpassung Ende: make authtoken  URL safe
        && ($u->getUserId() == $thisclient->getId())
) {
    // Switch auth keys ? (Otherwise the user can never use links for two
    // different tickets)
    if (($bk = $thisclient->getAuthBackend()) instanceof AuthTokenAuthentication) {
        $bk->setAuthKey($u, $bk);
    }
    Http::redirect('tickets.php?id='.$u->getTicketId());
}
// Try autologin the user
// Authenticated user can be of type ticket owner or collaborator
elseif (isset($_GET['auth']) || isset($_GET['t'])) {
    // TODO: Consider receiving an AccessDenied object
    $user =  UserAuthenticationBackend::processSignOn($errors, false);
// Anpassung Anfang: make authtoken  URL safe
    // double check - some Browser decode the auth, some Browser not
    if(!$user) {
        $_GET['auth'] = urldecode($_GET['auth']);
        $user =  UserAuthenticationBackend::processSignOn($errors, false);
    }
// Anpassung Ende: make authtoken  URL safe
}

if (@$user && is_object($user) && $user->getTicketId())
    Http::redirect('tickets.php?id='.$user->getTicketId());
elseif ($thisclient && isset($_GET['id']) && is_numeric($_GET['t']))
    Http::redirect('tickets.php?id='.$_GET['id']);

$nav = new UserNav();
$nav->setActiveNav('status');

$inc = 'accesslink.inc.php';
require CLIENTINC_DIR.'header.inc.php';
require CLIENTINC_DIR.$inc;
require CLIENTINC_DIR.'footer.inc.php';
?>
