<?php $isEdit = !empty($service_group); ?>
<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/services/service_groups') ?>">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <form id="formGroup" class="form-horizontal">
                <input type="hidden" name="id" value="<?= $isEdit ? $service_group->id : '' ?>">
                <?= csrf_field() ?>
                <div class="row">
                    <div id="response-message" class="col-sm-offset-3 col-sm-5" style="margin-bottom:10px;"></div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Group Name</label>
                    <div class="col-sm-5">
                        <input type="text" name="group_name" class="form-control"
                               placeholder="Group Name"
                               value="<?= esc($service_group->group_name ?? '') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Image</label>
                    <div class="col-sm-5">
                        <div class="upload-wrapper">
                            <img src="<?= base_url(!empty($service_group->image) ? $service_group->image : 'assets/admin/img/default.png') ?>"
                                id="preview" class="img-thumbnail img-responsive">
                            <input type="file" name="image" id="image" accept="image/*">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Sort Order</label>
                    <div class="col-sm-5">
                        <input type="number" name="sort_order" class="form-control"
                               placeholder="Sort Order"
                               value="<?= esc($service_group->sort_order ?? 0) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Status</label>
                    <div class="col-sm-5">
                        <label class="radio-inline">
                            <input type="radio" name="status" value="1"
                                   <?= !$isEdit || $service_group->status != '0' ? 'checked' : '' ?>> Active
                        </label>
                        <label class="radio-inline">
                            <input type="radio" name="status" value="0"
                                   <?= $isEdit && $service_group->status == '0' ? 'checked' : '' ?>> Inactive
                        </label>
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
$(document).ready(function() {
    var isEdit = <?= $isEdit ? 'true' : 'false' ?>;

    $('#image').on('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = e => $('#preview').attr('src', e.target.result);
            reader.readAsDataURL(this.files[0]);
        }
    });

    $("#formGroup").validate({
        rules: {
            group_name: { required: true, minlength: 3 },
            sort_order: { required: true, number: true },
            image:      { required: function() { return !isEdit; } }
        },
        messages: {
            group_name: { required: "Please enter group name", minlength: "At least 3 characters" },
            image:      "Please upload an image"
        }
    });

    $('#formGroup').on('submit', function(e) {
        e.preventDefault();
        if (!$(this).valid()) return false;

        let formData = new FormData(this);
        $.ajax({
            url: '<?= base_url("admin/services/submit_service_group") ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            beforeSend: function() {
                $('#submitBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');
                $('#response-message').html('');
            },
            success: function(res) {
                var type = res.status ? 'success' : 'danger';
                $('#response-message').html(
                    '<div class="alert alert-' + type + ' alert-dismissible">' +
                    res.message +
                    '<button type="button" class="close" data-dismiss="alert">&times;</button></div>'
                ).fadeIn();

                if (res.status && !isEdit) {
                    $('#formGroup')[0].reset();
                    $('#preview').attr('src', '<?= base_url("assets/admin/img/default.png") ?>');
                }

                setTimeout(() => { $(".alert").fadeOut(); }, 5000);
            },
            error: function(xhr) {
                $('#response-message').html(
                    '<div class="alert alert-danger">Error: ' + xhr.status + ' ' + xhr.statusText + '</div>'
                );
            },
            complete: function() {
                $('#submitBtn').prop('disabled', false).html('<i class="fa fa-check-circle-o"></i> <?= $isEdit ? "Update" : "Submit" ?>');
            }
        });
    });
});
</script>