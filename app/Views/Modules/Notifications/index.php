<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm"
                   href="<?= base_url('admin/notifications/send_notification') ?>">
                    <i class="fa fa-send"></i> Send Notification
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>For</th>
                            <th>Title</th>
                            <th>Message</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $forLabels = [1 => 'Customer', 2 => 'Vendor'];
                        $i = 1;
                        foreach ($notifications as $n): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td>
                                    <span class="label <?= $n['type'] == 1 ? 'label-info' : 'label-warning' ?>">
                                        <?= $forLabels[$n['type']] ?? 'Unknown' ?>
                                    </span>
                                </td>
                                <td><?= esc($n['title']) ?></td>
                                <td style="word-break:break-all;max-width:300px;">
                                    <?= esc($n['description']) ?>
                                </td>
                                <td><?= esc($n['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>