<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">

                        <div class="row">
                            <div class="col-md-6">
                                <h4><?php echo _l('Quality Template'); ?></h4>
                            </div>

                            <div class="col-md-6">
                                <a href="#" onclick="control_point_modal(0); return false;" class="btn btn-info pull-right display-block">
                                    <?php echo _l('quality_new'); ?>
                                </a>
                            </div>
                        </div>

                        <div class="clearfix"></div>
                        <hr>

                        <?php
                        render_datatable(
                            [
                                _l('#'),
                                _l('Template Name'),
                                _l('options'),
                            ],
                            'template_table'
                        );
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- New Quality Template Modal -->
<div class="modal fade" id="control_point_modal" tabindex="-1" role="dialog" aria-labelledby="controlPointModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <?php echo form_open_multipart(admin_url('quality/template')); ?>

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="controlPointModalLabel">
                    <?php echo _l('quality_new'); ?>
                </h4>
            </div>

            <div class="modal-body">

                <div class="form-group">
                    <label for="quality_name"><?php echo _l('Template Name'); ?></label>
                    <input type="text" name="quality_name" id="quality_name" class="form-control" placeholder="<?php echo _l('Template Name'); ?>">
                </div>
                <?php echo render_select(
                    'size_group',
                    $size_groups,
                    ['group_id', 'size_group_name'],
                    'Size Group',
                    '',
                    [
                        'data-none-selected-text' => 'Select Size Group',
                        'data-live-search' => true,
                        'data-width' => '100%',
                    ]
                ); ?>
                <div class="form-group">
                    <label for="garment_image"><?php echo _l('Garment Image'); ?></label>
                    <input type="file" name="garment_image" id="garment_image" class="form-control" accept="image/*">
                </div>
                <hr>
                <label><?php echo _l('Garment'); ?></label>
                <p class="text-muted">
                </p>

                <div id="quality_value_inputs">
                    <div class="quality-value-row mtop10">
                        <div class="input-group">
                            <input type="text" name="quality_value[]" class="form-control quality-value-input" placeholder="<?php echo _l('Enter Garment'); ?>">
                            <span class="input-group-btn">
                                <button type="button" class="btn btn-success" id="add_quality_value">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </span>
                        </div>
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">
                    <?php echo _l('close'); ?>
                </button>
                <button type="submit" class="btn btn-info">
                    <?php echo _l('submit'); ?>
                </button>
            </div>

            <?php echo form_close(); ?>

        </div>
    </div>
</div>

<?php init_tail(); ?>

<?php 
require('modules/quality/assets/js/template/manage_js.php');
?>
</body>
</html>
