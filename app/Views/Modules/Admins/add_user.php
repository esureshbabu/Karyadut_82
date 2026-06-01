<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/admins/users') ?>">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="row">
                <div class="col-md-7">
                    <form id="formProfile" class="form-horizontal" method="post"
                          action="<?= base_url('admin/admins/submit_user') ?>" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Role</label>
                            <div class="col-sm-8">
                                <select class="form-control" name="role_id" id="role_id" required>
                                    <option value="">Select Role</option>
                                    <?php foreach ($roles as $role): ?>
                                        <option value="<?= $role['id'] ?>"><?= esc($role['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <?php
                        $fields = [
                            ['label' => 'First Name', 'name' => 'fname', 'type' => 'text'],
                            ['label' => 'Last Name',  'name' => 'lname', 'type' => 'text'],
                            ['label' => 'Email',      'name' => 'email', 'type' => 'email', 'extra' => 'onblur="checkEmailID(this.value)"'],
                            ['label' => 'Password',   'name' => 'password', 'type' => 'password'],
                            ['label' => 'Confirm Password', 'name' => 'confirm', 'type' => 'password'],
                        ];
                        foreach ($fields as $f): ?>
                            <div class="form-group">
                                <label class="col-sm-3 control-label"><?= $f['label'] ?></label>
                                <div class="col-sm-8">
                                    <input type="<?= $f['type'] ?>" name="<?= $f['name'] ?>"
                                           id="<?= $f['name'] ?>" class="form-control"
                                           placeholder="<?= $f['label'] ?>"
                                           <?= $f['extra'] ?? '' ?>>
                                </div>
                                <?php if ($f['name'] === 'email'): ?>
                                    <span id="errorEmail" class="pull-right"></span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Phone</label>
                            <input type="hidden" name="nationality" id="nationality">
                            <input type="hidden" name="dialcode" id="dialcode">
                            <div class="col-sm-8">
                                <input type="tel" name="phone" class="form-control" id="phone"
                                       placeholder="Phone" autocomplete="off">
                            </div>
                            <span id="errorPhone" class="pull-right"></span>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Status</label>
                            <div class="col-sm-8">
                                <label class="radio-inline"><input type="radio" name="status" value="1" checked> Active</label>
                                <label class="radio-inline"><input type="radio" name="status" value="0"> Inactive</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Picture</label>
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
                            <button type="submit" class="btn btn-primary">Add User</button>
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

function checkEmailID(email) {
    $.ajax({
        type: "post", url: "<?= base_url('admin/admins/checkEmailID') ?>",
        data: 'email=' + email,
        success: function(response) {
            if (response == 404) {
                $("#errorEmail").html("<label style='color:red;'>Already exists!</label>");
            } else {
                $("#errorEmail").html('');
            }
        }
    });
}

$(document).ready(function() {
    var input = document.querySelector("#phone");
    var iti = intlTelInput(input);
    iti.setCountry("<?= esc(session()->get('nationality') ?? 'in') ?>");
    $("#nationality").val('in');
    $("#dialcode").val('91');
    input.addEventListener("countrychange", function() {
        $("#nationality").val(iti.getSelectedCountryData().iso2);
        $("#dialcode").val(iti.getSelectedCountryData().dialCode);
    });

    $("#formProfile").validate({
        rules: {
            role_id:  "required",
            fname:    "required",
            lname:    "required",
            email:    { required: true, email: true },
            phone:    { required: true, minlength: 10, maxlength: 10, digits: true },
            password: { required: true, minlength: 5 },
            confirm:  { required: true, minlength: 5, equalTo: "#password" },
            picture:  "required"
        }
    });
});
</script>