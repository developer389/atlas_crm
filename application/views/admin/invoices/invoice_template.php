<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="<?= (! isset($invoice) || (isset($invoice) && count($invoices_to_merge) == 0 && (! isset($invoice_from_project) && count($expenses_to_bill) == 0 || $invoice->status == Invoices_model::STATUS_CANCELLED))) ? 'hide' : ''; ?>"
    id="invoice_top_info">
    <div class="panel_s">
        <div class="panel-body tw-bg-gradient-to-l tw-from-transparent tw-to-neutral-50">
            <div class="row">
                <div id="merge" class="col-md-6">
                    <?php if (isset($invoice)) {
                        $this->load->view('admin/invoices/merge_invoice', ['invoices_to_merge' => $invoices_to_merge]);
                    } ?>
                </div>
                <!--  When invoicing from project area the expenses are not visible here because you can select to bill expenses while trying to invoice project -->
                <?php if (! isset($invoice_from_project)) { ?>
                <div id="expenses_to_bill" class="col-md-6">
                    <?php if (isset($invoice) && $invoice->status != Invoices_model::STATUS_CANCELLED) {
                        $this->load->view('admin/invoices/bill_expenses', ['expenses_to_bill' => $expenses_to_bill]);
                    } ?>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<div class="panel_s invoice accounting-template">
    <div class="additional"></div>
    <div class="panel-body">
        <?php hooks()->do_action('before_render_invoice_template', $invoice ?? null); ?>
        <?php if (isset($invoice)) {
            echo form_hidden('merge_current_invoice', $invoice->id);
        } ?>
        <div class="row">
            <div class="col-md-6">
                <div class="f_client_id">
                    <div class="form-group select-placeholder">
                        <label for="clientid"
                            class="control-label"><?= _l('invoice_select_customer'); ?></label>
                        <select id="clientid" name="clientid" data-live-search="true" data-width="100%"
                            class="ajax-search<?= isset($invoice) && empty($invoice->clientid) ? ' customer-removed' : ''; ?>"
                            data-none-selected-text="<?= _l('dropdown_non_selected_tex'); ?>">
                            <?php $selected = isset($invoice) ? $invoice->clientid : ($customer_id ?? ''); ?>
                            <?php if ($selected != '') {
                                $rel_data = get_relation_data('customer', $selected);
                                $rel_val  = get_relation_values($rel_data, 'customer');
                                echo '<option value="' . $rel_val['id'] . '" selected>' . $rel_val['name'] . '</option>';
                            } ?>
                        </select>
                    </div>
                </div>
                <?php
                                        if (! isset($invoice_from_project)) { ?>
                <div class="form-group select-placeholder projects-wrapper<?php if ((! isset($invoice)) || (isset($invoice) && ! customer_has_projects($invoice->clientid))) {
                    echo (isset($customer_id) && (! isset($project_id) || ! $project_id)) ? ' hide' : '';
                } ?>">
                    <label
                        for="project_id"><?= _l('project'); ?></label>
                    <div id="project_ajax_search_wrapper">
                        <select name="project_id" id="project_id" class="projects ajax-search" data-live-search="true"
                            data-width="100%"
                            data-none-selected-text="<?= _l('dropdown_non_selected_tex'); ?>">
                            <?php $project_id = isset($invoice) && $invoice->project_id ?
                                $invoice->project_id :
                                ($project_id ?? ''); ?>

                            <?php if ($project_id) {
                                echo '<option value="' . $project_id . '" selected>' . e(get_project_name_by_id($project_id)) . '</option>';
                            } ?>
                        </select>
                    </div>
                </div>
                <?php } ?>
                <div class="row">
                    <div class="col-md-12">
                        <hr class="hr-10" />
                        <a href="#" class="edit_shipping_billing_info" data-toggle="modal"
                            data-target="#billing_and_shipping_details"><i class="fa-regular fa-pen-to-square"></i></a>
                        <?php include_once APPPATH . 'views/admin/invoices/billing_and_shipping_template.php'; ?>
                    </div>
                    <div class="col-md-6">
                        <p class="bold">
                            <?= _l('invoice_bill_to'); ?>
                        </p>
                        <address>
                            <span class="billing_street">
                                <?php $billing_street = (isset($invoice) ? $invoice->billing_street : '--'); ?>
                                <?php $billing_street = ($billing_street == '' ? '--' : $billing_street); ?>
                                <?= process_text_content_for_display($billing_street); ?></span><br>
                            <span class="billing_city">
                                <?php $billing_city = (isset($invoice) ? $invoice->billing_city : '--'); ?>
                                <?php $billing_city = ($billing_city == '' ? '--' : $billing_city); ?>
                                <?= e($billing_city); ?></span>,
                            <span class="billing_state">
                                <?php $billing_state = (isset($invoice) ? $invoice->billing_state : '--'); ?>
                                <?php $billing_state = ($billing_state == '' ? '--' : $billing_state); ?>
                                <?= e($billing_state); ?></span>
                            <br />
                            <span class="billing_country">
                                <?php $billing_country = (isset($invoice) ? get_country_short_name($invoice->billing_country) : '--'); ?>
                                <?php $billing_country = ($billing_country == '' ? '--' : $billing_country); ?>
                                <?= e($billing_country); ?></span>,
                            <span class="billing_zip">
                                <?php $billing_zip = (isset($invoice) ? $invoice->billing_zip : '--'); ?>
                                <?php $billing_zip = ($billing_zip == '' ? '--' : $billing_zip); ?>
                                <?= e($billing_zip); ?></span>
                        </address>
                    </div>
                    <div class="col-md-6">
                        <p class="bold">
                            <?= _l('ship_to'); ?>
                        </p>
                        <address>
                            <span class="shipping_street">
                                <?php $shipping_street = (isset($invoice) ? $invoice->shipping_street : '--'); ?>
                                <?php $shipping_street = ($shipping_street == '' ? '--' : $shipping_street); ?>
                                <?= process_text_content_for_display($shipping_street); ?></span><br>
                            <span class="shipping_city">
                                <?php $shipping_city = (isset($invoice) ? $invoice->shipping_city : '--'); ?>
                                <?php $shipping_city = ($shipping_city == '' ? '--' : $shipping_city); ?>
                                <?= e($shipping_city); ?></span>,
                            <span class="shipping_state">
                                <?php $shipping_state = (isset($invoice) ? $invoice->shipping_state : '--'); ?>
                                <?php $shipping_state = ($shipping_state == '' ? '--' : $shipping_state); ?>
                                <?= e($shipping_state); ?></span>
                            <br />
                            <span class="shipping_country">
                                <?php $shipping_country = (isset($invoice) ? get_country_short_name($invoice->shipping_country) : '--'); ?>
                                <?php $shipping_country = ($shipping_country == '' ? '--' : $shipping_country); ?>
                                <?= e($shipping_country); ?></span>,
                            <span class="shipping_zip">
                                <?php $shipping_zip = (isset($invoice) ? $invoice->shipping_zip : '--'); ?>
                                <?php $shipping_zip = ($shipping_zip == '' ? '--' : $shipping_zip); ?>
                                <?= e($shipping_zip); ?></span>
                        </address>
                    </div>
                </div>
                <?php $next_invoice_number = get_option('next_invoice_number'); ?>
                <?php $format              = get_option('invoice_number_format'); ?>
                <?php
if (isset($invoice)) {
    $format = $invoice->number_format;
}

$prefix = get_option('invoice_prefix');

if ($format == 1) {
    $__number = $next_invoice_number;
    if (isset($invoice)) {
        $__number = $invoice->number;
        $prefix   = '<span id="prefix">' . $invoice->prefix . '</span>';
    }
} elseif ($format == 2) {
    if (isset($invoice)) {
        $__number = $invoice->number;
        $prefix   = $invoice->prefix;
        $prefix   = '<span id="prefix">' . $prefix . '</span><span id="prefix_year">' . date('Y', strtotime($invoice->date)) . '</span>/';
    } else {
        $__number = $next_invoice_number;
        $prefix   = $prefix . '<span id="prefix_year">' . date('Y') . '</span>/';
    }
} elseif ($format == 3) {
    if (isset($invoice)) {
        $yy       = date('y', strtotime($invoice->date));
        $__number = $invoice->number;
        $prefix   = '<span id="prefix">' . $invoice->prefix . '</span>';
    } else {
        $yy       = date('y');
        $__number = $next_invoice_number;
    }
} elseif ($format == 4) {
    if (isset($invoice)) {
        $yyyy     = date('Y', strtotime($invoice->date));
        $mm       = date('m', strtotime($invoice->date));
        $__number = $invoice->number;
        $prefix   = '<span id="prefix">' . $invoice->prefix . '</span>';
    } else {
        $yyyy     = date('Y');
        $mm       = date('m');
        $__number = $next_invoice_number;
    }
}

$_is_draft            = (isset($invoice) && $invoice->status == Invoices_model::STATUS_DRAFT) ? true : false;
$_invoice_number      = str_pad($__number, get_option('number_padding_prefixes'), '0', STR_PAD_LEFT);
$isedit               = isset($invoice) ? 'true' : 'false';
$data_original_number = isset($invoice) ? $invoice->number : 'false';

?>
                <div class="form-group">
                    <label for="number">
                        <?= _l('invoice_add_edit_number'); ?>
                        <i class="fa-regular fa-circle-question" data-toggle="tooltip"
                            data-title="<?= _l('invoice_number_not_applied_on_draft') ?>"
                            data-placement="top"></i>
                    </label>
                    <div class="input-group">
                        <span class="input-group-addon">
                            <?php if (isset($invoice)) { ?>
                            <a href="#" onclick="return false;" data-toggle="popover"
                                data-container='._transaction_form' data-html="true"
                                data-content="<label class='control-label'><?= _l('settings_sales_invoice_prefix'); ?></label><div class='input-group'><input name='s_prefix' type='text' class='form-control' value='<?= e($invoice->prefix); ?>'></div><button type='button' onclick='save_sales_number_settings(this); return false;' data-url='<?= admin_url('invoices/update_number_settings/' . $invoice->id); ?>' class='btn btn-primary btn-block mtop15'><?= _l('submit'); ?></button>">
                                <i class="fa fa-cog"></i>
                            </a>
                            <?php } ?>
                            <?= $prefix; ?>
                        </span>
                        <input type="text" name="number" class="form-control"
                            value="<?= ($_is_draft) ? 'DRAFT' : $_invoice_number; ?>"
                            data-isedit="<?= e($isedit); ?>"
                            data-original-number="<?= e($data_original_number); ?>"
                            <?= ($_is_draft) ? 'disabled' : '' ?>>
                        <?php if ($format == 3) { ?>
                        <span class="input-group-addon">
                            <span id="prefix_year"
                                class="format-n-yy"><?= e($yy); ?></span>
                        </span>
                        <?php } elseif ($format == 4) { ?>
                        <span class="input-group-addon">
                            <span id="prefix_month"
                                class="format-mm-yyyy"><?= e($mm); ?></span>
                            /
                            <span id="prefix_year"
                                class="format-mm-yyyy"><?= e($yyyy); ?></span>
                        </span>
                        <?php } ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <?php $value      = isset($invoice) ? _d($invoice->date) : _d(date('Y-m-d')); ?>
                        <?php $date_attrs = (isset($invoice) && $invoice->recurring > 0 && $invoice->last_recurring_date != null) ? ['disabled' => true] : []; ?>
                        <?= render_date_input('date', 'invoice_add_edit_date', $value, $date_attrs); ?>
                    </div>
                    <div class="col-md-6">
                        <?php $value = isset($invoice) ? _d($invoice->duedate) : (get_option('invoice_due_after') != 0 ? _d(date('Y-m-d', strtotime('+' . get_option('invoice_due_after') . ' DAY'))) : ''); ?>
                        <?= render_date_input('duedate', 'invoice_add_edit_duedate', $value); ?>
                    </div>
                </div>
                <?php if (is_invoices_overdue_reminders_enabled()) { ?>
                <div class="form-group">
                    <div class="checkbox checkbox-danger">
                        <input type="checkbox"
                            <?= isset($invoice) && $invoice->cancel_overdue_reminders == 1 ? 'checked' : ''; ?>
                        id="cancel_overdue_reminders" name="cancel_overdue_reminders">
                        <label
                            for="cancel_overdue_reminders"><?= _l('cancel_overdue_reminders_invoice') ?></label>
                    </div>
                </div>
                <?php } ?>
                <?php $rel_id = (isset($invoice) ? $invoice->id : false); ?>
                <?php if (isset($custom_fields_rel_transfer)) {
                    $rel_id = $custom_fields_rel_transfer;
                } ?>
                <?= render_custom_fields('invoice', $rel_id); ?>
            </div>
            <div class="col-md-6">
                <div class="tw-ml-3">
                    <div class="form-group">
                        <label for="tags" class="control-label"><i class="fa fa-tag" aria-hidden="true"></i>
                            <?= _l('tags'); ?></label>
                        <input type="text" class="tagsinput" id="tags" name="tags"
                            value="<?= isset($invoice) ? prep_tags_input(get_tags_in($invoice->id, 'invoice')) : ''; ?>"
                            data-role="tagsinput">
                    </div>
                    <div
                        class="form-group mbot15<?= count($payment_modes) > 0 ? ' select-placeholder' : ''; ?>">
                        <label for="allowed_payment_modes"
                            class="control-label"><?= _l('invoice_add_edit_allowed_payment_modes'); ?></label>
                        <br />
                        <?php if (count($payment_modes) > 0) { ?>
                        <select class="selectpicker"
                            data-toggle="<?= $this->input->get('allowed_payment_modes'); ?>"
                            name="allowed_payment_modes[]" data-actions-box="true" multiple="true" data-width="100%"
                            data-title="<?= _l('dropdown_non_selected_tex'); ?>">
                            <?php foreach ($payment_modes as $mode) {
                                $selected = '';
                                if (isset($invoice)) {
                                    if ($invoice->allowed_payment_modes) {
                                        $inv_modes = unserialize($invoice->allowed_payment_modes);
                                        if (is_array($inv_modes)) {
                                            foreach ($inv_modes as $_allowed_payment_mode) {
                                                if ($_allowed_payment_mode == $mode['id']) {
                                                    $selected = ' selected';
                                                }
                                            }
                                        }
                                    }
                                } else {
                                    if ($mode['selected_by_default'] == 1) {
                                        $selected = ' selected';
                                    }
                                } ?>
                            <option
                                value="<?= e($mode['id']); ?>"
                                <?= e($selected); ?>>
                                <?= e($mode['name']); ?>
                            </option>
                            <?php
                            } ?>
                        </select>
                        <?php } else { ?>
                        <p class="tw-text-neutral-500">
                            <?= _l('invoice_add_edit_no_payment_modes_found'); ?>
                        </p>
                        <a class="btn btn-primary btn-sm"
                            href="<?= admin_url('paymentmodes'); ?>">
                            <?= _l('new_payment_mode'); ?>
                        </a>
                        <?php } ?>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <?php
                                     $currency_attr = ['disabled' => true, 'data-show-subtext' => true];
$currency_attr                                      = apply_filters_deprecated('invoice_currency_disabled', [$currency_attr], '2.3.0', 'invoice_currency_attributes');

foreach ($currencies as $currency) {
    if ($currency['isdefault'] == 1) {
        $currency_attr['data-base'] = $currency['id'];
    }
    if (isset($invoice)) {
        if ($currency['id'] == $invoice->currency) {
            $selected = $currency['id'];
        }
    } else {
        if ($currency['isdefault'] == 1) {
            $selected = $currency['id'];
        }
    }
}
$currency_attr = hooks()->apply_filters('invoice_currency_attributes', $currency_attr);
?>
                            <?= render_select('currency', $currencies, ['id', 'name', 'symbol'], 'invoice_add_edit_currency', $selected, $currency_attr); ?>
                        </div>
                        <div class="col-md-6">
                            <?php
                                $selected = isset($invoice) ? $invoice->sale_agent : (get_option('automatically_set_logged_in_staff_sales_agent') == '1' ? get_staff_user_id() : '');

foreach ($staff as $member) {
    if (isset($invoice) && $invoice->sale_agent == $member['staffid']) {
        $selected = $member['staffid'];
        break;
    }
}

echo render_select('sale_agent', $staff, ['staffid', ['firstname', 'lastname']], 'sale_agent_string', $selected);
?>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group select-placeholder" <?php if (isset($invoice) && ! empty($invoice->is_recurring_from)) { ?>
                                data-toggle="tooltip"
                                data-title="<?= _l('create_recurring_from_child_error_message', [_l('invoice_lowercase'), _l('invoice_lowercase'), _l('invoice_lowercase')]); ?>"
                                <?php } ?>>
                                <label for="recurring" class="control-label">
                                    <?= _l('invoice_add_edit_recurring'); ?>
                                </label>
                                <select class="selectpicker" data-width="100%" name="recurring"
                                    data-none-selected-text="<?= _l('dropdown_non_selected_tex'); ?>"
                                    <?php
                        // The problem is that this invoice was generated from previous recurring invoice
                        // Then this new invoice you set it as recurring but the next invoice date was still taken from the previous invoice.
                        if (isset($invoice) && ! empty($invoice->is_recurring_from)) {
                            echo 'disabled';
                        } ?>>
                                    <?php for ($i = 0; $i <= 12; $i++) { ?>
                                    <?php
                              $selected = '';
                                        if (isset($invoice)) {
                                            if ($invoice->custom_recurring == 0) {
                                                if ($invoice->recurring == $i) {
                                                    $selected = 'selected';
                                                }
                                            }
                                        }
                                        if ($i == 0) {
                                            $reccuring_string = _l('invoice_add_edit_recurring_no');
                                        } elseif ($i == 1) {
                                            $reccuring_string = _l('invoice_add_edit_recurring_month', $i);
                                        } else {
                                            $reccuring_string = _l('invoice_add_edit_recurring_months', $i);
                                        }
                                        ?>
                                    <option value="<?= e($i); ?>" <?= e($selected); ?>>
                                        <?= e($reccuring_string); ?>
                                    </option>
                                    <?php } ?>
                                    <option value="custom" <?= isset($invoice) && $invoice->recurring != 0 && $invoice->custom_recurring == 1 ? 'selected' : ''; ?>>
                                        <?= _l('recurring_custom'); ?>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group select-placeholder">
                                <label for="discount_type"
                                    class="control-label"><?= _l('discount_type'); ?></label>
                                <select name="discount_type" class="selectpicker" data-width="100%"
                                    data-none-selected-text="<?= _l('dropdown_non_selected_tex'); ?>">
                                    <option value="" selected>
                                        <?= _l('no_discount'); ?>
                                    </option>
                                    <option value="before_tax" <?= isset($invoice) && $invoice->discount_type == 'before_tax' ? 'selected' : ''; ?>>
                                        <?= _l('discount_type_before_tax'); ?>
                                    </option>
                                    <option value="after_tax" <?= isset($invoice) && $invoice->discount_type == 'after_tax' ? 'selected' : ''; ?>>
                                        <?= _l('discount_type_after_tax'); ?>
                                    </option>

                                </select>
                            </div>
                        </div>
                        <div
                            class="recurring_custom<?= (isset($invoice) && $invoice->custom_recurring != 1) || (! isset($invoice)) ? ' hide' : ''; ?>">
                            <div class="col-md-6">
                                <?php $value = (isset($invoice) && $invoice->custom_recurring == 1 ? $invoice->recurring : 1); ?>
                                <?= render_input('repeat_every_custom', '', $value, 'number', ['min' => 1]); ?>
                            </div>
                            <div class="col-md-6">
                                <select name="repeat_type_custom" id="repeat_type_custom" class="selectpicker"
                                    data-width="100%"
                                    data-none-selected-text="<?= _l('dropdown_non_selected_tex'); ?>">
                                    <?php $selectedType = isset($invoice) && $invoice->custom_recurring == 1 ? $invoice->recurring_type : ''; ?>
                                    <option value="day" <?= $selectedType == 'day' ? 'selected' : ''; ?>><?= _l('invoice_recurring_days'); ?>
                                    </option>
                                    <option value="week" <?= $selectedType == 'week' ? 'selected' : ''; ?>><?= _l('invoice_recurring_weeks'); ?>
                                    </option>
                                    <option value="month" <?= $selectedType == 'month' ? 'selected' : ''; ?>><?= _l('invoice_recurring_months'); ?>
                                    </option>
                                    <option value="year" <?= $selectedType == 'year' ? 'selected' : ''; ?>><?= _l('invoice_recurring_years'); ?>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div id="cycles_wrapper"
                            class="<?= ! isset($invoice) || (isset($invoice) && $invoice->recurring == 0) ? 'hide' : ''; ?>">
                            <div class="col-md-12">
                                <?php $value = (isset($invoice) ? $invoice->cycles : 0); ?>
                                <div class="form-group recurring-cycles">
                                    <label
                                        for="cycles"><?= _l('recurring_total_cycles'); ?>
                                        <?php if (isset($invoice) && $invoice->total_cycles > 0) {
                                            echo '<small>' . e(_l('cycles_passed', $invoice->total_cycles)) . '</small>';
                                        } ?>
                                    </label>
                                    <div class="input-group">
                                        <input type="number" class="form-control"
                                            <?= $value == 0 ? 'disabled' : ''; ?>
                                        name="cycles" id="cycles"
                                        value="<?= e($value); ?>"
                                        <?php if (isset($invoice) && $invoice->total_cycles > 0) {
                                            echo 'min="' . e($invoice->total_cycles) . '"';
                                        } ?>>
                                        <div class="input-group-addon">
                                            <div class="checkbox">
                                                <input type="checkbox"
                                                    <?= $value == 0 ? 'checked' : ''; ?>
                                                id="unlimited_cycles">
                                                <label
                                                    for="unlimited_cycles"><?= _l('cycles_infinity'); ?></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php $value = (isset($invoice) ? $invoice->adminnote : ''); ?>
                    <?= render_textarea('adminnote', 'invoice_add_edit_admin_note', $value); ?>

                </div>
            </div>
        </div>
    </div>

    <hr class="hr-panel-separator" />

    <div class="panel-body">
        <div class="row">
            <?php
                $order_entry_orders = isset($order_entry_orders) && is_array($order_entry_orders) ? $order_entry_orders : [];
                $order_entry_styles = isset($order_entry_styles) && is_array($order_entry_styles) ? $order_entry_styles : [];
                $order_entry_order_style_pairs = isset($order_entry_order_style_pairs) && is_array($order_entry_order_style_pairs)
                    ? $order_entry_order_style_pairs
                    : [];
                $has_bill_tasks_select = !isset($invoice_from_project) && isset($billable_tasks);
            ?>
            <div class="col-md-2">
                <div class="form-group mbot10 select-placeholder">
                    <select name="order_no_select" id="order_no_select" class="selectpicker no-margin"
                        data-width="100%"
                        data-none-selected-text="Order No"
                        data-live-search="true">
                        <option value=""></option>
                        <?php foreach ($order_entry_orders as $order_entry_order) { ?>
                        <option
                            value="<?= e($order_entry_order['order_no']); ?>">
                            <?= e($order_entry_order['order_no']); ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>
                <!-- <p class="text-muted no-margin">INR Rate: <span id="order_inr_rate_value">-</span></p> -->
            </div>
            <div class="col-md-2">
                <div class="form-group mbot10 select-placeholder">
                    <select name="style_no_select" id="style_no_select" class="selectpicker no-margin"
                        data-width="100%"
                        data-none-selected-text="Style No"
                        data-live-search="true">
                        <option value=""></option>
                        <?php foreach ($order_entry_styles as $order_entry_style) { ?>
                        <option
                            value="<?= e($order_entry_style['style_no']); ?>">
                            <?= e($order_entry_style['style_no']); ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <?php if ($has_bill_tasks_select) { ?>
            <div class="col-md-3">
                <div class="form-group select-placeholder input-group-select form-group-select-task_select popover-250">
                    <div class="input-group input-group-select">
                        <select name="task_select" data-live-search="true" id="task_select"
                            class="selectpicker no-margin _select_input_group" data-width="100%"
                            data-none-selected-text="<?= _l('bill_tasks'); ?>">
                            <option value=""></option>
                            <?php foreach ($billable_tasks as $task_billable) { ?>
                            <option
                                value="<?= e($task_billable['id']); ?>"
                                <?php if ($task_billable['started_timers'] == true) { ?>disabled
                                class="text-danger"
                                data-subtext="<?= _l('invoice_task_billable_timers_found'); ?>"
                                <?php } else {
                                    $task_rel_data  = get_relation_data($task_billable['rel_type'], $task_billable['rel_id']);
                                    $task_rel_value = get_relation_values($task_rel_data, $task_billable['rel_type']); ?>
                                data-subtext="<?= $task_billable['rel_type'] == 'project' ? '' : $task_rel_value['name']; ?>"
                                <?php
                                } ?>><?= e($task_billable['name']); ?>
                            </option>
                            <?php } ?>
                        </select>
                        <div class="input-group-addon input-group-addon-bill-tasks-help">
                            <?php
                    if (isset($invoice) && ! empty($invoice->project_id)) {
                        $help_text = _l('showing_billable_tasks_from_project') . ' ' . get_project_name_by_id($invoice->project_id);
                    } else {
                        $help_text = _l('invoice_task_item_project_tasks_not_included');
                    }
                echo '<span class="pointer popover-invoker" data-container=".form-group-select-task_select"
                      data-trigger="click" data-placement="top" data-toggle="popover" data-content="' . $help_text . '">
                      <i class="fa-regular fa-circle-question"></i></span>'; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            } ?>
            <div
                class="col-md-<?= $has_bill_tasks_select ? '5' : '8'; ?> text-right show_quantity_as_wrapper">
                <div class="mtop10">
                    <span><?= _l('show_quantity_as'); ?>
                    </span>
                    <div class="radio radio-primary radio-inline">
                        <input type="radio" value="1" id="sq_1" name="show_quantity_as"
                            data-text="<?= _l('invoice_table_quantity_heading'); ?>"
                            <?= (isset($invoice) && $invoice->show_quantity_as == 1) || (! isset($hours_quantity) && ! isset($qty_hrs_quantity)) ? 'checked' : ''; ?>>
                        <label
                            for="sq_1"><?= _l('quantity_as_qty'); ?></label>
                    </div>

                    <div class="radio radio-primary radio-inline">
                        <input type="radio" value="2" id="sq_2" name="show_quantity_as"
                            data-text="<?= _l('invoice_table_hours_heading'); ?>"
                            <?= (isset($invoice) && $invoice->show_quantity_as == 2) || isset($hours_quantity) ? 'checked' : ''; ?>>
                        <label
                            for="sq_2"><?= _l('quantity_as_hours'); ?></label>
                    </div>

                    <div class="radio radio-primary radio-inline">
                        <input type="radio" value="3" id="sq_3" name="show_quantity_as"
                            data-text="<?= _l('invoice_table_quantity_heading'); ?>/<?= _l('invoice_table_hours_heading'); ?>"
                            <?= (isset($invoice) && $invoice->show_quantity_as == 3) || isset($qty_hrs_quantity) ? 'checked' : ''; ?>>
                        <label
                            for="sq_3"><?= _l('invoice_table_quantity_heading'); ?>/<?= _l('invoice_table_hours_heading'); ?></label>
                    </div>

                </div>
            </div>
        </div>

        <script>
            (function initOrderAndStyleDependentDropdown() {
                "use strict";

                var attempts = 0;
                var maxAttempts = 200;
                var orderStylePairs = <?= json_encode($order_entry_order_style_pairs); ?>;

                function normalize(value) {
                    if (value === null || typeof value === 'undefined') {
                        return '';
                    }
                    return String(value).trim();
                }

                function escapeHtml(value) {
                    return window.jQuery('<div/>').text(normalize(value)).html();
                }

                function start() {
                    if (typeof window.jQuery === 'undefined' || !window.jQuery.fn || typeof window.jQuery.fn.selectpicker !== 'function') {
                        attempts++;
                        if (attempts < maxAttempts) {
                            window.setTimeout(start, 25);
                        }
                        return;
                    }

                    var $ = window.jQuery;
                    var $orderSelect = $('#order_no_select');
                    var $styleSelect = $('#style_no_select');

                    if (!$orderSelect.length || !$styleSelect.length) {
                        return;
                    }

                    var allStylesDesc = [];
                    var styleSeen = {};
                    $styleSelect.find('option').each(function() {
                        var styleNo = normalize($(this).val());
                        if (styleNo !== '' && styleSeen[styleNo] !== true) {
                            styleSeen[styleNo] = true;
                            allStylesDesc.push(styleNo);
                        }
                    });

                    var orderToStyles = {};
                    if ($.isArray(orderStylePairs)) {
                        $.each(orderStylePairs, function(_, row) {
                            var orderNo = normalize(row.order_no);
                            var styleNo = normalize(row.style_no);
                            if (orderNo === '' || styleNo === '') {
                                return;
                            }
                            if (typeof orderToStyles[orderNo] === 'undefined') {
                                orderToStyles[orderNo] = {};
                            }
                            orderToStyles[orderNo][styleNo] = true;
                        });
                    }

                    function getStyleListByOrder(orderNo) {
                        if (orderNo === '') {
                            return allStylesDesc.slice(0);
                        }
                        if (typeof orderToStyles[orderNo] === 'undefined') {
                            return [];
                        }

                        return $.grep(allStylesDesc, function(styleNo) {
                            return orderToStyles[orderNo][styleNo] === true;
                        });
                    }

                    function rebuildStyleOptions() {
                        var selectedOrderNo = normalize($orderSelect.val());
                        var currentStyleNo = normalize($styleSelect.val());
                        var styleList = getStyleListByOrder(selectedOrderNo);
                        var optionsHtml = '<option value=""></option>';

                        $.each(styleList, function(_, styleNo) {
                            var escaped = escapeHtml(styleNo);
                            optionsHtml += '<option value="' + escaped + '">' + escaped + '</option>';
                        });

                        $styleSelect.html(optionsHtml);
                        if (currentStyleNo !== '' && $.inArray(currentStyleNo, styleList) !== -1) {
                            $styleSelect.selectpicker('val', currentStyleNo);
                        } else {
                            $styleSelect.selectpicker('val', '');
                        }
                        $styleSelect.selectpicker('refresh');
                    }

                    $('body').on('changed.bs.select change', '#order_no_select', function() {
                        rebuildStyleOptions();
                    });

                    rebuildStyleOptions();
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', start);
                } else {
                    start();
                }
            })();
        </script>

        <div id="order-qty-summary-wrapper" class="oqs-wrapper">
            <div class="oqs-card">
                <h5 class="oqs-title">Order Quantity Summary</h5>
                <div class="table-responsive">
                    <table class="table oqs-table no-mtop">
                        <thead id="order-qty-summary-view-thead">
                            <tr>
                                <th>GARMENT</th>
                                <th>COLOUR</th>
                                <th>TOTAL</th>
                            </tr>
                        </thead>
                        <tbody id="order-qty-summary-view-tbody">
                            <tr>
                                <td colspan="3" class="text-center text-muted">Select Order No to load data.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="oqs-card">
                <h5 class="oqs-title">Order Quantity</h5>
                <div class="oqs-ratio-toolbar">
                    <label class="oqs-ratio-mode-label">
                        <input type="checkbox" id="oqs-ratio-mode">
                        <span>Ratio Mode</span>
                    </label>
                </div>
                <div class="table-responsive">
                    <table class="table oqs-table no-mtop">
                        <thead id="order-qty-summary-thead">
                            <tr>
                                <th>GARMENT</th>
                                <th>COLOUR</th>
                                <th>TOTAL</th>
                            </tr>
                        </thead>
                        <tbody id="order-qty-summary-tbody">
                            <tr>
                                <td colspan="3" class="text-center text-muted">Select Order No to load data.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <style>
            .oqs-wrapper {
                margin: 14px 0 12px;
            }

            .oqs-card {
                border: 1px solid #dfe3ea;
                border-radius: 8px;
                background: #fff;
                padding: 6px 6px 10px;
            }

            .oqs-title {
                margin: 0 0 10px;
                padding-left: 10px;
                border-left: 3px solid #3b63ff;
                color: #5466ff;
                font-size: 24px;
                font-weight: 600;
            }

            .oqs-ratio-toolbar {
                display: flex;
                align-items: center;
                gap: 10px;
                margin-bottom: 10px;
            }

            .oqs-ratio-mode-label {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-weight: 600;
                color: #374151;
                margin: 0;
            }

            .oqs-ratio-mode-label input[type="checkbox"] {
                margin: 0;
            }

            .oqs-table thead th {
                background: #f4f5f7;
                border-bottom: 1px solid #dfe3ea;
                color: #3b3f46;
                font-size: 12px;
                letter-spacing: 0.4px;
                text-align: center;
            }

            .oqs-table thead th:first-child,
            .oqs-table thead th:nth-child(2),
            .oqs-table tbody td:first-child,
            .oqs-table tbody td:nth-child(2) {
                text-align: left;
            }

            .oqs-table tbody td {
                text-align: center;
                border-top: 1px solid #edf1f7;
            }

            .oqs-table tbody tr.oqs-style-row td {
                background: #ebedf2;
                border-top: 0;
                border-bottom: 1px solid #d9dde6;
                color: #111827;
                font-weight: 600;
                text-align: left;
            }

            .oqs-table tbody td.oqs-total {
                color: #14b85f;
                font-weight: 700;
            }

            .oqs-table tbody td.oqs-size-cell {
                padding: 6px;
            }

            .oqs-size-input {
                width: 88px;
                min-width: 72px;
                margin: 0 auto;
                text-align: center;
                height: 32px;
                padding: 4px 6px;
            }

            .oqs-size-stack {
                display: flex;
                flex-direction: column;
                gap: 4px;
                align-items: center;
            }

            .oqs-ratio-input {
                width: 88px;
                min-width: 72px;
                margin: 0 auto;
                text-align: center;
                height: 32px;
                padding: 4px 6px;
            }

            .oqs-ratio-input.oqs-hidden {
                display: none;
            }

            .oqs-hidden {
                display: none !important;
            }

            .oqs-row-total-input {
                width: 96px;
                min-width: 80px;
                margin: 0 auto;
                text-align: center;
                height: 32px;
                padding: 4px 6px;
            }
        </style>

        <script>
            (function initOrderQuantitySummaryTable() {
                "use strict";

                var attempts = 0;
                var maxAttempts = 220;

                function normalize(value) {
                    if (value === null || typeof value === 'undefined') {
                        return '';
                    }
                    return String(value).trim();
                }

                function toNumber(value) {
                    var normalized = normalize(value).replace(/,/g, '');
                    var parsed = parseFloat(normalized);
                    return isNaN(parsed) ? 0 : parsed;
                }

                function formatNumber(value) {
                    if (!isFinite(value) || value === 0) {
                        return '-';
                    }
                    if (Math.floor(value) === value) {
                        return String(value);
                    }
                    return value.toFixed(2);
                }

                function formatEditableNumber(value) {
                    if (!isFinite(value)) {
                        return '0';
                    }
                    if (Math.floor(value) === value) {
                        return String(value);
                    }
                    return value.toFixed(2);
                }

                function buildCellKey(styleNo, garment, colour, sizeLabel) {
                    return [styleNo, garment, colour, sizeLabel].join('||');
                }

                function start() {
                    if (typeof window.jQuery === 'undefined' || typeof window.admin_url === 'undefined') {
                        attempts++;
                        if (attempts < maxAttempts) {
                            window.setTimeout(start, 25);
                        }
                        return;
                    }

                    var $ = window.jQuery;
                    var $orderSelect = $('#order_no_select');
                    var $styleSelect = $('#style_no_select');
                    var $viewThead = $('#order-qty-summary-view-thead');
                    var $viewTbody = $('#order-qty-summary-view-tbody');
                    var $thead = $('#order-qty-summary-thead');
                    var $tbody = $('#order-qty-summary-tbody');
                    var $ratioModeInput = $('#oqs-ratio-mode');
                    var endpoint = window.admin_url + 'invoices/get_order_quantity_summary_rows';
                    var inrRateEndpoint = window.admin_url + 'invoices/get_order_inr_rate';
                    var orderRowsCache = {};
                    var orderStyleInrRatesCache = {};
                    var pendingOrderRequests = {};
                    var orderInrRateCache = {};
                    var pendingOrderInrRateRequests = {};
                    var sourceQtyByCell = {};
                    var editedQtyByCell = {};
                    var ratioByCell = {};
                    var rowTotalByKey = {};
                    var isRatioMode = false;
                    var activeRequestToken = 0;
                    var activeInrRateRequestToken = 0;
                    var $orderInrRateValue = $('#order_inr_rate_value');

                    if (
                        !$orderSelect.length ||
                        !$styleSelect.length ||
                        !$viewThead.length ||
                        !$viewTbody.length ||
                        !$thead.length ||
                        !$tbody.length
                    ) {
                        return;
                    }

                    function escapeHtml(value) {
                        return $('<div/>').text(normalize(value)).html();
                    }

                    function getStyleInrRate(styleNo, styleInrRateMap) {
                        if (!styleInrRateMap || typeof styleInrRateMap !== 'object') {
                            return '-';
                        }
                        if (typeof styleInrRateMap[styleNo] === 'undefined') {
                            return '-';
                        }
                        var normalizedRate = normalize(styleInrRateMap[styleNo]);
                        return normalizedRate === '' ? '-' : normalizedRate;
                    }

                    function buildRowKey(styleNo, garment, colour) {
                        return [styleNo, garment, colour].join('||');
                    }

                    function normalizeRatioValue(value) {
                        var ratio = toNumber(value);
                        if (!isFinite(ratio) || ratio <= 0) {
                            return 1;
                        }
                        return ratio;
                    }

                    function getRatioValue(cellKey) {
                        if (typeof ratioByCell[cellKey] === 'undefined') {
                            return 1;
                        }
                        return normalizeRatioValue(ratioByCell[cellKey]);
                    }

                    function syncRatioToolbar() {
                        if ($ratioModeInput.length) {
                            $ratioModeInput.prop('checked', isRatioMode);
                        }
                    }

                    function setRowRatioModeState($row) {
                        $row.find('.oqs-ratio-input').toggleClass('oqs-hidden', !isRatioMode);
                        $row.find('.oqs-row-total-input').toggleClass('oqs-hidden', !isRatioMode);
                        $row.find('.oqs-total-text').toggleClass('oqs-hidden', isRatioMode);
                        $row.find('.oqs-size-input').prop('readonly', isRatioMode);
                    }

                    function resetToSourceQuantities() {
                        $tbody.find('.oqs-size-input').each(function() {
                            var $input = $(this);
                            var cellKey = normalize($input.attr('data-cell-key'));
                            var sourceQty = 0;

                            if (typeof sourceQtyByCell[cellKey] !== 'undefined') {
                                sourceQty = toNumber(sourceQtyByCell[cellKey]);
                            }

                            editedQtyByCell[cellKey] = sourceQty;
                            $input.val(formatEditableNumber(sourceQty));
                        });

                        $tbody.find('tr').each(function() {
                            var $row = $(this);
                            if ($row.hasClass('oqs-style-row')) {
                                return;
                            }
                            recalculateRowTotal($row);
                        });
                    }

                    function distributeRowByRatio($row) {
                        var totalQty = 0;
                        var ratioSum = 0;
                        var distributedTotal = 0;
                        var $qtyInputs = $row.find('.oqs-size-input');
                        var qtyInputCount = $qtyInputs.length;
                        var qtyIndex = 0;

                        if (!$row.length || $row.hasClass('oqs-style-row')) {
                            return;
                        }

                        setRowRatioModeState($row);
                        if (!isRatioMode) {
                            recalculateRowTotal($row, false);
                            return;
                        }

                        totalQty = toNumber($row.find('.oqs-row-total-input').val());
                        if (!isFinite(totalQty) || totalQty < 0) {
                            totalQty = 0;
                        }

                        $row.find('.oqs-ratio-input').each(function() {
                            var $ratioInput = $(this);
                            var cellKey = normalize($ratioInput.attr('data-cell-key'));
                            var ratioVal = normalizeRatioValue($ratioInput.val());
                            ratioByCell[cellKey] = ratioVal;
                            $ratioInput.val(formatEditableNumber(ratioVal));
                            ratioSum += ratioVal;
                        });

                        if (ratioSum <= 0) {
                            ratioSum = qtyInputCount > 0 ? qtyInputCount : 1;
                        }

                        $qtyInputs.each(function() {
                            var $qtyInput = $(this);
                            var cellKey = normalize($qtyInput.attr('data-cell-key'));
                            var ratioVal = getRatioValue(cellKey);
                            var calculatedQty = 0;

                            qtyIndex++;
                            if (qtyIndex < qtyInputCount) {
                                calculatedQty = (totalQty * ratioVal) / ratioSum;
                                calculatedQty = Math.round(calculatedQty * 100) / 100;
                                distributedTotal += calculatedQty;
                            } else {
                                calculatedQty = Math.max(0, totalQty - distributedTotal);
                                calculatedQty = Math.round(calculatedQty * 100) / 100;
                            }

                            editedQtyByCell[cellKey] = calculatedQty;
                            $qtyInput.val(formatEditableNumber(calculatedQty));
                        });

                        recalculateRowTotal($row, true);
                    }

                    function setOrderInrRateText(value) {
                        if (!$orderInrRateValue.length) {
                            return;
                        }
                        $orderInrRateValue.text(value);
                    }

                    function renderOrderInrRate(value) {
                        var normalizedValue = normalize(value);
                        setOrderInrRateText(normalizedValue === '' ? '-' : normalizedValue);
                    }

                    function fetchOrderInrRate(orderNo, callback) {
                        if (typeof orderInrRateCache[orderNo] !== 'undefined') {
                            callback(orderInrRateCache[orderNo], false);
                            return;
                        }

                        if (typeof pendingOrderInrRateRequests[orderNo] !== 'undefined') {
                            pendingOrderInrRateRequests[orderNo].push(callback);
                            return;
                        }

                        pendingOrderInrRateRequests[orderNo] = [callback];

                        var requestData = {
                            order_no: orderNo
                        };
                        if (typeof csrfData !== 'undefined' && csrfData.token_name && csrfData.hash) {
                            requestData[csrfData.token_name] = csrfData.hash;
                        }

                        $.ajax({
                            url: inrRateEndpoint,
                            method: 'POST',
                            dataType: 'json',
                            data: requestData
                        }).done(function(response) {
                            var callbacks = pendingOrderInrRateRequests[orderNo] || [];
                            var inrRate = '';
                            var hasError = false;
                            delete pendingOrderInrRateRequests[orderNo];

                            if (!response || response.success !== true) {
                                hasError = true;
                            } else {
                                inrRate = normalize(response.inr_rate);
                                orderInrRateCache[orderNo] = inrRate;
                            }

                            $.each(callbacks, function(_, cb) {
                                cb(inrRate, hasError);
                            });
                        }).fail(function() {
                            var callbacks = pendingOrderInrRateRequests[orderNo] || [];
                            delete pendingOrderInrRateRequests[orderNo];
                            $.each(callbacks, function(_, cb) {
                                cb('', true);
                            });
                        });
                    }

                    function loadOrderInrRate(selectedOrder) {
                        var requestOrderNo = normalize(selectedOrder);
                        var requestToken = 0;

                        if (requestOrderNo === '') {
                            activeInrRateRequestToken++;
                            renderOrderInrRate('');
                            return;
                        }

                        requestToken = ++activeInrRateRequestToken;
                        if (typeof orderInrRateCache[requestOrderNo] !== 'undefined') {
                            renderOrderInrRate(orderInrRateCache[requestOrderNo]);
                            return;
                        }

                        setOrderInrRateText('Loading...');
                        fetchOrderInrRate(requestOrderNo, function(inrRate, hasError) {
                            if (requestToken !== activeInrRateRequestToken) {
                                return;
                            }
                            if (normalize($orderSelect.val()) !== requestOrderNo) {
                                return;
                            }
                            if (hasError) {
                                renderOrderInrRate('');
                                return;
                            }
                            renderOrderInrRate(inrRate);
                        });
                    }

                    function buildHeader($targetThead, sizeList) {
                        var html = '<tr><th>GARMENT</th><th>COLOUR</th>';
                        $.each(sizeList, function(_, sizeLabel) {
                            html += '<th>' + escapeHtml(sizeLabel) + '</th>';
                        });
                        html += '<th>TOTAL</th></tr>';
                        $targetThead.html(html);
                    }

                    function renderEmpty(message) {
                        var emptyRow = '<tr><td colspan="3" class="text-center text-muted">' + escapeHtml(message) + '</td></tr>';
                        buildHeader($viewThead, []);
                        buildHeader($thead, []);
                        $viewTbody.html(emptyRow);
                        $tbody.html(emptyRow);
                    }

                    function getSizeList(rows) {
                        var seen = {};
                        var sizes = [];

                        $.each(rows, function(_, row) {
                            var sizeLabel = normalize(row.size_label).toUpperCase();
                            if (sizeLabel === '' || seen[sizeLabel] === true) {
                                return;
                            }
                            seen[sizeLabel] = true;
                            sizes.push(sizeLabel);
                        });

                        sizes.sort(function(a, b) {
                            return a.localeCompare(b, undefined, {
                                numeric: true,
                                sensitivity: 'base'
                            });
                        });

                        return sizes;
                    }

                    function buildRows(rows, sizeList, styleInrRateMap) {
                        var styleMap = {};
                        var styleOrder = [];
                        var currentSourceQtyByCell = {};

                        $.each(rows, function(_, row) {
                            var styleNo = normalize(row.style_no) !== '' ? normalize(row.style_no) : '-';
                            var garment = normalize(row.garment_type) !== '' ? normalize(row.garment_type) : 'GARMENT';
                            var colour = normalize(row.color) !== '' ? normalize(row.color) : '-';
                            var sizeLabel = normalize(row.size_label).toUpperCase();
                            var qtyValue = toNumber(row.qty_val);
                            var itemKey = garment + '||' + colour;

                            if (sizeLabel === '') {
                                return;
                            }

                            if (typeof styleMap[styleNo] === 'undefined') {
                                styleMap[styleNo] = {};
                                styleOrder.push(styleNo);
                            }

                            if (typeof styleMap[styleNo][itemKey] === 'undefined') {
                                styleMap[styleNo][itemKey] = {
                                    garment: garment,
                                    colour: colour,
                                    sizeMap: {}
                                };
                            }

                            styleMap[styleNo][itemKey].sizeMap[sizeLabel] = (styleMap[styleNo][itemKey].sizeMap[sizeLabel] || 0) + qtyValue;
                        });

                        if (styleOrder.length === 0) {
                            renderEmpty('No data found for selected filters.');
                            return;
                        }

                        var html = '';
                        var colSpan = sizeList.length + 3;
                        styleOrder.sort(function(a, b) {
                            return a.localeCompare(b, undefined, {
                                numeric: true,
                                sensitivity: 'base'
                            });
                        });

                        $.each(styleOrder, function(_, styleNo) {
                            var styleInrRate = getStyleInrRate(styleNo, styleInrRateMap);
                            html += '<tr class="oqs-style-row"><td colspan="' + colSpan + '">Style No: ' + escapeHtml(styleNo) + ' | INR Rate: ' + escapeHtml(styleInrRate) + '</td></tr>';

                            var items = styleMap[styleNo];
                            var itemKeys = Object.keys(items).sort(function(a, b) {
                                return a.localeCompare(b, undefined, {
                                    numeric: true,
                                    sensitivity: 'base'
                                });
                            });

                            $.each(itemKeys, function(__, itemKey) {
                                var item = items[itemKey];
                                var total = 0;
                                var rowKey = buildRowKey(styleNo, item.garment, item.colour);
                                var rowTotalValue = 0;
                                var ratioClass = isRatioMode ? 'oqs-ratio-input' : 'oqs-ratio-input oqs-hidden';
                                var totalTextClass = isRatioMode ? 'oqs-total-text oqs-hidden' : 'oqs-total-text';
                                var totalInputClass = isRatioMode ? 'form-control oqs-row-total-input' : 'form-control oqs-row-total-input oqs-hidden';
                                var qtyReadOnlyAttr = isRatioMode ? ' readonly' : '';

                                html += '<tr data-row-key="' + escapeHtml(rowKey) + '">';
                                html += '<td>' + escapeHtml(item.garment) + '</td>';
                                html += '<td>' + escapeHtml(item.colour) + '</td>';

                                $.each(sizeList, function(_, sizeLabel) {
                                    var qty = toNumber(item.sizeMap[sizeLabel] || 0);
                                    var cellKey = buildCellKey(styleNo, item.garment, item.colour, sizeLabel);
                                    currentSourceQtyByCell[cellKey] = qty;

                                    if (isRatioMode && typeof editedQtyByCell[cellKey] !== 'undefined') {
                                        qty = toNumber(editedQtyByCell[cellKey]);
                                    } else if (!isRatioMode) {
                                        editedQtyByCell[cellKey] = qty;
                                    }
                                    var ratioValue = getRatioValue(cellKey);

                                    total += qty;
                                    html += '<td class="oqs-size-cell">';
                                    html += '<div class="oqs-size-stack">';
                                    html += '<input type="number" min="0" step="0.01" class="form-control oqs-size-input"';
                                    html += ' data-cell-key="' + escapeHtml(cellKey) + '"';
                                    html += ' value="' + escapeHtml(formatEditableNumber(qty)) + '"' + qtyReadOnlyAttr + '>';
                                    html += '<input type="number" min="0.01" step="0.01" class="form-control ' + ratioClass + '"';
                                    html += ' data-cell-key="' + escapeHtml(cellKey) + '"';
                                    html += ' value="' + escapeHtml(formatEditableNumber(ratioValue)) + '"';
                                    html += ' placeholder="Ratio">';
                                    html += '</div>';
                                    html += '</td>';
                                });

                                rowTotalValue = typeof rowTotalByKey[rowKey] !== 'undefined'
                                    ? toNumber(rowTotalByKey[rowKey])
                                    : total;

                                html += '<td class="oqs-total">';
                                html += '<span class="' + totalTextClass + '">' + (total === 0 ? '-' : formatNumber(total)) + '</span>';
                                html += '<input type="number" min="0" step="0.01" class="' + totalInputClass + '"';
                                html += ' data-row-key="' + escapeHtml(rowKey) + '"';
                                html += ' value="' + escapeHtml(formatEditableNumber(rowTotalValue)) + '">';
                                html += '</td>';
                                html += '</tr>';
                            });
                        });

                        sourceQtyByCell = currentSourceQtyByCell;
                        $tbody.html(html);
                        $tbody.find('tr').each(function() {
                            var $row = $(this);
                            if ($row.hasClass('oqs-style-row')) {
                                return;
                            }
                            distributeRowByRatio($row);
                        });
                    }

                    function buildViewRows(rows, sizeList, styleInrRateMap) {
                        var styleMap = {};
                        var styleOrder = [];

                        $.each(rows, function(_, row) {
                            var styleNo = normalize(row.style_no) !== '' ? normalize(row.style_no) : '-';
                            var garment = normalize(row.garment_type) !== '' ? normalize(row.garment_type) : 'GARMENT';
                            var colour = normalize(row.color) !== '' ? normalize(row.color) : '-';
                            var sizeLabel = normalize(row.size_label).toUpperCase();
                            var qtyValue = toNumber(row.qty_val);
                            var itemKey = garment + '||' + colour;

                            if (sizeLabel === '') {
                                return;
                            }

                            if (typeof styleMap[styleNo] === 'undefined') {
                                styleMap[styleNo] = {};
                                styleOrder.push(styleNo);
                            }

                            if (typeof styleMap[styleNo][itemKey] === 'undefined') {
                                styleMap[styleNo][itemKey] = {
                                    garment: garment,
                                    colour: colour,
                                    sizeMap: {}
                                };
                            }

                            styleMap[styleNo][itemKey].sizeMap[sizeLabel] = (styleMap[styleNo][itemKey].sizeMap[sizeLabel] || 0) + qtyValue;
                        });

                        if (styleOrder.length === 0) {
                            $viewTbody.html('<tr><td colspan="3" class="text-center text-muted">No data found for selected filters.</td></tr>');
                            return;
                        }

                        var html = '';
                        var colSpan = sizeList.length + 3;
                        styleOrder.sort(function(a, b) {
                            return a.localeCompare(b, undefined, {
                                numeric: true,
                                sensitivity: 'base'
                            });
                        });

                        $.each(styleOrder, function(_, styleNo) {
                            var styleInrRate = getStyleInrRate(styleNo, styleInrRateMap);
                            html += '<tr class="oqs-style-row"><td colspan="' + colSpan + '">Style No: ' + escapeHtml(styleNo) + ' | INR Rate: ' + escapeHtml(styleInrRate) + '</td></tr>';

                            var items = styleMap[styleNo];
                            var itemKeys = Object.keys(items).sort(function(a, b) {
                                return a.localeCompare(b, undefined, {
                                    numeric: true,
                                    sensitivity: 'base'
                                });
                            });

                            $.each(itemKeys, function(__, itemKey) {
                                var item = items[itemKey];
                                var total = 0;

                                html += '<tr>';
                                html += '<td>' + escapeHtml(item.garment) + '</td>';
                                html += '<td>' + escapeHtml(item.colour) + '</td>';

                                $.each(sizeList, function(_, sizeLabel) {
                                    var qty = toNumber(item.sizeMap[sizeLabel] || 0);
                                    total += qty;
                                    html += '<td>' + (qty === 0 ? '-' : formatNumber(qty)) + '</td>';
                                });

                                html += '<td class="oqs-total">' + (total === 0 ? '-' : formatNumber(total)) + '</td>';
                                html += '</tr>';
                            });
                        });

                        $viewTbody.html(html);
                    }

                    function recalculateRowTotal($row, preserveTotalInput) {
                        var total = 0;
                        var rowKey = '';
                        var $totalText = $row.find('.oqs-total-text');

                        $row.find('.oqs-size-input').each(function() {
                            total += toNumber($(this).val());
                        });

                        if ($totalText.length) {
                            $totalText.text(total === 0 ? '-' : formatNumber(total));
                        } else {
                            $row.find('.oqs-total').text(total === 0 ? '-' : formatNumber(total));
                        }

                        if (preserveTotalInput === true) {
                            return;
                        }

                        rowKey = normalize($row.attr('data-row-key'));
                        if (rowKey !== '') {
                            rowTotalByKey[rowKey] = total;
                        }
                        $row.find('.oqs-row-total-input').val(formatEditableNumber(total));
                    }

                    function renderFromRows(rows, selectedStyle, styleInrRateMap) {
                        var filteredRows = rows;
                        if (selectedStyle !== '') {
                            filteredRows = $.grep(rows, function(row) {
                                return normalize(row.style_no) === selectedStyle;
                            });
                        }

                        if (!filteredRows.length) {
                            renderEmpty('No data found for selected filters.');
                            return;
                        }

                        var sizeList = getSizeList(filteredRows);
                        if (!sizeList.length) {
                            renderEmpty('No size data found.');
                            return;
                        }

                        buildHeader($viewThead, sizeList);
                        buildHeader($thead, sizeList);
                        buildViewRows(filteredRows, sizeList, styleInrRateMap);
                        buildRows(filteredRows, sizeList, styleInrRateMap);
                    }

                    function fetchOrderRows(orderNo, callback) {
                        if (typeof orderRowsCache[orderNo] !== 'undefined') {
                            callback(orderRowsCache[orderNo], orderStyleInrRatesCache[orderNo] || {}, false);
                            return;
                        }

                         if (typeof pendingOrderRequests[orderNo] !== 'undefined') {
                            pendingOrderRequests[orderNo].push(callback);
                            return;
                        }

                        pendingOrderRequests[orderNo] = [callback];

                        var requestData = {
                            order_no: orderNo,
                            style_no: ''
                        };
                        if (typeof csrfData !== 'undefined' && csrfData.token_name && csrfData.hash) {
                            requestData[csrfData.token_name] = csrfData.hash;
                        }

                        $.ajax({
                            url: endpoint,
                            method: 'POST',
                            dataType: 'json',
                            data: requestData
                        }).done(function(response) {
                            var callbacks = pendingOrderRequests[orderNo] || [];
                            delete pendingOrderRequests[orderNo];

                            if (!response || response.success !== true || !$.isArray(response.rows)) {
                                $.each(callbacks, function(_, cb) {
                                    cb([], {}, true);
                                });
                                return;
                            }

                            var styleInrRateMap = {};
                            if (response.style_inr_rates && typeof response.style_inr_rates === 'object') {
                                styleInrRateMap = response.style_inr_rates;
                            }
                            orderRowsCache[orderNo] = response.rows;
                            orderStyleInrRatesCache[orderNo] = styleInrRateMap;
                            $.each(callbacks, function(_, cb) {
                                cb(response.rows, styleInrRateMap, false);
                            });
                        }).fail(function() {
                            var callbacks = pendingOrderRequests[orderNo] || [];
                            delete pendingOrderRequests[orderNo];
                            $.each(callbacks, function(_, cb) {
                                cb([], {}, true);
                            });
                        });
                    }

                    function loadSummary() {
                        var selectedOrder = normalize($orderSelect.val());
                        var requestToken = 0;

                        loadOrderInrRate(selectedOrder);

                        if (selectedOrder === '') {
                            renderEmpty('Select Order No to load data.');
                            return;
                        }

                        requestToken = ++activeRequestToken;
                        if (typeof orderRowsCache[selectedOrder] !== 'undefined') {
                            renderFromRows(
                                orderRowsCache[selectedOrder],
                                normalize($styleSelect.val()),
                                orderStyleInrRatesCache[selectedOrder] || {}
                            );
                            return;
                        }

                        renderEmpty('Loading...');
                        fetchOrderRows(selectedOrder, function(rows, styleInrRateMap, hasError) {
                            if (requestToken !== activeRequestToken) {
                                return;
                            }
                            if (normalize($orderSelect.val()) !== selectedOrder) {
                                return;
                            }
                            if (hasError) {
                                renderEmpty('Unable to load summary.');
                                return;
                            }
                            renderFromRows(rows, normalize($styleSelect.val()), styleInrRateMap);
                        });
                    }

                    $('body').on('changed.bs.select change', '#order_no_select, #style_no_select', function() {
                        window.setTimeout(loadSummary, 0);
                    });

                    $('body').on('change', '#oqs-ratio-mode', function() {
                        isRatioMode = $(this).is(':checked');
                        syncRatioToolbar();
                        if (!isRatioMode) {
                            ratioByCell = {};
                            rowTotalByKey = {};
                        }
                        $tbody.find('tr').each(function() {
                            var $row = $(this);
                            if ($row.hasClass('oqs-style-row')) {
                                return;
                            }
                            setRowRatioModeState($row);
                        });
                        if (!isRatioMode) {
                            resetToSourceQuantities();
                        }
                    });

                    $('body').on('input change', '#order-qty-summary-tbody .oqs-size-input', function() {
                        if (isRatioMode) {
                            return;
                        }
                        var $input = $(this);
                        var cellKey = normalize($input.attr('data-cell-key'));
                        editedQtyByCell[cellKey] = toNumber($input.val());
                        recalculateRowTotal($input.closest('tr'));
                    });

                    $('body').on('blur', '#order-qty-summary-tbody .oqs-size-input', function() {
                        if (isRatioMode) {
                            return;
                        }
                        var $input = $(this);
                        var normalizedQty = toNumber($input.val());
                        var cellKey = normalize($input.attr('data-cell-key'));
                        editedQtyByCell[cellKey] = normalizedQty;
                        $input.val(formatEditableNumber(normalizedQty));
                        recalculateRowTotal($input.closest('tr'));
                    });

                    $('body').on('input change', '#order-qty-summary-tbody .oqs-row-total-input', function() {
                        if (!isRatioMode) {
                            return;
                        }
                        distributeRowByRatio($(this).closest('tr'));
                    });

                    $('body').on('blur', '#order-qty-summary-tbody .oqs-row-total-input', function() {
                        var $input = $(this);
                        var normalizedTotal = toNumber($input.val());
                        if (!isFinite(normalizedTotal) || normalizedTotal < 0) {
                            normalizedTotal = 0;
                        }
                        $input.val(formatEditableNumber(normalizedTotal));
                        if (!isRatioMode) {
                            return;
                        }
                        distributeRowByRatio($input.closest('tr'));
                    });

                    $('body').on('input change', '#order-qty-summary-tbody .oqs-ratio-input', function() {
                        var $input = $(this);
                        var cellKey = normalize($input.attr('data-cell-key'));
                        ratioByCell[cellKey] = normalizeRatioValue($input.val());
                        if (!isRatioMode) {
                            return;
                        }
                        distributeRowByRatio($input.closest('tr'));
                    });

                    $('body').on('blur', '#order-qty-summary-tbody .oqs-ratio-input', function() {
                        var $input = $(this);
                        var cellKey = normalize($input.attr('data-cell-key'));
                        var normalizedRatio = normalizeRatioValue($input.val());
                        ratioByCell[cellKey] = normalizedRatio;
                        $input.val(formatEditableNumber(normalizedRatio));
                        if (!isRatioMode) {
                            return;
                        }
                        distributeRowByRatio($input.closest('tr'));
                    });

                    syncRatioToolbar();
                    loadSummary();
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', start);
                } else {
                    start();
                }
            })();
        </script>

        <?php if (isset($invoice_from_project)) {
            echo '<hr class="no-mtop" />';
        } ?>
        <div class="table-responsive s_table">
            <table class="table invoice-items-table items table-main-invoice-edit has-calculations no-mtop">
                <thead>
                    <tr>
                        <th></th>
                        <th width="20%" align="left"><i class="fa-solid fa-circle-exclamation tw-mr-1"
                                aria-hidden="true" data-toggle="tooltip"
                                data-title="<?= _l('item_description_new_lines_notice'); ?>"></i>
                            <?= _l('invoice_table_item_heading'); ?>
                        </th>
                        <th width="25%" align="left">
                            <?= _l('invoice_table_item_description'); ?>
                        </th>
                        <?php
                        $custom_fields = get_custom_fields('items');

                        foreach ($custom_fields as $cf) {
                            echo '<th width="15%" align="left" class="custom_field">' . e($cf['name']) . '</th>';
                        }
                        $qty_heading = _l('invoice_table_quantity_heading');
                        if (isset($invoice) && $invoice->show_quantity_as == 2 || isset($hours_quantity)) {
                            $qty_heading = _l('invoice_table_hours_heading');
                        } elseif (isset($invoice) && $invoice->show_quantity_as == 3) {
                            $qty_heading = _l('invoice_table_quantity_heading') . '/' . _l('invoice_table_hours_heading');
                        }
                        ?>
                        <th width="10%" align="right" class="qty">
                            <?= e($qty_heading); ?>
                        </th>
                        <th width="15%" align="right">
                            <?= _l('invoice_table_rate_heading'); ?>
                        </th>
                        <th width="20%" align="right">
                            <?= _l('invoice_table_tax_heading'); ?>
                        </th>
                        <th width="10%" align="right">
                            <?= _l('invoice_table_amount_heading'); ?>
                        </th>
                        <th align="center"><i class="fa fa-cog"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="main">
                        <td></td>
                        <td>
                            <textarea name="description" class="form-control" rows="4"
                                placeholder="<?= _l('item_description_placeholder'); ?>"></textarea>
                        </td>
                        <td>
                            <textarea name="long_description" rows="4" class="form-control"
                                placeholder="<?= _l('item_long_description_placeholder'); ?>"></textarea>
                        </td>
                        <?= render_custom_fields_items_table_add_edit_preview(); ?>
                        <td>
                            <input type="number" name="quantity" min="0" value="1" class="form-control"
                                placeholder="<?= _l('item_quantity_placeholder'); ?>">
                            <input type="text"
                                placeholder="<?= _l('unit'); ?>"
                                data-toggle="tooltip" data-title="e.q kg, lots, packs" name="unit"
                                class="form-control input-transparent text-right">
                        </td>
                        <td>
                            <input type="number" name="rate" class="form-control"
                                placeholder="<?= _l('item_rate_placeholder'); ?>">
                        </td>
                        <td>
                            <?php
   $default_tax = unserialize(get_option('default_tax'));
$select         = '<select class="selectpicker display-block tax main-tax" data-width="100%" name="taxname" multiple data-none-selected-text="' . _l('no_tax') . '">';

//  $select .= '<option value=""'.(count($default_tax) == 0 ? ' selected' : '').'>'._l('no_tax').'</option>';
foreach ($taxes as $tax) {
    $selected = '';
    if (is_array($default_tax)) {
        if (in_array($tax['name'] . '|' . $tax['taxrate'], $default_tax)) {
            $selected = ' selected ';
        }
    }
    $select .= '<option value="' . $tax['name'] . '|' . $tax['taxrate'] . '"' . $selected . 'data-taxrate="' . $tax['taxrate'] . '" data-taxname="' . $tax['name'] . '" data-subtext="' . $tax['name'] . '">' . $tax['taxrate'] . '%</option>';
}
$select .= '</select>';
echo $select;
?>
                        </td>
                        <td></td>
                        <td>
                            <?php $new_item = ! isset($invoice) ? 'undefined' : true; ?>
                            <button type="button"
                                onclick="add_item_to_table('undefined','undefined',<?= e($new_item); ?>); return false;"
                                class="btn pull-right btn-primary"><i class="fa fa-check"></i></button>
                        </td>
                    </tr>
                    <?php if (isset($invoice) || isset($add_items)) {
                        $i               = 1;
                        $items_indicator = 'newitems';
                        if (isset($invoice)) {
                            $add_items       = $invoice->items;
                            $items_indicator = 'items';
                        }

                        foreach ($add_items as $item) {
                            $manual    = false;
                            $table_row = '<tr class="sortable item">';
                            $table_row .= '<td class="dragger">';
                            if (! is_numeric($item['qty'])) {
                                $item['qty'] = 1;
                            }
                            $invoice_item_taxes = get_invoice_item_taxes($item['id']);
                            // passed like string
                            if ($item['id'] == 0) {
                                $invoice_item_taxes = $item['taxname'];
                                $manual             = true;
                            }
                            $table_row .= form_hidden('' . $items_indicator . '[' . $i . '][itemid]', $item['id']);
                            $amount = $item['rate'] * $item['qty'];
                            $amount = app_format_number($amount);
                            // order input
                            $table_row .= '<input type="hidden" class="order" name="' . $items_indicator . '[' . $i . '][order]">';
                            $table_row .= '</td>';
                            $table_row .= '<td class="bold description"><textarea name="' . $items_indicator . '[' . $i . '][description]" class="form-control" rows="5">' . clear_textarea_breaks($item['description']) . '</textarea></td>';
                            $table_row .= '<td><textarea name="' . $items_indicator . '[' . $i . '][long_description]" class="form-control" rows="5">' . clear_textarea_breaks($item['long_description']) . '</textarea></td>';

                            $table_row .= render_custom_fields_items_table_in($item, $items_indicator . '[' . $i . ']');

                            $table_row .= '<td><input type="number" min="0" onblur="calculate_total();" onchange="calculate_total();" data-quantity name="' . $items_indicator . '[' . $i . '][qty]" value="' . $item['qty'] . '" class="form-control">';

                            $unit_placeholder = '';
                            if (! $item['unit']) {
                                $unit_placeholder = _l('unit');
                                $item['unit']     = '';
                            }

                            $table_row .= '<input type="text" placeholder="' . $unit_placeholder . '" name="' . $items_indicator . '[' . $i . '][unit]" class="form-control input-transparent text-right" value="' . $item['unit'] . '">';

                            $table_row .= '</td>';
                            $table_row .= '<td class="rate"><input type="number" data-toggle="tooltip" title="' . _l('numbers_not_formatted_while_editing') . '" onblur="calculate_total();" onchange="calculate_total();" name="' . $items_indicator . '[' . $i . '][rate]" value="' . $item['rate'] . '" class="form-control"></td>';
                            $table_row .= '<td class="taxrate">' . $this->misc_model->get_taxes_dropdown_template('' . $items_indicator . '[' . $i . '][taxname][]', $invoice_item_taxes, 'invoice', $item['id'], true, $manual) . '</td>';
                            $table_row .= '<td class="amount" align="right">' . $amount . '</td>';
                            $table_row .= '<td><a href="#" class="btn btn-danger pull-left !tw-px-3" onclick="delete_item(this,' . $item['id'] . '); return false;"><i class="fa fa-times"></i></a></td>';
                            if (isset($item['task_id'])) {
                                if (! is_array($item['task_id'])) {
                                    $table_row .= form_hidden('billed_tasks[' . $i . '][]', $item['task_id']);
                                } else {
                                    foreach ($item['task_id'] as $task_id) {
                                        $table_row .= form_hidden('billed_tasks[' . $i . '][]', $task_id);
                                    }
                                }
                            } elseif (isset($item['expense_id'])) {
                                $table_row .= form_hidden('billed_expenses[' . $i . '][]', $item['expense_id']);
                            }
                            $table_row .= '</tr>';
                            echo $table_row;
                            $i++;
                        }
                    }
?>
                </tbody>
            </table>
        </div>
        <div class="col-md-8 col-md-offset-4">
            <table class="table text-right">
                <tbody>
                    <tr id="subtotal">
                        <td>
                            <span
                                class="bold tw-text-neutral-700"><?= _l('invoice_subtotal'); ?>
                                :</span>
                        </td>
                        <td class="subtotal">
                        </td>
                    </tr>
                    <tr id="discount_area">
                        <td>
                            <div class="row">
                                <div class="col-md-7">
                                    <span class="bold tw-text-neutral-700">
                                        <?= _l('invoice_discount'); ?>
                                    </span>
                                </div>
                                <div class="col-md-5">
                                    <div class="input-group" id="discount-total">

                                        <input type="number"
                                            value="<?= isset($invoice) ? $invoice->discount_percent : 0; ?>"
                                            class="form-control pull-left input-discount-percent<?= isset($invoice) && ! is_sale_discount($invoice, 'percent') && is_sale_discount_applied($invoice) ? ' hide' : ''; ?>"
                                            min="0" max="100" name="discount_percent">

                                        <input type="number" data-toggle="tooltip"
                                            data-title="<?= _l('numbers_not_formatted_while_editing'); ?>"
                                            value="<?= isset($invoice) ? $invoice->discount_total : 0; ?>"
                                            class="form-control pull-left input-discount-fixed<?= ! isset($invoice) || (isset($invoice) && ! is_sale_discount($invoice, 'fixed')) ? ' hide' : ''; ?>"
                                            min="0" name="discount_total">

                                        <div class="input-group-addon">
                                            <div class="dropdown">
                                                <a class="dropdown-toggle" href="#" id="dropdown_menu_tax_total_type"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <span class="discount-total-type-selected">
                                                        <?php if (! isset($invoice) || isset($invoice) && (is_sale_discount($invoice, 'percent') || ! is_sale_discount_applied($invoice))) {
                                                            echo '%';
                                                        } else {
                                                            echo _l('discount_fixed_amount');
                                                        } ?>
                                                    </span>
                                                    <span class="caret"></span>
                                                </a>
                                                <ul class="dropdown-menu" id="discount-total-type-dropdown"
                                                    aria-labelledby="dropdown_menu_tax_total_type">
                                                    <li>
                                                        <a href="#"
                                                            class="discount-total-type discount-type-percent<?= (! isset($invoice) || (isset($invoice) && is_sale_discount($invoice, 'percent')) || (isset($invoice) && ! is_sale_discount_applied($invoice))) ? ' selected' : ''; ?>">%</a>
                                                    </li>
                                                    <li>
                                                        <a href="#"
                                                            class="discount-total-type discount-type-fixed<?= (isset($invoice) && is_sale_discount($invoice, 'fixed')) ? ' selected' : ''; ?>">
                                                            <?= _l('discount_fixed_amount'); ?>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="discount-total"></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="row">
                                <div class="col-md-7">
                                    <span
                                        class="bold tw-text-neutral-700"><?= _l('invoice_adjustment'); ?></span>
                                </div>
                                <div class="col-md-5">
                                    <input type="number" data-toggle="tooltip"
                                        data-title="<?= _l('numbers_not_formatted_while_editing'); ?>"
                                        value="<?= isset($invoice) ? $invoice->adjustment : 0; ?>"
                                        class="form-control pull-left" name="adjustment">
                                </div>
                            </div>
                        </td>
                        <td class="adjustment"></td>
                    </tr>
                    <tr>
                        <td><span
                                class="bold tw-text-neutral-700"><?= _l('invoice_total'); ?>
                                :</span>
                        </td>
                        <td class="total">
                        </td>
                    </tr>
                    <?php hooks()->do_action('after_admin_invoice_form_total_field', $invoice ?? null); ?>
                </tbody>
            </table>
        </div>
        <div id="removed-items"></div>
        <div id="billed-tasks"></div>
        <div id="billed-expenses"></div>
        <?= form_hidden('task_id'); ?>
        <?= form_hidden('expense_id'); ?>

    </div>

    <hr class="hr-panel-separator" />

    <div class="panel-body">
        <?php $value = (isset($invoice) ? $invoice->clientnote : get_option('predefined_clientnote_invoice')); ?>
        <?= render_textarea('clientnote', 'invoice_add_edit_client_note', $value); ?>
        <?php $value = (isset($invoice) ? $invoice->terms : get_option('predefined_terms_invoice')); ?>
        <?= render_textarea('terms', 'terms_and_conditions', $value, [], [], 'mtop15'); ?>
    </div>

    <?php hooks()->do_action('after_render_invoice_template', $invoice ?? false); ?>
</div>

<div class="btn-bottom-pusher"></div>
<div class="btn-bottom-toolbar text-right">
    <?php if (! isset($invoice)) { ?>
    <button class="btn-tr btn btn-default mright5 text-right invoice-form-submit save-as-draft transaction-submit">
        <?= _l('save_as_draft'); ?>
    </button>
    <?php } ?>
    <div class="btn-group dropup">
        <button type="button"
            class="btn-tr btn btn-primary invoice-form-submit transaction-submit"><?= _l('submit'); ?></button>
        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true"
            aria-expanded="false">
            <span class="caret"></span>
        </button>
        <ul class="dropdown-menu dropdown-menu-right width200">
            <li>
                <a href="#" class="invoice-form-submit save-and-send transaction-submit">
                    <?= _l('save_and_send'); ?>
                </a>
            </li>
            <?php if (! isset($invoice)) { ?>
            <li>
                <a href="#" class="invoice-form-submit save-and-send-later transaction-submit">
                    <?= _l('save_and_send_later'); ?>
                </a>
            </li>
            <li>
                <a href="#" class="invoice-form-submit save-and-record-payment transaction-submit">
                    <?= _l('save_and_record_payment'); ?>
                </a>
            </li>
            <?php } ?>
        </ul>
    </div>
</div>
