<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php
$template_grid_data = [];

foreach ($template_rows as $row) {
    $template_grid_data[] = [isset($row['template_size']) ? $row['template_size'] : ''];
}
?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h4><?php echo html_escape($template_name); ?></h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <?php if (has_permission('quality_template', '', 'edit') || is_admin()) { ?>
                                    <a href="<?php echo admin_url('quality/template_edit/' . $template_code); ?>" class="btn btn-info mright5">
                                        <?php echo _l('edit'); ?>
                                    </a>
                                <?php } ?>
                                <a href="<?php echo admin_url('quality/template'); ?>" class="btn btn-default">
                                    <?php echo _l('back'); ?>
                                </a>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="template_name_display"><?php echo _l('Template Name'); ?></label>
                                    <input type="text" id="template_name_display" class="form-control" value="<?php echo html_escape($template_name); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="template_code_display"><?php echo _l('Template Code'); ?></label>
                                    <input type="text" id="template_code_display" class="form-control" value="<?php echo html_escape($template_code); ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="size_group_display"><?php echo _l('Size Group'); ?></label>
                                    <input type="text" id="size_group_display" class="form-control" value="<?php echo html_escape($template_size_group); ?>" readonly>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <label><?php echo _l('Garment'); ?></label>
                        <div id="template_garment_grid" class="hot handsontable htColumnHeaders"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<script>
    window.templateGarmentGridData = <?php echo json_encode($template_grid_data); ?>;
    window.templateGarmentCanEdit = false;
</script>
<?php require('modules/quality/assets/js/template/template_garment_grid_js.php'); ?>
</body>
</html>
