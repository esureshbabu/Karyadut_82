<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-10">
        <?php 
        $mainpage = isset($mainpage) ? $mainpage : '';
        $mainpage_title = isset($mainpage_title) ? $mainpage_title : $mainpage;
        $$title = isset($$title) ? $$title : '';
        ?>
        <h3><?= ($title) ? $title:'Dashboard' ?></h3>
        <ol class="breadcrumb">
            <li><a href="<?= base_url('admin') ?>"><i class="fa fa-dashboard"></i> Home</a></li>
            <?php if($mainpage){ ?>
            <li><a href="<?= base_url('admin/'.$mainpage) ?>"><?= ($mainpage_title) ? ucfirst($mainpage_title):'Dashboard' ?></a></li>
            <?php } ?>
            <?php if(!empty($subpage)){ ?>
            <li><a href="<?= base_url('admin/'.$subpage) ?>"><?= !empty($subpage_title) ? $subpage_title : ucfirst($subpage); ?></a></li>
            <?php } ?>
            <?php if ($title): ?>
				<li class="active"><?= ucfirst($title) ?></li>
			<?php endif ?>
        </ol>
    </div>
</div>