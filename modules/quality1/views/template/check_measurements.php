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
                                <h4 class="no-margin"><?php echo _l('quality_template_check'); ?></h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="<?php echo admin_url('quality/check_measurements_list'); ?>" class="btn btn-default mright5">
                                    <?php echo _l('view'); ?> List
                                </a>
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
                                    <label for="check_measure_garment_type">Garment Type</label>
                                    <input type="text" id="check_measure_garment_type" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="check_measure_size_group">Size Group</label>
                                    <input type="text" id="check_measure_size_group" class="form-control" readonly>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" id="check_measure_style_measure_id" value="">
                        <input type="hidden" id="check_measure_template_name_value" value="">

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
                            Select a style no and template name to load the check measurement sheet.
                        </p>
                        <div id="check_measure_grid" class="hot handsontable htColumnHeaders"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php init_tail(); ?>
<?php require('modules/quality/assets/js/template/check_measurements_js.php'); ?>
</body>
</html>
