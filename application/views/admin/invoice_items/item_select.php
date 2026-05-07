<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php if (isset($order_entry_orders) && is_array($order_entry_orders) && count($order_entry_orders) > 0) { ?>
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
<?php } ?>
<?php if (isset($order_entry_styles) && is_array($order_entry_styles) && count($order_entry_styles) > 0) { ?>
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
<?php } ?>
<!-- <div
    class="form-group mbot25 items-wrapper select-placeholder<?= staff_can('create', 'items') ? ' input-group-select' : ''; ?>">
    <div
        class="<?= staff_can('create', 'items') ? 'input-group input-group-select' : ''; ?>">
        <div class="items-select-wrapper">
            <select name="item_select"
                class="selectpicker no-margin<?= $ajaxItems == true ? ' ajax-search' : ''; ?><?= staff_can('create', 'items') ? ' _select_input_group' : ''; ?>"
                data-width="false" id="item_select"
                data-none-selected-text="<?= _l('add_item'); ?>"
                data-live-search="true">
                <option value=""></option>
                <?php foreach ($items as $group_id => $_items) { ?>
                <optgroup data-group-id="<?= e($group_id); ?>"
                    label="<?= $_items[0]['group_name']; ?>">
                    <?php foreach ($_items as $item) { ?>
                    <option
                        value="<?= e($item['id']); ?>"
                        data-subtext="<?= strip_tags(mb_substr($item['long_description'], 0, 200)) . '...'; ?>">
                        (<?= e(app_format_number($item['rate'])); ?>)
                        <?= e($item['description']); ?>
                    </option>
                    <?php } ?>
                </optgroup>
                <?php } ?>
            </select>
        </div>
        <?php if (staff_can('create', 'items')) { ?>
        <div class="input-group-btn">
            <a href="#" data-toggle="modal" class="btn btn-default" data-target="#sales_item_modal">
                <i class="fa fa-plus"></i>
            </a>
        </div>
        <?php } ?>
    </div>
</div> -->
