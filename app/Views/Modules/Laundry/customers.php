<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Picture</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Registered At</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($customer as $val): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td>
                                    <img src="<?= base_url($val['picture'] ?? 'assets/admin/img/user-icon.png') ?>"
                                         style="width:50px;height:50px;object-fit:cover;border-radius:50%;">
                                </td>
                                <td><?= esc($val['name']) ?></td>
                                <td><?= esc($val['phone']) ?></td>
                                <td><?= esc($val['created_at']) ?></td>
                                <td>
                                    <select class="btn btn-xs"
                                            onchange="changeStatus(this.value, <?= $val['id'] ?>, 1)">
                                        <option value="1" <?= $val['status'] == 1 ? 'selected' : '' ?>>Active</option>
                                        <option value="0" <?= $val['status'] == 0 ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/laundry/view_customer/' . $val['id']) ?>"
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