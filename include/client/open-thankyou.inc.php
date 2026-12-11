<?php
if(!defined('OSTCLIENTINC')) die('Access Denied!');

    echo Format::viewableImages(
        $ticket->replaceVars(
            $page->getLocalBody()
        ),
        // Since 1.18.5 inline images need the page id, otherwise cid: stays
        $page->getInlineImageOptions()
    );
