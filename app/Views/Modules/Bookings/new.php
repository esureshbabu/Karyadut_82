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
                            <th>Request Id</th>
                            <th>Customer Name</th>
                            <th>Customer Mobile</th>
                            <th>Category</th>
                            <th>City</th>
                            <th>Address</th>
                            <th>Booking Date Time</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($bookings as $val): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($val['order_id']) ?></td>
                                <td><?= esc($val['customer_name']) ?></td>
                                <td><?= esc($val['customer_phone']) ?></td>
                                <td><?= esc($val['category_name']) ?></td>
                                <td><?= esc($val['city'] ?? '') ?></td>
                                <td><?= esc($val['address']) ?></td>
                                <td><?= esc($val['date'] . ' ' . $val['time']) ?></td>
                                <td><?= esc($val['work_description']) ?></td>
                                <td>
                                    <a class="btn btn-success btn-sm"
                                       href="<?= base_url('admin/bookings/view/0_' . $val['booking_id']) ?>">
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