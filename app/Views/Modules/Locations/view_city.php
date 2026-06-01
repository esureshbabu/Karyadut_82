<div class="col-md-6">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5>City Details</h5>
            <div class="ibox-tools">
                <a href="<?= base_url('admin/locations') ?>" class="btn btn-primary btn-sm">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <?php
            $fields = [
                'City'      => $city->city,
                'Alias'     => $city->alias_city ?? '-',
                'Latitude'  => $city->latitude ?? '-',
                'Longitude' => $city->longitude ?? '-',
                'Status'    => $city->status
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
                <a href="<?= base_url('admin/locations/edit_city/' . $city->id) ?>"
                   class="btn btn-primary btn-sm">
                    <i class="glyphicon glyphicon-edit"></i> Edit
                </a>
            </div>
        </div>
    </div>
</div>