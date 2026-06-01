<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?> — <?= esc($order->order_id) ?></h5>
            <div class="ibox-tools">
                <a href="<?= base_url('admin/store/orders') ?>" class="btn btn-default btn-sm">
                    <i class="fa fa-arrow-left"></i> Back
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="row">
                <div class="col-md-6">
                    <h4>Order Info</h4>
                    <?php
                    $orderFields = [
                        'Order ID'     => $order->order_id,
                        'Status'       => $order->status_name,
                        'Created At'   => date('d M Y, h:i A', strtotime($order->created_at)),
                        'Total Amount' => '₹ ' . number_format($order->amount, 2),
                    ];
                    foreach ($orderFields as $label => $value): ?>
                        <p><strong><?= $label ?>:</strong> <?= esc($value) ?></p>
                    <?php endforeach; ?>
                </div>
                <div class="col-md-6">
                    <h4>Customer Info</h4>
                    <?php
                    $customerFields = [
                        'Name'          => $order->customer_name ?? 'Guest',
                        'Phone'         => $order->phone ?? '-',
                        'Delivery Addr' => $order->delivery_address,
                        'Delivery Type' => ucfirst($order->delivery_type),
                    ];
                    foreach ($customerFields as $label => $value): ?>
                        <p><strong><?= $label ?>:</strong> <?= esc($value) ?></p>
                    <?php endforeach; ?>
                    <?php if ($order->delivery_type == 'schedule'): ?>
                        <p><strong>Delivery Date:</strong>
                            <?= $order->delivery_date ? date('d M Y, h:i A', strtotime($order->delivery_date)) : '-' ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="table-responsive" style="margin-top:20px;">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Item</th>
                            <th>Image</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($items as $item):
                            $total = $item['unit_price'] * $item['quantity'];
                        ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($item['name']) ?></td>
                                <td>
                                    <img src="<?= base_url($item['image'] ?: 'assets/admin/img/preview.png') ?>"
                                         class="img-thumbnail" style="width:80px;height:60px;object-fit:cover;">
                                </td>
                                <td><?= esc($item['quantity'] . ' x ' . $item['description']) ?></td>
                                <td>₹ <?= number_format($item['unit_price'], 2) ?></td>
                                <td>₹ <?= number_format($total, 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="5" class="text-right">Grand Total:</th>
                            <th>₹ <?= number_format($order->amount, 2) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>