<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-default btn-sm" href="<?= base_url('admin/cms') ?>">
                    <i class="fa fa-file-text"></i> CMS Pages
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Setting Key</th>
                            <th>Value</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($lists as $val): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td>
                                    <code><?= esc($val['title']) ?></code>
                                </td>
                                <td><?= esc($val['description']) ?></td>
                                <td>
                                    <a href="<?= base_url('admin/cms/edit_setting/' . $val['id']) ?>"
                                       class="btn btn-primary btn-sm">
                                        <i class="glyphicon glyphicon-edit"></i>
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