<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div id="vueApp">
            <div class="row">
                <div class="col-md-12">

                    <div class="tw-block md:tw-hidden">
                        <?php $this->load->view('admin/projects/stats'); ?>
                    </div>

                    <div class="_buttons">
                        <div class="md:tw-flex md:tw-items-center">

                            <?php if (staff_can('create', 'projects')) { ?>
                                <a href="<?= admin_url('projects/project'); ?>"
                                   class="btn btn-primary pull-left display-block mright5">
                                    <i class="fa-regular fa-plus tw-mr-1"></i>
                                    <?= _l('new_project'); ?>
                                </a>
                            <?php } ?>

                            <a href="<?= admin_url('projects/gantt'); ?>"
                               data-toggle="tooltip"
                               data-title="<?= _l('project_gant'); ?>"
                               class="btn btn-default btn-with-tooltip sm:!tw-px-3">
                                <i class="fa fa-align-left" aria-hidden="true"></i>
                            </a>

                            <div class="tw-hidden md:tw-block md:tw-ml-6 rtl:md:tw-mr-6">
                                <?php $this->load->view('admin/projects/stats'); ?>
                            </div>

                            <!-- Project Type filter dropdown -->
                            <div class="md:tw-ml-2">
                                <select id="project_type_filter"
                                        name="project_type_filter"
                                        class="selectpicker"
                                        data-width="220px"
                                        data-none-selected-text="<?= _l('dropdown_non_selected_tex'); ?>">

                                    <option value=""><?= _l('all'); ?></option>

                                    <option value="new_product_sample">
                                        <?= _l('project_type_new_product_sample'); ?>
                                    </option>

                                    <option value="product_testing">
                                        <?= _l('project_type_product_testing'); ?>
                                    </option>

                                    <option value="factory_works">
                                        <?= _l('project_type_factory_works'); ?>
                                    </option>

                                    <option value="system_process_improvement">
                                        <?= _l('project_type_system_process_improvement'); ?>
                                    </option>

                                    <option value="research_development">
                                        <?= _l('project_type_research_development'); ?>
                                    </option>

                                    <option value="other">
                                        <?= _l('project_type_other'); ?>
                                    </option>

                                </select>
                            </div>

                            <div class="ltr:tw-ml-auto rtl:tw-mr-auto">
                                <app-filters
                                    id="<?= $table->id(); ?>"
                                    view="<?= $table->viewName(); ?>"
                                    :rules="extra.projectsRules || <?= app\services\utilities\Js::from(
                                        $this->input->get('status')
                                            ? $table->findRule('status')->setValue([(int) $this->input->get('status')])
                                            : []
                                    ); ?>"
                                    :saved-filters="<?= $table->filtersJs(); ?>"
                                    :available-rules="<?= $table->rulesJs(); ?>">
                                </app-filters>
                            </div>
                        </div>

                        <div class="clearfix"></div>
                    </div>

                    <div class="panel_s tw-mt-2">
                        <div class="panel-body">
                            <div class="panel-table-full">
                                <?= form_hidden('custom_view'); ?>
                                <?php $this->load->view('admin/projects/table_html'); ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('admin/projects/copy_settings'); ?>
<?php init_tail(); ?>

<script>
    $(function () {
        // Extra params sent to server on every DataTable request
        var ProjectsServerParams = {
            "project_type_filter": "[name='project_type_filter']",
        };

        // Initialize DataTable
        var tableProjects = initDataTable(
            '.table-projects',
            admin_url + 'projects/table',
            undefined,
            undefined,
            ProjectsServerParams,
            <?= hooks()->apply_filters('projects_table_default_order', json_encode([5, 'asc'])); ?>
        );

        // Reload table when project type changes
        $('select[name="project_type_filter"]').on('change', function () {
            tableProjects.ajax.reload();
        });

        init_ajax_search('customer', '#clientid_copy_project.ajax-search');
    });
</script>
</body>
</html>
