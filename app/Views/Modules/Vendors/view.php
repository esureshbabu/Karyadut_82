<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/vendors') ?>">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="row">
                <div class="col-md-6">
                    <?php
                    $fields = [
                        'Name'             => $vendor->name,
                        'Email'            => $vendor->email,
                        'Phone'            => $vendor->phone,
                        'Business Name'    => $vendor->business_name,
                        'Address'          => $vendor->address,
                        'About Business'   => $vendor->about_business,
                        'Experience Years' => $vendor->experience_yrs,
                        'Aadhar Number'    => $vendor->adhar_no,
                        'Reg. Fee'         => $vendor->reg_fee,
                        'Per Booking Fee'  => $vendor->per_booking_fee,
                        'Status'           => $vendor->status ? 'Active' : 'Inactive',
                        'Is Approved'      => $vendor->is_approved ? 'Yes' : 'No',
                        'Account Approved' => $vendor->account_approved ? 'Yes' : 'No',
                        'Reg. Fee Status'  => $vendor->reg_fee_status ? 'Paid' : 'Not Paid',
                        'Created At'       => $vendor->created_at,
                    ];
                    foreach ($fields as $label => $value): ?>
                        <div class="form-group row">
                            <label class="col-sm-4 control-label"><?= $label ?></label>
                            <div class="col-sm-8">
                                <p class="form-control-static"><?= esc($value) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php foreach (['Aadhar Front' => $vendor->adhar_front_image,
                                    'Aadhar Back'  => $vendor->adhar_back_image,
                                    'Picture'      => $vendor->picture] as $label => $img): ?>
                        <?php if (!empty($img)): ?>
                            <div class="form-group row">
                                <label class="col-sm-4 control-label"><?= $label ?></label>
                                <div class="col-sm-8">
                                    <img data-enlargable src="<?= base_url($img) ?>"
                                         class="img-thumbnail" style="max-width:150px;">
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$('img[data-enlargable]').addClass('img-enlargable').click(function() {
    var src = $(this).attr('src');
    $('<div>').css({ background: 'RGBA(0,0,0,.5) url(' + src + ') no-repeat center', backgroundSize: 'contain',
        width: '100%', height: '100%', position: 'fixed', zIndex: '10000', top: '0', left: '0', cursor: 'zoom-out'
    }).click(function() { $(this).remove(); }).appendTo('body');
});
</script>