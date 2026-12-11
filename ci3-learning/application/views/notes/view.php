<?php

    $this->load->helper('dbresult');
    print_result($note);
?>


<p><?php echo htmlspecialchars($note['body']); ?></p>
<p><a href="<?php echo site_url('notes'); ?>">Back to All Notes</a></p>