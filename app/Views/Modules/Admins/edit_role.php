<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/admins/roles') ?>">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <form action="<?= base_url('admin/admins/update_role/' . $admin->id) ?>" method="post">
                <?= csrf_field() ?>
                <?php
                $modulePerm = explode(',', $admin->module_permissions ?? '');
                $pagePerm   = explode(',', $admin->page_permissions ?? '');
                ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <tr>
                            <td><strong>Role Name</strong></td>
                            <td>
                                <input type="text" class="form-control" name="name"
                                       value="<?= esc($admin->name) ?>"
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
                                                   data-module="<?= $module['module_id'] ?>"
                                                   <?= in_array($module['module_id'], $modulePerm) ? 'checked' : '' ?>>
                                            <?= esc($module['module_name']) ?>
                                        </label>
                                    </td>
                                    <td>
                                        <select class="form-control select2" name="page_permissions[]"
                                                multiple style="width:500px;"
                                                data-placeholder="Select permissions"
                                                data-page="<?= $module['module_id'] ?>">
                                            <?php foreach ($module['pages'] as $page):
                                                if (empty($page['page_name'])) continue;
                                                $ids = !empty($page['subfunction_id'])
                                                    ? $page['page_id'] . ',' . $page['subfunction_id']
                                                    : $page['page_id'];
                                            ?>
                                                <option value="<?= $ids ?>"
                                                    <?= in_array($page['page_id'], $pagePerm) ? 'selected' : '' ?>>
                                                    <?= esc($page['page_name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <td></td>
                                <td><button class="btn btn-primary">Update</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>
</div>