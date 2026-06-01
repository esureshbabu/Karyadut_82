<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/locations/add_city') ?>">
                    <i class="fa fa-plus-circle"></i> Add City
                </a>
                <!-- <a class="btn btn-default btn-sm" href="<?php //= base_url('admin/locations/main_units') ?>">Main Units</a>
                <a class="btn btn-default btn-sm" href="<?php //= base_url('admin/locations/sub_units') ?>">Sub Units</a> -->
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
                            <th>Order</th>
                            <th>Added Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($cities as $val): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td><?= esc($val['city']) ?></td>
                                <td><?= esc($val['alias_city'] ?? '-') ?></td>
                                <td>
                                    <input type="number" class="form-control change_sort_order"
                                           min="0" data-id="<?= $val['id'] ?>"
                                           value="<?= $val['sort_order'] ?>" style="width:70px;">
                                </td>
                                <td><?= date('d-m-Y', strtotime($val['created_at'])) ?></td>
                                <td>
                                    <select class="btn btn-xs <?= $val['status'] == 1 ? 'btn-info' : 'btn-danger' ?>"
                                            onchange="changeStatus(this.value, <?= $val['id'] ?>, 6)">
                                        <option value="1" <?= $val['status'] == 1 ? 'selected' : '' ?>>Active</option>
                                        <option value="0" <?= $val['status'] == 0 ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/locations/edit_city/' . $val['id']) ?>"
                                       class="btn btn-primary btn-sm">
                                        <i class="glyphicon glyphicon-edit"></i>
                                    </a>
                                    <a href="<?= base_url('admin/locations/view_city/' . $val['id']) ?>"
                                       class="btn btn-danger btn-sm">
                                        <i class="glyphicon glyphicon-eye-open"></i>
                                    </a>
                                    <a href="<?= base_url('admin/locations/delete_city/' . $val['id']) ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Are you sure?')">
                                        <i class="glyphicon glyphicon-trash"></i>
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
function debounce(func, wait) {
    var timeout;
    return function() {
        var ctx = this, args = arguments;
        clearTimeout(timeout);
        timeout = setTimeout(function() { func.apply(ctx, args); }, wait);
    };
}

$(document).on("change input keyup", "input.change_sort_order", debounce(function() {
    var cid = $(this).data('id'), sval = $(this).val();
    cid && sval && $.post('<?= base_url("admin/locations/change_city_order") ?>', { id: cid, order: sval });
}, 300));
</script>