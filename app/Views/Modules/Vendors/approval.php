<style>
.table td { vertical-align: top; max-width: 250px; word-wrap: break-word; white-space: normal; }
</style>
<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <?= view('Modules/Vendors/_menu') ?>
        </div>
        <div class="ibox-content">
            <div class="table-responsive">
                <table class="table table-hover dataTables-example footable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Profile Image</th>
                            <th>Mobile No.</th>
                            <th>Name</th>
                            <th>Business Name</th>
                            <th>Exp</th>
                            <th>Proposals/Jobs</th>
                            <th>Location</th>
                            <th>Category</th>
                            <th>Sub-Category</th>
                            <th>Reg./Booking Fee</th>
                            <th>Reg. Date</th>
                            <th>Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($list as $val): ?>
                            <tr>
                                <td><?= $i++ ?></td>
                                <td>
                                    <?php if (!empty($val['picture']) && file_exists($val['picture'])): ?>
                                        <img src="<?= base_url($val['picture']) ?>" style="width:50px;height:50px;">
                                    <?php elseif ((!empty($val['adhar_front_image']) && file_exists($val['adhar_front_image'])) ||
                                                  (!empty($val['adhar_back_image'])  && file_exists($val['adhar_back_image']))): ?>
                                        <span class="label label-success"><i class="glyphicon glyphicon-ok"></i></span>
                                    <?php else: ?>
                                        <img src="<?= base_url('assets/admin/img/user-icon.png') ?>" style="width:50px;height:50px;">
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= esc($val['phone']) ?>
                                    <?php if ($val['verified']): ?>
                                        <span class="badge badge-primary">Mobile Verified</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($val['name']) ?></td>
                                <td><div class="truncate-text"><?= esc($val['business_name'] ?: '&nbsp;') ?></div></td>
                                <td><?= esc($val['experience_yrs']) ?></td>
                                <td>
                                    <?= esc($val['sent_proposals'] . '/' . $val['jobs']) ?>
                                    <button type="button" class="btn btn-sm btn-primary"
                                            onclick="showProposals('<?= $val['v_id'] ?>')">
                                        View Proposals
                                    </button>
                                </td>
                                <td><div class="truncate-text"><?= esc($val['city_name'] ?: '&nbsp;') ?></div></td>
                                <td><div class="truncate-text"><?= esc($val['category'] ?: '&nbsp;') ?></div></td>
                                <td><div class="truncate-text"><?= esc($val['sub_categories'] ?: '&nbsp;') ?></div></td>
                                <td><?= esc($val['reg_fee'] . ' , ' . $val['per_booking_fee']) ?></td>
                                <td><?= esc($val['created_at']) ?></td>
                                <td><?= esc($val['updated_at']) ?></td>
                                <td>
                                    <a href="<?= base_url('admin/vendors/edit/' . $val['v_id']) ?>"
                                       class="btn btn-primary btn-sm" target="_blank">
                                        <i class="glyphicon glyphicon-edit"></i>
                                    </a>
                                    <a href="<?= base_url('admin/vendors/bookings/' . $val['v_id'] . '/bookings') ?>"
                                       class="btn btn-sm btn-danger" target="_blank">
                                        <i class="glyphicon glyphicon-eye-open"></i>
                                    </a>
                                    <select class="btn btn-xs"
                                            onchange="changeStatus(this.value, <?= $val['v_id'] ?>, 'vendors')">
                                        <option value="1" <?= $val['status'] == 1 ? 'selected' : '' ?>>Active</option>
                                        <option value="0" <?= $val['status'] == 0 ? 'selected' : '' ?>>Inactive</option>
                                    </select>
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
function showProposals(id) {
    $.ajax({
        url: "<?= base_url('admin/vendors/getVendorProposals/') ?>" + id,
        type: "GET",
        dataType: "json",
        success: function(res) {
            if (res.status) {
                Swal.fire({ title: 'Vendor Comments', html: res.html, width: 600, confirmButtonText: 'Close' });
            } else {
                Swal.fire('Info', 'No comments found', 'info');
            }
        }
    });
}
</script>