<?php

defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [
    'template_code',
    'template_name',
    '1',
];

$sIndexColumn = 'template_code';
$sTable       = db_prefix() . 'qty_template';

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, [], [], [], 'GROUP BY template_code,template_name');

$output  = $result['output'];
$rResult = $result['rResult'];
$sno     = 1;
$canView = has_permission('quality_template', '', 'view') || is_admin();
$canEdit = has_permission('quality_template', '', 'edit') || is_admin();
$search  = $this->ci->input->post('search');
$searchValue = '';

if (is_array($search) && isset($search['value'])) {
    $searchValue = trim((string) $search['value']);
}

$totalTemplates = $this->ci->db
    ->select('COUNT(DISTINCT template_code) as total', false)
    ->from($sTable)
    ->get()
    ->row()
    ->total;

$filteredTemplatesQuery = $this->ci->db
    ->select('COUNT(DISTINCT template_code) as total', false)
    ->from($sTable);

if ($searchValue !== '') {
    $filteredTemplatesQuery->group_start()
        ->like('template_code', $searchValue)
        ->or_like('template_name', $searchValue)
    ->group_end();
}

$filteredTemplates = $filteredTemplatesQuery->get()->row()->total;

$output['iTotalRecords']        = (int) $totalTemplates;
$output['iTotalDisplayRecords'] = (int) $filteredTemplates;

foreach ($rResult as $aRow) {
    $row         = [];
    $templateCode = $aRow['template_code'];
    $options     = '';

    $row[] = $sno++;
    $row[] = $aRow['template_name'];

    if ($canView) {
        $options = icon_btn('quality/template_view/' . $templateCode, 'fa fa-eye', 'btn-default', [
            'data-toggle'         => 'tooltip',
            'data-original-title' => _l('view'),
        ]);
    }

    if ($canEdit) {
        $options .= icon_btn('quality/template_edit/' . $templateCode, 'fa-regular fa-pen-to-square', 'btn-default', [
            'data-toggle'         => 'tooltip',
            'data-original-title' => _l('edit'),
        ]);
    }

    $row[] = $options;

    $output['aaData'][] = $row;
}
