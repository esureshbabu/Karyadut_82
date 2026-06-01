<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/store/categories') ?>">Categories</a>
                <a class="btn btn-default btn-sm" href="<?= base_url('admin/store/items') ?>">Items</a>
            </div>
        </div>
        <div class="ibox-content">
            <div id="response-message"></div>
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Address</th>
                            <th>Delivery Type</th>
                            <th>Delivery Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($orders)): $i = 1; ?>
                            <?php foreach ($orders as $rec): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><strong><?= esc($rec['order_id']) ?></strong></td>
                                    <td><?= esc($rec['customer_name']) ?></td>
                                    <td><?= esc($rec['delivery_address']) ?></td>
                                    <td>
                                        <span class="badge badge-<?= $rec['delivery_type'] == 'quick' ? 'info' : 'warning' ?>">
                                            <?= ucfirst(esc($rec['delivery_type'])) ?>
                                        </span>
                                    </td>
                                    <td><?= !empty($rec['delivery_date']) ? date('d-M-Y h:i A', strtotime($rec['delivery_date'])) : 'N/A' ?></td>
                                    <td>₹ <?= number_format($rec['amount'], 2) ?></td>
                                    <td>
                                        <select class="btn btn-xs order-status-select
                                            <?= $rec['status_id'] == 1 ? 'btn-info' : ($rec['status_id'] == 2 ? 'btn-warning' : 'btn-success') ?>"
                                                data-id="<?= $rec['id'] ?>">
                                            <?php foreach ($statuses as $status): ?>
                                                <option value="<?= $status['id'] ?>"
                                                    <?= $rec['status_id'] == $status['id'] ? 'selected' : '' ?>>
                                                    <?= ucfirst(esc($status['status'])) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <a href="<?= base_url('admin/store/view_order/' . $rec['id']) ?>"
                                           class="btn btn-success btn-sm">
                                            <i class="glyphicon glyphicon-eye-open"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger btn-sm delete-order"
                                                data-id="<?= $rec['id'] ?>">
                                            <i class="glyphicon glyphicon-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted">No orders found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function showMessage(type, msg) {
    var html = '<div class="alert alert-' + type + ' alert-dismissible" role="alert">' +
        '<button type="button" class="close" data-dismiss="alert">&times;</button>' + msg + '</div>';
    $('#response-message').html(html).fadeIn();
    $('html, body').animate({ scrollTop: $('#response-message').offset().top - 70 }, 600);
    setTimeout(function() { $(".alert").fadeOut(); }, 5000);
}

$(document).on("change", ".order-status-select", function() {
    var $this = $(this), id = $this.data("id"), newStatus = $this.val();
    $.ajax({
        url: "<?= base_url('admin/store/change_order_status') ?>",
        type: "POST", data: { id: id, status_id: newStatus }, dataType: "json",
        success: function(res) {
            if (res.status) {
                showMessage("success", res.message);
                $this.removeClass("btn-info btn-warning btn-success btn-danger");
                if (newStatus == 1) $this.addClass("btn-info");
                else if (newStatus == 2) $this.addClass("btn-warning");
                else $this.addClass("btn-success");
            } else {
                showMessage("danger", res.message);
            }
        }
    });
});

$(document).on('click', '.delete-order', function(e) {
    e.preventDefault();
    var $this = $(this), id = $this.data('id');
    confirmAndDelete({
        url: "<?= base_url('admin/store/delete_order') ?>",
        data: { id: id },
        rowElement: $this.closest('tr')
    });
});
</script>