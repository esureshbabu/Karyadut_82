<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/customers') ?>">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="row">
                <div class="col-md-6">
                    <form id="formCustomer" class="form-horizontal" method="post"
                          action="<?= base_url('admin/customers/update/' . $customer->id) ?>"
                          enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Name</label>
                            <div class="col-sm-8">
                                <input type="text" name="name" class="form-control"
                                       value="<?= esc($customer->name) ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Email ID</label>
                            <div class="col-sm-8">
                                <input type="email" name="email" class="form-control" readonly
                                       value="<?= esc($customer->email) ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Mobile Number</label>
                            <div class="col-sm-8">
                                <input type="text" name="phone" class="form-control"
                                       value="<?= esc($customer->phone) ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Address</label>
                            <div class="col-sm-8">
                                <textarea name="address" class="form-control"><?= esc($customer->address) ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Status</label>
                            <div class="col-sm-8">
                                <label class="radio-inline">
                                    <input type="radio" name="status" value="1"
                                           <?= $customer->status ? 'checked' : '' ?>> Active
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status" value="0"
                                           <?= !$customer->status ? 'checked' : '' ?>> Inactive
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Profile Picture</label>
                            <div class="col-sm-5">
                                <label class="btn btn-primary">
                                    Choose Picture
                                    <input type="file" name="picture" style="display:none;"
                                           onchange="getPicture(this)">
                                </label>
                            </div>
                            <img src="<?= !empty($customer->picture) ? base_url('uploads/customers/' . $customer->picture) : base_url('assets/admin/img/user-icon.png') ?>"
                                 class="img-thumbnail" id="preview" style="max-height:60px;">
                        </div>

                        <div class="box-footer">
                            <div class="col-sm-offset-3 col-sm-8">
                                <button type="submit" class="btn btn-primary">Update Customer</button>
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
</script>