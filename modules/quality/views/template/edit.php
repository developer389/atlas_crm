<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php
$template_grid_data = [];

foreach ($template_rows as $row) {
    $template_grid_data[] = [isset($row['template_size']) ? $row['template_size'] : ''];
}

if (count($template_grid_data) === 0) {
    $template_grid_data[] = [''];
}
?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <?php echo form_open(current_url(), ['autocomplete' => 'off', 'id' => 'template_edit_form']); ?>
                        <div class="row">
                            <div class="col-md-6">
                                <h4><?php echo _l('edit'); ?> - <?php echo html_escape($template_name); ?></h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="<?php echo admin_url('quality/template'); ?>" class="btn btn-default mright5">
                                    <?php echo _l('back'); ?>
                                </a>
                                <button type="submit" class="btn btn-info">
                                    <?php echo _l('submit'); ?>
                                </button>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="template_name"><?php echo _l('Template Name'); ?></label>
                                    <input type="text" name="template_name" id="template_name" class="form-control" value="<?php echo html_escape($template_name); ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="template_code"><?php echo _l('Template Code'); ?></label>
                                    <input type="text" id="template_code" class="form-control" value="<?php echo html_escape($template_code); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <?php echo render_select(
                                    'size_group',
                                    $size_groups,
                                    ['group_id', 'size_group_name'],
                                    'Size Group',
                                    $selected_size_group,
                                    [
                                        'data-none-selected-text' => 'Select Size Group',
                                        'data-live-search' => true,
                                        'data-width' => '100%',
                                    ]
                                ); ?>
                            </div>
                        </div>

                        <hr>

                        <label><?php echo _l('Garment'); ?></label>
                        <p class="text-muted">Paste directly from Excel into the grid.</p>
                        <?php echo form_hidden('quality_value_grid'); ?>
                        <div id="template_garment_grid" class="hot handsontable htColumnHeaders"></div>

                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<script>
    window.templateGarmentGridData = <?php echo json_encode($template_grid_data); ?>;
    window.templateGarmentCanEdit = true;
</script>
<?php require('modules/quality/assets/js/template/template_garment_grid_js.php'); ?>
</body>
</html>
