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
                <!-- Update User Form -->
                <div class="col-md-7">
                    <form id="formProfile" class="form-horizontal" method="post"
                          action="<?= base_url('admin/admins/update_user/' . $user->id) ?>"
                          enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= $user->id ?>">
                        <input type="hidden" name="role_id" value="<?= $user->role_id ?>">

                        <?php
                        $fields = [
                            ['label' => 'First Name', 'name' => 'fname', 'value' => $user->fname],
                            ['label' => 'Last Name',  'name' => 'lname', 'value' => $user->lname],
                            ['label' => 'Email',      'name' => 'email', 'value' => $user->email],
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
                            <label class="col-sm-3 control-label">Phone</label>
                            <input type="hidden" name="nationality" id="nationality"
                                   value="<?= esc($user->nationality) ?>">
                            <input type="hidden" name="dialcode" id="dialcode"
                                   value="<?= esc($user->dialcode) ?>">
                            <div class="col-sm-8">
                                <input type="tel" name="phone" class="form-control" id="phone"
                                       value="<?= esc($user->phone) ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Role</label>
                            <div class="col-sm-8">
                                <select class="form-control" name="role_id" required>
                                    <option value="">Select Role</option>
                                    <?php foreach ($roles as $role): ?>
                                        <option value="<?= $role['id'] ?>"
                                            <?= $user->role_id == $role['id'] ? 'selected' : '' ?>>
                                            <?= esc($role['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Status</label>
                            <div class="col-sm-8">
                                <label class="radio-inline">
                                    <input type="radio" name="status" value="1"
                                           <?= $user->status ? 'checked' : '' ?>> Active
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status" value="0"
                                           <?= !$user->status ? 'checked' : '' ?>> Inactive
                                </label>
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
                            <img src="<?= !empty($user->picture) ? base_url('uploads/dashboard/' . $user->picture) : base_url('assets/admin/img/user-icon.png') ?>"
                                 class="img-thumbnail" id="preview" style="max-height:60px;">
                        </div>

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary">Update User</button>
                        </div>
                    </form>
                </div>

                <!-- Change Password Form -->
                <div class="col-md-5">
                    <div class="ibox float-e-margins">
                        <div class="ibox-title"><h5>Change Password</h5></div>
                        <div class="ibox-content">
                            <form id="changePassword" class="form-horizontal" method="post">
                                <?= csrf_field() ?>
                                <div class="form-group">
                                    <label class="col-sm-5 control-label">New Password</label>
                                    <div class="col-sm-6">
                                        <input type="password" name="password" id="newPassword"
                                               class="form-control" placeholder="Enter Password" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-5 control-label">Confirm Password</label>
                                    <div class="col-sm-6">
                                        <input type="password" name="confirm_password"
                                               class="form-control" placeholder="Confirm Password">
                                    </div>
                                </div>
                                <div class="box-footer">
                                    <button type="submit" class="btn btn-primary">Update Password</button>
                                </div>
                            </form>
                        </div>
                    </div>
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
    var input = document.querySelector("#phone");
    var iti = intlTelInput(input);
    iti.setCountry("<?= esc($user->nationality ?? 'in') ?>");
    $("#nationality").val("<?= esc($user->nationality ?? 'in') ?>");
    $("#dialcode").val("<?= esc($user->dialcode ?? '91') ?>");
    input.addEventListener("countrychange", function() {
        $("#nationality").val(iti.getSelectedCountryData().iso2);
        $("#dialcode").val(iti.getSelectedCountryData().dialCode);
    });

    $("#formProfile").validate({
        rules: {
            fname: "required",
            lname: "required",
            email: { required: true, email: true },
            phone: { required: true, minlength: 10, maxlength: 10, digits: true }
        }
    });

    $("#changePassword").validate({
        rules: {
            password:         { required: true, minlength: 6 },
            confirm_password: { required: true, minlength: 6, equalTo: "#newPassword" }
        },
        submitHandler: function(form) {
            $.ajax({
                url: "<?= base_url('admin/admins/change_password/' . $user->id) ?>",
                type: "POST",
                data: $(form).serialize(),
                dataType: "json",
                success: function(res) {
                    showToast(res.status, res.message);
                    if (res.status === 'success') form.reset();
                },
                error: function() { showToast('error', 'Something went wrong.'); }
            });
            return false;
        }
    });
});
</script>