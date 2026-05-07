<script>
    function control_point_modal(id) {
        $('#control_point_modal').modal('show');
    }

    function refreshStyleMeasureSelects() {
        if ($('.selectpicker').length) {
            $('.selectpicker').selectpicker('refresh');
        }
    }

    function setTemplateCode() {
        var templateCode = $('#template_name').find('option:selected').data('template-code') || '';
        $('#template_code').val(templateCode);
    }

    function populateTemplateNames(templates) {
        var $templateName = $('#template_name');
        var options = ['<option value=""></option>'];

        if (Array.isArray(templates)) {
            $.each(templates, function (index, templateRow) {
                var templateName = templateRow && templateRow.template_name ? templateRow.template_name : '';
                var templateCode = templateRow && templateRow.template_code ? templateRow.template_code : '';

                if (!templateName || !templateCode) {
                    return;
                }

                options.push(
                    '<option value="' + $('<div>').text(templateName).html() + '" data-template-code="' + $('<div>').text(templateCode).html() + '">' +
                        $('<div>').text(templateName).html() +
                    '</option>'
                );
            });
        }

        $templateName.html(options.join(''));
        $templateName.val('');
        refreshStyleMeasureSelects();
        setTemplateCode();
    }

    function populateGarmentTypes(garmentTypes) {
        var $garmentType = $('#garment_type');
        var options = [];

        if (Array.isArray(garmentTypes)) {
            $.each(garmentTypes, function (index, garmentType) {
                garmentType = garmentType ? $.trim(garmentType) : '';

                if (!garmentType) {
                    return;
                }

                options.push(
                    '<option value="' + $('<div>').text(garmentType).html() + '">' +
                        $('<div>').text(garmentType).html() +
                    '</option>'
                );
            });
        }

        $garmentType.html(options.join(''));
        $garmentType.val([]);
        refreshStyleMeasureSelects();
    }

    function fetchStyleOrderNo(styleNo) {
        if (!styleNo) {
            $('#order_no').val('');
            populateGarmentTypes([]);
            $('#size_group_display').val('');
            populateTemplateNames([]);
            return;
        }

        requestGetJSON('quality/get_style_measure_order_details?style_no=' + encodeURIComponent(styleNo)).done(function (response) {
            if (response && (response.status === true || response.status === 'true')) {
                $('#order_no').val(response.order_no || '');
                populateGarmentTypes(response.garment_types || []);
                $('#size_group_display').val(response.size_group_name || response.size_group || '');
                populateTemplateNames(response.templates || []);
            } else {
                $('#order_no').val('');
                populateGarmentTypes([]);
                $('#size_group_display').val('');
                populateTemplateNames([]);
            }
        }).fail(function () {
            $('#order_no').val('');
            populateGarmentTypes([]);
            $('#size_group_display').val('');
            populateTemplateNames([]);
        });
    }

        $(document).ready(function () {
        var style_measure_table = $('table.table-style_measure_table');
        initDataTable(style_measure_table, admin_url + 'quality/style_measure_table', [0, 6], [0, 6], {}, [1, 'asc']);

        $(document).on('change', '#style_no', function () {
            fetchStyleOrderNo($(this).val());
        });

        $(document).on('change', '#template_name', function () {
            setTemplateCode();
        });

        $('#control_point_modal').on('shown.bs.modal', function () {
            refreshStyleMeasureSelects();
            setTemplateCode();

            if ($('#style_no').val()) {
                fetchStyleOrderNo($('#style_no').val());
            }
        });

        $('#control_point_modal').on('hidden.bs.modal', function () {
            var form = document.getElementById('style_measure_form');

            if (form) {
                form.reset();
            }

            $('#style_no').val('');
            $('#order_no').val('');
            populateGarmentTypes([]);
            $('#size_group_display').val('');
            $('#template_name').val('');
            $('#template_code').val('');

            refreshStyleMeasureSelects();
        });
    });
</script>
