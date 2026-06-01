<div class="col-md-6">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5>Sub Unit Details</h5>
            <div class="ibox-tools">
                <a href="<?= base_url('admin/locations/sub_units') ?>" class="btn btn-primary btn-sm">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <?php
            $fields = [
                'Sub Unit Name' => $unit->unit_name,
                'Main Unit'     => $unit->main_unit,
                'City'          => $unit->city,
                'Latitude'      => $unit->latitude ?? '-',
                'Longitude'     => $unit->longitude ?? '-',
                'Radius'        => ($unit->radius ?? '-') . ' KM',
                'Pincode'       => $unit->pincode ?? '-',
                'Status'        => $unit->status
                    ? '<span class="label label-info">Active</span>'
                    : '<span class="label label-danger">Inactive</span>',
            ];
            foreach ($fields as $label => $value): ?>
                <div class="form-group row" style="margin-bottom:8px;">
                    <label class="col-sm-4 control-label"><strong><?= $label ?></strong></label>
                    <div class="col-sm-8"><p class="form-control-static"><?= $value ?></p></div>
                </div>
            <?php endforeach; ?>
            <div style="margin-top:15px;">
                <a href="<?= base_url('admin/locations/edit_sub_unit/' . $unit->id) ?>"
                   class="btn btn-primary btn-sm">
                    <i class="glyphicon glyphicon-edit"></i> Edit
                </a>
            </div>
        </div>
    </div>
</div>