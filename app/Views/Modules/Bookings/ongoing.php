<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <?= view('Modules/Bookings/_nav') ?>
        </div>
        <div class="ibox-content">
            <?= view('Modules/Bookings/_table', [
                'bookings'      => $bookings,
                'showCompleted' => false,
                'showCanceled'  => false,
                'showAction'    => true,
                'viewStatus'    => 1,
            ]) ?>
        </div>
    </div>
</div>