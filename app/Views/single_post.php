<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h1><?=$simple_title?></h1>  
<?php if($post) : ?>
<a href="/blog/delete/<?=$post['post_id']?>" class="btn btn-danger">Delete Post</a>
<a href="/blog/edit/<?=$post['post_id']?>" class="btn btn-primary">Edit Post</a>
<?php endif ?>
<?= $this->endSection() ?>