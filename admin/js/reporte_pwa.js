$(document).ready(function(){
    // Datepickers
    $('#start_date1').bdatepicker({
        format: "yyyy-mm-dd"
    });
    $('#end_date1').bdatepicker({
        format: "yyyy-mm-dd"
    });

    // Select2 para los filtros
    $('#pais_id').select2({
        placeholder: 'Todos los países',
        allowClear: true,
        width: '100%'
    });
    $('#empresa_id').select2({
        placeholder: 'Todas las empresas',
        allowClear: true,
        width: '100%'
    });
    $('#trayectoria_id').select2({
        placeholder: 'Todas las trayectorias',
        allowClear: true,
        width: '100%'
    });

    // Botones - establecen el valor de opcn antes de enviar
    $('#consultar_btn').click(function () {
        $('#opcn').val('getEncuestas');
    });
    $('#descargar_btn').click(function () {
        $('#opcn').val('descargar');
    });

    // DataTable
    $('#miTabla1').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "pageLength": 10
    });
});

function validar() {
    return true;
}
 
