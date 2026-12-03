<?php
if(!defined('OSTCLIENTINC') || !$faq  || !$faq->isPublished()) die('Access Denied');

$category=$faq->getCategory();

?>
<div class="row">
<div class="span8">

<h1><?php echo __('Frequently Asked Question');?></h1>
<div id="breadcrumbs" style="padding-top:2px;">
    <a href="index.php"><?php echo __('All Categories');?></a>
    &raquo; <a href="faq.php?cid=<?php echo $category->getId(); ?>"><?php
// Anpassung Anfang: escape output (XSS)
/*
    echo $category->getFullName(); ?></a>
*/
    echo Format::htmlchars($category->getFullName()); ?></a>
<?php // Anpassung Ende: escape output (XSS) ?>
</div>

<div class="faq-content">
<div class="article-title flush-left">
<?php // Anpassung Anfang: escape output (XSS)
/*
<?php echo $faq->getLocalQuestion() ?>
*/ ?>
<?php echo Format::htmlchars($faq->getLocalQuestion()) ?>
<?php // Anpassung Ende: escape output (XSS) ?>
</div>
<div class="faded"><?php echo sprintf(__('Last Updated %s'),
    Format::relativeTime(Misc::db2gmtime($faq->getUpdateDate()))); ?></div>
<br/>
<div class="thread-body bleed">
<?php echo $faq->getLocalAnswerWithImages(); ?>
</div>
</div>
</div>

<div class="span4 pull-right">
<div class="sidebar">
<div class="searchbar">
    <form method="get" action="faq.php">
    <input type="hidden" name="a" value="search"/>
    <input type="text" name="q" class="search" placeholder="<?php
        echo __('Search our knowledge base'); ?>"/>
    <input type="submit" style="display:none" value="<?php echo __('Search'); ?>"/>
    </form>
</div>
<div class="content"><?php
    if ($attachments = $faq->getLocalAttachments()->all()) { ?>
<section>
    <strong><?php echo __('Attachments');?>:</strong>
<?php foreach ($attachments as $att) { ?>
    <div>
    <a href="<?php echo $att->file->getDownloadUrl(['id' => $att->getId()]);
    ?>" class="no-pjax">
        <i class="icon-file"></i>
        <?php echo Format::htmlchars($att->getFilename()); ?>
    </a>
    </div>
<?php } ?>
</section>
<?php }
if ($faq->getHelpTopics()->count()) { ?>
<section>
    <strong><?php echo __('Help Topics'); ?></strong>
<?php foreach ($faq->getHelpTopics() as $T) { ?>
<?php // Anpassung Anfang: escape output (XSS)
/*
    <div><?php echo $T->topic->getFullName(); ?></div>
*/ ?>
    <div><?php echo Format::htmlchars($T->topic->getFullName()); ?></div>
<?php // Anpassung Ende: escape output (XSS) ?>
<?php } ?>
</section>
<?php }
?></div>
</div>
</div>

</div>
