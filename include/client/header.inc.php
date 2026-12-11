<?php
$title=($cfg && is_object($cfg) && $cfg->getTitle())
    ? $cfg->getTitle() : 'osTicket :: '.__('Support Ticket System');
$signin_url = ROOT_PATH . "login.php"
    . (($thisclient ?? null) ? "?e=".urlencode(($thisclient->getEmail() ?? '')) : "");
$signout_url = ROOT_PATH . "logout.php?auth=".$ost->getLinkToken();

header("Content-Type: text/html; charset=UTF-8");
/* Anpassung Anfang: help-topic-drop-down (jsTree)
header("Content-Security-Policy: frame-ancestors ".$cfg->getAllowIframes()."; script-src 'self' 'unsafe-inline'; object-src 'none'");
*/
// jsTree uses a blob ressource for window.Worker (jstree.min.js) -> we need to allow 'worker-src 'self' blob:'
header("Content-Security-Policy: frame-ancestors ".$cfg->getAllowIframes()."; script-src 'self' 'unsafe-inline'; object-src 'none'; worker-src 'self' blob:");
// Anpassung Ende: help-topic-drop-down (jsTree)

if (($lang = Internationalization::getCurrentLanguage())) {
    $langs = array_unique(array($lang, $cfg->getPrimaryLanguage()));
    $langs = Internationalization::rfc1766($langs);
    header("Content-Language: ".implode(', ', $langs));
}
?>
<!DOCTYPE html>
<html<?php
if ($lang
        && ($info = Internationalization::getLanguageInfo($lang))
        && (@$info['direction'] == 'rtl'))
    echo ' dir="rtl" class="rtl"';
if ($lang) {
    echo ' lang="' . $lang . '"';
}

// Dropped IE Support Warning
if (osTicket::is_ie())
    $ost->setWarning(__('osTicket no longer supports Internet Explorer.'));
?>>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <title><?php echo Format::htmlchars($title); ?></title>
    <meta name="description" content="customer support platform">
    <meta name="keywords" content="osTicket, Customer support system, support ticket system">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="<?php echo ROOT_PATH; ?>css/osticket.css?<?php echo GIT_VERSION; ?>" media="screen"/>
    <link rel="stylesheet" href="<?php echo ASSETS_PATH; ?>css/theme.css?<?php echo GIT_VERSION; ?>" media="screen"/>
    <link rel="stylesheet" href="<?php echo ASSETS_PATH; ?>css/print.css?<?php echo GIT_VERSION; ?>" media="print"/>
    <link rel="stylesheet" href="<?php echo ROOT_PATH; ?>css/typeahead.css?<?php echo GIT_VERSION; ?>"
         media="screen" />
    <link type="text/css" href="<?php echo ROOT_PATH; ?>css/ui-lightness/jquery-ui-1.13.2.custom.min.css?<?php echo GIT_VERSION; ?>"
        rel="stylesheet" media="screen" />
    <link rel="stylesheet" href="<?php echo ROOT_PATH ?>css/jquery-ui-timepicker-addon.css?<?php echo GIT_VERSION; ?>" media="all"/>
    <link rel="stylesheet" href="<?php echo ROOT_PATH; ?>css/thread.css?<?php echo GIT_VERSION; ?>" media="screen"/>
    <link rel="stylesheet" href="<?php echo ROOT_PATH; ?>css/redactor.css?<?php echo GIT_VERSION; ?>" media="screen"/>
    <link type="text/css" rel="stylesheet" href="<?php echo ROOT_PATH; ?>css/font-awesome.min.css?<?php echo GIT_VERSION; ?>"/>
    <link type="text/css" rel="stylesheet" href="<?php echo ROOT_PATH; ?>css/flags.css?<?php echo GIT_VERSION; ?>"/>
    <link type="text/css" rel="stylesheet" href="<?php echo ROOT_PATH; ?>css/rtl.css?<?php echo GIT_VERSION; ?>"/>
    <link type="text/css" rel="stylesheet" href="<?php echo ROOT_PATH; ?>css/select2.min.css?<?php echo GIT_VERSION; ?>"/>
    <!-- Favicons -->
    <link rel="icon" type="image/png" href="<?php echo ROOT_PATH ?>images/oscar-favicon-32x32.png" sizes="32x32" />
    <link rel="icon" type="image/png" href="<?php echo ROOT_PATH ?>images/oscar-favicon-16x16.png" sizes="16x16" />
    <script type="text/javascript" src="<?php echo ROOT_PATH; ?>js/jquery-3.7.0.min.js?<?php echo GIT_VERSION; ?>"></script>
    <script type="text/javascript" src="<?php echo ROOT_PATH; ?>js/jquery-ui-1.13.2.custom.min.js?<?php echo GIT_VERSION; ?>"></script>
    <script type="text/javascript" src="<?php echo ROOT_PATH; ?>js/jquery-ui-timepicker-addon.js?<?php echo GIT_VERSION; ?>"></script>
    <script src="<?php echo ROOT_PATH; ?>js/osticket.js?<?php echo GIT_VERSION; ?>"></script>
    <script type="text/javascript" src="<?php echo ROOT_PATH; ?>js/filedrop.field.js?<?php echo GIT_VERSION; ?>"></script>
    <script src="<?php echo ROOT_PATH; ?>js/bootstrap-typeahead.js?<?php echo GIT_VERSION; ?>"></script>
    <script type="text/javascript" src="<?php echo ROOT_PATH; ?>js/redactor.min.js?<?php echo GIT_VERSION; ?>"></script>
    <script type="text/javascript" src="<?php echo ROOT_PATH; ?>js/redactor-plugins.js?<?php echo GIT_VERSION; ?>"></script>
    <script type="text/javascript" src="<?php echo ROOT_PATH; ?>js/redactor-osticket.js?<?php echo GIT_VERSION; ?>"></script>
    <script type="text/javascript" src="<?php echo ROOT_PATH; ?>js/select2.min.js?<?php echo GIT_VERSION; ?>"></script>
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
    if($ost && ($headers=$ost->getExtraHeaders())) {
        echo "\n\t".implode("\n\t", $headers)."\n";
    }

    // Offer alternate links for search engines
    // @see https://support.google.com/webmasters/answer/189077?hl=en
    if (($all_langs = Internationalization::getConfiguredSystemLanguages())
        && (count($all_langs) > 1)
    ) {
        $langs = Internationalization::rfc1766(array_keys($all_langs));
        $qs = array();
        parse_str($_SERVER['QUERY_STRING'], $qs);
        $alternateUrl = Format::htmlchars('//'.$_SERVER['HTTP_HOST']
            .$_SERVER['REQUEST_URI']);
        foreach ($langs as $L) {
            $qs['lang'] = $L; ?>
        <link rel="alternate" href="<?php echo $alternateUrl; ?>?<?php
            echo http_build_query($qs); ?>" hreflang="<?php echo $L; ?>" />
<?php
        } ?>
        <link rel="alternate" href="<?php echo $alternateUrl; ?>"
            hreflang="x-default" />
<?php
    }
// Anpassung Anfang: Honeypot
    $hpClass = AntiSpam_Honeypot::getHpClass();
    $hpName  = AntiSpam_Honeypot::getHpInputName();
    $overlayZIndex = random_int (100,999);
    $HPzIndex = random_int (10,99);
    $HPtopPos = random_int (1,45);
    echo '<style>'
         #, '.'.$hpClass.' {position:relative; display: block;}'
         , '.'.$hpClass.' > * {position:relative; z-index:',$overlayZIndex,'; background-color:#fff;}'
         , '#header {z-index:',$overlayZIndex,'; background-color:#fff;}'
         , '.'.$hpClass.' > *:last-child {'
         , 'position: absolute; top:',$HPtopPos,'px; z-index:',$HPzIndex,';'
         , '}'
         , '</style>';
// Anpassung Ende: Honeypot
    ?>
</head>
<body>
    <div id="container">
        <?php
        if($ost->getError())
            echo sprintf('<div class="error_bar">%s</div>', $ost->getError());
        elseif($ost->getWarning())
            echo sprintf('<div class="warning_bar">%s</div>', $ost->getWarning());
        elseif($ost->getNotice())
            echo sprintf('<div class="notice_bar">%s</div>', $ost->getNotice());
        ?>
        <div id="header">
            <div class="pull-right flush-right">
            <p>
             <?php
                if (($thisclient ?? null) && is_object(($thisclient ?? null)) && ($thisclient->isValid() ?? null)
                    && !$thisclient->isGuest()) {
                 echo Format::htmlchars($thisclient->getName()).'&nbsp;|';
                 ?>
                <a href="<?php echo ROOT_PATH; ?>profile.php"><?php echo __('Profile'); ?></a> |
                <a href="<?php echo ROOT_PATH; ?>tickets.php"><?php echo sprintf(__('Tickets <b>(%d)</b>'), $thisclient->getNumTickets()); ?></a> -
                <a href="<?php echo $signout_url; ?>"><?php echo __('Sign Out'); ?></a>
            <?php
            } elseif($nav) {
                if ($cfg->getClientRegistrationMode() == 'public') { ?>
                    <?php echo __('Guest User'); ?> | <?php
                }
                if (($thisclient ?? null) && ($thisclient->isValid() ?? null) && ($thisclient->isGuest() ?? null)) { ?>
                    <a href="<?php echo $signout_url; ?>"><?php echo __('Sign Out'); ?></a><?php
                }
                elseif ($cfg->getClientRegistrationMode() != 'disabled') { ?>
                    <a href="<?php echo $signin_url; ?>"><?php echo __('Sign In'); ?></a>
<?php
                }
            } ?>
            </p>
            <p>
<?php
if (($all_langs = Internationalization::getConfiguredSystemLanguages())
    && (count($all_langs) > 1)
) {
    $qs = array();
    parse_str($_SERVER['QUERY_STRING'], $qs);
    foreach ($all_langs as $code=>$info) {
        list($lang, $locale) = explode('_', $code);
        $qs['lang'] = $code;
?>
        <a class="flag flag-<?php echo strtolower($info['flag'] ?: $locale ?: $lang); ?>"
            href="?<?php echo http_build_query($qs);
            ?>" title="<?php echo Internationalization::getLanguageDescription($code); ?>">&nbsp;</a>
<?php }
} ?>
            </p>
            </div>
            <a class="pull-left" id="logo" href="<?php echo ROOT_PATH; ?>index.php"
            title="<?php echo __('Support Center'); ?>">
                <span class="valign-helper"></span>
                <img src="<?php echo ROOT_PATH; ?>logo.php" border=0 alt="<?php
                echo $ost->getConfig()->getTitle(); ?>">
            </a>
        </div>
        <div class="clear"></div>
        <?php
        if($nav){ ?>
        <ul id="nav" class="flush-left">
            <?php
            if($nav && ($navs=$nav->getNavLinks()) && is_array($navs)){
                foreach($navs as $name =>$nav) {
                    echo sprintf('<li><a class="%s %s" href="%s">%s</a></li>%s',($nav['active'] ?? null)?'active':'',$name,(ROOT_PATH.$nav['href']),$nav['desc'],"\n");
                }
            } ?>
        </ul>
        <?php
        }else{ ?>
         <hr>
        <?php
        } ?>
        <div id="content">

         <?php if(($errors['err'] ?? null)) { ?>
            <div id="msg_error"><?php echo $errors['err']; ?></div>
         <?php }elseif($msg) { ?>
            <div id="msg_notice"><?php echo $msg; ?></div>
         <?php }elseif(($warn ?? null)) { ?>
            <div id="msg_warning"><?php echo $warn; ?></div>
         <?php } ?>
