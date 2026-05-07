<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php
$sample_stage_options = isset($sample_stages) && is_array($sample_stages) && !empty($sample_stages)
    ? array_values($sample_stages)
    : [
        'Proto development sample',
        'Fit sample',
        'Size set',
        'Salesman',
        'Pp sample',
        'Gold sealer',
        'Shipment sample',
    ];
$quality_staff_options = isset($staffs) && is_array($staffs) ? $staffs : [];
$quality_qc_staff_options = isset($qc_staffs) && is_array($qc_staffs) ? $qc_staffs : [];
$current_qc_staff_id = isset($current_staff_id) ? (int) $current_staff_id : 0;
?>

<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="no-margin"><?php echo _l('quality_template_check'); ?></h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="<?php echo admin_url('quality/check_measurements_list'); ?>" class="btn btn-default mright5">
                                    <?php echo _l('view'); ?> List
                                </a>
                                <button type="button" class="btn btn-default mright5" id="check_measure_voice_btn" title="Voice Entry">
                                    <i class="fa fa-microphone"></i> Voice Entry
                                </button>
                                <button type="button" class="btn btn-info" id="save_check_measurements" disabled>
                                    <?php echo _l('submit'); ?>
                                </button>
                            </div>
                        </div>

                        <hr class="hr-panel-heading" />

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="check_measure_style_no">Style No</label>
                                    <select
                                        name="style_no"
                                        id="check_measure_style_no"
                                        class="selectpicker"
                                        data-width="100%"
                                        data-live-search="true"
                                        data-none-selected-text="Select Style No"
                                    >
                                        <option value=""></option>
                                        <?php foreach ((array) $styles as $style_row) { ?>
                                            <?php $style_no = isset($style_row['style_no']) ? trim((string) $style_row['style_no']) : ''; ?>
                                            <?php if ($style_no === '') { continue; } ?>
                                            <option value="<?php echo html_escape($style_no); ?>">
                                                <?php echo html_escape($style_no); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="check_measure_template_name">Template Name</label>
                                    <select
                                        name="style_measure_id"
                                        id="check_measure_template_name"
                                        class="selectpicker"
                                        data-width="100%"
                                        data-live-search="true"
                                        data-none-selected-text="Select Template Name"
                                    >
                                        <option value=""></option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="check_measure_measurement_code">Measurement Code</label>
                                    <input
                                        type="text"
                                        id="check_measure_measurement_code"
                                        class="form-control"
                                        value="<?php echo html_escape(isset($next_measurement_code) ? $next_measurement_code : 'M-001'); ?>"
                                        readonly
                                    >
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="check_measure_template_code">Template Code</label>
                                    <input type="text" id="check_measure_template_code" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="check_measure_order_no">Order No</label>
                                    <input type="text" id="check_measure_order_no" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="check_measure_size_group">Size Group</label>
                                    <select
                                        name="size_group[]"
                                        id="check_measure_size_group"
                                        class="selectpicker"
                                        multiple
                                        data-actions-box="true"
                                        data-width="100%"
                                        data-live-search="true"
                                        data-selected-text-format="count > 2"
                                        data-none-selected-text="Select Size Group"
                                    >
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="check_measure_garment_type">Garment Type</label>
                                    <select
                                        name="garment_type"
                                        id="check_measure_garment_type"
                                        class="selectpicker"
                                        data-width="100%"
                                        data-live-search="true"
                                        data-none-selected-text="Select Garment Type"
                                    >
                                        <option value=""></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="check_measure_color">Color</label>
                                    <select
                                        name="color"
                                        id="check_measure_color"
                                        class="selectpicker"
                                        data-width="100%"
                                        data-live-search="true"
                                        data-none-selected-text="Select Color"
                                    >
                                        <option value=""></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="check_measure_sample_stage">Sample Type</label>
                                    <div class="row">
                                        <div class="col-xs-9">
                                            <select
                                                name="sample_stage"
                                                id="check_measure_sample_stage"
                                                class="selectpicker"
                                                data-width="100%"
                                                data-live-search="true"
                                                data-none-selected-text="Select Sample Type"
                                            >
                                            <option value="">Select Sample Type</option>
                                            <?php foreach ((array) $sample_stage_options as $sample_stage) { ?>
                                                <?php $sample_stage = trim((string) $sample_stage); ?>
                                                <?php if ($sample_stage === '') { continue; } ?>
                                                <option value="<?php echo html_escape($sample_stage); ?>">
                                                    <?php echo html_escape($sample_stage); ?>
                                                </option>
                                            <?php } ?>
                                            </select>
                                        </div>
                                        <div class="col-xs-3">
                                            <button type="button" class="btn btn-default btn-block" id="check_measure_add_sample_stage" title="Add Sample Type">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="check_measure_qc_staff_id">QC (Quality Controller)</label>
                                    <select
                                        name="qc_staff_id"
                                        id="check_measure_qc_staff_id"
                                        class="selectpicker"
                                        data-width="100%"
                                        data-live-search="true"
                                        data-none-selected-text="Select QC User"
                                    >
                                        <option value=""></option>
                                        <?php foreach ($quality_qc_staff_options as $staff_row) { ?>
                                            <?php
                                                $staff_id = isset($staff_row['staffid']) ? (int) $staff_row['staffid'] : 0;
                                                $first_name = isset($staff_row['firstname']) ? trim((string) $staff_row['firstname']) : '';
                                                $last_name = isset($staff_row['lastname']) ? trim((string) $staff_row['lastname']) : '';
                                                $staff_name = trim($first_name . ' ' . $last_name);
                                                if ($staff_id < 1 || $staff_name === '') {
                                                    continue;
                                                }
                                            ?>
                                            <option value="<?php echo (int) $staff_id; ?>" <?php echo $staff_id === $current_qc_staff_id ? 'selected' : ''; ?>>
                                                <?php echo html_escape($staff_name); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="check_measure_qam_staff_id">QAM (Quality Management)</label>
                                    <select
                                        name="qam_staff_id"
                                        id="check_measure_qam_staff_id"
                                        class="selectpicker"
                                        data-width="100%"
                                        data-live-search="true"
                                        data-none-selected-text="Select QAM User"
                                    >
                                        <option value=""></option>
                                        <?php foreach ($quality_staff_options as $staff_row) { ?>
                                            <?php
                                                $staff_id = isset($staff_row['staffid']) ? (int) $staff_row['staffid'] : 0;
                                                $first_name = isset($staff_row['firstname']) ? trim((string) $staff_row['firstname']) : '';
                                                $last_name = isset($staff_row['lastname']) ? trim((string) $staff_row['lastname']) : '';
                                                $staff_name = trim($first_name . ' ' . $last_name);
                                                if ($staff_id < 1 || $staff_name === '') {
                                                    continue;
                                                }
                                            ?>
                                            <option value="<?php echo (int) $staff_id; ?>">
                                                <?php echo html_escape($staff_name); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Garment Image</label>
                                    <div id="check_measure_garment_image_wrap" class="hide">
                                        <img
                                            id="check_measure_garment_image_preview"
                                            src=""
                                            alt="Garment Image"
                                            class="img img-responsive img-thumbnail"
                                            style="max-height: 120px;"
                                        >
                                    </div>
                                    <p id="check_measure_garment_image_empty" class="text-muted mtop5">No garment image</p>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" id="check_measure_style_measure_id" value="">
                        <input type="hidden" id="check_measure_template_name_value" value="">
                        <input type="hidden" id="check_measure_edit_measurement_code" value="">

                        <!-- <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="check_measure_measurement_values">Measurement Values</label>
                                    <textarea id="check_measure_measurement_values" class="form-control" rows="6" readonly></textarea>
                                </div>
                            </div>
                        </div> -->

                        <hr class="hr-panel-heading" />

                        <p id="check_measure_empty_state" class="text-muted">
                            Select a style no to load the check measurement sheet. Template is auto-selected when available.
                        </p>
                        <p id="check_measure_voice_status" class="text-muted hide">Voice: Ready</p>
                        <div id="check_measure_grid" class="hot handsontable htColumnHeaders"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php init_tail(); ?>
<script>
    window.checkMeasurementSampleStageDefaults = <?php echo json_encode(array_values((array) $sample_stage_options)); ?>;
    window.checkMeasurementCurrentStaffId = <?php echo (int) $current_qc_staff_id; ?>;
</script>
<?php require('modules/quality/assets/js/template/check_measurements_js.php'); ?>
</body>
</html>
