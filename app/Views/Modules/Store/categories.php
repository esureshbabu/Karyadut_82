<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/store/add_category') ?>">
                    <i class="fa fa-plus-circle"></i> Add New
                </a>
            </div>
        </div>
        <div class="ibox-content">
            <div id="response-message"></div>
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($recs as $rec): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td>
                                    <img src="<?= base_url(!empty($rec['image']) ? $rec['image'] : 'assets/admin/img/preview.png') ?>"
                                         class="img-thumbnail" style="width:120px;height:80px;object-fit:cover;">
                                </td>
                                <td><?= esc($rec['name']) ?></td>
                                <td>
                                    <select class="btn btn-xs <?= $rec['status'] == 1 ? 'btn-info' : 'btn-danger' ?>"
                                            onchange="changeStatus(this.value, <?= $rec['id'] ?>, 23)">
                                        <option value="1" <?= $rec['status'] == 1 ? 'selected' : '' ?>>Active</option>
                                        <option value="0" <?= $rec['status'] == 0 ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/store/edit_category/' . $rec['id']) ?>"
                                       class="btn btn-primary btn-sm">
                                        <i class="glyphicon glyphicon-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger btn-sm delete-category"
                                            data-id="<?= $rec['id'] ?>">
                                        <i class="glyphicon glyphicon-trash"></i>
                                    </button>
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
$(document).on('click', '.delete-category', function(e) {
    e.preventDefault();
    var $this = $(this), id = $this.data('id');
    confirmAndDelete({
        url: "<?= base_url('admin/store/delete_category') ?>",
        data: { id: id },
        rowElement: $this.closest('tr')
    });
});
</script>