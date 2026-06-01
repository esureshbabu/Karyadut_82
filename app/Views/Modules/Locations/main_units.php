<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/locations/add_main_unit') ?>">
                    <i class="fa fa-plus-circle"></i> Add Main Unit
                </a>
                <a class="btn btn-default btn-sm" href="<?= base_url('admin/locations') ?>">Cities</a>
                <a class="btn btn-default btn-sm" href="<?= base_url('admin/locations/sub_units') ?>">Sub Units</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Main Unit</th>
                            <th>Alias Name</th>
                            <th>City</th>
                            <th>Created</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($main_units as $val): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($val['unit_name']) ?></td>
                                <td><?= esc($val['alias_name'] ?? '-') ?></td>
                                <td><?= esc($val['city']) ?></td>
                                <td><?= date('d-m-Y', strtotime($val['created_at'])) ?></td>
                                <td>
                                    <select class="btn btn-xs <?= $val['status'] == 1 ? 'btn-info' : 'btn-danger' ?>"
                                            onchange="changeStatus(this.value, <?= $val['id'] ?>, 7)">
                                        <option value="1" <?= $val['status'] == 1 ? 'selected' : '' ?>>Active</option>
                                        <option value="0" <?= $val['status'] == 0 ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/locations/edit_main_unit/' . $val['id']) ?>"
                                       class="btn btn-primary btn-sm">
                                        <i class="glyphicon glyphicon-edit"></i>
                                    </a>
                                    <a href="<?= base_url('admin/locations/view_main_unit/' . $val['id']) ?>"
                                       class="btn btn-success btn-sm">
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