$(document).ready(function() {
    listar();
});
function listar() {
    $.ajax({
        type: "POST",
        url: "controllers/cursos_prof_estados.php",
        data: { opcn: "listar" },
        dataType: "json",
        success: function(response) {
            let count = response.length;
            let cant_registro = document.getElementById('totalRegistro');
            cant_registro.textContent = `Total de registros: ${count}`;
            
            const transformedData = response.map(item => ({
                session: item.schedule_id,
                courseName: item.course,
                fechacreacion: item.date_creation,
                courseType: item.type,
                status: item.estado,
                courseId: item.course_id,
                color: item.color
            }));

            // Limpiar la tabla existente si ya fue inicializada
            if ($.fn.dataTable.isDataTable('#TableCurso')) {
                $('#TableCurso').DataTable().clear().rows.add(transformedData).draw();
            } else {
                $('#TableCurso').DataTable({
                    data: transformedData,
                    columns: [
                        { data: 'session', title: 'SESIÓN' },
                        { data: 'courseName', title: 'NOMBRE DEL CURSO' },
                        { data: 'fechacreacion', title: 'FECHA CREACIÓN' },
                        { data: 'courseType', title: 'TIPO' },
                        {
                            data: null,
                            title: 'ESTADO',
                            render: function(data, type, row) {
                                return `<span style="background-color: ${row.color}; color: #fff; padding: 4px 8px; border-radius: 4px;">${row.status}</span>`;
                            }
                        },
                        {
                            data: null,
                            title: 'ENTRAR',
                            render: function(data, type, row) {
                                // Controlar el estado para determinar el comportamiento del botón
                                switch (row.status) {
                                    case 'En proceso':
                                        return `<button class="btn btn-primary btn-xs btn-mini" onclick="location.href='calificacionActividadScheduleId.php?schedule_id=${row.session}&curso=${encodeURIComponent(row.courseName)}'" style="color:#fff !important; border-radius:5px!important;">Entrar</button>`;
                                   
                                    case 'Cerrado':
                                        return `<button class="btn btn-secondary btn-xs btn-mini" onclick="mostrarAlerta('${row.courseName}','${row.status}')">Cerrado</button>`;
                                    case 'Asignado':
                                            return `<button class="btn btn-secondary btn-xs btn-mini" onclick="mostrarAlerta('${row.courseName}','${row.status}')">Asignado</button>`;
                                    case 'Vencido':
                                        return `<button class="btn btn-primary btn-xs btn-mini" onclick="location.href='calificacionActividadScheduleId.php?schedule_id=${row.session}&curso=${encodeURIComponent(row.courseName)}'" style="color:#fff !important; border-radius:5px!important;">Entrar</button>`;
                                    
                                        default:
                                        return ''; // En caso de que haya un estado no esperado
                                }
                            }
                        }
                    ],
                    pageLength: 10,
                    lengthChange: false,
                    language: {
                        url: "//cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json"
                    }
                });
            }
        },
        error: function(xhr, status, error) {
            console.error('Error al obtener los datos:', error);
            alert('Ocurrió un error al cargar los datos. Por favor, inténtelo de nuevo más tarde.');
        }
    });
}


    function mostrarAlerta(curso,estado) {
        if(estado ==="Cerrado"){ 
          Swal.fire({
                title: `El curso ${curso} ya está cerrado.`,
                icon: 'info',
                confirmButtonColor: '#9b9b9b'
            }); 
           
        }
        if(estado ==="Asignado"){{
            Swal.fire({
                title: `El curso ${curso} aun no ha comenzado.`,
                icon: 'info',
                confirmButtonColor: '#9b9b9b'
            });  
            
        }}}
