<?php

defined('BASEPATH') or exit('No direct script access allowed');

$aColumns = [
    'measurement_code',
    'style_no',
    'template_name',
    'template_code',
    'garment_type',
    'sample_stage',
    'created_at',
    '1',
];

$sIndexColumn = 'measurement_code';
$sTable       = db_prefix() . 'quality_checking_measurements';

$result = data_tables_init(
    $aColumns,
    $sIndexColumn,
    $sTable,
    [],
    [
        'AND measurement_code IS NOT NULL',
        'AND measurement_code != ""',
    ],
    [],
    'GROUP BY measurement_code, style_no, template_name, template_code, garment_type, sample_stage, created_at'
);

$output      = $result['output'];
$rResult     = $result['rResult'];
$sno         = 1;
$canView     = has_permission('quality_template_check', '', 'view') || is_admin();
$canEdit     = has_permission('quality_template_check', '', 'edit') || is_admin();
$search      = $this->ci->input->post('search');
$searchValue = '';

if (is_array($search) && isset($search['value'])) {
    $searchValue = trim((string) $search['value']);
}

$totalMeasurements = $this->ci->db
    ->select('COUNT(DISTINCT measurement_code) as total', false)
    ->from($sTable)
    ->where('measurement_code IS NOT NULL', null, false)
    ->where('measurement_code !=', '')
    ->get()
    ->row()
    ->total;

$filteredMeasurementsQuery = $this->ci->db
    ->select('COUNT(DISTINCT measurement_code) as total', false)
    ->from($sTable)
    ->where('measurement_code IS NOT NULL', null, false)
    ->where('measurement_code !=', '');

if ($searchValue !== '') {
    $filteredMeasurementsQuery->group_start()
        ->like('measurement_code', $searchValue)
        ->or_like('style_no', $searchValue)
        ->or_like('template_name', $searchValue)
        ->or_like('template_code', $searchValue)
        ->or_like('garment_type', $searchValue)
        ->or_like('sample_stage', $searchValue)
    ->group_end();
}

$filteredMeasurements = $filteredMeasurementsQuery->get()->row()->total;

$output['iTotalRecords']        = (int) $totalMeasurements;
$output['iTotalDisplayRecords'] = (int) $filteredMeasurements;

foreach ($rResult as $aRow) {
    $row = [];
    $measurementCode = isset($aRow['measurement_code']) ? $aRow['measurement_code'] : '';
    $options = '';

    $row[] = $sno++;
    $row[] = $measurementCode;
    $row[] = isset($aRow['style_no']) ? $aRow['style_no'] : '';
    $row[] = isset($aRow['template_name']) ? $aRow['template_name'] : '';
    $row[] = isset($aRow['template_code']) ? $aRow['template_code'] : '';
    $row[] = isset($aRow['garment_type']) ? $aRow['garment_type'] : '';
    $row[] = isset($aRow['sample_stage']) ? $aRow['sample_stage'] : '';
    $row[] = !empty($aRow['created_at']) ? _dt($aRow['created_at']) : '---';

    if ($canView) {
        $options .= icon_btn('quality/view_check_measurement/' . rawurlencode($measurementCode), 'fa fa-eye', 'btn-default', [
            'data-toggle'         => 'tooltip',
            'data-original-title' => _l('view'),
        ]);

        if ($canEdit) {
            $options .= icon_btn('quality/check_measurements?edit_code=' . rawurlencode($measurementCode), 'fa fa-pencil', 'btn-default', [
                'data-toggle'         => 'tooltip',
                'data-original-title' => _l('edit'),
            ]);
        }

        $options .= icon_btn('quality/print_check_measurement/' . rawurlencode($measurementCode), 'fa fa-print', 'btn-default', [
            'data-toggle'         => 'tooltip',
            'data-original-title' => 'Print',
            'target'              => '_blank',
        ]);
    }

    $row[] = $options;

    $output['aaData'][] = $row;
}
