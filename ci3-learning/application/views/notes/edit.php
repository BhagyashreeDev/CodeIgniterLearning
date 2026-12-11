<?php echo validation_errors(); ?>

<?php echo form_open('notes/edit/' . $note['id']); ?>

    <label for="title">Title</label><br>
    <input type="text" name="title" id="title" value="<?php echo set_value('title', $note['title']); ?>"><br><br>

    <label for="body">Body</label><br>
    <textarea name="body" id="body" rows="5" cols="40"><?php echo set_value('body', $note['body']); ?></textarea><br><br>

    <input type="submit" name="submit" value="Update Note">

</form>

<p><a href="<?php echo site_url('notes'); ?>">Back to All Notes</a></p>