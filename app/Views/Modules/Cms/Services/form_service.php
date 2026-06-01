<?php $isEdit = !empty($service); ?>
<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/services') ?>">
                    <i class="fa fa-mail-reply"></i> Back
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <form id="formService" class="form-horizontal">
                <input type="hidden" name="id" value="<?= $isEdit ? $service->id : '' ?>">
                <?= csrf_field() ?>

                <div class="row">
                    <div id="response-message" class="col-sm-offset-3 col-sm-5" style="margin-bottom:10px;"></div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Name</label>
                    <div class="col-sm-5">
                        <input type="text" name="sname" class="form-control"
                                placeholder="Category Name"
                                value="<?= esc($service->name ?? '') ?>"
                                onkeyup="CheckName(this.value, 'services', <?= (int) ($service->id ?? 0) ?>)" autocomplete="off">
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
                                value="<?= esc($service->alias_name ?? '') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Picture</label>
                    <div class="col-sm-5">
                        <div class="upload-wrapper">
                            <img src="<?= base_url($isEdit && !empty($service->photo)
                                ? 'uploads/services/' . $service->photo
                                : 'assets/admin/img/default.png') ?>"
                                    id="preview" class="img-thumbnail img-responsive">
                            <input type="file" name="picture" id="picture" accept="image/*">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Group</label>
                    <div class="col-sm-5">
                        <select name="group" class="form-control">
                            <option value="">Select Group</option>
                            <?php foreach ($groups as $group): ?>
                                <option value="<?= $group['id'] ?>"
                                    <?= isset($service->group_id) && $service->group_id == $group['id'] ? 'selected' : '' ?>>
                                    <?= esc($group['group_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Feature</label>
                    <div class="col-sm-5">
                        <?php
                        $features = [
                            0 => 'Select feature',
                            1 => 'Visible to customer app',
                            2 => 'Visible to vendor app',
                            3 => 'Visible to customer & Vendor app',
                            4 => 'Laundry Services',
                        ];
                        ?>
                        <select name="features" class="form-control">
                            <?php foreach ($features as $val => $label): ?>
                                <option value="<?= $val ?>"
                                    <?= isset($service->features) && $service->features == $val ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Subcategory</label>
                    <div class="col-sm-5">
                        <?php $selectedIds = array_column($selected_subcategory ?? [], 'subcategory_id'); ?>
                        <select class="form-control select2" name="subcategory[]" multiple>
                            <?php foreach ($subcategory as $sub): ?>
                                <option value="<?= $sub['id'] ?>"
                                    <?= in_array($sub['id'], $selectedIds) ? 'selected' : '' ?>>
                                    <?= esc($sub['name']) ?>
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
                                    <?= !$isEdit || $service->status ? 'checked' : '' ?>> Active
                        </label>
                        <label class="radio-inline">
                            <input type="radio" name="status" value="0"
                                    <?= $isEdit && !$service->status ? 'checked' : '' ?>> Inactive
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Upload Image</label>
                    <div class="col-sm-5">
                        <label class="radio-inline">
                            <input type="radio" name="upload_image" value="1"
                                    <?= $isEdit && ($service->upload_image ?? '') == '1' ? 'checked' : '' ?>> Required
                        </label>
                        <label class="radio-inline">
                            <input type="radio" name="upload_image" value="0"
                                    <?= !$isEdit || ($service->upload_image ?? '') == '0' ? 'checked' : '' ?>> Not Required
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

<?= view('Modules/Cms/Services/_shared') ?>

<script>
$(document).ready(function () {
    var isEdit = <?= $isEdit ? 'true' : 'false' ?>;

    // --- Image preview on file change ---
    $('#picture').on('change', function () {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = e => $('#preview').attr('src', e.target.result);
            reader.readAsDataURL(this.files[0]);
        }
    });

    // --- Reset preview on Clear ---
    $('button[type="reset"]').on('click', function () {
        $('#preview').attr('src', '<?= base_url("assets/admin/img/default.png") ?>');
        $('#name_error').text('');
        $('#response-message').html('');
    });

    // --- jQuery Validate ---
    $("#formService").validate({
        rules: {
            sname:    { required: true, minlength: 2 },
            group:    { required: true },
            features: { required: true, min: 1 },
            picture:  { required: function () { return !isEdit; } }
        },
        messages: {
            sname: {
                required:  "Please enter a category name",
                minlength: "At least 2 characters required"
            },
            group:    { required: "Please select a group" },
            features: { required: "Please select a feature" },
            picture:  { required: "Please upload a picture" }
        },
        errorElement: 'span',
        errorClass: 'help-block text-danger',
        highlight: function (element) {
            $(element).closest('.form-group').addClass('has-error');
        },
        unhighlight: function (element) {
            $(element).closest('.form-group').removeClass('has-error');
        },
        errorPlacement: function (error, element) {
            // Place error after select2 wrapper or the element itself
            if (element.hasClass('select2')) {
                error.insertAfter(element.next('.select2-container'));
            } else {
                error.insertAfter(element);
            }
        }
    });

    // --- AJAX submit ---
    $('#formService').on('submit', function (e) {
        e.preventDefault();
        if (!$(this).valid()) return false;

        let formData = new FormData(this);

        $.ajax({
            url: isEdit
                ? '<?= base_url("admin/services/update_service/") ?>' + $('input[name="id"]').val()
                : '<?= base_url("admin/services/submit_service") ?>',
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
                    $('#formService')[0].reset();
                    $('#preview').attr('src', '<?= base_url("assets/admin/img/default.png") ?>');
                    // Reset select2 if used
                    $('select.select2').val(null).trigger('change');
                }

                setTimeout(function () { $(".alert").fadeOut(); }, 5000);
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
