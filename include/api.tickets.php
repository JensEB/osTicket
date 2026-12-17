<?php

include_once INCLUDE_DIR.'class.api.php';
include_once INCLUDE_DIR.'class.ticket.php';

class TicketApiController extends ApiController {

    # Supported arguments -- anything else is an error. These items will be
    # inspected _after_ the fixup() method of the ApiXxxDataParser classes
    # so that all supported input formats should be supported
    function getRequestStructure($format, $data=null) {
        $supported = array(
            "alert", "autorespond", "source", "topicId",
            "attachments" => array("*" =>
                array("name", "type", "data", "encoding", "size")
            ),
            "message", "ip", "priorityId",
            "system_emails" => array(
                "*" => "*"
            ),
            "thread_entry_recipients" => array (
                "*" => array("to", "cc")
            )
        );
        # Fetch dynamic form field names for the given help topic and add
        # the names to the supported request structure
        if (isset($data['topicId'])
                && ($topic = Topic::lookup($data['topicId']))
                && ($forms = $topic->getForms())) {
            foreach ($forms as $form)
                foreach ($form->getDynamicFields() as $field)
                    $supported[] = $field->get('name');
        }

        # Ticket form fields
        # TODO: Support userId for existing user
        if(($form = TicketForm::getInstance()))
            foreach ($form->getFields() as $field)
                $supported[] = $field->get('name');

        # User form fields
        if(($form = UserForm::getInstance()))
            foreach ($form->getFields() as $field)
                $supported[] = $field->get('name');

        switch ($format) {
            case 'email':
                $supported = array_merge($supported, [
                    'header', 'mid', 'emailId', 'to-email-id', 'ticketId', 'reply-to',
                    'reply-to-name', 'in-reply-to', 'references', 'thread-type', 'system_emails',
                    'mailflags' => ['bounce', 'auto-reply', 'spam', 'viral'],
                    'recipients' => ['*' => ['name', 'email', 'source']]
                ]);
                $supported['attachments']['*'][] = 'cid';
                break;
            case 'json':
            case 'xml':
                $supported = array_merge($supported, [
                    'duedate', 'slaId', 'staffId'
                ]);
                break;
        }

        return $supported;
    }

    /*
     Validate data - overwrites parent's validator for additional validations.
    */
    function validate(&$data, $format, $strict=true) {
        global $ost;

        //Call parent to Validate the structure
        if(!parent::validate($data, $format, $strict) && $strict)
            $this->exerr(400, __('Unexpected or invalid data received'));

        // Use the settings on the thread entry on the ticket details
        // form to validate the attachments in the email
        $tform = TicketForm::objects()->one()->getForm();
        $messageField = $tform->getField('message');
        $fileField = $messageField->getWidget()->getAttachments();

        // Nuke attachments IF API files are not allowed.
        if (!$messageField->isAttachmentsEnabled())
            $data['attachments'] = array();

        //Validate attachments: Do error checking... soft fail - set the error and pass on the request.
        if (isset($data['attachments']) && is_array($data['attachments'])) {
            foreach($data['attachments'] as &$file) {
                // API clients supply content, not internal storage metadata or
                // callbacks. Preserve server-created email attachment callbacks.
                if (in_array(strtolower($format), array('xml', 'json')))
                    $file = array_intersect_key($file, array_flip(array(
                        'name', 'type', 'data', 'encoding'
                    )));

                if (($file['encoding'] ?? null) && !strcasecmp($file['encoding'], 'base64')) {
                    if(!($file['data'] = base64_decode($file['data'], true)))
                        $file['error'] = sprintf(__('%s: Poorly encoded base64 data'),
                            Format::htmlchars($file['name']));
                }
                // Validate and save immediately
                try {
                    $F = $fileField->uploadAttachment($file);
                    $file['id'] = $F->getId();
                }
                catch (FileUploadError $ex) {
                    $name = $file['name'];
                    $file = array();
                    $file['error'] = Format::htmlchars($name) . ': ' . $ex->getMessage();
                }
            }
            unset($file);
        }

        return true;
    }


    function create($format) {

        if (!($key=$this->requireApiKey()) || !$key->canCreateTickets())
            return $this->exerr(401, __('API key not authorized'));

        $ticket = null;
        if (!strcasecmp($format, 'email')) {
            // Process remotely piped emails - could be a reply...etc.
            $ticket = $this->processEmailRequest();
        } else {
            // Get and Parse request body data for the format
            $ticket = $this->createTicket($this->getRequest($format));
        }



        if ($ticket)
            $this->response(201, $ticket->getNumber());
        else
            $this->exerr(500, _S("unknown error"));

    }

    /* private helper functions */

    function createTicket($data, $source = 'API') {

        # Pull off some meta-data
        $alert       = (bool) (isset($data['alert'])       ? $data['alert']       : true);
        $autorespond = (bool) (isset($data['autorespond']) ? $data['autorespond'] : true);

        // Assign default value to source if not defined, or defined as NULL
        $data['source'] ??= $source;

        // An API key can create a ticket, but cannot authorize posting a
        // staff canned reply or reuse an existing server-side file ID.
        if (!strcasecmp($source, 'API'))
            unset($data['cannedResponseId'], $data['files']);

        // Create the ticket with the data (attempt to anyway)
        $errors = array();
        if (($ticket = Ticket::create($data, $errors, $data['source'],
                        $autorespond, $alert)) &&  !$errors)
            return $ticket;

        // Ticket create failed Bigly - got errors?
        $title = null;
        // Got errors?
        if (count($errors)) {
            // Ticket denied? Say so loudly so it can standout from generic
            // validation errors
            if (isset($errors['errno']) && $errors['errno'] == 403) {
                $title = _S('Ticket denied');
                $error = sprintf("%s: %s\n\n%s",
                        $title, $data['email'], $errors['err']);
            } else {
                // unpack the errors
                $error = Format::array_implode("\n", "\n", $errors);
            }
        } else {
            // unknown reason - default
            $error = _S('unknown error');
        }

        $error = sprintf('%s :%s',
                _S('Unable to create new ticket'), $error);
        return $this->exerr(($errors['errno'] ?? null) ?: 500, $error, $title);
    }

    function processEmailRequest() {
        return $this->processEmail();
    }

    function processEmail($data=false, array $defaults = []) {

        try {
            if (!$data)
                $data = $this->getEmailRequest();
            elseif (!is_array($data))
                $data = $this->parseEmail($data);
        } catch (Exception $ex)  {
            throw new EmailParseError($ex->getMessage());
        }

        $data = array_merge($defaults, $data);
        // A matched reply returns before ticket-creation filters run. Apply
        // the sender banlist here so it covers both replies and new tickets.
        if (!empty($data['email']) && Banlist::isBanned($data['email'])) {
            $error = sprintf(_S('Email from banned address denied: %s'),
                $data['email']);
            if (!empty($data['mid'])) {
                $entry = new ThreadEntry();
                $entry->logEmailHeaders(0, $data['mid']);
            }
            if ($this->isCli()) {
                $this->onError(403, $error, _S('Ticket denied'), true);
                throw new TicketDenied($error);
            }
            return $this->exerr(403, $error);
        }

// Anpassung Anfang: Email loop detection before thread matching
        // Mail sent by this system (signed Message-ID of this help desk) was
        // fetched again, e.g. the system address and a user / alert address
        // share one mailbox. Since 1.18.5 the thread lookup requires a known
        // sender (Thread::getEmailSender()); a system address is none, so the
        // loop check in ThreadEntry::postEmail() was not reached anymore and a
        // new ticket with an empty body (quoted reply stripped) was created.
        if (!empty($data['mid'])
                && ($info = osTicket\Mail\Mailer::decodeMessageId($data['mid']))
                && !empty($info['loopback'])) {
            global $ost;
            if ($ost)
                $ost->log(LOG_ERR, _S('Email loop detected'), sprintf(
                _S('It appears as though %s is being used as a forwarded or fetched email account and is also being used as a user / system account. Please correct the loop or seek technical assistance.\n\n%s'),
                $data['email'], $data['header']),

                // This is quite intentional -- don't continue the loop
                false,
                // Force the message, even if logging is disabled
                true);
            // Reporting success so the email can be moved or deleted.
            if (!empty($info['threadId'])
                    && ($thread = Thread::lookup($info['threadId']))
                    && ($object = $thread->getObject()))
                return $object;
            return true;
        }
// Anpassung Ende: Email loop detection before thread matching

// Anpassung Anfang: Unzustellbarkeitsmeldungen (Bounces) am Ticket
        if (($ticket = $this->processBounce($data)))
            return $ticket;
        unset($data['bounce-info']);
// Anpassung Ende: Unzustellbarkeitsmeldungen (Bounces) am Ticket

        $seen = false;
        if (($entry = ThreadEntry::lookupByEmailHeaders($data, $seen))
            && ($message = $entry->postEmail($data))
        ) {
            if ($message instanceof ThreadEntry) {
                return $message->getThread()->getObject();
            }
            else if ($seen) {
                // Email has been processed previously
                return $entry->getThread()->getObject();
            }
        }

        // Allow continuation of thread without initial message or note
        elseif (($thread = Thread::lookupByEmailHeaders($data))
            && ($message = $thread->postEmail($data))
        ) {
            return $thread->getObject();
        }

        // All emails which do not appear to be part of an existing thread
        // will always create new "Tickets". All other objects will need to
        // be created via the web interface or the API
        try {
            return $this->createTicket($data, 'Email');
        } catch (TicketApiError $err) {
            // Check if the ticket was denied by a filter or banlist
            if ($err->isDenied() && $data['mid']) {
                // We need to log the Message-Id (mid) so we don't
                // process the same email again in subsequent fetches
                $entry = new ThreadEntry();
                $entry->logEmailHeaders(0, $data['mid']);
                // throw TicketDenied exception so the caller can handle it
                // accordingly
                throw new TicketDenied($err->getMessage());
            } else {
                // otherwise rethrow this bad baby as it is!
                throw $err;
            }
        }
    }

// Anpassung Anfang: Unzustellbarkeitsmeldungen (Bounces) am Ticket
    /**
     * Attach a non-delivery notice for an email of this help desk to its
     * ticket as an internal note.
     *
     * Since 1.18.5 an email continues a ticket only if the sender is the
     * owner, a collaborator or an agent with access (Thread::getEmailSender()).
     * Bounces come from MAILER-DAEMON, postmaster@ etc. and created new
     * tickets. They are matched here only by a Message-ID signed by this
     * help desk (Mailer::decodeMessageId()).
     *
     * Bounce of an email to the owner or a collaborator: note, ticket
     * becomes unanswered, is reopened (if allowed) and the agents get the
     * new message alert - like a reply of the user, which the user does not
     * see. Delay notices and bounces of emails to agents: note only (no
     * alert loop: alert -> bounce -> alert).
     *
     * Returns the ticket, or null to continue with the usual processing.
     */
    private function processBounce($data) {
        if (!is_array($info = $data['bounce-info'] ?? null)
                || empty($info['mids']))
            return null;

        $ticket = $mid_info = null;
        foreach ($info['mids'] as $mid) {
            $mid_info = osTicket\Mail\Mailer::decodeMessageId($mid);
            if (!$mid_info || empty($mid_info['loopback'])
                    || empty($mid_info['threadId'])
                    || !($thread = Thread::lookup($mid_info['threadId']))
                    || !(($object = $thread->getObject()) instanceof Ticket))
                continue;
            if (!empty($mid_info['entryId'])
                    && (!($entry = ThreadEntry::lookup($mid_info['entryId']))
                        || $entry->thread_id != $thread->getId()))
                continue;
            $ticket = $object;
            break;
        }
        if (!$ticket)
            return null;

        // Sender belongs to the ticket - usual processing
        if (Thread::getEmailSender($ticket->getThread(), $data['email'] ?? null))
            return null;

        // Email has been processed previously
        if (!empty($data['mid'])
                && ($entry = ThreadEntry::objects()
                    ->filter(array('email_info__mid' => $data['mid']))
                    ->first())
                && ($object = $entry->getThread()->getObject()))
            return $object;

        global $cfg;
        $failed = ($info['action'] === 'failed');
        // Title in the system language: email fetching and piping run with
        // en_US (_S() = __()), and _L() passes the locale as category
        $title = $failed ? 'Email undeliverable' : 'Email delivery delayed';
        if ($cfg && ($lang = $cfg->getPrimaryLanguage()))
            $title = TextDomain::lookup()
                ->getTranslation(LC_MESSAGES, $lang)->translate($title);
        if (!empty($info['recipients']))
            $title = mb_substr(sprintf('%s: %s', $title,
                implode(', ', $info['recipients'])), 0, 250);

        $vars = array(
            'title' => $title,
            'note' => $data['message'],
            'mid' => $data['mid'] ?? null,
            'header' => $data['header'] ?? null,
            'source' => 'Email',
            'origin' => 'Email',
        );
        if (!empty($data['attachments']))
            $vars['attachments'] = $data['attachments'];

        $poster = ($data['email'] ?? null) ?: (($data['name'] ?? null)
            ?: 'MAILER-DAEMON');
        $notify = $failed && ($mid_info['userClass'] ?? '') !== 'S';

        return $ticket->postBounceNotice($vars, $poster, $notify)
            ? $ticket : null;
    }
// Anpassung Ende: Unzustellbarkeitsmeldungen (Bounces) am Ticket
}

//Local email piping controller - no API key required!
class PipeApiController extends TicketApiController {

    // Overwrite grandparent's (ApiController) response method.
    function response($code, $resp) {

        // It's important to use postfix exit codes for local piping instead
        // of HTTP's so the piping script can process them accordingly
        switch($code) {
            case 201: //Success
                $exitcode = 0;
                break;
            case 400:
                $exitcode = 66;
                break;
            case 401: /* permission denied */
            case 403:
                $exitcode = 77;
                break;
            case 415:
            case 416:
            case 417:
            case 501:
                $exitcode = 65;
                break;
            case 503:
                $exitcode = 69;
                break;
            case 500: //Server error.
            default: //Temp (unknown) failure - retry
                $exitcode = 75;
        }
        //We're simply exiting - MTA will take care of the rest based on exit code!
        exit($exitcode);
    }

    static function process($sapi=null) {
        $pipe = new PipeApiController($sapi);
        try {
            $ticket = $pipe->processEmail();
        } catch (TicketDenied $ex) {
            // Already logged - tell the MTA "permission denied"
            return $pipe->response(403, $ex->getMessage());
// Anpassung Anfang: Pipe - Fehler beim Lesen/Anlegen ohne Fatal Error
        } catch (TicketApiError $ex) {
            // Ticket could not be created (e.g. no usable sender) - already
            // logged by ApiController::onError(). Exit with the code mapped
            // in response(), e.g. 500 -> 75 (MTA retries later).
            return $pipe->response($ex->getCode() ?: 500, $ex->getMessage());
        } catch (EmailParseError $ex) {
            // Email could not be read - already logged as API error (400)
            return $pipe->response(400, $ex->getMessage());
// Anpassung Ende: Pipe - Fehler beim Lesen/Anlegen ohne Fatal Error
        }
        if ($ticket)
           return $pipe->response(201,
                   is_object($ticket) ? $ticket->getNumber() : $ticket);

// Anpassung Anfang: Pipe - Fehler beim Lesen/Anlegen ohne Fatal Error
        // exerr() throws TicketApiError for CLI - log only, then exit
        //return $pipe->exerr(416, __('Request failed - retry again!'));
        $error = __('Request failed - retry again!');
        $pipe->onError(416, $error, null, true);
        return $pipe->response(416, $error);
// Anpassung Ende: Pipe - Fehler beim Lesen/Anlegen ohne Fatal Error
    }

    static function local() {
        return self::process('cli');
    }
}

class TicketApiError extends Exception {

    // Check if exception is because of denial
    public function isDenied() {
        return ($this->getCode() === 403);
    }
}

class TicketDenied extends Exception {}
class EmailParseError extends Exception {}

?>
