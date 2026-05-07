<script>
    function control_point_modal(id) {
        $('#control_point_modal').modal('show');
    }

    function appendQualityValueRow(value = '') {
        var html = `
            <div class="quality-value-row mtop10">
                <div class="input-group">
                    <input type="text" name="quality_value[]" class="form-control quality-value-input" placeholder="<?php echo _l('Enter Garment'); ?>" value="${value}">
                    <span class="input-group-btn">
                        <button type="button" class="btn btn-danger remove_quality_value">
                            <i class="fa fa-trash"></i>
                        </button>
                    </span>
                </div>
            </div>
        `;
        $('#quality_value_inputs').append(html);
    }

    $(document).ready(function () {
        var template_table = $('table.table-template_table');
        initDataTable(template_table, admin_url + 'quality/template_table', [0, 2], [0, 2], {}, [1, 'desc']);

        $('#control_point_modal').on('shown.bs.modal', function () {
            if ($('.selectpicker').length) {
                $('.selectpicker').selectpicker('refresh');
            }
        });

        // Manual add button
        $(document).on('click', '#add_quality_value', function () {
            appendQualityValueRow('');
        });

        // Remove row
        $(document).on('click', '.remove_quality_value', function () {
            $(this).closest('.quality-value-row').remove();
        });

        // Excel paste support
        $(document).on('paste', '.quality-value-input', function (e) {
            var clipboardData = e.originalEvent.clipboardData || window.clipboardData;
            var pastedData = clipboardData.getData('text');

            if (!pastedData) {
                return;
            }

            // Excel multi-row paste detect
            if (pastedData.indexOf('\n') !== -1 || pastedData.indexOf('\r') !== -1 || pastedData.indexOf('\t') !== -1) {
                e.preventDefault();

                var rows = pastedData.split(/\r?\n/);
                var cleanedRows = [];

                $.each(rows, function(index, row) {
                    row = $.trim(row);

                    if (row !== '') {
                        // if Excel row contains tabs, take first column only
                        var cols = row.split('\t');
                        cleanedRows.push($.trim(cols[0]));
                    }
                });

                if (cleanedRows.length === 0) {
                    return;
                }

                var currentInput = $(this);

                // first pasted value goes into current input
                currentInput.val(cleanedRows[0]);

                // remaining values append as new rows
                for (var i = 1; i < cleanedRows.length; i++) {
                    appendQualityValueRow(cleanedRows[i]);
                }
            }
        });

        // Reset modal when closed
        $('#control_point_modal').on('hidden.bs.modal', function () {
            $('#quality_name').val('');
            $('#size_group').val('');
            $('#garment_image').val('');
            $('#quality_value_inputs').html(`
                <div class="quality-value-row mtop10">
                    <div class="input-group">
                        <input type="text" name="quality_value[]" class="form-control quality-value-input" placeholder="<?php echo _l('Enter Garment'); ?>">
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-success" id="add_quality_value">
                                <i class="fa fa-plus"></i>
                            </button>
                        </span>
                    </div>
                </div>
            `);

            if ($('.selectpicker').length) {
                $('.selectpicker').selectpicker('refresh');
            }
        });
    });
</script>
