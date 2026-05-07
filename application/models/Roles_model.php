<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Roles_model extends App_Model
{
    /**
     * Add new employee role
     * @param mixed $data
     */
    public function add($data)
    {
        $permissions = [];
        if (isset($data['permissions']) && is_array($data['permissions'])) {
            $permissions = $data['permissions'];
        }

        $data['permissions'] = serialize($permissions);

        $this->db->insert(db_prefix() . 'roles', $data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {
            $this->sync_role_menu_rights($insert_id, $permissions);
            log_activity('New Role Added [ID: ' . $insert_id . '.' . $data['name'] . ']');

            return $insert_id;
        }

        return false;
    }

    /**
     * Update employee role
     * @param  array $data role data
     * @param  mixed $id   role id
     * @return boolean
     */
    public function update($data, $id)
    {
        $affectedRows = 0;
        $permissions  = [];
        if (isset($data['permissions']) && is_array($data['permissions'])) {
            $permissions = $data['permissions'];
        }

        $data['permissions'] = serialize($permissions);

        $update_staff_permissions = false;
        if (isset($data['update_staff_permissions'])) {
            $update_staff_permissions = true;
            unset($data['update_staff_permissions']);
        }

        $this->db->where('roleid', $id);
        $this->db->update(db_prefix() . 'roles', $data);

        if ($this->db->affected_rows() > 0) {
            $affectedRows++;
        }

        if ($this->sync_role_menu_rights($id, $permissions)) {
            $affectedRows++;
        }

        if ($update_staff_permissions == true) {
            $this->load->model('staff_model');

            $staff = $this->staff_model->get('', [
                'role' => $id,
            ]);

            foreach ($staff as $member) {
                if ($this->staff_model->update_permissions($permissions, $member['staffid'])) {
                    $affectedRows++;
                }
            }
        }

        if ($affectedRows > 0) {
            log_activity('Role Updated [ID: ' . $id . ', Name: ' . $data['name'] . ']');

            return true;
        }

        return false;
    }

    /**
     * Sync selected role permissions into laravel menu rights table.
     *
     * @param int   $role_id
     * @param array $permissions
     *
     * @return bool
     */
    private function sync_role_menu_rights($role_id, array $permissions)
    {
        $laravelDB = $this->load->database('laravel_db', true);
        $rightsTable = $this->resolve_menu_rights_table($laravelDB);

        if (!$rightsTable) {
            return false;
        }

        $map = $this->role_menu_rights_map();
        $targetSubMenus = [];
        foreach ($map as $ids) {
            $targetSubMenus[] = (int) $ids['sub_menu'];
        }

        $changed = false;
        
        // Delete only the mapped rows for this role to avoid touching unrelated records.
        if (!empty($targetSubMenus)) {
            $laravelDB->where('user_type_id', (string) $role_id);
            $laravelDB->where_in('sub_menu', $targetSubMenus);
            $laravelDB->delete($rightsTable);

            if ($laravelDB->affected_rows() > 0) {
                $changed = true;
            }
        }

        $batch = [];
        foreach ($map as $feature => $ids) {
            if (!isset($permissions[$feature]) || !is_array($permissions[$feature])) {
                continue;
            }

            $caps = $permissions[$feature];
            $batch[] = [
                'user_type_id'  => (string) $role_id,
                'main_menu'     => (int) $ids['main_menu'],
                'sub_menu'      => (int) $ids['sub_menu'],
                'create_option' => in_array('create', $caps, true) ? 1 : 0,
                'view_option'   => in_array('view', $caps, true) ? 1 : 0,
                'delete_option' => in_array('delete', $caps, true) ? 1 : 0,
                'edit_option'   => in_array('edit', $caps, true) ? 1 : 0,
                'print_option'  => 0,
            ];
        }

        if (!empty($batch)) {
            $laravelDB->insert_batch($rightsTable, $batch);

            if ($laravelDB->affected_rows() > 0) {
                $changed = true;
            }
        }

        return $changed;
    }

    /**
     * Support both possible table names.
     *
     * @param CI_DB_query_builder $db
     *
     * @return string|null
     */
    private function resolve_menu_rights_table($db)
    {
        if ($db->table_exists('menu_new_rights')) {
            return 'menu_new_rights';
        }

        if ($db->table_exists('menu_rights_new')) {
            return 'menu_rights_new';
        }

        return null;
    }

    /**
     * Feature slug => [main_menu, sub_menu] mapping from your new_main_menu/sub_menu_new.
     *
     * @return array
     */
    private function role_menu_rights_map()
    {
        return [
            'master_list'           => ['main_menu' => 2,  'sub_menu' => 1],
            'item_master'           => ['main_menu' => 2,  'sub_menu' => 2],
            'fabric_master'         => ['main_menu' => 2,  'sub_menu' => 3],
            'order_entry'           => ['main_menu' => 3,  'sub_menu' => 4],
            'planning'              => ['main_menu' => 3,  'sub_menu' => 5],
            'order_po'              => ['main_menu' => 4,  'sub_menu' => 6],
            'po_inward'             => ['main_menu' => 4,  'sub_menu' => 7],
            'dc_outward_list'       => ['main_menu' => 5,  'sub_menu' => 8],
            'dc_inward_list'        => ['main_menu' => 6,  'sub_menu' => 9],
            'general_po'            => ['main_menu' => 7,  'sub_menu' => 10],
            'general_po_inward'     => ['main_menu' => 7,  'sub_menu' => 11],
            'internal_store_dc'     => ['main_menu' => 8,  'sub_menu' => 12],
            'external_store_dc'     => ['main_menu' => 8,  'sub_menu' => 13],
            'general_dc'            => ['main_menu' => 8,  'sub_menu' => 14],
            'open_internal_dc'      => ['main_menu' => 8,  'sub_menu' => 15],
            'open_external_dc'      => ['main_menu' => 8,  'sub_menu' => 16],
            'internal_receipt'      => ['main_menu' => 8,  'sub_menu' => 17],
            'external_receipt'      => ['main_menu' => 8,  'sub_menu' => 18],
            'general_receipt'       => ['main_menu' => 8,  'sub_menu' => 19],
            'bill_inward'           => ['main_menu' => 9,  'sub_menu' => 20],
            'purchase_invoice'      => ['main_menu' => 9,  'sub_menu' => 21],
            'process_invoice'       => ['main_menu' => 9,  'sub_menu' => 22],
            'general_invoice'       => ['main_menu' => 9,  'sub_menu' => 23],
            'order_report'          => ['main_menu' => 10, 'sub_menu' => 24],
            'overall_report'        => ['main_menu' => 10, 'sub_menu' => 25],
            'budget_report'         => ['main_menu' => 10, 'sub_menu' => 26],
            'ta_report'             => ['main_menu' => 10, 'sub_menu' => 27],
            'bom_report'            => ['main_menu' => 10, 'sub_menu' => 28],
            'settingsmenu'          => ['main_menu' => 11, 'sub_menu' => 29],
        ];
    }

    /**
     * Get employee role by id
     * @param  mixed $id Optional role id
     * @return mixed     array if not id passed else object
     */
    public function get($id = '')
    {
        if (is_numeric($id)) {

            $role = $this->app_object_cache->get('role-' . $id);

            if ($role) {
                return $role;
            }

            $this->db->where('roleid', $id);

            $role              = $this->db->get(db_prefix() . 'roles')->row();
            $role->permissions = !empty($role->permissions) ? unserialize($role->permissions) : [];

            $this->app_object_cache->add('role-' . $id, $role);

            return $role;
        }

        return $this->db->get(db_prefix() . 'roles')->result_array();
    }

    /**
     * Delete employee role
     * @param  mixed $id role id
     * @return mixed
     */
    public function delete($id)
    {
        $current = $this->get($id);

        // Check first if role is used in table
        if (is_reference_in_table('role', db_prefix() . 'staff', $id)) {
            return [
                'referenced' => true,
            ];
        }

        $affectedRows = 0;
        $this->db->where('roleid', $id);
        $this->db->delete(db_prefix() . 'roles');

        if ($this->db->affected_rows() > 0) {
            $affectedRows++;
        }

        if ($affectedRows > 0) {
            log_activity('Role Deleted [ID: ' . $id);

            return true;
        }

        return false;
    }

    public function get_contact_permissions($id)
    {
        $this->db->where('userid', $id);

        return $this->db->get(db_prefix() . 'contact_permissions')->result_array();
    }

    public function get_role_staff($role_id)
    {
        $this->db->where('role', $role_id);

        return $this->db->get(db_prefix() . 'staff')->result_array();
    }
}
