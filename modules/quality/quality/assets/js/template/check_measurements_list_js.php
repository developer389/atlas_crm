<script>
    $(document).ready(function () {
        var checkMeasurementsTable = $('table.table-check_measurements_table');

        initDataTable(checkMeasurementsTable, admin_url + 'quality/check_measurements_table', [0, 8], [0, 8], {}, [1, 'desc']);
    });
</script>
