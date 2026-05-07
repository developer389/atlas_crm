<script>
    $(document).ready(function () {
        var gridData = Array.isArray(window.measurementGridData) ? window.measurementGridData : [];
        var sizeHeaders = Array.isArray(window.measurementSizeHeaders) ? window.measurementSizeHeaders : [];
        var canEdit = window.measurementCanEdit === true || window.measurementCanEdit === 'true';
        var isGridReadOnly = window.measurementGridReadOnly === true || window.measurementGridReadOnly === 'true';
        var columns = [{
            type: 'text',
            readOnly: true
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
            contextMenu: canEdit && !isGridReadOnly,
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
            allowInsertRow: false,
            allowRemoveRow: false,
            copyPaste: true,
            readOnly: isGridReadOnly || !canEdit
        });

        $('.save_measurement_grid').on('click', function () {
            $('input[name="measurement_values"]').val(JSON.stringify(measurementGrid.getData()));
            $('#measurement_form').submit();
        });
    });
</script>
