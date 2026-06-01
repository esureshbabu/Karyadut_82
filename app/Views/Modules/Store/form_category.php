<?php $isEdit = !empty($rec); ?>
<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/store/categories') ?>">
                    <i class="fa fa-mail-reply"></i> Back
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="box-body">
                <form id="formCategory" class="form-horizontal">
                    <input type="hidden" name="id" value="<?= $isEdit ? $rec->id : '' ?>">
                    <div class="row">
                        <div id="response-message" class="col-sm-offset-3 col-sm-5" style="margin-bottom:10px;"></div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-3 control-label">Name</label>
                        <div class="col-sm-5">
                            <input type="text" class="form-control" name="name"
                                   placeholder="Enter Title"
                                   value="<?= esc($rec->name ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-3 control-label">Image</label>
                        <div class="col-sm-8">
                            <img src="<?= base_url(!empty($rec->image) ? $rec->image : 'assets/admin/img/default.png') ?>"
                                 id="preview" class="img-thumbnail" style="max-height:80px;display:block;margin-bottom:8px;">
                            <input type="file" name="image" id="image" accept="image/*">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-3 control-label">Status</label>
                        <?php $status = isset($rec->status) && $rec->status == 0 ? 0 : 1; ?>
                        <div class="col-sm-5">
                            <label class="radio-inline">
                                <input type="radio" name="status" value="1" <?= $status ? 'checked' : '' ?>> Active
                            </label>
                            <label class="radio-inline">
                                <input type="radio" name="status" value="0" <?= !$status ? 'checked' : '' ?>> Inactive
                            </label>
                        </div>
                    </div>

                    <hr>
                    <div class="form-group">
                        <label class="col-sm-3"></label>
                        <div class="col-sm-5">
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
</div>

<script>
var isEdit = <?= $isEdit ? 'true' : 'false' ?>;

$(function() {
    $('#formCategory').validate({
        rules: {
            name:  { required: true },
            image: { required: function() { return !isEdit; } }
        },
        messages: {
            name:  "Please enter a title",
            image: "Please upload a valid image"
        }
    });

    $('#image').on('change', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = e => $('#preview').attr('src', e.target.result);
            reader.readAsDataURL(this.files[0]);
        }
    });

    $('#formCategory').on('submit', function(e) {
        e.preventDefault();
        if (!$(this).valid()) return false;

        let formData = new FormData(this);
        $.ajax({
            url: '<?= base_url("admin/store/submit_category") ?>',
            type: 'post', data: formData,
            processData: false, contentType: false, dataType: "json",
            beforeSend: function() {
                $('#submitBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');
                $('#response-message').html('');
            },
            success: function(res) {
                var type = res.status ? 'success' : 'danger';
                $('#response-message').html(
                    '<div class="alert alert-' + type + ' alert-dismissible">' + res.message +
                    '<button type="button" class="close" data-dismiss="alert">&times;</button></div>'
                ).fadeIn();
                if (res.status && !isEdit) {
                    $('#formCategory')[0].reset();
                    $('#preview').attr('src', '<?= base_url("assets/admin/img/default.png") ?>');
                }
                setTimeout(function() { $(".alert").fadeOut(); }, 5000);
            },
            error: function(xhr) {
                $('#response-message').html(
                    '<div class="alert alert-danger">Error: ' + xhr.status + ' ' + xhr.statusText + '</div>'
                );
            },
            complete: function() {
                $('#submitBtn').prop('disabled', false).html(
                    '<i class="fa fa-check-circle-o"></i> <?= $isEdit ? "Update" : "Submit" ?>'
                );
            }
        });
    });
});
</script>