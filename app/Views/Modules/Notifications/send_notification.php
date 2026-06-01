<style>.error { color: red !important; }</style>

<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/notifications') ?>">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="row">
                <div class="col-md-7">
                    <form id="formNotification" class="form-horizontal" method="post"
                          action="<?= base_url('admin/notifications/send_notification') ?>">
                        <?= csrf_field() ?>

                        <!-- Send To -->
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Send To</label>
                            <div class="col-sm-8">
                                <label class="radio-inline">
                                    <input type="radio" name="type" value="1" checked> Customers
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="type" value="2"> Vendors
                                </label>
                            </div>
                        </div>

                        <!-- Customers -->
                        <div class="form-group" id="customer_row">
                            <label class="col-sm-3 control-label">Select Customers *</label>
                            <div class="col-sm-8">
                                <select class="form-control select2" multiple
                                        name="customer_ids[]" id="customer_ids"
                                        data-placeholder="Select Customers">
                                    <option value="all">All Customers</option>
                                    <?php foreach ($customers as $c): ?>
                                        <option value="<?= $c['id'] ?>">
                                            <?= esc($c['name']) ?> - <?= esc($c['phone']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <span id="customer_id_err" class="help-block" style="color:red;"></span>
                            </div>
                        </div>

                        <!-- Vendors -->
                        <div class="form-group" id="vendor_row" style="display:none;">
                            <label class="col-sm-3 control-label">Select Vendors *</label>
                            <div class="col-sm-8">
                                <select class="form-control select2" multiple
                                        name="vendor_ids[]" id="vendor_ids"
                                        data-placeholder="Select Vendors">
                                    <option value="all">All Vendors</option>
                                    <?php foreach ($vendors as $v): ?>
                                        <option value="<?= $v['id'] ?>">
                                            <?= esc($v['name']) ?> - <?= esc($v['phone']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <span id="vendor_id_err" class="help-block" style="color:red;"></span>
                            </div>
                        </div>

                        <!-- Title -->
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Title</label>
                            <div class="col-sm-8">
                                <input type="text" name="title" class="form-control"
                                       placeholder="Notification Title">
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label class="col-sm-3 control-label">Description</label>
                            <div class="col-sm-8">
                                <textarea name="description" rows="4" class="form-control"
                                          placeholder="Notification Message"></textarea>
                            </div>
                        </div>

                        <!-- Start Mobile (optional filter) -->
                        <div class="form-group">
                            <label class="col-sm-3 control-label">
                                Start Mobile Number
                                <small class="text-muted">(optional)</small>
                            </label>
                            <div class="col-sm-8">
                                <input type="text" name="phone" class="form-control"
                                       placeholder="Start from this phone number">
                                <span class="help-block text-muted">
                                    Leave empty to send to all selected users
                                </span>
                            </div>
                        </div>

                        <div class="box-footer">
                            <div class="form-group">
                                <div class="col-sm-8 col-sm-offset-3">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-send"></i> Send Notification
                                    </button>
                                </div>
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

    // Toggle customer/vendor rows
    $("#vendor_row").hide();

    $('input[name=type]').on('change', function() {
        var val = $(this).val();
        if (val == 1) {
            $("#vendor_row").hide();
            $("#customer_row").show();
            $("#vendor_ids").val(null).trigger('change');
        } else {
            $("#vendor_row").show();
            $("#customer_row").hide();
            $("#customer_ids").val(null).trigger('change');
        }
    });

    // Validate on submit
    $('#formNotification').on('submit', function(e) {
        var type = $('input[name=type]:checked').val();
        var valid = true;

        if (type == "1") {
            if (!$("#customer_ids").val() || $("#customer_ids").val().length === 0) {
                $("#customer_id_err").text("Please select at least one customer");
                valid = false;
            } else {
                $("#customer_id_err").text("");
            }
        } else {
            if (!$("#vendor_ids").val() || $("#vendor_ids").val().length === 0) {
                $("#vendor_id_err").text("Please select at least one vendor");
                valid = false;
            } else {
                $("#vendor_id_err").text("");
            }
        }

        if (!valid) e.preventDefault();
    });

    // jQuery validate
    $("#formNotification").validate({
        ignore: [],
        rules: {
            title:       "required",
            description: "required",
            type:        "required"
        },
        messages: {
            title:       "Please enter title",
            description: "Please enter description"
        }
    });
});
</script>