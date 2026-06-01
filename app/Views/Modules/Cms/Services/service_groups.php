<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/services/add_service_group') ?>">Add Service Group</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Group Name</th>
                            <th>Added Date</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($groups as $val): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td>
                                    <img src="<?= base_url(!empty($val['image']) ? $val['image'] : 'assets/admin/img/preview.png') ?>"
                                         class="img-thumbnail" style="width:120px;height:80px;object-fit:cover;">
                                </td>
                                <td><?= esc($val['group_name']) ?></td>
                                <td><?= esc($val['created_at']) ?></td>
                                <td>
                                    <input type="number" class="form-control change_sort_order"
                                           min="0" data-id="<?= $val['id'] ?>"
                                           value="<?= $val['sort_order'] ?>" style="width:70px;">
                                </td>
                                <td>
                                    <select class="btn btn-xs <?= $val['status'] == 1 ? 'btn-info' : 'btn-danger' ?>"
                                            onchange="changeStatus(this.value, <?= $val['id'] ?>, 22)">
                                        <option value="1" <?= $val['status'] == 1 ? 'selected' : '' ?>>Active</option>
                                        <option value="0" <?= $val['status'] == 0 ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                </td>
                                <td>
                                    <a class="btn btn-primary btn-sm"
                                       href="<?= base_url('admin/services/edit_service_group/' . $val['id']) ?>">
                                        <i class="glyphicon glyphicon-edit"></i>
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
    cid && sval && $.post('<?= base_url("admin/services/change_group_order") ?>', { id: cid, order: sval });
});
</script>