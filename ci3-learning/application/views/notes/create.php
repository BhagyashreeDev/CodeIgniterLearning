<!-- Print any validation errors (empty on first load) -->
<?php echo validation_errors(); ?>

<!-- Opens <form action=".../notes/create" method="post"> -->
<?php echo form_open('notes/create'); ?>

    <label for="title">Title</label><br>
    <input type="text" name="title" id="title" value="<?php echo set_value('title'); ?>"><br><br>

    <label for="body">Body</label><br>
    <textarea name="body" id="body" rows="5" cols="40"><?php echo set_value('body'); ?></textarea><br><br>

    <input type="submit" name="submit" value="Create Note">

</form>

<p><a href="<?php echo site_url('notes'); ?>">Back to All Notes</a></p>