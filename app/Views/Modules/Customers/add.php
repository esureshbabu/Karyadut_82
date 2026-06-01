<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
        </div>
        <div class="ibox-content">
            <div class="row">
                <div class="col-md-6">
                    <form id="formCustomer" class="form-horizontal" method="post"
                          action="<?= base_url('admin/customers/submit') ?>" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <?php
                        $fields = [
                            ['label' => 'Name',           'name' => 'name',    'type' => 'text'],
                            ['label' => 'Email ID',        'name' => 'email',   'type' => 'email'],
                            ['label' => 'Mobile Number',   'name' => 'phone',   'type' => 'text'],
                            ['label' => 'Password',        'name' => 'password','type' => 'password'],
                            ['label' => 'Confirm Password','name' => 'confirm_password','type' => 'password'],
                        ];
                        foreach ($fields as $f): ?>
                            <div class="form-group">
                                <label class="col-sm-3 control-label"><?= $f['label'] ?></label>
                                <div class="col-sm-8">
                                    <input type="<?= $f['type'] ?>" name="<?= $f['name'] ?>"
                                           id="<?= $f['name'] ?>" class="form-control"
                                           placeholder="<?= $f['label'] ?>">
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
                            <label class="col-sm-3 control-label">Status</label>
                            <div class="col-sm-8">
                                <label class="radio-inline"><input type="radio" name="status" value="1" checked> Active</label>
                                <label class="radio-inline"><input type="radio" name="status" value="0"> Inactive</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Profile Picture</label>
                            <div class="col-sm-5">
                                <label class="btn btn-primary">
                                    Choose Picture
                                    <input type="file" name="picture" style="display:none;"
                                           onchange="getPicture(this)" id="picture">
                                </label>
                            </div>
                            <img src="<?= base_url('assets/admin/img/user-icon.png') ?>"
                                 class="img-thumbnail" id="preview" style="max-height:60px;">
                        </div>

                        <div class="box-footer">
                            <div class="col-sm-offset-3 col-sm-5">
                                <button type="submit" class="btn btn-primary">Add Customer</button>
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
function getPicture(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) { $('#preview').attr('src', e.target.result); };
        reader.readAsDataURL(input.files[0]);
    }
}

$(document).ready(function() {
    $("#formCustomer").validate({
        rules: {
            name:             { required: true, minlength: 3 },
            email:            { required: true, email: true },
            phone:            { required: true, digits: true, minlength: 10 },
            password:         { required: true, minlength: 5 },
            confirm_password: { required: true, minlength: 5, equalTo: "#password" },
            address:          { required: true, minlength: 10 },
            picture:          { required: true, extension: "jpeg|jpg|png" }
        },
        messages: {
            name:             { required: "Please enter name", minlength: "At least 3 characters" },
            email:            { required: "Please enter email", email: "Enter valid email" },
            phone:            { required: "Please enter phone", minlength: "At least 10 digits" },
            password:         { required: "Please enter password", minlength: "At least 5 characters" },
            confirm_password: { required: "Please confirm password", equalTo: "Passwords do not match" },
            address:          { required: "Please enter address" },
            picture:          { required: "Please select a picture" }
        }
    });
});
</script>