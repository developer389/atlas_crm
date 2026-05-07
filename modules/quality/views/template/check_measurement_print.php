<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$measurement_code = isset($measurement_code) ? $measurement_code : '';
$style_no = isset($style_no) ? $style_no : '';
$template_name = isset($template_name) ? $template_name : '';
$template_code = isset($template_code) ? $template_code : '';
$garment_type = isset($garment_type) ? $garment_type : '';
$color = isset($color) ? trim((string) $color) : '';
$sample_stage = isset($sample_stage) ? $sample_stage : '';
$created_at = isset($created_at) ? $created_at : '';
$size_headers = isset($size_headers) && is_array($size_headers) ? $size_headers : [];
$grid_rows = isset($grid_rows) && is_array($grid_rows) ? $grid_rows : [];
$company_logo_url = isset($company_logo_url) ? $company_logo_url : '';
$company_name = trim((string) get_option('companyname'));
$company_address = trim((string) get_option('company_address'));
$company_phone = trim((string) get_option('companyphonenumber'));
$company_vat = trim((string) get_option('company_vat'));
$garment_image_url = isset($garment_image_url) ? trim((string) $garment_image_url) : '';
$created_at_display = !empty($created_at) ? _dt($created_at) : '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo html_escape($measurement_code !== '' ? $measurement_code : 'Check Measurement Print'); ?></title>
    <style>
        :root {
            --cm-title-size: 44px;
            --cm-code-size: 27px;
            --cm-company-size: 32px;
            --cm-meta-size: 31px;
            --cm-table-head-size: 12px;
            --cm-table-cell-size: 11px;
            --cm-table-head-weight: 800;
            --cm-table-cell-weight: 600;
            --cm-row-padding-y: 7px;
            --cm-row-padding-x: 6px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 34px;
            font-family: Arial, sans-serif;
            background: #ededed;
            color: #111;
        }
        .page {
            width: 1140px;
            max-width: 100%;
            margin: 0 auto;
            background: #fff;
            padding: 72px 86px 56px;
        }
        .title-wrap { margin-bottom: 18px; }
        .title-bar {
            position: relative;
            min-height: 56px;
        }
        .title-main {
            text-align: center;
        }
        .title-meta {
            position: absolute;
            top: 0;
            right: 0;
            text-align: right;
            font-size: 14px;
            line-height: 1.35;
            font-weight: 700;
            padding-top: 2px;
            white-space: nowrap;
        }
        .doc-title {
            font-weight: 700;
            font-size: var(--cm-title-size);
            line-height: 1.08;
            margin: 0;
            letter-spacing: 0.3px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 28px;
            margin-top: 10px;
            margin-bottom: 36px;
        }
        .company-info {
            width: 50%;
            font-size: var(--cm-company-size);
            line-height: 1.05;
            margin: 0;
            white-space: pre-line;
        }
        .company-info .name {
            font-weight: 700;
            margin-bottom: 4px;
        }
        .meta {
            width: 50%;
            font-size: var(--cm-meta-size);
            line-height: 1.05;
            text-align: right;
            margin-top: 0;
            padding-right: 6px;
        }
        .meta .line {
            margin-top: 8px;
            margin-bottom: 8px;
        }
        .meta .label {
            font-weight: 700;
        }
        .meta-image {
            margin-top: 12px;
            text-align: right;
        }
        .meta-image img {
            max-width: 210px;
            max-height: 140px;
            width: auto;
            height: auto;
            border: 1px solid #999;
            background: #fff;
            padding: 2px;
        }

        .grid-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-top: 6px;
            border: none;
            background: #fff;
        }
        .grid-table th,
        .grid-table td {
            border: none;
            padding: 8px 10px;
            text-align: left;
            vertical-align: top;
            font-size: 14px;
            line-height: 1.35;
        }
        .grid-table thead th {
            background: #e3e6eb;
            font-weight: 700;
            font-size: 15px;
        }
        .grid-table .garment-head {
            width: 26%;
        }
        .grid-table .garment-cell {
            white-space: normal;
            word-break: break-word;
            line-height: 1.15;
            vertical-align: top;
        }
        .sub-header th {
            background: #eef3f9 !important;
        }
        .sign {
            margin-top: 56px;
            width: 320px;
            border-top: 1px solid #222;
            padding-top: 7px;
            font-size: 12px;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .page { margin: 0; width: auto; max-width: none; padding: 24px; }
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="title-wrap">
            <div class="title-bar">
                <div class="title-main">
                    <div class="doc-title">CHECK MEASUREMENT</div>
                </div>
                <div class="title-meta">
                    <div># <?php echo html_escape($measurement_code); ?></div>
                    <div>Date: <?php echo html_escape($created_at_display); ?></div>
                </div>
            </div>
        </div>

        <div class="info-row">
            <div class="company-info">
                <div class="name"><?php echo html_escape($company_name); ?></div>
                <?php echo nl2br(html_escape($company_address)); ?>
            </div>
            <div class="meta">
                <div class="line"><span class="label">Style No:</span> <?php echo html_escape($style_no); ?></div>
                <div class="line"><span class="label">Template Name:</span> <?php echo html_escape($template_name); ?></div>
                <div class="line"><span class="label">Color:</span> <?php echo html_escape($color !== '' ? $color : '-'); ?></div>
                <div class="line"><span class="label">Garment Type:</span> <?php echo html_escape($garment_type); ?></div>
                <div class="line"><span class="label">Sample Type:</span> <?php echo html_escape($sample_stage); ?></div>
                <?php if ($garment_image_url !== '') { ?>
                    <div class="meta-image">
                        <img src="<?php echo html_escape($garment_image_url); ?>" alt="Garment Image">
                    </div>
                <?php } ?>
            </div>
        </div>

        <table class="grid-table">
            <thead>
                <tr>
                    <th rowspan="2" class="garment-head">Garment / Measurement</th>
                    <?php foreach ($size_headers as $size_header) { ?>
                        <th colspan="3"><?php echo html_escape($size_header); ?></th>
                    <?php } ?>
                </tr>
                <tr class="sub-header">
                    <?php foreach ($size_headers as $size_header) { ?>
                        <th>Original</th>
                        <th>Actual</th>
                        <th>Diff</th>
                    <?php } ?>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($grid_rows)) { ?>
                    <?php foreach ($grid_rows as $grid_row) { ?>
                        <?php $size_values = isset($grid_row['sizes']) && is_array($grid_row['sizes']) ? $grid_row['sizes'] : []; ?>
                        <tr>
                            <td class="garment-cell"><?php echo html_escape(isset($grid_row['garment']) ? $grid_row['garment'] : ''); ?></td>
                            <?php foreach ($size_headers as $size_header) { ?>
                                <?php $cell = isset($size_values[$size_header]) && is_array($size_values[$size_header]) ? $size_values[$size_header] : []; ?>
                                <td><?php echo html_escape(isset($cell['original_qty']) ? $cell['original_qty'] : ''); ?></td>
                                <td><?php echo html_escape(isset($cell['actual_qty']) ? $cell['actual_qty'] : ''); ?></td>
                                <td><?php echo html_escape(isset($cell['diff_qty']) ? $cell['diff_qty'] : ''); ?></td>
                            <?php } ?>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="<?php echo (count($size_headers) * 3) + 1; ?>">No measurement rows found.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="sign">Authorized Signature</div>
    </div>
</body>
</html>
