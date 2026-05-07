<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Staff_model extends App_Model
{
    private $laravel_users_columns = null;

    private $laravel_users_field_meta = null;

    public function delete($id, $transfer_data_to)
    {
        if (!is_numeric($transfer_data_to)) {
            return false;
        }

        if ($id == $transfer_data_to) {
            return false;
        }

        $staffForLaravelSync = $this->get_staff_laravel_sync_data($id);

        hooks()->do_action('before_delete_staff_member', [
            'id'               => $id,
            'transfer_data_to' => $transfer_data_to,
        ]);

        $name           = get_staff_full_name($id);
        $transferred_to = get_staff_full_name($transfer_data_to);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'estimates', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('sale_agent', $id);
        $this->db->update(db_prefix() . 'estimates', [
            'sale_agent' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'invoices', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('sale_agent', $id);
        $this->db->update(db_prefix() . 'invoices', [
            'sale_agent' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'expenses', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'notes', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('userid', $id);
        $this->db->update(db_prefix() . 'newsfeed_post_comments', [
            'userid' => $transfer_data_to,
        ]);

        $this->db->where('creator', $id);
        $this->db->update(db_prefix() . 'newsfeed_posts', [
            'creator' => $transfer_data_to,
        ]);

        $this->db->where('staff_id', $id);
        $this->db->update(db_prefix() . 'projectdiscussions', [
            'staff_id' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'projects', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'creditnotes', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('staff_id', $id);
        $this->db->update(db_prefix() . 'credits', [
            'staff_id' => $transfer_data_to,
        ]);

        $this->db->where('staff_id', $id);
        $this->db->update('filters', [
            'staff_id' => $transfer_data_to,
        ]);
        
        $this->db->where('staffid', $id);
        $this->db->update(db_prefix() . 'project_files', [
            'staffid' => $transfer_data_to,
        ]);

        $this->db->where('staffid', $id);
        $this->db->update(db_prefix() . 'proposal_comments', [
            'staffid' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'proposals', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'templates', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('staffid', $id);
        $this->db->update(db_prefix() . 'task_comments', [
            'staffid' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->where('is_added_from_contact', 0);
        $this->db->update(db_prefix() . 'tasks', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('staffid', $id);
        $this->db->update(db_prefix() . 'files', [
            'staffid' => $transfer_data_to,
        ]);

        $this->db->where('renewed_by_staff_id', $id);
        $this->db->update(db_prefix() . 'contract_renewals', [
            'renewed_by_staff_id' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'task_checklist_items', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('assigned', $id);
        $this->db->update(db_prefix() . 'task_checklist_items', [
            'assigned' => $transfer_data_to,
        ]);

        $this->db->where('finished_from', $id);
        $this->db->update(db_prefix() . 'task_checklist_items', [
            'finished_from' => $transfer_data_to,
        ]);

        $this->db->where('admin', $id);
        $this->db->update(db_prefix() . 'ticket_replies', [
            'admin' => $transfer_data_to,
        ]);

        $this->db->where('admin', $id);
        $this->db->update(db_prefix() . 'tickets', [
            'admin' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'leads', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('assigned', $id);
        $this->db->update(db_prefix() . 'leads', [
            'assigned' => $transfer_data_to,
        ]);

        $this->db->where('staff_id', $id);
        $this->db->update(db_prefix() . 'taskstimers', [
            'staff_id' => $transfer_data_to,
        ]);

        $this->db->where('addedfrom', $id);
        $this->db->update(db_prefix() . 'contracts', [
            'addedfrom' => $transfer_data_to,
        ]);

        $this->db->where('assigned_from', $id);
        $this->db->where('is_assigned_from_contact', 0);
        $this->db->update(db_prefix() . 'task_assigned', [
            'assigned_from' => $transfer_data_to,
        ]);

        $this->db->where('responsible', $id);
        $this->db->update(db_prefix() . 'leads_email_integration', [
            'responsible' => $transfer_data_to,
        ]);

        $this->db->where('responsible', $id);
        $this->db->update(db_prefix() . 'web_to_lead', [
            'responsible' => $transfer_data_to,
        ]);

        $this->db->where('responsible', $id);
        $this->db->update(db_prefix() . 'estimate_request_forms', [
            'responsible' => $transfer_data_to,
        ]);

        $this->db->where('assigned', $id);
        $this->db->update(db_prefix() . 'estimate_requests', [
            'assigned' => $transfer_data_to,
        ]);

        $this->db->where('created_from', $id);
        $this->db->update(db_prefix() . 'subscriptions', [
            'created_from' => $transfer_data_to,
        ]);

        $this->db->where('notify_type', 'specific_staff');
        $web_to_lead = $this->db->get(db_prefix() . 'web_to_lead')->result_array();

        foreach ($web_to_lead as $form) {
            if (!empty($form['notify_ids'])) {
                $staff = unserialize($form['notify_ids']);
                if (is_array($staff) && in_array($id, $staff) && ($key = array_search($id, $staff)) !== false) {
                    unset($staff[$key]);
                    $staff = serialize(array_values($staff));
                    $this->db->where('id', $form['id']);
                    $this->db->update(db_prefix() . 'web_to_lead', [
                        'notify_ids' => $staff,
                    ]);
                }
            }
        }

        $this->db->where('notify_type', 'specific_staff');
        $estimate_requests = $this->db->get(db_prefix() . 'estimate_request_forms')->result_array();

        foreach ($estimate_requests as $form) {
            if (!empty($form['notify_ids'])) {
                $staff = unserialize($form['notify_ids']);
                if (is_array($staff) && in_array($id, $staff) && ($key = array_search($id, $staff)) !== false) {
                    unset($staff[$key]);
                    $staff = serialize(array_values($staff));
                    $this->db->where('id', $form['id']);
                    $this->db->update(db_prefix() . 'estimate_request_forms', [
                        'notify_ids' => $staff,
                    ]);
                }
            }
        }


        $this->db->where('id', 1);
        $leads_email_integration = $this->db->get(db_prefix() . 'leads_email_integration')->row();

        if ($leads_email_integration->notify_type == 'specific_staff') {
            if (!empty($leads_email_integration->notify_ids)) {
                $staff = unserialize($leads_email_integration->notify_ids);
                if (is_array($staff) && in_array($id, $staff) && ($key = array_search($id, $staff)) !== false) {
                    unset($staff[$key]);
                    $staff = serialize(array_values($staff));
                    $this->db->where('id', 1);
                    $this->db->update(db_prefix() . 'leads_email_integration', [
                        'notify_ids' => $staff,
                    ]);
                }
            }
        }

        $this->db->where('assigned', $id);
        $this->db->update(db_prefix() . 'tickets', [
            'assigned' => 0,
        ]);

        $this->db->where('staff', 1);
        $this->db->where('userid', $id);
        $this->db->delete(db_prefix() . 'dismissed_announcements');

        $this->db->where('userid', $id);
        $this->db->delete(db_prefix() . 'newsfeed_comment_likes');

        $this->db->where('userid', $id);
        $this->db->delete(db_prefix() . 'newsfeed_post_likes');

        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() . 'customer_admins');

        $this->db->where('fieldto', 'staff');
        $this->db->where('relid', $id);
        $this->db->delete(db_prefix() . 'customfieldsvalues');

        $this->db->where('userid', $id);
        $this->db->delete(db_prefix() . 'events');

        $this->db->where('touserid', $id);
        $this->db->delete(db_prefix() . 'notifications');

        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() . 'user_meta');

        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() . 'project_members');

        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() . 'project_notes');

        $this->db->where('creator', $id);
        $this->db->or_where('staff', $id);
        $this->db->delete(db_prefix() . 'reminders');

        $this->db->where('staffid', $id);
        $this->db->delete(db_prefix() . 'staff_departments');

        $this->db->where('staffid', $id);
        $this->db->delete(db_prefix() . 'todos');

        $this->db->where('staff', 1);
        $this->db->where('user_id', $id);
        $this->db->delete(db_prefix() . 'user_auto_login');

        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() . 'staff_permissions');

        $this->db->where('staffid', $id);
        $this->db->delete(db_prefix() . 'task_assigned');

        $this->db->where('staffid', $id);
        $this->db->delete(db_prefix() . 'task_followers');

        $this->db->where('staff_id', $id);
        $this->db->delete(db_prefix() . 'pinned_projects');

        $this->db->where('staffid', $id);
        $this->db->delete(db_prefix() . 'staff');

        $this->sync_deleted_staff_to_laravel_users($staffForLaravelSync);
        log_activity('Staff Member Deleted [Name: ' . $name . ', Data Transferred To: ' . $transferred_to . ']');

        hooks()->do_action('staff_member_deleted', [
            'id'               => $id,
            'transfer_data_to' => $transfer_data_to,
        ]);

        return true;
    }

    /**
     * Get staff member/s
     * @param  mixed $id Optional - staff id
     * @param  mixed $where where in query
     * @return mixed if id is passed return object else array
     */
    public function get($id = '', $where = [])
    {
        $select_str = '*,CONCAT(firstname,\' \',lastname) as full_name';

        // Used to prevent multiple queries on logged in staff to check the total unread notifications in core/AdminController.php
        if (is_staff_logged_in() && $id != '' && $id == get_staff_user_id()) {
            $select_str .= ',(SELECT COUNT(*) FROM ' . db_prefix() . 'notifications WHERE touserid=' . get_staff_user_id() . ' and isread=0) as total_unread_notifications, (SELECT COUNT(*) FROM ' . db_prefix() . 'todos WHERE finished=0 AND staffid=' . get_staff_user_id() . ') as total_unfinished_todos';
        }

        $this->db->select($select_str);
        $this->db->where($where);

        if (is_numeric($id)) {
            $this->db->where('staffid', $id);
            $staff = $this->db->get(db_prefix() . 'staff')->row();

            if ($staff) {
                $staff->permissions = $this->get_staff_permissions($id);
            }

            return $staff;
        }
        $this->db->order_by('firstname', 'desc');

        return $this->db->get(db_prefix() . 'staff')->result_array();
    }

    /**
     * Get staff permissions
     * @param  mixed $id staff id
     * @return array
     */
    public function get_staff_permissions($id)
    {
        // Fix for version 2.3.1 tables upgrade
        if (defined('DOING_DATABASE_UPGRADE')) {
            return [];
        }

        $permissions = $this->app_object_cache->get('staff-' . $id . '-permissions');

        if (!$permissions && !is_array($permissions)) {
            $this->db->where('staff_id', $id);
            $permissions = $this->db->get('staff_permissions')->result_array();

            $this->app_object_cache->add('staff-' . $id . '-permissions', $permissions);
        }

        return $permissions;
    }

    /**
     * Add new staff member
     * @param array $data staff $_POST data
     */
    public function add($data)
    {
        if (isset($data['fakeusernameremembered'])) {
            unset($data['fakeusernameremembered']);
        }
        if (isset($data['fakepasswordremembered'])) {
            unset($data['fakepasswordremembered']);
        }

        // First check for all cases if the email exists.
        $data = hooks()->apply_filters('before_create_staff_member', $data);

        $this->db->where('email', $data['email']);
        $email = $this->db->get(db_prefix() . 'staff')->row();

        if ($email) {
            die('Email already exists');
        }

        $data['admin'] = 0;

        if (is_admin()) {
            if (isset($data['administrator'])) {
                $data['admin'] = 1;
                unset($data['administrator']);
            }
        }

        $send_welcome_email = true;
        $original_password  = $data['password'];
        if (!isset($data['send_welcome_email'])) {
            $send_welcome_email = false;
        } else {
            unset($data['send_welcome_email']);
        }

        $data['password']    = app_hash_password($data['password']);
        $data['datecreated'] = date('Y-m-d H:i:s');
        if (isset($data['departments'])) {
            $departments = $data['departments'];
            unset($data['departments']);
        }

        $permissions = [];
        if (isset($data['permissions'])) {
            $permissions = $data['permissions'];
            unset($data['permissions']);
        }

        if (isset($data['custom_fields'])) {
            $custom_fields = $data['custom_fields'];
            unset($data['custom_fields']);
        }

        if ($data['admin'] == 1) {
            $data['is_not_staff'] = 0;
        }

        $this->db->insert(db_prefix() . 'staff', $data);
        $staffid = $this->db->insert_id();
        if ($staffid) {
            $slug = $data['firstname'] . ' ' . $data['lastname'];

            if ($slug == ' ') {
                $slug = 'unknown-' . $staffid;
            }

            if ($send_welcome_email == true) {
                send_mail_template('staff_created', $data['email'], $staffid, $original_password);
            }

            $this->db->where('staffid', $staffid);
            $this->db->update(db_prefix() . 'staff', [
                'media_path_slug' => slug_it($slug),
            ]);

            if (isset($custom_fields)) {
                handle_custom_fields_post($staffid, $custom_fields);
            }
            if (isset($departments)) {
                foreach ($departments as $department) {
                    $this->db->insert(db_prefix() . 'staff_departments', [
                        'staffid'      => $staffid,
                        'departmentid' => $department,
                    ]);
                }
            }

            // Delete all staff permission if is admin we dont need permissions stored in database (in case admin check some permissions)
            $this->update_permissions($data['admin'] == 1 ? [] : $permissions, $staffid);

            log_activity('New Staff Member Added [ID: ' . $staffid . ', ' . $data['firstname'] . ' ' . $data['lastname'] . ']');

            // Get all announcements and set it to read.
            $this->db->select('announcementid');
            $this->db->from(db_prefix() . 'announcements');
            $this->db->where('showtostaff', 1);
            $announcements = $this->db->get()->result_array();
            foreach ($announcements as $announcement) {
                $this->db->insert(db_prefix() . 'dismissed_announcements', [
                    'announcementid' => $announcement['announcementid'],
                    'staff'          => 1,
                    'userid'         => $staffid,
                ]);
            }

            $this->sync_staff_to_laravel_users($staffid);
            hooks()->do_action('staff_member_created', $staffid);

            return $staffid;
        }

        return false;
    }

    /**
     * Update staff member info
     * @param  array $data staff data
     * @param  mixed $id   staff id
     * @return boolean
     */
    public function update($data, $id)
    {
        if (isset($data['fakeusernameremembered'])) {
            unset($data['fakeusernameremembered']);
        }
        if (isset($data['fakepasswordremembered'])) {
            unset($data['fakepasswordremembered']);
        }

        $previousStaffForLaravelSync = $this->get_staff_laravel_sync_data($id);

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

        $affectedRows = 0;
        if (isset($data['departments'])) {
            $departments = $data['departments'];
            unset($data['departments']);
        }

        $permissions = [];
        if (isset($data['permissions'])) {
            $permissions = $data['permissions'];
            unset($data['permissions']);
        }

        if (isset($data['custom_fields'])) {
            $custom_fields = $data['custom_fields'];
            if (handle_custom_fields_post($id, $custom_fields)) {
                $affectedRows++;
            }
            unset($data['custom_fields']);
        }
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password']             = app_hash_password($data['password']);
            $data['last_password_change'] = date('Y-m-d H:i:s');
        }


        // if (isset($data['two_factor_auth_enabled'])) {
        //     $data['two_factor_auth_enabled'] = 1;
        // } else {
        //     $data['two_factor_auth_enabled'] = 0;
        // }

        if (isset($data['is_not_staff'])) {
            $data['is_not_staff'] = 1;
        } else {
            $data['is_not_staff'] = 0;
        }

        if (isset($data['admin']) && $data['admin'] == 1) {
            $data['is_not_staff'] = 0;
        }

        $this->load->model('departments_model');
        $staff_departments = $this->departments_model->get_staff_departments($id);
        if (sizeof($staff_departments) > 0) {
            if (!isset($data['departments'])) {
                $this->db->where('staffid', $id);
                $this->db->delete(db_prefix() . 'staff_departments');
            } else {
                foreach ($staff_departments as $staff_department) {
                    if (isset($departments)) {
                        if (!in_array($staff_department['departmentid'], $departments)) {
                            $this->db->where('staffid', $id);
                            $this->db->where('departmentid', $staff_department['departmentid']);
                            $this->db->delete(db_prefix() . 'staff_departments');
                            if ($this->db->affected_rows() > 0) {
                                $affectedRows++;
                            }
                        }
                    }
                }
            }
            if (isset($departments)) {
                foreach ($departments as $department) {
                    $this->db->where('staffid', $id);
                    $this->db->where('departmentid', $department);
                    $_exists = $this->db->get(db_prefix() . 'staff_departments')->row();
                    if (!$_exists) {
                        $this->db->insert(db_prefix() . 'staff_departments', [
                            'staffid'      => $id,
                            'departmentid' => $department,
                        ]);
                        if ($this->db->affected_rows() > 0) {
                            $affectedRows++;
                        }
                    }
                }
            }
        } else {
            if (isset($departments)) {
                foreach ($departments as $department) {
                    $this->db->insert(db_prefix() . 'staff_departments', [
                        'staffid'      => $id,
                        'departmentid' => $department,
                    ]);
                    if ($this->db->affected_rows() > 0) {
                        $affectedRows++;
                    }
                }
            }
        }


        $this->db->where('staffid', $id);
        $this->db->update(db_prefix() . 'staff', $data);

        if ($this->db->affected_rows() > 0) {
            $affectedRows++;
        }

        if ($this->update_permissions((isset($data['admin']) && $data['admin'] == 1 ? [] : $permissions), $id)) {
            $affectedRows++;
        }

        if ($affectedRows > 0) {
            $this->sync_staff_to_laravel_users($id, $previousStaffForLaravelSync);
            hooks()->do_action('staff_member_updated', $id);
            log_activity('Staff Member Updated [ID: ' . $id . ', ' . $data['firstname'] . ' ' . $data['lastname'] . ']');

            return true;
        }

        return false;
    }

    public function update_permissions($permissions, $id)
    {
        $this->db->where('staff_id', $id);
        $this->db->delete('staff_permissions');

        $is_staff_member = is_staff_member($id);

        foreach ($permissions as $feature => $capabilities) {
            foreach ($capabilities as $capability) {

                // Maybe do this via hook.
                if ($feature == 'leads' && !$is_staff_member) {
                    continue;
                }

                $this->db->insert('staff_permissions', ['staff_id' => $id, 'feature' => $feature, 'capability' => $capability]);
            }
        }

        return true;
    }

    public function update_profile($data, $id)
    {
        $data = hooks()->apply_filters('before_staff_update_profile', $data, $id);
        $previousStaffForLaravelSync = $this->get_staff_laravel_sync_data($id);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password']             = app_hash_password($data['password']);
            $data['last_password_change'] = date('Y-m-d H:i:s');
        }

        unset($data['two_factor_auth_enabled']);
        unset($data['google_auth_secret']);


        $this->db->where('staffid', $id);
        $this->db->update(db_prefix() . 'staff', $data);
        if ($this->db->affected_rows() > 0) {
            $this->sync_staff_to_laravel_users($id, $previousStaffForLaravelSync);
            hooks()->do_action('staff_member_profile_updated', $id);
            log_activity('Staff Profile Updated [Staff: ' . get_staff_full_name($id) . ']');

            return true;
        }

        return false;
    }

    /**
     * Change staff passwordn
     * @param  mixed $data   password data
     * @param  mixed $userid staff id
     * @return mixed
     */
    public function change_password($data, $userid)
    {
        $data = hooks()->apply_filters('before_staff_change_password', $data, $userid);
        $previousStaffForLaravelSync = $this->get_staff_laravel_sync_data($userid);

        $member = $this->get($userid);
        // CHeck if member is active
        if ($member->active == 0) {
            return [
                [
                    'memberinactive' => true,
                ],
            ];
        }

        // Check new old password
        if (!app_hasher()->CheckPassword($data['oldpassword'], $member->password)) {
            return [
                [
                    'passwordnotmatch' => true,
                ],
            ];
        }

        $data['newpasswordr'] = app_hash_password($data['newpasswordr']);

        $this->db->where('staffid', $userid);
        $this->db->update(db_prefix() . 'staff', [
            'password'             => $data['newpasswordr'],
            'last_password_change' => date('Y-m-d H:i:s'),
        ]);
        if ($this->db->affected_rows() > 0) {
            $this->sync_staff_to_laravel_users($userid, $previousStaffForLaravelSync);
            log_activity('Staff Password Changed [' . $userid . ']');

            return true;
        }

        return false;
    }

    private function sync_staff_to_laravel_users($staffId, $previousStaff = null)
    {
        $staff = $this->get_staff_laravel_sync_data($staffId);

        if (!$staff) {
            return false;
        }

        try {
            $laravelDb = $this->load->database('laravel_db', true);

            if (!$laravelDb || !$laravelDb->table_exists('users')) {
                return false;
            }

            $columns   = $this->get_laravel_users_columns($laravelDb);
            $fieldMeta = $this->get_laravel_users_field_meta($laravelDb);
            $typeId    = $this->resolve_or_create_laravel_user_type_id($laravelDb, $staff);
            $payload   = $this->build_laravel_user_payload($staff, $typeId, $columns, $fieldMeta);

            if (empty($payload)) {
                return false;
            }

            $existing = $this->find_existing_laravel_user($laravelDb, $staff, $previousStaff);

            if ($existing) {
                unset($payload['ADDDATE'], $payload['ADDUSER']);

                $now          = date('Y-m-d H:i:s');
                $updatedBy    = $this->resolve_laravel_action_user_id();

                if (in_array('EDTDATE', $columns, true)) {
                    $payload['EDTDATE'] = $now;
                }

                if (in_array('EDTUSER', $columns, true)) {
                    $payload['EDTUSER'] = $updatedBy;
                }

                $laravelDb->where('USERID', (int) $existing['USERID']);

                return $laravelDb->update('users', $payload) !== false;
            }

            return $laravelDb->insert('users', $payload) !== false;
        } catch (Throwable $e) {
            log_message('error', 'Failed syncing laravel users record: ' . $e->getMessage());
        }

        return false;
    }

    private function sync_deleted_staff_to_laravel_users($staff)
    {
        if (!$staff) {
            return false;
        }

        try {
            $laravelDb = $this->load->database('laravel_db', true);

            if (!$laravelDb || !$laravelDb->table_exists('users')) {
                return false;
            }

            $existing = $this->find_existing_laravel_user($laravelDb, $staff);

            if (!$existing) {
                return false;
            }

            $columns   = $this->get_laravel_users_columns($laravelDb);
            $deletedBy = $this->resolve_laravel_action_user_id();
            $now       = date('Y-m-d H:i:s');
            $payload   = [];

            if (in_array('DELETED', $columns, true)) {
                $payload['DELETED'] = 'Y';
            }

            if (in_array('DELDATE', $columns, true)) {
                $payload['DELDATE'] = $now;
            }

            if (in_array('DELUSER', $columns, true)) {
                $payload['DELUSER'] = $deletedBy;
            }

            if (in_array('EDTDATE', $columns, true)) {
                $payload['EDTDATE'] = $now;
            }

            if (in_array('EDTUSER', $columns, true)) {
                $payload['EDTUSER'] = $deletedBy;
            }

            if (empty($payload)) {
                return false;
            }

            $laravelDb->where('USERID', (int) $existing['USERID']);

            return $laravelDb->update('users', $payload) !== false;
        } catch (Throwable $e) {
            log_message('error', 'Failed syncing laravel users delete: ' . $e->getMessage());
        }

        return false;
    }

    private function resolve_or_create_laravel_user_type_id($laravelDb, array $staff)
    {
        if (!$laravelDb->table_exists('users_type')) {
            return 0;
        }

        $typeName = $this->get_staff_role_name($staff);

        if ($typeName === '') {
            $typeName = (int) $staff['admin'] === 1 ? 'CRM Admin' : 'CRM Staff';
        }

        $normalizedName = strtolower(trim($typeName));
        $existing       = $laravelDb->query(
            "SELECT TYPEID, DELETED FROM users_type WHERE LOWER(TRIM(TYPNAME)) = ? ORDER BY TYPEID DESC LIMIT 1",
            [$normalizedName]
        )->row_array();

        if ($existing) {
            if (isset($existing['DELETED']) && strtoupper((string) $existing['DELETED']) === 'Y') {
                $laravelDb->where('TYPEID', (int) $existing['TYPEID']);
                $laravelDb->update('users_type', [
                    'DELETED' => 'N',
                    'STATUS'  => 'Active',
                ]);
            }

            return (int) $existing['TYPEID'];
        }

        $columns = $laravelDb->list_fields('users_type');
        $payload = [];
        $now     = date('Y-m-d H:i:s');

        if (in_array('TYPNAME', $columns, true)) {
            $payload['TYPNAME'] = $this->truncate_laravel_string($typeName, 60);
        }

        if (in_array('DESCRTION', $columns, true)) {
            $payload['DESCRTION'] = $this->truncate_laravel_string($typeName, 255);
        }

        if (in_array('STATUS', $columns, true)) {
            $payload['STATUS'] = 'Active';
        }

        if (in_array('ADDDATE', $columns, true)) {
            $payload['ADDDATE'] = $now;
        }

        if (in_array('ADDUSER', $columns, true)) {
            $payload['ADDUSER'] = 0;
        }

        if (in_array('DELETED', $columns, true)) {
            $payload['DELETED'] = 'N';
        }

        if (in_array('created_at', $columns, true)) {
            $payload['created_at'] = $now;
        }

        $laravelDb->insert('users_type', $payload);

        return (int) $laravelDb->insert_id();
    }

    private function get_staff_role_name(array $staff)
    {
        $roleId = isset($staff['role']) ? (int) $staff['role'] : 0;

        if ($roleId <= 0) {
            return '';
        }

        $role = $this->db
            ->select('name')
            ->where('roleid', $roleId)
            ->get(db_prefix() . 'roles', 1)
            ->row_array();

        return $role ? trim((string) $role['name']) : '';
    }

    private function build_laravel_user_payload(array $staff, $typeId, array $columns, array $fieldMeta)
    {
        $fullName   = $this->build_staff_full_name($staff);
        $createdAt  = !empty($staff['datecreated']) ? date('Y-m-d H:i:s', strtotime($staff['datecreated'])) : date('Y-m-d H:i:s');
        $joinDate   = substr($createdAt, 0, 10);
        $password   = (string) $staff['password'];
        $createdBy  = $this->resolve_laravel_action_user_id();
        $payload    = [];

        $this->set_laravel_user_payload_value($payload, 'UNAME', $fullName, $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'USRNAME', $fullName, $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'USRPWD', $password, $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'EMAIL', (string) $staff['email'], $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'MOBNO', (string) $staff['phonenumber'], $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'TYPEID', (int) $typeId, $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'team_id', 0, $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'STATUS', 'Active', $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'ADDRS', '', $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'last_login', '0000-00-00 00:00:00', $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'last_logout', '0000-00-00 00:00:00', $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'DOJOIN', $joinDate, $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'DOBIRTH', '0000-00-00', $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'BLDGRP', '', $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'ENUM', '', $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'relation', '', $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'ADDDATE', $createdAt, $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'ADDUSER', $createdBy, $columns, $fieldMeta);
        $this->set_laravel_user_payload_value($payload, 'DELETED', 'N', $columns, $fieldMeta);

        return $payload;
    }

    private function find_existing_laravel_user($laravelDb, array $staff, $previousStaff = null)
    {
        $emailCandidates = $this->unique_laravel_candidate_values([
            isset($staff['email']) ? $staff['email'] : '',
            is_array($previousStaff) && isset($previousStaff['email']) ? $previousStaff['email'] : '',
        ]);
        $usernameCandidates = $this->unique_laravel_candidate_values([
            $this->build_laravel_username($staff),
            is_array($previousStaff) ? $this->build_laravel_username($previousStaff) : '',
        ]);
        $nameCandidates = $this->unique_laravel_candidate_values([
            $this->build_staff_full_name($staff),
            is_array($previousStaff) ? $this->build_staff_full_name($previousStaff) : '',
        ]);
        $phoneCandidates = $this->unique_laravel_candidate_values([
            isset($staff['phonenumber']) ? $staff['phonenumber'] : '',
            is_array($previousStaff) && isset($previousStaff['phonenumber']) ? $previousStaff['phonenumber'] : '',
        ]);

        if (!empty($emailCandidates) || !empty($usernameCandidates)) {
            $laravelDb->select('USERID');
            $laravelDb->group_start();

            if (!empty($emailCandidates)) {
                $laravelDb->where_in('EMAIL', $emailCandidates);
            }

            if (!empty($usernameCandidates)) {
                if (!empty($emailCandidates)) {
                    $laravelDb->or_where_in('USRNAME', $usernameCandidates);
                    $laravelDb->or_where_in('UNAME', $usernameCandidates);
                } else {
                    $laravelDb->where_in('USRNAME', $usernameCandidates);
                    $laravelDb->or_where_in('UNAME', $usernameCandidates);
                }
            }

            $laravelDb->group_end();
            $existing = $laravelDb
                ->order_by('USERID', 'desc')
                ->get('users', 1)
                ->row_array();

            if ($existing) {
                return $existing;
            }
        }

        if (!empty($nameCandidates)) {
            $laravelDb->select('USERID');
            $laravelDb->where_in('UNAME', $nameCandidates);

            if (!empty($phoneCandidates)) {
                $laravelDb->where_in('MOBNO', $phoneCandidates);
            }

            return $laravelDb->order_by('USERID', 'desc')->get('users', 1)->row_array();
        }

        return null;
    }

    private function get_staff_laravel_sync_data($staffId)
    {
        return $this->db
            ->select('staffid,firstname,lastname,email,phonenumber,password,role,admin,active,datecreated')
            ->where('staffid', (int) $staffId)
            ->get(db_prefix() . 'staff')
            ->row_array();
    }

    private function build_laravel_username(array $staff)
    {
        $username = $this->build_staff_full_name($staff);

        if ($username === '') {
            $username = trim((string) $staff['email']);
        }

        if ($username === '') {
            $username = 'staff.' . (int) $staff['staffid'];
        }

        return $username;
    }

    private function build_staff_full_name(array $staff)
    {
        $fullName = trim(trim((string) $staff['firstname']) . ' ' . trim((string) $staff['lastname']));

        if ($fullName === '') {
            $fullName = trim((string) $staff['email']);
        }

        if ($fullName === '') {
            $fullName = 'CRM Staff';
        }

        return $fullName;
    }

    private function resolve_laravel_action_user_id()
    {
        if (function_exists('get_staff_user_id')) {
            return (int) get_staff_user_id();
        }

        return 0;
    }

    private function unique_laravel_candidate_values(array $values)
    {
        $clean = [];

        foreach ($values as $value) {
            $value = trim((string) $value);

            if ($value === '' || in_array($value, $clean, true)) {
                continue;
            }

            $clean[] = $value;
        }

        return $clean;
    }

    private function get_laravel_users_columns($laravelDb)
    {
        if ($this->laravel_users_columns !== null) {
            return $this->laravel_users_columns;
        }

        $this->laravel_users_columns = $laravelDb->list_fields('users');

        return $this->laravel_users_columns;
    }

    private function get_laravel_users_field_meta($laravelDb)
    {
        if ($this->laravel_users_field_meta !== null) {
            return $this->laravel_users_field_meta;
        }

        $this->laravel_users_field_meta = [];

        foreach ($laravelDb->field_data('users') as $field) {
            $this->laravel_users_field_meta[$field->name] = $field;
        }

        return $this->laravel_users_field_meta;
    }

    private function set_laravel_user_payload_value(array &$payload, $column, $value, array $columns, array $fieldMeta)
    {
        if (!in_array($column, $columns, true)) {
            return;
        }

        if (is_string($value)) {
            $value = trim($value);

            if (isset($fieldMeta[$column]) && !empty($fieldMeta[$column]->max_length)) {
                $value = $this->truncate_laravel_string($value, (int) $fieldMeta[$column]->max_length);
            }
        }

        $payload[$column] = $value;
    }

    private function truncate_laravel_string($value, $length)
    {
        $value = (string) $value;

        if ($length <= 0) {
            return $value;
        }

        if (function_exists('mb_substr')) {
            return mb_substr($value, 0, $length);
        }

        return substr($value, 0, $length);
    }

    /**
     * Change staff status / active / inactive
     * @param  mixed $id     staff id
     * @param  mixed $status status(0/1)
     */
    public function change_staff_status($id, $status)
    {
        $status = hooks()->apply_filters('before_staff_status_change', $status, $id);

        $this->db->where('staffid', $id);
        $this->db->update(db_prefix() . 'staff', [
            'active' => $status,
        ]);

        log_activity('Staff Status Changed [StaffID: ' . $id . ' - Status(Active/Inactive): ' . $status . ']');
        hooks()->do_action('after_staff_status_change', $id);
    }

    public function get_logged_time_data($id = '', $filter_data = [])
    {
        if ($id == '') {
            $id = get_staff_user_id();
        }
        $result['timesheets'] = [];
        $result['total']      = [];
        $result['this_month'] = [];

        $first_day_this_month = date('Y-m-01'); // hard-coded '01' for first day
        $last_day_this_month  = date('Y-m-t 23:59:59');

        $result['last_month'] = [];
        $first_day_last_month = date('Y-m-01', strtotime('-1 MONTH')); // hard-coded '01' for first day
        $last_day_last_month  = date('Y-m-t 23:59:59', strtotime('-1 MONTH'));

        $result['this_week'] = [];
        $first_day_this_week = date('Y-m-d', strtotime('monday this week'));
        $last_day_this_week  = date('Y-m-d 23:59:59', strtotime('sunday this week'));

        $result['last_week'] = [];

        $first_day_last_week = date('Y-m-d', strtotime('monday last week'));
        $last_day_last_week  = date('Y-m-d 23:59:59', strtotime('sunday last week'));

        $this->db->select('task_id,start_time,end_time,staff_id,' . db_prefix() . 'taskstimers.hourly_rate,name,' . db_prefix() . 'taskstimers.id,rel_id,rel_type, billed');
        $this->db->where('staff_id', $id);
        $this->db->join(db_prefix() . 'tasks', db_prefix() . 'tasks.id = ' . db_prefix() . 'taskstimers.task_id', 'left');
        $timers           = $this->db->get(db_prefix() . 'taskstimers')->result_array();
        $_end_time_static = time();

        $filter_period = false;
        if (isset($filter_data['period-from']) && $filter_data['period-from'] != '' && isset($filter_data['period-to']) && $filter_data['period-to'] != '') {
            $filter_period = true;
            $from          = to_sql_date($filter_data['period-from']);
            $from          = date('Y-m-d', strtotime($from));
            $to            = to_sql_date($filter_data['period-to']);
            $to            = date('Y-m-d', strtotime($to));
        }

        foreach ($timers as $timer) {
            $start_date = date('Y-m-d', $timer['start_time']);

            $end_time    = $timer['end_time'];
            $notFinished = false;
            if ($timer['end_time'] == null) {
                $end_time    = $_end_time_static;
                $notFinished = true;
            }

            $total = $end_time - $timer['start_time'];

            $result['total'][]     = $total;
            $timer['total']        = $total;
            $timer['end_time']     = $end_time;
            $timer['not_finished'] = $notFinished;

            if ($start_date >= $first_day_this_month && $start_date <= $last_day_this_month) {
                $result['this_month'][] = $total;
                if (isset($filter_data['this_month']) && $filter_data['this_month'] != '') {
                    $result['timesheets'][$timer['id']] = $timer;
                }
            }
            if ($start_date >= $first_day_last_month && $start_date <= $last_day_last_month) {
                $result['last_month'][] = $total;
                if (isset($filter_data['last_month']) && $filter_data['last_month'] != '') {
                    $result['timesheets'][$timer['id']] = $timer;
                }
            }
            if ($start_date >= $first_day_this_week && $start_date <= $last_day_this_week) {
                $result['this_week'][] = $total;
                if (isset($filter_data['this_week']) && $filter_data['this_week'] != '') {
                    $result['timesheets'][$timer['id']] = $timer;
                }
            }
            if ($start_date >= $first_day_last_week && $start_date <= $last_day_last_week) {
                $result['last_week'][] = $total;
                if (isset($filter_data['last_week']) && $filter_data['last_week'] != '') {
                    $result['timesheets'][$timer['id']] = $timer;
                }
            }

            if ($filter_period == true) {
                if ($start_date >= $from && $start_date <= $to) {
                    $result['timesheets'][$timer['id']] = $timer;
                }
            }
        }
        $result['total']      = array_sum($result['total']);
        $result['this_month'] = array_sum($result['this_month']);
        $result['last_month'] = array_sum($result['last_month']);
        $result['this_week']  = array_sum($result['this_week']);
        $result['last_week']  = array_sum($result['last_week']);

        return $result;
    }
}
