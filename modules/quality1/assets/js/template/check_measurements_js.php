<script>
    $(document).ready(function () {
        var measurementGrid = null;
        var currentSizeHeaders = [];
        var nextMeasurementCode = $('#check_measure_measurement_code').val() || '';

        function refreshCheckMeasurementSelects() {
            if ($('.selectpicker').length) {
                $('.selectpicker').selectpicker('refresh');
            }
        }

        function setCheckMeasurementSaveState(isEnabled) {
            $('#save_check_measurements').prop('disabled', !isEnabled);
        }

        function destroyCheckMeasurementGrid() {
            if (measurementGrid) {
                measurementGrid.destroy();
                measurementGrid = null;
            }

            $('#check_measure_grid').empty();
        }

        function resetCheckMeasurementDetails(clearTemplateDropdown) {
            $('#check_measure_measurement_code').val(nextMeasurementCode);
            $('#check_measure_template_code').val('');
            $('#check_measure_order_no').val('');
            $('#check_measure_garment_type').val('');
            $('#check_measure_size_group').val('');
            $('#check_measure_measurement_values').val('');
            $('#check_measure_style_measure_id').val('');
            $('#check_measure_template_name_value').val('');
            currentSizeHeaders = [];

            if (clearTemplateDropdown) {
                $('#check_measure_template_name').html('<option value=""></option>');
                $('#check_measure_template_name').val('');
                refreshCheckMeasurementSelects();
            }

            destroyCheckMeasurementGrid();
            setCheckMeasurementSaveState(false);
            $('#check_measure_empty_state').removeClass('hide');
        }

        function populateCheckMeasurementTemplates(templates) {
            var options = ['<option value=""></option>'];

            if (Array.isArray(templates)) {
                $.each(templates, function (index, templateRow) {
                    var id = templateRow && templateRow.id ? templateRow.id : '';
                    var label = templateRow && templateRow.display_name ? templateRow.display_name : '';

                    if (!id || !label) {
                        return;
                    }

                    options.push(
                        '<option value="' + $('<div>').text(id).html() + '">' +
                            $('<div>').text(label).html() +
                        '</option>'
                    );
                });
            }

            $('#check_measure_template_name').html(options.join(''));
            $('#check_measure_template_name').val('');
            refreshCheckMeasurementSelects();

            if (templates.length === 1) {
                $('#check_measure_template_name').val(String(templates[0].id));
                refreshCheckMeasurementSelects();
                $('#check_measure_template_name').trigger('change');
            }
        }

        function formatDifferenceValue(originalValue, actualValue) {
            var originalNumber = parseFloat(originalValue);
            var actualNumber = parseFloat(actualValue);

            if (actualValue === null || actualValue === undefined || $.trim(String(actualValue)) === '') {
                return '';
            }

            if (isNaN(originalNumber) || isNaN(actualNumber)) {
                return '';
            }

            var difference = originalNumber - actualNumber;

            if (Math.abs(difference % 1) < 0.0000001) {
                return String(parseInt(difference, 10));
            }

            return String(difference.toFixed(2)).replace(/\.?0+$/, '');
        }

        function isActualColumn(columnIndex) {
            return columnIndex > 0 && (columnIndex - 2) % 3 === 0;
        }

        function recalculateDifference(rowIndex, actualColumnIndex) {
            if (!measurementGrid) {
                return;
            }

            var originalValue = measurementGrid.getDataAtCell(rowIndex, actualColumnIndex - 1);
            var actualValue = measurementGrid.getDataAtCell(rowIndex, actualColumnIndex);
            var differenceValue = formatDifferenceValue(originalValue, actualValue);

            measurementGrid.setDataAtCell(rowIndex, actualColumnIndex + 1, differenceValue, 'diff_calculation');
        }

        function renderCheckMeasurementGrid(response) {
            var sizeHeaders = Array.isArray(response.size_headers) ? response.size_headers : [];
            var gridRows = Array.isArray(response.grid_rows) ? response.grid_rows : [];
            var columns = [{
                type: 'text',
                readOnly: true
            }];
            var nestedHeadersTop = ['Garment'];
            var nestedHeadersBottom = ['Garment'];

            destroyCheckMeasurementGrid();
            currentSizeHeaders = sizeHeaders;

            if (!sizeHeaders.length || !gridRows.length) {
                $('#check_measure_empty_state').removeClass('hide');
                setCheckMeasurementSaveState(false);
                return;
            }

            $.each(sizeHeaders, function (index, sizeHeader) {
                nestedHeadersTop.push({
                    label: sizeHeader,
                    colspan: 3
                });
                nestedHeadersBottom.push('Original');
                nestedHeadersBottom.push('Actual');
                nestedHeadersBottom.push('Diff');

                columns.push({
                    type: 'text',
                    readOnly: true
                });
                columns.push({
                    type: 'text',
                    readOnly: false
                });
                columns.push({
                    type: 'text',
                    readOnly: true
                });
            });

            measurementGrid = new Handsontable(document.getElementById('check_measure_grid'), {
                data: gridRows,
                columns: columns,
                nestedHeaders: [nestedHeadersTop, nestedHeadersBottom],
                contextMenu: true,
                manualRowMove: false,
                manualColumnMove: false,
                stretchH: 'all',
                autoWrapRow: true,
                rowHeaders: true,
                dropdownMenu: true,
                filters: true,
                licenseKey: 'non-commercial-and-evaluation',
                width: '100%',
                height: 560,
                fixedColumnsLeft: 1,
                allowInsertRow: false,
                allowRemoveRow: false,
                copyPaste: true,
                colHeaders: false,
                afterChange: function (changes, source) {
                    if (!changes || source === 'diff_calculation' || source === 'loadData') {
                        return;
                    }

                    $.each(changes, function (index, change) {
                        var rowIndex = change[0];
                        var columnIndex = parseInt(change[1], 10);

                        if (isNaN(columnIndex) || !isActualColumn(columnIndex)) {
                            return;
                        }

                        recalculateDifference(rowIndex, columnIndex);
                    });
                }
            });

            $('#check_measure_empty_state').addClass('hide');
            setCheckMeasurementSaveState(true);
        }

        function fillCheckMeasurementDetails(response) {
            $('#check_measure_style_measure_id').val(response.style_measure_id || '');
            $('#check_measure_template_name_value').val(response.template_name || '');
            $('#check_measure_template_code').val(response.template_code || '');
            $('#check_measure_order_no').val(response.order_no || '');
            $('#check_measure_garment_type').val(response.garment_type || '');
            $('#check_measure_size_group').val(response.measurement_size_group || '');
            $('#check_measure_measurement_values').val(response.measurement_values || '');

            renderCheckMeasurementGrid(response);
        }

        function fetchCheckMeasurementTemplates(styleNo) {
            resetCheckMeasurementDetails(true);

            if (!styleNo) {
                return;
            }

            requestGetJSON('quality/get_check_measurement_templates?style_no=' + encodeURIComponent(styleNo)).done(function (response) {
                populateCheckMeasurementTemplates(response && Array.isArray(response.templates) ? response.templates : []);
            }).fail(function () {
                populateCheckMeasurementTemplates([]);
            });
        }

        function fetchCheckMeasurementDetails(styleMeasureId) {
            resetCheckMeasurementDetails(false);

            if (!styleMeasureId) {
                return;
            }

            requestGetJSON('quality/get_check_measurement_details?style_measure_id=' + encodeURIComponent(styleMeasureId)).done(function (response) {
                if (response && (response.status === true || response.status === 'true')) {
                    fillCheckMeasurementDetails(response);
                } else {
                    resetCheckMeasurementDetails(false);
                }
            }).fail(function () {
                resetCheckMeasurementDetails(false);
            });
        }

        function getCheckMeasurementPostData() {
            var postData = {
                style_measure_id: $('#check_measure_style_measure_id').val(),
                size_headers: JSON.stringify(currentSizeHeaders),
                measurement_rows: JSON.stringify(measurementGrid ? measurementGrid.getData() : [])
            };

            if (typeof csrfData !== 'undefined') {
                postData[csrfData.token_name] = csrfData.hash;
            }

            return postData;
        }

        $(document).on('change', '#check_measure_style_no', function () {
            fetchCheckMeasurementTemplates($(this).val());
        });

        $(document).on('change', '#check_measure_template_name', function () {
            fetchCheckMeasurementDetails($(this).val());
        });

        $(document).on('click', '#save_check_measurements', function () {
            if (!measurementGrid || !currentSizeHeaders.length || !$('#check_measure_style_measure_id').val()) {
                alert_float('warning', 'Please select style no and template name first');
                return;
            }

            var $button = $(this);
            $button.prop('disabled', true);

            $.post(admin_url + 'quality/save_check_measurements', getCheckMeasurementPostData()).done(function (response) {
                if (typeof response === 'string') {
                    response = JSON.parse(response);
                }

                if (typeof csrfData !== 'undefined' && response && response.csrf_hash) {
                    csrfData.hash = response.csrf_hash;
                }

                if (response && response.success) {
                    if (response.measurement_code) {
                        alert_float('success', (response.message || 'Check measurements saved successfully') + ' - ' + response.measurement_code);
                    } else {
                        alert_float('success', response.message || 'Check measurements saved successfully');
                    }
                } else {
                    alert_float('warning', response && response.message ? response.message : 'Nothing to save');
                }

                if (response && response.next_measurement_code) {
                    nextMeasurementCode = response.next_measurement_code;
                    $('#check_measure_measurement_code').val(nextMeasurementCode);
                } else {
                    $('#check_measure_measurement_code').val(nextMeasurementCode);
                }
            }).fail(function (xhr) {
                alert_float('danger', xhr.responseText || xhr.statusText);
            }).always(function () {
                setCheckMeasurementSaveState(!!measurementGrid && currentSizeHeaders.length > 0);
            });
        });

        refreshCheckMeasurementSelects();
        resetCheckMeasurementDetails(true);
    });
</script>
