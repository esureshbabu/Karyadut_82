<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <button class="btn btn-info btn-outline">
                <i class="fa fa-circle"></i>
                <?= $customer->status ? 'Active' : 'Inactive' ?>
            </button>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/laundry/customers') ?>">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="row">
                <?php
                $fields = [
                    'Customer Name'  => $customer->name,
                    'Customer Phone' => $customer->phone,
                    'Status'         => $customer->status ? 'Active' : 'Inactive',
                    'Created On'     => $customer->created_at,
                ];
                foreach ($fields as $label => $value): ?>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label"><?= $label ?></label>
                            <p class="form-control-static"><?= esc($value) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (!empty($customer->picture)): ?>
                <div class="row" style="margin-top:15px;">
                    <div class="col-md-3">
                        <label class="control-label">Profile Picture</label>
                        <div>
                            <img src="<?= base_url($customer->picture) ?>"
                                 class="img-thumbnail" style="max-height:120px;">
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>