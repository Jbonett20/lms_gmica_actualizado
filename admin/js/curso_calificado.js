
$(document).ready(function() {
    $('#estadoCurso').select2({
        width: '50%',
        placeholder: "Estado del Curso"
    });

    $('#schedule_id').select2({
        width: '100%'
    });

    $('#estadoCurso').on('change', function() {
        const selectedValue = this.value;
        
        

        if (selectedValue === 'calificado') {
            listar();
        } else if (selectedValue === 'sinCalificar') {
            resetScheduleSelect();
            let tablActividadCalificada = document.getElementById('tablaActividadCalificado');
            tablActividadCalificada.style.display = 'none'; 
            let tablActividad = document.getElementById('ResultadosSesiones');
            tablActividad.style.display = 'none'; 
            listarcursoSinCalificar();
        } else if (selectedValue === 'sinTerminar') {
            resetScheduleSelect();
            let tablActividadCalificada = document.getElementById('tablaActividadCalificado');
            tablActividadCalificada.style.display = 'none';
            let tablActividad = document.getElementById('ResultadosSesiones');
            tablActividad.style.display = 'none';  
            listarcursoSinTerminar();
        }
    });
});

function resetScheduleSelect() {
    const select = document.getElementById('schedule_id');
    select.innerHTML = '<option value="" selected>Seleccione una opción</option>';
    $('#schedule_id').select2();
}

function listar() {
    $.ajax({
        type: "POST",
        url: "controllers/curso_calificado.php",
        data: { opcn: "listar" },
        dataType: "json",
        success: function(response) {
            let tablActividad = document.getElementById('ResultadosSesiones');
            tablActividad.style.display = 'none'; 
            let tablActividadCalificada = document.getElementById('tablaActividadCalificado');
            tablActividadCalificada.style.display = 'block'; 
            
            // Filtrar los cursos que están en estado "Calificado"
            const filteredData = response.filter(item => item.estado === 'Calificado');
            
            let count = filteredData.length;
            let cant_registro = document.getElementById('totalRegistro');
            cant_registro.textContent = `Total de registros: ${count}`;
            
            const transformedData = filteredData.map(item => ({
                session: item.schedule_id,
                courseName: item.course,
                courseType: item.type,
                status: item.estado,
                courseId: item.course_id,
                color: item.color
            }));
            
            // Destruir la instancia existente de DataTable si existe
            if ($.fn.DataTable.isDataTable('#TableCurso')) {
                $('#TableCurso').DataTable().clear().destroy();
            }

            // Inicializar DataTable con los datos transformados
            $('#TableCurso').DataTable({
                data: transformedData,
                columns: [
                    { data: 'session', title: 'SESIÓN' },
                    { data: 'courseName', title: 'NOMBRE DEL CURSO' },
                    { data: 'courseType', title: 'TIPO' },
                    {
                        data: null,
                        title: 'ESTADO',
                        render: function(data, type, row) {
                            return `<span style="background-color: ${row.color}; color: #fff; padding: 4px 8px; border-radius: 4px;">${row.status}</span>`;
                        }
                    }
                ],
                pageLength: 10,
                lengthChange: false,
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json"
                }
            });
        },
        error: function(xhr, status, error) {
            console.error('Error al obtener los datos:', error);
        }
    });
}

function listarcursoSinCalificar() {
    const selectactsinCali = document.getElementById('schedule_id');
            
    // Limpia el contenido del select
    selectactsinCali.innerHTML = '';
    $.ajax({
        type: "POST",
        url: "controllers/curso_sincalificar.php",
        data: { opcn: "cursoSinCalificar" },
        dataType: "json",
        success: function(response) {
            console.log(response);

            // Recorre la respuesta y agrega las opciones al select
            response.forEach(function(value) {
                const option = document.createElement('option');
                option.value = value.schedule_id;
                option.text = 'Sesión: ' + value.schedule_id + ' - Módulo: ' + value.module + ' - Curso: ' + value.course;
                selectactsinCali.appendChild(option);
            });

            // Actualizar Select2 después de modificar las opciones
            $('#schedule_id').select2();
        },
        error: function(xhr, status, error) {
            console.error('Error al obtener los datos:', error);
        }
    });
}

function listarcursoSinTerminar() {
    const selectactsinCali = document.getElementById('schedule_id');
            
    // Limpia el contenido del select
    selectactsinCali.innerHTML = '';
    $.ajax({
        type: "POST",
        url: "controllers/curso_sincalificar.php",
        data: { opcn: "cursoSinTerminar" },
        dataType: "json",
        success: function(response) {
            console.log(response);

            // Recorre la respuesta y agrega las opciones al select
            response.forEach(function(value) {
                const option = document.createElement('option');
                option.value = value.schedule_id;
                option.text = 'Sesión: ' + value.schedule_id + ' - Módulo: ' + value.module + ' - Curso: ' + value.course;
                selectactsinCali.appendChild(option);
            });

            // Actualizar Select2 después de modificar las opciones
            $('#schedule_id').select2();
        },
        error: function(xhr, status, error) {
            console.error('Error al obtener los datos:', error);
        }
    });
}

