<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/cms') ?>">
                    <i class="fa fa-mail-reply"></i> Back
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <form method="post" class="form" action="<?= base_url('admin/cms/update') ?>"
                  id="formCms">
                <?= csrf_field() ?>
                <input type="hidden" name="cms_id" value="<?= $cms['id'] ?>">

                <div class="form-group row">
                    <label class="col-sm-2 control-label">Title</label>
                    <div class="col-sm-10">
                        <input type="text" name="title" class="form-control"
                               value="<?= esc($cms['title']) ?>" placeholder="Enter title">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 control-label">Description</label>
                    <div class="col-sm-10">
                        <textarea name="description" id="editor" class="form-control"
                                  rows="10"><?= $cms['description'] ?></textarea>
                    </div>
                </div>

                <hr>
                <div class="form-group row">
                    <div class="col-sm-offset-2 col-sm-10">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-check-circle-o"></i> Update
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#editor').summernote({ height: 300 });

    $("#formCms").validate({
        rules: { title: "required", description: "required" },
        messages: { title: "Please enter title", description: "Please enter description" }
    });
});
</script>