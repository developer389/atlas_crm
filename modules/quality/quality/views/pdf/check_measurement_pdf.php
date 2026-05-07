<?php

defined('BASEPATH') or exit('No direct script access allowed');

$measurement_code = isset($measurement_code) ? (string) $measurement_code : '';
$style_no = isset($style_no) ? (string) $style_no : '';
$template_name = isset($template_name) ? (string) $template_name : '';
$template_code = isset($template_code) ? (string) $template_code : '';
$garment_type = isset($garment_type) ? (string) $garment_type : '';
$color = isset($color) ? trim((string) $color) : '';
$sample_stage = isset($sample_stage) ? (string) $sample_stage : '';
$created_at = isset($created_at) ? (string) $created_at : '';
$buyer_name = isset($buyer_name) ? trim((string) $buyer_name) : '';
$season = isset($season) ? trim((string) $season) : '';
$order_no = isset($order_no) ? trim((string) $order_no) : '';
$ref_no = isset($ref_no) ? trim((string) $ref_no) : '';
$order_date = isset($order_date) ? trim((string) $order_date) : '';
$po_no = isset($po_no) ? trim((string) $po_no) : '';
$order_qty = isset($order_qty) ? trim((string) $order_qty) : '';
$cutting_qty = isset($cutting_qty) ? trim((string) $cutting_qty) : '';
$merchandiser = isset($merchandiser) ? trim((string) $merchandiser) : '';
$qc_staff_name = isset($qc_staff_name) ? trim((string) $qc_staff_name) : '';
$qam_staff_name = isset($qam_staff_name) ? trim((string) $qam_staff_name) : '';
$order_description = isset($description) ? trim((string) $description) : '';
$company_name = trim((string) get_option('companyname'));
$company_address = trim((string) get_option('company_address'));
$company_phone = trim((string) get_option('companyphonenumber'));
$company_vat = trim((string) get_option('company_vat'));
$size_headers = isset($size_headers) && is_array($size_headers) ? $size_headers : [];
$grid_rows = isset($grid_rows) && is_array($grid_rows) ? $grid_rows : [];
$garment_image_url = isset($garment_image_url) ? trim((string) $garment_image_url) : '';
$garment_image_path = isset($garment_image_path) ? trim((string) $garment_image_path) : '';

$dimensions = $pdf->getPageDimensions();

if ($company_address === '') {
    $company_address = trim((string) get_option('invoice_company_address'));
}

if ($company_address === '') {
    $organization_text = trim((string) preg_replace('/\r\n|\r|\n/', "\n", strip_tags(str_replace(['<br />', '<br/>', '<br>'], "\n", format_organization_info()))));
    if ($organization_text !== '') {
        $organization_lines = array_values(array_filter(array_map('trim', explode("\n", $organization_text))));
        $filtered_lines = [];

        foreach ($organization_lines as $line) {
            if ($line === '' || stripos($line, 'gst') !== false || stripos($line, 'ph') === 0) {
                continue;
            }

            if ($company_name !== '' && mb_strtolower($line) === mb_strtolower($company_name)) {
                continue;
            }

            $filtered_lines[] = $line;
        }

        if (!empty($filtered_lines)) {
            $company_address = implode("\n", $filtered_lines);
        }
    }
}

if ($company_phone === '') {
    $organization_text_for_phone = trim((string) preg_replace('/\r\n|\r|\n/', "\n", strip_tags(str_replace(['<br />', '<br/>', '<br>'], "\n", format_organization_info()))));
    if ($organization_text_for_phone !== '') {
        $organization_lines_for_phone = array_values(array_filter(array_map('trim', explode("\n", $organization_text_for_phone))));
        foreach ($organization_lines_for_phone as $org_line) {
            $org_line_lc = mb_strtolower($org_line);
            if (strpos($org_line_lc, 'ph') !== false || strpos($org_line_lc, 'phone') !== false) {
                $company_phone = preg_replace('/^.*?(?:ph(?:one)?\s*[:\-]?\s*)/i', '', $org_line);
                $company_phone = trim((string) $company_phone);
                if ($company_phone !== '') {
                    break;
                }
            }
        }
    }
}

$title_date = !empty($created_at) ? _dt($created_at) : '';
$title_html = '<table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">';
$title_html .= '<tr>';
$title_html .= '<td width="65%"></td>';
$title_html .= '<td width="35%" align="right" style="font-size:11px;line-height:1.35;">';
$title_html .= '<b># ' . html_escape($measurement_code) . '</b><br />';
$title_html .= '<b>Date:</b> ' . html_escape($title_date);
$title_html .= '</td>';
$title_html .= '</tr>';
$title_html .= '<tr>';
$title_html .= '<td colspan="2" align="center" style="font-weight:bold;font-size:30px;">CHECK MEASUREMENT</td>';
$title_html .= '</tr>';
$title_html .= '</table>';
$pdf->writeHTMLCell(0, 0, '', '', $title_html, 0, 1, false, true, 'C', true);
$pdf->ln(0);

$single_line_address = trim((string) preg_replace('/\s*,\s*/', ', ', str_replace(["\r\n", "\r", "\n"], ', ', $company_address)));
$single_line_address = preg_replace('/\s+/', ' ', (string) $single_line_address);
$single_line_address = trim((string) preg_replace('/(?:,\s*){2,}/', ', ', (string) $single_line_address), ", \t\n\r\0\x0B");

$company_header = '<div style="text-align:center;color:#2e3d59;line-height:1.18;">';
if ($company_name !== '') {
    $company_header .= '<div style="font-weight:bold;font-size:20px;letter-spacing:0.5px;">' . html_escape(mb_strtoupper($company_name)) . '</div>';
}
if ($single_line_address !== '') {
    $company_header .= '<div style="font-size:11px;margin-top:2px;text-transform:uppercase;">' . html_escape($single_line_address) . '</div>';
}
if ($company_phone !== '') {
    $company_header .= '<div style="font-size:11px;margin-top:3px;"><b>Ph :</b> ' . html_escape($company_phone) . '</div>';
}
if ($company_vat !== '') {
    $company_header .= '<div style="font-size:11px;margin-top:3px;"><b>GST :</b> ' . html_escape($company_vat) . '</div>';
}
$company_header .= '</div>';

$pdf->writeHTMLCell(0, 0, '', '', $company_header, 0, 1, false, true, 'C', true);
$pdf->ln(4);

$garment_image_src = '';
if ($garment_image_path !== '' && file_exists($garment_image_path)) {
    $garment_image_src = $garment_image_path;
} elseif ($garment_image_url !== '') {
    $garment_image_src = $garment_image_url;
}

if ($garment_image_src !== '') {
    $image_ext = strtolower(pathinfo((string) $garment_image_src, PATHINFO_EXTENSION));
    $canRenderPngWithAlpha = extension_loaded('gd') || extension_loaded('imagick');
    if ($image_ext === 'png' && !$canRenderPngWithAlpha) {
        $jpg_src = preg_replace('/\.png$/i', '.jpg', (string) $garment_image_src);
        if (!empty($jpg_src) && (($garment_image_path !== '' && file_exists($jpg_src)) || ($garment_image_path === ''))) {
            $garment_image_src = $jpg_src;
            $image_ext = 'jpg';
        }
    }

    if ($image_ext === 'png' && !$canRenderPngWithAlpha) {
        $garment_image_src = '';
    }
}

if ($garment_image_src !== '') {
    $garment_image_html = '<table width="100%" height="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;"><tr><td align="center" valign="middle" style="line-height:1;"><img src="' . html_escape($garment_image_src) . '" style="width:150px;height:110px;border:0;" /></td></tr></table>';
} else {
    $garment_image_html = '<table width="100%" height="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;"><tr><td align="center" valign="middle">&nbsp;</td></tr></table>';
}

$measurement_layout = '<table cellpadding="0" border="1" width="100%" style="font-size:11px;color:#424242;border-collapse:collapse;border:1px solid #bfc3cb;">';
$measurement_layout .= '<tr>';
$measurement_layout .= '<td width="100%" valign="top" style="padding:0;">';
$meta_items = [
    ['Style No', $style_no],
    ['Template Name', $template_name],
    ['Buyer Name', $buyer_name],
    ['Season', $season],
    ['Order No', $order_no],
    ['Ref No', $ref_no],
    ['Order Date', $order_date],
    ['Po No', $po_no],
    ['Order Qty', $order_qty],
    ['Description', $order_description],
    ['Color', $color !== '' ? $color : '-'],
    ['Garment Type', $garment_type],
    ['Sample Type', $sample_stage],
    ['Merchandiser', $merchandiser !== '' ? $merchandiser : '-'],
    ['Quality Controller', $qc_staff_name !== '' ? $qc_staff_name : '-'],
    ['Quality Management', $qam_staff_name !== '' ? $qam_staff_name : '-'],
];
$meta_row_count = (int) ceil(count($meta_items) / 3);

$measurement_layout .= '<table cellpadding="6" cellspacing="0" width="100%" style="border-collapse:collapse;font-size:11px;border:1px solid #c4c9d1;height:190px;table-layout:fixed;">';
for ($meta_index = 0; $meta_index < count($meta_items); $meta_index += 3) {
    $row_bg = ((int) floor($meta_index / 3) % 2 === 0) ? '#f8fafc' : '#ffffff';
    $measurement_layout .= '<tr>';
    if ($meta_index === 0) {
        $measurement_layout .= '<td width="25%" rowspan="' . $meta_row_count . '" valign="middle" align="center" style="border:1px solid #c4c9d1;background-color:#ffffff;padding:0;">';
        $measurement_layout .= $garment_image_html;
        $measurement_layout .= '</td>';
    }
    for ($meta_col = 0; $meta_col < 3; $meta_col++) {
        $item_index = $meta_index + $meta_col;
        $item = isset($meta_items[$item_index]) ? $meta_items[$item_index] : ['', ''];
        $item_label = isset($item[0]) ? (string) $item[0] : '';
        $item_value = isset($item[1]) ? (string) $item[1] : '';

        $measurement_layout .= '<td width="25%" valign="middle" style="padding:14px 14px;border:1px solid #c4c9d1;background-color:' . $row_bg . ';white-space:nowrap;line-height:1.7;font-weight:600;">';
        if ($item_label !== '') {
            $measurement_layout .= '<span style="font-weight:800;color:#000000;">' . html_escape($item_label) . '</span>';
            $measurement_layout .= '<span style="color:#374151;"> : ' . html_escape($item_value) . '</span>';
        } else {
            $measurement_layout .= '&nbsp;';
        }
        $measurement_layout .= '</td>';
    }
    $measurement_layout .= '</tr>';
}
$measurement_layout .= '</table>';
$measurement_layout .= '</td>';
$measurement_layout .= '</tr>';
$measurement_layout .= '</table>';

$pdf->writeHTML($measurement_layout, true, false, false, false, '');
$pdf->Ln(8);

$size_count = count($size_headers) > 0 ? count($size_headers) : 1;
$first_col_width = 26;
$remaining_width = 100 - $first_col_width;
$group_col_width = $remaining_width / $size_count;
$sub_col_width = $group_col_width / 3;

$tbl = '<table cellpadding="7" border="1" width="100%" style="font-size:11px;border-collapse:collapse;border:1px solid #bfc3cb;">';
$tbl .= '<thead>';
$tbl .= '<tr style="background-color:#f1f3f6;">';
$tbl .= '<th rowspan="2" nowrap="nowrap" width="' . number_format($first_col_width, 3, '.', '') . '%" align="left" style="border:1px solid #bfc3cb;white-space:nowrap;font-weight:800;"><b><nobr>Garment / Measurement</nobr></b></th>';
foreach ($size_headers as $size_header) {
    $tbl .= '<th colspan="3" nowrap="nowrap" width="' . number_format($group_col_width, 3, '.', '') . '%" align="center" style="border:1px solid #bfc3cb;white-space:nowrap;font-weight:800;"><b><nobr>' . html_escape($size_header) . '</nobr></b></th>';
}
$tbl .= '</tr>';
$tbl .= '<tr style="background-color:#f7f8fa;">';
foreach ($size_headers as $size_header) {
    $tbl .= '<th nowrap="nowrap" width="' . number_format($sub_col_width, 3, '.', '') . '%" align="center" style="border:1px solid #bfc3cb;white-space:nowrap;font-weight:800;"><b><nobr>Original</nobr></b></th>';
    $tbl .= '<th nowrap="nowrap" width="' . number_format($sub_col_width, 3, '.', '') . '%" align="center" style="border:1px solid #bfc3cb;white-space:nowrap;font-weight:800;"><b><nobr>Actual</nobr></b></th>';
    $tbl .= '<th nowrap="nowrap" width="' . number_format($sub_col_width, 3, '.', '') . '%" align="center" style="border:1px solid #bfc3cb;white-space:nowrap;font-weight:800;"><b><nobr>Diff</nobr></b></th>';
}
$tbl .= '</tr>';
$tbl .= '</thead><tbody>';

if (!empty($grid_rows)) {
    foreach ($grid_rows as $grid_row) {
        $size_values = isset($grid_row['sizes']) && is_array($grid_row['sizes']) ? $grid_row['sizes'] : [];
        $tbl .= '<tr>';
        $tbl .= '<td nowrap="nowrap" width="' . number_format($first_col_width, 3, '.', '') . '%" align="left" valign="middle" style="border:1px solid #bfc3cb;white-space:nowrap;font-weight:700;"><b><nobr>' . html_escape(isset($grid_row['garment']) ? $grid_row['garment'] : '') . '</nobr></b></td>';

        foreach ($size_headers as $size_header) {
            $cell = isset($size_values[$size_header]) && is_array($size_values[$size_header]) ? $size_values[$size_header] : [];
            $o = isset($cell['original_qty']) ? trim((string) $cell['original_qty']) : '';
            $a = isset($cell['actual_qty']) ? trim((string) $cell['actual_qty']) : '';
            $d = isset($cell['diff_qty']) ? trim((string) $cell['diff_qty']) : '';

            $tbl .= '<td nowrap="nowrap" width="' . number_format($sub_col_width, 3, '.', '') . '%" align="center" style="border:1px solid #bfc3cb;white-space:nowrap;font-weight:700;"><nobr>' . html_escape($o) . '</nobr></td>';
            $tbl .= '<td nowrap="nowrap" width="' . number_format($sub_col_width, 3, '.', '') . '%" align="center" style="border:1px solid #bfc3cb;white-space:nowrap;font-weight:700;"><nobr>' . html_escape($a) . '</nobr></td>';

            $diff_cell_style = 'border:1px solid #bfc3cb;white-space:nowrap;font-weight:900;font-size:12px;color:#8b0000;';
            $diff_display = html_escape($d);

            $tbl .= '<td nowrap="nowrap" width="' . number_format($sub_col_width, 3, '.', '') . '%" align="center" style="' . $diff_cell_style . '"><nobr>' . $diff_display . '</nobr></td>';
        }

        $tbl .= '</tr>';
    }
} else {
    $tbl .= '<tr><td colspan="' . ((count($size_headers) * 3) + 1) . '" align="center">No measurement rows found.</td></tr>';
}

$tbl .= '</tbody></table>';

$pdf->writeHTML($tbl, true, false, false, false, '');
$pdf->Ln(12);

$signoff_layout = '<table cellpadding="0" cellspacing="0" width="100%" style="border-collapse:collapse;">';
$signoff_layout .= '<tr>';
$signoff_layout .= '<td width="25%" align="center" style="padding-top:14px;font-size:11px;font-weight:900;color:#000000;letter-spacing:0.4px;">PREPARED BY</td>';
$signoff_layout .= '<td width="25%" align="center" style="padding-top:14px;font-size:11px;font-weight:900;color:#000000;letter-spacing:0.4px;">VERIFIED BY</td>';
$signoff_layout .= '<td width="25%" align="center" style="padding-top:14px;font-size:11px;font-weight:900;color:#000000;letter-spacing:0.4px;">RECEIVED BY</td>';
$signoff_layout .= '<td width="25%" align="center" style="padding-top:14px;font-size:11px;font-weight:900;color:#000000;letter-spacing:0.4px;">AUTHORISED BY</td>';
$signoff_layout .= '</tr>';
$signoff_layout .= '</table>';

$pdf->writeHTML($signoff_layout, true, false, false, false, '');
