$(document).ready(function () {
   
   cargarDatos();
})

function cargarDatos() {
    let container = document.getElementById('contenedor');
    $.ajax({
        url: 'controllers/rep_actu_datos_user.php',
        type: 'GET',
        dataType: 'json',

        success: function(response){
           if(response.success) {
            
                container.style.display = 'none';
                tabla(response.data);
            } else {
                container.style.display = 'none';
                data = [];
                tabla(response.data);
            }

          },
        error: function(jqXHR, textStatus, errorThrown) { 
        console.error("Error en la petición:", textStatus);
    }
})}


function tabla(datos) {
    if ($.fn.DataTable.isDataTable('#TableDatos')) {
        $('#TableDatos').DataTable().destroy();
    }

    $('#TableDatos tbody').empty();

    if (datos && datos.length > 0) {
    $('#totalRegistro').html(
        `<strong>Total registros:</strong> ${datos.length}`
    );
} else {
    $('#totalRegistro').html('');
}

    $('#TableDatos').DataTable({
        data: datos,

        columns: [
            {
                data: "first_name",
                title: "NOMBRES"
            },
            {
                data: "last_name",
                title: "APELLIDOS"
            },
            {
                data: "identification",
                title: "IDENTIFICACIÓN"
            },
            {
                data: "region",
                title: "PAÍS"
            },
            {
                data: "dealer",
                title: "EMPRESA"
            },
            {
                data: "headquarter",
                title: "SEDE"
            },
            {
                data: "fechacreacion",
                title: "FECHA DE ACEPTACIÓN",
                render: function(data) {

                    if (!data) return '';

                    let fecha = new Date(data.replace(' ', 'T'));

                    return fecha.toLocaleDateString('es-CO') +
                        ' ' +
                        fecha.toLocaleTimeString('es-CO', {
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                }
            },
            {
                data: null,
                title: "OPCIONES",
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    return `
                        <button class="btn btn-success fa fa-times btnEliminar" style="border-radius:5px;" title="Eliminar registro"
                            data-user="${row.usuarioid}"
                            data-banner="${row.bannerid}">
                            <i class="fa fa-trash">Eliminar</i>
                        </button>
                    `;
                }
            }
        ],

        pageLength: 10,

        lengthMenu: [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, "Todos"]
        ],

        dom:
        "<'row'<'col-sm-12 d-flex justify-content-end'Bf>>" +
        "<'row'<'col-sm-12'tr>>" +
        "<'row'<'col-sm-5'i><'col-sm-7'p>>",

        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="fa fa-file-excel-o"></i> Exportar Excel',
                title: 'Reporte_Aceptacion_Banner',
                className: 'btn btn-success'
            }
        ],

        order: [[0, 'desc']],

        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/es-ES.json'
        }
    });
}
$(document).on('click', '.btnEliminar', function() {

    let id_user = $(this).data('user');
    let id_banner = $(this).data('banner');

    if (!confirm('¿Desea eliminar este registro?')) {
        return;
    }

    $.ajax({
        url: 'controllers/rep_actu_datos_user.php',
        type: 'POST',
        dataType: 'json',
        data: {
            usuarioid: id_user,
            bannerid: id_banner
        },
        success: function(response) {

            if (response.success) {
                alert('Registro eliminado correctamente');
                setTimeout(cargarDatos, 500);
                
            } else {
                alert(response.message);
            }

        },
        error: function() {
            alert('Error al eliminar el registro');
        }
    });

});