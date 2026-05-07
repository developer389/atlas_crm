<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Settings_model extends App_Model
{
    private $encrypted_fields = ['smtp_password', 'microsoft_mail_client_secret', 'google_mail_client_secret'];
    private $laravel_general_settings_columns = null;
    private $laravel_general_settings_public_paths = null;
    private $laravel_general_settings_storage_directory = null;

    public function __construct()
    {
        parent::__construct();
        $payment_gateways = $this->payment_modes_model->get_payment_gateways(true);
        foreach ($payment_gateways as $gateway) {
            $settings = $gateway['instance']->getSettings();
            foreach ($settings as $option) {
                if (isset($option['encrypted']) && $option['encrypted'] == true) {
                    array_push($this->encrypted_fields, $option['name']);
                }
            }
        }
    }

    /**
     * Update all settings
     * @param  array $data all settings
     * @return integer
     */
    public function update($data)
    {
        $original_encrypted_fields = [];
        foreach ($this->encrypted_fields as $ef) {
            $original_encrypted_fields[$ef] = get_option($ef);
        }
        $affectedRows = 0;
        $data         = hooks()->apply_filters('before_settings_updated', $data);

        if (isset($data['tags'])) {
            $tagsExists = false;
            foreach ($data['tags'] as $id => $name) {
                $this->db->where('name', $name);
                $this->db->where('id !=', $id);
                $tag = $this->db->get('tags')->row();
                if (!$tag) {
                    $this->db->where('id', $id);
                    $this->db->update(db_prefix() . 'tags', ['name' => $name]);
                    $affectedRows += $this->db->affected_rows();
                } else {
                    $tagsExists = true;
                }
            }

            if ($tagsExists) {
                set_alert('warning', _l('tags_update_replace_warning'));

                return false;
            }

            return (bool) $affectedRows;
        }
        if (!isset($data['settings']['default_tax']) && isset($data['finance_settings'])) {
            $data['settings']['default_tax'] = [];
        }
        $all_settings_looped = [];
        foreach ($data['settings'] as $name => $val) {
            // Do not trim thousand separator option
            // There is an option of white space there and if will be trimmed wont work as configured
            if (is_string($val) && $name != 'thousand_separator') {
                $val = trim($val);
            }

            array_push($all_settings_looped, $name);

            $hook_data['name']  = $name;
            $hook_data['value'] = $val;
            $hook_data          = hooks()->apply_filters('before_single_setting_updated_in_loop', $hook_data);
            $name               = $hook_data['name'];
            $val                = $hook_data['value'];

            if ($name == 'default_contact_permissions') {
                $val = serialize($val);
            } elseif ($name == 'lead_unique_validation') {
                $val = json_encode($val);
            } elseif ($name == 'required_register_fields') {
                $val = json_encode($val);
            } elseif ($name == 'visible_customer_profile_tabs') {
                if ($val == '') {
                    $val = 'all';
                } else {
                    $tabs           = get_customer_profile_tabs();
                    $newVisibleTabs = [];
                    foreach ($tabs as $tabKey => $tab) {
                        $newVisibleTabs[$tabKey] = in_array($tabKey, $val);
                    }
                    $val = serialize($newVisibleTabs);
                }
            } elseif ($name == 'email_signature') {
                $val = html_entity_decode($val);

                if ($val == strip_tags($val)) {
                    // not contains HTML, add break lines
                    $val = nl2br_save_html($val);
                }
            } elseif ($name == 'email_header' || $name == 'email_footer') {
                $val = html_entity_decode($val);
            } elseif ($name == 'default_tax') {
                $val = array_filter($val, function ($value) {
                    return $value !== '';
                });
                $val = serialize($val);
            } elseif ($name == 'company_info_format' || $name == 'customer_info_format' || $name == 'proposal_info_format' || strpos($name, 'sms_trigger_') !== false) {
                $val = strip_tags($val);
                $val = nl2br($val);
            } elseif (in_array($name, $this->encrypted_fields)) {
                // Check if not empty $val password
                // Get original
                // Decrypt original
                // Compare with $val password
                // If equal unset
                // If not encrypt and save
                if (!empty($val)) {
                    $or_decrypted = $this->encryption->decrypt($original_encrypted_fields[$name]);
                    if ($or_decrypted == $val) {
                        continue;
                    }
                    $val = $this->encryption->encrypt($val);
                }
            } elseif ($name == 'staff_notify_completed_but_not_billed_tasks' || $name == 'reminder_for_completed_but_not_billed_tasks_days') {
                $val = json_encode($val);
            }

            if (update_option($name, $val)) {
                $affectedRows++;
                if ($name == 'save_last_order_for_tables') {
                    $this->db->query('DELETE FROM ' . db_prefix() . 'user_meta where meta_key like "%-table-last-order"');
                }
            }
        }

        // Contact permission default none
        if (!in_array('default_contact_permissions', $all_settings_looped)
                && in_array('customer_settings', $all_settings_looped)) {
            $this->db->where('name', 'default_contact_permissions');
            $this->db->update(db_prefix() . 'options', [
                'value' => serialize([]),
            ]);
            if ($this->db->affected_rows() > 0) {
                $affectedRows++;
            }
        } 
        
        // Required register fields, nothing selected
        if (!in_array('required_register_fields', $all_settings_looped)
                && in_array('customer_settings', $all_settings_looped)) {
            $this->db->where('name', 'required_register_fields');
            $this->db->update(db_prefix() . 'options', [
                'value' => json_encode([]),
            ]);
            if ($this->db->affected_rows() > 0) {
                $affectedRows++;
            }
        } 
        
        if (!in_array('visible_customer_profile_tabs', $all_settings_looped)
                && in_array('customer_settings', $all_settings_looped)) {
            $this->db->where('name', 'visible_customer_profile_tabs');
            $this->db->update(db_prefix() . 'options', [
                'value' => 'all',
            ]);
            if ($this->db->affected_rows() > 0) {
                $affectedRows++;
            }
        } 
        
        if (!in_array('lead_unique_validation', $all_settings_looped)
                && in_array('_leads_settings', $all_settings_looped)) {
            $this->db->where('name', 'lead_unique_validation');
            $this->db->update(db_prefix() . 'options', [
                'value' => json_encode([]),
            ]);
            if ($this->db->affected_rows() > 0) {
                $affectedRows++;
            }
        }

        if (isset($data['custom_fields'])) {
            if (handle_custom_fields_post(0, $data['custom_fields'])) {
                $affectedRows++;
            }
        }

        if ($this->sync_laravel_general_settings($data)) {
            $affectedRows++;
        }

        return $affectedRows;
    }

    public function add_new_company_pdf_field($data)
    {
        $field = 'custom_company_field_' . trim($data['field']);
        $field = preg_replace('/\s+/', '_', $field);
        if (add_option($field, $data['value'])) {
            return true;
        }

        return false;
    }

    /**
     * Mirror CRM settings into laravel_db.general_settings without
     * affecting the existing Perfex options flow.
     *
     * @param array $data
     *
     * @return bool
     */
    private function sync_laravel_general_settings($data)
    {
        try {
            $laravelDb = $this->load->database('laravel_db', true);

            if (!$laravelDb || !$laravelDb->table_exists('general_settings')) {
                return false;
            }

            $columns  = $this->get_laravel_general_settings_columns($laravelDb);
            $settings = isset($data['settings']) && is_array($data['settings']) ? $data['settings'] : [];
            $payload  = $this->build_laravel_general_settings_payload($settings, $columns);

            if (empty($payload)) {
                return false;
            }

            $row = $laravelDb->order_by('id', 'asc')->get('general_settings', 1)->row_array();
            $now = date('Y-m-d H:i:s');

            if (in_array('updated_at', $columns, true)) {
                $payload['updated_at'] = $now;
            }

            if ($row) {
                $laravelDb->where('id', $row['id']);
                $laravelDb->update('general_settings', $payload);

                return $laravelDb->affected_rows() > 0;
            }

            if (in_array('created_at', $columns, true)) {
                $payload['created_at'] = $now;
            }

            $laravelDb->insert('general_settings', $payload);

            return $laravelDb->affected_rows() > 0;
        } catch (Throwable $e) {
            log_message('error', 'Failed syncing laravel general settings: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * @param CI_DB_query_builder $laravelDb
     *
     * @return array
     */
    private function get_laravel_general_settings_columns($laravelDb)
    {
        if ($this->laravel_general_settings_columns !== null) {
            return $this->laravel_general_settings_columns;
        }

        $this->laravel_general_settings_columns = $laravelDb->list_fields('general_settings');

        return $this->laravel_general_settings_columns;
    }

    /**
     * @param array $settings
     * @param array $columns
     *
     * @return array
     */
    private function build_laravel_general_settings_payload(array $settings, array $columns)
    {
        $payload = [];

        // Direct field sync for future custom forms that already post
        // general_settings column names.
        foreach ($settings as $name => $value) {
            if (in_array($name, $columns, true)) {
                $payload[$name] = $this->normalize_laravel_general_settings_value($name, $value);
            }
        }

        $mappedValues = [
            'general_company_name'     => $this->resolve_laravel_general_settings_value($settings, ['general_company_name', 'companyname'], ['companyname']),
            'company_name'             => $this->resolve_laravel_general_settings_value($settings, ['company_name', 'invoice_company_name', 'companyname'], ['invoice_company_name', 'companyname']),
            'company_city'             => $this->resolve_laravel_general_settings_value($settings, ['company_city', 'invoice_company_city'], ['invoice_company_city']),
            'company_state'            => $this->resolve_laravel_general_settings_value($settings, ['company_state'], ['company_state']),
            'company_country'          => $this->resolve_laravel_general_settings_value($settings, ['company_country', 'invoice_company_country_code'], ['invoice_company_country_code']),
            'company_pincode'          => $this->resolve_laravel_general_settings_value($settings, ['company_pincode', 'invoice_company_postal_code'], ['invoice_company_postal_code']),
            'company_phone'            => $this->resolve_laravel_general_settings_value($settings, ['company_phone', 'invoice_company_phonenumber'], ['invoice_company_phonenumber']),
            'company_gstin'            => $this->resolve_laravel_general_settings_value($settings, ['company_gstin', 'company_vat'], ['company_vat']),
            'company_address'          => $this->resolve_laravel_general_settings_value($settings, ['company_address', 'invoice_company_address'], ['invoice_company_address']),
            'dc_invoice_prefix'        => $this->resolve_laravel_general_settings_value($settings, ['dc_invoice_prefix'], ['dc_invoice_prefix']),
            'dc_next_invoice_number'   => $this->resolve_laravel_general_settings_value($settings, ['dc_next_invoice_number'], ['dc_next_invoice_number']),
            'dc_invoice_due_days'      => $this->resolve_laravel_general_settings_value($settings, ['dc_invoice_due_days'], ['dc_invoice_due_days']),
            'dc_inward_invoice_prefix' => $this->resolve_laravel_general_settings_value($settings, ['dc_inward_invoice_prefix'], ['dc_inward_invoice_prefix']),
            'dc_inward_next_invoice_number' => $this->resolve_laravel_general_settings_value($settings, ['dc_inward_next_invoice_number'], ['dc_inward_next_invoice_number']),
            'dc_inward_invoice_due_days'    => $this->resolve_laravel_general_settings_value($settings, ['dc_inward_invoice_due_days'], ['dc_inward_invoice_due_days']),
            'session_timeout'          => $this->resolve_laravel_general_settings_value($settings, ['session_timeout'], ['session_timeout']),
            'max_login_attempts'       => $this->resolve_laravel_general_settings_value($settings, ['max_login_attempts'], ['max_login_attempts']),
            'password_expiry_days'     => $this->resolve_laravel_general_settings_value($settings, ['password_expiry_days'], ['password_expiry_days']),
            'two_factor_authentication' => $this->resolve_laravel_general_settings_value($settings, ['two_factor_authentication'], ['two_factor_authentication']),
            'template_display_customizer' => $this->resolve_laravel_general_settings_value($settings, ['template_display_customizer', 'display_customizer'], ['template_display_customizer']),
            'template_default_theme'      => $this->resolve_laravel_general_settings_value($settings, ['template_default_theme', 'default_theme'], ['template_default_theme']),
            'template_default_skin'       => $this->resolve_laravel_general_settings_value($settings, ['template_default_skin', 'default_skin'], ['template_default_skin']),
            'template_semi_dark'          => $this->resolve_laravel_general_settings_value($settings, ['template_semi_dark', 'default_semi_dark'], ['template_semi_dark']),
            'template_content_layout'     => $this->resolve_laravel_general_settings_value($settings, ['template_content_layout', 'default_content_layout'], ['template_content_layout']),
            'template_navbar_type'        => $this->resolve_laravel_general_settings_value($settings, ['template_navbar_type', 'default_navbar_type'], ['template_navbar_type']),
            'template_menu_collapsed'     => $this->resolve_laravel_general_settings_value($settings, ['template_menu_collapsed', 'default_menu_collapsed'], ['template_menu_collapsed']),
            'template_text_direction'     => $this->resolve_laravel_general_settings_value($settings, ['template_text_direction', 'default_text_dir'], ['template_text_direction']),
            'template_header_type'        => $this->resolve_laravel_general_settings_value($settings, ['template_header_type', 'default_header_type'], ['template_header_type']),
            'template_footer_fixed'       => $this->resolve_laravel_general_settings_value($settings, ['template_footer_fixed', 'default_footer_fixed'], ['template_footer_fixed']),
        ];

        foreach ($mappedValues as $column => $value) {
            if (!in_array($column, $columns, true) || $value === null) {
                continue;
            }

            $payload[$column] = $this->normalize_laravel_general_settings_value($column, $value);
        }

        if (in_array('tab_logo', $columns, true)) {
            $tabLogo = $this->build_laravel_general_settings_logo_value(get_option('company_logo'));
            if ($tabLogo !== null) {
                $payload['tab_logo'] = $tabLogo;
            }
        }

        if (in_array('sidebar_logo', $columns, true)) {
            $sidebarLogo = $this->build_laravel_general_settings_logo_value(get_option('company_logo_dark'));
            if ($sidebarLogo === null) {
                $sidebarLogo = $this->build_laravel_general_settings_logo_value(get_option('company_logo'));
            }
            if ($sidebarLogo !== null) {
                $payload['sidebar_logo'] = $sidebarLogo;
            }
        }

        return $payload;
    }

    /**
     * @param array $settings
     * @param array $postedKeys
     * @param array $optionKeys
     *
     * @return mixed
     */
    private function resolve_laravel_general_settings_value(array $settings, array $postedKeys, array $optionKeys = [])
    {
        foreach ($postedKeys as $key) {
            if (array_key_exists($key, $settings)) {
                return $settings[$key];
            }
        }

        foreach ($optionKeys as $key) {
            $value = get_option($key);

            if ($value !== '') {
                return $value;
            }
        }

        return null;
    }

    /**
     * @param string $column
     * @param mixed  $value
     *
     * @return mixed
     */
    private function normalize_laravel_general_settings_value($column, $value)
    {
        $booleanColumns = [
            'two_factor_authentication',
            'template_display_customizer',
            'template_semi_dark',
            'template_menu_collapsed',
            'template_footer_fixed',
        ];

        $integerColumns = [
            'company_state',
            'dc_next_invoice_number',
            'dc_invoice_due_days',
            'dc_inward_next_invoice_number',
            'dc_inward_invoice_due_days',
            'session_timeout',
            'max_login_attempts',
            'password_expiry_days',
            'template_default_skin',
        ];

        if (is_string($value)) {
            $value = trim($value);
        }

        if (in_array($column, $booleanColumns, true)) {
            if ($value === '' || $value === null) {
                return 0;
            }

            return in_array(strtolower((string) $value), ['1', 'true', 'enabled', 'on', 'yes'], true) ? 1 : 0;
        }

        if (in_array($column, $integerColumns, true)) {
            if ($value === '' || $value === null) {
                return null;
            }

            return (int) $value;
        }

        return $value;
    }

    /**
     * @param string|null $fileName
     *
     * @return string|null
     */
    private function build_laravel_general_settings_logo_value($fileName)
    {
        $fileName = trim((string) $fileName);

        if ($fileName === '') {
            return null;
        }

        $normalizedFileName = basename($fileName);
        $sourcePath         = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'company' . DIRECTORY_SEPARATOR . $normalizedFileName;

        if (!is_file($sourcePath)) {
            return null;
        }

        $targetPaths = $this->get_laravel_general_settings_logo_target_paths($normalizedFileName);

        if (empty($targetPaths)) {
            return null;
        }

        $copied = false;

        foreach ($targetPaths as $targetPath) {
            if ($this->copy_laravel_general_settings_logo($sourcePath, $targetPath)) {
                $copied = true;
            }
        }

        if (!$copied) {
            return null;
        }

        return $this->get_laravel_general_settings_logo_relative_path($normalizedFileName);
    }

    /**
     * @param string $sourcePath
     * @param string $targetPath
     *
     * @return bool
     */
    private function copy_laravel_general_settings_logo($sourcePath, $targetPath)
    {
        $targetDirectory = dirname($targetPath);

        if (!is_dir($targetDirectory) && !mkdir($targetDirectory, 0755, true) && !is_dir($targetDirectory)) {
            log_message('error', 'Failed creating laravel general settings logo directory: ' . $targetDirectory);

            return false;
        }

        if (!@copy($sourcePath, $targetPath)) {
            log_message('error', 'Failed copying logo to laravel storage path: ' . $targetPath);

            return false;
        }

        return true;
    }

    /**
     * @param string $fileName
     *
     * @return array
     */
    private function get_laravel_general_settings_logo_target_paths($fileName)
    {
        $overridePath = $this->get_laravel_general_settings_logo_override_path();

        if ($overridePath !== null) {
            return [
                $overridePath . DIRECTORY_SEPARATOR . basename($fileName),
            ];
        }

        $paths        = [];
        $storageDir   = $this->get_laravel_general_settings_storage_directory();
        $appPaths     = $this->get_laravel_general_settings_app_paths();
        $normalized   = basename($fileName);

        foreach ($appPaths as $appPath) {
            $paths[] = rtrim($appPath, '\\/')
                . DIRECTORY_SEPARATOR . 'storage'
                . DIRECTORY_SEPARATOR . 'app'
                . DIRECTORY_SEPARATOR . 'public'
                . DIRECTORY_SEPARATOR . $storageDir
                . DIRECTORY_SEPARATOR . 'logos'
                . DIRECTORY_SEPARATOR . $normalized;
        }

        return array_values(array_unique($paths));
    }

    /**
     * @return string|null
     */
    private function get_laravel_general_settings_logo_override_path()
    {
        if (!defined('LARAVEL_GENERAL_SETTINGS_LOGO_PATH')) {
            return null;
        }

        $overridePath = trim((string) LARAVEL_GENERAL_SETTINGS_LOGO_PATH);

        if ($overridePath === '') {
            return null;
        }

        if ($this->is_absolute_laravel_general_settings_path($overridePath)) {
            return rtrim($overridePath, '\\/');
        }

        $basePath = dirname(rtrim(FCPATH, '\\/'));

        return rtrim(
            $basePath . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $overridePath),
            '\\/'
        );
    }

    /**
     * @param string $path
     *
     * @return bool
     */
    private function is_absolute_laravel_general_settings_path($path)
    {
        $path = trim((string) $path);

        if ($path === '') {
            return false;
        }

        if ($path[0] === '/' || $path[0] === '\\') {
            return true;
        }

        return (bool) preg_match('/^[A-Za-z]:[\\\\\\/]/', $path);
    }

    /**
     * @param string $fileName
     *
     * @return string
     */
    private function get_laravel_general_settings_logo_relative_path($fileName)
    {
        return $this->get_laravel_general_settings_storage_directory()
            . '/logos/'
            . basename($fileName);
    }

    /**
     * @return array
     */
    private function get_laravel_general_settings_app_paths()
    {
        if ($this->laravel_general_settings_public_paths !== null) {
            return $this->laravel_general_settings_public_paths;
        }

        $paths       = [];
        $htdocsPath  = dirname(rtrim(FCPATH, '\\/'));
        $directories = @scandir($htdocsPath);

        if (is_array($directories)) {
            foreach ($directories as $directory) {
                if ($directory === '.' || $directory === '..') {
                    continue;
                }

                $candidateRoot = $htdocsPath . DIRECTORY_SEPARATOR . $directory;

                if (!is_dir($candidateRoot)) {
                    continue;
                }

                if (!is_file($candidateRoot . DIRECTORY_SEPARATOR . 'artisan')) {
                    continue;
                }

                if (!is_file($candidateRoot . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'filesystems.php')) {
                    continue;
                }

                $paths[] = $candidateRoot;
            }
        }

        $this->laravel_general_settings_public_paths = array_values(array_unique($paths));

        return $this->laravel_general_settings_public_paths;
    }

    /**
     * @return string
     */
    private function get_laravel_general_settings_storage_directory()
    {
        if ($this->laravel_general_settings_storage_directory !== null) {
            return $this->laravel_general_settings_storage_directory;
        }

        $directoryCandidates = ['general-settings', 'general-setting'];
        $overridePath        = $this->get_laravel_general_settings_logo_override_path();

        if ($overridePath !== null) {
            $directoryName = basename(dirname($overridePath));

            if (in_array($directoryName, $directoryCandidates, true)) {
                $this->laravel_general_settings_storage_directory = $directoryName;

                return $this->laravel_general_settings_storage_directory;
            }
        }

        foreach ($this->get_laravel_general_settings_app_paths() as $appPath) {
            foreach ($directoryCandidates as $directoryName) {
                $baseStoragePath = rtrim($appPath, '\\/')
                    . DIRECTORY_SEPARATOR . 'storage'
                    . DIRECTORY_SEPARATOR . 'app'
                    . DIRECTORY_SEPARATOR . 'public'
                    . DIRECTORY_SEPARATOR . $directoryName;

                $publicStoragePath = rtrim($appPath, '\\/')
                    . DIRECTORY_SEPARATOR . 'public'
                    . DIRECTORY_SEPARATOR . 'storage'
                    . DIRECTORY_SEPARATOR . $directoryName;

                if (
                    is_dir($baseStoragePath)
                    || is_dir($baseStoragePath . DIRECTORY_SEPARATOR . 'logos')
                    || is_dir($publicStoragePath)
                    || is_dir($publicStoragePath . DIRECTORY_SEPARATOR . 'logos')
                ) {
                    $this->laravel_general_settings_storage_directory = $directoryName;

                    return $this->laravel_general_settings_storage_directory;
                }
            }
        }

        $this->laravel_general_settings_storage_directory = 'general-settings';

        return $this->laravel_general_settings_storage_directory;
    }
}
