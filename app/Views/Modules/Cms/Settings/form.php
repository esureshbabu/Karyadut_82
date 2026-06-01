<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/cms/settings') ?>">
                    <i class="fa fa-mail-reply"></i> Back
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <form method="post" class="form-horizontal" action="<?= base_url('admin/cms/update_setting') ?>"
                  id="formSetting">
                <?= csrf_field() ?>
                <input type="hidden" name="cms_id" value="<?= $cms['id'] ?>">

                <div class="form-group">
                    <label class="col-sm-3 control-label">Setting Key</label>
                    <div class="col-sm-8">
                        <p class="form-control-static">
                            <code><?= esc($cms['title']) ?></code>
                        </p>
                        <input type="hidden" name="title" value="<?= esc($cms['title']) ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label">Value</label>
                    <div class="col-sm-8">
                        <?php if (in_array($cms['title'], $selectFields)): ?>
                            <select class="form-control" name="description">
                                <option value="Yes" <?= $cms['description'] !== 'No' ? 'selected' : '' ?>>Yes</option>
                                <option value="No"  <?= $cms['description'] === 'No' ? 'selected' : '' ?>>No</option>
                            </select>

                        <?php elseif (in_array($cms['title'], $numberFields)): ?>
                            <input type="number" name="description" class="form-control"
                                   value="<?= esc($cms['description']) ?>" placeholder="Enter value">

                        <?php elseif (in_array($cms['title'], $textFields)): ?>
                            <input type="text" name="description" class="form-control"
                                   value="<?= esc($cms['description']) ?>" placeholder="Enter value">

                        <?php else: ?>
                            <input type="text" name="description" class="form-control"
                                   value="<?= esc($cms['description']) ?>" placeholder="Enter value">
                        <?php endif; ?>
                    </div>
                </div>

                <hr>
                <div class="form-group">
                    <div class="col-sm-offset-3 col-sm-8">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-check-circle-o"></i> Update
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#formSetting").validate({
        rules: { description: "required" },
        messages: { description: "Please enter a value" }
    });
});
</script>