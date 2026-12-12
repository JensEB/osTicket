<div id="the-lookup-form">
<h3 class="drag-handle"><?php echo $info['title']; ?></h3>
<b><a class="close" href="#"><i class="icon-remove-circle"></i></a></b>
<hr/>
<?php
if (!isset($info['lookup']) || $info['lookup'] !== false) { ?>
<div><p id="msg_info"><i class="icon-info-sign"></i>&nbsp; <?php echo
    $thisstaff->hasPerm(User::PERM_CREATE)
    ? __('Search existing users or add a new user.')
    : __('Search existing users.');
?></p></div>
<div style="margin-bottom:10px;">
    <input type="text" class="search-input" style="width:100%;"
    placeholder="<?php echo __('Search by email, phone or name'); ?>" id="user-search"
    autofocus autocorrect="off" autocomplete="off"/>
</div>
<?php
}

if (($info['error'] ?? null)) {
    echo sprintf('<p id="msg_error">%s</p>', $info['error']);
} elseif (($info['warn'] ?? null)) {
    echo sprintf('<p id="msg_warning">%s</p>', $info['warn']);
} elseif (($info['msg'] ?? null)) {
    echo sprintf('<p id="msg_notice">%s</p>', $info['msg']);
} ?>
<div id="selected-user-info" style="display:<?php echo ($user ?? null) ? 'block' :'none'; ?>;margin:5px;">
<form method="post" class="user" action="<?php echo ($info['action'] ?? null) ?  ($info['action'] ?? null) : '#users/lookup'; ?>">
    <input type="hidden" id="user-id" name="id" value="<?php echo ($user ?? null) ? ($user->getId() ?? null) : 0; ?>"/>
<?php
if (($user ?? null)) { ?>
    <div class="avatar pull-left" style="margin: 0 10px;">
    <?php echo $user->getAvatar(); ?>
    </div>
<?php
}
else { ?>
    <i class="icon-user icon-4x pull-left icon-border"></i>
<?php
}
if ($thisstaff->hasPerm(User::PERM_CREATE)) { ?>
    <a class="action-button pull-right" style="overflow:inherit"
        id="unselect-user"  href="#"><i class="icon-remove"></i>
        <?php echo __('Add New User'); ?></a>
<?php }
if (($user ?? null)) { ?>
    <div><strong id="user-name"><?php echo Format::htmlchars($user->getName()->getOriginal()); ?></strong></div>
    <div>&lt;<span id="user-email"><?php echo Format::htmlchars($user->getEmail()); ?></span>&gt;</div>
<?php if (empty($info['selection_only'])) { ?>
    <?php
    if ($org=$user->getOrganization()) { ?>
<?php // Anpassung Anfang: escape output (XSS)
/*
    <div><span id="user-org"><?php echo $org->getName(); ?></span></div>
*/ ?>
    <div><span id="user-org"><?php echo Format::htmlchars($org->getName()); ?></span></div>
<?php // Anpassung Ende: escape output (XSS) ?>
    <?php
    } ?>
    <table style="margin-top: 1em;">
<?php foreach ($user->getDynamicData() as $entry) { ?>
    <tr><td colspan="2" style="border-bottom: 1px dotted black"><strong><?php
         echo $entry->getTitle(); ?></strong></td></tr>
<?php foreach ($entry->getAnswers() as $a) { ?>
    <tr style="vertical-align:top"><td style="width:30%;border-bottom: 1px dotted #ccc"><?php echo Format::htmlchars($a->getField()->get('label'));
         ?>:</td>
    <td style="border-bottom: 1px dotted #ccc"><?php echo $a->display(); ?></td>
    </tr>
<?php }
}
?>
</table>
<?php } ?>
<?php } ?>
    <div class="clear"></div>
    <hr>
    <p class="full-width">
        <span class="buttons pull-left">
            <input type="button" name="cancel" class="close"  value="<?php
            echo __('Cancel'); ?>">
        </span>
        <span class="buttons pull-right">
            <input type="submit" value="<?php echo __('Continue'); ?>">
        </span>
     </p>
</form>
</div>
<div id="new-user-form" style="display:<?php echo ($user ?? null) ? 'none' :'block'; ?>;">
<?php if ($thisstaff->hasPerm(User::PERM_CREATE)) { ?>
<form method="post" class="user" action="<?php echo ($info['action'] ?? null) ?: '#users/lookup/form'; ?>">
    <table width="100%" class="fixed">
    <?php
        $form = ($form ?? null) ?: UserForm::getInstance();
        $form->render(['staff' => true, 'title' => __('Create New User'), 'mode' => 'create']); ?>
    </table>
    <hr>
    <p class="full-width">
        <span class="buttons pull-left">
            <input type="reset" value="<?php echo __('Reset'); ?>">
            <input type="button" name="cancel" class="<?php echo ($user ?? null) ?  'cancel' : 'close' ?>"  value="<?php echo __('Cancel'); ?>">
        </span>
        <span class="buttons pull-right">
            <input type="submit" value="<?php echo __('Add User'); ?>">
        </span>
     </p>
</form>
<?php }
else { ?>
    <hr/>
    <p class="full-width">
        <span class="buttons pull-left">
            <input type="button" name="cancel" class="<?php echo ($user ?? null) ?  'cancel' : 'close' ?>"  value="<?php echo __('Cancel'); ?>">
        </span>
     </p>
<?php } ?>
</div>
<div class="clear"></div>
</div>
<script type="text/javascript">
$(function() {
    $('#user-search').typeahead({
        minLength: 3,
        delay: 500,
        source: function (typeahead, query) {
            requestAutocompleteLookup(typeahead, query, 'ajax.php/users<?php
                echo ($info['lookup'] ?? null) ? "/{$info['lookup']}" : '' ?>');
        },
        onselect: function (obj) {
            $('#the-lookup-form').load(
                '<?php echo ($info['onselect'] ?? null)? ($info['onselect'] ?? null): "ajax.php/users/select/"; ?>'+encodeURIComponent(obj.id)
            );
        },
        property: "/bin/true"
    });

    $('a#unselect-user').click( function(e) {
        e.preventDefault();
        $("#msg_error, #msg_notice, #msg_warning").fadeOut();
        $('div#selected-user-info').hide();
        $('div#new-user-form').fadeIn({start: function(){ $('#user-search').focus(); }});
        return false;
     });

    $(document).on('click', 'form.user input.cancel', function (e) {
        e.preventDefault();
        $('div#new-user-form').hide();
        $('div#selected-user-info').fadeIn({start: function(){ $('#user-search').focus(); }});
        return false;
     });
});
</script>
