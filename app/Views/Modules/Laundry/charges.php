<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/laundry/add_charges') ?>">
                    Add Charges
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Service Name</th>
                            <th>KG/PCS</th>
                            <th>Market Price</th>
                            <th>Our Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($charges as $val): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($val['name']) ?></td>
                                <td><?= esc($val['kg_pcs']) ?></td>
                                <td><?= esc($val['market_price']) ?></td>
                                <td><?= esc($val['our_price']) ?></td>
                                <td>
                                    <select class="btn btn-xs <?= $val['status'] == 1 ? 'btn-info' : 'btn-danger' ?>"
                                            onchange="changeStatus(this.value, <?= $val['id'] ?>, 20)">
                                        <option value="1" <?= $val['status'] == 1 ? 'selected' : '' ?>>Active</option>
                                        <option value="0" <?= $val['status'] == 0 ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                </td>
                                <td>
                                    <a class="btn btn-primary btn-sm"
                                       href="<?= base_url('admin/laundry/edit_charges/' . $val['id']) ?>">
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