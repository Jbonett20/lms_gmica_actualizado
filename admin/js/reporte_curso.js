$(document).ready(function () {
    $('#course_id').select2({
        placeholder: 'Escoge un curso',
        allowClear: true,
        width: '100%'
    });
    $('#pais_id').select2({
        placeholder: 'Escoge un país',
        allowClear: true,
        width: '100%'
    });
    $('#estado').select2({

    });


    $('#btnBuscar').on('click', function (e) {
        e.preventDefault();

        let course_id = $('#course_id').val();
        let pais_id = $('#pais_id').val();
        let estado = $('#estado').val();


        // Validación de curso
        if (!course_id || course_id === '0') {
            alert('Por favor, seleccione un curso');
            return false;
        }

        // Validación de país
        if (!pais_id || pais_id === '0') {
            alert('Por favor, seleccione un país');
            return false;
        }


        let datos = {
            opcn: 'getAll',
            course_id: course_id,
            pais_id: pais_id,
            estado: estado
        };

        // Mostrar el contenedor de carga
        $('#contenedor').css('display', 'block');

        $.ajax({
            url: 'controllers/reporte_curso.php',
            type: 'POST',
            data: datos,
            dataType: 'json',
            success: function (response) {
                pintartabla(response);
            },
            error: function (xhr, status, error) {
                console.error('Error al obtener los datos:', error);
                alert('Ocurrió un error al cargar los datos. Por favor, inténtelo de nuevo más tarde.');
            }
        });
    });

});

function validar() {
    let course_id = $('#course_id').val();
    let pais_id = $('#pais_id').val();
    if (!course_id || course_id == '0') {
        alert('Por favor, seleccione un curso');
        return false;
    }
    if (!pais_id || pais_id == '0') {
        alert('Por favor, seleccione un país');
        return false;
    }

    return true;
}

function pintartabla(datos) {
    let count = datos.length;
    $('#totalRegistro').text(`Total de registros: ${count}`);
    $('#contenedor').hide();

    const transformedData = datos.map(r => {
        return {
            curso: $('#course_id option:selected').text(),
            alumno: r.nombre,
            identificacion: r.identification,
            email: r.email,
            pais: r.pais,
            empresa: r.empresa,
            sede: r.sede,
            trayectoria: r.trayectoria,
            trayectoriaumno: r.cargos,
            estado: (r.estado_asignacion === 'SIN ASIGNAR' || r.estado_asignacion === 'HOMOLOGADO')
            ? r.estado_asignacion
            : r.sesiones
        };
    });

    if ($.fn.dataTable.isDataTable('#TableCurso')) {
        let table = $('#TableCurso').DataTable();
        table.clear();
        table.rows.add(transformedData);
        table.draw();
    } else {
        $('#TableCurso').DataTable({
            data: transformedData,
            orderCellsTop: true,
            fixedHeader: true,
            columns: [
                { data: 'curso', title: 'CURSO' },
                { data: 'trayectoria', title: 'TRAYECTORIA CURSO' },
                { data: 'alumno', title: 'ALUMNO' },
                { data: 'trayectoriaumno', title: 'TRAYECTORIA ALUMNO' },
                { data: 'identificacion', title: 'IDENTIFICACION' },
                { data: 'email', title: 'EMAIL' },
                { data: 'pais', title: 'PAIS' },
                { data: 'empresa', title: 'EMPRESA' },
                { data: 'sede', title: 'SEDE' },
                { data: 'estado', title: 'ESTADO' }
            ],
            pageLength: 10,
            lengthChange: false,
            language: {
                url: "//cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json"
            }
        });
    }
}

