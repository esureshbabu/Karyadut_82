<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/bookings/view_all/' . $id . '_' . $type) ?>">Completed</a>
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/bookings/view_cancel_booking/' . $id . '_' . $type) ?>">Cancelled</a>
            </div>
        </div>
        <div class="ibox-content">
            <?= view('Modules/Bookings/_table', [
                'bookings'      => $bookings,
                'showCompleted' => false,
                'showCanceled'  => true,
                'showAction'    => false,
            ]) ?>
        </div>
    </div>
</div>