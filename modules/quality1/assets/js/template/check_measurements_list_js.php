<script>
    $(document).ready(function () {
        var checkMeasurementsTable = $('table.table-check_measurements_table');

        initDataTable(checkMeasurementsTable, admin_url + 'quality/check_measurements_table', [0, 7], [0, 7], {}, [1, 'desc']);
    });
</script>
