<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<?php
$size_headers = isset($size_group_details['sizes']) && is_array($size_group_details['sizes']) ? $size_group_details['sizes'] : [];
$size_group_name = isset($measurement_size_group) && $measurement_size_group !== ''
    ? $measurement_size_group
    : 'Measurement';
$measurement_heading = isset($measurement_heading) && $measurement_heading !== ''
    ? $measurement_heading
    : 'Measurement Entry';
$can_edit_template_name = !empty($can_edit_template_name);
$redirect_to_template_list = !empty($redirect_to_template_list);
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
                        <?php echo form_open_multipart($measurement_save_url, ['id' => 'measurement_form', 'autocomplete' => 'off']); ?>

                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="no-margin"><?php echo html_escape($measurement_heading); ?></h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="<?php echo $measurement_back_url; ?>" class="btn btn-default mright5">
                                    <?php echo _l('back'); ?>
                                </a>
                                <?php if (!empty($can_edit_measurement)) { ?>
                                    <button type="button" class="btn btn-info save_measurement_grid">Save</button>
                                <?php } ?>
                            </div>
                        </div>

                        <hr class="hr-panel-heading" />

                        <div class="row">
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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="size_group_display">Size Group</label>
                                    <input type="text" id="size_group_display" class="form-control" value="<?php echo html_escape($size_group_name); ?>" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Garment Image</label>
                                    <div id="measurement_garment_image_wrap" class="<?php echo !empty($garment_image_url) ? '' : 'hide'; ?>">
                                        <img
                                            id="measurement_garment_image_preview"
                                            src="<?php echo html_escape(isset($garment_image_url) ? $garment_image_url : ''); ?>"
                                            alt="Garment Image"
                                            class="img img-responsive img-thumbnail"
                                            style="max-height: 160px;"
                                        >
                                    </div>
                                    <p id="measurement_garment_image_empty" class="text-muted mtop5 <?php echo !empty($garment_image_url) ? 'hide' : ''; ?>">
                                        No garment image
                                    </p>
                                </div>
                            </div>
                            <?php if (!empty($can_edit_measurement)) { ?>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="measurement_garment_image">Upload / Replace Image</label>
                                    <input
                                        type="file"
                                        name="garment_image"
                                        id="measurement_garment_image"
                                        class="form-control"
                                        accept="image/*"
                                    >
                                </div>
                            </div>
                            <?php } ?>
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
    window.measurementCanEdit = <?php echo !empty($can_edit_measurement) ? 'true' : 'false'; ?>;
</script>
<?php require('modules/quality/assets/js/template/measurement_js.php'); ?>
</body>
</html>
