<?php
/*********************************************************************
    offline.php

    Offline page...modify to fit your needs.

    Peter Rotich <peter@osticket.com>
    Copyright (c)  2006-2013 osTicket
    http://www.osticket.com

    Released under the GNU General Public License WITHOUT ANY WARRANTY.
    See LICENSE.TXT for details.

    vim: expandtab sw=4 ts=4 sts=4:
**********************************************************************/
require_once('client.inc.php');
if(is_object($ost) && $ost->isSystemOnline()) {
    @header('Location: index.php'); //Redirect if the system is online.
    // No include('index.php') here: it would include client.inc.php a
    // second time (constants already defined)
    exit;
}
$nav=null;
require(CLIENTINC_DIR.'header.inc.php');
require(CLIENTINC_DIR.'offline.inc.php');
require(CLIENTINC_DIR.'footer.inc.php');

