<?php
global $cfg;

if (!($info[':title'] ?? null))
    $info[':title'] = __('Delete');
?>
<h3 class="drag-handle"><?php echo $info[':title']; ?></h3>
<b><a class="close" href="#"><i class="icon-remove-circle"></i></a></b>
<div class="clear"></div>
<hr/>
<?php
if (($info['error'] ?? null)) {
    echo sprintf('<p id="msg_error">%s</p>', $info['error']);
} elseif (($info['warn'] ?? null)) {
    echo sprintf('<p id="msg_warning">%s</p>', $info['warn']);
} elseif (($info['msg'] ?? null)) {
    echo sprintf('<p id="msg_notice">%s</p>', $info['msg']);
} elseif (($info['notice'] ?? null)) {
   echo sprintf('<p id="msg_info"><i class="icon-info-sign"></i> %s</p>',
           $info['notice']);
}


$action = ($info[':action'] ?? null) ?: ('#');
?>
<div style="display:block; margin:5px;">
<form class="mass-action" method="post"
    name="delete"
    id="delete"
    action="<?php echo $action; ?>">
    <table width="100%">
        <?php
        if (($info[':extra'] ?? null)) {
            ?>
        <tbody>
            <tr><td colspan="2"><strong><?php echo $info[':extra'];
            ?></strong></td> </tr>
        </tbody>
        <?php
        }
       ?>
        <tbody>
            <tr>
                <td colspan="2">
                    <?php
                    $placeholder = ($info[':placeholder'] ?? null) ?: __('Optional reason for the deletion');
                    ?>
                    <textarea name="comments" id="comments"
                        cols="50" rows="3" wrap="soft" style="width:100%"
                        class="<?php if ($cfg->isRichTextEnabled()) echo 'richtext';
                        ?> no-bar small"
                        placeholder="<?php echo $placeholder; ?>"><?php
                        echo ($info['comments'] ?? null); ?></textarea>
                </td>
            </tr>
        </tbody>
    </table>
    <hr>
    <p class="full-width">
        <span class="buttons pull-left">
            <input type="reset" value="<?php echo __('Reset'); ?>">
            <input type="button" name="cancel" class="close"
            value="<?php echo __('Cancel'); ?>">
        </span>
        <span class="buttons pull-right">
            <input type="submit" class="red button" value="<?php
            echo ($verb ?? null) ?: __('Delete'); ?>">
        </span>
     </p>
</form>
</div>
<div class="clear"></div>
