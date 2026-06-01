<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
        </div>
        <div class="ibox-content">
            <div class="row">
                <div class="col-md-6">
                    <form id="formVendor" class="form-horizontal" method="post"
                          action="<?= base_url('admin/vendors/submit') ?>" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <?php
                        $fields = [
                            ['label' => 'Name',            'name' => 'name',           'type' => 'text'],
                            ['label' => 'Mobile Number',   'name' => 'phone',          'type' => 'text'],
                            ['label' => 'Business Name',   'name' => 'bname',          'type' => 'text'],
                            ['label' => 'Experience Years','name' => 'experience_yrs', 'type' => 'text'],
                            ['label' => 'Aadhar Number',   'name' => 'adhar_no',       'type' => 'text'],
                            ['label' => 'Reg. Fee',        'name' => 'reg_fee',        'type' => 'text'],
                            ['label' => 'Per Booking Fee', 'name' => 'per_booking_fee','type' => 'text'],
                        ];
                        foreach ($fields as $f): ?>
                            <div class="form-group">
                                <label class="col-sm-3 control-label"><?= $f['label'] ?></label>
                                <div class="col-sm-8">
                                    <input type="<?= $f['type'] ?>" name="<?= $f['name'] ?>"
                                           class="form-control" placeholder="<?= $f['label'] ?>">
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Address</label>
                            <div class="col-sm-8">
                                <textarea name="address" class="form-control" placeholder="Address"></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">About Business</label>
                            <div class="col-sm-8">
                                <textarea name="about_business" class="form-control" placeholder="About Business"></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">City</label>
                            <div class="col-sm-8">
                                <select class="form-control select2" name="city[]" multiple>
                                    <?php foreach ($city as $c): ?>
                                        <option value="<?= $c['id'] ?>"><?= esc($c['city']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Category</label>
                            <div class="col-sm-8">
                                <select class="form-control select2" name="category[]" id="category"
                                        multiple data-placeholder="Select a Category">
                                    <?php foreach ($category as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"><?= esc($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <table id="customers" class="group" style="width:100%;margin-top:10px;">
                                    <tr><th>Category</th><th>Subcategory</th></tr>
                                </table>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Status</label>
                            <div class="col-sm-8">
                                <label class="radio-inline"><input type="radio" name="status" value="1" checked> Active</label>
                                <label class="radio-inline"><input type="radio" name="status" value="0"> Inactive</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Reg. Fee Status</label>
                            <div class="col-sm-8">
                                <label class="radio-inline"><input type="radio" name="reg_fee_status" value="1" checked> Paid</label>
                                <label class="radio-inline"><input type="radio" name="reg_fee_status" value="0"> Not Paid</label>
                            </div>
                        </div>

                        <?php
                        $uploads = [
                            ['label' => 'Profile Picture',    'name' => 'picture',       'preview' => 'preview'],
                            ['label' => 'Aadhar Front Image', 'name' => 'aadhar_front',  'preview' => 'aadhar_front_preview'],
                            ['label' => 'Aadhar Back Image',  'name' => 'aadhar_back',   'preview' => 'aadhar_back_preview'],
                            ['label' => 'Certificate',        'name' => 'certificate',   'preview' => 'certificate_preview'],
                        ];
                        foreach ($uploads as $u): ?>
                            <div class="form-group">
                                <label class="col-sm-3 control-label"><?= $u['label'] ?></label>
                                <div class="col-sm-5">
                                    <label class="btn btn-primary">
                                        Upload
                                        <input type="file" name="<?= $u['name'] ?>" style="display:none;"
                                               onchange="getPicture(this, '<?= $u['preview'] ?>')">
                                    </label>
                                </div>
                                <img src="<?= base_url('assets/admin/img/user-icon.png') ?>"
                                     id="<?= $u['preview'] ?>" class="img-thumbnail" style="max-height:60px;">
                            </div>
                        <?php endforeach; ?>

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary">Add Vendor</button>
                            <button type="reset" class="btn btn-danger">Clear</button>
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
            type: 'POST',
            url: "<?= base_url('admin/vendors/getSubcategories') ?>",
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
});
</script>