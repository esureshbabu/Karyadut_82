<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/bookings') ?>">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="row">
                <div class="col-md-6">
                    <?php
                    $fields = [
                        'Booking Id'                          => $bookings['order_id'] ?? '',
                        'Customer Name'                       => $bookings['customer_name'] ?? '',
                        'Customer Mobile'                     => $bookings['customer_phone'] ?? '',
                        'Work Description'                    => $bookings['work_description'] ?? '',
                        'City'                                => $bookings['city'] ?? '',
                        'Address'                             => $bookings['address'] ?? '',
                        'Category'                            => $bookings['category_name'] ?? '',
                        'Subcategory'                         => $bookings['subcategory_name'] ?? '',
                        'Service Date'                        => ($bookings['date'] ?? '') . ' ' . ($bookings['time'] ?? ''),
                        'Vendor Name'                         => $bookings['name'] ?? '',
                        'Vendor Phone'                        => $bookings['phone'] ?? '',
                        'Vendor Comment'                      => $bookings['vendor_comment'] ?? '',
                        'Vendor Business Name'                => $bookings['business_name'] ?? '',
                        'Proposal Accepted Date'              => $transactions['transaction_date'] ?? '',
                    ];
                    foreach ($fields as $label => $value): ?>
                        <div class="form-group row">
                            <label class="col-sm-4 control-label"><?= esc($label) ?></label>
                            <div class="col-sm-8">
                                <label class="control-label font-normal"><?= esc($value) ?></label>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Booking Status -->
                    <div class="form-group row">
                        <label class="col-sm-4 control-label">Booking Status</label>
                        <div class="col-sm-8">
                            <?php
                            $statuses = [
                                0 => '<span class="label label-warning">Request sent by customer</span>',
                                1 => '<span class="label label-primary">Booked By Customer</span>',
                                2 => '<span class="label label-danger">Canceled By Customer</span>',
                                3 => '<span class="label label-danger">Canceled By Vendor</span>',
                                4 => '<span class="label label-success">Completed By Vendor</span>',
                            ];
                            echo $statuses[$bookings['status']] ?? 'Unknown';
                            ?>
                        </div>
                    </div>

                    <!-- Image -->
                    <?php if (!empty($bookings['image']) && file_exists($bookings['image'])): ?>
                        <div class="form-group row">
                            <label class="col-sm-4 control-label">Image</label>
                            <div class="col-sm-8">
                                <a href="javascript:;" onclick="showModalContent('Image','<img src=<?= base_url($bookings['image']) ?>>')">
                                    <img src="<?= base_url($bookings['image']) ?>" class="img-thumbnail" style="max-height:80px;">
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Vendor Proposals Table -->
            <hr>
            <strong>List of Vendor Proposals</strong>
            <div class="table-responsive mt-2">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Vendor Name</th>
                            <th>Mobile</th>
                            <th>Comment</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($vendors as $val): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($val['name']) ?></td>
                                <td><?= esc($val['phone']) ?></td>
                                <td><?= esc($val['vendor_comment']) ?></td>
                                <td><?= esc($val['created_on']) ?></td>
                                <td>
                                    <?php
                                    $vStatuses = [0 => 'Pending', 1 => 'Accepted', 2 => 'Rejected'];
                                    echo $vStatuses[$val['status']] ?? 'Unknown';
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>