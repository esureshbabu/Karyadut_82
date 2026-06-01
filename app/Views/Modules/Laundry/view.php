<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/laundry') ?>">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="row">
                <?php
                $statusLabels = [
                    '0' => 'New', '1' => 'Confirmed', '2' => 'Pickup Assigned',
                    '3' => 'Pickup Completed', '4' => 'Delivery Assigned',
                    '5' => 'Completed', '6' => 'Admin Cancelled', '7' => 'Customer Cancelled',
                ];

                $fields = [
                    'Booking ID'          => $booking['order_id']             ?? '',
                    'Customer'            => $booking['customer_name']         ?? '',
                    'Customer Phone'      => $booking['customer_phone']        ?? '',
                    'Category'            => $booking['category']              ?? '',
                    'Subcategory'         => $booking['subcategory']           ?? '',
                    'Address'             => $booking['address']               ?? '',
                    'Description'         => $booking['description']           ?? '',
                    'Date & Time'         => ($booking['date'] ?? '') . ' ' . ($booking['time'] ?? ''),
                    'Pickup Boy'          => $booking['pickup_boy_name']       ?? '-',
                    'Pickup Boy Phone'    => $booking['pickup_boy_phone']      ?? '-',
                    'Delivery Boy'        => $booking['delivery_boy_name']     ?? '-',
                    'Delivery Boy Phone'  => $booking['delivery_boy_phone']    ?? '-',
                    'Amount'              => $booking['amount'] ? '₹ ' . $booking['amount'] : '-',
                    'Status'              => $statusLabels[$booking['status']] ?? $booking['status'],
                    'Created At'          => $booking['created_at']            ?? '',
                ];

                // Conditional date fields — only show if not null/empty
                $dateCols = [
                    'Confirmed At'          => 'confirmed_at',
                    'Pickup Assigned At'    => 'pickup_assigned_at',
                    'Picked At'             => 'picked_at',
                    'Delivery Assigned At'  => 'delivery_assigned_at',
                    'Delivered At'          => 'delivered_at',
                    'Cancelled At'          => 'cancelled_at',
                ];
                foreach ($dateCols as $label => $col) {
                    if (!empty($booking[$col]) && $booking[$col] !== '0000-00-00 00:00:00') {
                        $fields[$label] = $booking[$col];
                    }
                }

                foreach ($fields as $label => $value): ?>
                    <div class="col-md-6">
                        <div class="form-group row" style="margin-bottom:8px;">
                            <label class="col-sm-5 control-label">
                                <strong><?= $label ?></strong>
                            </label>
                            <div class="col-sm-7">
                                <p class="form-control-static"><?= esc($value) ?: '-' ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Bill Image -->
            <?php if (!empty($booking['bill']) && file_exists(ROOTPATH . 'public/' . $booking['bill'])): ?>
                <div class="row" style="margin-top:15px;">
                    <div class="col-md-12">
                        <label><strong>Bill Image</strong></label><br>
                        <a href="javascript:;" onclick="showImage('<?= base_url($booking['bill']) ?>')">
                            <img src="<?= base_url($booking['bill']) ?>"
                                 class="img-thumbnail" style="max-height:100px;">
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Items Table -->
            <?php if (!empty($booking['items'])): ?>
                <div class="row" style="margin-top:20px;">
                    <div class="col-md-8">
                        <h4><strong>Items Information</strong></h4>
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Item</th>
                                    <th>KG/PCS</th>
                                    <th>Qty</th>
                                    <th>Market Price</th>
                                    <th>Our Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $grandTotal = 0;
                                $i = 1;
                                foreach ($booking['items'] as $it):
                                    $grandTotal += $it['total_price'];
                                ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><strong><?= esc($it['name']) ?></strong></td>
                                        <td><?= esc($it['kg_pcs']) ?></td>
                                        <td><?= esc($it['qty']) ?></td>
                                        <td>₹ <?= number_format($it['market_price'], 2) ?></td>
                                        <td>₹ <?= number_format($it['our_price'], 2) ?></td>
                                        <td>₹ <?= number_format($it['total_price'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <p class="text-right">
                            <strong>Grand Total:</strong>
                            <span class="label label-success" style="font-size:14px;">
                                ₹ <?= number_format($grandTotal, 2) ?>
                            </span>
                        </p>
                    </div>
                </div>
            <?php else: ?>
                <p class="text-muted" style="margin-top:15px;">No items found for this booking.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function showImage(url) {
    bootbox.alert("<img src='" + url + "' class='img-responsive'>");
}
</script>