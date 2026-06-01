<div class="row border-bottom">
    <nav class="navbar navbar-static-top" role="navigation" style="margin-bottom: 0">
        <div class="navbar-header">
            <a class="navbar-minimalize minimalize-styl-2 btn btn-primary " href="#"><i class="fa fa-bars"></i> </a>
        </div>
        <ul class="nav navbar-top-links navbar-right">
            <li>
                <span class="m-r-sm text-muted welcome-message">Welcome to Kamjaruriwala</span>
            </li>
            <li class="dropdown">
                <a class="dropdown-toggle count-info" data-toggle="dropdown" href="#">
                    <i class="fa fa-bell"></i>  <span class="label label-primary"><?php //echo get_notifications_count(); ?></span>                </a>
                <ul class="dropdown-menu dropdown-alerts">

                    <!-- <li>
                        <a href="">
                            <div>
                                <i class="fa fa-envelope fa-fw"></i> You have 16 messages
                                <span class="pull-right text-muted small">4 minutes ago</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="">
                            <div>
                                <i class="fa fa-twitter fa-fw"></i> 3 New Followers
                                <span class="pull-right text-muted small">12 minutes ago</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="">
                            <div>
                                <i class="fa fa-upload fa-fw"></i> Server Rebooted
                                <span class="pull-right text-muted small">4 minutes ago</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <div class="text-center link-block">
                            <a href="">
                                <strong>See All Alerts</strong>
                                <i class="fa fa-angle-right"></i>
                            </a>
                        </div>
                    </li> -->
                    
                </ul>
            </li>
            <li>
                <a class="right-sidebar-toggle" href="<?= base_url('dashboard/profile') ?>">
                    <i class="fa fa-user"></i>
                </a>
            </li>
            <li>
                <a href="<?= base_url('auth/logout') ?>" onclick="return confirm('Do you want to Log Out?')">
                    <button class="btn btn-primary btn-sm"><i class="fa fa-sign-out"></i> Log out</button>
                </a>
            </li>
        </ul>
   </nav>
</div>