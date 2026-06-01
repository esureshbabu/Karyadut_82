<?php $isEdit = !empty($charge); ?>
<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/laundry/charges') ?>">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="row">
                <div class="col-md-6">
                    <form id="formCharges" class="form-horizontal" method="post"
                          action="<?= base_url('admin/laundry/submit_charges') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= $isEdit ? $charge->id : '' ?>">

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Service Name</label>
                            <div class="col-sm-8">
                                <input type="text" name="name" class="form-control"
                                       placeholder="Name"
                                       value="<?= esc($charge->name ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">KG/PCS</label>
                            <div class="col-sm-8">
                                <input type="text" name="kg_pcs" class="form-control"
                                       placeholder="KG/PCS"
                                       value="<?= esc($charge->kg_pcs ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Market Price</label>
                            <div class="col-sm-8">
                                <input type="text" name="market_price" class="form-control"
                                       placeholder="Market Price"
                                       value="<?= esc($charge->market_price ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Our Price</label>
                            <div class="col-sm-8">
                                <input type="text" name="our_price" class="form-control"
                                       placeholder="Our Price"
                                       value="<?= esc($charge->our_price ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Status</label>
                            <div class="col-sm-8">
                                <label class="radio-inline">
                                    <input type="radio" name="status" value="1"
                                           <?= !$isEdit || $charge->status != 0 ? 'checked' : '' ?>> Active
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status" value="0"
                                           <?= $isEdit && $charge->status == 0 ? 'checked' : '' ?>> Inactive
                                </label>
                            </div>
                        </div>

                        <div class="box-footer row">
                            <div class="col-sm-offset-3 col-sm-8">
                                <button type="submit" class="btn btn-primary">
                                    <?= $isEdit ? 'Update' : 'Add' ?> Charges
                                </button>
                                <button type="reset" class="btn btn-danger">Clear</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#formCharges").validate({
        rules: {
            name:         { required: true, minlength: 3 },
            kg_pcs:       { required: true },
            market_price: { required: true },
            our_price:    { required: true }
        },
        messages: {
            name:         { required: "Please enter service name", minlength: "At least 3 characters" },
            kg_pcs:       "Please enter KG/PCS",
            market_price: "Please enter market price",
            our_price:    "Please enter our price"
        }
    });
});
</script>