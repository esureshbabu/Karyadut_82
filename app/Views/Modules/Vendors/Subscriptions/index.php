<div class="col-md-12">
    <div class="ibox float-e-margins">

        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-xs <?= $tab === 'active' ? 'btn-primary' : 'btn-default' ?>"
                   href="<?= base_url('admin/subscriptions/active') ?>">
                    <i class="fa fa-check-circle"></i> Active
                    <span class="badge"><?= $counts['active'] ?></span>
                </a>
                <a class="btn btn-xs <?= $tab === 'expired' ? 'btn-danger' : 'btn-default' ?>"
                   href="<?= base_url('admin/subscriptions/inactive') ?>">
                    <i class="fa fa-times-circle"></i> Expired
                    <span class="badge"><?= $counts['expired'] ?></span>
                </a>
            </div>
        </div>

        <div class="ibox-content">
            <div id="response-message"></div>

            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Vendor</th>
                            <th>Business Name</th>
                            <th>Email / Phone</th>
                            <th>Plan</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Payment ID</th>
                            <th>Status</th>
                            <th>History</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($subscriptions)): $i = 1; ?>
                            <?php foreach ($subscriptions as $rec):
                                $expired  = strtotime($rec['end_date']) < time();
                                $daysLeft = ceil((strtotime($rec['end_date']) - time()) / 86400);
                            ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><strong><?= esc($rec['vendor_name']) ?></strong></td>
                                    <td><?= esc($rec['business_name']) ?></td>
                                    <td>
                                        <?= esc($rec['email']) ?><br>
                                        <small class="text-muted"><?= esc($rec['phone']) ?></small>
                                    </td>
                                    <td>
                                        <span class="label <?= ($rec['plan_type'] == 1) ? 'label-primary' : 'label-default' ?>">
                                            <?= ($rec['plan_type'] == 1) ? 'Paid' : 'Free' ?>
                                        </span>
                                    </td>
                                    <td><?= date('d M Y', strtotime($rec['start_date'])) ?></td>
                                    <td>
                                        <?= date('d M Y', strtotime($rec['end_date'])) ?>
                                        <?php if (!$expired && $daysLeft <= 7): ?>
                                            <br>
                                            <small class="text-warning">
                                                <i class="fa fa-exclamation-triangle"></i>
                                                <?= $daysLeft ?> day<?= $daysLeft != 1 ? 's' : '' ?> left
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td><code>#<?= esc($rec['payment_id']) ?></code></td>
                                    <td>
                                        <?php if ($expired): ?>
                                            <span class="label label-danger">Expired</span>
                                        <?php else: ?>
                                            <span class="label label-success">Active</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button type="button"
                                                class="btn btn-info btn-xs btn-outline view-history"
                                                data-vendor-id="<?= $rec['vendor_id'] ?>"
                                                data-toggle="tooltip"
                                                title="View all subscriptions">
                                            <i class="fa fa-history"></i> History
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted">
                                    No subscriptions found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Subscription History Modal -->
<div class="modal fade" id="subscriptionHistoryModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">
                    <i class="fa fa-history"></i> Subscription History —
                    <span id="modal-vendor-label" class="text-primary"></span>
                </h4>
            </div>
            <div class="modal-body">
                <div id="history-loader" class="text-center" style="display:none; padding:30px 0;">
                    <i class="fa fa-spinner fa-spin fa-2x text-muted"></i>
                    <p class="text-muted" style="margin-top:8px;">Loading history...</p>
                </div>
                <div class="table-responsive" id="history-table-wrap" style="display:none;">
                    <table class="table table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Status</th>
                                <th>Payment ID</th>
                                <th>Subscribed On</th>
                            </tr>
                        </thead>
                        <tbody id="history-tbody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function showMessage(type, msg) {
    var html = '<div class="alert alert-' + type + ' alert-dismissible" role="alert">' +
        '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
        msg + '</div>';
    $('#response-message').html(html).fadeIn();
    $('html, body').animate({ scrollTop: $('#response-message').offset().top - 70 }, 600);
    setTimeout(function() { $(".alert").fadeOut(); }, 5000);
}

$(document).on('click', '.view-history', function() {
    var vendorId = $(this).data('vendor-id');

    $('#history-tbody').empty();
    $('#modal-vendor-label').text('');
    $('#history-loader').show();
    $('#history-table-wrap').hide();
    $('#subscriptionHistoryModal').modal('show');

    $.ajax({
        url: "<?= base_url('admin/subscriptions/vendor_history') ?>",
        type: 'POST',
        data: {
            vendor_id: vendorId,
            "<?= csrf_token() ?>": "<?= csrf_hash() ?>"
        },
        dataType: 'json',
        success: function(res) {
            $('#history-loader').hide();
            if (res.status) {
                var label = res.business_name
                    ? res.vendor_name + ' <small class="text-muted">(' + res.business_name + ')</small>'
                    : res.vendor_name;
                $('#modal-vendor-label').html(label);
                $('#history-tbody').html(res.html);
                $('#history-table-wrap').show();
            } else {
                showMessage('danger', res.message || 'Failed to load history.');
                $('#subscriptionHistoryModal').modal('hide');
            }
        },
        error: function() {
            $('#history-loader').hide();
            showMessage('danger', 'Something went wrong. Please try again.');
            $('#subscriptionHistoryModal').modal('hide');
        }
    });
});

$('[data-toggle="tooltip"]').tooltip();
</script>