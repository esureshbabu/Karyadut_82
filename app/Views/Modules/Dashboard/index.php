<!-- Row 1 — Customers & Vendors -->
<div class="row">
    <div class="col-lg-3">
        <div class="widget style1 navy-bg doctor_bg">
            <div class="row">
                <div class="col-xs-4"><i class="fa fa-user-md fa-5x"></i></div>
                <div class="col-xs-8 text-right">
                    <span class="title_categories">Total Customers</span>
                    <h2 class="font-bold"><?= $result['customers'] ?></h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="widget style1 navy-bg treat_bg">
            <div class="row">
                <div class="col-xs-4"><i class="fa fa-plus-square fa-5x"></i></div>
                <div class="col-xs-8 text-right">
                    <span class="title_categories">Total Vendors</span>
                    <h2 class="font-bold"><?= $result['vendors'] ?></h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="widget style1 navy-bg doctor_bg">
            <div class="row">
                <div class="col-xs-4"><i class="fa fa-user-md fa-5x"></i></div>
                <div class="col-xs-8 text-right">
                    <span class="title_categories">Active Customers</span>
                    <h2 class="font-bold"><?= $result['active_customers'] ?></h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="widget style1 navy-bg treat_bg">
            <div class="row">
                <div class="col-xs-4"><i class="fa fa-plus-square fa-5x"></i></div>
                <div class="col-xs-8 text-right">
                    <span class="title_categories">Active Vendors</span>
                    <h2 class="font-bold"><?= $result['active_vendors'] ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 2 — Bookings -->
<div class="row">
    <div class="col-lg-3">
        <div class="widget style1 navy-bg consult_bg">
            <div class="row">
                <div class="col-xs-4"><i class="fa fa-h-square fa-5x"></i></div>
                <div class="col-xs-8 text-right">
                    <span class="title_categories">Total Categories</span>
                    <h2 class="font-bold"><?= $result['category'] ?></h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="widget style1 navy-bg package_bg">
            <div class="row">
                <div class="col-xs-4"><i class="fa fa-cube fa-5x"></i></div>
                <div class="col-xs-8 text-right">
                    <span class="title_categories">Completed Work</span>
                    <h2 class="font-bold"><?= $result['completed'] ?></h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="widget style1 navy-bg package_bg">
            <div class="row">
                <div class="col-xs-4"><i class="fa fa-cube fa-5x"></i></div>
                <div class="col-xs-8 text-right">
                    <span class="title_categories">Ongoing Work</span>
                    <h2 class="font-bold"><?= $result['ongoing'] ?></h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="widget style1 navy-bg package_bg">
            <div class="row">
                <div class="col-xs-4"><i class="fa fa-cube fa-5x"></i></div>
                <div class="col-xs-8 text-right">
                    <span class="title_categories">Request Sent</span>
                    <h2 class="font-bold"><?= $result['request_sent'] ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 3 — Cancellations -->
<div class="row">
    <div class="col-lg-3">
        <div class="widget style1 navy-bg package_bg">
            <div class="row">
                <div class="col-xs-4"><i class="fa fa-cube fa-5x"></i></div>
                <div class="col-xs-8 text-right">
                    <span class="title_categories">Customer Cancellation</span>
                    <h2 class="font-bold"><?= $result['customer_cancel'] ?></h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="widget style1 navy-bg package_bg">
            <div class="row">
                <div class="col-xs-4"><i class="fa fa-cube fa-5x"></i></div>
                <div class="col-xs-8 text-right">
                    <span class="title_categories">Vendor Cancellation</span>
                    <h2 class="font-bold"><?= $result['vendor_cancel'] ?></h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="widget style1 navy-bg package_bg">
            <div class="row">
                <div class="col-xs-4"><i class="fa fa-cube fa-5x"></i></div>
                <div class="col-xs-8 text-right">
                    <span class="title_categories">Proposals Sent</span>
                    <h2 class="font-bold"><?= $result['proposals'] ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Laundry Stats -->
<h2>Laundry</h2>
<hr>
<div class="row">
    <?php foreach ($result['laundry'] as $stats): ?>
        <div class="col-lg-3">
            <div class="widget style1 navy-bg package_bg">
                <div class="row">
                    <div class="col-xs-4"><i class="fa fa-cube fa-5x"></i></div>
                    <div class="col-xs-8 text-right">
                        <span class="title_categories"><?= esc($stats['label']) ?></span>
                        <h2 class="font-bold"><?= esc($stats['value']) ?></h2>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>