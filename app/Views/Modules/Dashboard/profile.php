<div class="col-md-6">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5>Update Profile</h5>
        </div>
        <div class="ibox-content">
            <form id="formProfile" class="form-horizontal" method="post"
                  action="<?= base_url('admin/dashboard/update') ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label class="col-sm-3 control-label">First Name</label>
                    <div class="col-sm-8">
                        <input type="text" name="fname" class="form-control"
                               value="<?= esc(session()->get('fname')) ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label">Last Name</label>
                    <div class="col-sm-8">
                        <input type="text" name="lname" class="form-control"
                               value="<?= esc(session()->get('lname')) ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label">Email</label>
                    <div class="col-sm-8">
                        <input type="email" class="form-control" id="email"
                               value="<?= esc(session()->get('email')) ?>"
                               onkeyup="checkEmailID(this.value)" autocomplete="off">
                        <input type="hidden" name="email" id="newEmail"
                               value="<?= esc(session()->get('email')) ?>">
                        <span id="errorEmail" class="pull-right"></span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label">Phone</label>
                    <input type="hidden" name="nationality" id="nationality"
                           value="<?= esc(session()->get('nationality')) ?>">
                    <input type="hidden" name="dialcode" id="dialcode"
                           value="<?= esc(session()->get('dialcode')) ?>">
                    <div class="col-sm-8">
                        <input type="tel" name="phone" class="form-control" id="phone"
                               value="<?= esc(session()->get('phone')) ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label">Address</label>
                    <div class="col-sm-8">
                        <textarea name="address" class="form-control"><?= esc(session()->get('address')) ?></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label">Picture</label>
                    <div class="col-sm-5">
                        <label class="btn btn-primary">
                            Choose Picture
                            <input type="file" name="picture" onchange="getPicture(this)" style="display:none;">
                        </label>
                    </div>
                    <img src="<?= base_url('uploads/dashboard/' . session()->get('picture')) ?>"
                         class="img-thumbnail" id="preview" style="max-height:80px;">
                </div>

                <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="col-md-6">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5>Change Password</h5>
        </div>
        <div class="ibox-content">
            <form id="formPassword" class="form-horizontal" method="post"
                  action="<?= base_url('admin/dashboard/password') ?>">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Current Password</label>
                    <div class="col-sm-8">
                        <input type="password" name="current" class="form-control" placeholder="Current Password">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label">New Password</label>
                    <div class="col-sm-8">
                        <input type="password" name="new" id="new" class="form-control" placeholder="New Password">
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label">Confirm Password</label>
                    <div class="col-sm-8">
                        <input type="password" name="confirm" class="form-control" placeholder="Confirm Password">
                    </div>
                </div>

                <div class="box-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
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
        type: "post",
        url: "<?= base_url('admin/dashboard/checkEmailID') ?>",
        data: 'email=' + email,
        success: function(response) {
            if (response == 200) {
                $("#newEmail").val(email);
                $("#errorEmail").html('');
            } else if (response == 404) {
                $("#errorEmail").html("<label style='color:red;'>Already existed!</label>");
                $("#newEmail").val('');
            } else {
                $("#newEmail").val('');
            }
        }
    });
}

$(document).ready(function() {
    $("#formProfile").validate({
        rules: {
            fname:    "required",
            lname:    "required",
            newEmail: { required: true, email: true },
            phone:    { required: true, minlength: 10, maxlength: 10, digits: true },
            address:  "required"
        }
    });

    $("#formPassword").validate({
        rules: {
            current: "required",
            new:     { required: true, minlength: 5 },
            confirm: { required: true, minlength: 5, equalTo: "#new" }
        }
    });

    // Phone intl input
    var input = document.querySelector("#phone");
    var iti = intlTelInput(input);
    iti.setCountry("<?= esc(session()->get('nationality')) ?>");
    input.addEventListener("countrychange", function() {
        $("#nationality").val(iti.getSelectedCountryData().iso2);
        $("#dialcode").val(iti.getSelectedCountryData().dialCode);
    });
});
</script>