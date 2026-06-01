<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-danger btn-sm" href="<?= base_url('admin/vendors') ?>">View Vendors</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Description</th>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Created Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($list as $val): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($val['name']) ?></td>
                                <td><?= esc($val['price'] ?? '') ?></td>
                                <td><?= esc($val['description']) ?></td>
                                <td><?= esc($val['start_date'] ?? '') ?> to <?= esc($val['to_date'] ?? '') ?></td>
                                <td><?= esc($val['service_name']) ?></td>
                                <td><?= esc($val['created_at']) ?></td>
                                <td>
                                    <select class="btn btn-xs"
                                            onchange="changeStatus(this.value, <?= $val['id'] ?>, 'packages')">
                                        <option value="1" <?= ($val['status'] ?? 0) == 1 ? 'selected' : '' ?>>Active</option>
                                        <option value="0" <?= ($val['status'] ?? 0) == 0 ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/vendors/view/' . $val['id']) ?>"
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