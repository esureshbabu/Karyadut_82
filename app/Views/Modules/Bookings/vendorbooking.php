<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <?= view('Modules/Bookings/_nav') ?>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Vendor Id</th>
                            <th>Vendor Name</th>
                            <th>Mobile</th>
                            <th>Categories</th>
                            <th>Completed</th>
                            <th>Proposals</th>
                            <th>Self Cancel</th>
                            <th>Customer Cancel</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($bookings as $val): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($val['id']) ?></td>
                                <td><?= esc($val['name']) ?></td>
                                <td><?= esc($val['phone']) ?></td>
                                <td><?= esc($val['categories']) ?></td>
                                <td><?= esc($val['vendor_completed']) ?></td>
                                <td><?= esc($val['vendors_comments']) ?></td>
                                <td><?= esc($val['vendors_canceled']) ?></td>
                                <td><?= esc($val['customer_canceled']) ?></td>
                                <td>
                                    <a class="btn btn-success btn-sm"
                                       href="<?= base_url('admin/bookings/view_all/' . $val['id'] . '_2') ?>">
                                        View All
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