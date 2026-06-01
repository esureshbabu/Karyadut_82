<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/admins/add_role') ?>">Add Role</a>
                <a class="btn btn-default btn-sm" href="<?= base_url('admin/admins/users') ?>">Users</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Role Name</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($roles as $val): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($val['name']) ?></td>
                                <td><?= esc($val['created_at']) ?></td>
                                <td>
                                    <a class="btn btn-primary btn-sm"
                                       href="<?= base_url('admin/admins/edit_role/' . $val['id']) ?>">
                                        <i class="glyphicon glyphicon-edit"></i>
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