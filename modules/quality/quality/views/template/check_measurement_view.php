<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<?php
$measurement_code = isset($measurement_code) ? $measurement_code : '';
$style_no = isset($style_no) ? $style_no : '';
$template_name = isset($template_name) ? $template_name : '';
$template_code = isset($template_code) ? $template_code : '';
$garment_type = isset($garment_type) ? $garment_type : '';
$color = isset($color) ? $color : '';
$sample_stage = isset($sample_stage) ? $sample_stage : '';
$created_at = isset($created_at) ? $created_at : '';
$size_headers = isset($size_headers) && is_array($size_headers) ? $size_headers : [];
$grid_rows = isset($grid_rows) && is_array($grid_rows) ? $grid_rows : [];
?>

<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="no-margin"><?php echo html_escape($measurement_code !== '' ? $measurement_code : 'Check Measurement View'); ?></h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="<?php echo admin_url('quality/check_measurements_list'); ?>" class="btn btn-default mright5">
                                    <?php echo _l('back'); ?>
                                </a>
                                <?php if (has_permission('quality_template_check', '', 'create') || has_permission('quality_template_check', '', 'edit') || is_admin()) { ?>
                                    <a href="<?php echo admin_url('quality/check_measurements?edit_code=' . rawurlencode($measurement_code)); ?>" class="btn btn-default mright5">
                                        <?php echo _l('edit'); ?>
                                    </a>
                                    <a href="<?php echo admin_url('quality/check_measurements'); ?>" class="btn btn-info">
                                        <?php echo _l('quality_new'); ?>
                                    </a>
                                <?php } ?>
                            </div>
                        </div>

                        <hr class="hr-panel-heading" />

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="measurement_code_display">Measurement Code</label>
                                    <input type="text" id="measurement_code_display" class="form-control" value="<?php echo html_escape($measurement_code); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="style_no_display">Style No</label>
                                    <input type="text" id="style_no_display" class="form-control" value="<?php echo html_escape($style_no); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="template_name_display">Template Name</label>
                                    <input type="text" id="template_name_display" class="form-control" value="<?php echo html_escape($template_name); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="template_code_display">Template Code</label>
                                    <input type="text" id="template_code_display" class="form-control" value="<?php echo html_escape($template_code); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="garment_type_display">Garment Type</label>
                                    <input type="text" id="garment_type_display" class="form-control" value="<?php echo html_escape($garment_type); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="color_display">Color</label>
                                    <input type="text" id="color_display" class="form-control" value="<?php echo html_escape($color); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="sample_stage_display">Sample Type</label>
                                    <input type="text" id="sample_stage_display" class="form-control" value="<?php echo html_escape($sample_stage); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="created_at_display"><?php echo _l('quality_datecreated'); ?></label>
                                    <input type="text" id="created_at_display" class="form-control" value="<?php echo !empty($created_at) ? html_escape(_dt($created_at)) : ''; ?>" readonly>
                                </div>
                            </div>
                        </div>

                        <hr class="hr-panel-heading" />

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th rowspan="2" class="text-center">Garment</th>
                                        <?php foreach ($size_headers as $size_header) { ?>
                                            <th colspan="3" class="text-center"><?php echo html_escape($size_header); ?></th>
                                        <?php } ?>
                                    </tr>
                                    <tr>
                                        <?php foreach ($size_headers as $size_header) { ?>
                                            <th class="text-center">Original</th>
                                            <th class="text-center">Actual</th>
                                            <th class="text-center">Diff</th>
                                        <?php } ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($grid_rows)) { ?>
                                        <?php foreach ($grid_rows as $grid_row) { ?>
                                            <?php $size_values = isset($grid_row['sizes']) && is_array($grid_row['sizes']) ? $grid_row['sizes'] : []; ?>
                                            <tr>
                                                <td><?php echo html_escape(isset($grid_row['garment']) ? $grid_row['garment'] : ''); ?></td>
                                                <?php foreach ($size_headers as $size_header) { ?>
                                                    <?php $cell = isset($size_values[$size_header]) && is_array($size_values[$size_header]) ? $size_values[$size_header] : []; ?>
                                                    <td><?php echo html_escape(isset($cell['original_qty']) ? $cell['original_qty'] : ''); ?></td>
                                                    <td><?php echo html_escape(isset($cell['actual_qty']) ? $cell['actual_qty'] : ''); ?></td>
                                                    <td><?php echo html_escape(isset($cell['diff_qty']) ? $cell['diff_qty'] : ''); ?></td>
                                                <?php } ?>
                                            </tr>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <tr>
                                            <td colspan="<?php echo (count($size_headers) * 3) + 1; ?>" class="text-center text-muted">
                                                No measurement rows found.
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php init_tail(); ?>
</body>
</html>
