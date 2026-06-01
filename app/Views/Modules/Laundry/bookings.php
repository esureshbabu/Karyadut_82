<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <?= view('Modules/Laundry/_nav', ['tab' => $tab]) ?>
            </div>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Order ID</th>
                            <th>Customer Picture</th>
                            <th>Customer Name</th>
                            <th>Customer Phone</th>
                            <th>Subcategory</th>
                            <th>Description</th>
                            <th>Address</th>
                            <?php if (in_array($tab, ['pickup_assigned','pickup_completed','delivery_assigned','completed'])): ?>
                                <th><?= in_array($tab, ['delivery_assigned','completed']) ? 'Delivery Boy' : 'Pickup Boy' ?></th>
                                <th>Bill Details</th>
                            <?php endif; ?>
                            <th>Pickup Assigned</th>
                            <th>Requested At</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($bookings)): $i = 1; ?>
                            <?php foreach ($bookings as $val): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= esc($val['order_id'] ?? '') ?></td>
                                    <td>
                                        <img src="<?= base_url(($val['customer_picture'] && file_exists($val['customer_picture'])) ? $val['customer_picture'] : 'assets/admin/img/user-icon.png') ?>"
                                             style="height:50px;" alt="customer">
                                    </td>
                                    <td><?= esc($val['customer_name']  ?? '') ?></td>
                                    <td><?= esc($val['customer_phone'] ?? '') ?></td>
                                    <td><?= esc($val['subcategory']    ?? '') ?></td>
                                    <td>
                                        <?= esc($val['description'] ?? '') ?>
                                        <?php if (!empty($val['items'])): ?>
                                            <br>
                                            <button class="btn btn-info btn-xs"
                                                onclick='showItemsModal(<?= json_encode($val["items"]) ?>, "<?= esc($val["order_id"]) ?>")'>
                                                View Items
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($val['address'] ?? '') ?></td>

                                    <?php if (in_array($tab, ['pickup_assigned','pickup_completed','delivery_assigned','completed'])):
                                        $prefix = in_array($tab, ['delivery_assigned','completed']) ? 'delivery' : 'pickup';
                                    ?>
                                        <td>
                                            <?= esc($val[$prefix . '_boy_name']  ?? '-') ?><br>
                                            <?= esc($val[$prefix . '_boy_phone'] ?? '-') ?>
                                        </td>
                                        <td>
                                            <?= esc($val['amount'] ?? '') ?>
                                            <?php if (!empty($val['bill']) && file_exists($val['bill'])): ?>
                                                <br>
                                                <a href="javascript:;" onclick="showImage('<?= base_url($val['bill']) ?>')">
                                                    <img src="<?= base_url($val['bill']) ?>" class="img-responsive" style="max-height:50px">
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    <?php endif; ?>

                                    <td><?= esc($val['pickup_assigned_at'] ?? '-') ?></td>
                                    <td><?= esc($val['created_at'] ?? '') ?></td>
                                    <td><?= esc(($val['date'] ?? '') . ' ' . ($val['time'] ?? '')) ?></td>

                                    <td>
                                <?php
                                $statusLabels = [
                                    '0' => '<span class="label label-warning">New</span>',
                                    '1' => '<span class="label label-info">Confirmed</span>',
                                    '2' => '<span class="label label-primary">Pickup Assigned</span>',
                                    '3' => '<span class="label label-default">Pickup Completed</span>',
                                    '4' => '<span class="label label-primary">Delivery Assigned</span>',
                                    '5' => '<span class="label label-success">Completed</span>',
                                    '6' => '<span class="label label-danger">Admin Cancelled</span>',
                                    '7' => '<span class="label label-danger">Customer Cancelled</span>',
                                ];
                                ?>
                                        <?= $statusLabels[$val['status']] ?? esc($val['status']) ?>
                                        <br>
                                        <?php
                                        $s = $val['status'];
                                        if ($s == '0') echo esc($val['date'] . ' ' . $val['time']);
                                        elseif ($s == '1') echo esc($val['confirmed_at'] ?? '');
                                        elseif ($s == '2') echo esc($val['pickup_assigned_at'] ?? '');
                                        elseif ($s == '3') echo esc($val['picked_at'] ?? '');
                                        elseif ($s == '4') echo esc($val['delivery_assigned_at'] ?? '');
                                        elseif ($s == '5') echo esc($val['delivered_at'] ?? '');
                                        elseif (in_array($s, ['6','7'])) echo esc($val['cancelled_at'] ?? '');
                                        ?>
                                    </td>

                                    <td>
                                        <a class="btn btn-success btn-sm"
                                           href="<?= base_url('admin/laundry/view/' . $val['booking_id']) ?>">
                                            <i class="glyphicon glyphicon-eye-open"></i>
                                        </a>

                                        <?php if (in_array($val['status'], ['0','1','2','3','4'])): ?>
                                            <select class="btn btn-xs"
                                                    onchange="changeOrderStatus(this, <?= (int) $val['booking_id'] ?>)">
                                                <option value=""><?= order_status_for_admin((int) $val['status']) ?></option>
                                                <?php if ($val['status'] == '0'): ?>
                                                    <option value="1">Confirm</option>
                                                    <option value="6">Cancel</option>
                                                <?php elseif ($val['status'] == '1'): ?>
                                                    <option value="2">Pickup Assign</option>
                                                <?php elseif ($val['status'] == '2'): ?>
                                                    <option value="2">Pickup Re-Assign</option>
                                                <?php elseif ($val['status'] == '3'): ?>
                                                    <option value="4">Delivery Assign</option>
                                                <?php elseif ($val['status'] == '4'): ?>
                                                    <option value="4">Delivery Re-Assign</option>
                                                <?php endif; ?>
                                            </select>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="15" class="text-center text-muted">No bookings found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Items Modal -->
<div class="modal fade" id="itemsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Order Items — <span id="modalOrderId"></span></h4>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Item Name</th>
                                <th>Qty</th>
                                <th>Unit Price</th>
                                <th>Total Price</th>
                            </tr>
                        </thead>
                        <tbody id="itemsTableBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    // ── Status update ─────────────────────────────────────────────────────────
    function changeOrderStatus(el, bookingId) {
        var status = $(el).val();
        if (!status) return;

        var data = { id: bookingId, status: status };

        if (status == 2 || status == 4) {
            // Need to pick a boy first
            bootboxSelect(data, el);
        } else {
            doStatusUpdate(data, el);
        }
    }

    function doStatusUpdate(data, el) {
        $.post('<?= base_url('admin/laundry/change_order_status') ?>', data, function (res) {
            toastr.options = {
                closeButton: true,
                showMethod: 'slideDown',
                positionClass: 'toast-top-center',
                timeOut: 4000
            };
            if (res.status) {
                toastr.success('Updated successfully', 'Status');
                $(el).closest('tr').remove();
            } else {
                toastr.error(res.msg || 'Failed to update', 'Status');
                $(el).val(''); // reset select
            }
        }, 'json').fail(function () {
            toastr.error('Server error. Please try again.', 'Error');
            $(el).val('');
        });
    }

    function bootboxSelect(data, el) {
        $.get('<?= base_url('admin/laundry/get_pickup_boys/') ?>' + data.status, function (res) {
            if (!res.status) {
                toastr.error('No pickup boys available.', 'Error');
                $(el).val('');
                return;
            }
            bootbox.prompt({
                title: data.status == 2 ? 'Assign Pickup Boy' : 'Assign Delivery Boy',
                inputType: 'select',
                inputOptions: res.data,
                callback: function (boyId) {
                    if (boyId) {
                        data.pickup_boy_id = boyId;
                        doStatusUpdate(data, el);
                    } else {
                        $(el).val(''); // cancelled — reset select
                    }
                }
            });
        }, 'json').fail(function () {
            toastr.error('Failed to load pickup boys.', 'Error');
            $(el).val('');
        });
    }

    // ── Bill image preview ────────────────────────────────────────────────────
    function showImage(url) {
        bootbox.alert("<img src='" + url + "' class='img-responsive'>");
    }

    // ── Items modal ───────────────────────────────────────────────────────────
    function showItemsModal(items, orderId) {
        $('#modalOrderId').text(orderId);

        var html = '';
        if (!items || items.length === 0) {
            html = '<tr><td colspan="5" class="text-center">No items found</td></tr>';
        } else {
            $.each(items, function (i, it) {
                html += '<tr>'
                    + '<td>' + (i + 1) + '</td>'
                    + '<td>' + it.name + ' (' + it.kg_pcs + ')</td>'
                    + '<td>' + it.qty + '</td>'
                    + '<td>₹' + it.our_price + '</td>'
                    + '<td>₹' + it.total_price + '</td>'
                    + '</tr>';
            });
        }

        $('#itemsTableBody').html(html);
        $('#itemsModal').modal('show');
    }
</script>
