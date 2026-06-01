<?php $isEdit = !empty($result); ?>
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
            <form id="formSlide" class="form-horizontal">
                <input type="hidden" name="id" value="<?= $isEdit ? $result->id : '' ?>">
                <?= csrf_field() ?>
                <div class="row">
                    <div id="response-message" class="col-sm-offset-3 col-sm-5" style="margin-bottom:10px;"></div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Title</label>
                    <div class="col-sm-5">
                        <input type="text" name="name" class="form-control"
                               placeholder="Enter Title"
                               value="<?= esc($result->name ?? '') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Type</label>
                    <div class="col-sm-5">
                        <select name="type" class="form-control">
                            <?php
                            $types = [
                                1 => 'Customer',
                                2 => 'Vendor',
                                3 => 'Laundry',
                                4 => 'Customer Footer',
                                5 => 'Vendor Footer',
                                6 => 'Store',
                            ];
                            foreach ($types as $val => $label): ?>
                                <option value="<?= $val ?>"
                                    <?= ($isEdit && $result->type == $val) ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Picture</label>
                    <div class="col-sm-5">
                        <div class="upload-wrapper">
                            <img src="<?= base_url(!empty($result->picture) ? $result->picture : 'assets/admin/img/default.png') ?>"
                                 id="preview" class="img-thumbnail img-responsive">
                            <input type="file" name="picture" id="picture" accept="image/*">
                        </div>
                    </div>
                </div>

                <hr>
                <div class="form-group">
                    <div class="col-sm-offset-3 col-sm-5">
                        <button type="submit" id="submitBtn" class="btn btn-primary">
                            <i class="fa fa-check-circle-o"></i> <?= $isEdit ? 'Update' : 'Submit' ?>
                        </button>
                        <button type="reset" class="btn btn-danger">Clear</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    var isEdit = <?= $isEdit ? 'true' : 'false' ?>;

    // Image preview on file change
    $('#picture').on('change', function () {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = e => $('#preview').attr('src', e.target.result);
            reader.readAsDataURL(this.files[0]);
        }
    });

    // jQuery Validate
    $("#formSlide").validate({
        rules: {
            name:    { required: true, minlength: 2 },
            type:    { required: true },
            picture: { required: function () { return !isEdit; } }
        },
        messages: {
            name:    { required: "Please enter a title", minlength: "At least 2 characters" },
            picture: { required: "Please upload a picture" }
        }
    });

    // AJAX submit
    $('#formSlide').on('submit', function (e) {
        e.preventDefault();
        if (!$(this).valid()) return false;

        let formData = new FormData(this);
        $.ajax({
            url: '<?= base_url("admin/slides/submit") ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            beforeSend: function () {
                $('#submitBtn').prop('disabled', true)
                    .html('<i class="fa fa-spinner fa-spin"></i> Saving...');
                $('#response-message').html('');
            },
            success: function (res) {
                var type = res.status ? 'success' : 'danger';
                $('#response-message').html(
                    '<div class="alert alert-' + type + ' alert-dismissible">' +
                    res.message +
                    '<button type="button" class="close" data-dismiss="alert">&times;</button></div>'
                ).fadeIn();

                if (res.status && !isEdit) {
                    $('#formSlide')[0].reset();
                    $('#preview').attr('src', '<?= base_url("assets/admin/img/default.png") ?>');
                }

                setTimeout(() => { $(".alert").fadeOut(); }, 5000);
            },
            error: function (xhr) {
                $('#response-message').html(
                    '<div class="alert alert-danger">Error: ' + xhr.status + ' ' + xhr.statusText + '</div>'
                );
            },
            complete: function () {
                $('#submitBtn').prop('disabled', false)
                    .html('<i class="fa fa-check-circle-o"></i> <?= $isEdit ? "Update" : "Submit" ?>');
            }
        });
    });
});
</script>