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
                                <h4><?php echo _l('quality_template_style'); ?></h4>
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
                                'Style No',
                                'Order No',
                                'Garment Type',
                                'Template Name',
                                'Template Code',
                                _l('options'),
                            ],
                            'style_measure_table'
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

            <?php echo form_open(admin_url('quality/style_measure'), ['id' => 'style_measure_form', 'autocomplete' => 'off']); ?>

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
                    <label for="style_no">Style No</label>
                    <select name="style_no" id="style_no" class="selectpicker" data-width="100%" data-live-search="true" data-none-selected-text="Select Style No">
                        <option value=""></option>
                        <?php foreach ((array) $styles as $style_row) { ?>
                            <?php $style_no = isset($style_row['style_no']) ? $style_row['style_no'] : ''; ?>
                            <?php if ($style_no === '') { continue; } ?>
                            <option value="<?php echo html_escape($style_no); ?>"><?php echo html_escape($style_no); ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="order_no">Order No</label>
                    <input type="text" name="order_no" id="order_no" class="form-control" placeholder="Order No" readonly>
                </div>

                <div class="form-group">
                    <label for="garment_type">Garment Type</label>
                    <select name="garment_type[]" id="garment_type" class="selectpicker" multiple data-actions-box="true" data-width="100%" data-live-search="true" data-none-selected-text="Select Garment Type">
                    </select>
                </div>

                <div class="form-group">
                    <label for="size_group_display">Size Group</label>
                    <input type="text" id="size_group_display" class="form-control" placeholder="Size Group" readonly>
                </div>

                <div class="form-group">
                    <label for="template_name">Template Name</label>
                    <select name="template_name" id="template_name" class="selectpicker" data-width="100%" data-live-search="true" data-none-selected-text="Select Template Name">
                        <option value=""></option>
                        <?php foreach ((array) $templates as $template_row) { ?>
                            <?php
                            $template_name = '';
                            $template_code = '';

                            if (is_array($template_row)) {
                                $template_name = isset($template_row['template_name']) ? $template_row['template_name'] : '';
                                $template_code = isset($template_row['template_code']) ? $template_row['template_code'] : '';
                            } elseif (is_object($template_row) && isset($template_row->template_name)) {
                                $template_name = $template_row->template_name;
                                $template_code = isset($template_row->template_code) ? $template_row->template_code : '';
                            }

                            if ($template_name === '' || $template_code === '') {
                                continue;
                            }
                            ?>
                            <option value="<?php echo html_escape($template_name); ?>" data-template-code="<?php echo html_escape($template_code); ?>">
                                <?php echo html_escape($template_name); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="template_code">Template Code</label>
                    <input type="text" name="template_code" id="template_code" class="form-control" placeholder="Template Code" readonly>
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
require('modules/quality/assets/js/template/style_measure_js.php');
?>
</body>
</html>
