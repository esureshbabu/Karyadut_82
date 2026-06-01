<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
        </div>
        <div class="ibox-content">
            <div class="row">
                <div class="col-md-8">
                    <form id="formVendor" class="form-horizontal" method="post"
                          action="<?= base_url('admin/vendors/update/' . $vendor->id) ?>"
                          enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <?php
                        $fields = [
                            ['label' => 'Name',            'name' => 'name',           'value' => $vendor->name],
                            ['label' => 'Mobile Number',   'name' => 'phone',          'value' => $vendor->phone],
                            ['label' => 'Business Name',   'name' => 'bname',          'value' => $vendor->business_name],
                            ['label' => 'Experience Years','name' => 'experience_yrs', 'value' => $vendor->experience_yrs],
                            ['label' => 'Aadhar Number',   'name' => 'adhar_no',       'value' => $vendor->adhar_no],
                            ['label' => 'Reg. Fee',        'name' => 'reg_fee',        'value' => $vendor->reg_fee],
                            ['label' => 'Per Booking Fee', 'name' => 'per_booking_fee','value' => $vendor->per_booking_fee],
                        ];
                        foreach ($fields as $f): ?>
                            <div class="form-group">
                                <label class="col-sm-3 control-label"><?= $f['label'] ?></label>
                                <div class="col-sm-8">
                                    <input type="text" name="<?= $f['name'] ?>" class="form-control"
                                           value="<?= esc($f['value']) ?>">
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Address</label>
                            <div class="col-sm-8">
                                <textarea name="address" class="form-control"><?= esc($vendor->address) ?></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">About Business</label>
                            <div class="col-sm-8">
                                <textarea name="about_business" class="form-control"><?= esc($vendor->about_business) ?></textarea>
                            </div>
                        </div>

                        <!-- City -->
                        <div class="form-group">
                            <label class="col-sm-3 control-label">City</label>
                            <div class="col-sm-8">
                                <?php $selectedCities = array_column($select_city, 'city_id'); ?>
                                <select class="form-control select2" name="city[]" multiple>
                                    <?php foreach ($city as $c): ?>
                                        <option value="<?= $c['id'] ?>"
                                            <?= in_array($c['id'], $selectedCities) ? 'selected' : '' ?>>
                                            <?= esc($c['city']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Category + Subcategory -->
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Category</label>
                            <div class="col-sm-9">
                                <?php $selectedCats = array_column($select_category, 'category_id'); ?>
                                <select class="form-control select2" name="category[]" id="category" multiple>
                                    <?php foreach ($category as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"
                                            <?= in_array($cat['id'], $selectedCats) ? 'selected' : '' ?>>
                                            <?= esc($cat['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <table id="customers" class="group" style="width:100%;margin-top:10px;">
                                    <tr><th>Category</th><th>Subcategory</th></tr>
                                    <?php foreach ($selected_val as $catId => $v): ?>
                                        <?php if (isset($v['list'])): ?>
                                            <tr id="group_row_<?= $v['item']['category_id'] ?>">
                                                <td><?= esc($v['item']['category_name']) ?></td>
                                                <td>
                                                    <select class="form-control select2"
                                                            name="subcategory_<?= $v['item']['category_id'] ?>[]" multiple>
                                                        <?php foreach ($v['list'] as $sub): ?>
                                                            <option value="<?= $sub['subcategory_id'] ?>"
                                                                <?= in_array($sub['subcategory_id'], $v['selected_id']) ? 'selected' : '' ?>>
                                                                <?= esc($sub['subcategory_name']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </table>
                            </div>
                        </div>

                        <!-- Pincode / Locations -->
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Pincode / Locations</label>
                            <div class="col-sm-8">
                                <div class="input-group" style="margin-bottom:10px;">
                                    <input type="text" id="pincode_input" class="form-control"
                                           placeholder="Enter 6-digit Pincode" maxlength="6">
                                    <span class="input-group-btn">
                                        <button type="button" id="btn_search_pincode" class="btn btn-primary">
                                            <i class="fa fa-search"></i> Search
                                        </button>
                                    </span>
                                </div>
                                <div id="pincode_msg" style="display:none;margin-bottom:8px;"></div>
                                <div id="pincode_results" style="display:none; border:1px solid #e7eaec;
                                     border-radius:4px; padding:10px; background:#fafafa;
                                     max-height:220px; overflow-y:auto;">
                                    <div id="location_checkbox_list"></div>
                                </div>
                                <div id="selected_locations_display" style="margin-top:10px;">
                                    <?php foreach ($vendor_pincodes as $loc): ?>
                                        <input type="hidden" name="vendor_locations[]"
                                               value="<?= $loc['pincode_id'] ?>" class="selected-location-input">
                                        <span class="label label-primary selected-location-tag"
                                              data-id="<?= $loc['pincode_id'] ?>"
                                              style="margin:3px 4px;display:inline-block;padding:5px 9px;font-size:12px;font-weight:normal;">
                                            <i class="fa fa-map-marker"></i>
                                            <?= esc($loc['officename']) ?>
                                            <span style="opacity:0.8;">(<?= $loc['pincode'] ?>)</span>
                                            <a href="#" class="remove-location-tag" data-id="<?= $loc['pincode_id'] ?>"
                                               style="color:#fff;margin-left:5px;font-weight:bold;">&times;</a>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Status & Approvals -->
                        <?php
                        $radios = [
                            ['label' => 'Status',           'name' => 'status',           'val' => $vendor->status],
                            ['label' => 'Account Approved', 'name' => 'account_approved', 'val' => $vendor->account_approved],
                            ['label' => 'Reg. Fee Status',  'name' => 'reg_fee_status',   'val' => $vendor->reg_fee_status],
                        ];
                        foreach ($radios as $r): ?>
                            <div class="form-group">
                                <label class="col-sm-3 control-label"><?= $r['label'] ?></label>
                                <div class="col-sm-8">
                                    <label class="radio-inline">
                                        <input type="radio" name="<?= $r['name'] ?>" value="1"
                                               <?= $r['val'] ? 'checked' : '' ?>>
                                        <?= $r['name'] == 'reg_fee_status' ? 'Paid' : 'Yes/Active' ?>
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="<?= $r['name'] ?>" value="0"
                                               <?= !$r['val'] ? 'checked' : '' ?>>
                                        <?= $r['name'] == 'reg_fee_status' ? 'Not Paid' : 'No/Inactive' ?>
                                    </label>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Document Approved</label>
                            <div class="col-sm-8">
                                <select name="is_approved" class="form-control">
                                    <option value="0" <?= $vendor->is_approved == 0 ? 'selected' : '' ?>>No</option>
                                    <option value="1" <?= $vendor->is_approved == 1 ? 'selected' : '' ?>>Yes</option>
                                </select>
                            </div>
                        </div>

                        <!-- Document Uploads -->
                        <?php
                        $docs = [
                            ['label' => 'Aadhar Front', 'field' => 'aadhar_front', 'name' => 'aadhar_front',
                             'current' => $vendor->adhar_front_image, 'preview' => 'aadhar_front_preview',
                             'container' => 'aadhar_front_container', 'db_field' => 'aadhar_front'],
                            ['label' => 'Aadhar Back',  'field' => 'aadhar_back',  'name' => 'aadhar_back',
                             'current' => $vendor->adhar_back_image,  'preview' => 'aadhar_back_preview',
                             'container' => 'aadhar_back_container',  'db_field' => 'aadhar_back'],
                            ['label' => 'Profile Picture','field' => 'picture',    'name' => 'picture',
                             'current' => $vendor->picture,           'preview' => 'preview',
                             'container' => 'picture_container',       'db_field' => 'picture'],
                            ['label' => 'Certificate',  'field' => 'certificate',  'name' => 'certificate',
                             'current' => $vendor->other_document,    'preview' => 'certificate_preview',
                             'container' => 'certificate_container',   'db_field' => 'certificate'],
                        ];
                        foreach ($docs as $doc): ?>
                            <div class="form-group">
                                <label class="col-sm-3 control-label"><?= $doc['label'] ?></label>
                                <div class="col-sm-5">
                                    <label class="btn btn-primary">
                                        Choose Picture
                                        <input type="file" name="<?= $doc['name'] ?>" style="display:none;"
                                               onchange="getPicture(this, '<?= $doc['preview'] ?>')">
                                    </label>
                                </div>
                                <div class="col-sm-4">
                                    <?php if (!empty($doc['current']) && file_exists($doc['current'])): ?>
                                        <div id="<?= $doc['container'] ?>">
                                            <img data-enlargable src="<?= base_url($doc['current']) ?>"
                                                 class="img-thumbnail" id="<?= $doc['preview'] ?>" style="max-width:100%;">
                                            <button type="button" class="btn btn-danger btn-sm delete-vendor-image"
                                                    data-field="<?= $doc['db_field'] ?>"
                                                    data-vendor-id="<?= $vendor->id ?>"
                                                    data-preview-id="<?= $doc['preview'] ?>"
                                                    data-container-id="<?= $doc['container'] ?>">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <img src="<?= base_url('assets/admin/img/default.png') ?>" alt="no image"
                                             class="img-thumbnail" id="<?= $doc['preview'] ?>" style="max-width:100%;">
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="form-group">
                            <div class="col-sm-offset-3 col-sm-8">
                                <button type="submit" class="btn btn-primary">Update Vendor</button>
                                <button type="reset" class="btn btn-danger">Clear</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function getPicture(input, preview) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) { $('#' + preview).attr('src', e.target.result); };
        reader.readAsDataURL(input.files[0]);
    }
}

$(document).ready(function() {
    $('#category').select2({ placeholder: 'select Category' });

    $('#category').on('select2:select', function(e) {
        let id = e.params.data.id;
        $.ajax({
            type: 'POST', url: "<?= base_url('admin/vendors/getSubcategories') ?>",
            data: { id: id },
            success: function(rs) {
                if (rs.length > 0) {
                    let opts = rs.map(s => '<option value="' + s.subcategory_id + '">' + s.subcategory_name + '</option>').join('');
                    $('.group').append('<tr id="group_row_' + id + '"><td>' + e.params.data.text + '</td>' +
                        '<td><select class="form-control subcategory select2" name="subcategory_' + id + '[]" multiple>' + opts + '</select></td></tr>');
                    $('.subcategory').select2({ placeholder: 'select subcategory' });
                }
            }
        });
    });
    $('#category').on('select2:unselect', function(e) { $('#group_row_' + e.params.data.id).remove(); });

    // Delete image
    $('.delete-vendor-image').on('click', function() {
        var btn = $(this);
        confirmAndDelete({
            url: '<?= base_url("admin/vendors/deleteVendorImage") ?>',
            data: { vendor_id: btn.data('vendor-id'), field: btn.data('field') },
            successMsg: 'Image deleted successfully', errorMsg: 'Failed to delete image',
            success: function(res) {
                if (res.status) {
                    $('#' + btn.data('preview-id')).attr('src', '<?= base_url("assets/admin/img/default.png") ?>');
                    $('#' + btn.data('container-id')).fadeOut(500, function() {
                        $(this).replaceWith('<img src="<?= base_url("assets/admin/img/default.png") ?>" class="img-thumbnail" id="' + btn.data('preview-id') + '">');
                    });
                }
            }
        });
    });

    // Pincode search
    $('#btn_search_pincode').on('click', function() {
        var pincode = $.trim($('#pincode_input').val());
        if (!/^\d{6}$/.test(pincode)) {
            $('#pincode_msg').html('<span class="text-danger">Please enter a valid 6-digit pincode.</span>').show();
            return;
        }
        $('#pincode_msg').html('<span class="text-info"><i class="fa fa-spinner fa-spin"></i> Searching...</span>').show();
        $('#pincode_results').hide();
        $.ajax({
            type: 'POST', url: '<?= base_url("admin/vendors/get_locations_by_pincode") ?>',
            data: { pincode: pincode },
            success: function(res) {
                if (!res || res.length === 0) {
                    $('#pincode_msg').html('<span class="text-warning">No locations found.</span>').show(); return;
                }
                $('#pincode_msg').hide();
                var html = '<div style="margin-bottom:6px;"><label><input type="checkbox" id="chk_select_all_locations"> Select All</label></div>';
                $.each(res, function(i, loc) {
                    var already = $('input[name="vendor_locations[]"][value="' + loc.id + '"]').length > 0;
                    html += '<div class="checkbox"><label><input type="checkbox" class="location-checkbox" value="' + loc.id + '" ' +
                        'data-officename="' + loc.officename + '" data-pincode="' + loc.pincode + '" ' +
                        'data-district="' + loc.district + '" data-state="' + loc.statename + '" ' +
                        (already ? 'checked disabled' : '') + '> ' + loc.officename + ' (' + loc.pincode + ')</label></div>';
                });
                html += '<button type="button" id="btn_add_locations" class="btn btn-success btn-sm mt-2"><i class="fa fa-plus"></i> Add Selected</button>' +
                        '<button type="button" id="btn_cancel_pincode" class="btn btn-default btn-sm ml-2"><i class="fa fa-times"></i> Cancel</button>';
                $('#location_checkbox_list').html(html);
                $('#pincode_results').show();
            }
        });
    });

    $('#pincode_input').on('input', function() { this.value = this.value.replace(/[^0-9]/g, ''); });
    $('#pincode_input').on('keypress', function(e) { if (e.which === 13) { e.preventDefault(); $('#btn_search_pincode').trigger('click'); } });

    $(document).on('click', '#btn_add_locations', function() {
        var added = 0;
        $('.location-checkbox:checked:not(:disabled)').each(function() {
            var id = $(this).val();
            if ($('input[name="vendor_locations[]"][value="' + id + '"]').length === 0) {
                $('#selected_locations_display').append(
                    '<input type="hidden" name="vendor_locations[]" value="' + id + '" class="selected-location-input">' +
                    '<span class="label label-primary selected-location-tag" data-id="' + id + '" style="margin:3px 4px;display:inline-block;padding:5px 9px;font-size:12px;font-weight:normal;">' +
                    '<i class="fa fa-map-marker"></i> ' + $(this).data('officename') + ' (' + $(this).data('pincode') + ')' +
                    ' <a href="#" class="remove-location-tag" data-id="' + id + '" style="color:#fff;margin-left:5px;font-weight:bold;">&times;</a></span>'
                );
                added++;
            }
        });
        if (added > 0) { $('#pincode_results').hide(); $('#pincode_input').val(''); }
    });

    $(document).on('click', '.remove-location-tag', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('input[name="vendor_locations[]"][value="' + id + '"]').remove();
        $('.selected-location-tag[data-id="' + id + '"]').remove();
    });
    $(document).on('change', '#chk_select_all_locations', function() {
        $('.location-checkbox:not(:disabled)').prop('checked', $(this).is(':checked'));
    });
    $(document).on('click', '#btn_cancel_pincode', function() { $('#pincode_results').hide(); $('#pincode_input').val(''); });

    $('img[data-enlargable]').addClass('img-enlargable').click(function() {
        var src = $(this).attr('src');
        $('<div>').css({ background: 'RGBA(0,0,0,.5) url(' + src + ') no-repeat center', backgroundSize: 'contain',
            width: '100%', height: '100%', position: 'fixed', zIndex: '10000', top: '0', left: '0', cursor: 'zoom-out'
        }).click(function() { $(this).remove(); }).appendTo('body');
    });
});
</script>