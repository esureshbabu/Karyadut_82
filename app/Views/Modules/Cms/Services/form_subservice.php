<?php
$isEdit = !empty($service);
$serviceId = (int) ($service['id'] ?? 0);
$servicePhoto = $service['photo'] ?? '';
$defaultImageUrl = base_url('assets/admin/img/default.png');
$previewImageUrl = $isEdit && $servicePhoto !== ''
    ? base_url('uploads/services/' . $servicePhoto)
    : $defaultImageUrl;
$submitLabel = $isEdit ? 'Update' : 'Submit';
$submitUrl = $isEdit
    ? base_url('admin/services/update_subservice/' . $serviceId)
    : base_url('admin/services/submit_subservice');
$features = [
    0 => 'Select feature',
    1 => 'Visible to customer app',
    2 => 'Visible to vendor app',
    3 => 'Visible to customer & Vendor app',
    4 => 'Laundry Services',
];
?>
<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/services/sub_service') ?>">
                    <i class="fa fa-mail-reply"></i> Back
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <form id="formSubservice" class="form-horizontal">
                <input type="hidden" name="id" value="<?= $serviceId ?>">
                <?= csrf_field() ?>

                <div class="row">
                    <div id="response-message" class="col-sm-offset-3 col-sm-5" style="margin-bottom:10px;"></div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Name</label>
                    <div class="col-sm-5">
                        <input type="text" name="sname" class="form-control"
                                placeholder="Subcategory Name"
                                value="<?= esc($service['name'] ?? '') ?>"
                                onkeyup="CheckName(this.value, 'subcategory', <?= $serviceId ?>)" autocomplete="off">
                        <p id="name_error" class="text-danger" style="margin:4px 0 0;font-size:12px;"></p>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">
                        Alias Name <small>(for Customer)</small>
                    </label>
                    <div class="col-sm-5">
                        <input type="text" name="alias_name" class="form-control"
                                placeholder="Alias Name"
                                value="<?= esc($service['alias_name'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Picture</label>
                    <div class="col-sm-5">
                        <div class="upload-wrapper">
                            <img src="<?= esc($previewImageUrl) ?>" id="preview" class="img-thumbnail img-responsive" alt="Subcategory image preview">
                            <input type="file" name="picture" id="picture" accept="image/*">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Feature</label>
                    <div class="col-sm-5">
                        <select name="features" class="form-control">
                            <?php foreach ($features as $val => $label): ?>
                                <option value="<?= $val ?>"
                                    <?= isset($service['features']) && $service['features'] == $val ? 'selected' : '' ?>>
                                    <?= esc($label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Status</label>
                    <div class="col-sm-5">
                        <label class="radio-inline">
                            <input type="radio" name="status" value="1"
                                    <?= !$isEdit || $service['status'] ? 'checked' : '' ?>> Active
                        </label>
                        <label class="radio-inline">
                            <input type="radio" name="status" value="0"
                                    <?= $isEdit && !$service['status'] ? 'checked' : '' ?>> Inactive
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Upload Image</label>
                    <div class="col-sm-5">
                        <label class="radio-inline">
                            <input type="radio" name="upload_image" value="1"
                                    <?= $isEdit && ($service['upload_image'] ?? '') == '1' ? 'checked' : '' ?>> Required
                        </label>
                        <label class="radio-inline">
                            <input type="radio" name="upload_image" value="0"
                                    <?= !$isEdit || ($service['upload_image'] ?? '') == '0' ? 'checked' : '' ?>> Not Required
                        </label>
                    </div>
                </div>

                <hr>
                <div class="form-group">
                    <div class="col-sm-offset-3 col-sm-5">
                        <button type="submit" id="submitBtn" class="btn btn-primary">
                            <i class="fa fa-check-circle-o"></i> <?= esc($submitLabel) ?>
                        </button>
                        <button type="reset" class="btn btn-danger">Clear</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?= view('Modules/Cms/Services/_shared') ?>

<script>
$(document).ready(function () {
    const isEdit = <?= json_encode($isEdit) ?>;
    const defaultImageUrl = <?= json_encode($defaultImageUrl) ?>;
    const previewImageUrl = <?= json_encode($previewImageUrl) ?>;
    const submitUrl = <?= json_encode($submitUrl) ?>;
    const submitLabel = <?= json_encode($submitLabel) ?>;

    function showMessage(type, message) {
        $('<div>', {
            class: 'alert alert-' + type + ' alert-dismissible',
            text: message || 'Unexpected response from server.'
        })
            .append('<button type="button" class="close" data-dismiss="alert">&times;</button>')
            .appendTo($('#response-message').empty())
            .fadeIn();
    }

    $('#picture').on('change', function () {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = e => $('#preview').attr('src', e.target.result);
            reader.readAsDataURL(this.files[0]);
        }
    });

    $('button[type="reset"]').on('click', function () {
        $('#preview').attr('src', isEdit ? previewImageUrl : defaultImageUrl);
        $('#name_error').text('');
        $('#response-message').empty();
    });

    $('#formSubservice').validate({
        rules: {
            sname: { required: true, minlength: 2 },
            picture: { required: function () { return !isEdit; } }
        },
        messages: {
            sname: {
                required:  "Please enter a subcategory name",
                minlength: "At least 2 characters required"
            },
            picture: { required: "Please upload a picture" }
        },
        errorElement: 'span',
        errorClass: 'help-block text-danger',
        highlight: function (element) {
            $(element).closest('.form-group').addClass('has-error');
        },
        unhighlight: function (element) {
            $(element).closest('.form-group').removeClass('has-error');
        }
    });

    $('#formSubservice').on('submit', function (e) {
        e.preventDefault();
        if (!$(this).valid()) return false;

        $.ajax({
            url: submitUrl,
            type: 'POST',
            data: new FormData(this),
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
                showMessage(type, res.message);

                if (res.status && !isEdit) {
                    $('#formSubservice')[0].reset();
                    $('#preview').attr('src', defaultImageUrl);
                }

                setTimeout(function () { $('.alert').fadeOut(); }, 5000);
            },
            error: function (xhr) {
                showMessage('danger', 'Error: ' + xhr.status + ' ' + xhr.statusText);
            },
            complete: function () {
                $('#submitBtn').prop('disabled', false)
                    .html('<i class="fa fa-check-circle-o"></i> ' + submitLabel);
            }
        });
    });
});
</script>
