<?php

defined('BASEPATH') or exit('No direct script access allowed');

return App_table::find('projects')
    ->outputUsing(function ($params) {
        extract($params);

        // Get CI instance for input/db/etc.
        $ci = &get_instance();

        $hasPermissionEdit   = staff_can('edit',  'projects');
        $hasPermissionDelete = staff_can('delete',  'projects');
        $hasPermissionCreate = staff_can('create',  'projects');

        $aColumns = [
            db_prefix() . 'projects.id as id',
            'name',
            'project_type',
            get_sql_select_client_company(),
            '(SELECT GROUP_CONCAT(name SEPARATOR ",") FROM ' . db_prefix() . 'taggables JOIN ' . db_prefix() . 'tags ON ' . db_prefix() . 'taggables.tag_id = ' . db_prefix() . 'tags.id WHERE rel_id = ' . db_prefix() . 'projects.id and rel_type="project" ORDER by tag_order ASC) as tags',
            'start_date',
            'deadline',
            '(SELECT GROUP_CONCAT(CONCAT(firstname, \' \', lastname) SEPARATOR ",") FROM ' . db_prefix() . 'project_members JOIN ' . db_prefix() . 'staff on ' . db_prefix() . 'staff.staffid = ' . db_prefix() . 'project_members.staff_id WHERE project_id=' . db_prefix() . 'projects.id ORDER BY staff_id) as members',
            'status',
        ];

        $sIndexColumn = 'id';
        $sTable       = db_prefix() . 'projects';

        $join = [
            'JOIN ' . db_prefix() . 'clients ON ' . db_prefix() . 'clients.userid = ' . db_prefix() . 'projects.clientid',
        ];

        $where = [];

        // Make sure this exists even if no custom fields
        $customFieldsColumns = $customFieldsColumns ?? [];

        /**
         * 🔹 PROJECT TYPE FILTER (from your dropdown)
         */
        $project_type_filter = $ci->input->post('project_type_filter');

        if ($project_type_filter != '') {
            // Exact match on project_type (safely escaped)
            $where[] = 'AND ' . db_prefix() . 'projects.project_type = ' . $ci->db->escape($project_type_filter);
        }

        /**
         * Built-in App_table rules (status, billing_type, etc.)
         */
        if ($filtersWhere = $this->getWhereFromRules()) {
            $where[] = $filtersWhere;
        }

        /**
         * Optional: filter by client if $clientid is passed to table
         */
        if ($clientid != '') {
            $where[] = ' AND clientid=' . $ci->db->escape($clientid);
        }

        /**
         * Permissions – restrict to member’s projects if they can’t view all
         */
        if (staff_cant('view', 'projects')) {
            $where[] = ' AND ' . db_prefix() . 'projects.id IN (SELECT project_id FROM ' . db_prefix() . 'project_members WHERE staff_id=' . get_staff_user_id() . ')';
        }

        /**
         * Custom fields join
         */
        $custom_fields = get_table_custom_fields('projects');

        foreach ($custom_fields as $key => $field) {
            $selectAs = (is_cf_date($field) ? 'date_picker_cvalue_' . $key : 'cvalue_' . $key);
            $customFieldsColumns[] = $selectAs;

            $aColumns[] = 'ctable_' . $key . '.value as ' . $selectAs;
            $join[]     = 'LEFT JOIN ' . db_prefix() . 'customfieldsvalues as ctable_' . $key
                . ' ON ' . db_prefix() . 'projects.id = ctable_' . $key . '.relid'
                . ' AND ctable_' . $key . '.fieldto="' . $field['fieldto'] . '"'
                . ' AND ctable_' . $key . '.fieldid=' . $field['id'];
        }

        $aColumns = hooks()->apply_filters('projects_table_sql_columns', $aColumns);

        // Fix for big queries. Some hosting have max_join_limit
        if (count($custom_fields) > 4) {
            @$ci->db->query('SET SQL_BIG_SELECTS=1');
        }

        $result = data_tables_init(
            $aColumns,
            $sIndexColumn,
            $sTable,
            $join,
            $where,
            [
                'clientid',
                '(SELECT GROUP_CONCAT(staff_id SEPARATOR ",") FROM ' . db_prefix() . 'project_members WHERE project_id=' . db_prefix() . 'projects.id ORDER BY staff_id) as members_ids',
            ]
        );

        $output  = $result['output'];
        $rResult = $result['rResult'];

        foreach ($rResult as $aRow) {
            $row = [];

            $link = admin_url('projects/view/' . $aRow['id']);

            // ID
            $row[] = '<a href="' . $link . '" class="tw-font-medium">' . $aRow['id'] . '</a>';

            // Name + row options
            $name = '<a href="' . $link . '" class="tw-font-medium">' . e($aRow['name']) . '</a>';

            $name .= '<div class="row-options">';
            $name .= '<a href="' . $link . '">' . _l('view') . '</a>';

            if ($hasPermissionCreate && !$clientid) {
                $name .= ' | <a href="#" data-name="' . e($aRow['name']) . '" onclick="copy_project(' . $aRow['id'] . ', this);return false;">' . _l('copy_project') . '</a>';
            }

            if ($hasPermissionEdit) {
                $name .= ' | <a href="' . admin_url('projects/project/' . $aRow['id']) . '">' . _l('edit') . '</a>';
            }

            if ($hasPermissionDelete) {
                $name .= ' | <a href="' . admin_url('projects/delete/' . $aRow['id']) . '" class="_delete">' . _l('delete') . '</a>';
            }

            $name .= '</div>';

            $row[] = $name;

            // Client / company
            $row[] = '<a href="' . admin_url('clients/client/' . $aRow['clientid']) . '">' . e($aRow['company']) . '</a>';

            // Project Type label
            $typeLabels = [
                'new_product_sample'         => _l('project_type_new_product_sample'),
                'product_testing'            => _l('project_type_product_testing'),
                'factory_works'              => _l('project_type_factory_works'),
                'system_process_improvement' => _l('project_type_system_process_improvement'),
                'research_development'       => _l('project_type_research_development'),
                'other'                      => _l('project_type_other'),
            ];

            $row[] = $typeLabels[$aRow['project_type']] ?? $aRow['project_type'];

            // Start / Deadline
            $row[] = e(_d($aRow['start_date']));
            $row[] = e(_d($aRow['deadline']));

            // Status
            $status = get_project_status_by_id($aRow['status']);
            $row[]  = '<span class="label project-status-' . $aRow['status'] . '" style="color:' . $status['color'] . ';border:1px solid ' . adjust_hex_brightness($status['color'], 0.4) . ';background: ' . adjust_hex_brightness($status['color'], 0.04) . ';">' . e($status['name']) . '</span>';

            // Custom fields
            foreach ($customFieldsColumns as $customFieldColumn) {
                $row[] = (strpos($customFieldColumn, 'date_picker_') !== false
                    ? _d($aRow[$customFieldColumn])
                    : $aRow[$customFieldColumn]);
            }

            $row['DT_RowClass'] = 'has-row-options';

            $row = hooks()->apply_filters('projects_table_row_data', $row, $aRow);

            $output['aaData'][] = $row;
        }

        return $output;
    })
    ->setRules([
        App_table_filter::new('name', 'TextRule')->label(_l('project_name')),
        App_table_filter::new('start_date', 'DateRule')->label(_l('project_start_date')),
        App_table_filter::new('deadline', 'DateRule')->label(_l('project_deadline')),
        App_table_filter::new('billing_type', 'SelectRule')->label(_l('project_billing_type'))->options(function ($ci) {
            return [
                ['value' => 1, 'label' => _l('project_billing_type_fixed_cost')],
                ['value' => 2, 'label' => _l('project_billing_type_project_hours')],
                ['value' => 3, 'label' => _l('project_billing_type_project_task_hours_hourly_rate')],
            ];
        }),
        App_table_filter::new('status', 'MultiSelectRule')->label(_l('project_status'))->options(function ($ci) {
            return collect($ci->projects_model->get_project_statuses())->map(fn($data) => [
                'value' => $data['id'],
                'label' => $data['name'],
            ])->all();
        }),
        App_table_filter::new('members', 'MultiSelectRule')->label(_l('project_members'))
            ->isVisible(fn() => staff_can('view', 'projects'))
            ->options(function ($ci) {
                return collect($ci->projects_model->get_distinct_projects_members())->map(function ($staff) {
                    return [
                        'value' => $staff['staff_id'],
                        'label' => get_staff_full_name($staff['staff_id']),
                    ];
                })->all();
            })
            ->raw(function ($value, $operator, $sqlOperator) {
                $dbPrefix   = db_prefix();
                $sqlOperator = $sqlOperator['operator'];

                return "({$dbPrefix}projects.id IN (
                    SELECT project_id FROM {$dbPrefix}project_members
                    WHERE staff_id $sqlOperator ('" . implode("','", $value) . "')
                ))";
            }),
    ]);
