<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/admins/add_user') ?>">Add User</a>
                <a class="btn btn-default btn-sm" href="<?= base_url('admin/admins/roles') ?>">Roles</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Role</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Created At</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($admins as $val): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($val['name'] ?? '') ?></td>
                                <td><?= esc($val['fname']) ?></td>
                                <td><?= esc($val['lname']) ?></td>
                                <td><?= esc($val['email']) ?></td>
                                <td><?= esc($val['phone']) ?></td>
                                <td><?= esc($val['created_at']) ?></td>
                                <td>
                                    <select class="btn btn-xs"
                                            onchange="changeStatus(this.value, <?= $val['id'] ?>, 'admins')">
                                        <option value="1" <?= $val['status'] == 1 ? 'selected' : '' ?>>Active</option>
                                        <option value="0" <?= $val['status'] == 0 ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                </td>
                                <td>
                                    <a class="btn btn-primary btn-sm"
                                       href="<?= base_url('admin/admins/edit_user/' . $val['id']) ?>">
                                        <i class="glyphicon glyphicon-edit"></i>
                                    </a>
                                    <a class="btn btn-success btn-sm"
                                       href="<?= base_url('admin/admins/view_user/' . $val['id']) ?>">
                                        <i class="glyphicon glyphicon-eye-open"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>