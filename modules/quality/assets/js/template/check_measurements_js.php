<script>
    $(document).ready(function () {
        var measurementGrid = null;
        var currentSizeHeaders = [];
        var nextMeasurementCode = $('#check_measure_measurement_code').val() || '';
        var sampleStageStorageKey = 'quality_check_measurement_sample_stages';
        var defaultSampleStages = Array.isArray(window.checkMeasurementSampleStageDefaults)
            ? window.checkMeasurementSampleStageDefaults
            : [];
        var selectedRowIndex = 0;
        var selectedColIndex = 2;
        var speechRecognition = null;
        var voiceListening = false;
        var SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition || null;
        var currentQcStaffId = parseInt(window.checkMeasurementCurrentStaffId, 10) || 0;
        var voiceEntryStage = 'await_garment';
        var voiceTargetRowIndex = null;
        var voiceTargetColumnIndex = null;
        var voiceLastPromptText = '';
        var voiceAutoStartPendingUserGesture = false;
        var voiceRestartPending = false;
        var voiceRestartMessage = '';
        var voicePromptEnabled = false;
        var skippedVoiceCells = {};
        var urlPrefill = null;

        function getUrlPrefillState() {
            if (urlPrefill !== null) {
                return urlPrefill;
            }

            var params = new URLSearchParams(window.location.search || '');
            var styleNo = $.trim(String(params.get('style_no') || ''));
            var templateId = $.trim(String(params.get('style_measure_id') || ''));
            var templateName = $.trim(String(params.get('template_name') || ''));
            var editCode = $.trim(String(params.get('edit_code') || params.get('measurement_code') || ''));
            var color = $.trim(String(params.get('color') || ''));
            var garmentType = $.trim(String(params.get('garment_type') || params.get('garment') || ''));
            var sampleType = $.trim(String(params.get('sample_type') || params.get('sample_stage') || ''));
            var sizeValues = [];
            var seen = {};

            function appendSizeValues(rawValue) {
                $.each(String(rawValue || '').split(','), function (index, token) {
                    var value = $.trim(String(token || ''));
                    var key = value.toLowerCase();

                    if (!value || seen[key]) {
                        return;
                    }

                    seen[key] = true;
                    sizeValues.push(value);
                });
            }

            params.getAll('size_group').forEach(appendSizeValues);
            params.getAll('size').forEach(appendSizeValues);

            urlPrefill = {
                styleNo: styleNo,
                templateId: templateId,
                templateName: templateName,
                editCode: editCode,
                color: color,
                garmentType: garmentType,
                sampleType: sampleType,
                sizeValues: sizeValues,
                usedStyle: false,
                usedTemplate: false,
                usedSize: false,
                usedColor: false,
                usedGarmentType: false,
                usedSampleType: false,
                usedEditCode: false
            };

            return urlPrefill;
        }

        function refreshCheckMeasurementSelects() {
            if ($('.selectpicker').length) {
                $('.selectpicker').selectpicker('refresh');
            }
        }

        function resetCheckMeasurementStaffSelectors() {
            if ($('#check_measure_qc_staff_id').length) {
                $('#check_measure_qc_staff_id').val(currentQcStaffId > 0 ? String(currentQcStaffId) : '');
            }

            if ($('#check_measure_qam_staff_id').length) {
                $('#check_measure_qam_staff_id').val('');
            }

            refreshCheckMeasurementSelects();
        }

        function getSelectedSizeValues() {
            var rawValue = $('#check_measure_size_group').val();

            if (!rawValue) {
                return [];
            }

            if (Array.isArray(rawValue)) {
                return rawValue.map(function (value) {
                    return $.trim(String(value || ''));
                }).filter(function (value) {
                    return value !== '';
                });
            }

            var normalized = $.trim(String(rawValue || ''));
            return normalized ? [normalized] : [];
        }

        function setSizeGroupOptions(sizeHeaders, selectedValues) {
            var options = [];
            var normalizedSelectedList = Array.isArray(selectedValues)
                ? selectedValues.map(function (value) {
                    return $.trim(String(value || ''));
                }).filter(function (value) {
                    return value !== '';
                })
                : [];
            var selectedLookup = {};

            if (Array.isArray(sizeHeaders)) {
                normalizedSelectedList.forEach(function (value) {
                    selectedLookup[value.toLowerCase()] = true;
                });

                $.each(sizeHeaders, function (index, header) {
                    var sizeLabel = $.trim(String(header || ''));

                    if (!sizeLabel) {
                        return;
                    }

                    options.push(
                        '<option value="' + $('<div>').text(sizeLabel).html() + '">' +
                            $('<div>').text(sizeLabel).html() +
                        '</option>'
                    );
                });
            }

            $('#check_measure_size_group').html(options.join(''));

            if (Array.isArray(sizeHeaders) && sizeHeaders.length > 0 && normalizedSelectedList.length > 0) {
                var selectableValues = sizeHeaders
                    .map(function (header) { return $.trim(String(header || '')); })
                    .filter(function (header) { return selectedLookup[header.toLowerCase()]; });
                $('#check_measure_size_group').val(selectableValues);
            } else {
                $('#check_measure_size_group').val([]);
            }

            refreshCheckMeasurementSelects();
        }

        function normalizeSampleStageValue(value) {
            return $.trim(value === null || value === undefined ? '' : String(value));
        }

        function uniqueSampleStages(values) {
            var uniqueValues = [];
            var seen = {};

            if (!Array.isArray(values)) {
                return uniqueValues;
            }

            $.each(values, function (index, value) {
                var normalized = normalizeSampleStageValue(value);
                var key = normalized.toLowerCase();

                if (!normalized || seen[key]) {
                    return;
                }

                seen[key] = true;
                uniqueValues.push(normalized);
            });

            return uniqueValues;
        }

        function getStoredSampleStages() {
            var rawValue = '';

            try {
                rawValue = localStorage.getItem(sampleStageStorageKey);
            } catch (error) {
                rawValue = '';
            }

            if (!rawValue) {
                return [];
            }

            try {
                return uniqueSampleStages(JSON.parse(rawValue));
            } catch (error) {
                return [];
            }
        }

        function saveSampleStages(options) {
            try {
                localStorage.setItem(sampleStageStorageKey, JSON.stringify(uniqueSampleStages(options)));
            } catch (error) {
                // Ignore storage issues and continue with current session values.
            }
        }

        function getAllSampleStages() {
            return uniqueSampleStages(defaultSampleStages.concat(getStoredSampleStages()));
        }

        function refreshSampleStageOptions(selectedValue) {
            var currentValue = normalizeSampleStageValue(selectedValue);
            var options = getAllSampleStages();
            var optionHtml = ['<option value="">Select Sample Type</option>'];
            var hasCurrentValue = false;

            $.each(options, function (index, optionValue) {
                if (optionValue === currentValue) {
                    hasCurrentValue = true;
                }

                optionHtml.push(
                    '<option value="' + $('<div>').text(optionValue).html() + '">' +
                        $('<div>').text(optionValue).html() +
                    '</option>'
                );
            });

            if (currentValue && !hasCurrentValue) {
                optionHtml.push(
                    '<option value="' + $('<div>').text(currentValue).html() + '">' +
                        $('<div>').text(currentValue).html() +
                    '</option>'
                );
            }

            $('#check_measure_sample_stage').html(optionHtml.join(''));
            $('#check_measure_sample_stage').val(currentValue);

            if ($('#check_measure_sample_stage').hasClass('selectpicker')) {
                $('#check_measure_sample_stage').selectpicker('refresh');
            }
        }

        function addSampleStageOption(newValue) {
            var normalized = normalizeSampleStageValue(newValue);

            if (!normalized) {
                return false;
            }

            var options = getAllSampleStages();
            var exists = false;

            $.each(options, function (index, optionValue) {
                if (optionValue.toLowerCase() === normalized.toLowerCase()) {
                    normalized = optionValue;
                    exists = true;
                    return false;
                }
            });

            if (!exists) {
                options.push(normalized);
                defaultSampleStages = uniqueSampleStages(options);
                saveSampleStages(defaultSampleStages);
            }

            refreshSampleStageOptions(normalized);

            return true;
        }

        function setCheckMeasurementColors(colors, selectedValue) {
            var options = ['<option value=""></option>'];
            var normalizedSelected = $.trim(String(selectedValue || ''));
            var resolvedSelectedValue = normalizedSelected;
            var hasSelectedValue = false;
            var seen = {};

            if (Array.isArray(colors)) {
                $.each(colors, function (index, colorValue) {
                    var normalizedColor = $.trim(String(colorValue || ''));
                    var colorKey = normalizedColor.toLowerCase();

                    if (!normalizedColor || seen[colorKey]) {
                        return;
                    }

                    seen[colorKey] = true;

                    if (normalizedSelected && normalizedColor.toLowerCase() === normalizedSelected.toLowerCase()) {
                        hasSelectedValue = true;
                        resolvedSelectedValue = normalizedColor;
                    }

                    options.push(
                        '<option value="' + $('<div>').text(normalizedColor).html() + '">' +
                            $('<div>').text(normalizedColor).html() +
                        '</option>'
                    );
                });
            }

            if (normalizedSelected && !hasSelectedValue) {
                options.push(
                    '<option value="' + $('<div>').text(normalizedSelected).html() + '">' +
                        $('<div>').text(normalizedSelected).html() +
                    '</option>'
                );
            }

            $('#check_measure_color').html(options.join(''));

            if (normalizedSelected) {
                $('#check_measure_color').val(resolvedSelectedValue);
            } else if (Array.isArray(colors) && colors.length > 0) {
                $('#check_measure_color').val($.trim(String(colors[0] || '')));
            } else {
                $('#check_measure_color').val('');
            }

            if ($('#check_measure_color').hasClass('selectpicker')) {
                $('#check_measure_color').selectpicker('refresh');
            }
        }

        function setGarmentTypeOptions(garmentTypes, selectedValue) {
            var options = ['<option value=""></option>'];
            var normalizedSelected = $.trim(String(selectedValue || ''));
            var selectedCandidates = normalizedSelected
                ? normalizedSelected.split(',').map(function (value) { return $.trim(String(value || '')); }).filter(function (value) { return value !== ''; })
                : [];
            var resolvedSelected = '';
            var seen = {};

            if (Array.isArray(garmentTypes)) {
                $.each(garmentTypes, function (index, garmentTypeValue) {
                    var normalizedGarmentType = $.trim(String(garmentTypeValue || ''));
                    var garmentTypeKey = normalizedGarmentType.toLowerCase();

                    if (!normalizedGarmentType || seen[garmentTypeKey]) {
                        return;
                    }

                    seen[garmentTypeKey] = true;
                    options.push(
                        '<option value="' + $('<div>').text(normalizedGarmentType).html() + '">' +
                            $('<div>').text(normalizedGarmentType).html() +
                        '</option>'
                    );

                    if (!resolvedSelected && selectedCandidates.length) {
                        $.each(selectedCandidates, function (candidateIndex, candidateValue) {
                            if (garmentTypeKey === candidateValue.toLowerCase()) {
                                resolvedSelected = normalizedGarmentType;
                                return false;
                            }
                        });
                    }
                });
            }

            if (selectedCandidates.length && !resolvedSelected) {
                resolvedSelected = selectedCandidates[0];
                options.push(
                    '<option value="' + $('<div>').text(resolvedSelected).html() + '">' +
                        $('<div>').text(resolvedSelected).html() +
                    '</option>'
                );
            }

            $('#check_measure_garment_type').html(options.join(''));
            $('#check_measure_garment_type').val(resolvedSelected || '');
            refreshCheckMeasurementSelects();
        }

        function setCheckMeasurementSaveState(isEnabled) {
            $('#save_check_measurements').prop('disabled', !isEnabled);
        }

        function setGarmentImagePreview(imageUrl) {
            var normalizedUrl = $.trim(imageUrl === null || imageUrl === undefined ? '' : String(imageUrl));

            if (!normalizedUrl) {
                $('#check_measure_garment_image_preview').attr('src', '');
                $('#check_measure_garment_image_wrap').addClass('hide');
                $('#check_measure_garment_image_empty').removeClass('hide');
                return;
            }

            $('#check_measure_garment_image_preview').attr('src', normalizedUrl);
            $('#check_measure_garment_image_wrap').removeClass('hide');
            $('#check_measure_garment_image_empty').addClass('hide');
        }

        function destroyCheckMeasurementGrid() {
            if (measurementGrid) {
                measurementGrid.destroy();
                measurementGrid = null;
            }

            $('#check_measure_grid').empty();
        }

        function resetCheckMeasurementDetails(clearTemplateDropdown) {
            if (voiceListening && speechRecognition) {
                speechRecognition.stop();
            }
            voiceRestartPending = false;
            voiceRestartMessage = '';
            clearSkippedVoiceCells();
            $('#check_measure_measurement_code').val(nextMeasurementCode);
            $('#check_measure_template_code').val('');
            $('#check_measure_order_no').val('');
            $('#check_measure_edit_measurement_code').val('');
            setGarmentTypeOptions([], '');
            setCheckMeasurementColors([], '');
            setSizeGroupOptions([], []);
            $('#check_measure_measurement_values').val('');
            $('#check_measure_style_measure_id').val('');
            $('#check_measure_template_name_value').val('');
            setGarmentImagePreview('');
            currentSizeHeaders = [];
            resetCheckMeasurementStaffSelectors();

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
            var prefill = getUrlPrefillState();
            var selectedTemplateId = '';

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

                    if (!selectedTemplateId && prefill && !prefill.usedTemplate) {
                        if (prefill.templateId && String(id) === prefill.templateId) {
                            selectedTemplateId = String(id);
                            return;
                        }

                        if (prefill.templateName && $.trim(String(label || '')).toLowerCase() === prefill.templateName.toLowerCase()) {
                            selectedTemplateId = String(id);
                        }
                    }
                });
            }

            $('#check_measure_template_name').html(options.join(''));
            $('#check_measure_template_name').val('');
            refreshCheckMeasurementSelects();

            if (templates.length > 0) {
                if (!selectedTemplateId) {
                    selectedTemplateId = String(templates[0].id);
                } else if (prefill) {
                    prefill.usedTemplate = true;
                }

                $('#check_measure_template_name').val(selectedTemplateId);
                refreshCheckMeasurementSelects();
                $('#check_measure_template_name').trigger('change');
            }
        }

        function setCheckMeasurementTemplateOptions(templates, selectedTemplateId) {
            var options = ['<option value=""></option>'];
            var selectedId = $.trim(String(selectedTemplateId || ''));

            if (Array.isArray(templates)) {
                $.each(templates, function (index, templateRow) {
                    var id = templateRow && templateRow.id ? String(templateRow.id) : '';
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
            $('#check_measure_template_name').val(selectedId || '');
            refreshCheckMeasurementSelects();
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

            var difference = actualNumber - originalNumber;

            if (Math.abs(difference % 1) < 0.0000001) {
                var integerDiff = parseInt(difference, 10);
                if (integerDiff > 0) {
                    return '+' + String(integerDiff);
                }

                return String(integerDiff);
            }

            var formattedDiff = String(difference.toFixed(2)).replace(/\.?0+$/, '');
            if (difference > 0) {
                return '+' + formattedDiff;
            }

            return formattedDiff;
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

        function focusGridForSize(sizeValue) {
            var normalized = $.trim(String(sizeValue || '')).toLowerCase();

            if (!measurementGrid || !normalized || !Array.isArray(currentSizeHeaders) || !currentSizeHeaders.length) {
                return;
            }

            var targetIndex = -1;

            $.each(currentSizeHeaders, function (index, header) {
                if ($.trim(String(header || '')).toLowerCase() === normalized) {
                    targetIndex = index;
                    return false;
                }
            });

            if (targetIndex < 0) {
                return;
            }

            var targetColumn = (targetIndex * 3) + 1; // Original column for selected size
            measurementGrid.selectCell(0, targetColumn);
            if (typeof measurementGrid.scrollViewportTo === 'function') {
                measurementGrid.scrollViewportTo(0, targetColumn);
            }
        }

        function getPreferredActualColumn() {
            var selectedSizes = getSelectedSizeValues();
            var preferredSize = selectedSizes.length ? selectedSizes[0] : '';
            var preferredColumn = getActualColumnIndexBySize(preferredSize);

            if (preferredColumn > 0) {
                return preferredColumn;
            }

            if (isActualColumn(selectedColIndex)) {
                return selectedColIndex;
            }

            if (selectedColIndex > 0) {
                var sizeGroupIndex = Math.floor((selectedColIndex - 1) / 3);
                return (sizeGroupIndex * 3) + 2;
            }

            return 2;
        }

        function getSizeHeaderIndex(sizeValue) {
            var normalized = $.trim(String(sizeValue || '')).toLowerCase();
            var foundIndex = -1;

            if (!normalized || !Array.isArray(currentSizeHeaders)) {
                return foundIndex;
            }

            $.each(currentSizeHeaders, function (index, header) {
                if ($.trim(String(header || '')).toLowerCase() === normalized) {
                    foundIndex = index;
                    return false;
                }
            });

            return foundIndex;
        }

        function applySelectedSizeVisibility() {
            if (!measurementGrid || !Array.isArray(currentSizeHeaders) || !currentSizeHeaders.length) {
                return;
            }

            var selectedSizes = getSelectedSizeValues();
            var selectedLookup = {};
            var hiddenColumns = [];

            if (!selectedSizes.length) {
                measurementGrid.updateSettings({
                    hiddenColumns: {
                        columns: [],
                        indicators: false
                    }
                });
                return;
            }

            selectedSizes.forEach(function (value) {
                selectedLookup[$.trim(String(value || '')).toLowerCase()] = true;
            });

            $.each(currentSizeHeaders, function (index, header) {
                var normalizedHeader = $.trim(String(header || '')).toLowerCase();

                if (selectedLookup[normalizedHeader]) {
                    return;
                }

                hiddenColumns.push((index * 3) + 1);
                hiddenColumns.push((index * 3) + 2);
                hiddenColumns.push((index * 3) + 3);
            });

            measurementGrid.updateSettings({
                hiddenColumns: {
                    columns: hiddenColumns,
                    indicators: false
                }
            });
        }

        function setVoiceStatus(message, isError) {
            var $status = $('#check_measure_voice_status');
            $status.removeClass('hide');
            $status.text('Voice: ' + (message || 'Ready'));
            $status.toggleClass('text-danger', !!isError);
        }

        function normalizeVoiceTextForMatch(text) {
            return $.trim(String(text || '')
                .toLowerCase()
                .replace(/[^a-z0-9.\s]/g, ' ')
                .replace(/\s+/g, ' '));
        }

        function resetVoiceEntryState() {
            voiceEntryStage = 'await_garment';
            voiceTargetRowIndex = null;
            voiceTargetColumnIndex = null;
            voiceLastPromptText = '';
        }

        function getVoiceCellKey(rowIndex, columnIndex) {
            return String(parseInt(rowIndex, 10) || 0) + ':' + String(parseInt(columnIndex, 10) || 0);
        }

        function isVoiceSkippedCell(rowIndex, columnIndex) {
            return !!skippedVoiceCells[getVoiceCellKey(rowIndex, columnIndex)];
        }

        function markVoiceSkippedCell(rowIndex, columnIndex, isSkipped) {
            var key = getVoiceCellKey(rowIndex, columnIndex);

            if (isSkipped) {
                skippedVoiceCells[key] = true;
                return;
            }

            delete skippedVoiceCells[key];
        }

        function clearSkippedVoiceCells() {
            skippedVoiceCells = {};
        }

        function getVoiceSelectedActualColumns() {
            var selectedSizes = getSelectedSizeValues();
            var selectedLookup = {};
            var actualColumns = [];

            if (!Array.isArray(currentSizeHeaders) || !currentSizeHeaders.length) {
                return actualColumns;
            }

            selectedSizes.forEach(function (sizeValue) {
                var normalizedValue = $.trim(String(sizeValue || '')).toLowerCase();

                if (normalizedValue) {
                    selectedLookup[normalizedValue] = true;
                }
            });

            $.each(currentSizeHeaders, function (index, header) {
                var normalizedHeader = $.trim(String(header || '')).toLowerCase();
                var actualColumn = (index * 3) + 2;

                if (!selectedSizes.length || selectedLookup[normalizedHeader]) {
                    actualColumns.push(actualColumn);
                }
            });

            return actualColumns;
        }

        function getVoiceLockedActualColumn() {
            var selectedActualColumns = getVoiceSelectedActualColumns();

            if (!selectedActualColumns.length) {
                return -1;
            }

            if (isActualColumn(selectedColIndex) && selectedActualColumns.indexOf(selectedColIndex) !== -1) {
                return selectedColIndex;
            }

            return selectedActualColumns[0];
        }

        function getSizeHeaderByActualColumn(actualColumn) {
            if (!isActualColumn(actualColumn) || !Array.isArray(currentSizeHeaders) || !currentSizeHeaders.length) {
                return '';
            }

            var sizeIndex = Math.floor((actualColumn - 2) / 3);
            return currentSizeHeaders[sizeIndex] ? $.trim(String(currentSizeHeaders[sizeIndex])) : '';
        }

        function speakVoicePrompt(message) {
            if (!voicePromptEnabled || !message || voiceListening || !window.speechSynthesis || typeof window.SpeechSynthesisUtterance === 'undefined') {
                return;
            }

            try {
                window.speechSynthesis.cancel();
                var utterance = new window.SpeechSynthesisUtterance(String(message));
                utterance.lang = 'en-IN';
                utterance.rate = 0.95;
                utterance.pitch = 1;
                window.speechSynthesis.speak(utterance);
            } catch (error) {
                // Ignore synthesis failures; on-screen status is still shown.
            }
        }

        function isVoiceContextReady() {
            if (!speechRecognition || !measurementGrid || !Array.isArray(currentSizeHeaders) || !currentSizeHeaders.length) {
                return false;
            }

            if (!$('#check_measure_style_measure_id').val()) {
                return false;
            }

            var selectedSizes = getSelectedSizeValues();
            if (!selectedSizes.length) {
                setVoiceStatus('Select one size for voice entry', true);
                return false;
            }

            return isActualColumn(getVoiceLockedActualColumn());
        }

        function requestVoiceStart(message) {
            if (!isVoiceContextReady() || voiceListening) {
                return;
            }

            setTimeout(function () {
                if (!isVoiceContextReady() || voiceListening) {
                    return;
                }

                try {
                    speechRecognition.start();
                } catch (error) {
                    voiceAutoStartPendingUserGesture = true;
                    setVoiceStatus(message || 'Tap once to start voice entry', true);
                }
            }, 120);
        }

        // Unified voice flow entry point used for page load, size change, and template refresh.
        function syncVoiceEntryWithCurrentContext(options) {
            options = options || {};
            var forceRestart = !!options.forceRestart;
            var restartMessage = options.restartMessage || 'Updating voice target...';

            if (!isVoiceContextReady()) {
                if (voiceListening && speechRecognition) {
                    speechRecognition.stop();
                }
                return;
            }

            if (forceRestart && voiceListening) {
                voiceRestartPending = true;
                voiceRestartMessage = restartMessage;
                setVoiceStatus(restartMessage);
                speechRecognition.stop();
                return;
            }

            requestVoiceStart('Tap once to start voice entry');
        }

        function attachVoiceAutoStartGestureFallback() {
            function gestureStartHandler() {
                if (!voiceAutoStartPendingUserGesture || voiceListening || !speechRecognition || !isVoiceContextReady()) {
                    return;
                }

                voiceAutoStartPendingUserGesture = false;

                try {
                    speechRecognition.start();
                } catch (error) {
                    voiceAutoStartPendingUserGesture = true;
                    setVoiceStatus('Tap voice button to start', true);
                }
            }

            $(document).on('click touchstart keydown', gestureStartHandler);
        }

        function normalizeVoiceSizeText(text) {
            return $.trim(String(text || '').toLowerCase())
                .replace(/[^a-z0-9]/g, '');
        }

        function escapeVoiceRegex(text) {
            return String(text || '').replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        function getActualColumnIndexBySize(sizeText) {
            var normalizedSizeText = normalizeVoiceSizeText(sizeText);
            var foundIndex = -1;

            if (!normalizedSizeText || !Array.isArray(currentSizeHeaders)) {
                return foundIndex;
            }

            $.each(currentSizeHeaders, function (index, header) {
                var normalizedHeader = normalizeVoiceSizeText(header);
                if (normalizedHeader === normalizedSizeText) {
                    foundIndex = (index * 3) + 2;
                    return false;
                }
            });

            return foundIndex;
        }

        function getVoiceMatchedActualColumnFromTranscript(transcript) {
            var rawTranscript = $.trim(String(transcript || ''));
            var normalizedTranscript = normalizeVoiceSizeText(rawTranscript);
            var matchedColumnIndex = -1;
            var bestSizeMatchLength = 0;

            if (!rawTranscript || !Array.isArray(currentSizeHeaders) || !currentSizeHeaders.length) {
                return -1;
            }

            $.each(currentSizeHeaders, function (index, header) {
                var headerText = $.trim(String(header || ''));
                var normalizedHeader = normalizeVoiceSizeText(headerText);

                if (!normalizedHeader) {
                    return;
                }

                if (normalizedTranscript.indexOf(normalizedHeader) !== -1 && normalizedHeader.length > bestSizeMatchLength) {
                    bestSizeMatchLength = normalizedHeader.length;
                    matchedColumnIndex = (index * 3) + 2;
                }
            });

            return matchedColumnIndex;
        }

        function getVoiceRowTargetCellFromTranscript(transcript) {
            var rawTranscript = $.trim(String(transcript || ''));
            var rowMatch = rawTranscript.match(/\b(?:row|line|item)\s*(\d{1,3})\b/i);
            var rowIndex = -1;
            var matchedColumnIndex = -1;
            var fallbackColumn = -1;
            var garmentName = '';

            if (!rawTranscript || !measurementGrid) {
                return null;
            }

            if (!rowMatch) {
                return null;
            }

            rowIndex = parseInt(rowMatch[1], 10) - 1;

            if (isNaN(rowIndex) || rowIndex < 0 || rowIndex >= measurementGrid.countRows()) {
                return null;
            }

            garmentName = $.trim(String(measurementGrid.getDataAtCell(rowIndex, 0) || ''));
            if (!garmentName) {
                return null;
            }

            matchedColumnIndex = getVoiceMatchedActualColumnFromTranscript(rawTranscript);

            if (!isActualColumn(matchedColumnIndex)) {
                if (isActualColumn(voiceTargetColumnIndex)) {
                    fallbackColumn = voiceTargetColumnIndex;
                } else if (isActualColumn(selectedColIndex)) {
                    fallbackColumn = selectedColIndex;
                } else {
                    fallbackColumn = getVoiceLockedActualColumn();
                }

                matchedColumnIndex = fallbackColumn;
            }

            if (!isActualColumn(matchedColumnIndex)) {
                return null;
            }

            return {
                row: rowIndex,
                col: matchedColumnIndex
            };
        }

        function getVoiceTargetCellFromTranscript(transcript) {
            var rawTranscript = $.trim(String(transcript || ''));
            var garmentSearchText = rawTranscript;
            var garmentRowIndex = -1;
            var matchedColumnIndex = getVoiceMatchedActualColumnFromTranscript(rawTranscript);
            var fallbackColumn = -1;

            if (!rawTranscript || !measurementGrid || !Array.isArray(currentSizeHeaders) || !currentSizeHeaders.length) {
                return null;
            }

            if (isActualColumn(matchedColumnIndex)) {
                $.each(currentSizeHeaders, function (index, header) {
                    var headerText = $.trim(String(header || ''));
                    var headerColumn = (index * 3) + 2;

                    if (headerColumn === matchedColumnIndex) {
                        garmentSearchText = $.trim(rawTranscript.replace(new RegExp(escapeVoiceRegex(headerText), 'ig'), ' '));
                        return false;
                    }
                });
            }

            garmentRowIndex = findGarmentRowBySpeech(garmentSearchText || rawTranscript);
            if (garmentRowIndex < 0) {
                garmentRowIndex = findGarmentRowBySpeech(rawTranscript);
            }

            if (garmentRowIndex < 0) {
                return null;
            }

            if (!isActualColumn(matchedColumnIndex)) {
                if (isActualColumn(voiceTargetColumnIndex)) {
                    fallbackColumn = voiceTargetColumnIndex;
                } else if (isActualColumn(selectedColIndex)) {
                    fallbackColumn = selectedColIndex;
                } else {
                    fallbackColumn = getVoiceLockedActualColumn();
                }

                matchedColumnIndex = fallbackColumn;
            }

            if (!isActualColumn(matchedColumnIndex)) {
                return null;
            }

            return {
                row: garmentRowIndex,
                col: matchedColumnIndex
            };
        }

        function findNextActualCell(startRow, startCol, options) {
            if (!measurementGrid || !Array.isArray(currentSizeHeaders) || !currentSizeHeaders.length) {
                return null;
            }
            options = options || {};
            var sameColumnOnly = !!options.sameColumnOnly;

            var data = measurementGrid.getData() || [];
            if (!data.length) {
                return null;
            }

            var actualColumns = [];
            var rowCount = data.length;
            var selectedSizes = getSelectedSizeValues();
            var selectedLookup = {};

            $.each(currentSizeHeaders, function (index) {
                var sizeHeader = $.trim(String(currentSizeHeaders[index] || ''));
                var actualColumn = (index * 3) + 2;

                if (!selectedSizes.length) {
                    actualColumns.push(actualColumn);
                    return;
                }

                if (!Object.keys(selectedLookup).length) {
                    selectedSizes.forEach(function (value) {
                        selectedLookup[$.trim(String(value || '')).toLowerCase()] = true;
                    });
                }

                if (selectedLookup[sizeHeader.toLowerCase()]) {
                    actualColumns.push(actualColumn);
                }
            });

            if (!actualColumns.length) {
                $.each(currentSizeHeaders, function (index) {
                    actualColumns.push((index * 3) + 2);
                });
            }

            var baseRow = Math.max(0, Math.min(parseInt(startRow, 10) || 0, rowCount - 1));
            var baseCol = parseInt(startCol, 10) || actualColumns[0];

            if (sameColumnOnly) {
                var fixedColumn = actualColumns.indexOf(baseCol) >= 0 ? baseCol : actualColumns[0];

                for (var verticalLoop = 0; verticalLoop < rowCount; verticalLoop++) {
                    var verticalRow = (baseRow + verticalLoop) % rowCount;
                    var verticalGarment = measurementGrid.getDataAtCell(verticalRow, 0);
                    var verticalValue = measurementGrid.getDataAtCell(verticalRow, fixedColumn);

                    if (!$.trim(String(verticalGarment || ''))) {
                        continue;
                    }

                    if (isVoiceSkippedCell(verticalRow, fixedColumn)) {
                        continue;
                    }

                    if (!$.trim(String(verticalValue || ''))) {
                        return { row: verticalRow, col: fixedColumn };
                    }
                }

                return null;
            }

            var startActualIndex = 0;

            $.each(actualColumns, function (index, colValue) {
                if (colValue >= baseCol) {
                    startActualIndex = index;
                    return false;
                }
            });

            for (var rowLoop = 0; rowLoop < rowCount; rowLoop++) {
                var rowIndex = (baseRow + rowLoop) % rowCount;
                var colStartIndex = rowLoop === 0 ? startActualIndex : 0;

                for (var colLoop = colStartIndex; colLoop < actualColumns.length; colLoop++) {
                    var colIndex = actualColumns[colLoop];
                    var garmentValue = measurementGrid.getDataAtCell(rowIndex, 0);
                    var existingValue = measurementGrid.getDataAtCell(rowIndex, colIndex);

                    if (!$.trim(String(garmentValue || ''))) {
                        continue;
                    }

                    if (isVoiceSkippedCell(rowIndex, colIndex)) {
                        continue;
                    }

                    if (!$.trim(String(existingValue || ''))) {
                        return { row: rowIndex, col: colIndex };
                    }
                }
            }

            return null;
        }

        function getFirstPendingVoiceCell() {
            var selectedActualColumns = getVoiceSelectedActualColumns();

            if (!selectedActualColumns.length) {
                return null;
            }

            return findNextActualCell(0, selectedActualColumns[0], { sameColumnOnly: false });
        }

        function getVoicePromptText(garmentName, sizeLabel) {
            var safeGarmentName = $.trim(String(garmentName || ''));
            var safeSizeLabel = $.trim(String(sizeLabel || ''));

            if (safeGarmentName && safeSizeLabel) {
                return safeGarmentName + ', size ' + safeSizeLabel + '. Say value.';
            }

            if (safeGarmentName) {
                return safeGarmentName + '. Say value.';
            }

            return 'Say value.';
        }

        function stopVoiceIfNoPendingCells() {
            if (!voiceListening || !speechRecognition || !measurementGrid || !currentSizeHeaders.length) {
                return;
            }

            var selectedActualColumns = getVoiceSelectedActualColumns();
            var nextPendingCell = selectedActualColumns.length
                ? findNextActualCell(0, selectedActualColumns[0], { sameColumnOnly: false })
                : null;

            if (!nextPendingCell) {
                setVoiceStatus('Voice entry completed');
                speechRecognition.stop();
            }
        }

        function normalizeVoiceNumberText(text) {
            var normalized = $.trim(String(text || '').toLowerCase());

            normalized = normalized
                .replace(/comma/g, '')
                .replace(/minus/g, '-')
                .replace(/\bpoint\b/g, '.')
                .replace(/\bdot\b/g, '.')
                .replace(/\s+/g, ' ');

            return normalized;
        }

        function extractSpokenValues(text) {
            var normalized = normalizeVoiceNumberText(text);
            var matches = normalized.match(/-?\d+(?:\.\d+)?/g);

            if (!matches || !matches.length) {
                return [];
            }

            return matches;
        }

        function isVoiceValueAllowed(valueText) {
            var normalized = $.trim(String(valueText || ''));
            if (!normalized) {
                return false;
            }

            var numericValue = parseFloat(normalized);
            if (isNaN(numericValue)) {
                return false;
            }

            // Guard against merged multi-value transcripts such as "18 24" => "1824".
            var compact = normalized.replace('-', '');
            if (compact.indexOf('.') === -1 && /^\d+$/.test(compact) && compact.length > 3) {
                return false;
            }

            if (Math.abs(numericValue) > 999) {
                return false;
            }

            return true;
        }

        function getBestTranscriptFromRecognitionResult(result) {
            if (!result || !result.length) {
                return '';
            }

            var bestTranscript = '';
            var bestConfidence = -1;

            for (var index = 0; index < result.length; index++) {
                var alternative = result[index];
                if (!alternative) {
                    continue;
                }

                var transcript = $.trim(String(alternative.transcript || ''));
                if (!transcript) {
                    continue;
                }

                var confidence = typeof alternative.confidence === 'number'
                    ? alternative.confidence
                    : 0;

                if (!bestTranscript || confidence > bestConfidence) {
                    bestTranscript = transcript;
                    bestConfidence = confidence;
                }
            }

            return bestTranscript;
        }

        function getLatestTranscriptFromEvent(event) {
            if (!event || !event.results || !event.results.length) {
                return '';
            }

            for (var index = event.results.length - 1; index >= 0; index--) {
                var result = event.results[index];
                if (!result || result.isFinal === false) {
                    continue;
                }

                var finalTranscript = getBestTranscriptFromRecognitionResult(result);
                if (finalTranscript) {
                    return finalTranscript;
                }
            }

            return getBestTranscriptFromRecognitionResult(event.results[event.results.length - 1]);
        }

        function getVoiceAction(transcript) {
            var rawText = $.trim(String(transcript || ''));
            var lowerText = rawText.toLowerCase();

            if (!rawText) {
                return { type: 'empty', raw: rawText, normalized: lowerText };
            }

            if (/\b(stop|cancel|reset)\b/.test(lowerText)) {
                return { type: 'reset', raw: rawText, normalized: lowerText };
            }

            if (isVoiceSkipCommand(lowerText)) {
                return { type: 'skip', raw: rawText, normalized: lowerText };
            }

            var spokenValues = extractSpokenValues(lowerText);
            if (spokenValues.length > 0) {
                return { type: 'value', values: spokenValues, value: spokenValues[0], raw: rawText, normalized: lowerText };
            }

            return { type: 'unknown', raw: rawText, normalized: lowerText };
        }

        function isVoiceSkipCommand(text) {
            var normalized = $.trim(String(text || '').toLowerCase())
                .replace(/[^\w.\s-]/g, ' ')
                .replace(/\s+/g, ' ');

            if (!normalized) {
                return false;
            }

            // Direct skip intents.
            if (/^(skip|skipped|skip it|pass|next|next one|go next|no|null|nil|zero|0|0\.0+)$/.test(normalized)) {
                return true;
            }

            // Phrase-based skip intents.
            if (/\bskip(?:ped|ping)?\b/.test(normalized)) {
                return true;
            }

            if (/\b(pass|next)\b/.test(normalized) && /\b(row|line|item|one)\b/.test(normalized)) {
                return true;
            }

            return false;
        }

        function findGarmentRowBySpeech(text) {
            if (!measurementGrid) {
                return -1;
            }

            var data = measurementGrid.getData() || [];
            var spokenText = normalizeVoiceTextForMatch(text);
            var spokenTokens = spokenText ? spokenText.split(' ').filter(function (token) {
                return token && !/^\d+(?:\.\d+)?$/.test(token);
            }) : [];
            var bestRowIndex = -1;
            var bestScore = 0;

            if (!spokenText) {
                return -1;
            }

            for (var rowIndex = 0; rowIndex < data.length; rowIndex++) {
                var garmentRaw = measurementGrid.getDataAtCell(rowIndex, 0);
                var garmentText = normalizeVoiceTextForMatch(garmentRaw);
                var garmentTokens = garmentText ? garmentText.split(' ').filter(function (token) {
                    return token;
                }) : [];
                var matchedTokens = 0;
                var coverageScore = 0;

                if (!garmentText) {
                    continue;
                }

                if (spokenText.indexOf(garmentText) !== -1 || garmentText.indexOf(spokenText) !== -1) {
                    return rowIndex;
                }

                if (!spokenTokens.length || !garmentTokens.length) {
                    continue;
                }

                spokenTokens.forEach(function (token) {
                    if (garmentText.indexOf(token) !== -1) {
                        matchedTokens++;
                    }
                });

                coverageScore = matchedTokens / garmentTokens.length;

                if (matchedTokens >= 2 && coverageScore > bestScore) {
                    bestScore = coverageScore;
                    bestRowIndex = rowIndex;
                }
            }

            return bestRowIndex;
        }

        function promptVoiceTarget(rowIndex, colIndex) {
            if (!measurementGrid) {
                return false;
            }

            var rowCount = (measurementGrid.getData() || []).length;
            if (!rowCount) {
                return false;
            }

            var normalizedRow = Math.max(0, Math.min(parseInt(rowIndex, 10) || 0, rowCount - 1));
            var lockedActualColumn = getVoiceLockedActualColumn();
            var normalizedCol = isActualColumn(colIndex) ? colIndex : lockedActualColumn;

            if (!isActualColumn(normalizedCol)) {
                return false;
            }

            var garmentName = $.trim(String(measurementGrid.getDataAtCell(normalizedRow, 0) || ''));
            if (!garmentName) {
                return false;
            }

            voiceTargetRowIndex = normalizedRow;
            voiceTargetColumnIndex = normalizedCol;
            voiceEntryStage = 'await_value';
            selectedRowIndex = normalizedRow;
            selectedColIndex = normalizedCol;
            measurementGrid.selectCell(normalizedRow, normalizedCol);

            var sizeLabel = getSizeHeaderByActualColumn(normalizedCol);
            voiceLastPromptText = getVoicePromptText(garmentName, sizeLabel);
            setVoiceStatus(voiceLastPromptText);
            speakVoicePrompt(voiceLastPromptText);
            return true;
        }

        function moveToNextVoiceGarment() {
            var startRow = voiceTargetRowIndex !== null ? voiceTargetRowIndex : selectedRowIndex;
            var preferredCol = voiceTargetColumnIndex !== null ? voiceTargetColumnIndex : getVoiceLockedActualColumn();
            var nextCell = null;

            if (!isActualColumn(preferredCol)) {
                setVoiceStatus('Select size for voice entry', true);
                return;
            }

            nextCell = findNextActualCell(startRow, preferredCol + 1, { sameColumnOnly: false });

            if (!nextCell) {
                setVoiceStatus('Voice entry completed');
                if (voiceListening && speechRecognition) {
                    speechRecognition.stop();
                }
                return;
            }

            promptVoiceTarget(nextCell.row, nextCell.col);
        }

        function findNextPendingRowInSameActualColumn(baseRow, actualColumn) {
            if (!measurementGrid || !isActualColumn(actualColumn)) {
                return null;
            }

            var data = measurementGrid.getData() || [];
            var rowCount = data.length;

            if (!rowCount) {
                return null;
            }

            var startRow = Math.max(0, Math.min(parseInt(baseRow, 10) || 0, rowCount - 1));

            // Start from the next row and never revisit the same row during this skip action.
            for (var offset = 1; offset < rowCount; offset++) {
                var rowIndex = (startRow + offset) % rowCount;
                var garmentValue = measurementGrid.getDataAtCell(rowIndex, 0);
                var existingValue = measurementGrid.getDataAtCell(rowIndex, actualColumn);

                if (!$.trim(String(garmentValue || ''))) {
                    continue;
                }

                if (isVoiceSkippedCell(rowIndex, actualColumn)) {
                    continue;
                }

                if (!$.trim(String(existingValue || ''))) {
                    return { row: rowIndex, col: actualColumn };
                }
            }

            return null;
        }

        function handleVoiceConversation(transcript) {
            if (!measurementGrid || !currentSizeHeaders.length) {
                setVoiceStatus('Load style/template first', true);
                return;
            }

            var rowTargetCell = getVoiceRowTargetCellFromTranscript(transcript);
            if (rowTargetCell && promptVoiceTarget(rowTargetCell.row, rowTargetCell.col)) {
                return;
            }

            var directTargetCell = getVoiceTargetCellFromTranscript(transcript);
            if (directTargetCell && promptVoiceTarget(directTargetCell.row, directTargetCell.col)) {
                return;
            }

            var voiceAction = getVoiceAction(transcript);

            if (voiceAction.type === 'empty') {
                setVoiceStatus('No speech detected', true);
                return;
            }

            if (voiceAction.type === 'reset') {
                resetVoiceEntryState();
                setVoiceStatus('Voice reset');
                return;
            }

            if (voiceEntryStage !== 'await_value') {
                var pendingCell = getFirstPendingVoiceCell();
                if (!pendingCell) {
                    setVoiceStatus('Voice entry completed');
                    if (voiceListening && speechRecognition) {
                        speechRecognition.stop();
                    }
                    return;
                }

                if (!isActualColumn(pendingCell.col)) {
                    setVoiceStatus('Select size for voice entry', true);
                    return;
                }

                if (!promptVoiceTarget(pendingCell.row, pendingCell.col)) {
                    setVoiceStatus('Garment row not ready', true);
                }
                return;
            }

            if (voiceAction.type === 'skip') {
                var skipRow = voiceTargetRowIndex !== null ? voiceTargetRowIndex : selectedRowIndex;
                var skipCol = voiceTargetColumnIndex !== null ? voiceTargetColumnIndex : getVoiceLockedActualColumn();

                if (!isActualColumn(skipCol)) {
                    setVoiceStatus('Select size for voice entry', true);
                    return;
                }

                markVoiceSkippedCell(skipRow, skipCol, true);
                measurementGrid.setDataAtCell(skipRow, skipCol, '', 'voice_skip');
                if ((skipCol + 1) < measurementGrid.countCols()) {
                    measurementGrid.setDataAtCell(skipRow, skipCol + 1, '', 'voice_skip');
                }

                setVoiceStatus('Skipped');
                moveToNextVoiceGarment();
                return;
            }

            if (voiceAction.type !== 'value') {
                var retryPrompt = voiceLastPromptText || 'Say value';
                setVoiceStatus(retryPrompt, true);
                speakVoicePrompt(retryPrompt);
                return;
            }

            var spokenValue = voiceAction.value;

            if (!isVoiceValueAllowed(spokenValue)) {
                var invalidPrompt = 'Say one valid number only';
                setVoiceStatus(invalidPrompt, true);
                speakVoicePrompt(invalidPrompt);
                return;
            }

            var fillRow = voiceTargetRowIndex !== null ? voiceTargetRowIndex : selectedRowIndex;
            var fillCol = voiceTargetColumnIndex !== null ? voiceTargetColumnIndex : getVoiceLockedActualColumn();

            if (!isActualColumn(fillCol)) {
                setVoiceStatus('Select size for voice entry', true);
                return;
            }

            markVoiceSkippedCell(fillRow, fillCol, false);
            measurementGrid.setDataAtCell(fillRow, fillCol, spokenValue, 'voice_input');
            recalculateDifference(fillRow, fillCol);

            selectedRowIndex = fillRow;
            selectedColIndex = fillCol;
            measurementGrid.selectCell(fillRow, fillCol);

            setVoiceStatus('Saved ' + spokenValue);
            moveToNextVoiceGarment();
        }

        function initVoiceRecognition() {
            var $voiceButton = $('#check_measure_voice_btn');

            if (!$voiceButton.length) {
                return;
            }

            if (!SpeechRecognition) {
                $voiceButton.prop('disabled', true);
                setVoiceStatus('Not supported in this browser', true);
                return;
            }

            speechRecognition = new SpeechRecognition();
            speechRecognition.lang = 'en-IN';
            speechRecognition.interimResults = false;
            speechRecognition.maxAlternatives = 1;
            speechRecognition.continuous = true;

            speechRecognition.onstart = function () {
                voiceListening = true;
                $voiceButton.removeClass('btn-default').addClass('btn-danger');
                resetVoiceEntryState();
                var lockedCol = getVoiceLockedActualColumn();
                if (!isActualColumn(lockedCol)) {
                    setVoiceStatus('Select size for voice entry', true);
                    speechRecognition.stop();
                    return;
                }

                // Always begin from the next unfilled row for the active size filter.
                var startCell = getFirstPendingVoiceCell();
                if (startCell) {
                    promptVoiceTarget(startCell.row, startCell.col);
                } else {
                    setVoiceStatus('Voice entry completed');
                    speechRecognition.stop();
                }
            };

            speechRecognition.onend = function () {
                voiceListening = false;
                $voiceButton.removeClass('btn-danger').addClass('btn-default');
                if (window.speechSynthesis) {
                    try {
                        window.speechSynthesis.cancel();
                    } catch (error) {
                        // Ignore synthesis stop issues.
                    }
                }

                if (voiceRestartPending) {
                    var pendingMessage = voiceRestartMessage || 'Restarting voice entry...';
                    voiceRestartPending = false;
                    voiceRestartMessage = '';
                    setVoiceStatus(pendingMessage);
                    requestVoiceStart('Tap voice button to restart voice entry');
                    return;
                }

                if (getFirstPendingVoiceCell()) {
                    setVoiceStatus('Stopped');
                }
            };

            speechRecognition.onerror = function (event) {
                var errorCode = event && event.error ? String(event.error) : '';

                if (errorCode === 'not-allowed' || errorCode === 'service-not-allowed') {
                    setVoiceStatus('Allow microphone permission', true);
                    return;
                }

                if (errorCode === 'no-speech') {
                    setVoiceStatus('No speech detected', true);
                    return;
                }

                if (errorCode === 'aborted') {
                    setVoiceStatus('Voice stopped', false);
                    return;
                }

                setVoiceStatus('Voice error. Try again', true);
            };

            speechRecognition.onresult = function (event) {
                if (!event || !event.results || !event.results.length) {
                    return;
                }

                var transcript = getLatestTranscriptFromEvent(event);
                handleVoiceConversation(transcript);
            };

            $voiceButton.on('click', function () {
                if (!speechRecognition) {
                    return;
                }

                voiceAutoStartPendingUserGesture = false;

                if (!getSelectedSizeValues().length) {
                    setVoiceStatus('Select one size for voice entry', true);
                    return;
                }

                if (voiceListening) {
                    speechRecognition.stop();
                    return;
                }

                try {
                    speechRecognition.start();
                } catch (error) {
                    setVoiceStatus('Voice start failed', true);
                }
            });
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
            clearSkippedVoiceCells();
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

                        var nextValue = $.trim(String(change[3] || ''));
                        if (nextValue !== '') {
                            markVoiceSkippedCell(rowIndex, columnIndex, false);
                        }

                        recalculateDifference(rowIndex, columnIndex);
                    });

                    if (voiceListening) {
                        stopVoiceIfNoPendingCells();
                    }
                },
                afterSelectionEnd: function (row, column) {
                    selectedRowIndex = row;
                    if (isActualColumn(column)) {
                        selectedColIndex = column;
                        return;
                    }

                    if (column > 0) {
                        selectedColIndex = (Math.floor((column - 1) / 3) * 3) + 2;
                    } else {
                        selectedColIndex = getPreferredActualColumn();
                    }
                }
            });

            $('#check_measure_empty_state').addClass('hide');
            setCheckMeasurementSaveState(true);
            applySelectedSizeVisibility();
            syncVoiceEntryWithCurrentContext({ forceRestart: false });
        }

        function fillCheckMeasurementDetails(response) {
            var prefill = getUrlPrefillState();
            var selectedSizes = getSelectedSizeValues();
            var preferredSizes = selectedSizes.length ? selectedSizes : [];
            var preferredSampleType = response.sample_stage || $('#check_measure_sample_stage').val();
            var preferredGarmentType = response.garment_type || '';

            if ((!preferredSizes.length) && prefill && !prefill.usedSize && Array.isArray(prefill.sizeValues) && prefill.sizeValues.length) {
                preferredSizes = prefill.sizeValues;
                prefill.usedSize = true;
            }

            if (prefill && !prefill.usedSampleType && prefill.sampleType) {
                preferredSampleType = prefill.sampleType;
                prefill.usedSampleType = true;
            }

            if (prefill && prefill.garmentType) {
                preferredGarmentType = prefill.garmentType;
                prefill.usedGarmentType = true;
            }

            $('#check_measure_style_measure_id').val(response.style_measure_id || '');
            $('#check_measure_template_name_value').val(response.template_name || '');
            $('#check_measure_template_code').val(response.template_code || '');
            $('#check_measure_order_no').val(response.order_no || '');
            setGarmentTypeOptions(
                $('#check_measure_garment_type option').map(function () { return $.trim($(this).val()); }).get(),
                preferredGarmentType
            );
            setSizeGroupOptions(response.size_headers || [], preferredSizes);
            $('#check_measure_measurement_values').val(response.measurement_values || '');
            setGarmentImagePreview(response.garment_image_url || '');
            refreshSampleStageOptions(preferredSampleType);

            renderCheckMeasurementGrid(response);
        }

        function fetchCheckMeasurementTemplates(styleNo) {
            resetCheckMeasurementDetails(true);

            if (!styleNo) {
                return;
            }

            requestGetJSON('quality/get_check_measurement_templates?style_no=' + encodeURIComponent(styleNo)).done(function (response) {
                populateCheckMeasurementTemplates(response && Array.isArray(response.templates) ? response.templates : []);
                var prefill = getUrlPrefillState();
                var selectedColor = '';
                var selectedGarmentType = '';

                if (prefill && !prefill.usedColor && prefill.color) {
                    selectedColor = prefill.color;
                    prefill.usedColor = true;
                }

                if (prefill && !prefill.usedGarmentType && prefill.garmentType) {
                    selectedGarmentType = prefill.garmentType;
                    prefill.usedGarmentType = true;
                }

                setGarmentTypeOptions(response && Array.isArray(response.garment_types) ? response.garment_types : [], selectedGarmentType);
                setCheckMeasurementColors(response && Array.isArray(response.colors) ? response.colors : [], selectedColor);
            }).fail(function () {
                populateCheckMeasurementTemplates([]);
                setGarmentTypeOptions([], '');
                setCheckMeasurementColors([], '');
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

        function fetchCheckMeasurementEditPayload(measurementCode) {
            var normalizedCode = $.trim(String(measurementCode || ''));

            if (!normalizedCode) {
                return;
            }

            resetCheckMeasurementDetails(true);

            requestGetJSON('quality/get_check_measurement_edit_payload?measurement_code=' + encodeURIComponent(normalizedCode)).done(function (response) {
                if (!(response && (response.status === true || response.status === 'true'))) {
                    alert_float('warning', response && response.message ? response.message : 'Unable to load measurement for edit');
                    return;
                }

                $('#check_measure_edit_measurement_code').val(response.measurement_code || normalizedCode);
                $('#check_measure_measurement_code').val(response.measurement_code || normalizedCode);
                $('#check_measure_style_no').val(response.style_no || '');
                setCheckMeasurementTemplateOptions(response && Array.isArray(response.templates) ? response.templates : [], response.style_measure_id || '');
                setGarmentTypeOptions(response && Array.isArray(response.garment_types) ? response.garment_types : [], response.garment_type || '');
                setCheckMeasurementColors(response && Array.isArray(response.colors) ? response.colors : [], response.color || '');
                fillCheckMeasurementDetails(response);

                if ($('#check_measure_qc_staff_id').length) {
                    $('#check_measure_qc_staff_id').val(response.qc_staff_id ? String(response.qc_staff_id) : '');
                }

                if ($('#check_measure_qam_staff_id').length) {
                    $('#check_measure_qam_staff_id').val(response.qam_staff_id ? String(response.qam_staff_id) : '');
                }

                refreshCheckMeasurementSelects();
            }).fail(function (xhr) {
                alert_float('danger', xhr.responseText || xhr.statusText || 'Unable to load edit payload');
            });
        }

        function getCheckMeasurementPostData() {
            var postData = {
                style_measure_id: $('#check_measure_style_measure_id').val(),
                sample_stage: $('#check_measure_sample_stage').val(),
                color: $('#check_measure_color').val(),
                qc_staff_id: $('#check_measure_qc_staff_id').val(),
                qam_staff_id: $('#check_measure_qam_staff_id').val(),
                edit_measurement_code: $('#check_measure_edit_measurement_code').val(),
                measurement_rows: JSON.stringify(measurementGrid ? measurementGrid.getData() : []),
                size_headers: JSON.stringify(currentSizeHeaders),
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

        $(document).on('change', '#check_measure_size_group', function () {
            applySelectedSizeVisibility();
            var selectedSizes = getSelectedSizeValues();
            if (selectedSizes.length > 0) {
                focusGridForSize(selectedSizes[0]);
            }

            // Clear stale target context before restarting voice on a new size filter.
            resetVoiceEntryState();

            // Group/size changed: keep voice running on the newly selected sizes too.
            syncVoiceEntryWithCurrentContext({
                forceRestart: true,
                restartMessage: 'Size updated. Restarting voice...'
            });
        });

        $(document).on('click', '#save_check_measurements', function () {
            if (!measurementGrid || !currentSizeHeaders.length || !$('#check_measure_style_measure_id').val()) {
                alert_float('warning', 'Please select style no and template name first');
                return;
            }

            if (voiceListening && speechRecognition) {
                speechRecognition.stop();
            }

            var $button = $(this);
            $button.prop('disabled', true);

            $.post(admin_url + 'quality/save_check_measurements', getCheckMeasurementPostData()).done(function (response) {
                if (typeof response === 'string') {
                    try {
                        response = JSON.parse(response);
                    } catch (parseError) {
                        response = { success: false, message: 'Invalid server response' };
                    }
                }

                if (typeof csrfData !== 'undefined' && response && response.csrf_hash) {
                    csrfData.hash = response.csrf_hash;
                }

                if (response && response.success) {
                    if (response.measurement_code) {
                        alert_float('success', (response.message || 'Check measurements saved successfully') + ' - ' + response.measurement_code);
                        window.location.href = admin_url + 'quality/print_check_measurement/' + encodeURIComponent(response.measurement_code);
                        return;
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

        $(document).on('click', '#check_measure_add_sample_stage', function () {
            var newStage = prompt('Enter new sample type');

            if (newStage === null) {
                return;
            }

            newStage = normalizeSampleStageValue(newStage);

            if (!newStage) {
                alert_float('warning', 'Sample type cannot be empty');
                return;
            }

            addSampleStageOption(newStage);
            alert_float('success', 'Sample type added');
        });

        (function applySampleTypePrefillOnLoad() {
            var prefill = getUrlPrefillState();
            if (prefill && prefill.sampleType && !prefill.usedSampleType) {
                refreshSampleStageOptions(prefill.sampleType);
                return;
            }

            refreshSampleStageOptions('');
        })();
        refreshCheckMeasurementSelects();
        resetCheckMeasurementDetails(true);
        (function applyUrlPrefillOnLoad() {
            var prefill = getUrlPrefillState();

            if (prefill && prefill.editCode && !prefill.usedEditCode) {
                prefill.usedEditCode = true;
                fetchCheckMeasurementEditPayload(prefill.editCode);
                return;
            }

            if (!prefill || !prefill.styleNo || prefill.usedStyle) {
                return;
            }

            $('#check_measure_style_no').val(prefill.styleNo);
            refreshCheckMeasurementSelects();
            prefill.usedStyle = true;
            $('#check_measure_style_no').trigger('change');
        })();
        initVoiceRecognition();
        attachVoiceAutoStartGestureFallback();
    });
</script>


    
