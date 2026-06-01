<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-content text-center">
            <h4>Bookings Details</h4>
            <form class="form-horizontal" method="post"
                  action="<?= base_url('admin/vendors/bookings/' . $id . '/filter') ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row">
                    <div class="col-md-2"><h4>Filter Date</h4></div>
                    <div class="col-md-6">
                        <div class="input-group">
                            <input type="text" class="form-control" name="from_date" id="from_date"
                                   value="<?= esc($from_date) ?>" placeholder="From Date">
                            <span class="input-group-addon">to</span>
                            <input type="text" class="form-control" name="to_date" id="to_date"
                                   value="<?= esc($to_date) ?>" placeholder="To Date">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">Apply</button>
                        <a href="<?= base_url('admin/vendors/bookings/' . $id . '/bookings') ?>"
                           class="btn btn-default">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/vendors') ?>">
                    <i class="fa fa-mail-reply"></i> Back
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Order Id</th>
                            <th>Customer Name</th>
                            <th>Customer Phone</th>
                            <th>Work Description</th>
                            <th>Address</th>
                            <th>Service Date</th>
                            <th>Completed Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $statuses = [
                            0 => 'Request sent by customer',
                            1 => 'Booked By Customer',
                            2 => 'Canceled By Customer',
                            3 => 'Canceled By vendor',
                            4 => 'Completed By Vendor',
                        ];
                        $i = 1;
                        foreach ($bookings as $val): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($val['order_id']) ?></td>
                                <td><?= esc($val['customer_name']) ?></td>
                                <td><?= esc($val['customer_phone']) ?></td>
                                <td><?= esc($val['work_description']) ?></td>
                                <td><?= esc($val['address']) ?></td>
                                <td><?= esc($val['date'] . ' ' . $val['time']) ?></td>
                                <td><?= esc($val['completed_date']) ?></td>
                                <td><?= $statuses[$val['status']] ?? 'Unknown' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#from_date').datepicker({ autoclose: true, format: "yyyy-mm-dd" })
        .on('changeDate', function() { $('#to_date').datepicker('setStartDate', new Date($(this).val())); });
    $('#to_date').datepicker({ autoclose: true, format: "yyyy-mm-dd" })
        .on('changeDate', function() { $('#from_date').datepicker('setStartDate', new Date($(this).val())); });
});
</script>