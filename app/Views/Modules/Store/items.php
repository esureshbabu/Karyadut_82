<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/store/add_item') ?>">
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
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Discounted</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($items as $rec): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td>
                                    <img src="<?= base_url(!empty($rec['image']) ? $rec['image'] : 'assets/admin/img/preview.png') ?>"
                                         class="img-thumbnail" style="width:120px;height:80px;object-fit:cover;">
                                </td>
                                <td><?= esc($rec['name']) ?></td>
                                <td><?= esc($rec['category_name']) ?></td>
                                <td><?= esc($rec['quantity']) ?></td>
                                <td>₹ <?= number_format($rec['price'], 2) ?></td>
                                <td>₹ <?= number_format($rec['discounted_price'], 2) ?></td>
                                <td>
                                    <select class="btn btn-xs status-select <?= $rec['status'] == 1 ? 'btn-info' : 'btn-danger' ?>"
                                            data-id="<?= $rec['id'] ?>">
                                        <option value="1" <?= $rec['status'] == 1 ? 'selected' : '' ?>>Active</option>
                                        <option value="0" <?= $rec['status'] == 0 ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/store/edit_item/' . $rec['id']) ?>"
                                       class="btn btn-primary btn-sm">
                                        <i class="glyphicon glyphicon-edit"></i>
                                    </a>
                                    <a href="<?= base_url('admin/store/view_item/' . $rec['id']) ?>"
                                       class="btn btn-success btn-sm">
                                        <i class="glyphicon glyphicon-eye-open"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger btn-sm delete-item"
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
function showMessage(type, msg) {
    var html = '<div class="alert alert-' + type + ' alert-dismissible" role="alert">' +
        '<button type="button" class="close" data-dismiss="alert">&times;</button>' + msg + '</div>';
    $('#response-message').html(html).fadeIn();
    $('html, body').animate({ scrollTop: $('#response-message').offset().top - 70 }, 600);
    setTimeout(function() { $(".alert").fadeOut(); }, 5000);
}

$(document).on("change", ".status-select", function() {
    var $this = $(this), id = $this.data("id"), newStatus = $this.val();
    $.ajax({
        url: "<?= base_url('admin/store/change_item_status') ?>",
        type: "POST", data: { id: id, status: newStatus }, dataType: "json",
        success: function(res) {
            if (res.status) {
                showMessage("success", res.message);
                $this.removeClass("btn-info btn-danger").addClass(newStatus == 1 ? "btn-info" : "btn-danger");
            } else {
                showMessage("danger", res.message);
            }
        }
    });
});

$(document).on('click', '.delete-item', function(e) {
    e.preventDefault();
    var $this = $(this), id = $this.data('id');
    confirmAndDelete({
        url: "<?= base_url('admin/store/delete_item') ?>",
        data: { id: id },
        rowElement: $this.closest('tr')
    });
});
</script>