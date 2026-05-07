<?php

defined('BASEPATH') or exit('No direct script access allowed');

function app_init_admin_sidebar_menu_items()
{
    $CI = &get_instance();

    $CI->app_menu->add_sidebar_menu_item('dashboard', [
        'name'     => _l('als_dashboard'),
        'href'     => admin_url(),
        'position' => 1,
        'icon'     => 'fa-regular fa-object-group',
        'badge'    => [],
    ]);

// =======================
// Parent Menu - Merch
// =======================

$CI->app_menu->add_sidebar_menu_item('merchmenu', [
    'name'     => 'Merch',
    'href'     => local_app_access_url('order_entry'),
    'icon'     => 'fa fa-shopping-bag',
    'position' => 35,
]);

$CI->app_menu->add_sidebar_children_item('merchmenu', [
    'slug' => 'order_entry',
    'name' => 'Order Entry',
    'href' => local_app_access_url('order_entry_master'),
    'icon' => 'fa fa-cart-plus',
]);

$CI->app_menu->add_sidebar_children_item('merchmenu', [
    'slug' => 'planning',
    'name' => 'Planning',
    'href' => local_app_access_url('planning'),
    'icon' => 'fa fa-calendar-check',
]);
// =======================
// Parent Menu - Order PO
// =======================
// =======================
// Parent Menu - Order PO
// =======================
$CI->app_menu->add_sidebar_menu_item('orderpomenu', [
    'name'     => 'Order PO',
    'href'     => local_app_access_url('order_po'),
    'icon'     => 'fas fa-file-invoice',  // FA5 icon
    'position' => 38,
]);

// Child 1 - Order PO
$CI->app_menu->add_sidebar_children_item('orderpomenu', [
    'slug' => 'order_po',
    'name' => 'Order PO',
    'href' => local_app_access_url('order_po'),
    'icon' => 'fas fa-file-invoice',
]);

// Child 2 - PO Inward
$CI->app_menu->add_sidebar_children_item('orderpomenu', [
    'slug' => 'po_inward',
    'name' => 'PO Inward',
    'href' => local_app_access_url('po_inward'),
    'icon' => 'fas fa-dolly-flatbed',  // Better inward/receiving icon
]);

// =======================
// Parent Menu - DC Outward
// =======================
$CI->app_menu->add_sidebar_menu_item('dcoutwardmenu', [
    'name'     => 'DC Outward',
    'href'     => local_app_access_url('dc_outward'),
    'icon'     => 'fas fa-file-export',   // Clean outward document icon
    'position' => 39,
]);

// Child - Outward List
$CI->app_menu->add_sidebar_children_item('dcoutwardmenu', [
    'slug' => 'dc_outward_list',
    'name' => 'Outward List',
    'href' => local_app_access_url('dc_outward_list'),
    'icon' => 'fas fa-list',
]);


// =======================
// Parent Menu - DC Inward
// =======================
$CI->app_menu->add_sidebar_menu_item('dcinwardmenu', [
    'name'     => 'DC Inward',
    'href'     => local_app_access_url('dc_inward'),
    'icon'     => 'fas fa-file-import',   // Clean inward document icon
    'position' => 40,
]);

// Child - Inward List
$CI->app_menu->add_sidebar_children_item('dcinwardmenu', [
    'slug' => 'dc_inward_list',
    'name' => 'Inward List',
    'href' => local_app_access_url('dc_inward_list'),
    'icon' => 'fas fa-list',
]);
// =======================
// Parent Menu - General PO
// =======================
$CI->app_menu->add_sidebar_menu_item('generalpomenu', [
    'name'     => 'General PO',
    'href'     => local_app_access_url('general_po'),
    'icon'     => 'fas fa-file-contract',   // Professional PO document icon
    'position' => 42,
]);

// Child 1 - General PO
$CI->app_menu->add_sidebar_children_item('generalpomenu', [
    'slug' => 'general_po',
    'name' => 'General PO',
    'href' => local_app_access_url('general_po'),
    'icon' => 'fas fa-file-contract',
]);

// Child 2 - PO Inward
$CI->app_menu->add_sidebar_children_item('generalpomenu', [
    'slug' => 'general_po_inward',
    'name' => 'PO Inward',
    'href' => local_app_access_url('general_po_inward'),
    'icon' => 'fas fa-file-import',   // Clean inward icon
]);
// ===============================
// Parent Menu - Store DC
// ===============================
$CI->app_menu->add_sidebar_menu_item('storedcmenu', [
    'name'     => 'Store DC',
    'href'     => local_app_access_url('internal_store_dc'),
    'icon'     => 'fas fa-warehouse',
    'position' => 43,
]);

// ===============================
// Store DC Children
// ===============================
$CI->app_menu->add_sidebar_children_item('storedcmenu', [
    'slug' => 'internal_store_dc',
    'name' => 'Internal Store DC',
    'href' => local_app_access_url('internal_store_dc'),
    'icon' => 'fas fa-file-alt',
]);

$CI->app_menu->add_sidebar_children_item('storedcmenu', [
    'slug' => 'external_store_dc',
    'name' => 'External Store DC',
    'href' => local_app_access_url('external_store_dc'),
    'icon' => 'fas fa-file-export',
]);

$CI->app_menu->add_sidebar_children_item('storedcmenu', [
    'slug' => 'general_dc',
    'name' => 'General DC',
    'href' => local_app_access_url('general_dc'),
    'icon' => 'fas fa-file',
]);

$CI->app_menu->add_sidebar_children_item('storedcmenu', [
    'slug' => 'open_internal_dc',
    'name' => 'Open Internal DC',
    'href' => local_app_access_url('open_internal_dc'),
    'icon' => 'fas fa-folder-open',
]);

$CI->app_menu->add_sidebar_children_item('storedcmenu', [
    'slug' => 'open_external_dc',
    'name' => 'Open External DC',
    'href' => local_app_access_url('open_external_dc'),
    'icon' => 'fas fa-folder-open',
]);

// ===============================
// Receipt (Expandable inside Store DC)
// ===============================
 //$CI->app_menu->add_sidebar_children_item('storedcmenu', [
 //   'slug' => 'receipt',
  //  'name' => 'Receipt',
  //  'href' => '#',
  //  'icon' => 'fas fa-file-invoice',
//]);

// ===============================
// Receipt Submenus (3rd level)
// ===============================
$CI->app_menu->add_sidebar_children_item('storedcmenu', [
    'slug'        => 'internal_receipt',
    'name'        => 'Internal Receipt',
    'href'        => local_app_access_url('internal_receipt'),
    'icon'        => 'fas fa-file-import',
    'parent_slug' => 'receipt',
]);

$CI->app_menu->add_sidebar_children_item('storedcmenu', [
    'slug'        => 'external_receipt',
    'name'        => 'External Receipt',
    'href'        => local_app_access_url('external_receipt'),
    'icon'        => 'fas fa-file-import',
    'parent_slug' => 'receipt',
]);

$CI->app_menu->add_sidebar_children_item('storedcmenu', [
    'slug'        => 'general_receipt',
    'name'        => 'General Receipt',
    'href'        => local_app_access_url('general_receipt'),
    'icon'        => 'fas fa-receipt',
    'parent_slug' => 'receipt',
]);
// ===============================
// Parent Menu - Bill Control
// ===============================
$CI->app_menu->add_sidebar_menu_item('billcontrolmenu', [
    'name'     => 'Bill Control',
    'href'     => local_app_access_url('bill_inward'),
    'icon'     => 'fas fa-file-invoice-dollar',  // Professional billing icon
    'position' => 45,
]);

// ===============================
// Bill Control Submenus
// ===============================

// Bill Inward
$CI->app_menu->add_sidebar_children_item('billcontrolmenu', [
    'slug' => 'bill_inward',
    'name' => 'Bill Inward',
    'href' => local_app_access_url('billinward'),
    'icon' => 'fas fa-file-import',   // inward / entry
]);

// Purchase Invoice
$CI->app_menu->add_sidebar_children_item('billcontrolmenu', [
    'slug' => 'purchase_invoice',
    'name' => 'Purchase Invoice',
    'href' => local_app_access_url('purchaseinvoice'),
    'icon' => 'fas fa-file-invoice',  // invoice doc
]);

// Process Invoice
$CI->app_menu->add_sidebar_children_item('billcontrolmenu', [
    'slug' => 'process_invoice',
    'name' => 'Process Invoice',
    'href' => local_app_access_url('processinvoice_list'),
    'icon' => 'fas fa-file-signature', // process/approval style
]);

// General Invoice
$CI->app_menu->add_sidebar_children_item('billcontrolmenu', [
    'slug' => 'general_invoice',
    'name' => 'General Invoice',
    'href' => local_app_access_url('generalinvoice'),
    'icon' => 'fas fa-receipt',        // general billing
]);
// ===============================
// Parent Menu - Reports
// ===============================
$CI->app_menu->add_sidebar_menu_item('reportsmenu', [
    'name'     => 'Reports',
    'href'     => local_app_access_url('order_report'),
    'icon'     => 'fas fa-chart-bar',   // Professional report icon
    'position' => 50,
]);

// Order Report
$CI->app_menu->add_sidebar_children_item('reportsmenu', [
    'slug' => 'order_report',
    'name' => 'Order Report',
    'href' => local_app_access_url('order_report'),
]);

// Overall Report (New)
$CI->app_menu->add_sidebar_children_item('reportsmenu', [
    'slug' => 'overall_report',
    'name' => 'Po Report',
    'href' => local_app_access_url('overall_report'),
]);

// Budget Report (New)
$CI->app_menu->add_sidebar_children_item('reportsmenu', [
    'slug' => 'budget_report',
    'name' => 'Budget Report (New)',
    'href' => local_app_access_url('budget_report'),
]);

// P&L Report
$CI->app_menu->add_sidebar_children_item('reportsmenu', [
    'slug' => 'all_report',
    'name' => 'All Report',
    'href' => local_app_access_url('all_report'),
]);

$CI->app_menu->add_sidebar_children_item('reportsmenu', [
    'slug' => 'stock_transfer_report',
    'name' => 'Stock Transfer Report',
    'href' => local_app_access_url('stock_transfer_report'),
]);

$CI->app_menu->add_sidebar_children_item('reportsmenu', [
    'slug' => 'dc_report',
    'name' => 'DC Report',
    'href' => local_app_access_url('dc_report'),
]);
$CI->app_menu->add_sidebar_children_item('reportsmenu', [
    'slug' => 'gudown_report',
    'name' => 'Gudown Report',
    'href' => local_app_access_url('gudown_report'),
]);

// Bill Inward Report
$CI->app_menu->add_sidebar_children_item('reportsmenu', [
    'slug' => 'bill_inward_report',
    'name' => 'Bill Inward Report',
    'href' => local_app_access_url('bill_inward_report'),
]);

// Process Order Status
$CI->app_menu->add_sidebar_children_item('reportsmenu', [
    'slug' => 'process_order_status',
    'name' => 'Process Order Status',
    'href' => local_app_access_url('process_order_status'),
]);

// T & A Report (New)
$CI->app_menu->add_sidebar_children_item('reportsmenu', [
    'slug' => 'ta_report',
    'name' => 'T & A Report (New)',
    'href' => local_app_access_url('ta_report'),
]);

// Tracking
$CI->app_menu->add_sidebar_children_item('reportsmenu', [
    'slug' => 'tracking',
    'name' => 'Tracking',
    'href' => local_app_access_url('tracking'),
]);

// Purchase Order
$CI->app_menu->add_sidebar_children_item('reportsmenu', [
    'slug' => 'purchase_order_report',
    'name' => 'Purchase Order',
    'href' => local_app_access_url('purchase_order_report'),
]);

// Goods Receipt
$CI->app_menu->add_sidebar_children_item('reportsmenu', [
    'slug' => 'goods_receipt',
    'name' => 'Goods Receipt',
    'href' => local_app_access_url('goods_receipt'),
]);

// BOM
$CI->app_menu->add_sidebar_children_item('reportsmenu', [
    'slug' => 'bom_report',
    'name' => 'BOM',
    'href' => local_app_access_url('bom_report'),
]);

// Parent Menu
// ===============================
// Parent Menu - Setting
// ===============================
$CI->app_menu->add_sidebar_menu_item('settingsmenu', [
    'name'     => 'Setting',
    'href'     => local_app_access_url('master_list'),
    'icon'     => 'fas fa-cog',   // Main settings icon
    'position' => 55,
]);

// Master List
$CI->app_menu->add_sidebar_children_item('settingsmenu', [
    'slug' => 'master_list',
    'name' => 'Master List',
    'href' => local_app_access_url('master_list'),
    'icon' => 'fas fa-list',
]);

// Item Master
$CI->app_menu->add_sidebar_children_item('settingsmenu', [
    'slug' => 'item_master',
    'name' => 'Item Master',
    'href' => local_app_access_url('item_master'),
    'icon' => 'fas fa-box',
]);

// Fabric Master
$CI->app_menu->add_sidebar_children_item('settingsmenu', [
    'slug' => 'fabric_master',
    'name' => 'Fabric Master',
    'href' => local_app_access_url('fabric_master'),
    'icon' => 'fas fa-tags',
]);
$CI->app_menu->add_sidebar_children_item('settingsmenu', [
    'slug' => 'general_setting',
    'name' => 'General Setting',
    'href' => local_app_access_url('general_setting'),
    'icon' => 'fas fa-cog',
]);

$CI->app_menu->add_sidebar_children_item('settingsmenu', [
    'slug' => 'system_setting',
    'name' => 'System Setting',
    'href' => local_app_access_url('system_setting'),
    'icon' => 'fas fa-tools',
]);

// Staff
$CI->app_menu->add_sidebar_children_item('settingsmenu', [
    'slug' => 'staff',
    'name' => _l('als_staff'),
    'href' => admin_url('staff'),
    'icon' => 'fas fa-users',
]);

// Roles
$CI->app_menu->add_sidebar_children_item('settingsmenu', [
    'slug' => 'roles',
    'name' => _l('acs_roles'),
    'href' => admin_url('roles'),
    'icon' => 'fas fa-user-shield',
]);

    if (
        staff_can('view',  'customers')
        || (have_assigned_customers()
            || (!have_assigned_customers() && staff_can('create',  'customers')))
    ) {
        $CI->app_menu->add_sidebar_menu_item('customers', [
            'name'     => _l('als_clients'),
            'href'     => admin_url('clients'),
            'position' => 5,
            'icon'     => 'fa-regular fa-user',
            'badge'    => [],
        ]);
    }

    
    // $CI->app_menu->add_sidebar_menu_item('sample', [
    //     'name'     => _l('als_sample'),
    //     'href'     => admin_url(),
    //     'position' => 1,
    //     'icon'     => 'fa-solid fa-box',
    //     'badge'    => [],
    // ]);


    $CI->app_menu->add_sidebar_menu_item('sales', [
        'collapse' => true,
        'name'     => _l('als_sales'),
        'position' => 10,
        'icon'     => 'fa-solid fa-bolt',
        'badge'    => [],
    ]);

    if ((staff_can('view',  'proposals') || staff_can('view_own',  'proposals'))
        || (staff_has_assigned_proposals() && get_option('allow_staff_view_proposals_assigned') == 1)
    ) {
        $CI->app_menu->add_sidebar_children_item('sales', [
            'slug'     => 'proposals',
            'name'     => _l('proposals'),
            'href'     => admin_url('proposals'),
            'position' => 5,
            'badge'    => [],
        ]);
    }

    if ((staff_can('view',  'estimates') || staff_can('view_own',  'estimates'))
        || (staff_has_assigned_estimates() && get_option('allow_staff_view_estimates_assigned') == 1)
    ) {
        $CI->app_menu->add_sidebar_children_item('sales', [
            'slug'     => 'estimates',
            'name'     => _l('estimates'),
            'href'     => admin_url('estimates'),
            'position' => 10,
            'badge'    => [],
        ]);
    }

    if ((staff_can('view',  'invoices') || staff_can('view_own',  'invoices'))
        || (staff_has_assigned_invoices() && get_option('allow_staff_view_invoices_assigned') == 1)
    ) {
        $CI->app_menu->add_sidebar_children_item('sales', [
            'slug'     => 'invoices',
            'name'     => _l('invoices'),
            'href'     => admin_url('invoices'),
            'position' => 15,
            'badge'    => [],
        ]);
    }

    if (
        staff_can('view',  'payments') || staff_can('view_own',  'invoices')
        || (get_option('allow_staff_view_invoices_assigned') == 1 && staff_has_assigned_invoices())
    ) {
        $CI->app_menu->add_sidebar_children_item('sales', [
            'slug'     => 'payments',
            'name'     => _l('payments'),
            'href'     => admin_url('payments'),
            'position' => 20,
            'badge'    => [],
        ]);
    }

    if (staff_can('view',  'credit_notes') || staff_can('view_own',  'credit_notes')) {
        $CI->app_menu->add_sidebar_children_item('sales', [
            'slug'     => 'credit_notes',
            'name'     => _l('credit_notes'),
            'href'     => admin_url('credit_notes'),
            'position' => 25,
            'badge'    => [],
        ]);
    }

    if (staff_can('view',  'items')) {
        $CI->app_menu->add_sidebar_children_item('sales', [
            'slug'     => 'items',
            'name'     => _l('items'),
            'href'     => admin_url('invoice_items'),
            'position' => 30,
            'badge'    => [],
        ]);
    }

    if (staff_can('view',  'expenses') || staff_can('view_own',  'expenses')) {
        $CI->app_menu->add_sidebar_menu_item('expenses', [
            'name'     => _l('expenses'),
            'href'     => admin_url('expenses'),
            'icon'     => 'fa-regular fa-file-lines',
            'position' => 20,
            'badge'    => [],
        ]);
    }

    $CI->app_menu->add_sidebar_menu_item('projects', [
        'name'     => _l('Order Discussion'),
        'href'     => admin_url('projects'),
        'icon'     => 'fa-solid fa-chart-gantt',
        'position' => 30,
        'badge'    => [],
    ]);

    $CI->app_menu->add_sidebar_menu_item('tasks', [
        'name'     => _l('als_tasks'),
        'href'     => admin_url('tasks'),
        'icon'     => 'fa-regular fa-circle-check',
        'position' => 35,
        'badge'    => [],
    ]);
  $CI->app_menu->add_sidebar_menu_item('support', [
        'name'     => _l('support'),
        'href' => local_app_access_url('support'),
        'position' => 70,
        'icon' => 'fas fa-life-ring',
        'badge'    => [],
    ]);

     
}

if (!function_exists('app_custom_sidebar_permission_map')) {
    function app_custom_sidebar_permission_map()
    {
        return [
            // Keep only leaf menus that have matching "feature" permissions.
            // Parent menus are shown automatically when at least one child is visible.
            'order_entry'           => 'order_entry',
            'planning'              => 'planning',
            'order_po'              => 'order_po',
            'po_inward'             => 'po_inward',
            'dc_outward_list'       => 'dc_outward_list',
            'dc_inward_list'        => 'dc_inward_list',
            'general_po'            => 'general_po',
            'general_po_inward'     => 'general_po_inward',
            'internal_store_dc'     => 'internal_store_dc',
            'external_store_dc'     => 'external_store_dc',
            'general_dc'            => 'general_dc',
            'open_internal_dc'      => 'open_internal_dc',
            'open_external_dc'      => 'open_external_dc',
            'internal_receipt'      => 'internal_receipt',
            'external_receipt'      => 'external_receipt',
            'general_receipt'       => 'general_receipt',
            'bill_inward'           => 'bill_inward',
            'purchase_invoice'      => 'purchase_invoice',
            'process_invoice'       => 'process_invoice',
            'general_invoice'       => 'general_invoice',
            'order_report'          => 'order_report',
            'overall_report'        => 'overall_report',
            'budget_report'         => 'budget_report',
            'all_report'            => 'all_report',
            'pl_report'             => 'pl_report',
            'stock_transfer_report' => 'stock_transfer_report',
            'dc_report'             => 'dc_report',
            'gudown_report'         => 'gudown_report',
            'bill_inward_report'    => 'bill_inward_report',
            'process_order_status'  => 'process_order_status',
            'ta_report'             => 'ta_report',
            'tracking'              => 'tracking',
            'purchase_order_report' => 'purchase_order_report',
            'goods_receipt'         => 'goods_receipt',
            'bom_report'            => 'bom_report',
            'master_list'           => 'master_list',
            'item_master'           => 'item_master',
            'fabric_master'         => 'fabric_master',
            'general_setting'       => 'general_setting',
            'system_setting'        => 'system_setting',
            'staff'                 => 'staff',
            'roles'                 => 'roles',
        ];
    }
}

if (!function_exists('app_custom_sidebar_parent_permission_map')) {
    function app_custom_sidebar_parent_permission_map()
    {
        return [
            'merchmenu'      => ['order_entry', 'planning'],
            'orderpomenu'    => ['order_po', 'po_inward'],
            'dcoutwardmenu'  => ['dc_outward_list'],
            'dcinwardmenu'   => ['dc_inward_list'],
            'generalpomenu'  => ['general_po', 'general_po_inward'],
            'storedcmenu'    => [
                'internal_store_dc',
                'external_store_dc',
                'general_dc',
                'open_internal_dc',
                'open_external_dc',
                'internal_receipt',
                'external_receipt',
                'general_receipt',
            ],
            'billcontrolmenu' => ['bill_inward', 'purchase_invoice', 'process_invoice', 'general_invoice'],
            'reportsmenu'     => [
                'order_report',
                'overall_report',
                'budget_report',
                'all_report',
                'bill_inward_report',
                'process_order_status',
                'ta_report',
                'tracking',
                'dc_report',
                'stock_transfer_report',
                'gudown_report',
                'purchase_order_report',
                'goods_receipt',
                'bom_report',
            ],
            'settingsmenu'    => ['master_list', 'item_master', 'fabric_master', 'general_setting', 'system_setting', 'staff', 'roles'],
        ];
    }
}

if (!function_exists('app_custom_sidebar_configured_permission_features')) {
    /**
     * Cache feature ids that already have explicit staff permission rows.
     * When a feature is not configured yet, we keep the menu visible by default.
     *
     * @return array<string, bool>
     */
    function app_custom_sidebar_configured_permission_features()
    {
        static $configuredFeatures = null;

        if ($configuredFeatures !== null) {
            return $configuredFeatures;
        }

        $configuredFeatures = [];
        $CI                 = &get_instance();

        if (!isset($CI->db)) {
            $CI->load->database();
        }

        $table = db_prefix() . 'staff_permissions';

        if (!isset($CI->db) || !$CI->db->table_exists($table)) {
            return $configuredFeatures;
        }

        $rows = $CI->db->select('feature')
            ->group_by('feature')
            ->get($table)
            ->result_array();

        foreach ($rows as $row) {
            $feature = strtolower(trim((string) ($row['feature'] ?? '')));

            if ($feature !== '') {
                $configuredFeatures[$feature] = true;
            }
        }

        return $configuredFeatures;
    }
}

if (!function_exists('app_custom_sidebar_feature_requires_permission_check')) {
    function app_custom_sidebar_feature_requires_permission_check($feature)
    {
        return trim((string) $feature) !== '';
    }
}

if (!function_exists('app_staff_can_view_any_custom_feature')) {
    function app_staff_can_view_any_custom_feature($features)
    {
        foreach ((array) $features as $feature) {
            if (app_custom_sidebar_feature_requires_permission_check($feature) && staff_can('view', $feature)) {
                return true;
            }
        }

        return false;
    }
}

if (!function_exists('app_filter_sidebar_menu_items_by_permissions')) {
    /**
     * Hide custom sidebar groups when staff doesn't have "view" capability
     * for the matching custom feature.
     *
     * @param array $items
     *
     * @return array
     */
    function app_filter_sidebar_menu_items_by_permissions($items)
    {
        $featureBySlug       = app_custom_sidebar_permission_map();
        $parentFeatureBySlug = app_custom_sidebar_parent_permission_map();

        foreach ($items as $index => $item) {
            $slug     = isset($item['slug']) ? $item['slug'] : '';
            $children = isset($item['children']) && is_array($item['children']) ? $item['children'] : [];

            if (
                isset($featureBySlug[$slug])
                && staff_cant('view', $featureBySlug[$slug])
            ) {
                unset($items[$index]);
                continue;
            }

            if (
                isset($parentFeatureBySlug[$slug])
                && count($children) === 0
            ) {
                unset($items[$index]);
            }
        }

        return $items;
    }
}

if (!function_exists('app_filter_sidebar_menu_child_items_by_permissions')) {
    /**
     * Hide sidebar child items by view capability using child slug.
     *
     * @param array  $children
     * @param string $parent_slug
     *
     * @return array
     */
    function app_filter_sidebar_menu_child_items_by_permissions($children, $parent_slug = '')
    {
        $featureBySlug = app_custom_sidebar_permission_map();

        foreach ($children as $index => $child) {
            $slug = isset($child['slug']) ? $child['slug'] : '';

            if (
                isset($featureBySlug[$slug])
                && staff_cant('view', $featureBySlug[$slug])
            ) {
                unset($children[$index]);
            }
        }

        return $children;
    }
}

hooks()->add_filter('sidebar_menu_items', 'app_filter_sidebar_menu_items_by_permissions');
hooks()->add_filter('sidebar_menu_child_items', 'app_filter_sidebar_menu_child_items_by_permissions');
