<?php
$info = ($instance ?? null) ? $instance->getInfo() : $plugin->getNewInstanceDefaults($_GET);
$info = Format::htmlchars(($errors && $_POST) ? array_merge($info, $_POST) : $info, true);
// Anpassung Anfang: Instanz hinzufügen - nach Fehler das geprüfte Formular anzeigen
/*
$form = ($instance ?? null) ? $instance->getForm() : $plugin->getConfigForm($info);
*/
// Nach einem fehlgeschlagenen Hinzufügen enthält das zwischengespeicherte
// Formular aus Plugin::addInstance() Eingaben und Feldfehler. Ein neu
// gebautes Formular hätte neue Feld-IDs: Feldfehler und Häkchen gingen
// verloren.
$form = ($instance ?? null) ? $instance->getForm()
    : (($errors && $_POST) ? $plugin->getConfigForm() : $plugin->getConfigForm($info));
// Anpassung Ende: Instanz hinzufügen - nach Fehler das geprüfte Formular anzeigen
?>
<ul class="clean tabs" id="instance-tabs"> <li class="<?php
    if (!($instance ?? null)) echo 'active '; ?> "><a href="#instance">
        <i class="icon-info-sign"></i> <?php echo __('Instance'); ?></a></li>
    <li <?php if (($instance ?? null)) echo 'class="active"'; ?>><a href="#config">
        <i class="icon-cog"></i> <?php echo __('Config'); ?></a></li>
</ul>
<div id="instance-tabs_container">
    <div id="instance" class="tab_content <?php if (($instance ?? null)) echo 'hidden'; ?>">
        <table class="form_table" width="100%" border="0" cellspacing="0" cellpadding="2">
        <thead>
            <tr>
                <th colspan="2">
                    <em><?php echo __('Instance Name and Status'); ?></em>
                </th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td width="180" class="required"><?php echo __('Name'); ?>:</td>
                <td>
                    <input size="50" type="text" autofocus
                        name="name"
                        value="<?php echo $info['name'] ?? null; ?>"/><br/>
                    <span class="error"><?php echo  ($errors['name'] ?? null); ?></span>
                </td>
            </tr>
            <tr>
                <td width="180" class="required"><?php echo __('Status'); ?>:</td>
                <td><select name="isactive">
                    <?php
                    foreach (array(1 => __('Enabled'), 0 => __('Disabled')) as $key => $desc) { ?>
                    <option value="<?php echo $key; ?>" <?php
                        if ($key == ($info['isactive'] ?? null)) echo 'selected="selected"';
                        ?>><?php echo $desc; ?></option>
                    <?php } ?>
                    </select>
                </td>
            </tr>
        </tbody>
        <tbody>
            <tr>
                <th colspan="7">
                    <em><strong><?php echo __('Internal Notes'); ?>:</strong>
                    <?php echo __("Instance description and notes"); ?></em>
                </th>
            </tr>
            <tr>
                <td colspan="7"><textarea name="notes" class="richtext no-bar"
                    rows="6" cols="80"><?php
                    echo $info['notes'] ?? null; ?></textarea>
                </td>
            </tr>
        </tbody>
        </table>
    </div>
    <div id="config" class="tab_content <?php if (!($instance ?? null)) echo 'hidden'; ?>"
        style="padding: 0 2px 0 2px;" >
    <?php
        include 'simple-form.tmpl.php';
    ?>
    </div>
</div>
