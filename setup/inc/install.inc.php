<?php
if(!defined('SETUPINC')) die('Kwaheri!');
/* Anpassung Anfang: set default lang to de
$info=($_POST && $errors)?Format::htmlchars($_POST):array('prefix'=>'ost_','dbhost'=>'localhost','lang_id'=>'en_US');
*/
$info=($_POST && $errors)?Format::htmlchars($_POST):array('prefix'=>'ost_','dbhost'=>'localhost','lang_id'=>'de');
// Anpassung Ende: set default lang to de
?>
<div id="main" class="step2">
    <h1><?php echo __('osTicket Basic Installation'); ?></h1>
        <p><?php echo __('Please fill out the information below to continue your osTicket installation. All fields are required.');?></p>
            <font class="error"><strong><?php echo ($errors['err'] ?? null); ?></strong></font>
            <form action="install.php" method="post" id="install">
                <input type="hidden" name="s" value="install">
                <h4 class="head system"><?php echo __('System Settings');?></h4>
                <span class="subhead"><?php echo __('The URL of your helpdesk, its name, and the default system email address');?></span>
                <div class="row">
                    <label><?php echo __('Helpdesk URL');?>:</label>
                    <input type="url" name="helpdesk_url" size="45" required
                        value="<?php echo $info['helpdesk_url'] ?? ''; ?>"
                        placeholder="https://support.example.com/">
                    <font class="error"><?php echo $errors['helpdesk_url'] ?? ''; ?></font>
                </div>
                <div class="row">
                    <label><?php echo __('Helpdesk Name');?>:</label>
                    <input type="text" name="name" size="45" tabindex="1" value="<?php echo ($info['name'] ?? null); ?>">
                    <a class="tip" href="#helpdesk_name"><i class="icon-question-sign help-tip"></i></a>
                    <font class="error"><?php echo ($errors['name'] ?? null); ?></font>
                </div>
                <div class="row">
                    <label><?php echo __('Default Email');?>:</label>
                    <input type="text" name="email" size="45" tabindex="2" value="<?php echo ($info['email'] ?? null); ?>">
                    <a class="tip" href="#system_email"><i class="icon-question-sign help-tip"></i></a>
                    <font class="error"><?php echo ($errors['email'] ?? null); ?></font>
                </div>
                <div class="row">
                    <label><?php echo __('Primary Language');?>:</label>
<?php $langs = Internationalization::availableLanguages(); ?>
                <select name="lang_id">
<?php foreach($langs as $l) {
    $selected = ($info['lang_id'] == $l['code']) ? 'selected="selected"' : ''; ?>
                    <option value="<?php echo $l['code']; ?>" <?php echo $selected;
                        ?>><?php echo Internationalization::getLanguageDescription($l['code']); ?></option>
<?php } ?>
                </select>
                <a class="tip" href="#default_lang"><i class="icon-question-sign help-tip"></i></a>
                <font class="error">&nbsp;<?php echo ($errors['lang_id'] ?? null); ?></font>
                </div>
<!-- Anpassung Anfang: TimeRecordingPlugin - select installing Plugin on install -->
                <div class="row">
                    <label for="installTimeRecording" style="display: inline-block; vertical-align: text-bottom;">
                        <?php echo __('Install Time Recording Plugin');?>:
                    </label>
                    <input type="checkbox" id="installTimeRecording" name="installTimeRecording"
                           <?php echo $_POST['s'] != 'prereq' && !$info['installTimeRecording']?'':'checked';?>
                           value="1">
                </div>
<!-- Anpassung Ende: TimeRecordingPlugin - select installing Plugin on install -->

                <h4 class="head admin"><?php echo __('Admin User');?></h4>
                <span class="subhead"><?php echo __('Your primary administrator account - you can add more users later.');?></span>
                <div class="row">
                    <label><?php echo __('First Name');?>:</label>
                    <input type="text" name="fname" size="45" tabindex="3" value="<?php echo ($info['fname'] ?? null); ?>">
                    <a class="tip" href="#first_name"><i class="icon-question-sign help-tip"></i></a>
                    <font class="error"><?php echo ($errors['fname'] ?? null); ?></font>
                </div>
                <div class="row">
                    <label><?php echo __('Last Name');?>:</label>
                    <input type="text" name="lname" size="45" tabindex="4" value="<?php echo ($info['lname'] ?? null); ?>">
                    <a class="tip" href="#last_name"><i class="icon-question-sign help-tip"></i></a>
                    <font class="error"><?php echo ($errors['lname'] ?? null); ?></font>
                </div>
                <div class="row">
                    <label><?php echo __('Email Address');?>:</label>
                    <input type="text" name="admin_email" size="45" tabindex="5" value="<?php echo ($info['admin_email'] ?? null); ?>">
                    <a class="tip" href="#email"><i class="icon-question-sign help-tip"></i></a>
                    <font class="error"><?php echo ($errors['admin_email'] ?? null); ?></font>
                </div>
                <div class="row">
                    <label><?php echo __('Username');?>:</label>
                    <input type="text" name="username" size="45" tabindex="6" value="<?php echo ($info['username'] ?? null); ?>" autocomplete="off">
                    <a class="tip" href="#username"><i class="icon-question-sign help-tip"></i></a>
                    <font class="error"><?php echo ($errors['username'] ?? null); ?></font>
                </div>
                <div class="row">
                    <label><?php echo __('Password');?>:</label>
                    <input type="password" name="passwd" size="45" maxlength="128" tabindex="7" value="<?php echo ($info['passwd'] ?? null); ?>" autocomplete="off">
                    <a class="tip" href="#password"><i class="icon-question-sign help-tip"></i></a>
                    <font class="error"><?php echo ($errors['passwd'] ?? null); ?></font>
                </div>
                <div class="row">
                    <label><?php echo __('Retype Password');?>:</label>
                    <input type="password" name="passwd2" size="45" maxlength="128" tabindex="8" value="<?php echo ($info['passwd2'] ?? null); ?>">
                    <a class="tip" href="#password2"><i class="icon-question-sign help-tip"></i></a>
                    <font class="error"><?php echo ($errors['passwd2'] ?? null); ?></font>
                </div>

                <h4 class="head database"><?php echo __('Database Settings');?></h4>
                <span class="subhead"><?php echo __('Database connection information');?> <font class="error"><?php echo ($errors['db'] ?? null); ?></font></span>
                <div class="row">
                    <label><?php echo __('MySQL Table Prefix');?>:</label>
                    <input type="text" name="prefix" size="45" tabindex="9" value="<?php echo $info['prefix']; ?>">
                    <a class="tip" href="#db_prefix"><i class="icon-question-sign help-tip"></i></a>
                    <font class="error"><?php echo ($errors['prefix'] ?? null); ?></font>
                </div>
                <div class="row">
                    <label><?php echo __('MySQL Hostname');?>:</label>
                    <input type="text" name="dbhost" size="45" tabindex="10" value="<?php echo $info['dbhost']; ?>">
                    <a class="tip" href="#db_host"><i class="icon-question-sign help-tip"></i></a>
                    <font class="error"><?php echo ($errors['dbhost'] ?? null); ?></font>
                </div>
                <div class="row">
                    <label><?php echo __('MySQL Database');?>:</label>
                    <input type="text" name="dbname" size="45" tabindex="11" value="<?php echo ($info['dbname'] ?? null); ?>">
                    <a class="tip" href="#db_schema"><i class="icon-question-sign help-tip"></i></a>
                    <font class="error"><?php echo ($errors['dbname'] ?? null); ?></font>
                </div>
                <div class="row">
                    <label><?php echo __('MySQL Username');?>:</label>
                    <input type="text" name="dbuser" size="45" tabindex="12" value="<?php echo ($info['dbuser'] ?? null); ?>">
                    <a class="tip" href="#db_user"><i class="icon-question-sign help-tip"></i></a>
                    <font class="error"><?php echo ($errors['dbuser'] ?? null); ?></font>
                </div>
                <div class="row">
                    <label><?php echo __('MySQL Password');?>:</label>
                    <input type="password" name="dbpass" size="45" tabindex="13" value="<?php echo ($info['dbpass'] ?? null); ?>">
                    <a class="tip" href="#db_password"><i class="icon-question-sign help-tip"></i></a>
                    <font class="error"><?php echo ($errors['dbpass'] ?? null); ?></font>
                </div>
                <br>
                <div id="bar">
                    <input class="btn" type="submit" value="<?php echo __('Install Now');?>" tabindex="14">
                </div>

                <input type="hidden" name="timezone" id="timezone"/>
            </form>
    </div>
    <div>
        <p><strong><?php echo __('Need Help?');?></strong> <?php echo __('We provide <u>professional installation services</u> and commercial support.');?> <a target="_blank" href="https://support.osticket.com.de"><?php echo __('Learn More!');?></a></p>
    </div>
    <div id="overlay"></div>
    <div id="loading">
        <h4><?php echo __('Doing stuff!');?></h4>
        <?php echo __('Please wait... while we install your new support ticket system!');?>
    </div>
