<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<?php
$size_headers = isset($size_group_details['sizes']) && is_array($size_group_details['sizes']) ? $size_group_details['sizes'] : [];
$measurement_rows = isset($measurement_rows) && is_array($measurement_rows) ? $measurement_rows : [];
$size_group_name = isset($measurement_size_group) && $measurement_size_group !== ''
    ? $measurement_size_group
    : 'Measurement';
$measurement_heading = isset($measurement_heading) && $measurement_heading !== ''
    ? $measurement_heading
    : 'Measurement Entry';
$can_edit_template_name = !empty($can_edit_template_name);
$can_edit_measurement = !empty($can_edit_measurement);
$measurement_grid_readonly = true;
$redirect_to_template_list = !empty($redirect_to_template_list);
$measurement_save_url = isset($measurement_save_url) && $measurement_save_url !== '' ? $measurement_save_url : current_url();
$measurement_back_url = isset($measurement_back_url) && $measurement_back_url !== '' ? $measurement_back_url : admin_url('quality/style_measure');
$measurement_style_no = isset($measurement_style_no) ? $measurement_style_no : '';
$measurement_garment_type = isset($measurement_garment_type) ? $measurement_garment_type : '';
$measurement_template_name = isset($measurement_template_name) ? $measurement_template_name : '';
$measurement_template_code = isset($measurement_template_code) ? $measurement_template_code : '';
$grid_headers = $size_headers;

if (count($grid_headers) === 0) {
    $grid_headers = ['Measurement'];
}

$measurement_grid_data = [];
$saved_measurement_values = isset($saved_measurement_values) && is_array($saved_measurement_values) ? $saved_measurement_values : [];

foreach ($measurement_rows as $measurement_row) {
    $row = [isset($measurement_row['template_size']) ? $measurement_row['template_size'] : ''];
    $template_size_key = isset($measurement_row['template_size']) ? $measurement_row['template_size'] : '';

    foreach ($grid_headers as $grid_header) {
        $row[] = isset($saved_measurement_values[$template_size_key][$grid_header])
            ? $saved_measurement_values[$template_size_key][$grid_header]
            : '';
    }

    $measurement_grid_data[] = $row;
}
?>

<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <?php echo form_open($measurement_save_url, ['id' => 'measurement_form', 'autocomplete' => 'off']); ?>

                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="no-margin"><?php echo html_escape($measurement_heading); ?></h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="<?php echo $measurement_back_url; ?>" class="btn btn-default mright5">
                                    <?php echo _l('back'); ?>
                                </a>
                                <?php if ($can_edit_measurement) { ?>
                                    <button type="button" class="btn btn-info save_measurement_grid">Save</button>
                                <?php } ?>
                            </div>
                        </div>

                        <hr class="hr-panel-heading" />

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="style_no_display">Style No</label>
                                    <input type="text" id="style_no_display" class="form-control" value="<?php echo html_escape($measurement_style_no); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="garment_type_display">Garment Type</label>
                                    <input type="text" id="garment_type_display" class="form-control" value="<?php echo html_escape($measurement_garment_type); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="template_name_display">Template Name</label>
                                    <input
                                        type="text"
                                        id="template_name_display"
                                        name="template_name"
                                        class="form-control"
                                        value="<?php echo html_escape($measurement_template_name); ?>"
                                        <?php echo $can_edit_template_name ? '' : 'readonly'; ?>
                                    >
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="template_code_display">Template Code</label>
                                    <input type="text" id="template_code_display" class="form-control" value="<?php echo html_escape($measurement_template_code); ?>" readonly>
                                </div>
                            </div>
                            <!-- <div class="col-md-6">
                                <div class="form-group">
                                    <label for="size_group_display">Size Group</label>
                                    <input type="text" id="size_group_display" class="form-control" value="<?php echo html_escape($size_group_name); ?>" readonly>
                                </div>
                            </div> -->
                        </div>

                        <hr class="hr-panel-heading" />

                        <div class="col-md-12">
                            <?php echo form_hidden('measurement_values'); ?>
                            <?php echo form_hidden('allow_template_name_edit', $can_edit_template_name ? '1' : '0'); ?>
                            <?php echo form_hidden('redirect_to_template_list', $redirect_to_template_list ? '1' : '0'); ?>
                            <div id="measurement_grid" class="hot handsontable htColumnHeaders"></div>
                        </div>

                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php init_tail(); ?>
<script>
    window.measurementGridData = <?php echo json_encode($measurement_grid_data); ?>;
    window.measurementSizeHeaders = <?php echo json_encode(array_values($grid_headers)); ?>;
    window.measurementSizeGroupName = <?php echo json_encode($size_group_name); ?>;
    window.measurementCanEdit = <?php echo $can_edit_measurement ? 'true' : 'false'; ?>;
    window.measurementGridReadOnly = <?php echo $measurement_grid_readonly ? 'true' : 'false'; ?>;
</script>
<?php require_once FCPATH . 'modules/quality/assets/js/template/measurement_js.php'; ?>
</body>
</html>
