<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/services') ?>">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="row">
                <div class="col-md-6">
                    <?php
                    $featureLabels = [0=>'None', 1=>'Visible to customer app only',
                                      2=>'Visible to Vendor app only', 3=>'Visible to vendor and customer app',
                                      4=>'Laundry Services'];
                    $fields = [
                        'Name'         => $service->name,
                        'Alias Name'   => $service->alias_name,
                        'Group'        => $service->group_name ?? '',
                        'Features'     => $featureLabels[$service->features] ?? 'Unknown',
                        'Image Upload' => $service->upload_image ? 'Required' : 'Not Required',
                        'Status'       => $service->status
                            ? '<span class="label label-success">Active</span>'
                            : '<span class="label label-danger">Inactive</span>',
                    ];
                    foreach ($fields as $label => $value): ?>
                        <div class="form-group row">
                            <label class="col-sm-3 control-label"><?= $label ?></label>
                            <div class="col-sm-8"><p class="form-control-static"><?= $value ?></p></div>
                        </div>
                    <?php endforeach; ?>

                    <div class="form-group row">
                        <label class="col-sm-3 control-label">Subcategories</label>
                        <div class="col-sm-8">
                            <?php foreach ($selected_subcategory as $sub): ?>
                                <span class="label label-success"><?= esc($sub['service_name']) ?></span>&nbsp;
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 control-label">Image</label>
                        <div class="col-sm-8">
                            <img src="<?= base_url('uploads/services/' . $service->photo) ?>"
                                 onerror="this.src='<?= base_url('assets/admin/img/default.png') ?>'"
                                 class="img-thumbnail" style="max-width:200px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>