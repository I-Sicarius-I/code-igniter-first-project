<?= $this->extend('layouts/main') ?>

<?= $this->section('content'); ?>
<h1><?=$simple_title?></h1>  

<div class="row">
    <div class="col-12 col-md-8 offset-md-w">
        <form method="post" action="/blog/edit/<?=$post['post_id']?>">
            <div class="mb-3">
                <label for="" class="form-label">Title</label>
                <input
                    type="text"
                    name="post_title"
                    value="<?=$post['post_title']?>"
                    id=""
                    class="form-control"
                    placeholder=""
                    aria-describedby="helpId"
                />
                <small id="helpId" class="text-body-secondary">Type title of the post</small>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Content</label>
                <textarea class="form-control" name="post_content" id="" rows="3" value="<?=$post['post_content']?>"></textarea>
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-success btn-small">Update</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>