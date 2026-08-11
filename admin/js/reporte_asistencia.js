$(document).ready(function () {
    $('#course_id, #pais_id,#mes_inicio,#mes_final').select2();
    $('#datatime_curso').select2();
// Buscar cursos por pais
 $('#pais_id').on('change', (e) => {
    let pais_id = e.target.value;
    let course_id = $('#course_id');
    let years = $('#datatime_curso');
    let mes_inicial=$('#mes_inicio');
    let mes_final=$('#mes_final');

    //select de año
     years.empty(); 
     years.append('<option value="">Seleccione el año</option>');
     years.prop('disabled', true);
     years.val('').trigger('change'); 
    //select de mes inicial 
     mes_inicial.prop('disabled', true);
     mes_inicial.val('').trigger('change')
 
     //select mes final
     mes_final.prop('disabled', true);
     mes_final.val('').trigger('change');
       
  
    if (pais_id === '') {
        course_id.empty(); 
        course_id.append('<option value="">Seleccione un país primero</option>');
        course_id.prop('disabled', true);
        course_id.val('').trigger('change'); 
        return;
    }

    //select de curso
    course_id.prop('disabled', false);
    course_id.empty();
    course_id.append('<option value="">Cargando cursos...</option>');
    course_id.val('').trigger('change'); 

    let datos = {
        opcn: 'getCursos',
        pais_id
    };

    $.ajax({
        type: "POST",
        url: "controllers/reporte_asistencia.php",
        data: datos,
        dataType: "json",
        success: function (response) {
            course_id.empty(); 
            if (response.success === true) {
                let { data } = response;
                course_id.append('<option value="">Selecciona el curso</option>');
                data.forEach(element => {
                    course_id.append(
                        `<option value="${element.course_id}">${element.course}</option>`
                    );
                });
            } else {
                course_id.append('<option value="">No se encontraron cursos</option>');
            }
            course_id.val('').trigger('change'); 
        },
        error: function () {
            course_id.empty();
            course_id.append('<option value="">Error al cargar cursos</option>');
            course_id.val('').trigger('change'); 
        }
    });
});
// Fin de buscar cursos por pais

// Buscar años por curso
 $('#course_id').on('change', (e) => {
    let course_id = e.target.value;
    let paisId = $('#pais_id').val();
    let years = $('#datatime_curso');
    let mes_inicial=$('#mes_inicio');
    let mes_final=$('#mes_final');


    if (course_id === '') {
     years.empty(); 
     years.append('<option value="">Seleccione el año</option>');
     years.prop('disabled', true);
     years.val('').trigger('change');
        return;
    }

    //select de mes inicial 
     mes_inicial.prop('disabled', true);
     mes_inicial.val('').trigger('change')
 
     //select mes final
     mes_final.prop('disabled', true);
     mes_final.val('').trigger('change');
       
     years.prop('disabled', false);
     years.empty(); 
     years.append('<option value="">Cargando años...</option>');
     years.val('').trigger('change');
     let datos = {
        opcn: 'getYears',
        paisId,
        course_id
     };

    $.ajax({
        type: "POST",
        url: "controllers/reporte_asistencia.php",
        data: datos,
        dataType: "json",
        success: function (response) {
               years.empty(); 
            if (response.success === true) {
                console.log(response, 'años')
                let { data } = response;
                 years.append('<option value="">Selecciona el año</option>');
                data.forEach(element => {
                    years.append(
                        `<option value="${element.anio_inicio}">${element.anio_inicio}</option>`
                    );
                });
                
            } else {
                years.append('<option value="">No se encontraron años</option>');
            }
            years.val('').trigger('change'); 
        },
        error: function () {
            years.empty();
            years.append('<option value="">Error al cargar los años</option>');
            years.val('').trigger('change'); 
        }
    });
});
// Fin de buscar años por cursos

//activar el select de meses
$('#datatime_curso').on('change', (e) => {
     let years = $('#datatime_curso');
     let mes_inicial=$('#mes_inicio');
     let mes_final=$('#mes_final');
     if(!years){
         //select de mes inicial 
     mes_inicial.prop('disabled', true);
     mes_inicial.val('').trigger('change')
 
     //select mes final
     mes_final.prop('disabled', true);
     mes_final.val('').trigger('change');
     return;

     }
       //select de mes inicial 
     mes_inicial.prop('disabled', false);
     mes_inicial.val('').trigger('change')
 
     //select mes final
     mes_final.prop('disabled', false);
     mes_final.val('').trigger('change');
})


    $('#btnBuscar').on('click', function (e) {
        e.preventDefault();
         let paisId   = $('#pais_id').val().trim();
         let cursoId    = $('#course_id').val().trim();
         let year = $('#datatime_curso').val().trim();
         let mes_inicial   = $('#mes_inicio').val().trim();
         let mes_final   = $('#mes_final').val().trim();
         
   
        if (!paisId || !cursoId || !year ||!mes_inicial  ||!mes_final) {
            alert('Por favor selecciona una opción valida en todos los campos.');
            return;
        }
        let datos = {
            opcn: 'getAsistencia',
            cursoId,
            paisId,
            year,
            mes_inicial,
            mes_final

        };
        // Mostrar el contenedor de carga
        $('#contenedor').css('display', 'block');
        $.ajax({
            url: 'controllers/reporte_asistencia.php',
            type: 'POST',
            data: datos,
            dataType: 'json',
            success: function (response) {
                pintartabla(response)
            },
            error: function (xhr, status, error) {
                console.error('Error al obtener los datos:', error);
                alert('Ocurrió un error al cargar los datos. Por favor, inténtelo de nuevo más tarde.');
            }

        })
    });
});


function pintartabla(datos) {
    let count = datos.length;
    let cant_registro = document.getElementById('totalRegistro');
    cant_registro.textContent = `Total de registros: ${count}`;
    $('#contenedor').css('display', 'none');
    const transformedData = datos.map(r => {
        return {
            sesion: r.schedule_id,
            curso: r.course,
            ubicacion: r.pais + " - " + r.area,
            alumno: r.first_name + " " + r.last_name,
            puntaje: r.score,
            invitacion: (r.status_id == 1 ? 'Invitado' : r.status_id == 2 ? 'Asistió' : 'No asistió'),
            diagnostico: r.evaluacionDiagnostico,
            evaluacion: r.evaluacionFinal,
            observacion:r.observacion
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
                { data: 'sesion', title: 'SESIÓN' },
                { data: 'curso', title: 'CURSO' },
                { data: 'ubicacion', title: 'UBICACIÓN ALUMNO' },
                { data: 'alumno', title: 'ALUMNO' },
                { data: 'puntaje', title: 'PUNTAJE' },
                { data: 'invitacion', title: 'INVITACIÓN' },
                { data: 'diagnostico', title: 'DIAGNÓSTICO' },
                { data: 'evaluacion', title: 'EVALUACIÓN' },
                { data: 'observacion', title: 'OBSERVACIÓN' }  
            ],
            pageLength: 10,
            lengthChange: false,
            language: {
                url: "//cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json"
            }
        });
    }

}
function validate() {
    let paisId      = $('#pais_id').val().trim();
    let cursoId     = $('#course_id').val().trim();
    let year        = $('#datatime_curso').val().trim();
    let mes_inicial = $('#mes_inicio').val().trim();
    let mes_final   = $('#mes_final').val().trim();

    if (!paisId || !cursoId || !year || !mes_inicial || !mes_final) {
        alert('Por favor selecciona una opción válida en todos los campos.');
        return false; 
    }

    return true; 
}

