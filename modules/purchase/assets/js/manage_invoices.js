(function($) {
	"use strict"; 
	if (window.purchaseManageInvoicesInitialized) {
		return;
	}
	window.purchaseManageInvoicesInitialized = true;

	var table_invoice = $('.table-table_pur_invoices');
	var Params = {
		"from_date": 'input[name="from_date"]',
        "to_date": 'input[name="to_date"]',
        "contract": "[name='contract[]']",
        "pur_orders": "[name='pur_orders[]']",
        "vendors": "[name='vendor_ft[]']"
    };
    var batchModal = $('#batch-payment-modal');
    var batchForm = $('#batch-payment-form');
    var batchInvoiceList = $('#batch-payment-invoice-list');

	initDataTable(table_invoice, admin_url+'purchase/table_pur_invoices',[], [], Params);
	$.each(Params, function(i, obj) {
        $('select' + obj).on('change', function() {
            reloadInvoiceTable();
        });
    });

    $('input[name="from_date"]').on('change', reloadInvoiceTable);
    $('input[name="to_date"]').on('change', reloadInvoiceTable);

    if (batchForm.length) {
        appValidateForm(batchForm, {
            date: 'required'
        });
    }

    $('body').on('click', '#open-batch-payment-modal', function(e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        batchModal.modal('show');
        return false;
    });

    batchModal.on('shown.bs.modal', function() {
        if (typeof init_selectpicker === 'function') {
            init_selectpicker();
        }
        if (typeof init_datepicker === 'function') {
            init_datepicker();
        }

        var modalVendors = $('select[name="batch_vendors[]"]');
        var modalSelected = modalVendors.val();
        var pageSelected = $('select[name="vendor_ft[]"]').val();
        if (modalVendors.length && (!$.isArray(modalSelected) || modalSelected.length === 0) && $.isArray(pageSelected) && pageSelected.length > 0) {
            modalVendors.val(pageSelected);
            if (typeof modalVendors.selectpicker === 'function') {
                modalVendors.selectpicker('refresh');
            }
        }

        loadBatchPaymentInvoices();
    });

    $('#reload-batch-payment-list').on('click', function(e) {
        e.preventDefault();
        loadBatchPaymentInvoices();
    });

    $('body').on('changed.bs.select change', 'select[name="batch_vendors[]"]', function() {
        if (batchModal.is(':visible')) {
            loadBatchPaymentInvoices();
        }
    });

    $('body').on('changed.bs.select change', 'select[name="vendor_ft[]"]', function() {
        if (batchModal.is(':visible') && getSelectedBatchVendorCodes().length === 0) {
            loadBatchPaymentInvoices();
        }
    });

    $('body').on('change', '#batch-payment-select-all', function() {
        var checked = $(this).prop('checked');
        $('.batch-payment-invoice-check').prop('checked', checked).trigger('change');
    });

    $('body').on('change', '.batch-payment-invoice-check', function() {
        var amountInput = $(this).closest('tr').find('.batch-payment-amount');
        amountInput.prop('disabled', !$(this).is(':checked'));

        var totalRows = $('.batch-payment-invoice-check').length;
        var checkedRows = $('.batch-payment-invoice-check:checked').length;
        $('#batch-payment-select-all').prop('checked', totalRows > 0 && checkedRows === totalRows);
    });

    $('body').on('input', '.batch-payment-amount', function() {
        enforcePaymentBounds($(this));
    });

    batchForm.on('submit', function(e) {
        var checkedRows = $('.batch-payment-invoice-check:checked');
        if (checkedRows.length === 0) {
            e.preventDefault();
            alert_float('warning', 'Please select at least one unpaid invoice.');
            return false;
        }

        var hasInvalid = false;
        checkedRows.each(function() {
            var amountInput = $(this).closest('tr').find('.batch-payment-amount');
            enforcePaymentBounds(amountInput);

            var amount = parseFloat(amountInput.val());
            var maxAmount = parseFloat(amountInput.attr('max'));

            if (isNaN(amount) || amount <= 0 || (maxAmount > 0 && amount > maxAmount)) {
                hasInvalid = true;
                return false;
            }
        });

        if (hasInvalid) {
            e.preventDefault();
            alert_float('warning', 'Enter a valid payment amount for selected invoices.');
            return false;
        }

        return true;
    });

    function reloadInvoiceTable() {
        if (!table_invoice.length || !$.fn.DataTable.isDataTable(table_invoice)) {
            return;
        }
        table_invoice.DataTable().ajax.reload()
            .columns.adjust()
            .responsive.recalc();
    }

    function getBatchFilters() {
        var modalVendors = $('select[name="batch_vendors[]"]').val();
        var pageVendors = $('select[name="vendor_ft[]"]').val();
        var effectiveVendors = ($.isArray(modalVendors) && modalVendors.length > 0) ? modalVendors : pageVendors;

        return {
            from_date: $('input[name="from_date"]').val(),
            to_date: $('input[name="to_date"]').val(),
            pur_orders: $('select[name="pur_orders[]"]').val(),
            vendors: effectiveVendors
        };
    }

    function getSelectedBatchVendorCodes() {
        var selected = $('select[name="batch_vendors[]"]').val();
        if (!$.isArray(selected)) {
            return [];
        }

        return $.map(selected, function(value) {
            if (value === null || typeof value === 'undefined' || value === '') {
                return null;
            }
            return String(value).trim();
        });
    }

    function resolveInvoiceVendorCode(invoice) {
        if (!invoice || typeof invoice !== 'object') {
            return '';
        }

        if (invoice.vendor_code !== null && typeof invoice.vendor_code !== 'undefined') {
            var vendorCode = String(invoice.vendor_code).trim();
            if (vendorCode !== '') {
                return vendorCode;
            }
        }

        if (invoice.vendor_id !== null && typeof invoice.vendor_id !== 'undefined') {
            return String(invoice.vendor_id).trim();
        }

        return '';
    }

    function loadBatchPaymentInvoices() {
        if (batchInvoiceList.length === 0) {
            return;
        }

        batchInvoiceList.html('<tr><td colspan="8" class="text-center text-muted">Loading unpaid invoices...</td></tr>');
        $('#batch-payment-select-all').prop('checked', false);

        $.get(admin_url + 'purchase/batch_payment_unpaid_invoices', getBatchFilters())
            .done(function(response) {
                var result = response;
                if (typeof result === 'string') {
                    try {
                        result = JSON.parse(result);
                    } catch (e) {
                        result = null;
                    }
                }

                if (!result || !result.success || !$.isArray(result.invoices)) {
                    batchInvoiceList.html('<tr><td colspan="8" class="text-center text-danger">Unable to load invoices.</td></tr>');
                    return;
                }

                var invoices = result.invoices;
                var selectedVendorCodes = getSelectedBatchVendorCodes();

                // Keep modal behavior reliable even if backend filtering is delayed/cached.
                if (selectedVendorCodes.length > 0) {
                    invoices = $.grep(invoices, function(invoice) {
                        var vendorCode = resolveInvoiceVendorCode(invoice);
                        return selectedVendorCodes.indexOf(vendorCode) !== -1;
                    });
                }

                renderBatchInvoiceRows(invoices);
            })
            .fail(function() {
                batchInvoiceList.html('<tr><td colspan="8" class="text-center text-danger">Unable to load invoices.</td></tr>');
            });
    }

    function renderBatchInvoiceRows(invoices) {
        if (!invoices.length) {
            batchInvoiceList.html('<tr><td colspan="8" class="text-center text-muted">No unpaid invoices found for current filters.</td></tr>');
            return;
        }

        var rows = '';
        $.each(invoices, function(_, invoice) {
            var maxAmount = parseFloat(invoice.left_to_pay_raw);
            if (isNaN(maxAmount) || maxAmount <= 0) {
                return true;
            }

            var safeInvoiceNumber = escapeHtml(invoice.invoice_number);
            var safeVendor = escapeHtml(invoice.vendor_name);
            var safeBill = escapeHtml(invoice.bill_no);
            var safeDate = escapeHtml(invoice.invoice_date);
            var safeTotal = escapeHtml(invoice.total);
            var safeLeftToPay = escapeHtml(invoice.left_to_pay);
            var invoiceId = parseInt(invoice.id, 10);

            if (isNaN(invoiceId) || invoiceId <= 0) {
                return true;
            }

            rows += '<tr>' +
                '<td class="text-center"><input type="checkbox" class="batch-payment-invoice-check" name="invoice_ids[]" value="' + invoiceId + '"></td>' +
                '<td>' + safeInvoiceNumber + '</td>' +
                '<td>' + safeVendor + '</td>' +
                '<td>' + safeBill + '</td>' +
                '<td>' + safeDate + '</td>' +
                '<td class="text-right">' + safeTotal + '</td>' +
                '<td class="text-right">' + safeLeftToPay + '</td>' +
                '<td><input type="number" class="form-control batch-payment-amount" name="amounts[' + invoiceId + ']" value="' + maxAmount.toFixed(2) + '" min="0.01" step="0.01" max="' + maxAmount.toFixed(2) + '" disabled></td>' +
                '</tr>';
        });

        if (rows === '') {
            batchInvoiceList.html('<tr><td colspan="8" class="text-center text-muted">No payable invoices found.</td></tr>');
            return;
        }

        batchInvoiceList.html(rows);
    }

    function enforcePaymentBounds(input) {
        var value = parseFloat(input.val());
        var maxAmount = parseFloat(input.attr('max'));

        if (isNaN(value)) {
            return;
        }

        if (!isNaN(maxAmount) && value > maxAmount) {
            input.val(maxAmount.toFixed(2));
            return;
        }

        if (value < 0) {
            input.val('');
        }
    }

    function escapeHtml(value) {
        if (value === null || typeof value === 'undefined') {
            return '';
        }

        return $('<div/>').text(value).html();
    }
})(jQuery);
