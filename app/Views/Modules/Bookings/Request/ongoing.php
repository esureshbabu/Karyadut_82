<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <?= view('Modules/Bookings/Request/_menu', ['tab' => $tab]) ?>
            </div>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Request ID</th>
                            <th>Customer Name</th>
                            <th>Customer Phone</th>
                            <th>Category</th>
                            <th>Subcategory</th>
                            <th>Description</th>
                            <th>City</th>
                            <th>Address</th>
                            <th>Work Type</th>
                            <th>Request Date</th>
                            <th>Deadline</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($bookings)): $i = 1; ?>
                            <?php foreach ($bookings as $val): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= esc($val['order_id']) ?></td>
                                    <td><?= esc($val['customer_name']) ?></td>
                                    <td><?= esc($val['customer_phone']) ?></td>
                                    <td><?= esc($val['category_name']) ?></td>
                                    <td><?= esc($val['subcategory_name']) ?></td>
                                    <td>
                                        <?= esc($val['work_description']) ?>
                                        <?php if (!empty($val['image']) && file_exists($val['image'])): ?>
                                            <a href="javascript:;" class="pull-right"
                                               onclick="showModalContent('Image', '<img src=\'<?= base_url($val['image']) ?>\'>')">
                                                <i class="fa fa-image"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($val['city'] ?? '') ?></td>
                                    <td><?= esc($val['address']) ?></td>
                                    <td><?= esc($val['category_name']) ?></td>
                                    <td><?= esc($val['booking_created_at']) ?></td>
                                    <td><?= esc($val['date'] . ' ' . $val['time']) ?></td>
                                    <td>
                                        <a class="btn btn-success btn-sm"
                                           href="<?= base_url('admin/request/view/0/' . $val['booking_id']) ?>">
                                            <i class="glyphicon glyphicon-eye-open"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="13" class="text-center text-muted">No requests found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>