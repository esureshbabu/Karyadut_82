<nav class="navbar-default navbar-static-side" role="navigation">
    <div class="sidebar-collapse">
        <ul class="nav metismenu" id="side-menu">

            <!-- Profile Header -->
            <li class="nav-header">
                <div class="dropdown profile-element">
                    <span>
                        <img alt="image" class="img-circle"
                             src="<?= base_url('uploads/dashboard') ?>/<?= esc(session()->get('picture')) ?>"
                             style="height:48px; width:48px;" />
                    </span>
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <span class="clear">
                            <span class="block m-t-xs">
                                <strong class="font-bold">
                                    <?= esc(session()->get('fname') . ' ' . session()->get('lname')) ?>
                                </strong>
                            </span>
                            <span class="text-xs block">
                                <?= esc(session()->get('email')) ?>
                                <b class="caret"></b>
                            </span>
                        </span>
                    </a>
                    <ul class="dropdown-menu animated fadeInRight m-t-xs">
                        <li><a href="<?= base_url('admin/dashboard/profile') ?>">Profile</a></li>
                        <li class="divider"></li>
                        <li>
                            <a href="<?= base_url('auth/logout') ?>"
                               onclick="return confirm('Do you want to Log Out?')">
                                Logout
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="logo-element">App</div>
            </li>

            <!-- Dynamic Navigation -->
            <?php
            $navigation   = left_navigation(['status' => 1]);
            $uri          = service('uri');
            $segment1     = $uri->getSegment(1);
            $segment2     = $uri->getSegment(2);
            $currentPage  = $segment2 ? $segment1 . '/' . $segment2 : $segment1;

            foreach ($navigation as $module):
                $isActive = ($segment1 == $module['module_link']) ? 'active' : '';
            ?>

                <?php if (empty($module['page_name'])): ?>
                    <!-- Single menu item (no sub-pages) -->
                    <li class="<?= $module['module_link'] ?> <?= $isActive ?>">
                        <a href="<?= base_url($module['module_link']) ?>">
                            <i class="<?= esc($module['module_icon']) ?>"></i>
                            <span class="nav-label"><?= esc($module['alias_name']) ?></span>
                        </a>
                    </li>

                <?php else: ?>
                    <!-- Menu item with sub-pages -->
                    <li class="<?= $module['module_link'] ?> <?= $isActive ?>">
                        <a href="<?= base_url($module['module_link']) ?>">
                            <i class="<?= esc($module['module_icon']) ?>"></i>
                            <span class="nav-label">
                                <?= esc($module['alias_name']) ?>
                                <span class="fa arrow"></span>
                            </span>
                        </a>
                        <ul class="nav nav-second-level collapse">
                            <?php
                            $pages       = explode(',', $module['page_name']);
                            $page_links  = explode(',', $module['page_link']);
                            $page_status = explode(',', $module['page_status']);

                            foreach ($pages as $key => $page):
                                $activeClass = ($currentPage == $page_links[$key]) ? 'active' : '';
                            ?>
                                <li class="<?= $activeClass ?>">
                                    <a href="<?= base_url($page_links[$key]) ?>">
                                        <?= esc($page) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>

                <?php endif; ?>

            <?php endforeach; ?>

        </ul>
    </div>
</nav>