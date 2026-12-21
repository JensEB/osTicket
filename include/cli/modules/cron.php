<?php

class CronManager extends Module {
    var $prologue = 'CLI cron manager for osTicket';

    var $arguments = array(
        'action' => array(
            'help' => 'Action to be performed',
            'options' => array(
                'fetch' => 'Fetch email',
                'search' => 'Build search index'
            ),
        ),
    );

    function run($args, $options) {
        Bootstrap::connect();
// Anpassung Anfang: CLI modules - set global $ost and $cfg, load class Cron
/*
        $ost = osTicket::start();
*/
        // The mail fetcher, the system log and plugins use the globals
        // $ost and $cfg (without them: fatal error in fetch, lost log
        // entries). Class Cron is not loaded by bootstrap.php.
        global $ost, $cfg;
        if (!($ost = osTicket::start()) || !($cfg = $ost->getConfig()))
            $this->fail('Unable to load config info!');
        require_once INCLUDE_DIR . 'class.cron.php';
// Anpassung Ende: CLI modules - set global $ost and $cfg, load class Cron

        switch (strtolower($args[0])) {
        case 'fetch':
            Cron::MailFetcher();
            break;
        case 'search':
            $ost->searcher->backend->IndexOldStuff();
            break;
        }
    }
}

Module::register('cron', 'CronManager');
?>
