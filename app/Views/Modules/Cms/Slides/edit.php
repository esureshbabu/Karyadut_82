<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/slides') ?>">
                    <i class="fa fa-mail-reply"></i> Back
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="box-body">
                <form id="formSlide" class="form-horizontal" method="post"
                      action="<?= base_url('admin/slides/update/' . $result->id) ?>"
                      enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="row">
                        <div class="col-md-6">

                            <div class="form-group">
                                <label class="col-sm-3 control-label">Title</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" name="name"
                                           placeholder="Enter Title" value="<?= esc($result->name) ?>">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-3 control-label">Type</label>
                                <div class="col-sm-8">
                                    <select class="form-control" name="type">
                                        <?php
                                        $types = [1=>'Customer', 2=>'Vendor', 3=>'Laundry',
                                                  4=>'Customer Footer', 5=>'Vendor Footer', 6=>'Store'];
                                        foreach ($types as $val => $label): ?>
                                            <option value="<?= $val ?>"
                                                <?= $result->type == $val ? 'selected' : '' ?>>
                                                <?= $label ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-3 control-label">Picture</label>
                                <div class="col-sm-5">
                                    <label class="btn btn-primary">
                                        <input type="file" name="picture" onchange="getPicture(this)"
                                               style="display:none;">
                                        Upload Picture
                                    </label>
                                </div>
                                <div class="col-sm-3">
                                    <img src="<?= base_url(!empty($result->picture) ? $result->picture : 'assets/admin/img/preview.png') ?>"
                                         id="preview" class="img-thumbnail" style="max-height:80px;">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-3"></label>
                                <div class="col-sm-8">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-check-circle-o"></i> Update
                                    </button>
                                    <button type="reset" class="btn btn-danger">Clear</button>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function getPicture(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) { $('#preview').attr('src', e.target.result); };
        reader.readAsDataURL(input.files[0]);
    }
}

$(document).ready(function() {
    $('#formSlide').validate({
        errorPlacement: function(error, element) { element.after(error); },
        rules: { name: 'required' },
        messages: { name: 'Please enter a title' }
    });
});
</script>