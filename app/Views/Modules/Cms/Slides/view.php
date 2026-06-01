<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/slides') ?>">
                    <i class="fa fa-mail-reply"></i> Back
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <?php
            $types = [1=>'Customer', 2=>'Vendor', 3=>'Laundry',
                      4=>'Customer Footer', 5=>'Vendor Footer', 6=>'Store'];
            $fields = [
                'Title'  => $result->name,
                'Type'   => $types[$result->type] ?? 'Unknown',
                'Status' => $result->status
                    ? '<span class="label label-success">Active</span>'
                    : '<span class="label label-danger">Inactive</span>',
            ];
            foreach ($fields as $label => $value): ?>
                <div class="form-group row" style="margin:10px 0;">
                    <label class="col-sm-2 control-label"><?= $label ?></label>
                    <div class="col-sm-8">
                        <p class="form-control-static"><?= $value ?></p>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="form-group row" style="margin:10px 0;">
                <label class="col-sm-2 control-label">Picture</label>
                <div class="col-sm-4">
                    <img src="<?= base_url(!empty($result->picture) ? $result->picture : 'assets/admin/img/preview.png') ?>"
                         class="img-thumbnail" style="width:200px;height:130px;object-fit:cover;">
                </div>
            </div>

            <div style="margin:15px 0;">
                <a href="<?= base_url('admin/slides/edit/' . $result->id) ?>"
                   class="btn btn-primary btn-sm">
                    <i class="glyphicon glyphicon-edit"></i> Edit
                </a>
                <a href="<?= base_url('admin/slides/delete/' . $result->id) ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Are you sure?')">
                    <i class="glyphicon glyphicon-trash"></i> Delete
                </a>
            </div>
        </div>
    </div>
</div>