<?php $isEdit = !empty($rec); ?>
<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/store/items') ?>">
                    <i class="fa fa-mail-reply"></i> Back
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="box-body">
                <form id="itemForm" class="form-horizontal">
                    <input type="hidden" name="id" value="<?= $isEdit ? $rec->id : '' ?>">
                    <div class="row">
                        <div id="response-message" class="col-sm-offset-3 col-sm-5" style="margin-bottom:10px;"></div>
                    </div>

                    <!-- Category -->
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Category</label>
                        <div class="col-sm-5">
                            <select name="category_id" class="form-control" required>
                                <option value="">-- Select Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"
                                        <?= $isEdit && $rec->category_id == $cat['id'] ? 'selected' : '' ?>>
                                        <?= esc($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Name -->
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Item Name</label>
                        <div class="col-sm-5">
                            <input type="text" class="form-control" name="name"
                                   placeholder="Enter Item Name"
                                   value="<?= esc($rec->name ?? '') ?>">
                        </div>
                    </div>

                    <!-- Code -->
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Item Code</label>
                        <div class="col-sm-5">
                            <input type="text" class="form-control" name="code"
                                   placeholder="Enter Item Code"
                                   value="<?= esc($rec->code ?? '') ?>">
                        </div>
                    </div>

                    <!-- Images -->
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Images</label>
                        <div class="col-sm-8">
                            <div id="image-container" class="row">
                                <?php
                                $images = !empty($rec->images)
                                    ? $rec->images
                                    : [['id' => 0, 'sort_id' => 0, 'image' => 'assets/admin/img/default.png']];
                                foreach ($images as $key => $image):
                                    $imgSrc = is_array($image) ? $image['image'] : $image->image;
                                    $imgId  = is_array($image) ? $image['id'] : $image->id;
                                    $sortId = is_array($image) ? $image['sort_id'] : $image->sort_id;
                                ?>
                                    <input type="hidden" name="image_id[<?= $sortId ?>]" value="<?= $imgId ?>">
                                    <div class="col-sm-3 upload-wrapper text-center" data-sort="<?= $sortId ?>">
                                        <img src="<?= base_url($imgSrc) ?>"
                                             class="img-thumbnail preview" style="max-width:100%;">
                                        <input type="file" name="images[<?= $sortId ?>]"
                                               class="image-input" accept="image/*" style="margin-top:5px;">
                                        <?php if (!empty($imgId) && $key != 0): ?>
                                            <button type="button" class="btn btn-danger btn-xs delete-image"
                                                    data-id="<?= $imgId ?>">Delete</button>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                                <div class="col-sm-3 text-center" id="add-image-btn" style="cursor:pointer;">
                                    <div class="img-thumbnail" style="padding:33px 20px;border:2px dashed #ccc;">
                                        <span style="font-size:20px;color:#888;">+ Add</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quantity -->
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Quantity</label>
                        <div class="col-sm-5">
                            <input type="text" class="form-control" name="quantity"
                                   placeholder="Enter Quantity"
                                   value="<?= esc($rec->quantity ?? '') ?>">
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Price</label>
                        <div class="col-sm-5">
                            <input type="number" step="0.01" class="form-control"
                                   name="price" id="price" placeholder="Enter Price"
                                   value="<?= esc($rec->price ?? '') ?>">
                        </div>
                    </div>

                    <!-- Discount -->
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Discount</label>
                        <div class="col-sm-5">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="input-group">
                                        <input type="number" step="1" min="0" max="100"
                                               class="form-control" name="discount" id="discount"
                                               placeholder="Discount"
                                               value="<?= esc($rec->discount ?? '') ?>">
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <input type="number" class="form-control"
                                           name="discounted_price" id="discounted_price"
                                           placeholder="Discounted Price"
                                           value="<?= esc($rec->discounted_price ?? '') ?>" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label class="col-sm-3 control-label">Description</label>
                        <div class="col-sm-5">
                            <textarea class="form-control" name="description" rows="3"
                                      placeholder="Enter Description"><?= esc($rec->description ?? '') ?></textarea>
                        </div>
                    </div>

                    <!-- Status -->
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

function showMessage(type, msg) {
    var html = '<div class="alert alert-' + type + ' alert-dismissible" role="alert">' +
        '<button type="button" class="close" data-dismiss="alert">&times;</button>' + msg + '</div>';
    $('#response-message').html(html).fadeIn();
    $('html, body').animate({ scrollTop: $('#response-message').offset().top - 50 }, 600);
    setTimeout(function() { $(".alert").fadeOut(); }, 5000);
}

$(document).ready(function() {
    // Discount calculator
    function calcDiscounted() {
        var price    = parseFloat($("#price").val()) || 0;
        var discount = parseFloat($("#discount").val()) || 0;
        if (price > 0 && discount >= 0 && discount <= 100) {
            $("#discounted_price").val(Math.round(price - (price * discount / 100)));
        } else {
            $("#discounted_price").val('');
        }
    }
    $("#price, #discount").on("input", calcDiscounted);

    // Image preview
    $(document).on("change", ".image-input", function() {
        var input = this;
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) { $(input).siblings(".preview").attr("src", e.target.result); };
            reader.readAsDataURL(input.files[0]);
        }
    });

    // Get next sort_id
    function getNextSortId() {
        var used = [];
        $("#image-container .upload-wrapper[data-sort]").each(function() {
            used.push(parseInt($(this).data("sort")));
        });
        used = used.sort(function(a, b) { return a - b; });
        for (var i = 0; i < used.length; i++) {
            if (used[i] !== i) return i;
        }
        return used.length;
    }

    // Add image
    $("#add-image-btn").on("click", function() {
        var sortId = getNextSortId();
        var html = '<div class="col-sm-3 upload-wrapper text-center" data-sort="' + sortId + '">' +
            '<img src="<?= base_url("assets/admin/img/default.png") ?>" class="img-thumbnail preview" style="max-width:100%;">' +
            '<input type="hidden" name="image_id[' + sortId + ']" value="0">' +
            '<input type="file" name="images[' + sortId + ']" class="image-input" accept="image/*" style="margin-top:5px;">' +
            '<button type="button" class="btn btn-danger btn-xs delete-image" data-id="0">Delete</button>' +
            '</div>';
        $(html).insertBefore("#add-image-btn");
    });

    // Delete image
    $(document).on("click", ".delete-image", function() {
        var btn = $(this), id = btn.data("id");
        if (id > 0) {
            confirmAndDelete({
                url: "<?= base_url('admin/store/delete_image') ?>",
                data: { id: id },
                rowElement: btn.closest(".upload-wrapper")
            });
        } else {
            btn.closest(".upload-wrapper").remove();
        }
    });

    // Validate + Submit
    $('#itemForm').validate({
        rules: {
            category_id:  { required: true },
            name:         { required: true },
            code:         { required: true },
            quantity:     { required: true },
            price:        { required: true, number: true, min: 0.01 },
            discount:     { required: true, number: true, min: 0, max: 100 },
            description:  { required: true }
        },
        messages: {
            category_id: "Please select a category",
            name:        "Please enter item name",
            code:        "Please enter item code",
            quantity:    "Please enter quantity",
            price:       "Please enter valid price",
            discount:    "Please enter discount (0-100)",
            description: "Please enter description"
        },
        errorElement: "span",
        errorClass: "help-block",
        highlight: function(el) { $(el).closest('.form-group').addClass('has-error'); },
        unhighlight: function(el) { $(el).closest('.form-group').removeClass('has-error'); },
        errorPlacement: function(error, element) {
            if (element.attr("name") === "discount") {
                error.insertAfter(element.closest('.input-group'));
            } else {
                error.insertAfter(element);
            }
        }
    });

    $('#itemForm').on('submit', function(e) {
        e.preventDefault();
        if (!$(this).valid()) return false;

        var formData = new FormData(this);
        $.ajax({
            url: '<?= base_url("admin/store/submit_item") ?>',
            type: 'post', data: formData,
            processData: false, contentType: false, dataType: "json",
            beforeSend: function() {
                $('#submitBtn').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');
                $('#response-message').html('');
            },
            success: function(res) {
                showMessage(res.status ? "success" : "danger", res.message);
                if (res.status && !isEdit) {
                    $('#itemForm')[0].reset();
                    $('#image-container .upload-wrapper[data-sort]').each(function() {
                        $(this).find('img.preview').attr('src', '<?= base_url("assets/admin/img/default.png") ?>');
                        $(this).find('input[type="file"]').val('');
                    });
                }
            },
            error: function(xhr) {
                showMessage("danger", "Error: " + xhr.status + " " + xhr.statusText);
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