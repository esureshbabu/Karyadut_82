<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/customers') ?>">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group row">
                        <label class="col-sm-3 control-label">Profile Image</label>
                        <div class="col-sm-8">
                            <img data-enlargable
                                 src="<?= !empty($customer->picture) ? base_url('uploads/customers/' . $customer->picture) : base_url('assets/admin/img/user-icon.png') ?>"
                                 style="width:80px;height:80px;object-fit:cover;" class="img-thumbnail">
                        </div>
                    </div>

                    <?php
                    $fields = [
                        'Name'       => $customer->name,
                        'Phone'      => $customer->phone,
                        'Email'      => $customer->email,
                        'Address'    => $customer->address,
                        'Created On' => $customer->created_at,
                        'Status'     => $customer->status ? '<span class="label label-success">Active</span>'
                                                          : '<span class="label label-danger">Inactive</span>',
                    ];
                    foreach ($fields as $label => $value): ?>
                        <div class="form-group row">
                            <label class="col-sm-3 control-label"><?= $label ?></label>
                            <div class="col-sm-8">
                                <p class="form-control-static"><?= $value ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$('img[data-enlargable]').addClass('img-enlargable').click(function() {
    var src = $(this).attr('src');
    $('<div>').css({ background: 'RGBA(0,0,0,.5) url(' + src + ') no-repeat center',
        backgroundSize: 'contain', width: '100%', height: '100%',
        position: 'fixed', zIndex: '10000', top: '0', left: '0', cursor: 'zoom-out'
    }).click(function() { $(this).remove(); }).appendTo('body');
});
</script>