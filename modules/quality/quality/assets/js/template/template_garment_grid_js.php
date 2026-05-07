<script>
    $(document).ready(function () {
        var gridData = Array.isArray(window.templateGarmentGridData) ? window.templateGarmentGridData : [];
        var canEdit = window.templateGarmentCanEdit === true || window.templateGarmentCanEdit === 'true';
        var hotElement = document.querySelector('#template_garment_grid');

        if (!hotElement || typeof Handsontable === 'undefined') {
            return;
        }

        var templateGarmentGrid = new Handsontable(hotElement, {
            data: gridData,
            columns: [{
                type: 'text',
                readOnly: !canEdit
            }],
            colHeaders: ['Garment'],
            contextMenu: canEdit,
            manualRowMove: canEdit,
            stretchH: 'all',
            autoWrapRow: true,
            rowHeaders: true,
            licenseKey: 'non-commercial-and-evaluation',
            width: '100%',
            height: 460,
            minSpareRows: canEdit ? 1 : 0,
            allowInsertColumn: false,
            allowRemoveColumn: false,
            copyPaste: true,
            readOnly: !canEdit
        });

        if (!canEdit) {
            return;
        }

        $('#template_edit_form').on('submit', function () {
            $('input[name="quality_value_grid"]').val(JSON.stringify(templateGarmentGrid.getData()));
        });
    });
</script>
