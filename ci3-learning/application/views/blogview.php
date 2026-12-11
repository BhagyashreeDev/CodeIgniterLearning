<html>
    <head>
        <title><?php echo $title; ?></title>
    </head>
    <body>
        <h1><?php echo $heading; ?></h1>
        <h3>My Todo List</h3>
        <ul>
            <?php foreach($todo_list as $item): ?>
                <li><?php echo $item; ?></li>
            <?php endforeach; ?>
        </ul>
        <h3>My lat 1 entry</h3>
        <br>
        <?php print_r($entries); ?>
        <h3>All entries</h3>
        <br>
        <?php print_r($all-entries); ?>
    </body>
</html>