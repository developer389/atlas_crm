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
                                <h4><?php echo _l('quality_template_check'); ?></h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <?php if (has_permission('quality_template_check', '', 'create') || has_permission('quality_template_check', '', 'edit') || is_admin()) { ?>
                                    <a href="<?php echo admin_url('quality/check_measurements'); ?>" class="btn btn-info">
                                        <?php echo _l('quality_new'); ?>
                                    </a>
                                <?php } ?>
                            </div>
                        </div>

                        <div class="clearfix"></div>
                        <hr>

                        <?php
                        render_datatable(
                            [
                                _l('#'),
                                'Measurement Code',
                                'Style No',
                                'Template Name',
                                'Template Code',
                                'Garment Type',
                                'Sample Type',
                                _l('quality_datecreated'),
                                _l('options'),
                            ],
                            'check_measurements_table'
                        );
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php init_tail(); ?>
<?php require('modules/quality/assets/js/template/check_measurements_list_js.php'); ?>
</body>
</html>
