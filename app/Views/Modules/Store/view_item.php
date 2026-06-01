<div class="col-md-12">
    <div class="ibox float-e-margins">
        <div class="ibox-title">
            <h5><?= esc($title) ?></h5>
            <div class="ibox-tools">
                <a class="btn btn-primary btn-sm" href="<?= base_url('admin/store/items') ?>">Back</a>
            </div>
        </div>
        <div class="ibox-content">
            <div class="row">
                <div class="col-md-6">
                    <?php
                    $fields = [
                        'Name'             => $rec->name,
                        'Item Code'        => $rec->code,
                        'Category'         => $rec->category,
                        'Quantity'         => $rec->quantity,
                        'Price'            => '₹ ' . number_format($rec->price, 2),
                        'Discount'         => $rec->discount . '% off',
                        'Discounted Price' => '₹ ' . number_format($rec->discounted_price, 2),
                        'Description'      => $rec->description,
                        'Status'           => $rec->status
                            ? '<span class="label label-success">Active</span>'
                            : '<span class="label label-danger">Inactive</span>',
                    ];
                    foreach ($fields as $label => $value): ?>
                        <div class="form-group row">
                            <label class="col-sm-4 control-label"><?= $label ?></label>
                            <div class="col-sm-8">
                                <p class="form-control-static"><?= $value ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="col-md-6">
                    <div class="row">
                        <?php if (!empty($rec->images)): ?>
                            <?php foreach ($rec->images as $img):
                                $imgSrc = is_array($img) ? $img['image'] : $img->image;
                            ?>
                                <div class="col-md-4 col-sm-6" style="margin-bottom:10px;">
                                    <img src="<?= base_url($imgSrc) ?>"
                                         class="img-thumbnail"
                                         style="max-height:150px;object-fit:cover;width:100%;">
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div style="margin-top:15px;">
                <a href="<?= base_url('admin/store/edit_item/' . $rec->id) ?>"
                   class="btn btn-primary btn-sm">
                    <i class="glyphicon glyphicon-edit"></i> Edit
                </a>
            </div>
        </div>
    </div>
</div>