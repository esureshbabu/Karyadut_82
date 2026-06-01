<?php $isEdit = !empty($unit); ?>
<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/locations/main_units') ?>">
                    <i class="fa fa-mail-reply"></i> Back
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="row">
                <div class="col-md-6">
                    <form id="formUnit" class="form-horizontal" method="post"
                          action="<?= base_url('admin/locations/submit_main_unit') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= $isEdit ? $unit->id : '' ?>">

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Alias Name</label>
                            <div class="col-sm-8">
                                <input type="text" name="alias_name" class="form-control"
                                       placeholder="Alias name"
                                       value="<?= esc($unit->alias_name ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Select City</label>
                            <div class="col-sm-8">
                                <select class="form-control select2" name="city_id" id="city_id">
                                    <option value="">Select City</option>
                                    <?php foreach ($cities as $c): ?>
                                        <option value="<?= $c['id'] ?>"
                                            <?= $isEdit && $unit->city_id == $c['id'] ? 'selected' : '' ?>>
                                            <?= esc($c['city']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Main Unit Name</label>
                            <div class="col-sm-8">
                                <input type="text" name="unit" class="form-control"
                                       placeholder="Main unit name"
                                       value="<?= esc($unit->unit_name ?? '') ?>">
                                <span id="errorMsg" style="color:#ff0000;"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Latitude</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="latitude"
                                       placeholder="Latitude"
                                       value="<?= esc($unit->latitude ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Longitude</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="longitude"
                                       placeholder="Longitude"
                                       value="<?= esc($unit->longitude ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Radius (KM)</label>
                            <div class="col-sm-8">
                                <input type="number" step="1" class="form-control" name="radius"
                                       placeholder="Enter Radius"
                                       value="<?= esc($unit->radius ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Description</label>
                            <div class="col-sm-8">
                                <textarea class="form-control" name="description"
                                          placeholder="Description"><?= esc($unit->description ?? '') ?></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Capacity</label>
                            <div class="col-sm-8">
                                <input type="number" class="form-control" name="capacity"
                                       placeholder="Capacity"
                                       value="<?= esc($unit->capacity ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Items / Order</label>
                            <div class="col-sm-8">
                                <input type="number" class="form-control" name="item_count"
                                       placeholder="Item count"
                                       value="<?= esc($unit->item_count ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-3 control-label">Status</label>
                            <div class="col-sm-8">
                                <label class="radio-inline">
                                    <input type="radio" name="status" value="1"
                                           <?= !$isEdit || $unit->status ? 'checked' : '' ?>> Active
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="status" value="0"
                                           <?= $isEdit && !$unit->status ? 'checked' : '' ?>> Inactive
                                </label>
                            </div>
                        </div>

                        <div class="box-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-check-circle-o"></i>
                                <?= $isEdit ? 'Update' : 'Submit' ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#formUnit").validate({
        rules: {
            city_id:     "required",
            unit:        { required: true, minlength: 3 },
            latitude:    "required",
            longitude:   "required",
            radius:      "required",
            status:      "required",
            description: "required",
            alias_name:  "required"
        },
        messages: {
            city_id:     "Please select a city",
            unit:        { required: "Please provide a unit name", minlength: "At least 3 characters" },
            latitude:    "Required",
            longitude:   "Required",
            radius:      "Required",
            description: "Required",
            alias_name:  "Required"
        }
    });
});
</script>