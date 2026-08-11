$(document).ready(function() {
    $("#cargos").select2({
        placeholder: "Seleccione una trayectoria",
        allowClear: true
    });
    $("#level").select2({
        placeholder: "Seleccione un nivel",
        allowClear: true
    });

    document.getElementById('Consultar').addEventListener('click',(event)=>{
        event.preventDefault()
        let cargos = document.getElementById('cargos').value;
        let nivel = document.getElementById('level').value;
        listar(cargos,nivel);
    })
   
});
function listar(cargos, nivel) {
    $.ajax({
        type: "POST",
        url: "controllers/administrador_general.php",
        data: { 
            opcn: "listar",
            cargos: cargos,
            nivel: nivel 
        },
        dataType: "json",
        success: function(response) {
            pintartabla(response)
        },
        error: function(xhr, status, error) {
            console.error('Error al obtener los datos:', error);
            alert('Ocurrió un error al cargar los datos. Por favor, inténtelo de nuevo más tarde.');
        }
    });

    function pintartabla(datos){
        let count = datos.length;
        let cant_registro = document.getElementById('totalRegistro');
        cant_registro.textContent = `Total de registros: ${count}`;
        
        // Transformar los datos para la tabla
        const transformedData = datos.map(item => {
            let asignacion = "NO";
            let botonRojo = "NO";
            let calificado = "NO";
            let cerrado = "NO";
            let videoCargado = "NO";
            let actividades = item.actividades == 'NO' ? `<a href="ac_modulo.php?opcn=editar&id=${item.module_id}">NO</a>` : item.actividades;
    
            // Si existe schedule_id
            if (item.schedule_id != null) {
                // Si no existe asignación
                if (item.asignacion != 1) {
                    asignacion = `<a href="op_asignaciones.php?schedule_id=${item.schedule_id}">NO</a>`;
                    calificado = "NO";
                    cerrado = "NO";
                    videoCargado = "NO";
                } else {
                    // Si hay asignación, mostrar enlaces para cada campo correspondiente
                    asignacion = "SI";
                    botonRojo = item.finalizado == 1 ? "SI" : `<a href="op_asignaciones.php?schedule_id=${item.schedule_id}">NO</a>`;
                    calificado = item.calificado == 1 ? "SI" : ((item.urlCalificado == 'SI') ? `<a href="calificaciones.php?schedule_id=${item.schedule_id}&fecha_inicial=${item.start_date}&fecha_final=${item.end_date}  &typeC=${item.type}">NO</a>` : `<a href="calificacionActividadScheduleId.php?schedule_id=${item.schedule_id}&curso=${item.course}">NO</a>`);
                    cerrado = item.calificacion_curso == 2 ? "SI" : ((item.urlCalificado == 'SI') ? `<a href="calificaciones.php?schedule_id=${item.schedule_id}&fecha_inicial=${item.start_date}&fecha_final=${item.end_date}  &typeC=${item.type}">NO</a>` : `<a href="calificacionActividadScheduleId.php?schedule_id=${item.schedule_id}&curso=${item.course}">NO</a>`);
                    videoCargado = item.videoCargado == 1 ? "SI" : `<a href="asignar_videos.php">NO</a>`;
                    if (item.calificado == 1) {
                        actividades = item.actividades;                   
                    } 
                }
            } else {
                // Si no existe schedule_id, asignar todos los campos a "NO" sin links
                asignacion = "NO";
                botonRojo = "NO";
                calificado = "NO";
                cerrado = "NO";
                videoCargado = "NO";
            }
    
            return {
                session: item.schedule_id == null ? `<a href="op_programacion.php?opcn=nuevo&courseId=${item.course_id}&course=${item.course}">NO</a>` : item.schedule_id,
                tipo: item.type,
                courseName: item.course,
                actividades: actividades, // Actividades
                asignacion: asignacion, // Asignación
                botonRojo: botonRojo, // Botón rojo (estado)
                calificado: calificado, // Calificado
                cerrado: cerrado, // Cerrado
                videoCargado: videoCargado, // Video cargado
                certificado: item.certificado == 1 ? "SI" : "NO", // Certificado
            };
        });
    
        // Limpiar la tabla existente si ya fue inicializada
        if ($.fn.dataTable.isDataTable('#TableCurso')) {
            let table = $('#TableCurso').DataTable();
            table.clear();  // Limpia los datos existentes
            table.rows.add(transformedData);  // Agrega los nuevos datos
            table.draw();  // Redibuja la tabla
        } else {
            let table = $('#TableCurso').DataTable({
                data: transformedData,
                orderCellsTop: true,
                fixedHeader: true,
                columns: [
                    { data: 'courseName', title: 'NOMBRE DEL CURSO' },
                    { data: 'tipo', title: 'TIPO' },
                    { data: 'session', title: 'PROGRAMACIÓN' },
                    { data: 'actividades', title: 'ACTIVIDADES' },
                    { data: 'asignacion', title: 'ASIGNACIÓN' },
                    { data: 'botonRojo', title: 'BOTÓN ROJO' },
                    { data: 'calificado', title: 'CALIFICADO' },
                    { data: 'cerrado', title: 'CERRADO' },
                    { data: 'videoCargado', title: 'VIDEO CARGADO' },
                    { data: 'certificado', title: 'CERTIFICADO' },
                ],
                pageLength: 10,
                lengthChange: false,
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json"
                },
                drawCallback: function(settings) {
                    // Verifica si el encabezado ya fue clonado antes de hacerlo
                    if ($('#TableCurso thead tr').length <= 1) {
                        // Creamos una fila en el head de la tabla y lo clonamos para cada columna
                        $('#TableCurso thead tr').clone(true).appendTo('#TableCurso thead');
                           // Configuración de los filtros de búsqueda en las cabeceras
                        $('#TableCurso thead tr:eq(1) th').each(function (i) {
                            let title = $(this).text();
                            $(this).html('<input type="text" id="searchinput" placeholder="' + title + '" />');
                            
                            // Cambiar el color de fondo a gris en la segunda fila (de los inputs)
                            $(this).css({
                                'background-color': '#a0a2a4',
                                'padding': '5px'
                            });
                
                            // Configurar la búsqueda en los inputs
                            $('input', this).on('keyup change', function () {
                                if (table.column(i).search() !== this.value) {
                                    table
                                        .column(i)
                                        .search(this.value)
                                        .draw();
                                }
                            });
                        });
                    }
                }
            });
        }
    }
    
    
    
}
