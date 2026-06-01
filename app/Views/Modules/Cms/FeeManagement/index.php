<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
        </div>
        <div class="ibox-content">
            <form id="formFees" class="form-horizontal" method="post"
                  action="<?= base_url('admin/feemanagement/submit_service') ?>">
                <?= csrf_field() ?>

                <div class="row">
                    <div class="col-md-8">
                        <div class="box-body">

                            <!-- Header -->
                            <div class="form-group">
                                <label class="col-sm-3 control-label"></label>
                                <div class="col-sm-8">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <strong>Reg. Fee (₹)</strong>
                                        </div>
                                        <div class="col-sm-4">
                                            <strong>Booking Fee (₹)</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Service Rows -->
                            <?php foreach ($services as $service): ?>
                                <div class="form-group">
                                    <label class="col-sm-3 control-label">
                                        <?= esc($service['name']) ?>
                                    </label>
                                    <div class="col-sm-8">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <input type="number" step="0.01" min="0"
                                                       name="reg_fee[]"
                                                       class="form-control"
                                                       placeholder="Reg. Fee"
                                                       value="<?= esc($service['reg_fee'] ?? 0) ?>">
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="number" step="0.01" min="0"
                                                       name="booking_fee[]"
                                                       class="form-control"
                                                       placeholder="Booking Fee"
                                                       value="<?= esc($service['booking_fee'] ?? 0) ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="id[]" value="<?= $service['id'] ?>">
                                </div>
                            <?php endforeach; ?>

                            <!-- Submit -->
                            <div class="form-group">
                                <div class="col-sm-offset-3 col-sm-8">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-check-circle-o"></i> Update Fees
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#formFees").validate({
        rules: {
            'reg_fee[]':     { required: true, min: 0 },
            'booking_fee[]': { required: true, min: 0 }
        },
        messages: {
            'reg_fee[]':     "Please enter registration fee",
            'booking_fee[]': "Please enter booking fee"
        }
    });
});
</script>