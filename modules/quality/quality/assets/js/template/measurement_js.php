<script>
    $(document).ready(function () {
        var gridData = Array.isArray(window.measurementGridData) ? window.measurementGridData : [];
        var sizeHeaders = Array.isArray(window.measurementSizeHeaders) ? window.measurementSizeHeaders : [];
        var canEdit = window.measurementCanEdit === true || window.measurementCanEdit === 'true';
        var isGridReadOnly = window.measurementGridReadOnly === true || window.measurementGridReadOnly === 'true';
        var canModifyGrid = canEdit && !isGridReadOnly;
        var columns = [{
            type: 'text',
            readOnly: !canModifyGrid
        }];
        var colHeaders = ['Garment'];

        for (var i = 0; i < sizeHeaders.length; i++) {
            columns.push({
                type: 'text',
                readOnly: isGridReadOnly || !canEdit
            });
            colHeaders.push(sizeHeaders[i]);
        }

        var hotElement = document.querySelector('#measurement_grid');

        if (!hotElement) {
            return;
        }

        var measurementGrid = new Handsontable(hotElement, {
            data: gridData,
            columns: columns,
            colHeaders: colHeaders,
            contextMenu: canModifyGrid,
            manualRowMove: false,
            manualColumnMove: true,
            stretchH: 'all',
            autoWrapRow: true,
            rowHeaders: true,
            dropdownMenu: true,
            filters: true,
            licenseKey: 'non-commercial-and-evaluation',
            width: '100%',
            height: 560,
            fixedColumnsLeft: 1,
            allowInsertRow: canModifyGrid,
            allowRemoveRow: canModifyGrid,
            minSpareRows: canModifyGrid ? 1 : 0,
            copyPaste: true,
            readOnly: !canModifyGrid
        });

        $('.save_measurement_grid').on('click', function () {
            $('input[name="measurement_values"]').val(JSON.stringify(measurementGrid.getData()));
            $('#measurement_form').submit();
        });

        $('#measurement_garment_image').on('change', function (event) {
            var file = event.target.files && event.target.files[0] ? event.target.files[0] : null;

            if (!file) {
                return;
            }

            if (typeof FileReader === 'undefined') {
                return;
            }

            var reader = new FileReader();
            reader.onload = function (loadEvent) {
                var previewUrl = loadEvent && loadEvent.target ? loadEvent.target.result : '';

                if (!previewUrl) {
                    return;
                }

                $('#measurement_garment_image_preview').attr('src', previewUrl);
                $('#measurement_garment_image_wrap').removeClass('hide');
                $('#measurement_garment_image_empty').addClass('hide');
            };

            reader.readAsDataURL(file);
        });
    });
</script>
