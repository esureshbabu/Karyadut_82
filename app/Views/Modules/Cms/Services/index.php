<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/services/add_service') ?>">Add Category</a>
                <a class="btn btn-default btn-sm" href="<?= base_url('admin/services/sub_service') ?>">Sub Category</a>
                <a class="btn btn-default btn-sm" href="<?= base_url('admin/services/service_groups') ?>">Groups</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Alias Name</th>
                            <th>Group</th>
                            <th>Image</th>
                            <th>Subcategories</th>
                            <th>Features</th>
                            <th>Added Date</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th>Image Upload</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $featureLabels = [
                            0 => 'None', 1 => 'Visible to customer',
                            2 => 'Visible to vendor', 3 => 'Visible to Both App',
                            4 => 'Laundry Services',
                        ];
                        $i = 1;
                        foreach ($services as $val): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($val['name']) ?></td>
                                <td><?= esc($val['alias_name']) ?></td>
                                <td><?= esc($val['group_name'] ?? '') ?></td>
                                <td>
                                    <img src="<?= base_url('uploads/services/' . $val['photo']) ?>"
                                         style="width:50px;height:50px;object-fit:cover;">
                                </td>
                                <td><?= $val['subcategories'] ?></td>
                                <td>
                                    <span class="label label-success">
                                        <?= $featureLabels[$val['features']] ?? 'Unknown' ?>
                                    </span>
                                </td>
                                <td><?= esc($val['cdt']) ?></td>
                                <td>
                                    <input type="number" class="form-control change_sort_order"
                                           min="0" data-id="<?= $val['id'] ?>"
                                           value="<?= $val['sort_order'] ?>" style="width:70px;">
                                </td>
                                <td>
                                    <select class="btn btn-xs <?= $val['status'] == 1 ? 'btn-info' : 'btn-danger' ?>"
                                            onchange="changeStatus(this.value, <?= $val['id'] ?>, 2)">
                                        <option value="1" <?= $val['status'] == 1 ? 'selected' : '' ?>>Active</option>
                                        <option value="0" <?= $val['status'] == 0 ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                </td>
                                <td>
                                    <select class="btn btn-xs <?= $val['upload_image'] == 1 ? 'btn-info' : 'btn-danger' ?>"
                                            onchange="changeUploadImage(this.value, <?= $val['id'] ?>, 2)">
                                        <option value="1" <?= $val['upload_image'] == '1' ? 'selected' : '' ?>>Required</option>
                                        <option value="0" <?= $val['upload_image'] == '0' ? 'selected' : '' ?>>Not Required</option>
                                    </select>
                                </td>
                                <td>
                                    <a class="btn btn-primary btn-sm"
                                       href="<?= base_url('admin/services/edit_service/' . $val['id']) ?>">
                                        <i class="glyphicon glyphicon-edit"></i>
                                    </a>
                                    <a class="btn btn-success btn-sm"
                                       href="<?= base_url('admin/services/view_service/' . $val['id']) ?>">
                                        <i class="glyphicon glyphicon-eye-open"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).on("change input keyup", "input.change_sort_order", function() {
    var cid = $(this).data('id');
    var sval = $(this).val();
    cid && sval && $.post('<?= base_url("admin/services/change_order") ?>', { id: cid, order: sval });
});
</script>