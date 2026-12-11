<?php
    $this->load->helper('dbresult');
    print_result($notes);
?>

<?php foreach($notes as $note): ?>
    <h3><?php echo htmlspecialchars($note['title']); ?></h3>
    <p><?php echo htmlspecialchars($note['body']); ?></p>
    <p><a href="<?php echo site_url('notes/'.$note['slug']); ?>">Read Note</a></p>
    <a href="<?php echo site_url('notes/edit/' . $note['id']); ?>">Edit</a>
    <hr>
<?php endforeach; ?>