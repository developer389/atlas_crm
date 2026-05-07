<?php

defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('local_app_base_url')) {
    /**
     * Get current request host (without port).
     *
     * @return string
     */
    function local_app_request_host()
    {
        $host = isset($_SERVER['HTTP_HOST']) ? (string) $_SERVER['HTTP_HOST'] : '';
        if ($host === '') {
            return '';
        }

        $parts = explode(':', $host, 2);

        return strtolower(trim((string) $parts[0]));
    }

    /**
     * Check whether the provided host is local.
     *
     * @param string $host
     *
     * @return bool
     */
    function local_app_is_local_host($host)
    {
        $host = strtolower(trim((string) $host));

        return in_array($host, ['localhost', '127.0.0.1', '::1'], true);
    }

    /**
     * Base URL for local companion app.
     *
     * @return string
     */
    function local_app_base_url()
    {
        $baseUrl = defined('LOCAL_APP_BASE_URL') ? LOCAL_APP_BASE_URL : 'http://127.0.0.1:8001/';
        $host = local_app_request_host();

        if (
            $host !== ''
            && local_app_is_local_host($host)
            && defined('LOCAL_APP_BASE_URL_LOCALHOST')
            && trim((string) LOCAL_APP_BASE_URL_LOCALHOST) !== ''
        ) {
            $localParsed = parse_url((string) LOCAL_APP_BASE_URL_LOCALHOST);
            $scheme = isset($localParsed['scheme']) ? $localParsed['scheme'] : 'http';
            $port = isset($localParsed['port']) ? ':' . $localParsed['port'] : '';
            $path = isset($localParsed['path']) ? $localParsed['path'] : '';
            $baseUrl = $scheme . '://' . $host . $port . $path;
        }

        return rtrim($baseUrl, '/') . '/';
    }
}

if (!function_exists('local_app_url')) {
    /**
     * Build local app URL.
     *
     * @param string $path
     *
     * @return string
     */
    function local_app_url($path = '')
    {
        $path = ltrim((string) $path, '/');
        if ($path === '') {
            return local_app_base_url();
        }

        return local_app_base_url() . $path;
    }
}

if (!function_exists('local_app_route_map')) {
    /**
     * Whitelisted local app routes used by CRM menu.
     *
     * @return array
     */
    function local_app_route_map()
    {
        return [
            'master_list'        => 'master-list',
            'item_master'        => 'item-master',
            'fabric_master'      => 'fabric_master',
            'order_entry'        => 'order-entry',
            'order_entry_master' => 'order-entry-master',
            'planning'           => 'planning-list',
            'order_po'           => 'orderpo_list',
            'po_inward'          => 'yarninward_list',
            'dc_outward'         => 'dc_outward_list',
            'dc_outward_list'    => 'dc_out_list',
            'dc_inward'          => 'dc_inward_list',
            'dc_inward_list'     => 'dc_inward_list',
            'general_po'            => 'generalconfirmpo',
            'general_po_inward'     => 'generalpo_inward_list',
            'internal_store_dc'     => 'store-dc',
            'external_store_dc'     => 'store-dc?mode=external',
            'general_dc'     => 'general-dc',
            'open_internal_dc'     => 'store-dc/open',
            'open_external_dc'     => 'store-dc/open?mode=external',
            'internal_receipt'     => 'store-dc/receipt/internal',
            'external_receipt'     => 'store-dc/receipt/external',
            'general_receipt'     => 'store-dc/receipt/general',
            'billinward'     => 'billinward',
            'purchaseinvoice'     => 'purchaseinvoice',
            'processinvoice_list'     => 'processinvoice_list',
            'generalinvoice'     => 'generalinvoice',
            'order_report'     => 'order-report',
            'overall_report'     => 'overall-order-report-new',
            'budget_report'     => 'budget-report-new',
            'pl_report'     => 'pnl-report',
            'ta_report'     => 'ta-all-report',
            'bom_report'     => 'ordersummary1',
            'bill_inward_report'     => 'bill-inward-report',
            'process_order_status'     => 'process-order-status-report',
            'tracking'     => 'tracking',
            'purchase_order_report'     => 'purchase-order-report',
            'goods_receipt'     => 'goods-receipt-report',
            'stock_transfer_report'     => 'stock-transfer-report',
			'general_setting' => 'general-settings',
        'system_setting'  => 'system-settings',
        'support'  => 'chat',
        ];
    }
}

if (!function_exists('local_app_route_path')) {
    /**
     * Resolve local app path from route key.
     *
     * @param string $key
     *
     * @return string|null
     */
    function local_app_route_path($key)
    {
        $key = strtolower(trim((string) $key));
        $map = local_app_route_map();

        return isset($map[$key]) ? $map[$key] : null;
    }
}

if (!function_exists('local_app_access_url')) {
    /**
     * Internal protected URL to reach local app.
     * Goes through admin controller login checks first.
     *
     * @param string $key
     *
     * @return string
     */
    function local_app_access_url($key)
    {
        return admin_url('utilities/local_app/' . rawurlencode(trim((string) $key)));
    }
}

if (!function_exists('local_app_url_with_token')) {
    /**
     * Build local app URL and append ERP SSO token if available.
     *
     * @param string $path
     *
     * @return string
     */
    function local_app_url_with_token($path = '')
    {
        $url = local_app_url($path);
        $CI  = &get_instance();

        if (!isset($CI->session)) {
            return $url;
        }

        $token = (string) $CI->session->userdata('erp_sso_token');

        if ($token === '' && function_exists('get_staff_user_id')) {
            $staffId = get_staff_user_id();
            if (!empty($staffId) && local_app_issue_sso_token($staffId)) {
                $token = (string) $CI->session->userdata('erp_sso_token');
            }
        }

        if ($token === '') {
            return $url;
        }

        $separator = strpos($url, '?') === false ? '?' : '&';

        return $url . $separator . 'token=' . rawurlencode($token);
    }
}
if (!function_exists('local_app_sso_cookie_name')) {
    /**
     * Cookie name used for Laravel SSO token.
     *
     * @return string
     */
    function local_app_sso_cookie_name()
    {
        return 'erp_sso_token';
    }
}
if (!function_exists('local_app_issue_sso_token')) {
    /**
     * Issue and store ERP SSO token for Laravel URL forwarding.
     *
     * @param int|string|null $staffId
     *
     * @return bool
     */
    function local_app_issue_sso_token($staffId = null)
    {
        $CI = &get_instance();

        if (!isset($CI->session)) {
            return false;
        }

        if ($staffId === null && function_exists('get_staff_user_id')) {
            $staffId = get_staff_user_id();
        }

        if (empty($staffId)) {
            return false;
        }

        try {
            $random = bin2hex(random_bytes(16));
        } catch (Exception $e) {
            $random = sha1(uniqid((string) mt_rand(), true));
        }

        $tokenPayload = (string) $staffId . '|' . (string) time() . '|' . $random;
        $secret       = defined('APP_ENC_KEY') ? APP_ENC_KEY : 'erp-local-app-sso';
        $token        = hash_hmac('sha256', $tokenPayload, $secret);

        $CI->session->set_userdata('erp_sso_token', $token);

        return true;
    }
}
