<?php

defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [
    'id',
    'manufacturing_order_code',
    'product_id',
    'product_name',
    'product_qty',
    'staff_id',          // used as product type (1/2)
    'delivery_address',
    'status',
];

$sIndexColumn = 'id';
$sTable       = db_prefix() . 'mrp_manufacturing_orders';

$where = [];
$join  = [];

// Filters
$products_filter = $this->ci->input->post('products_filter');
$routing_filter  = $this->ci->input->post('routing_filter');
$status_filter   = $this->ci->input->post('status_filter');
$type_filter     = $this->ci->input->post('type_filter');

// Product filter
if (isset($products_filter)) {
    $where_products_ft = '';
    foreach ($products_filter as $product_id) {
        if ($product_id != '') {
            if ($where_products_ft == '') {
                $where_products_ft .= 'AND (' . db_prefix() . 'mrp_manufacturing_orders.product_id = "' . $product_id . '"';
            } else {
                $where_products_ft .= ' OR ' . db_prefix() . 'mrp_manufacturing_orders.product_id = "' . $product_id . '"';
            }
        }
    }
    if ($where_products_ft != '') {
        $where_products_ft .= ')';
        $where[] = $where_products_ft;
    }
}

// Routing filter (if you still need it and have routing_id on table)
if (isset($routing_filter)) {
    $where_routing_ft = '';
    foreach ($routing_filter as $routing_id) {
        if ($routing_id != '') {
            if ($where_routing_ft == '') {
                $where_routing_ft .= 'AND (' . db_prefix() . 'mrp_manufacturing_orders.routing_id = "' . $routing_id . '"';
            } else {
                $where_routing_ft .= ' OR ' . db_prefix() . 'mrp_manufacturing_orders.routing_id = "' . $routing_id . '"';
            }
        }
    }
    if ($where_routing_ft != '') {
        $where_routing_ft .= ')';
        $where[] = $where_routing_ft;
    }
}

// Status filter
if (isset($status_filter)) {
    $where_status_ft = '';
    foreach ($status_filter as $status) {
        if ($status != '') {
            if ($where_status_ft == '') {
                $where_status_ft .= 'AND (' . db_prefix() . 'mrp_manufacturing_orders.status = "' . $status . '"';
            } else {
                $where_status_ft .= ' OR ' . db_prefix() . 'mrp_manufacturing_orders.status = "' . $status . '"';
            }
        }
    }
    if ($where_status_ft != '') {
        $where_status_ft .= ')';
        $where[] = $where_status_ft;
    }
}

// Type filter (Laminated / Unlaminated stored in staffid)
if (isset($type_filter)) {
    $where_type_ft = '';
    foreach ($type_filter as $type) {
        if ($type != '') {
            if ($where_type_ft == '') {
                $where_type_ft .= 'AND (' . db_prefix() . 'mrp_manufacturing_orders.staff_id = "' . $type . '"';
            } else {
                $where_type_ft .= ' OR ' . db_prefix() . 'mrp_manufacturing_orders.staff_id = "' . $type . '"';
            }
        }
    }
    if ($where_type_ft != '') {
        $where_type_ft .= ')';
        $where[] = $where_type_ft;
    }
}

$result  = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, ['id']);
$output  = $result['output'];
$rResult = $result['rResult'];

foreach ($rResult as $aRow) {

    $row   = [];
    $row[] = '<div class="checkbox"><input type="checkbox" value="' . $aRow['id'] . '"><label></label></div>';

    for ($i = 0; $i < count($aColumns); $i++) {

        $column = $aColumns[$i];

        if ($column == 'id') {

            $_data = $aRow['id'];

        } elseif ($column == 'manufacturing_order_code') {

            $code  = '<a href="' . admin_url('manufacturing/view_manufacturing_order/' . $aRow['id']) . '">' . $aRow['manufacturing_order_code'] . '</a>';
            $code .= '<div class="row-options">';
            $code .= '<a href="' . admin_url('manufacturing/sampleview_manufacturing/' . $aRow['id']) . '">' . _l('view') . '</a>';

            if (has_permission('manufacturing', '', 'edit') || is_admin()) {
                $code .= ' | <a href="' . admin_url('manufacturing/samplepage/' . $aRow['id']) . '">' . _l('edit') . '</a>';
            }
            if (has_permission('manufacturing', '', 'delete') || is_admin()) {
                $code .= ' | <a href="' . admin_url('manufacturing/delete_manufacturing_order/' . $aRow['id']) . '" class="text-danger _delete">' . _l('delete') . '</a>';
            }
            $code .= '</div>';

            $_data = $code;

        } elseif ($column == 'product_id') {

            // Column "Product label"
            $_data = mrp_get_product_name($aRow['product_id']);

        } elseif ($column == 'product_name') {

            // Column "Product name"
            $_data = $aRow['product_name'];

        } elseif ($column == 'product_qty') {

            $_data = app_format_money($aRow['product_qty'], '');

        } elseif ($column == 'staff_id') {

            // Product type: map staffid (1/2) to names
            if ($aRow['staff_id'] == 1) {
                $_data = 'Laminated';
            } elseif ($aRow['staff_id'] == 2) {
                $_data = 'Unlaminated';
            } else {
                $_data = '';
            }

        } elseif ($column == 'delivery_address') {

            $_data = $aRow['delivery_address'];

        } elseif ($column == 'status') {

            $_data = '<span class="label label-' . $aRow['status'] . '">' . _l($aRow['status']) . '</span>';
        }

        $row[] = $_data;
    }

    $output['aaData'][] = $row;
}
