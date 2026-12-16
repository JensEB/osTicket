<?php
/*********************************************************************
    open.php

    New tickets handle.

    Peter Rotich <peter@osticket.com>
    Copyright (c)  2006-2013 osTicket
    http://www.osticket.com

    Released under the GNU General Public License WITHOUT ANY WARRANTY.
    See LICENSE.TXT for details.

    vim: expandtab sw=4 ts=4 sts=4:
**********************************************************************/
require('client.inc.php');
define('SOURCE','Web'); //Ticket source.
$ticket = null;
$errors=array();
if ($_POST) {
    // If login is required and there is no user or if guest user then
    // banish to the shadow realm
    if ($cfg->isClientLoginRequired()
            && (!$thisclient || $thisclient->isGuest()))
        require_once 'secure.inc.php';

    $vars = $_POST;
    unset($vars['uid']);
    $vars['deptId']=$vars['emailId']=0; //Just Making sure we don't accept crap...only topicId is expected.
    if ($thisclient) {
        $vars['uid']=$thisclient->getId();
    } elseif($cfg->isCaptchaEnabled()) {
        if(!$_POST['captcha'])
            $errors['captcha']=__('Enter text shown on the image');
        elseif(strcmp($_SESSION['captcha'], md5(strtoupper($_POST['captcha']))))
            $errors['captcha']=sprintf('%s - %s', __('Invalid'), __('Please try again!'));
    }

    $tform = TicketForm::objects()->one()->getForm($vars);
    $messageField = $tform->getField('message');
    $attachments = $messageField->getWidget()->getAttachments();
    if (!$errors) {
        $vars['message'] = $messageField->getClean();
        if ($messageField->isAttachmentsEnabled())
            $vars['files'] = $attachments->getFiles();
    }

// Anpassung Anfang: Honeypot
    $hpName  = AntiSpam_Honeypot::getHpInputName();
    if(  !($thisclient && $thisclient->getId() && $thisclient->isValid()) // ignore Honeypot, if client is logged in
       && ($vars[$hpName]??0) && strlen(trim($vars[$hpName]))
      ) {
        $errors['err']=__('Ticket denied by bot detection!');
        $ost->logWarning(__('bot detection'),__('Ticket denied by bot detection! (Honeypot)'), false);
        // maybe a bot, display him a 404 Page
        Http::response(404);
    }
// Anpassung Ende: Honeypot
// Anpassung Anfang: spam protection by time
    if(   !($thisclient && $thisclient->getId() && $thisclient->isValid()) // ignore time control, if client is logged in
       && AntiSpam_ByTime::isAvailable()
       && ($check = AntiSpam_ByTime::checkTimeHash($_POST['thash']??'')) !== true
      ) {
        $errors['err']=$check;
        $ost->logWarning(__('bot detection'),__('Ticket denied by bot detection! (form filling time checked)').' - '.$check, false);
        // maybe a bot, display him a 404 Page
        Http::response(404);
        exit;
    }
// Anpassung Ende: spam protection by time
    // Keep the draft through ticket creation so its inline images can be
    // checked against the files this client actually uploaded.
    $ticket = Ticket::create($vars, $errors, SOURCE);
    // If there are validation errors, submitted content is shown again.
// Anpassung Anfang: Kundenportal - eingefügte Bilder nach einem Feldfehler behalten
/* Keep the draft on validation errors - its inline images are only allowed
 * while the draft exists (otherwise the image is shown as "cid:" and dropped
 * when the corrected form is submitted).
    Draft::deleteForNamespace('ticket.client.'.substr(session_id(), -12));
    if($ticket){
*/
    if($ticket){
        Draft::deleteForNamespace('ticket.client.'.substr(session_id(), -12));
// Anpassung Ende: Kundenportal - eingefügte Bilder nach einem Feldfehler behalten
        $msg=__('Support ticket request created');
        // Drop session-backed form data
        unset($_SESSION[':form-data']);
        //Logged in...simply view the newly created ticket.
        if ($thisclient && $thisclient->isValid()) {
            // Regenerate session id
            $thisclient->regenerateSession();
            @header('Location: tickets.php?id='.$ticket->getId());
        } else
            $ost->getCSRF()->rotate();
    }else{
        $errors['err'] = ($errors['err'] ?? null) ?: sprintf('%s %s',
            __('Unable to create a ticket.'),
            __('Correct any errors below and try again.'));
    }
}

//page
$nav->setActiveNav('new');
if ($cfg->isClientLoginRequired()) {
    if ($cfg->getClientRegistrationMode() == 'disabled') {
        Http::redirect('view.php');
    }
    elseif (!$thisclient) {
        require_once 'secure.inc.php';
    }
    elseif ($thisclient->isGuest()) {
        require_once 'login.php';
        exit();
    }
}

require(CLIENTINC_DIR.'header.inc.php');
if ($ticket
    && (
        (($topic = $ticket->getTopic()) && ($page = $topic->getPage()))
        || ($page = $cfg->getThankYouPage())
    )
) {
    // Thank the user and promise speedy resolution!
/* Anpassung Anfang: move page to client template folder
    echo Format::viewableImages(
        $ticket->replaceVars(
            $page->getLocalBody()
        ),
        ['type' => 'P']
    );
*/
    require(CLIENTINC_DIR.'open-thankyou.inc.php');
// Anpassung Ende: move page to client template folder
}
else {
    require(CLIENTINC_DIR.'open.inc.php');
}
require(CLIENTINC_DIR.'footer.inc.php');
?>
