<?php
defined('BASEPATH') or exit("No direct script allowed");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title><!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- Popper JS -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container">
        <div class="row mt-5">
            <div class="col-md-6 ">

            <?php $attr = array('type'=>'text', 'class'=>'form-control', 'name'=>'username', 'placeholder'=>'Enter the user name','value'=>'bhagya'); ?>

                <?php echo form_open('homecontroller'); ?>
                <?php echo form_input($attr); ?>
                <?php echo form_password(['class'=>'form-control', 'onclick'=>'myFunction']); ?>
                <?php echo form_submit('Submit'); ?>
                <?php echo form_close(); ?>
                <!-- <form action="" method="post">
                    <input type="text" class="form-control" name="username" placeholder="Enter the user name">
                </form> -->
            </div>
        </div>
    </div>
</body>
</html>

<script>
    function myFunction() {
        alert("Hi");
    }
</script>