<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/request') ?>">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="row">
                <div class="col-md-6">
                    <?php
                    $statusLabels = [
                        0 => 'Request sent by customer',
                        1 => 'Booked By Customer',
                        2 => 'Canceled By Customer',
                        3 => 'Canceled By Vendor',
                        4 => 'Completed By Vendor',
                    ];

                    $fields = [
                        'Booking ID'      => $bookings['order_id']       ?? '',
                        'Customer Name'   => $bookings['customer_name']   ?? '',
                        'Customer Phone'  => $bookings['customer_phone']  ?? '',
                        'Category'        => $bookings['category_name']   ?? '',
                        'Subcategory'     => $bookings['subcategory_name']?? '',
                        'Description'     => $bookings['work_description']?? '',
                        'Address'         => $bookings['address']          ?? '',
                        'City'            => $bookings['city']             ?? '',
                        'Service Date'    => ($bookings['date'] ?? '') . ' ' . ($bookings['time'] ?? ''),
                        'Status'          => $statusLabels[(int)($bookings['status'] ?? 0)] ?? 'Unknown',
                    ];

                    foreach ($fields as $label => $value): ?>
                        <div class="form-group row" style="margin-bottom:8px;">
                            <label class="col-sm-4 control-label"><strong><?= $label ?></strong></label>
                            <div class="col-sm-8">
                                <p class="form-control-static"><?= esc($value) ?: '-' ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Vendor Proposals Table -->
            <?php if (!empty($vendors)): ?>
                <hr>
                <h4><strong>List of Vendor Proposals</strong></h4>
                <div class="table-responsive">
                    <table class="table table-hover dataTables-example footable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Vendor Name</th>
                                <th>Vendor Phone</th>
                                <th>Vendor Comment</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $vendorStatusLabels = [0 => 'Pending', 1 => 'Accepted', 2 => 'Rejected'];
                            $i = 1;
                            foreach ($vendors as $val): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= esc($val['name']) ?></td>
                                    <td><?= esc($val['phone']) ?></td>
                                    <td><?= esc($val['vendor_comment']) ?></td>
                                    <td><?= esc($val['created_on']) ?></td>
                                    <td>
                                        <?php $s = (int) $val['status']; ?>
                                        <span class="label <?= $s === 1 ? 'label-success' : ($s === 2 ? 'label-danger' : 'label-warning') ?>">
                                            <?= $vendorStatusLabels[$s] ?? 'Unknown' ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted" style="margin-top:15px;">No vendor proposals yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>