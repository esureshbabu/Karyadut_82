<?php $maxLength = 70; $i = 1; ?>
<div class="table-responsive">
    <table class="table table-hover dataTables-example footable">
        <thead>
            <tr>
                <th>#</th>
                <th>Booking Id</th>
                <th>Customer Name</th>
                <th>Customer Mobile</th>
                <th>Category</th>
                <th>Subcategory</th>
                <th>Work Description</th>
                <th>City</th>
                <th>Address</th>
                <th>Work Type</th>
                <th>Vendor Id</th>
                <th>Vendor Name</th>
                <th>Vendor Mobile</th>
                <th>Vendor Comment</th>
                <th>Proposal Date</th>
                <th>Request Date</th>
                <th>Deadline</th>
                <?php if ($showCompleted ?? false): ?>
                    <th>Completed Date</th>
                <?php endif; ?>
                <?php if ($showCanceled ?? false): ?>
                    <th>Cancelled Date</th>
                <?php endif; ?>
                <?php if ($showAction ?? true): ?>
                    <th>Action</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $val): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= esc($val['order_id']) ?></td>
                    <td><?= esc($val['customer_name']) ?></td>
                    <td><?= esc($val['customer_phone']) ?></td>
                    <td><?= esc($val['category_name']) ?></td>
                    <td><?= esc($val['subcategory_name'] ?? '') ?></td>
                    <td>
                        <?= esc($val['work_description']) ?>
                        <?php if (!empty($val['image']) && file_exists($val['image'])): ?>
                            <a href="javascript:;" onclick="showModalContent('Image','<img src=<?= base_url($val['image']) ?>>')">
                                <i class="fa fa-image"></i>
                            </a>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($val['city'] ?? '') ?></td>
                    <td><?= esc($val['address']) ?></td>
                    <td><?= esc($val['category_name']) ?></td>
                    <td><?= esc($val['vendor_idd'] ?? '') ?></td>
                    <td><?= esc($val['name'] ?? '') ?></td>
                    <td><?= esc($val['phone'] ?? '') ?></td>
                    <td>
                        <?php if (strlen($val['vendor_comment'] ?? '') > $maxLength): ?>
                            <?= esc(substr($val['vendor_comment'], 0, $maxLength)) ?>
                            <a href="javascript:;" onclick="showModalContent('Vendor Comment','<?= base64_encode($val['vendor_comment']) ?>',1)">...show</a>
                        <?php else: ?>
                            <?= esc($val['vendor_comment'] ?? '') ?>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($val['vendor_comments_created'] ?? '') ?></td>
                    <td><?= esc($val['accepted'] ?? $val['booking_created_at']) ?></td>
                    <td><?= esc($val['date'] . ' ' . $val['time']) ?></td>
                    <?php if ($showCompleted ?? false): ?>
                        <td><?= esc($val['completed_date'] ?? '') ?></td>
                    <?php endif; ?>
                    <?php if ($showCanceled ?? false): ?>
                        <td><?= esc($val['booking_updated_at'] ?? '') ?></td>
                    <?php endif; ?>
                    <?php if ($showAction ?? true): ?>
                        <td>
                            <a class="btn btn-success btn-sm"
                               href="<?= base_url('admin/bookings/view/' . ($viewStatus ?? 4) . '_' . $val['booking_id']) ?>">
                                <i class="glyphicon glyphicon-eye-open"></i>
                            </a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>