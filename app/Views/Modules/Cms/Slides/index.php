<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/slides/add') ?>">
                    <i class="fa fa-plus-circle"></i> Add New
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Picture</th>
                            <th>Type</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $typeLabels = [
                            1 => 'Customer', 2 => 'Vendor', 3 => 'Laundry',
                            4 => 'Customer Footer', 5 => 'Vendor Footer', 6 => 'Store',
                        ];
                        $i = 1;
                        foreach ($results as $val): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td>
                                    <img src="<?= base_url(!empty($val['picture']) ? $val['picture'] : 'assets/admin/img/preview.png') ?>"
                                         class="img-thumbnail" style="width:120px;height:80px;object-fit:cover;">
                                </td>
                                <td><?= esc($typeLabels[$val['type']] ?? 'Unknown') ?></td>
                                <td><?= esc($val['name']) ?></td>
                                <td>
                                    <select class="btn btn-xs <?= $val['status'] == 1 ? 'btn-info' : 'btn-danger' ?>"
                                            onchange="changeStatus(this.value, <?= $val['id'] ?>, 18)">
                                        <option value="1" <?= $val['status'] == 1 ? 'selected' : '' ?>>Active</option>
                                        <option value="0" <?= $val['status'] == 0 ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/slides/edit/' . $val['id']) ?>"
                                       class="btn btn-primary btn-sm">
                                        <i class="glyphicon glyphicon-edit"></i>
                                    </a>
                                    <a href="<?= base_url('admin/slides/view/' . $val['id']) ?>"
                                       class="btn btn-success btn-sm">
                                        <i class="glyphicon glyphicon-eye-open"></i>
                                    </a>
                                    <a href="<?= base_url('admin/slides/delete/' . $val['id']) ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Are you sure you want to delete this slide?')">
                                        <i class="glyphicon glyphicon-trash"></i>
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