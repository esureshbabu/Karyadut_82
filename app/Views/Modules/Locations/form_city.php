<?php $isEdit = !empty($city); ?>
<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/locations') ?>">
                    <i class="fa fa-mail-reply"></i> Back
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="row">
                <div class="col-md-8">
                    <form id="formCity" class="form-horizontal" method="post"
                          action="<?= base_url('admin/locations/submit_city') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= $isEdit ? $city->id : '' ?>">

                        <div class="form-group">
                            <label class="col-sm-3 text-right control-label">City Name</label>
                            <div class="col-sm-6">
                                <input type="text" name="city" class="form-control"
                                       placeholder="City Name"
                                       value="<?= esc($city->city ?? '') ?>">
                                <input type="hidden" name="city_full" value="<?= esc($city->city ?? '') ?>">
                                <span id="errorMsg" style="color:#ff0000;"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 text-right control-label">
                                Alias City Name <br><small>For Customer</small>
                            </label>
                            <div class="col-sm-6">
                                <input type="text" name="alias_city" class="form-control"
                                       placeholder="Alias City Name"
                                       value="<?= esc($city->alias_city ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 text-right control-label">Latitude</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="latitude"
                                       placeholder="Enter Latitude"
                                       value="<?= esc($city->latitude ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 text-right control-label">Longitude</label>
                            <div class="col-sm-6">
                                <input type="text" class="form-control" name="longitude"
                                       placeholder="Enter Longitude"
                                       value="<?= esc($city->longitude ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 text-right control-label">Status</label>
                            <div class="col-sm-6">
                                <label class="radio-inline">
                                    <input type="radio" name="status" value="1"
                                           <?= !$isEdit || $city->status ? 'checked' : '' ?>> Active
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status" value="0"
                                           <?= $isEdit && !$city->status ? 'checked' : '' ?>> Inactive
                                </label>
                            </div>
                        </div>

                        <div class="box-footer">
                            <div class="col-sm-offset-3 col-sm-6">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-check-circle-o"></i>
                                    <?= $isEdit ? 'Update' : 'Submit' ?>
                                </button>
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
    $("#formCity").validate({
        rules: {
            city:   { required: true, minlength: 2 },
            status: "required"
        },
        messages: {
            city:   { required: "Please enter city name", minlength: "At least 2 characters" },
            status: "Please select status"
        }
    });
});
</script>