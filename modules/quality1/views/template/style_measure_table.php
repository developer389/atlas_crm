<?php

defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [
    'id',
    'style_no',
    'order_no',
    'garment_type',
    'template_name',
    'template_code',
    '1',
];

$sIndexColumn = 'id';
$sTable       = db_prefix() . 'style_measure';

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, [], [], []);

$output      = $result['output'];
$rResult     = $result['rResult'];
$sno         = 1;
$canView     = has_permission('quality_template_style', '', 'view') || is_admin();
$canDelete   = has_permission('quality_template_style', '', 'delete') || is_admin();
$search      = $this->ci->input->post('search');
$searchValue = '';

if (is_array($search) && isset($search['value'])) {
    $searchValue = trim((string) $search['value']);
}

$totalStyles = $this->ci->db
    ->select('COUNT(*) as total', false)
    ->from($sTable)
    ->get()
    ->row()
    ->total;

$filteredStylesQuery = $this->ci->db
    ->select('COUNT(*) as total', false)
    ->from($sTable);

if ($searchValue !== '') {
    $filteredStylesQuery->group_start()
        ->like('style_no', $searchValue)
        ->or_like('order_no', $searchValue)
        ->or_like('garment_type', $searchValue)
        ->or_like('template_name', $searchValue)
        ->or_like('template_code', $searchValue)
    ->group_end();
}

$filteredStyles = $filteredStylesQuery->get()->row()->total;

$output['iTotalRecords']        = (int) $totalStyles;
$output['iTotalDisplayRecords'] = (int) $filteredStyles;

foreach ($rResult as $aRow) {
    $row          = [];
    $styleMeasureId = $aRow['id'];
    $options      = '';

    $row[] = $sno++;
    $row[] = $aRow['style_no'];
    $row[] = $aRow['order_no'];
    $row[] = isset($aRow['garment_type']) ? $aRow['garment_type'] : '';
    $row[] = $aRow['template_name'];
    $row[] = $aRow['template_code'];

    if ($canView) {
        $options = icon_btn('quality/measurement/' . $styleMeasureId, 'fa fa-eye', 'btn-default', [
            'data-toggle'         => 'tooltip',
            'data-original-title' => _l('view'),
        ]);
    }

    if ($canDelete) {
        $options .= icon_btn('quality/delete_style_measure/' . $styleMeasureId, 'fa fa-remove', 'btn-danger _delete', [
            'title' => _l('delete'),
        ]);
    }

    $row[] = $options;

    $output['aaData'][] = $row;
}
