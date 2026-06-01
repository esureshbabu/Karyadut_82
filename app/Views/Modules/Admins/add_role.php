<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/admins/roles') ?>">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <form id="formValidate" action="<?= base_url('admin/admins/submit_role') ?>" method="post">
                <?= csrf_field() ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <tr>
                            <td><strong>Role Name</strong></td>
                            <td>
                                <input type="text" class="form-control" name="name"
                                       placeholder="Enter role name" style="width:500px;">
                            </td>
                        </tr>
                    </table>

                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th style="width:150px;">Module</th>
                                <th>Permissions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($modules as $module): ?>
                                <tr>
                                    <td>
                                        <label style="cursor:pointer;">
                                            <input type="checkbox" name="module_permissions[]"
                                                   value="<?= $module['module_id'] ?>"
                                                   data-module="<?= $module['module_id'] ?>">
                                            <?= esc($module['module_name']) ?>
                                        </label>
                                    </td>
                                    <td>
                                        <select class="form-control select2" name="page_permissions[]"
                                                multiple style="width:500px;"
                                                data-placeholder="Select permissions"
                                                data-page="<?= $module['module_id'] ?>">
                                            <?php foreach ($module['pages'] as $page):
                                                $ids = !empty($page['subfunction_id'])
                                                    ? $page['page_id'] . ',' . $page['subfunction_id']
                                                    : $page['page_id'];
                                            ?>
                                                <option value="<?= $ids ?>"><?= esc($page['page_name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <td></td>
                                <td><button class="btn btn-primary">Submit</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $("#formValidate").validate({
        rules: { name: { required: true, minlength: 3 } },
        messages: { name: { required: "Please provide a role name", minlength: "At least 3 characters" } }
    });
});
</script>