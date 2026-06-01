<?php
$navLinks = [
    'new_requests'      => ['url' => 'admin/laundry/new_requests',      'label' => 'New Requests'],
    'order_confirmed'   => ['url' => 'admin/laundry/order_confirmed',    'label' => 'Order Confirmed'],
    'pickup_assigned'   => ['url' => 'admin/laundry/pickup_assigned',    'label' => 'Pickup Assigned'],
    'pickup_completed'  => ['url' => 'admin/laundry/pickup_completed',   'label' => 'Pickup Completed'],
    'delivery_assigned' => ['url' => 'admin/laundry/delivery_assigned',  'label' => 'Delivery Assigned'],
    'completed'         => ['url' => 'admin/laundry/completed',          'label' => 'Completed'],
    'admin_cancelled'   => ['url' => 'admin/laundry/admin_cancelled',    'label' => 'Admin Cancelled'],
    'customer_cancelled'=> ['url' => 'admin/laundry/customer_cancelled', 'label' => 'Customer Cancelled'],
];
$currentTab = $tab ?? '';
?>
<?php foreach ($navLinks as $key => $link): ?>
    <a class="btn btn-xs <?= $currentTab === $key ? 'btn-primary' : 'btn-default' ?>"
       href="<?= base_url($link['url']) ?>">
        <?= $link['label'] ?>
    </a>
<?php endforeach; ?>