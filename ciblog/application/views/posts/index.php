<h2><?= $title ?></h2>

<?php foreach($posts as $post) : ?>
    <h3><?php echo $post['title']; ?></h3>
    <div class="row">
        <div class="col-md-3">
            <?php $img = !empty($post['post_image']) ? $post['post_image'] : 'noimage.jpg'; ?>
            <img class="post-thumb thumbnail " src="<?php echo site_url('assets/images/posts/'.$img);?>" alt="post_image">
        </div>
        <div class="col-md-9">
            <small class="post-date">Posted on: <?php echo $post['created_at']; ?> in <strong><?php echo $post['name']; ?></strong> </small><br>
            <?php echo word_limiter($post['body'], 60); ?><br><br>
            <p><a class="btn btn-default" href="<?php echo site_url('/posts/'.$post['slug']); ?>">Read more</a></p>
        </div>
    </div>
<?php endforeach; ?>