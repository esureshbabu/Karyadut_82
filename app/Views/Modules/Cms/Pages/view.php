<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/cms') ?>">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="form-group row">
                <label class="col-sm-2 control-label">Title</label>
                <div class="col-sm-10">
                    <p class="form-control-static"><?= esc($list_view['title']) ?></p>
                </div>
            </div>
            <div class="form-group row">
                <label class="col-sm-2 control-label">Description</label>
                <div class="col-sm-10">
                    <div class="well well-sm">
                        <?= $list_view['description'] ?>
                    </div>
                </div>
            </div>
            <div>
                <a href="<?= base_url('admin/cms/edit/' . $list_view['id']) ?>"
                   class="btn btn-primary btn-sm">
                    <i class="glyphicon glyphicon-edit"></i> Edit
                </a>
            </div>
        </div>
    </div>
</div>