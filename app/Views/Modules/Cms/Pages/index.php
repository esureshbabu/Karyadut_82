<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-default btn-sm" href="<?= base_url('admin/cms/settings') ?>">
                    <i class="fa fa-cog"></i> Settings
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($lists as $val): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($val['title']) ?></td>
                                <td>
                                    <div class="truncate-text">
                                        <?= esc(substr(strip_tags($val['description']), 0, 80)) ?>...
                                    </div>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/cms/edit/' . $val['id']) ?>"
                                       class="btn btn-primary btn-sm">
                                        <i class="glyphicon glyphicon-edit"></i>
                                    </a>
                                    <a href="<?= base_url('admin/cms/view/' . $val['id']) ?>"
                                       class="btn btn-danger btn-sm">
                                        <i class="glyphicon glyphicon-eye-open"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>