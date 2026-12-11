<?php
header("Content-Type: text/html; charset=UTF-8");
/* Anpassung Anfang: help-topic-drop-down (jsTree)
header("Content-Security-Policy: frame-ancestors ".$cfg->getAllowIframes()."; script-src 'self' 'unsafe-inline' 'unsafe-eval'; object-src 'none'");
*/
// jsTree uses a blob ressource for window.Worker (jstree.min.js) -> we need to allow 'worker-src 'self' blob:'
header("Content-Security-Policy: frame-ancestors ".$cfg->getAllowIframes()."; script-src 'self' 'unsafe-inline' 'unsafe-eval'; object-src 'self' blob:; worker-src 'self' blob:");
// Anpassung Ende: help-topic-drop-down (jsTree)

$title = ($ost && ($title=$ost->getPageTitle()))
    ? $title : ('osTicket :: '.__('Staff Control Panel'));

if (!isset($_SERVER['HTTP_X_PJAX'])) { ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html<?php
if (($lang = Internationalization::getCurrentLanguage())
        && ($info = Internationalization::getLanguageInfo($lang))
        && (@$info['direction'] == 'rtl'))
    echo ' dir="rtl" class="rtl"';
if ($lang) {
    echo ' lang="' . Internationalization::rfc1766($lang) . '"';
}

// Dropped IE Support Warning
if (osTicket::is_ie())
    $ost->setWarning(__('osTicket no longer supports Internet Explorer.'));
?>>
<head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta http-equiv="cache-control" content="no-cache" />
    <meta http-equiv="pragma" content="no-cache" />
    <meta http-equiv="x-pjax-version" content="<?php echo GIT_VERSION; ?>">
    <title><?php echo Format::htmlchars($title); ?></title>
    <!--[if IE]>
    <style type="text/css">
        .tip_shadow { display:block !important; }
    </style>
    <![endif]-->
    <script type="text/javascript" src="<?php echo ROOT_PATH; ?>js/jquery-3.7.0.min.js?<?php echo GIT_VERSION; ?>"></script>
    <link rel="stylesheet" href="<?php echo ROOT_PATH ?>css/thread.css?<?php echo GIT_VERSION; ?>" media="all"/>
    <link rel="stylesheet" href="<?php echo ROOT_PATH ?>scp/css/scp.css?<?php echo GIT_VERSION; ?>" media="all"/>
    <link rel="stylesheet" href="<?php echo ROOT_PATH; ?>css/redactor.css?<?php echo GIT_VERSION; ?>" media="screen"/>
    <link rel="stylesheet" href="<?php echo ROOT_PATH ?>css/typeahead.css?<?php echo GIT_VERSION; ?>" media="screen"/>
    <link type="text/css" href="<?php echo ROOT_PATH; ?>css/ui-lightness/jquery-ui-1.13.2.custom.min.css?<?php echo GIT_VERSION; ?>"
         rel="stylesheet" media="screen" />
    <link rel="stylesheet" href="<?php echo ROOT_PATH ?>css/jquery-ui-timepicker-addon.css?<?php echo GIT_VERSION; ?>" media="all"/>
    <link type="text/css" rel="stylesheet" href="<?php echo ROOT_PATH; ?>css/font-awesome.min.css?<?php echo GIT_VERSION; ?>"/>
    <!--[if IE 7]>
    <link rel="stylesheet" href="<?php echo ROOT_PATH; ?>css/font-awesome-ie7.min.css?<?php echo GIT_VERSION; ?>"/>
    <![endif]-->
    <link type="text/css" rel="stylesheet" href="<?php echo ROOT_PATH ?>scp/css/dropdown.css?<?php echo GIT_VERSION; ?>"/>
    <link type="text/css" rel="stylesheet" href="<?php echo ROOT_PATH; ?>css/loadingbar.css?<?php echo GIT_VERSION; ?>"/>
    <link type="text/css" rel="stylesheet" href="<?php echo ROOT_PATH; ?>css/flags.css?<?php echo GIT_VERSION; ?>"/>
    <link type="text/css" rel="stylesheet" href="<?php echo ROOT_PATH; ?>css/select2.min.css?<?php echo GIT_VERSION; ?>"/>
    <link type="text/css" rel="stylesheet" href="<?php echo ROOT_PATH; ?>css/rtl.css?<?php echo GIT_VERSION; ?>"/>
    <link type="text/css" rel="stylesheet" href="<?php echo ROOT_PATH ?>scp/css/translatable.css?<?php echo GIT_VERSION; ?>"/>
    <!-- Favicons -->
    <link rel="icon" type="image/png" href="<?php echo ROOT_PATH ?>images/oscar-favicon-32x32.png" sizes="32x32" />
    <link rel="icon" type="image/png" href="<?php echo ROOT_PATH ?>images/oscar-favicon-16x16.png" sizes="16x16" />
<!-- Anpassung Anfang: help-topic-drop-down (jsTree) -->
    <?php if($cfg->getTopicSortMode() != 'm') { ?>
        <script type="text/javascript" src="<?php echo ROOT_PATH; ?>js/jstree.min.js?<?php echo GIT_VERSION; ?>"></script>
        <script type="text/javascript" src="<?php echo ROOT_PATH; ?>js/jstree.sort.js?<?php echo GIT_VERSION; ?>"></script>
        <script type="text/javascript" src="<?php echo ROOT_PATH; ?>js/jstree.wholerow.js?<?php echo GIT_VERSION; ?>"></script>
        <script type="text/javascript" src="<?php echo ROOT_PATH; ?>js/jstree_element.js?<?php echo GIT_VERSION; ?>"></script>
        <link type="text/css" rel="stylesheet" href="<?php echo ROOT_PATH; ?>css/jstree_element.css?<?php echo GIT_VERSION; ?>"/>
    <?php } ?>
<!-- Anpassung Ende: help-topic-drop-down (jsTree) -->

    <?php
// Anpassung Anfang: TimeRecordingPlugin - signal header.scp: plugins can add page headers
    // Plugins are bootstrapped before $ost exists and cannot add headers
    // themselves. Handlers may call $ost->addExtraHeader() here.
    if ($ost) {
        $headerInfo = ['pjax' => false];
        Signal::send('header.scp', $ost, $headerInfo);
    }
// Anpassung Ende: TimeRecordingPlugin - signal header.scp: plugins can add page headers
    if($ost && ($headers=$ost->getExtraHeaders())) {
        echo "\n\t".implode("\n\t", $headers)."\n";
    }
    ?>
</head>
<body>
<!-- Anpassung Anfang: variable osTicket-Breite
<div id="container">
-->
<div id="container" style="width:<?php echo $cfg->getHelpdeskWidth() ?:'1140px'; ?> !important; min-width:768px;">
<!-- Anpassung Ende: variable osTicket-Breite -->
    <?php
    if($ost->getError())
        echo sprintf('<div id="error_bar">%s</div>', $ost->getError());
    elseif($ost->getWarning())
        echo sprintf('<div id="warning_bar">%s</div>', $ost->getWarning());
    elseif($ost->getNotice())
        echo sprintf('<div id="notice_bar">%s</div>', $ost->getNotice());
    ?>
    <div id="header">
        <p id="info" class="pull-right no-pjax"><?php echo sprintf(__('Welcome, %s.'), '<strong>'.$thisstaff->getFirstName().'</strong>'); ?>
           <?php
            if($thisstaff->isAdmin() && !defined('ADMINPAGE')) { ?>
            | <a href="<?php echo ROOT_PATH ?>scp/admin.php" class="no-pjax"><?php echo __('Admin Panel'); ?></a>
            <?php }else{ ?>
            | <a href="<?php echo ROOT_PATH ?>scp/index.php" class="no-pjax"><?php echo __('Agent Panel'); ?></a>
            <?php } ?>
            | <a href="<?php echo ROOT_PATH ?>scp/profile.php"><?php echo __('Profile'); ?></a>
            | <a href="<?php echo ROOT_PATH ?>scp/logout.php?auth=<?php echo $ost->getLinkToken(); ?>" class="no-pjax"><?php echo __('Log Out'); ?></a>
        </p>
        <a href="<?php echo ROOT_PATH ?>scp/index.php" class="no-pjax" id="logo">
            <span class="valign-helper"></span>
            <img src="<?php echo ROOT_PATH ?>scp/logo.php?<?php echo strtotime($cfg->lastModified('staff_logo_id')); ?>" alt="osTicket &mdash; <?php echo __('Customer Support System'); ?>"/>
        </a>
    </div>
    <div id="pjax-container" class="<?php if ($_POST) echo 'no-pjax'; ?>">
<?php } else {
    header('X-PJAX-Version: ' . GIT_VERSION);
// Anpassung Anfang: TimeRecordingPlugin - signal header.scp: plugins can add page headers
    $headerInfo = ['pjax' => true];
    Signal::send('header.scp', $ost, $headerInfo);
// Anpassung Ende: TimeRecordingPlugin - signal header.scp: plugins can add page headers
    if ($pjax = $ost->getExtraPjax()) { ?>
    <script type="text/javascript">
    <?php foreach (array_filter($pjax) as $s) echo $s.";"; ?>
    </script>
    <?php }
    foreach ($ost->getExtraHeaders() as $h) {
        if (strpos($h, '<script ') !== false)
            echo $h;
    } ?>
    <title><?php echo ($ost && ($title=$ost->getPageTitle()))?$title:'osTicket :: '.__('Staff Control Panel'); ?></title><?php
} # endif X_PJAX ?>
    <ul id="nav">
<?php include STAFFINC_DIR . "templates/navigation.tmpl.php"; ?>
    </ul>
    <?php include STAFFINC_DIR . "templates/sub-navigation.tmpl.php"; ?>

        <div id="content">
        <?php if(isset($errors['err'])) { ?>
            <div id="msg_error"><?php echo $errors['err']; ?></div>
        <?php }elseif($msg) { ?>
            <div id="msg_notice"><?php echo $msg; ?></div>
        <?php }elseif(($warn ?? null)) { ?>
            <div id="msg_warning"><?php echo $warn; ?></div>
        <?php }
        foreach (Messages::getMessages() as $M) { ?>
            <div class="<?php echo strtolower($M->getLevel()); ?>-banner"><?php
                echo (string) $M; ?></div>
<?php   } ?>
