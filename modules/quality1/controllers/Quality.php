<?php

defined('BASEPATH') or exit('No direct script access allowed');
/**
 * Class Quality
 */
class Quality extends AdminController
{
	/**
	 * __construct
	 */
	public function __construct()
	{
		parent::__construct();
		$this->load->model('quality_model');
		hooks()->do_action('quality_init');

	}

	/**
     * setting
     * @return [type]
     */
	public function setting()
	{
		if (!has_permission('quality_setting', '', 'edit') && !is_admin() && !has_permission('quality_setting', '', 'create') && !has_permission('quality_setting', '', 'delete')) {
			access_denied('quality_setting');
		}

		$data['group'] = $this->input->get('group');
		$data['title'] = _l('setting');

		$data['tab'][] = 'prefixs';
		$data['tab'][] = 'teams';
		$data['tab'][] = 'permissions';
		if(is_admin()){
			$data['tab'][] = 'reset_data';
		}

		if ($data['group'] == 'teams') {
			$data['tabs']['view'] = 'settings/quality_teams/quality_team';
			$data['staffs'] = $this->staff_model->get();
		}elseif($data['group'] == 'prefixs'){
			$data['tabs']['view'] = 'settings/prefixs/' . $data['group'];
		}elseif($data['group'] == 'permissions'){
			$data['tabs']['view'] = 'settings/permissions/' . $data['group'];
		}elseif($data['group'] == 'reset_data'){
			$data['tabs']['view'] = 'settings/reset_data/' . $data['group'];
		}

		$this->load->view('settings/manage_setting', $data);
	}

    /**
     * prefix number
     * @return [type]
     */
    public function prefix_number()
    {
    	if (!has_permission('quality_setting', '', 'edit') && !is_admin() && !has_permission('quality_setting', '', 'create')) {
    		access_denied('pl_prefixs');
    	}

    	$data = $this->input->post();

    	if ($data) {

    		$success = $this->quality_model->update_prefix_number($data);
    		if ($success == true) {
    			$message = _l('updated_successfully');
    			set_alert('success', $message);
    		}

    		redirect(admin_url('quality/setting?group=prefixs'));
    	}
    }

    /**
     * real permission table
     * @return [type]
     */
    public function quality_permission_table() {
    	if ($this->input->is_ajax_request()) {

    		$select = [
    			'staffid',
    			'CONCAT(firstname," ",lastname) as full_name',
                'firstname', //for role name
                'email',
                'phonenumber',
            ];
            $where = [];
            $where[] = 'AND ' . db_prefix() . 'staff.admin != 1';

            $arr_staff_id = quality_get_staff_id_permissions();

            if (count($arr_staff_id) > 0) {
            	$where[] = 'AND ' . db_prefix() . 'staff.staffid IN (' . implode(', ', $arr_staff_id) . ')';
            } else {
            	$where[] = 'AND ' . db_prefix() . 'staff.staffid IN ("")';
            }

            $aColumns = $select;
            $sIndexColumn = 'staffid';
            $sTable = db_prefix() . 'staff';
            $join = ['LEFT JOIN ' . db_prefix() . 'roles ON ' . db_prefix() . 'roles.roleid = ' . db_prefix() . 'staff.role'];

            $result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [db_prefix() . 'roles.name as role_name', db_prefix() . 'staff.role']);

            $output = $result['output'];
            $rResult = $result['rResult'];

            $not_hide = '';

            foreach ($rResult as $aRow) {
            	$row = [];

            	$row[] = '<a href="' . admin_url('staff/member/' . $aRow['staffid']) . '">' . $aRow['full_name'] . '</a>';

            	$row[] = $aRow['role_name'];
            	$row[] = $aRow['email'];
            	$row[] = $aRow['phonenumber'];

            	$options = '';

            	if (has_permission('quality_setting', '', 'edit')) {
            		$options = icon_btn('#', 'fa-regular fa-pen-to-square', 'btn-default', [
            			'title' => _l('edit'),
            			'onclick' => 'quality_permissions_update(' . $aRow['staffid'] . ', ' . $aRow['role'] . ', ' . $not_hide . '); return false;',
            		]);
            	}

            	if (has_permission('quality_setting', '', 'delete')) {
            		$options .= icon_btn('quality/delete_quality_permission/' . $aRow['staffid'], 'fa fa-remove', 'btn-danger _delete', ['title' => _l('delete')]);
            	}

            	$row[] = $options;

            	$output['aaData'][] = $row;
            }

            echo json_encode($output);
            die();
        }
    }

    /**
     * permission modal
     * @return [type]
     */
    public function permission_modal() {
    	if (!$this->input->is_ajax_request()) {
    		show_404();
    	}
    	$this->load->model('staff_model');

    	if ($this->input->post('slug') === 'update') {
    		$staff_id = $this->input->post('staff_id');
    		$role_id = $this->input->post('role_id');

    		$data = ['funcData' => ['staff_id' => isset($staff_id) ? $staff_id : null]];

    		if (isset($staff_id)) {
    			$data['member'] = $this->staff_model->get($staff_id);
    		}

    		$data['roles_value'] = $this->roles_model->get();
    		$data['staffs'] = quality_get_staff_id_dont_permissions();
    		$add_new = $this->input->post('add_new');

    		if ($add_new == ' hide') {
    			$data['add_new'] = ' hide';
    			$data['display_staff'] = '';
    		} else {
    			$data['add_new'] = '';
    			$data['display_staff'] = ' hide';
    		}

    		$this->load->view('settings/permissions/permission_modal', $data);
    	}
    }

    /**
     * quality update permissions
     * @param  string $id
     * @return [type]
     */
    public function quality_update_permissions($id = '') {
    	if (!is_admin() && !has_permission('quality_setting', '', 'create') && !has_permission('quality_setting', '', 'edit')) {
    		access_denied('pl_permission');
    	}
    	$data = $this->input->post();

    	if (!isset($id) || $id == '') {
    		$id = $data['staff_id'];
    	}

    	if (isset($id) && $id != '') {

    		$data = hooks()->apply_filters('before_update_staff_member', $data, $id);

    		if (is_admin()) {
    			if (isset($data['administrator'])) {
    				$data['admin'] = 1;
    				unset($data['administrator']);
    			} else {
    				if ($id != get_staff_user_id()) {
    					if ($id == 1) {
    						return [
    							'cant_remove_main_admin' => true,
    						];
    					}
    				} else {
    					return [
    						'cant_remove_yourself_from_admin' => true,
    					];
    				}
    				$data['admin'] = 0;
    			}
    		}

    		$this->db->where('staffid', $id);
    		$this->db->update(db_prefix() . 'staff', [
    			'role' => $data['role'],
    		]);

    		$response = $this->staff_model->update_permissions((isset($data['admin']) && $data['admin'] == 1 ? [] : $data['permissions']), $id);
    	} else {
    		$this->load->model('roles_model');

    		$role_id = $data['role'];
    		unset($data['role']);
    		unset($data['staff_id']);

    		$data['update_staff_permissions'] = true;

    		$response = $this->roles_model->update($data, $role_id);
    	}

    	if (is_array($response)) {
    		if (isset($response['cant_remove_main_admin'])) {
    			set_alert('warning', _l('staff_cant_remove_main_admin'));
    		} elseif (isset($response['cant_remove_yourself_from_admin'])) {
    			set_alert('warning', _l('staff_cant_remove_yourself_from_admin'));
    		}
    	} elseif ($response == true) {
    		set_alert('success', _l('updated_successfully', _l('staff_member')));
    	}
    	redirect(admin_url('quality/setting?group=permissions'));

    }

    /**
     * delete quality permission
     * @param  [type] $id
     * @return [type]
     */
    public function delete_quality_permission($id) {
    	if (!is_admin()) {
    		access_denied('hr_profile');
    	}

    	$response = $this->quality_model->delete_quality_permission($id);

    	if (is_array($response) && isset($response['referenced'])) {
    		set_alert('warning', _l('hr_is_referenced', _l('department_lowercase')));
    	} elseif ($response == true) {
    		set_alert('success', _l('deleted', _l('hr_department')));
    	} else {
    		set_alert('warning', _l('problem_deleting', _l('department_lowercase')));
    	}
    	redirect(admin_url('quality/setting?group=permissions'));

    }

    /**
     * role changed
     * @param  [type] $id
     * @return [type]
     */
    public function role_changed($id)
    {
    	echo json_encode($this->roles_model->get($id)->permissions);
    }

    /**
     * team member table
     * @return [type]
     */
    public function team_member_table()
    {
    	$this->app->get_table_data(module_views_path('quality', 'settings/quality_teams/quality_team_table'));
    }

    /**
     * change team member status
     * @param  [type] $id
     * @param  [type] $status
     * @return [type]
     */
    public function change_quality_team_status($id, $status) {
    	if (has_permission('quality_setting', '', 'edit')) {
    		if ($this->input->is_ajax_request()) {
    			$this->quality_model->change_quality_team_status($id, (int)$status);
    		}
    	}
    }

    /**
     * quality_team
     * @return [type]
     */
    public function quality_team()
    {
    	$message = '';
    	$success = false;
    	if ($this->input->post()) {
    		if ($this->input->post('id')) {
    			$id = $this->input->post('id');
    			$data = $this->input->post();
    			if(isset($data['id'])){
    				unset($data['id']);
    			}

    			$success = $this->quality_model->update_quality_team($data, $id);
    			if ($success == true) {
    				$message = _l('updated_successfully', _l('quality_team'));
    			}
    		} else {
    			$success = $this->quality_model->add_quality_team($this->input->post());
    			if ($success == true) {
    				$message = _l('added_successfully', _l('quality_team'));
    			}
    		}
    	}
    	echo json_encode([
    		'success' => $success,
    		'message' => $message,
    	]);die;
    }

    /**
     * delete quality_team
     * @param  [type] $id
     * @return [type]
     */
    public function delete_quality_team($id)
    {
    	if (!$id) {
    		redirect(admin_url('quality/setting?group=teams'));
    	}

    	if(!has_permission('quality_setting', '', 'delete')  &&  !is_admin()) {
    		access_denied('quality_team');
    	}

    	$response = $this->quality_model->delete_quality_team($id);
    	if ($response) {
    		set_alert('success', _l('deleted'));
    		redirect(admin_url('quality/setting?group=teams'));
    	} else {
    		set_alert('warning', _l('problem_deleting'));
    		redirect(admin_url('quality/setting?group=teams'));
    	}

    }

    /**
     * quality team exists
     * @return [type]
     */
    public function quality_team_days_off_exists()
    {
    	if ($this->input->is_ajax_request()) {
    		if ($this->input->post()) {
                // First we need to check if Day off is the same
    			$id = $this->input->post('id');
    			if ($id != '') {
    				$this->db->where('id != '.$id);
    				$_current_quality_team = $this->db->get(db_prefix() . 'quality_teams')->row();
    				if ($_current_quality_team->name == ($this->input->post('name'))) {
    					echo json_encode(false);
    					die();
    				}else{
                        echo json_encode(true);
                        die();
                    }
    			}
    			$this->db->where('name', ($this->input->post('name')));
    			$total_rows = $this->db->count_all_results(db_prefix() . 'quality_teams');
    			if ($total_rows > 0) {
    				echo json_encode(false);
    			} else {
    				echo json_encode(true);
    			}
    			die();
    		}
    	}
    }

    /**
     * reset data
     * @return [type]
     */
	public function reset_data()
	{

		if ( !is_admin()) {
			access_denied('quality_reset_data');
		}

            //delete pl_ecos
        $this->db->truncate(db_prefix().'quality_control_points');
        $this->db->truncate(db_prefix().'quality_activity');
        $this->db->truncate(db_prefix().'quality_checks');
        $this->db->truncate(db_prefix().'quality_check_details');
        $this->db->truncate(db_prefix().'quality_alerts');

        //delete sub folder CONTROL_POINT_UPLOAD_PATH
		foreach(glob(CONTROL_POINT_UPLOAD_PATH . '*') as $file) {
			$file_arr = new_explode("/",$file);
			$filename = array_pop($file_arr);

			if(is_dir($file)) {
				delete_dir(CONTROL_POINT_UPLOAD_PATH.$filename);
			}
		}

        foreach(glob(QUALITY_CHECK_UPLOAD_PATH . '*') as $file) {
            $file_arr = new_explode("/",$file);
            $filename = array_pop($file_arr);

            if(is_dir($file)) {
                delete_dir(QUALITY_CHECK_UPLOAD_PATH.$filename);
            }
        }
        foreach(glob(QUALITY_CHECK_DETAIL_UPLOAD_PATH . '*') as $file) {
            $file_arr = new_explode("/",$file);
            $filename = array_pop($file_arr);

            if(is_dir($file)) {
                delete_dir(QUALITY_CHECK_DETAIL_UPLOAD_PATH.$filename);
            }
        }
        foreach(glob(QUALITY_ALERT_UPLOAD_PATH . '*') as $file) {
            $file_arr = new_explode("/",$file);
            $filename = array_pop($file_arr);

            if(is_dir($file)) {
                delete_dir(QUALITY_ALERT_UPLOAD_PATH.$filename);
            }
        }

        // //delete create task rel_type: "quality_alert"
        $this->db->where('rel_type = "quality_alert"');
        $this->db->delete(db_prefix() . 'tasks');

        // //delete create tag rel_type: "quality_alert"
        $this->db->where('rel_type = "quality_alert"');
        $this->db->delete(db_prefix() . 'taggables');


		set_alert('success',_l('quality_reset_data_successful'));

		redirect(admin_url('quality/setting?group=reset_data'));
	}

	/**
     * staff id changed
     * @param  [type] $staff_id
     * @return [type]
     */
    public function staff_id_changed($staff_id) {
        $role_id = '';
        $status = 'false';
        $r_permission = [];

        $staff = $this->staff_model->get($staff_id);

        if ($staff) {
            if (count($staff->permissions) > 0) {
                foreach ($staff->permissions as $permission) {
                    $r_permission[$permission['feature']][] = $permission['capability'];
                }
            }

            $role_id = $staff->role;
            $status = 'true';

        }

        if (count($r_permission) > 0) {
            $data = ['role_id' => $role_id, 'status' => $status, 'permission' => 'true', 'r_permission' => $r_permission];
        } else {
            $data = ['role_id' => $role_id, 'status' => $status, 'permission' => 'false', 'r_permission' => $r_permission];
        }

        echo json_encode($data);
        die;
    }

    /**
     * control_points
     * @control_point [type]
     */
    public function control_points()
    {
        
        if (!has_permission('quality_control_point', '', 'view') && !has_permission('quality_control_point', '', 'view_own')) {
            access_denied('quality_control_point');
        }

        $this->load->model('invoice_items_model');
        $data['title'] = _l('quality_control_point');
        $data['quality_control_frequency'] = quality_control_frequency();
        $data['quality_control_type'] = quality_control_type();
        $data['items'] = $this->invoice_items_model->get();
        $required_inventory = quality_required_inventory_module();
        //required inventory
        if($required_inventory['inventory'] == false){
            $this->load->view('quality/settings/required_inventory_module');
        }else{
            $this->load->view('control_points/manage', $data);
        }
    }

    /**
     * control_point table
     * @control_point [type]
     */
    public function control_point_table()
    {
        $this->app->get_table_data(module_views_path('quality', 'control_points/table'));
    }

    public function template_table()
    {
        $this->app->get_table_data(module_views_path('quality', 'template/table'));
    }

    public function style_measure_table()
    {
        $this->app->get_table_data(module_views_path('quality', 'template/style_measure_table'));
    }

    public function check_measurements_table()
    {
        if (!has_permission('quality_template_check', '', 'view') && !is_admin()) {
            access_denied('quality_template_check');
        }

        $this->ensure_quality_checking_measurements_table();
        $this->backfill_quality_check_measurement_codes();

        $this->app->get_table_data(module_views_path('quality', 'template/check_measurements_table'));
    }

    private function get_style_measure_laravel_db()
    {
        return $this->load->database('laravel_db', true);
    }

    private function get_style_measure_styles()
    {
        return $this->get_style_measure_laravel_db()
            ->select('style_no')
            ->from('order_entry_master')
            ->where('style_no IS NOT NULL', null, false)
            ->where('style_no !=', '')
            ->group_by('style_no')
            ->order_by('order_id', 'DESC')
            ->get()
            ->result_array();
    }

    private function get_style_measure_order_entry($style_no = '', $order_no = '')
    {
        $style_no = trim((string) $style_no);
        $order_no = trim((string) $order_no);

        if ($style_no === '') {
            return [];
        }

        $query = $this->get_style_measure_laravel_db()
            ->select('style_no, order_no, size_group, garment_type')
            ->from('order_entry_master')
            ->where('style_no', $style_no)
            ->where('order_no IS NOT NULL', null, false)
            ->where('order_no !=', '');

        if ($order_no !== '') {
            $query->where('order_no', $order_no);
        }

        $row = $query
            // Some styles appear against multiple orders; prefer the most recent entry.
            ->order_by('order_id', 'DESC')
            ->limit(1)
            ->get()
            ->row_array();

        return is_array($row) ? $row : [];
    }

    private function get_style_measure_templates($size_group = '')
    {
        $size_group = trim((string) $size_group);

        $query = $this->db
            ->select('template_name, template_code')
            ->from(db_prefix() . 'qty_template')
            ->where('template_name IS NOT NULL', null, false)
            ->where('template_name !=', '')
            ->where('template_code IS NOT NULL', null, false)
            ->where('template_code !=', '');

        if ($size_group !== '') {
            $query->where('size_group', $size_group);
        }

        return $query
            ->group_by(['template_name', 'template_code'])
            ->order_by('template_name', 'ASC')
            ->get()
            ->result_array();
    }

    private function get_style_measure_garment_types($garment_type = '')
    {
        $garment_type = trim((string) $garment_type);

        if ($garment_type === '') {
            return [];
        }

        return array_values(array_unique(array_filter(array_map('trim', explode(',', $garment_type)))));
    }

    private function get_style_measure_template($template_name = '', $template_code = '', $size_group = '')
    {
        $template_name = trim((string) $template_name);
        $template_code = trim((string) $template_code);
        $size_group = trim((string) $size_group);

        if ($template_name === '' && $template_code === '') {
            return [];
        }

        $query = $this->db
            ->select('template_name, template_code')
            ->from(db_prefix() . 'qty_template')
            ->where('template_name IS NOT NULL', null, false)
            ->where('template_name !=', '')
            ->where('template_code IS NOT NULL', null, false)
            ->where('template_code !=', '');

        if ($template_name !== '') {
            $query->where('template_name', $template_name);
        }

        if ($template_code !== '') {
            $query->where('template_code', $template_code);
        }

        if ($size_group !== '') {
            $query->where('size_group', $size_group);
        }

        $row = $query
            ->group_by(['template_name', 'template_code'])
            ->limit(1)
            ->get()
            ->row_array();

        return is_array($row) ? $row : [];
    }

    private function get_style_measure_record($id = 0)
    {
        $id = (int) $id;

        if ($id < 1) {
            return [];
        }

        $row = $this->db
            ->where('id', $id)
            ->get(db_prefix() . 'style_measure')
            ->row_array();

        return is_array($row) ? $row : [];
    }

    private function get_check_measurement_styles()
    {
        return $this->db
            ->select('style_no')
            ->from(db_prefix() . 'style_measure')
            ->where('style_no IS NOT NULL', null, false)
            ->where('style_no !=', '')
            ->group_by('style_no')
            ->order_by('style_no', 'ASC')
            ->get()
            ->result_array();
    }

    private function get_check_measurement_template_options($style_no = '')
    {
        $style_no = trim((string) $style_no);

        if ($style_no === '') {
            return [];
        }

        $rows = $this->db
            ->select('MAX(id) as id, style_no, template_name, template_code')
            ->from(db_prefix() . 'style_measure')
            ->where('style_no', $style_no)
            ->where('template_name IS NOT NULL', null, false)
            ->where('template_name !=', '')
            ->group_by(['style_no', 'template_name', 'template_code'])
            ->order_by('template_name', 'ASC')
            ->order_by('template_code', 'ASC')
            ->get()
            ->result_array();

        if (!is_array($rows)) {
            return [];
        }

        $template_name_counts = [];

        foreach ($rows as $row) {
            $template_name = isset($row['template_name']) ? trim((string) $row['template_name']) : '';

            if ($template_name === '') {
                continue;
            }

            if (!isset($template_name_counts[$template_name])) {
                $template_name_counts[$template_name] = 0;
            }

            $template_name_counts[$template_name]++;
        }

        foreach ($rows as &$row) {
            $template_name = isset($row['template_name']) ? trim((string) $row['template_name']) : '';
            $template_code = isset($row['template_code']) ? trim((string) $row['template_code']) : '';

            $row['display_name'] = $template_name;

            if ($template_code !== '' && isset($template_name_counts[$template_name]) && $template_name_counts[$template_name] > 1) {
                $row['display_name'] .= ' (' . $template_code . ')';
            }
        }
        unset($row);

        return $rows;
    }

    private function ensure_style_measure_measurement_schema()
    {
        if (!$this->db->field_exists('garment_type', db_prefix() . 'style_measure')) {
            $this->db->query('ALTER TABLE `' . db_prefix() . "style_measure`
                ADD COLUMN `garment_type` varchar(191) NULL
            ;");
        }

        if (!$this->db->field_exists('measurement_values', db_prefix() . 'style_measure')) {
            $this->db->query('ALTER TABLE `' . db_prefix() . "style_measure`
                ADD COLUMN `measurement_values` LONGTEXT NULL
            ;");
        }
    }

    private function ensure_qty_template_measurement_schema()
    {
        if (!$this->db->field_exists('measurement_values', db_prefix() . 'qty_template')) {
            $this->db->query('ALTER TABLE `' . db_prefix() . "qty_template`
                ADD COLUMN `measurement_values` LONGTEXT NULL
            ;");
        }
    }

    private function ensure_quality_measurements_table()
    {
        $table = db_prefix() . 'quality_measurements';

        if (!$this->db->table_exists($table)) {
            $this->db->query('CREATE TABLE `' . $table . "` (
                `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                `template_name` varchar(191) DEFAULT NULL,
                `garment` varchar(255) DEFAULT NULL,
                `size` varchar(100) DEFAULT NULL,
                `size_value` text NULL,
                `template_code` varchar(100) DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `template_code` (`template_code`),
                KEY `garment` (`garment`),
                KEY `size` (`size`)
            ) ENGINE=InnoDB DEFAULT CHARSET=" . $this->db->char_set . ';');
        }
    }

    private function ensure_quality_checking_measurements_table()
    {
        $table = db_prefix() . 'quality_checking_measurements';

        if (!$this->db->table_exists($table)) {
            $this->db->query('CREATE TABLE `' . $table . "` (
                `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                `measurement_code` varchar(50) DEFAULT NULL,
                `style_no` varchar(255) DEFAULT NULL,
                `garment` varchar(233) DEFAULT NULL,
                `garment_type` varchar(255) DEFAULT NULL,
                `template_code` varchar(255) DEFAULT NULL,
                `template_name` varchar(122) DEFAULT NULL,
                `size` varchar(255) DEFAULT NULL,
                `original_qty` varchar(244) DEFAULT NULL,
                `actual_qty` varchar(255) DEFAULT NULL,
                `diff_qty` varchar(255) DEFAULT NULL,
                `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                PRIMARY KEY (`id`),
                KEY `measurement_code` (`measurement_code`)
            ) ENGINE=InnoDB DEFAULT CHARSET=" . $this->db->char_set . ';');
        } elseif (!$this->db->field_exists('measurement_code', $table)) {
            $this->db->query('ALTER TABLE `' . $table . "`
                ADD COLUMN `measurement_code` varchar(50) NULL AFTER `id`
            ;");
        }
    }

    private function get_style_measure_size_group($size_group = '')
    {
        $size_group = trim((string) $size_group);

        if ($size_group === '') {
            return [
                'group_id' => '',
                'size_group_name' => '',
                'size_ids' => '',
                'sizes' => [],
            ];
        }

        $query = $this->get_style_measure_laravel_db()
            ->select('group_id, size_group_name, size_ids')
            ->from('size_groups');

        if (ctype_digit($size_group)) {
            $query->where('group_id', (int) $size_group);
        } else {
            $query->where('size_group_name', $size_group);
        }

        $row = $query->limit(1)->get()->row_array();

        if (!is_array($row) || empty($row)) {
            return [
                'group_id' => $size_group,
                'size_group_name' => $size_group,
                'size_ids' => $size_group,
                'sizes' => [$size_group],
            ];
        }

        $row['sizes'] = array_values(array_filter(array_map('trim', explode(',', (string) $row['size_ids']))));

        return $row;
    }

    private function get_template_measurement_rows($template_code = '')
    {
        $template_code = trim((string) $template_code);

        if ($template_code === '') {
            return [];
        }

        return $this->db
            ->select('template_size')
            ->from(db_prefix() . 'qty_template')
            ->where('template_code', $template_code)
            ->where('template_size IS NOT NULL', null, false)
            ->where('template_size !=', '')
            ->order_by('id', 'ASC')
            ->get()
            ->result_array();
    }

    private function get_template_measurement_record($template_code = '')
    {
        $template_code = trim((string) $template_code);

        if ($template_code === '') {
            return [];
        }

        $row = $this->db
            ->where('template_code', $template_code)
            ->order_by('id', 'ASC')
            ->get(db_prefix() . 'qty_template')
            ->row_array();

        return is_array($row) ? $row : [];
    }

    private function get_size_groups()
    {
        return $this->get_style_measure_laravel_db()
            ->select('group_id, size_group_name')
            ->from('size_groups')
            ->where('size_group_name IS NOT NULL', null, false)
            ->where('size_group_name !=', '')
            ->order_by('size_group_name', 'ASC')
            ->get()
            ->result_array();
    }

    private function get_style_measure_saved_values($style_measure = [])
    {
        if (!is_array($style_measure) || !isset($style_measure['measurement_values'])) {
            return [];
        }

        $saved_values = json_decode((string) $style_measure['measurement_values'], true);

        return is_array($saved_values) ? $saved_values : [];
    }

    private function get_style_measure_display_values($style_measure = [], $template_measurement = [])
    {
        $template_values = $this->get_template_measurement_saved_values($template_measurement);
        $style_values = $this->get_style_measure_saved_values($style_measure);

        if (empty($template_values)) {
            return $style_values;
        }

        if (empty($style_values)) {
            return $template_values;
        }

        foreach ($style_values as $garment => $size_values) {
            if (!is_array($size_values)) {
                continue;
            }

            if (!isset($template_values[$garment]) || !is_array($template_values[$garment])) {
                $template_values[$garment] = [];
            }

            foreach ($size_values as $size => $size_value) {
                $template_values[$garment][$size] = $size_value;
            }
        }

        return $template_values;
    }

    private function get_measurement_headers_from_values($measurement_values = [])
    {
        if (!is_array($measurement_values)) {
            return [];
        }

        foreach ($measurement_values as $size_values) {
            if (!is_array($size_values)) {
                continue;
            }

            $headers = array_values(array_filter(array_map('trim', array_keys($size_values))));

            if (!empty($headers)) {
                return $headers;
            }
        }

        return [];
    }

    private function get_check_measurement_grid_rows($measurement_rows = [], $reference_values = [], $size_headers = [])
    {
        $grid_rows = [];

        if (!is_array($measurement_rows)) {
            $measurement_rows = [];
        }

        if (empty($measurement_rows) && !empty($reference_values)) {
            foreach ($reference_values as $garment => $size_values) {
                $measurement_rows[] = [
                    'template_size' => $garment,
                ];
            }
        }

        foreach ($measurement_rows as $measurement_row) {
            $garment = isset($measurement_row['template_size']) ? trim((string) $measurement_row['template_size']) : '';

            if ($garment === '') {
                continue;
            }

            $grid_row = [$garment];

            foreach ($size_headers as $size_header) {
                $original_value = isset($reference_values[$garment][$size_header])
                    ? (string) $reference_values[$garment][$size_header]
                    : '';

                $grid_row[] = $original_value;
                $grid_row[] = '';
                $grid_row[] = '';
            }

            $grid_rows[] = $grid_row;
        }

        return $grid_rows;
    }

    private function get_check_measurement_details_payload($style_measure = [])
    {
        if (empty($style_measure)) {
            return [
                'status' => false,
            ];
        }

        $template_measurement = $this->get_template_measurement_record(isset($style_measure['template_code']) ? $style_measure['template_code'] : '');
        $size_group = isset($template_measurement['size_group']) ? $template_measurement['size_group'] : '';
        $size_group_details = $this->get_style_measure_size_group($size_group);
        $reference_values = $this->get_style_measure_display_values($style_measure, $template_measurement);
        $size_headers = $this->get_measurement_headers($size_group_details);

        if (count($size_headers) === 1 && $size_headers[0] === 'Measurement') {
            $value_headers = $this->get_measurement_headers_from_values($reference_values);

            if (!empty($value_headers)) {
                $size_headers = $value_headers;
            }
        }

        $measurement_rows = $this->get_template_measurement_rows(isset($style_measure['template_code']) ? $style_measure['template_code'] : '');
        $measurement_values_display = json_encode($reference_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        return [
            'status'                    => true,
            'style_measure_id'          => isset($style_measure['id']) ? (int) $style_measure['id'] : 0,
            'style_no'                  => isset($style_measure['style_no']) ? (string) $style_measure['style_no'] : '',
            'template_name'             => isset($style_measure['template_name']) ? (string) $style_measure['template_name'] : '',
            'template_code'             => isset($style_measure['template_code']) ? (string) $style_measure['template_code'] : '',
            'order_no'                  => isset($style_measure['order_no']) ? (string) $style_measure['order_no'] : '',
            'garment_type'              => isset($style_measure['garment_type']) ? (string) $style_measure['garment_type'] : '',
            'measurement_values'        => $measurement_values_display !== false ? $measurement_values_display : '',
            'measurement_size_group'    => isset($size_group_details['size_group_name']) ? (string) $size_group_details['size_group_name'] : '',
            'size_headers'              => array_values($size_headers),
            'grid_rows'                 => $this->get_check_measurement_grid_rows($measurement_rows, $reference_values, $size_headers),
        ];
    }

    private function normalize_check_measurement_rows_for_insert($posted_grid = [], $size_headers = [], $style_measure = [])
    {
        $insert_rows = [];

        if (!is_array($posted_grid) || !is_array($size_headers) || empty($style_measure)) {
            return $insert_rows;
        }

        $style_no = isset($style_measure['style_no']) ? trim((string) $style_measure['style_no']) : '';
        $garment_type = isset($style_measure['garment_type']) ? trim((string) $style_measure['garment_type']) : '';
        $template_code = isset($style_measure['template_code']) ? trim((string) $style_measure['template_code']) : '';
        $template_name = isset($style_measure['template_name']) ? trim((string) $style_measure['template_name']) : '';
        $created_at = date('Y-m-d H:i:s');

        foreach ($posted_grid as $grid_row) {
            if (!is_array($grid_row) || count($grid_row) === 0) {
                continue;
            }

            $garment = isset($grid_row[0]) ? trim((string) $grid_row[0]) : '';

            if ($garment === '') {
                continue;
            }

            foreach ($size_headers as $index => $size_header) {
                $size = trim((string) $size_header);
                $original_qty = isset($grid_row[($index * 3) + 1]) ? trim((string) $grid_row[($index * 3) + 1]) : '';
                $actual_qty = isset($grid_row[($index * 3) + 2]) ? trim((string) $grid_row[($index * 3) + 2]) : '';
                $diff_qty = isset($grid_row[($index * 3) + 3]) ? trim((string) $grid_row[($index * 3) + 3]) : '';

                if ($size === '' || ($actual_qty === '' && $diff_qty === '')) {
                    continue;
                }

                $insert_rows[] = [
                    'style_no'      => $style_no,
                    'garment'       => $garment,
                    'garment_type'  => $garment_type,
                    'template_code' => $template_code,
                    'template_name' => $template_name,
                    'size'          => $size,
                    'original_qty'  => $original_qty,
                    'actual_qty'    => $actual_qty,
                    'diff_qty'      => $diff_qty,
                    'created_at'    => $created_at,
                ];
            }
        }

        return $insert_rows;
    }

    private function format_check_measurement_code($number = 0)
    {
        $number = (int) $number;

        if ($number < 1) {
            $number = 1;
        }

        return 'M-' . str_pad((string) $number, 3, '0', STR_PAD_LEFT);
    }

    private function get_latest_check_measurement_code_number()
    {
        $table = db_prefix() . 'quality_checking_measurements';

        if (!$this->db->table_exists($table)) {
            return 0;
        }

        $row = $this->db->query(
            "SELECT `measurement_code`
            FROM `{$table}`
            WHERE `measurement_code` IS NOT NULL
                AND `measurement_code` != ''
                AND `measurement_code` LIKE 'M-%'
            ORDER BY CAST(SUBSTRING(`measurement_code`, 3) AS UNSIGNED) DESC
            LIMIT 1"
        )->row_array();

        if (!is_array($row) || !isset($row['measurement_code'])) {
            return 0;
        }

        return (int) preg_replace('/\D+/', '', (string) $row['measurement_code']);
    }

    private function get_next_check_measurement_code()
    {
        return $this->format_check_measurement_code($this->get_latest_check_measurement_code_number() + 1);
    }

    private function backfill_quality_check_measurement_codes()
    {
        $table = db_prefix() . 'quality_checking_measurements';

        if (!$this->db->table_exists($table) || !$this->db->field_exists('measurement_code', $table)) {
            return;
        }

        $legacy_groups = $this->db
            ->select('MIN(id) as first_id, created_at, style_no, template_code, template_name, garment_type', false)
            ->from($table)
            ->group_start()
                ->where('measurement_code IS NULL', null, false)
                ->or_where('measurement_code', '')
            ->group_end()
            ->group_by(['created_at', 'style_no', 'template_code', 'template_name', 'garment_type'])
            ->order_by('first_id', 'ASC')
            ->get()
            ->result_array();

        if (empty($legacy_groups)) {
            return;
        }

        $next_code_number = $this->get_latest_check_measurement_code_number() + 1;

        foreach ($legacy_groups as $legacy_group) {
            $measurement_code = $this->format_check_measurement_code($next_code_number++);

            $this->db->group_start()
                ->where('measurement_code IS NULL', null, false)
                ->or_where('measurement_code', '')
            ->group_end();
            $this->db->where('created_at', isset($legacy_group['created_at']) ? $legacy_group['created_at'] : null);
            $this->db->where('style_no', isset($legacy_group['style_no']) ? $legacy_group['style_no'] : null);
            $this->db->where('template_code', isset($legacy_group['template_code']) ? $legacy_group['template_code'] : null);
            $this->db->where('template_name', isset($legacy_group['template_name']) ? $legacy_group['template_name'] : null);
            $this->db->where('garment_type', isset($legacy_group['garment_type']) ? $legacy_group['garment_type'] : null);
            $this->db->update($table, [
                'measurement_code' => $measurement_code,
            ]);
        }
    }

    private function get_check_measurement_rows_by_code($measurement_code = '')
    {
        $measurement_code = trim((string) $measurement_code);

        if ($measurement_code === '') {
            return [];
        }

        $this->ensure_quality_checking_measurements_table();

        return $this->db
            ->where('measurement_code', $measurement_code)
            ->order_by('id', 'ASC')
            ->get(db_prefix() . 'quality_checking_measurements')
            ->result_array();
    }

    private function get_check_measurement_view_data($measurement_rows = [])
    {
        if (!is_array($measurement_rows) || empty($measurement_rows)) {
            return [];
        }

        $size_headers = [];
        $grid_rows = [];
        $grid_row_index = [];

        foreach ($measurement_rows as $measurement_row) {
            $garment = isset($measurement_row['garment']) ? trim((string) $measurement_row['garment']) : '';
            $size = isset($measurement_row['size']) ? trim((string) $measurement_row['size']) : '';

            if ($size !== '' && !in_array($size, $size_headers, true)) {
                $size_headers[] = $size;
            }

            if ($garment === '') {
                continue;
            }

            if (!isset($grid_row_index[$garment])) {
                $grid_row_index[$garment] = count($grid_rows);
                $grid_rows[] = [
                    'garment' => $garment,
                    'sizes'   => [],
                ];
            }

            $grid_rows[$grid_row_index[$garment]]['sizes'][$size] = [
                'original_qty' => isset($measurement_row['original_qty']) ? (string) $measurement_row['original_qty'] : '',
                'actual_qty'   => isset($measurement_row['actual_qty']) ? (string) $measurement_row['actual_qty'] : '',
                'diff_qty'     => isset($measurement_row['diff_qty']) ? (string) $measurement_row['diff_qty'] : '',
            ];
        }

        $first_row = $measurement_rows[0];

        return [
            'measurement_code' => isset($first_row['measurement_code']) ? (string) $first_row['measurement_code'] : '',
            'style_no'         => isset($first_row['style_no']) ? (string) $first_row['style_no'] : '',
            'template_name'    => isset($first_row['template_name']) ? (string) $first_row['template_name'] : '',
            'template_code'    => isset($first_row['template_code']) ? (string) $first_row['template_code'] : '',
            'garment_type'     => isset($first_row['garment_type']) ? (string) $first_row['garment_type'] : '',
            'created_at'       => isset($first_row['created_at']) ? (string) $first_row['created_at'] : '',
            'size_headers'     => $size_headers,
            'grid_rows'        => $grid_rows,
        ];
    }

    private function get_template_measurement_saved_values($template_measurement = [])
    {
        $template_code = isset($template_measurement['template_code'])
            ? trim((string) $template_measurement['template_code'])
            : '';

        $saved_values = $this->get_template_measurement_table_values($template_code);

        if (!empty($saved_values)) {
            return $saved_values;
        }

        if (!is_array($template_measurement) || !isset($template_measurement['measurement_values'])) {
            return [];
        }

        $saved_values = json_decode((string) $template_measurement['measurement_values'], true);

        return is_array($saved_values) ? $saved_values : [];
    }

    private function get_template_measurement_table_values($template_code = '')
    {
        $template_code = trim((string) $template_code);

        if ($template_code === '') {
            return [];
        }

        $this->ensure_quality_measurements_table();

        $rows = $this->db
            ->select('garment, size, size_value')
            ->from(db_prefix() . 'quality_measurements')
            ->where('template_code', $template_code)
            ->order_by('id', 'ASC')
            ->get()
            ->result_array();

        $saved_values = [];

        foreach ($rows as $row) {
            $garment = isset($row['garment']) ? trim((string) $row['garment']) : '';
            $size = isset($row['size']) ? trim((string) $row['size']) : '';

            if ($garment === '' || $size === '') {
                continue;
            }

            if (!isset($saved_values[$garment])) {
                $saved_values[$garment] = [];
            }

            $saved_values[$garment][$size] = isset($row['size_value'])
                ? trim((string) $row['size_value'])
                : '';
        }

        return $saved_values;
    }

    private function sync_template_measurement_table($template_measurement = [], $normalized_values = [])
    {
        $template_code = isset($template_measurement['template_code'])
            ? trim((string) $template_measurement['template_code'])
            : '';

        if ($template_code === '') {
            return;
        }

        $this->ensure_quality_measurements_table();

        $template_name = isset($template_measurement['template_name'])
            ? trim((string) $template_measurement['template_name'])
            : '';

        $this->db->where('template_code', $template_code);
        $this->db->delete(db_prefix() . 'quality_measurements');

        $insert_rows = [];

        foreach ($normalized_values as $garment => $size_values) {
            $garment = trim((string) $garment);

            if ($garment === '' || !is_array($size_values)) {
                continue;
            }

            foreach ($size_values as $size => $size_value) {
                $size = trim((string) $size);
                $size_value = trim((string) $size_value);

                if ($size === '' || $size_value === '') {
                    continue;
                }

                $insert_rows[] = [
                    'template_name' => $template_name,
                    'garment'       => $garment,
                    'size'          => $size,
                    'size_value'    => $size_value,
                    'template_code' => $template_code,
                ];
            }
        }

        if (!empty($insert_rows)) {
            $this->db->insert_batch(db_prefix() . 'quality_measurements', $insert_rows);
        }
    }

    private function get_template_measurement_page_data($template_measurement = [], $can_edit = false, $back_url = '', $heading = 'Measurement Entry')
    {
        $size_group = isset($template_measurement['size_group']) ? $template_measurement['size_group'] : '';
        $size_group_details = $this->get_style_measure_size_group($size_group);

        return [
            'title'                     => 'Measurement',
            'measurement_heading'       => $heading,
            'measurement_back_url'      => $back_url !== '' ? $back_url : admin_url('quality/template'),
            'measurement_save_url'      => admin_url('quality/save_template_measurement/' . $template_measurement['template_code']),
            'measurement_template_name' => $template_measurement['template_name'],
            'measurement_template_code' => $template_measurement['template_code'],
            'measurement_size_group'    => isset($size_group_details['size_group_name']) ? $size_group_details['size_group_name'] : '',
            'size_group_details'        => $size_group_details,
            'measurement_rows'          => $this->get_template_measurement_rows($template_measurement['template_code']),
            'saved_measurement_values'  => $this->get_template_measurement_saved_values($template_measurement),
            'can_edit_measurement'      => !empty($can_edit),
        ];
    }

    private function get_measurement_headers($size_group_details = [])
    {
        $size_headers = isset($size_group_details['sizes']) && is_array($size_group_details['sizes'])
            ? $size_group_details['sizes']
            : [];

        if (count($size_headers) === 0) {
            $size_headers = ['Measurement'];
        }

        return $size_headers;
    }

    private function normalize_measurement_grid($posted_grid = [], $size_headers = [])
    {
        $normalized_values = [];

        if (!is_array($posted_grid)) {
            return $normalized_values;
        }

        foreach ($posted_grid as $grid_row) {
            if (!is_array($grid_row) || count($grid_row) === 0) {
                continue;
            }

            $template_size = trim((string) $grid_row[0]);

            if ($template_size === '') {
                continue;
            }

            $normalized_values[$template_size] = [];

            foreach ($size_headers as $index => $size_header) {
                $normalized_values[$template_size][$size_header] = isset($grid_row[$index + 1])
                    ? trim((string) $grid_row[$index + 1])
                    : '';
            }
        }

        return $normalized_values;
    }

    private function get_template_code($template_code = 0)
    {
        return  $template_code;
    }

    private function get_template_rows_by_code($template_code = '')
    {
        $template_code = trim((string) $this->get_template_code($template_code));

        if ($template_code === '') {
            return [];
        }

        return $this->db
            ->where('template_code', $template_code)
            ->order_by('id', 'ASC')
            ->get(db_prefix() . 'qty_template')
            ->result_array();
    }

    public function template_view($template_code = '')
    {
        if (!has_permission('quality_template', '', 'view') && !is_admin()) {
            access_denied('template');
        }

        $this->ensure_qty_template_measurement_schema();
        $this->ensure_quality_measurements_table();

        $template_code = trim((string) $this->get_template_code($template_code));
        $template_measurement = $this->get_template_measurement_record($template_code);

        if (empty($template_measurement)) {
            blank_page('Template Not Found', 'danger');
        }

        $data = $this->get_template_measurement_page_data(
            $template_measurement,
            false,
            admin_url('quality/template'),
            'Measurement View'
        );
        $data['title'] = $template_measurement['template_name'];

        $this->load->view('quality/template/measurement', $data);
    }

    public function template_edit($template_code = '')
    {
        if (!has_permission('quality_template', '', 'edit') && !is_admin()) {
            access_denied('template');
        }

        $this->ensure_qty_template_measurement_schema();
        $this->ensure_quality_measurements_table();

        $template_code = trim((string) $this->get_template_code($template_code));
        $template_measurement = $this->get_template_measurement_record($template_code);

        if (empty($template_measurement)) {
            blank_page('Template Not Found', 'danger');
        }

        $data = $this->get_template_measurement_page_data(
            $template_measurement,
            true,
            admin_url('quality/template'),
            'Measurement Entry'
        );
        $data['title'] = $template_measurement['template_name'];
        $data['can_edit_template_name'] = true;
        $data['redirect_to_template_list'] = true;

        $this->load->view('quality/template/measurement', $data);
    }

    /**
     * delete control_point
     * @param  [type] $id
     * @control_point [type]
     */
public function delete_control_point($id)
    {
        if (!$id) {
            redirect(admin_url('quality/control_points'));
        }

        if(!has_permission('quality_control_point', '', 'delete')  &&  !is_admin()) {
            access_denied('quality_control_point');
        }
        $success = false;
        $message = '';

        $response = $this->quality_model->delete_control_point($id);
        if($response){
            $success = true;
            $message = _l('deleted', _l('quality_control_point'));
        }

        echo json_encode([
            'success' => $success,
            'message' => $message,
        ]);
    }

    /**
     * load control_point modal
     * @return [type]
     */
    public function load_control_point_modal()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        $data = [];
        $control_point_id = $this->input->post('control_point_id');
        $data['title'] = _l('quality_add_control_point');
        $data['devices'] = [];


        if(is_numeric($control_point_id) && $control_point_id != 0){
            $data['control_point'] = $this->quality_model->get_control_point($control_point_id);
            $data['title'] = _l('quality_edit_control_point');
            $data['control_point_attachments'] = $this->quality_model->get_attachment_file($control_point_id, 'q_control_point');
             $data['list_work_orders'] = $this->quality_model->get_operation_by_product($data['control_point']->item_id);

        }
        $this->load->model('invoice_items_model');
        $data['staffs']             = $this->staff_model->get('', 'active = 1');
        $data['teams'] = $this->quality_model->get_quality_team(false, true);
        $data['quality_interval_types'] = quality_interval_types();
        $data['quality_control_pers'] = quality_control_pers();
        $data['quality_operations'] = quality_operations();
        $data['quality_control_frequency'] = quality_control_frequency();
        $data['quality_control_type'] = quality_control_type();
        $data['quality_type_of_unit_of_measurements'] = quality_type_of_unit_of_measurement();
        $data['items'] = $this->invoice_items_model->get();
        $data['failure_locations'] = [];
        if(quality_get_status_modules('warehouse')){
            $this->load->model('warehouse/warehouse_model');
            $data['failure_locations'] = $this->warehouse_model->get_warehouse();
        }

        $this->load->view('control_points/add_modal', $data);
    }

    /**
     * control_point
     * @return [type]
     */
    public function add_edit_control_point($id ='')
    {
        $message = '';
        $success = false;
        if ($this->input->post()) {
            $data = $this->input->post();
            $data['instructions'] = $this->input->post('instructions', false);
            $data['note'] = $this->input->post('note', false);

            if (is_numeric($id) && $id != 0) {
                if(isset($data['id'])){
                    unset($data['id']);
                }

                $response = $this->quality_model->update_control_point($data, $id);
                if ($response == true) {
                    $success = true;
                    $message = _l('updated_successfully', _l('quality_control_point'));
                }
                echo json_encode([
                    'success' => $success,
                    'message' => $message,
                    'control_point_id' => $id,
                    'url' => admin_url('quality/control_points'),
                ]);die;
            } else {
                $response = $this->quality_model->add_control_point($data);
                if ($response == true) {
                    $success = true;
                    $message = _l('added_successfully', _l('quality_control_point'));
                }
                echo json_encode([
                    'success' => $success,
                    'message' => $message,
                    'control_point_id' => $response,
                    'url' => admin_url('quality/control_points'),

                ]);die;
            }
        }

    }

    /**
     * add control_point attachment
     * @param [type] $id
     */
    public function add_control_point_attachment($id)
    {
        quality_handle_control_point_attachments($id);
        $url = admin_url('quality/control_points');
        echo json_encode([
            'url' => $url,
            'id' => $id,
        ]);
    }

    /**
     * delete quality attachment
     * @param  [type]  $attachment_id
     * @param  boolean $folder_name
     * @return [type]
     */
    public function delete_quality_attachment($attachment_id, $folder_name = false)
    {
        if (!has_permission('quality_control_point', '', 'delete') && !has_permission('quality_check', '', 'delete') && !has_permission('quality_alert', '', 'delete') && !has_permission('quality_failure_location', '', 'delete') && !is_admin()) {
            access_denied('quality_quality_label');
        }
        $_folder_name = CONTROL_POINT_FOLDER;

        if($folder_name == 'CONTROL_POINT_FOLDER'){
            $_folder_name = CONTROL_POINT_FOLDER;
        }elseif($folder_name == 'QUALITY_CHECK_FOLDER'){
            $_folder_name = QUALITY_CHECK_FOLDER;
        }elseif($folder_name == 'QUALITY_ALERT_FOLDER'){
            $_folder_name = QUALITY_ALERT_FOLDER;
        }

        echo json_encode([
            'success' => $this->quality_model->delete_quality_file($attachment_id, $_folder_name),
        ]);
    }

    /**
     * get operation
     * @param  integer $item_id
     * @return [type]
     */
    public function get_operation($item_id = 0)
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        $component_arr=[];
        $product_option_html = '<option value="">---</option>';

        $operations = $this->quality_model->get_operation_by_product($item_id);
        if($operations){
            foreach ($operations as $key => $related_value) {
                $selected='';

                $product_option_html .= '<option value="'.$related_value['id'].'" ' .$selected.'>'.$related_value['operation'].'</option>';
            }
        }

        echo json_encode([
            'product_option_html' => $product_option_html,
        ]);
    }

    /**
     * get work order
     * @param  integer $item_id
     * @return [type]
     */
    public function get_work_order($item_id = 0)
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        $component_arr=[];
        $product_option_html = '<option value="">---</option>';

        $operations = $this->quality_model->get_work_order_by_product($item_id);
        if($operations){
            foreach ($operations as $key => $related_value) {
                $selected='';

                $product_option_html .= '<option value="'.$related_value['id'].'" ' .$selected.'>'.$related_value['operation'].'</option>';
            }
        }

        echo json_encode([
            'product_option_html' => $product_option_html,
        ]);
    }

    /**
     * control point detail
     * @param  string $id
     * @return [type]
     */
    public function control_point_detail($id = '')
    {
        
        if (!has_permission('quality_control_point', '', 'view') && !has_permission('quality_control_point', '', 'view_own') && !has_permission('quality_control_point', '', 'edit') && !is_admin() && !has_permission('quality_control_point', '', 'create')) {
            access_denied('quality_control_point');
        }
        if(!is_numeric($id) || $id == ''){
            blank_page('Control point Not Found', 'danger');
        }

        $data = [];
        $data['id'] = $id;
        $data['control_point'] = $this->quality_model->get_control_point($id);
        $data['control_point_attachments'] = $this->quality_model->get_attachment_file($id, 'q_control_point');
        $data['total_quality_check'] = count($this->quality_model->get_quality_check(false, ['control_point_id' => $id]));

        $this->load->view('control_points/control_point_detail', $data);
    }

    /**
     * note pdf file
     * @param  [type] $id
     * @param  [type] $rel_id
     * @return [type]
     */
    public function preview_file($id, $rel_id)
    {
        $data['discussion_user_profile_image_url'] = staff_profile_image_url(get_staff_user_id());
        $data['current_user_is_admin'] = is_admin();
        $data['file'] = $this->misc_model->get_file($id, $rel_id);
        if (!$data['file']) {
            header('HTTP/1.0 404 Not Found');
            die;
        }

        $upload_path = CONTROL_POINT_FOLDER;
        $upload_folder = 'control_points';

        if($data['file']->rel_type == 'q_control_point'){
            $upload_path = CONTROL_POINT_FOLDER;
            $upload_folder = 'control_points';
        }elseif($data['file']->rel_type == 'q_check'){
            $upload_path = QUALITY_CHECK_FOLDER;
            $upload_folder = 'quality_checks';
        }elseif($data['file']->rel_type == 'q_check_detail'){
            $upload_path = QUALITY_CHECK_DETAIL_FOLDER;
            $upload_folder = 'quality_check_details';
        }elseif($data['file']->rel_type == 'q_alert'){
            $upload_path = QUALITY_ALERT_FOLDER;
            $upload_folder = 'quality_alerts';
        }


        $data['upload_path'] = $upload_path;
        $data['upload_folder'] = $upload_folder;

        $this->load->view('utilities/preview_pdf_file', $data);
    }


    /**
     * quality_checks
     * @quality_check [type]
     */
    public function quality_checks()
    {
        
        if (!has_permission('quality_check', '', 'view') && !has_permission('quality_check', '', 'view_own')) {
            access_denied('quality_check');
        }

        $this->load->model('invoice_items_model');
        if($this->input->get('team_id')){
            $data['team_id'] = $this->input->get('team_id');
        }else{
            $data['team_id'] = '';
        }
        if($this->input->get('control_point_id')){
            $data['control_point_id'] = $this->input->get('control_point_id');
        }else{
            $data['control_point_id'] = '';
        }

        $data['title'] = _l('quality_check');
        $data['quality_control_frequency'] = quality_control_frequency();
        $data['quality_control_type'] = quality_control_type();
        $data['items'] = $this->invoice_items_model->get();
        $data['quality_check_status'] = quality_check();
        $data['teams'] = $this->quality_model->get_quality_team(false, true);
        $data['control_points'] = $this->quality_model->get_control_point(false);
        $required_inventory = quality_required_inventory_module();
        //required inventory
        if($required_inventory['inventory'] == false){
            $this->load->view('quality/settings/required_inventory_module');
        }else{
            $this->load->view('quality_checks/manage', $data);
        }
    }

    /**
     * quality_check table
     * @quality_check [type]
     */
    public function quality_check_table()
    {
        $this->app->get_table_data(module_views_path('quality', 'quality_checks/table'));
    }

    /**
     * delete quality_check
     * @param  [type] $id
     * @quality_check [type]
     */
public function delete_quality_check($id)
    {
        if (!$id) {
            redirect(admin_url('quality/quality_checks'));
        }

        if(!has_permission('quality_check', '', 'delete')  &&  !is_admin()) {
            access_denied('quality_check');
        }
        $success = false;
        $message = '';

        $response = $this->quality_model->delete_quality_check($id);
        if($response){
            $success = true;
            $message = _l('deleted', _l('quality_check'));
        }

        echo json_encode([
            'success' => $success,
            'message' => $message,
        ]);
    }

    /**
     * load quality_check modal
     * @return [type]
     */
    public function load_quality_check_modal()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        $data = [];
        $quality_check_id = $this->input->post('quality_check_id');
        $data['title'] = _l('quality_add_quality_check');
        $data['devices'] = [];
        $data['work_orders'] = [];
        $data['goods_receipts'] = [];
        $data['goods_deliverys'] = [];
        $data['internal_deliverys'] = [];

        if(is_numeric($quality_check_id) && $quality_check_id != 0){
            $data['quality_check'] = $this->quality_model->get_quality_check($quality_check_id);
            $data['title'] = _l('quality_edit_quality_check');
            $data['quality_check_attachments'] = $this->quality_model->get_attachment_file($quality_check_id, 'q_check');

            if($data['quality_check']->operation == 'manufacturing'){
                $data['work_orders'] = $this->quality_model->get_work_order_by_product($data['quality_check']->item_id);
            }else if($data['quality_check']->operation == 'receipts'){
                $data['goods_receipts'] = $this->quality_model->quality_get_inventory_receipt($data['quality_check']->item_id);
            }else if($data['quality_check']->operation == 'delivery_orders'){
                $data['goods_deliverys'] = $this->quality_model->quality_get_inventory_delivery($data['quality_check']->item_id);
            }else if($data['quality_check']->operation == 'internal_transfers'){
                $data['internal_deliverys'] = $this->quality_model->quality_get_inventory_internal_delivery($data['quality_check']->item_id);
            }

        }
        $this->load->model('invoice_items_model');
        $data['staffs']             = $this->staff_model->get('', 'active = 1');
        $data['teams'] = $this->quality_model->get_quality_team(false, true);
        $data['quality_interval_types'] = quality_interval_types();
        $data['quality_control_pers'] = quality_control_pers();
        $data['quality_operations'] = quality_operations();
        $data['quality_control_type'] = quality_control_type();
        $data['quality_type_of_unit_of_measurements'] = quality_type_of_unit_of_measurement();
        $data['items'] = $this->invoice_items_model->get();
        $data['control_points'] = $this->quality_model->get_control_point(false);
        $data['failure_locations'] = [];
        if(quality_get_status_modules('warehouse')){
            $this->load->model('warehouse/warehouse_model');
            $data['failure_locations'] = $this->warehouse_model->get_warehouse();
        }

        $this->load->view('quality_checks/add_modal', $data);
    }

    /**
     * quality_check
     * @return [type]
     */
    public function add_edit_quality_check($id ='')
    {
        $message = '';
        $success = false;
        if ($this->input->post()) {
            $data = $this->input->post();
            $data['instructions'] = $this->input->post('instructions', false);
            $data['note'] = $this->input->post('note', false);

            if (is_numeric($id) && $id != 0) {
                if(isset($data['id'])){
                    unset($data['id']);
                }

                $response = $this->quality_model->update_quality_check($data, $id);
                if ($response == true) {
                    $success = true;
                    $message = _l('updated_successfully', _l('quality_check'));
                }
                echo json_encode([
                    'success' => $success,
                    'message' => $message,
                    'quality_check_id' => $id,
                    'url' => admin_url('quality/quality_checks'),
                ]);die;
            } else {
                $response = $this->quality_model->add_quality_check($data);
                if ($response == true) {
                    $success = true;
                    $message = _l('added_successfully', _l('quality_check'));
                }
                echo json_encode([
                    'success' => $success,
                    'message' => $message,
                    'quality_check_id' => $response,
                    'url' => admin_url('quality/quality_checks'),

                ]);die;
            }
        }

    }

    /**
     * add quality_check attachment
     * @param [type] $id
     */
    public function add_quality_check_attachment($id)
    {
        quality_handle_quality_check_attachments($id);
        $url = admin_url('quality/quality_checks');
        echo json_encode([
            'url' => $url,
            'id' => $id,
        ]);
    }

    /**
     * control point detail
     * @param  string $id
     * @return [type]
     */
    public function quality_check_detail($id = '', $hash = '')
    {
         
        if(!is_numeric($id) || $id == ''){
            blank_page('Quality check Not Found', 'danger');
        }

        $is_staff_approval = false;
        $quality_check = $this->quality_model->get_quality_check(false, ['hash' => $hash]);
        if(count($quality_check) > 0){
            $is_staff_approval = true;
        }
        $data = [];
        $data['quality_check'] = $this->quality_model->get_quality_check($id);
        if($data['quality_check']){
            $quality_team = get_quality_team_name($data['quality_check']->team_id, false);
            if($quality_team->team_member == get_staff_user_id()){
                $is_staff_approval = true;
            }
        }

        if (!has_permission('quality_check', '', 'view') && !has_permission('quality_check', '', 'view_own') && !has_permission('quality_check', '', 'edit') && !is_admin() && !has_permission('quality_check', '', 'create') && $is_staff_approval) {
            access_denied('quality_check');
        }

        $data['id'] = $id;
        $data['quality_check_attachments'] = $this->quality_model->get_attachment_file($id, 'q_check');
        $data['total_quality_check'] = 0;

        $this->load->view('quality_checks/quality_check_detail', $data);
    }

    /**
     * quality check status mark as
     * @param  [type] $status
     * @param  [type] $id
     * @param  string $type
     * @return [type]
     */
    public function quality_check_status_mark_as($status, $id, $type = '')
    {
        $success = $this->quality_model->quality_check_status_mark_as($status, $id, $type);
        $message = '';

        if ($success) {
            $message = _l('quality_change_status_successfully');
        }
        echo json_encode([
            'success'  => $success,
            'message'  => $message
        ]);die;
    }

    /**
     * get inventory receipt
     * @param  integer $item_id
     * @return [type]
     */
    public function get_inventory_receipt($item_id = 0)
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        $component_arr=[];
        $inventory_receipt_option_html = '<option value="">---</option>';

        if(quality_get_status_modules('warehouse')){
            $goods_receipts = $this->quality_model->quality_get_inventory_receipt($item_id);

            if(count($goods_receipts) > 0){
                foreach ($goods_receipts as $key => $related_value) {
                    $selected='';

                    $inventory_receipt_option_html .= '<option value="'.$related_value['id'].'" ' .$selected.' data-subtext="'.$related_value['description'].'">'.$related_value['goods_receipt_code'].'</option>';
                }
            }
        }

        echo json_encode([
            'inventory_receipt_option_html' => $inventory_receipt_option_html,
        ]);
    }

    /**
     * get inventory delivery
     * @param  integer $item_id
     * @return [type]
     */
    public function get_inventory_delivery($item_id = 0)
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        $component_arr=[];
        $inventory_delivery_option_html = '<option value="">---</option>';

        if(quality_get_status_modules('warehouse')){
            $goods_deliverys = $this->quality_model->quality_get_inventory_delivery($item_id);

            if(count($goods_deliverys) > 0){
                foreach ($goods_deliverys as $key => $related_value) {
                    $selected='';

                    $inventory_delivery_option_html .= '<option value="'.$related_value['id'].'" ' .$selected.' data-subtext="'.$related_value['description'].'">'.$related_value['goods_delivery_code'].'</option>';
                }
            }
        }

        echo json_encode([
            'inventory_delivery_option_html' => $inventory_delivery_option_html,
        ]);
    }

    /**
     * get inventory internal delivery
     * @param  integer $item_id
     * @return [type]
     */
    public function get_inventory_internal_delivery($item_id = 0)
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        $component_arr=[];
        $inventory_internal_delivery_option_html = '<option value="">---</option>';
        if(quality_get_status_modules('warehouse')){
            $internal_delivery_notes = $this->quality_model->quality_get_inventory_internal_delivery($item_id);

            if(count($internal_delivery_notes) > 0){
                foreach ($internal_delivery_notes as $key => $related_value) {
                    $selected='';

                    $inventory_internal_delivery_option_html .= '<option value="'.$related_value['id'].'" ' .$selected.' data-subtext="'.$related_value['description'].'">'.$related_value['internal_delivery_code'].'</option>';
                }
            }
        }

        echo json_encode([
            'inventory_internal_delivery_option_html' => $inventory_internal_delivery_option_html,
        ]);
    }

    /**
     * get quality control point
     * @param  string $control_point_id
     * @return [type]
     */
    public function get_quality_control_point($control_point_id='')
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        $status = false;
        $control_point = '';
        if( is_numeric($control_point_id) && $control_point_id > 0 ){
            $control_point = $this->quality_model->get_control_point($control_point_id);
            if($control_point){
                $status = true;
            }
        }

        echo json_encode([
            'status' => $status,
            'control_point' => $control_point,
        ]);

    }

    /**
     * detailed checklist table
     * @return [type]
     */
    public function detailed_checklist_table()
    {
        $this->app->get_table_data(module_views_path('quality', 'quality_checks/detailed_checklist_table'));
    }

    /**
     * quality check detail status mark as
     * @param  [type] $status
     * @param  [type] $id
     * @param  string $type
     * @return [type]
     */
    public function quality_check_detail_status_mark_as($status, $id, $type = '')
    {
        $success = $this->quality_model->quality_check_detail_status_mark_as($status, $id, $type);
        $message = '';

        if ($success) {
            $message = _l('quality_change_status_successfully');
        }
        echo json_encode([
            'success'  => $success,
            'message'  => $message
        ]);die;
    }

    /**
     * load quality check detail modal
     * @return [type]
     */
    public function load_quality_check_detail_modal()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        $data = [];
        $quality_check_detail_id = $this->input->post('quality_check_detail_id');
        $quality_check_id = $this->input->post('quality_check_id');
        $data['title'] = _l('quality_check');
        $data['devices'] = [];
        $data['work_orders'] = [];
        $data['goods_receipts'] = [];
        $data['goods_deliverys'] = [];
        $data['internal_deliverys'] = [];

        $data['quality_check_detail_attachments'] = $this->quality_model->get_attachment_file($quality_check_detail_id, 'q_check_detail');

        $data['quality_control_type'] = quality_control_type();
        $data['quality_type_of_unit_of_measurements'] = quality_type_of_unit_of_measurement();
        $data['quality_check_detail'] = $this->quality_model->get_quality_check_detail($quality_check_detail_id);
        $data['quality_check'] = $this->quality_model->get_quality_check($quality_check_id);

        $this->load->view('quality_checks/quality_check_item_modal', $data);
    }

    /**
     * add edit quality check detail
     */
    public function add_edit_quality_check_detail()
    {
        $message = '';
        $success = false;
        if ($this->input->post()) {
            $data = $this->input->post();
            $data['instructions'] = $this->input->post('instructions', false);
            $data['note'] = $this->input->post('note', false);
            $id = $this->input->post('id');

            if (is_numeric($id) && $id != 0) {
                if(isset($data['id'])){
                    unset($data['id']);
                }

                $response = $this->quality_model->update_quality_check_detail($data, $id);
                if ($response == true) {
                    $success = true;
                    $message = _l('updated_successfully', _l('quality_check'));
                }
                // check all check detail done
                $checklists_processed = true;
                $quality_check_detail = $this->quality_model->get_quality_check_detail($id);
                if($quality_check_detail){
                    $get_quality_check_detail = $this->quality_model->get_quality_check_detail(false, $quality_check_detail->quality_check_id, 'status != "failed" AND status != "passed"');
                    if(count($get_quality_check_detail) > 0){
                        $checklists_processed = false;
                    }
                }

                echo json_encode([
                    'success' => $success,
                    'message' => $message,
                    'quality_check_detail_id' => $id,
                    'url' => admin_url('quality/quality_checks'),
                    'checklists_processed' => $checklists_processed,
                ]);die;
            }
        }

    }

    /**
     * add quality check detail attachment
     * @param [type] $id
     */
    public function add_quality_check_detail_attachment($id)
    {
        quality_handle_quality_check_detail_attachments($id);
        $url = admin_url('quality/quality_checks');
        echo json_encode([
            'url' => $url,
            'id' => $id,
        ]);
    }

    /**
     * change quality control status
     * @param  [type] $id
     * @param  [type] $status
     * @return [type]
     */
    public function change_quality_control_status($id, $status) {
        if (has_permission('quality_control_point', '', 'edit')) {
            if ($this->input->is_ajax_request()) {
                $this->quality_model->change_quality_control_status($id, (int)$status);
            }
        }
    }

    /**
     * quality_alerts
     * @quality_alert [type]
     */
    public function quality_alerts()
    {
        
        if (!has_permission('quality_alert', '', 'view') && !has_permission('quality_alert', '', 'view_own')) {
            access_denied('quality_alert');
        }

        $this->load->model('invoice_items_model');
        $data['title'] = _l('quality_alert');
        $data['quality_control_frequency'] = quality_control_frequency();
        $data['quality_control_type'] = quality_control_type();
        $data['items'] = $this->invoice_items_model->get();
        $data['quality_alert_status'] = quality_alert_status();
        if($this->input->get('team_id')){
            $data['team_id'] = $this->input->get('team_id');
        }else{
            $data['team_id'] = '';
        }
        $data['teams'] = $this->quality_model->get_quality_team(false, true);
        $required_inventory = quality_required_inventory_module();
        //required inventory
        if($required_inventory['inventory'] == false){
            $this->load->view('quality/settings/required_inventory_module');
        }else{
            $this->load->view('quality_alerts/manage', $data);
        }
    }

    /**
     * quality_alert table
     * @quality_alert [type]
     */
    public function quality_alert_table()
    {
        $this->app->get_table_data(module_views_path('quality', 'quality_alerts/table'));
    }

    /**
     * delete quality_alert
     * @param  [type] $id
     * @quality_alert [type]
     */

    public function delete_quality_alert($id)
    {
        if (!$id) {
            redirect(admin_url('quality/quality_alerts'));
        }

        if(!has_permission('quality_alert', '', 'delete')  &&  !is_admin()) {
            access_denied('quality_alert');
        }
        $success = false;
        $message = '';

        $response = $this->quality_model->delete_quality_alert($id);
        if($response){
            $success = true;
            $message = _l('deleted', _l('quality_alert'));
        }

        echo json_encode([
            'success' => $success,
            'message' => $message,
        ]);
    }

    /**
     * load quality_alert modal
     * @return [type]
     */
    public function load_quality_alert_modal()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        $data = [];
        $quality_alert_id = $this->input->post('quality_alert_id');
        $quality_check_id = $this->input->post('quality_check_id');
        $data['title'] = _l('quality_add_quality_alert');
        $data['devices'] = [];
        $data['work_orders'] = [];
        $data['goods_receipts'] = [];
        $data['goods_deliverys'] = [];
        $data['internal_deliverys'] = [];

        if(is_numeric($quality_alert_id) && $quality_alert_id != 0){
            $data['quality_alert'] = $this->quality_model->get_quality_alert($quality_alert_id);
            $data['title'] = _l('quality_edit_quality_alert');
            $data['quality_alert_attachments'] = $this->quality_model->get_attachment_file($quality_alert_id, 'q_alert');

            if($data['quality_alert']->operation == 'manufacturing'){
                $data['work_orders'] = $this->quality_model->get_work_order_by_product($data['quality_alert']->item_id);
            }else if($data['quality_alert']->operation == 'receipts'){
                $data['goods_receipts'] = $this->quality_model->quality_get_inventory_receipt($data['quality_alert']->item_id);
            }else if($data['quality_alert']->operation == 'delivery_orders'){
                $data['goods_deliverys'] = $this->quality_model->quality_get_inventory_delivery($data['quality_alert']->item_id);
            }else if($data['quality_alert']->operation == 'internal_transfers'){
                $data['internal_deliverys'] = $this->quality_model->quality_get_inventory_internal_delivery($data['quality_alert']->item_id);
            }

        }else{
            if(!is_null($quality_check_id)){
            // create alert from quality check
                $data['quality_alert'] = $this->quality_model->get_quality_check($quality_check_id);
                $data['quality_alert']->quality_check_id = $quality_check_id;
                $data['quality_alert']->prefix = get_option('quality_alert_prefix');
                $data['quality_alert']->number = get_option('quality_alert_number');
                $data['quality_alert']->id = 0;
                $data['quality_alert']->work_center_id = null;
                $data['quality_alert']->root_cause = null;
                $data['quality_alert']->priority = null;
                $data['quality_alert']->description = null;
                $data['quality_alert']->corrective_actions = null;
                $data['quality_alert']->preventive_actions = null;
                $data['quality_alert']->status = null;
                $data['quality_alert']->responsible_id = null;

                if($data['quality_alert']->operation == 'manufacturing'){
                    $data['work_orders'] = $this->quality_model->get_work_order_by_product($data['quality_alert']->item_id);
                }else if($data['quality_alert']->operation == 'receipts'){
                    $data['goods_receipts'] = $this->quality_model->quality_get_inventory_receipt($data['quality_alert']->item_id);
                }else if($data['quality_alert']->operation == 'delivery_orders'){
                    $data['goods_deliverys'] = $this->quality_model->quality_get_inventory_delivery($data['quality_alert']->item_id);
                }else if($data['quality_alert']->operation == 'internal_transfers'){
                    $data['internal_deliverys'] = $this->quality_model->quality_get_inventory_internal_delivery($data['quality_alert']->item_id);
                }
            }
        }

        $this->load->model('invoice_items_model');
        $data['work_centers'] = [];
        $data['staffs']             = $this->staff_model->get('', 'active = 1');
        $data['teams'] = $this->quality_model->get_quality_team(false, true);
        $data['quality_operations'] = quality_operations();
        $data['root_causes'] = quality_alert_root_cause();
        $data['prioritys'] = quality_alert_priority();
        $data['items'] = $this->invoice_items_model->get();
        $data['quality_checks'] = $this->quality_model->get_quality_check_with_code();

        if(quality_get_status_modules('manufacturing')){
            $this->load->model('manufacturing/manufacturing_model');
            $data['work_centers'] = $this->manufacturing_model->get_work_centers();
        }

        $this->load->view('quality_alerts/add_modal', $data);
    }

    /**
     * quality_alert
     * @return [type]
     */
    public function add_edit_quality_alert($id ='')
    {
        $message = '';
        $success = false;
        if ($this->input->post()) {
            $data = $this->input->post();
            $data['description'] = $this->input->post('description', false);
            $data['corrective_actions'] = $this->input->post('corrective_actions', false);
            $data['preventive_actions'] = $this->input->post('preventive_actions', false);

            if (is_numeric($id) && $id != 0) {
                if(isset($data['id'])){
                    unset($data['id']);
                }

                $response = $this->quality_model->update_quality_alert($data, $id);
                if ($response == true) {
                    $success = true;
                    $message = _l('updated_successfully', _l('quality_alert'));
                }
                echo json_encode([
                    'success' => $success,
                    'message' => $message,
                    'quality_alert_id' => $id,
                    'url' => admin_url('quality/quality_alerts'),
                ]);die;
            } else {
                $response = $this->quality_model->add_quality_alert($data);
                if ($response == true) {
                    $success = true;
                    $message = _l('added_successfully', _l('quality_alert'));
                }
                echo json_encode([
                    'success' => $success,
                    'message' => $message,
                    'quality_alert_id' => $response,
                    'url' => admin_url('quality/quality_alerts'),

                ]);die;
            }
        }

    }

    /**
     * add quality_alert attachment
     * @param [type] $id
     */
    public function add_quality_alert_attachment($id)
    {
        quality_handle_quality_alert_attachments($id);
        $url = admin_url('quality/quality_alerts');
        echo json_encode([
            'url' => $url,
            'id' => $id,
        ]);
    }

    /**
     * control point detail
     * @param  string $id
     * @return [type]
     */
    public function quality_alert_detail($id = '', $hash = '')
    {
        
        if(!is_numeric($id) || $id == ''){
            blank_page('Control point Not Found', 'danger');
        }

        $is_staff_approval = false;
        $get_staff_user_id = get_staff_user_id();
        $quality_check = $this->quality_model->get_quality_check(false, ['hash' => $hash]);
        if(count($quality_check) > 0){
            $is_staff_approval = true;
        }

        $data = [];
        $data['quality_alert'] = $this->quality_model->get_quality_alert($id);
        if($data['quality_alert']){
            $quality_team = get_quality_team_name($data['quality_alert']->team_id, false);
            if($quality_team->team_member == $get_staff_user_id){
                $is_staff_approval = true;
            }
            if($data['quality_alert']->responsible_id == $get_staff_user_id){
                $is_staff_approval = true;
            }
        }

        if (!has_permission('quality_alert', '', 'view') && !has_permission('quality_alert', '', 'view_own') && !has_permission('quality_alert', '', 'edit') && !is_admin() && !has_permission('quality_alert', '', 'create') && !$is_staff_approval) {
            access_denied('quality_alert');
        }
        $data['id'] = $id;
        $data['quality_alert_attachments'] = $this->quality_model->get_attachment_file($id, 'q_alert');
        $data['total_quality_alert'] = 0;

        $this->load->view('quality_alerts/quality_alert_detail', $data);
    }

    /**
     * quality check status mark as
     * @param  [type] $status
     * @param  [type] $id
     * @param  string $type
     * @return [type]
     */
    public function quality_alert_status_mark_as($status, $id, $type = '')
    {
        $success = $this->quality_model->quality_alert_status_mark_as($status, $id, $type);
        $message = '';

        if ($success) {
            $message = _l('quality_change_status_successfully');
        }
        echo json_encode([
            'success'  => $success,
            'message'  => $message
        ]);die;
    }

    /**
     * quality alert priority mark as
     * @param  [type] $status
     * @param  [type] $id
     * @param  string $type
     * @return [type]
     */
    public function quality_alert_priority_mark_as($status, $id, $type = '')
    {
        $success = $this->quality_model->quality_alert_priority_mark_as($status, $id, $type);
        $message = '';

        if ($success) {
            $message = _l('quality_change_priority_successfully');
        }
        echo json_encode([
            'success'  => $success,
            'message'  => $message
        ]);die;
    }

    /**
     * quality alert root cause mark as
     * @param  [type] $status
     * @param  [type] $id
     * @param  string $type
     * @return [type]
     */
    public function quality_alert_root_cause_mark_as($status, $id, $type = '')
    {
        $success = $this->quality_model->quality_alert_root_cause_mark_as($status, $id, $type);
        $message = '';

        if ($success) {
            $message = _l('quality_change_status_successfully');
        }
        echo json_encode([
            'success'  => $success,
            'message'  => $message
        ]);die;
    }

    /**
     * get quality check
     * @param  string $check_id
     * @return [type]
     */
    public function get_quality_check($check_id='')
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        $status = false;
        $quality_check = '';
        if( is_numeric($check_id) && $check_id > 0 ){
            $quality_check = $this->quality_model->get_quality_check($check_id);
            if($quality_check){
                $status = true;
            }
        }

        echo json_encode([
            'status' => $status,
            'quality_check' => $quality_check,
        ]);

    }

    /**
     * load products to location modal
     * @return [type]
     */
    public function load_products_to_location_modal()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
        $data = [];
        $item_failed = [];
        $quality_check_id = $this->input->post('quality_check_id');
        $data['title'] = _l('quality_check');
        $data['quality_check'] = $this->quality_model->get_quality_check($quality_check_id);
        if($data['quality_check']->details){
            foreach ($data['quality_check']->details as $key => $value) {
                if($value['status'] == 'failed'){
                    $item_failed[] = $value['check_item_id'];
                }
            }
        }

        $products = [];
        if($data['quality_check']->operation == 'receipts'){
            if(quality_get_status_modules('warehouse')){
                $this->load->model('warehouse/warehouse_model');
                $goods_receipt_details = $this->warehouse_model->get_goods_receipt_detail($data['quality_check']->goods_receipt_id);
                foreach ($goods_receipt_details as $key => $value) {
                    if(!in_array($value['commodity_code'], $item_failed)){
                        continue;
                    }
                    $products[] = [
                        'commodity_code' => $value['commodity_code'],
                        'warehouse_id' => $value['warehouse_id'],
                        'unit_id' => $value['unit_id'],
                        'quantities' => $value['quantities'],
                        'unit_price' => $value['unit_price'],
                        'commodity_name' => $value['commodity_name'],
                        'serial_number' => $value['serial_number'],
                        'expiry_date' => $value['expiry_date'],
                        'lot_number' => $value['lot_number'],
                    ];
                }
            }
        }elseif($data['quality_check']->operation == 'internal_transfers'){
            if(quality_get_status_modules('warehouse')){
                $this->load->model('warehouse/warehouse_model');
                $goods_internal_details = $this->warehouse_model->get_internal_delivery_detail($data['quality_check']->internal_delivery_id);
                foreach ($goods_internal_details as $key => $value) {
                    if(!in_array($value['commodity_code'], $item_failed)){
                        continue;
                    }
                    $products[] = [
                        'commodity_code' => $value['commodity_code'],
                        'warehouse_id' => $value['to_stock_name'],
                        'unit_id' => $value['unit_id'],
                        'quantities' => $value['quantities'],
                        'unit_price' => $value['unit_price'],
                        'commodity_name' => $value['commodity_name'],
                        'serial_number' => $value['serial_number'],
                        'expiry_date' => null,
                        'lot_number' => null,
                    ];
                }
            }
        }elseif($data['quality_check']->operation == 'delivery_orders'){
            if(quality_get_status_modules('warehouse')){
                $this->load->model('warehouse/warehouse_model');
                $goods_delivery_details = $this->warehouse_model->get_goods_delivery_detail($data['quality_check']->goods_delivery_id);
                foreach ($goods_delivery_details as $key => $value) {
                    if(!in_array($value['commodity_code'], $item_failed)){
                        continue;
                    }
                    $products[] = [
                        'commodity_code' => $value['commodity_code'],
                        'warehouse_id' => $value['warehouse_id'],
                        'unit_id' => $value['unit_id'],
                        'quantities' => $value['quantities'],
                        'unit_price' => $value['unit_price'],
                        'commodity_name' => $value['commodity_name'],
                        'serial_number' => $value['serial_number'],
                        'expiry_date' => $value['expiry_date'],
                        'lot_number' => $value['lot_number'],
                    ];
                }
            }
        }
        $data['products'] = $products;
        $data['quality_check_id'] = $quality_check_id;

        $faulty_goods_warehouse = [];
        $failure_location_ids = [];
        if($data['quality_check']->failure_location_ids){
            $failure_location_ids = explode(',', $data['quality_check']->failure_location_ids ?? '');
        }
        foreach ($failure_location_ids as $key => $value) {
            if(quality_get_status_modules('warehouse')){
                $faulty_goods_warehouse[] = [
                    'id' => $value,
                    'name' => get_warehouse_name($value, true),
                ];
            }else{

                $faulty_goods_warehouse[] = [
                    'id' => $value,
                    'name' => $value,
                ];
            }
        }

        $data['faulty_goods_warehouse'] = $faulty_goods_warehouse;

        $this->load->view('failures/move_damaged_products_to_warehouse_modal', $data);
    }

    /**
     * send product to warehouse
     * @return [type]
     */
    public function send_product_to_warehouse()
    {
        $data = $this->input->post();
        $quality_check_id = $data['quality_check_id'];

        $success = false;
        $message = '';

        $quality_check = $this->quality_model->get_quality_check($quality_check_id);
        if($quality_check->operation == 'receipts' || $quality_check->operation == 'internal_transfers'){
            $success = $this->quality_model->create_internal_delivery_from_detail_checklist($data);
            if($success){
                $message = _l('quality_send_products_to_failure_location');
            }
        }elseif($quality_check->operation == 'delivery_orders'){
            $success =  $this->quality_model->create_inventory_receipt_from_detail_checklist($data);
            if($success){
                $message = _l('quality_send_products_to_failure_location');
            }
        }

        echo json_encode([
            'success' => $success,
            'message' => $message,
        ]);
    }

    /**
     * failure locations
     * @return [type]
     */
    public function failure_locations()
    {
        
        if (!has_permission('quality_failure_location', '', 'view') && !has_permission('quality_failure_location', '', 'view_own')) {
            access_denied('quality_failure_location');
        }

        $data['title'] = _l('quality_failure_location');
        $data['failure_location_ids'] = $this->quality_model->get_failure_location();

        if(quality_get_status_modules('warehouse')){
            $this->load->model('warehouse/warehouse_model');

            $data['warehouse_types'] = $this->warehouse_model->get_warehouse();
            $this->db->where('fieldto', 'warehouse_name');
            $data['wh_custom_fields_display'] = $this->db->get(db_prefix().'customfields')->result_array();
            $data['staffs'] = $this->warehouse_model->get_staff();
        }
        $required_inventory = quality_required_inventory_module();
        //required inventory
        if($required_inventory['inventory'] == false){
            $this->load->view('quality/settings/required_inventory_module');
        }else{
            $this->load->view('failures/manage', $data);
        }
    }

    /**
     * dashboard
     * @return [type]
     */
    public function dashboard()
    {
         
        if (!has_permission('quality_dashboard', '', 'view')  && !is_admin()) {
            access_denied('dashboard');
        }

        $data['title'] = _l('quality_dashboard');
        $data['quality_check_statistics_by_teams'] = $this->quality_model->get_quality_check_statistics_by_teams();

        $this->load->view('quality/dashboards/dashboard', $data);
    }
    public function template()
{
    if (!has_permission('quality_template', '', 'view') && !is_admin()) {
        access_denied('template');
    }

    $data['title'] = _l('quality_template');
    $this->load->model('invoice_items_model');
    $data['quality_control_frequency'] = quality_control_frequency();
    $data['quality_control_type']      = quality_control_type();
    $data['items']                     = $this->invoice_items_model->get();
    $data['size_groups']               = $this->get_size_groups();

    if ($this->input->post()) {
        $quality_name   = trim((string) $this->input->post('quality_name'));
        $size_group     = trim((string) $this->input->post('size_group'));
        $quality_values = $this->input->post('quality_value');
        $inserted       = 0;
        $row = $this->db->select('template_code')
                ->order_by('id','DESC')
                ->limit(1)
                ->get(db_prefix().'qty_template')
                ->row();
        if ($row) {
            $num = (int) str_replace('TMP-', '', $row->template_code);
            $template_code = 'TMP-' . str_pad($num + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $template_code = 'TMP-001';
        }

        if ($quality_name == '') {
            set_alert('warning', 'Please enter template name');
            redirect(admin_url('quality/template'));
        }

        if (is_array($quality_values)) {
            foreach ($quality_values as $value) {
                $value = trim((string) $value);

                if ($value === '') {
                    continue;
                }

                $this->db->insert(db_prefix() . 'qty_template', [
                    'template_name'  => $quality_name,
                    'template_size' => $value,
                    'template_code'=>$template_code,
                    'size_group'   => $size_group,
                ]);

                if ($this->db->affected_rows() > 0) {
                    $inserted++;
                }
            }
        }

        if ($inserted > 0) {
            set_alert('success', _l('added_successfully', _l('quality_template')));
            redirect(admin_url('quality/template_measurement/' . $template_code));
        } else {
            set_alert('warning', _l('nothing_to_update'));
        }

        redirect(admin_url('quality/template'));
    }

    $this->load->view('quality/template/manage', $data);
}
public function style_measure()
{
    if (!has_permission('quality_template_style', '', 'view') && !is_admin()) {
        access_denied('quality_template_style');
    }

    $this->ensure_style_measure_measurement_schema();

    $data['title'] = _l('quality_template_style');
    $data['styles'] = $this->get_style_measure_styles();
    $data['templates'] = [];

    if ($this->input->post()) {
        if (!has_permission('quality_template_style', '', 'create') && !is_admin()) {
            access_denied('quality_template_style');
        }

        $style_no                = trim((string) $this->input->post('style_no'));
        $selected_garment_types  = array_values(array_unique(array_filter(array_map('trim', (array) $this->input->post('garment_type')))));
        $template_name           = trim((string) $this->input->post('template_name'));
        $template_code           = trim((string) $this->input->post('template_code'));
        $style_order_entry       = $this->get_style_measure_order_entry($style_no);
        $style_size_group        = isset($style_order_entry['size_group']) ? trim((string) $style_order_entry['size_group']) : '';
        $available_garment_types = $this->get_style_measure_garment_types(isset($style_order_entry['garment_type']) ? $style_order_entry['garment_type'] : '');
        $template_selection      = $this->get_style_measure_template($template_name, $template_code, $style_size_group);

        if ($style_no === '') {
            set_alert('warning', 'Please select style no');
            redirect(admin_url('quality/style_measure'));
        }

        if (empty($style_order_entry)) {
            set_alert('warning', 'Order no not found for the selected style no');
            redirect(admin_url('quality/style_measure'));
        }

        if (!empty($available_garment_types) && count($selected_garment_types) === 0) {
            set_alert('warning', 'Please select garment type');
            redirect(admin_url('quality/style_measure'));
        }

        foreach ($selected_garment_types as $selected_garment_type) {
            if (!in_array($selected_garment_type, $available_garment_types, true)) {
                set_alert('warning', 'Garment type is invalid for the selected style no');
                redirect(admin_url('quality/style_measure'));
            }
        }

        if ($template_name === '') {
            set_alert('warning', 'Please select template name');
            redirect(admin_url('quality/style_measure'));
        }

        if (empty($template_selection)) {
            set_alert('warning', 'Template name or template code is invalid for the selected size group');
            redirect(admin_url('quality/style_measure'));
        }

        $order_no = trim((string) $style_order_entry['order_no']);
        $garment_type = implode(', ', $selected_garment_types);

        $this->db->insert(db_prefix() . 'style_measure', [
            'style_no'      => $style_no,
            'garment_type'  => $garment_type,
            'template_name' => $template_selection['template_name'],
            'template_code' => $template_selection['template_code'],
            'order_no'      => $order_no,
        ]);

        if ($this->db->affected_rows() > 0) {
            set_alert('success', _l('added_successfully', _l('quality_template_style')));
            redirect(admin_url('quality/style_measure'));
        } else {
            set_alert('warning', _l('nothing_to_update'));
        }

        redirect(admin_url('quality/style_measure'));
    }

    $this->load->view('quality/template/style_measure', $data);
    }

    public function check_measurements()
    {
        if (!has_permission('quality_template_check', '', 'view') && !is_admin()) {
            access_denied('quality_template_check');
        }

        $this->ensure_style_measure_measurement_schema();
        $this->ensure_qty_template_measurement_schema();
        $this->ensure_quality_checking_measurements_table();
        $this->backfill_quality_check_measurement_codes();

        $data['title'] = _l('quality_template_check');
        $data['styles'] = $this->get_check_measurement_styles();
        $data['next_measurement_code'] = $this->get_next_check_measurement_code();

        $this->load->view('quality/template/check_measurements', $data);
    }

    public function check_measurements_list()
    {
        if (!has_permission('quality_template_check', '', 'view') && !is_admin()) {
            access_denied('quality_template_check');
        }

        $this->ensure_quality_checking_measurements_table();
        $this->backfill_quality_check_measurement_codes();

        $data['title'] = _l('quality_template_check');

        $this->load->view('quality/template/check_measurements_list', $data);
    }

    public function view_check_measurement($measurement_code = '')
    {
        if (!has_permission('quality_template_check', '', 'view') && !is_admin()) {
            access_denied('quality_template_check');
        }

        $this->ensure_quality_checking_measurements_table();
        $this->backfill_quality_check_measurement_codes();

        $measurement_code = trim((string) $measurement_code);
        $measurement_rows = $this->get_check_measurement_rows_by_code($measurement_code);

        if (empty($measurement_rows)) {
            blank_page('Check Measurement Not Found', 'danger');
        }

        $data = $this->get_check_measurement_view_data($measurement_rows);
        $data['title'] = isset($data['measurement_code']) && $data['measurement_code'] !== ''
            ? $data['measurement_code']
            : 'Check Measurement View';

        $this->load->view('quality/template/check_measurement_view', $data);
    }

    public function measurement($style_measure_id = 0)
    {
        if (!has_permission('quality_template_style', '', 'view') && !is_admin()) {
            access_denied('quality_template_style');
        }

        $this->ensure_style_measure_measurement_schema();
        $this->ensure_qty_template_measurement_schema();

        $style_measure = $this->get_style_measure_record($style_measure_id);

        if (empty($style_measure)) {
            blank_page('Style Measure Not Found', 'danger');
        }

        $template_measurement = $this->get_template_measurement_record($style_measure['template_code']);

        if (empty($template_measurement)) {
            blank_page('Template Not Found', 'danger');
        }

        $size_group = isset($template_measurement['size_group']) ? $template_measurement['size_group'] : '';
        $size_group_details = $this->get_style_measure_size_group($size_group);

        $data['title'] = 'Measurement';
        $data['measurement_back_url'] = admin_url('quality/style_measure');
        $data['measurement_save_url'] = admin_url('quality/save_measurement/' . (int) $style_measure_id);
        $data['measurement_style_no'] = isset($style_measure['style_no']) ? $style_measure['style_no'] : '';
        $data['measurement_garment_type'] = isset($style_measure['garment_type']) ? $style_measure['garment_type'] : '';
        $data['measurement_template_name'] = $style_measure['template_name'];
        $data['measurement_template_code'] = $style_measure['template_code'];
        $data['measurement_size_group'] = isset($size_group_details['size_group_name']) ? $size_group_details['size_group_name'] : '';
        $data['size_group_details'] = $size_group_details;
        $data['measurement_rows'] = $this->get_template_measurement_rows($style_measure['template_code']);
        $data['saved_measurement_values'] = $this->get_style_measure_display_values($style_measure, $template_measurement);
        $data['can_edit_measurement'] = has_permission('quality_template_style', '', 'create')
            || has_permission('quality_template_style', '', 'edit')
            || is_admin();

        $this->load->view('quality/template/measured_value', $data);
    }

    public function template_measurement($template_code = '')
    {
        if (!has_permission('quality_template', '', 'view') && !is_admin()) {
            access_denied('quality_template');
        }

        $this->ensure_qty_template_measurement_schema();
        $this->ensure_quality_measurements_table();

        $template_measurement = $this->get_template_measurement_record($template_code);

        if (empty($template_measurement)) {
            blank_page('Template Not Found', 'danger');
        }

        $data = $this->get_template_measurement_page_data(
            $template_measurement,
            has_permission('quality_template', '', 'create')
                || has_permission('quality_template', '', 'edit')
                || is_admin(),
            admin_url('quality/template'),
            'Measurement Entry'
        );
        $data['can_edit_template_name'] = false;
        $data['redirect_to_template_list'] = true;

        $this->load->view('quality/template/measurement', $data);
    }

    public function save_measurement($style_measure_id = 0)
    {
        if (!has_permission('quality_template_style', '', 'create')
            && !has_permission('quality_template_style', '', 'edit')
            && !is_admin()) {
            access_denied('quality_template_style');
        }

        $this->ensure_style_measure_measurement_schema();
        $this->ensure_qty_template_measurement_schema();

        $style_measure = $this->get_style_measure_record($style_measure_id);

        if (empty($style_measure)) {
            blank_page('Style Measure Not Found', 'danger');
        }

        $template_measurement = $this->get_template_measurement_record($style_measure['template_code']);

        if (empty($template_measurement)) {
            blank_page('Template Not Found', 'danger');
        }

        $size_group = isset($template_measurement['size_group']) ? $template_measurement['size_group'] : '';
        $size_group_details = $this->get_style_measure_size_group($size_group);
        $size_headers = $this->get_measurement_headers($size_group_details);

        $posted_grid = json_decode((string) $this->input->post('measurement_values'), true);

        if (!is_array($posted_grid)) {
            set_alert('warning', 'Invalid measurement data');
            redirect(admin_url('quality/measurement/' . (int) $style_measure_id));
        }

        $normalized_values = $this->normalize_measurement_grid($posted_grid, $size_headers);

        $this->db->where('id', (int) $style_measure_id);
        $this->db->update(db_prefix() . 'style_measure', [
            'measurement_values' => json_encode($normalized_values),
        ]);

        set_alert('success', 'Measurement values saved successfully');
        redirect(admin_url('quality/measurement/' . (int) $style_measure_id));
    }

    public function save_template_measurement($template_code = '')
    {
        if (!has_permission('quality_template', '', 'create')
            && !has_permission('quality_template', '', 'edit')
            && !is_admin()) {
            access_denied('quality_template');
        }

        $this->ensure_qty_template_measurement_schema();
        $this->ensure_quality_measurements_table();

        $template_measurement = $this->get_template_measurement_record($template_code);

        if (empty($template_measurement)) {
            blank_page('Template Not Found', 'danger');
        }

        $size_group = isset($template_measurement['size_group']) ? $template_measurement['size_group'] : '';
        $size_group_details = $this->get_style_measure_size_group($size_group);
        $size_headers = $this->get_measurement_headers($size_group_details);
        $posted_grid = json_decode((string) $this->input->post('measurement_values'), true);
        $allow_template_name_edit = $this->input->post('allow_template_name_edit') === '1';
        $redirect_to_template_list = $this->input->post('redirect_to_template_list') === '1';
        $error_redirect_url = $allow_template_name_edit
            ? admin_url('quality/template_edit/' . $template_measurement['template_code'])
            : admin_url('quality/template_measurement/' . $template_measurement['template_code']);
        $success_redirect_url = $redirect_to_template_list
            ? admin_url('quality/template')
            : admin_url('quality/template_measurement/' . $template_measurement['template_code']);

        if (!is_array($posted_grid)) {
            set_alert('warning', 'Invalid measurement data');
            redirect($error_redirect_url);
        }

        if ($allow_template_name_edit) {
            $new_template_name = trim((string) $this->input->post('template_name'));

            if ($new_template_name === '') {
                set_alert('warning', 'Please enter template name');
                redirect($error_redirect_url);
            }

            $template_measurement['template_name'] = $new_template_name;
        }

        $normalized_values = $this->normalize_measurement_grid($posted_grid, $size_headers);

        $this->db->where('template_code', $template_measurement['template_code']);
        $this->db->update(db_prefix() . 'qty_template', [
            'template_name'      => $template_measurement['template_name'],
            'measurement_values' => json_encode($normalized_values),
        ]);

        $this->sync_template_measurement_table($template_measurement, $normalized_values);

        set_alert('success', 'Measurement values saved successfully');
        redirect($success_redirect_url);
    }

    public function get_check_measurement_templates()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        if (!has_permission('quality_template_check', '', 'view') && !is_admin()) {
            access_denied('quality_template_check');
        }

        $style_no = trim((string) $this->input->get('style_no'));
        $templates = $this->get_check_measurement_template_options($style_no);

        echo json_encode([
            'status'    => !empty($templates),
            'templates' => $templates,
        ]);
        die;
    }

    public function get_check_measurement_details()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        if (!has_permission('quality_template_check', '', 'view') && !is_admin()) {
            access_denied('quality_template_check');
        }

        $style_measure_id = (int) $this->input->get('style_measure_id');
        $style_measure = $this->get_style_measure_record($style_measure_id);

        echo json_encode($this->get_check_measurement_details_payload($style_measure));
        die;
    }

    public function save_check_measurements()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        if (!has_permission('quality_template_check', '', 'create')
            && !has_permission('quality_template_check', '', 'edit')
            && !is_admin()) {
            access_denied('quality_template_check');
        }

        $this->ensure_style_measure_measurement_schema();
        $this->ensure_quality_checking_measurements_table();
        $this->backfill_quality_check_measurement_codes();

        $style_measure_id = (int) $this->input->post('style_measure_id');
        $style_measure = $this->get_style_measure_record($style_measure_id);

        if (empty($style_measure)) {
            echo json_encode([
                'success'   => false,
                'message'   => 'Style measure record not found',
                'csrf_hash' => $this->security->get_csrf_hash(),
            ]);
            die;
        }

        $size_headers = json_decode((string) $this->input->post('size_headers'), true);
        $measurement_rows = json_decode((string) $this->input->post('measurement_rows'), true);

        if (!is_array($size_headers) || empty($size_headers) || !is_array($measurement_rows)) {
            echo json_encode([
                'success'   => false,
                'message'   => 'Invalid check measurement data',
                'csrf_hash' => $this->security->get_csrf_hash(),
            ]);
            die;
        }

        $insert_rows = $this->normalize_check_measurement_rows_for_insert($measurement_rows, $size_headers, $style_measure);
        $measurement_code = $this->get_next_check_measurement_code();

        if (empty($insert_rows)) {
            echo json_encode([
                'success'   => false,
                'message'   => 'Please enter actual quantity before saving',
                'next_measurement_code' => $measurement_code,
                'csrf_hash' => $this->security->get_csrf_hash(),
            ]);
            die;
        }

        foreach ($insert_rows as &$insert_row) {
            $insert_row['measurement_code'] = $measurement_code;
        }
        unset($insert_row);

        $this->db->insert_batch(db_prefix() . 'quality_checking_measurements', $insert_rows);
        $affected_rows = $this->db->affected_rows();

        $next_measurement_code = $affected_rows > 0
            ? $this->get_next_check_measurement_code()
            : $measurement_code;

        echo json_encode([
            'success'   => $affected_rows > 0,
            'message'   => $affected_rows > 0
                ? 'Check measurements saved successfully'
                : 'Nothing to save',
            'measurement_code' => $affected_rows > 0 ? $measurement_code : '',
            'next_measurement_code' => $next_measurement_code,
            'view_url' => $affected_rows > 0 ? admin_url('quality/view_check_measurement/' . rawurlencode($measurement_code)) : '',
            'csrf_hash' => $this->security->get_csrf_hash(),
        ]);
        die;
    }

    public function get_style_measure_order_details()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        if (!has_permission('quality_template_style', '', 'view') && !is_admin()) {
            access_denied('quality_template_style');
        }

        $style_no = trim((string) $this->input->get('style_no'));
        $style_order_entry = $this->get_style_measure_order_entry($style_no);
        $size_group = isset($style_order_entry['size_group']) ? trim((string) $style_order_entry['size_group']) : '';
        $size_group_details = $this->get_style_measure_size_group($size_group);
        $templates = !empty($style_order_entry)
            ? $this->get_style_measure_templates($size_group)
            : [];
        $garment_types = !empty($style_order_entry)
            ? $this->get_style_measure_garment_types(isset($style_order_entry['garment_type']) ? $style_order_entry['garment_type'] : '')
            : [];

        echo json_encode([
            'status'          => !empty($style_order_entry),
            'style_no'        => $style_no,
            'order_no'        => isset($style_order_entry['order_no']) ? $style_order_entry['order_no'] : '',
            'garment_type'    => isset($style_order_entry['garment_type']) ? $style_order_entry['garment_type'] : '',
            'garment_types'   => $garment_types,
            'size_group'      => $size_group,
            'size_group_name' => isset($size_group_details['size_group_name']) ? $size_group_details['size_group_name'] : '',
            'templates'       => $templates,
        ]);
        die;
    }

    public function delete_style_measure($id = '')
    {
        if ($id === '') {
            redirect(admin_url('quality/style_measure'));
        }

        if (!has_permission('quality_template_style', '', 'delete') && !is_admin()) {
            access_denied('quality_template_style');
        }

        $this->db->where('id', (int) $id);
        $this->db->delete(db_prefix() . 'style_measure');

        if ($this->db->affected_rows() > 0) {
            set_alert('success', _l('deleted', _l('quality_template_style')));
        } else {
            set_alert('warning', _l('problem_deleting', _l('quality_template_style')));
        }

        redirect(admin_url('quality/style_measure'));
    }

    /**
     * report by quality check
     * @return [type]
     */
    public function report_by_quality_check()
    {
        if ($this->input->is_ajax_request()) {
            $data = $this->input->get();

            $months_report = $data['months_report'];
            $report_from = $data['report_from'];
            $report_to = $data['report_to'];

            if($months_report == ''){

                $from_date = date('Y-m-d', strtotime('1997-01-01'));
                $to_date = date('Y-m-d', strtotime(date('Y-12-31')));
            }

            if($months_report == 'this_month'){
                $from_date = date('Y-m-01');
                $to_date   = date('Y-m-t');
            }

            if($months_report == '1'){
                $from_date = date('Y-m-01', strtotime('first day of last month'));
                $to_date   = date('Y-m-t', strtotime('last day of last month'));
            }

            if($months_report == 'this_year'){
                $from_date = date('Y-m-d', strtotime(date('Y-01-01')));
                $to_date = date('Y-m-d', strtotime(date('Y-12-31')));
            }

            if($months_report == 'last_year'){

                $from_date = date('Y-m-d', strtotime(date(date('Y', strtotime('last year')) . '-01-01')));
                $to_date = date('Y-m-d', strtotime(date(date('Y', strtotime('last year')) . '-12-31')));


            }

            if($months_report == '3'){
                $months_report = 3;
                $months_report--;
                $from_date = date('Y-m-01', strtotime("-$months_report MONTH"));
                $to_date   = date('Y-m-t');

            }

            if($months_report == '6'){
                $months_report = 6;
                $months_report--;
                $from_date = date('Y-m-01', strtotime("-$months_report MONTH"));
                $to_date   = date('Y-m-t');
            }

            if($months_report == '12'){
                $months_report = 12;
                $months_report--;
                $from_date = date('Y-m-01', strtotime("-$months_report MONTH"));
                $to_date   = date('Y-m-t');
            }

            if($months_report == 'custom'){
                $from_date = to_sql_date($report_from);
                $to_date   = to_sql_date($report_to);
            }

            $mo_data = $this->quality_model->get_report_quality_check($from_date, $to_date);


            echo json_encode([
                'categories' => $mo_data['categories'],
                'estimated_hours' => $mo_data['total_check'],
            ]);
        }
    }

    /**
     * report by quality alert
     * @return [type]
     */
    public function report_by_quality_alert()
    {
        if ($this->input->is_ajax_request()) {
            $data = $this->input->get();

            $months_report = $data['months_report'];
            $report_from = $data['report_from'];
            $report_to = $data['report_to'];

            if($months_report == ''){

                $from_date = date('Y-m-d', strtotime('1997-01-01'));
                $to_date = date('Y-m-d', strtotime(date('Y-12-31')));
            }

            if($months_report == 'this_month'){
                $from_date = date('Y-m-01');
                $to_date   = date('Y-m-t');
            }

            if($months_report == '1'){
                $from_date = date('Y-m-01', strtotime('first day of last month'));
                $to_date   = date('Y-m-t', strtotime('last day of last month'));
            }

            if($months_report == 'this_year'){
                $from_date = date('Y-m-d', strtotime(date('Y-01-01')));
                $to_date = date('Y-m-d', strtotime(date('Y-12-31')));
            }

            if($months_report == 'last_year'){

                $from_date = date('Y-m-d', strtotime(date(date('Y', strtotime('last year')) . '-01-01')));
                $to_date = date('Y-m-d', strtotime(date(date('Y', strtotime('last year')) . '-12-31')));


            }

            if($months_report == '3'){
                $months_report = 3;
                $months_report--;
                $from_date = date('Y-m-01', strtotime("-$months_report MONTH"));
                $to_date   = date('Y-m-t');

            }

            if($months_report == '6'){
                $months_report = 6;
                $months_report--;
                $from_date = date('Y-m-01', strtotime("-$months_report MONTH"));
                $to_date   = date('Y-m-t');
            }

            if($months_report == '12'){
                $months_report = 12;
                $months_report--;
                $from_date = date('Y-m-01', strtotime("-$months_report MONTH"));
                $to_date   = date('Y-m-t');
            }

            if($months_report == 'custom'){
                $from_date = to_sql_date($report_from);
                $to_date   = to_sql_date($report_to);
            }

            $mo_data = $this->quality_model->get_report_quality_alert($from_date, $to_date);


            echo json_encode([
                'categories' => $mo_data['categories'],
                'estimated_hours' => $mo_data['total_alert'],
            ]);
        }
    }
 
    /*end file*/
}
