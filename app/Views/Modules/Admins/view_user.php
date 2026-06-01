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
                    <?php
                    $roleName = '';
                    foreach ($roles as $r) {
                        if ($r['id'] == $user->role_id) { $roleName = $r['name']; break; }
                    }
                    $fields = [
                        'User Type'  => $roleName,
                        'First Name' => $user->fname,
                        'Last Name'  => $user->lname,
                        'Email'      => $user->email,
                        'Phone'      => '+' . $user->dialcode . ' ' . $user->phone,
                        'Status'     => $user->status
                            ? '<span class="label label-success">Active</span>'
                            : '<span class="label label-danger">Inactive</span>',
                    ];
                    foreach ($fields as $label => $value): ?>
                        <div class="form-group row">
                            <label class="col-sm-3 control-label"><?= $label ?></label>
                            <div class="col-sm-8">
                                <p class="form-control-static"><?= $value ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div class="form-group row">
                        <label class="col-sm-3 control-label">Picture</label>
                        <div class="col-sm-5">
                            <img src="<?= !empty($user->picture) ? base_url('uploads/dashboard/' . $user->picture) : base_url('assets/admin/img/user-icon.png') ?>"
                                 class="img-thumbnail" style="max-height:80px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>