$(function () {
  $(document).ready(function () {
    $('#schedule_id').select2({
      placeholder: 'Seleccione una trayectoria',
      allowClear: true
    })
    $('#user_id').select2({
      placeholder: 'Estudiante a calificar',
      allowClear: true
    })
    $('#fecha_inicial').bdatepicker({
      format: 'yyyy-mm-dd',
      startDate: '2014-01-01'
    })
    $('#fecha_final').bdatepicker({
      format: 'yyyy-mm-dd',
      startDate: '2014-01-01'
    })
  })

  $('#frm_sesiones').submit(function (e) {
    e.preventDefault()

    fecha_inicial = $('#fecha_inicial').val()
    fecha_final = $('#fecha_final').val()
    var fechaInicio = new Date(fecha_inicial).getTime()
    var fechaFin = new Date(fecha_final).getTime()
    var diff = fechaFin - fechaInicio
    console.log(diff / (1000 * 60 * 60 * 24))
    if (diff / (1000 * 60 * 60 * 24) > 91) {
      alert('La fecha no puede ser mayor a 91 dia')
      return false
    }

    //$('#consultando').html('<img style="width: 15px; " src="../assets/loading.gif">');
    $('#tabla tbody').html('')
    var data = {
      opcn: 'getCoursesTeacher',
      schedule_id: $('#schedule_id').val(),
      fecha_inicial: fecha_inicial,
      fecha_final: fecha_final
    }
    $.ajax({
      url: 'controllers/calificaciones_actividades_prof.php',
      type: 'POST',
      dataType: 'JSON',
      data: data
    })
      .done(function (data) {
        console.log(data)
        select = ''
        data.forEach(function (e, i) {
          select += `<option value="` + e.schedule_id + `" >
                        Sesión: ` + e.schedule_id + ` - Curso: ` + e.course + ` - Sesión: ` + e.module +
            `</option>`
        })
        $('#schedule_id').html('<option value="">Seleccione una opción</option>' + select);
        $('#schedule_id').select2('destroy')
        $('#schedule_id').select2({
          placeholder: 'Seleccione una trayectoria',
          allowClear: true
        })
      })
      .fail(function () {
        $('#consultando').html('')
        console.log('error')
      })
  })

  var notas = ''
  $('#frm_actividades').submit(function (e) {
    e.preventDefault()
    getAcitivitieUser()
  })

  function getAcitivitieUser() {

    var data = {
      opcn: 'getAcitivitieUser',
      schedule_id: $('#schedule_id').val(),
      user_id: $('#user_id').val()
    }
    /*       estadoCursoActual(data.schedule_id) */
    $.ajax({
      url: 'controllers/calificaciones_actividades_prof.php',
      type: 'POST',
      dataType: 'JSON',
      data: data
    })
      .done(function (data) {
        let tablActividadCalificada = document.getElementById('tablaActividadCalificado');
        tablActividadCalificada.style.display = 'none';
        let tablaActividad = document.getElementById("ResultadosSesiones");
        tablaActividad.style.display = 'block';
        notas = data.registros
        tabla = ''
        data.registros.forEach(function (e, i) {
          if (e.teacher_id == 0) {
            estado = 'Pendiente'
          } else {
            estado = 'Calificada'
          }
          tabla += `<tr data-pos="` + i + `">
                                  <td>` + e.activity + `</td>
                                  <td>` + e.date_edition + `</td>
                                  <td>` + e.tipo + `</td>
                                  <td>` + e.porcentaje + `%</td>
                                  <td>` + e.identification + `</td>
                                  <td>` + e.first_name + ` ` + e.last_name + `</td>
                                  <td>`
          // Verificar si comentarios es JSON (datos SCORM)
          let isJSON = false;
          try {
            if (e.comentarios && e.comentarios.trim().startsWith('{')) {
              JSON.parse(e.comentarios);
              isJSON = true;
            }
          } catch (ex) {
            isJSON = false;
          }

          if (e.archivo == '') {
            if (isJSON) {
              tabla += `<strong>Sin adjunto</strong> <br>
                        <button class="btn btn-sm btn-info ver-datos-scorm" data-pos="` + i + `" style="margin-top: 5px;">
                          <i class="fa fa-chart-line"></i> Ver datos SCORM
                        </button>`;
            } else {
              tabla += `<strong>Sin adjunto</strong> <br>
                        <span>` + (e.comentarios || 'Sin comentarios') + `</span>`;
            }
          } else {
            if (isJSON) {
              tabla += `<a href="../assets/actividades_usuarios/` + e.archivo + `" target="_blank">
                          <i class="fa fa-file"></i> Ver archivo
                        </a> <br>
                        <button class="btn btn-sm btn-info ver-datos-scorm" data-pos="` + i + `" style="margin-top: 5px;">
                          <i class="fa fa-chart-line"></i> Ver datos SCORM
                        </button>`;
            } else {
              tabla += `<a href="../assets/actividades_usuarios/` + e.archivo + `" target="_blank">
                          <i class="fa fa-file"></i> Ver archivo
                        </a> <br>
                        <span>` + (e.comentarios || 'Sin comentarios') + `</span>`;
            }
          }
          tabla += `</td><td>` + estado + `<br>
                                            <span id="comen_` + i + `" >
                                                <a class="comentarios" href="javascript:void(0);" data-toggle="tooltip" title="`
            + e.coments_teacher + `">Comentarios</a>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="center nota form-control" type="text" autocomplete="off" value='` + e.resultado + `' />
                                        </td>
                    </tr>`
        })
        $('#tabla tbody').html(tabla)
        if (data.parametro == 1) {
          const btnTerminarCurso = document.getElementById('btn-terminar'); // Botón 1
          const btnCalificar = document.getElementById('btn-ircalificar'); // Botón 2
          // Ocultar el primer botón
          btnTerminarCurso.style.display = 'none';
          // Mostrar el segundo botón
          btnCalificar.style.display = 'inline-block';
        } else {
          const btnTerminarCurso = document.getElementById('btn-terminar'); // Botón 1
          const btnCalificar = document.getElementById('btn-ircalificar'); // Botón 2
          // Ocultar el primer botón
          btnTerminarCurso.style.display = 'inline-block';
          // Mostrar el segundo botón
          btnCalificar.style.display = 'none';
        }
        document.getElementById('hidden-type').value = data.tipocurso[0].type;
        document.getElementById('hidden-start_date').value = data.tipocurso[0].start_date;
        document.getElementById('hidden-end_date').value = data.tipocurso[0].end_date;
        console.log("Valor almacenado en el input oculto: ", document.getElementById('hidden-type').value);
      })
      .fail(function () {
        console.log('error')
      })
  }

  $('body').on('change','#schedule_id', function (e) {
    console.log("buscar");
    e.preventDefault()
    getDatos();
    $('#tabla tbody').html('')
  })
  const getDatos = () => {
    document.getElementById("user_id").innerHTML = '';
    if (!$('#schedule_id').val()) return;
    let data = {
      opcn: 'getAcitivitieUser',
      schedule_id: $('#schedule_id').val(),
      user_id: 0
    }
    $.ajax({
      url: 'controllers/calificaciones_actividades.php',
      type: 'POST',
      dataType: 'JSON',
      data: data
    }).done(function (data) {
      const usuariosUnicos = [...new Map(data.registros.map(user => [user.user_id, user])).values()];
      const opcionesHTML = usuariosUnicos.map(x => 
        `<option value="${x.user_id}">${x.first_name} ${x.last_name} - ${x.identification}</option>`
      ).join("");
      const selectHTML = `<option value="0" selected>Todos</option>` + opcionesHTML;
      document.getElementById("user_id").innerHTML = selectHTML;      
    }).fail(function () {
      console.log('error')
    })
  }

  $('body').on('input', '.nota', function () {
    this.value = this.value.replace(/[^0-9]/g, '')
    if (this.value > 100) {
      $(this).val(100)
    }
  })

  $('#myModal').on('hidden.bs.modal', function () {
    var comentario = $('#comemtario_modal').val().trim()
    notas[pos_comentario].coments_teacher = comentario
    $('#comen_' + pos_comentario).html(
      '<a class="comentarios" href="javascript:void(0);" data-toggle="tooltip" title="' + comentario + '">Comentarios</a>'
    )
  })

  $('body').on('click', '.comentarios', function (e) {
    e.preventDefault()
    $('#myModal').modal('toggle')
    pos_comentario = $(this).parents('tr').data('pos')
    var coments_teacher = notas[pos_comentario].coments_teacher
    $('#comemtario_modal').val(coments_teacher)
  })

  // Manejador para ver datos SCORM
  $('body').on('click', '.ver-datos-scorm', function (e) {
    e.preventDefault();
    
    let pos = $(this).data('pos');
    let comentariosJSON = notas[pos].comentarios;
    let datosScorm;
    
    try {
      datosScorm = JSON.parse(comentariosJSON);
    } catch (ex) {
      console.error('Error parsing SCORM JSON:', ex);
      Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'No se pudieron cargar los datos SCORM',
        confirmButtonColor: '#9b9b9b'
      });
      return;
    }
    
    // Crear tabla HTML con los datos importantes
    let htmlContent = '<div style="max-height: 500px; overflow-y: auto;">';
    htmlContent += '<table class="table table-bordered table-striped" style="font-size: 12px;">';
    htmlContent += '<thead><tr><th style="width: 40%;">Campo</th><th>Valor</th></tr></thead>';
    htmlContent += '<tbody>';
    
    // Datos principales
    if (datosScorm['cmi.core.score.raw'] || datosScorm['cmi.score.raw']) {
      htmlContent += '<tr><td><strong>Puntuación</strong></td><td><span class="badge badge-primary">' + 
        (datosScorm['cmi.core.score.raw'] || datosScorm['cmi.score.raw']) + '</span></td></tr>';
    }
    
    
    if (datosScorm['cmi.core.session_time'] || datosScorm['cmi.session_time']) {
      htmlContent += '<tr><td><strong>Tiempo de sesión</strong></td><td>' + 
        (datosScorm['cmi.core.session_time'] || datosScorm['cmi.session_time']) + '</td></tr>';
    }
    
    if (datosScorm['last_update']) {
      htmlContent += '<tr><td><strong>Última actualización</strong></td><td>' + 
        datosScorm['last_update'] + '</td></tr>';
    }
    

    
    htmlContent += '</tbody></table>';
    htmlContent += '</div>';
    
    // Mostrar modal con SweetAlert2
    Swal.fire({
      title: '<i class="fa fa-chart-line"></i> Datos SCORM de la actividad',
      html: htmlContent,
      width: '800px',
      showCloseButton: true,
      confirmButtonText: 'Cerrar',
      confirmButtonColor: '#9b9b9b'
    });
  })

  $('body').on('change', '.nota', function () {
    var pos = $(this).parents('tr').data('pos')
    console.log(pos)
    notas[pos].resultado = $(this).val()
  })
  //boton calificar
  $('#btn-calificar').click(function (e) {
    e.preventDefault();
    let selectElement = document.getElementById('schedule_id');
    if (!selectElement) {
      alert("No se encontró el elemento con ID 'schedule_id'.");
      return;
    }
    let selectedValue = selectElement.value;

    if (selectedValue === '') {
      alert('Seleccione la sesión a calificar.');
    } else {
      CalificarCurso(selectedValue, notas);
    }
  });

  $(document).ajaxStart(function () {
    $('.btn').prop('disabled', true)
    $('.btn').prepend('<i class="fa fa-refresh fa-spin"></i> ')
  })
  $(document).ajaxComplete(function () {
    $('.btn').prop('disabled', false)
    $('.fa-refresh.fa-spin').replaceWith('')
  })
})

//boton terminar curso
document.getElementById('btn-terminar').addEventListener('click', function () {
  let selectElement = document.getElementById('schedule_id');

  if (!selectElement) {
    alert("No se encontró el elemento con ID 'schedule_id'.");
    return;
  }

  let selectedValue = selectElement.value;

  if (selectedValue === '') {
    alert('Seleccione la sesión a terminar.');
  } else {
    verificarEstadoDelCurso(selectedValue);
  }
});
function verificarEstadoDelCurso(selectedValue) {
  let data = {
    opcn: 'verificar_curso',
    schedule_id: selectedValue
  };
  $.ajax({
    type: 'post',
    url: 'controllers/calificaciones_actividades_prof.php',
    data: data,
    success: function (response) {
      response = JSON.parse(response);
      if (response[0].calificacion_curso === "2") {
        Swal.fire({
          title: 'Este curso ya ha sido finalizado completamente',
          icon: 'info',
          confirmButtonColor: '#9b9b9b'
        });
      } else {
        Swal.fire({
          title: '¿Califica el curso antes de finalizarlo?',
          text: 'Con este botón usted hace cierre completo del curso y sus calificaciones.. Por favor revise la fecha de programación final de las actividades y los resultados de todos los estudiantes. ¿Está seguro de que todos los estudiantes ya presentaron actividades y que el curso ya está en fecha límite?',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#9b9b9b',
          denyButtonColor: '#9b9b9b',
          confirmButtonText: 'Aceptar, Deseo finalizar el curso',
          cancelButtonText: 'No, Cancelar',
          cancelButtonColor: '#ff0000'
        }).then(result => {
          if (result.isConfirmed) {
            var data = {
              opcn: 'terminar',
              schedule_id: selectedValue
            }

            $.ajax({
              type: 'POST',
              url: 'controllers/calificaciones_actividades_prof.php',
              data: data,
              success: function (response) {
                document.getElementById('btn-terminar').innerHTML =
                  'Curso Terminado';

                Swal.fire({
                  title: '¡Curso finalizado con éxito!',
                  text: 'El curso ha sido cerrado correctamente.',
                  icon: 'success',
                  confirmButtonColor: '#9b9b9b'
                });
              },
              error: function () {
                Swal.fire({
                  title: 'Error al finalizar el curso',
                  text: 'Hubo un problema al intentar finalizar el curso. Por favor, inténtelo de nuevo.',
                  icon: 'error',
                  confirmButtonColor: '#9b9b9b'
                });

              }
            });
          }
        });
      }
    }
  });
}
function CalificarCurso(selectedValue, notas) {
  let array = {
    opcn: 'verificar_curso',
    schedule_id: selectedValue
  };

  $.ajax({
    type: 'post',
    url: 'controllers/calificaciones_actividades_prof.php',
    data: array,
    success: function (response) {
      response = JSON.parse(response);
      if (response[0].calificado == "1" && response[0].calificacion_curso === "2") {
        Swal.fire({
          title: 'Este curso ya ha sido calificado y finalizado completamente',
          icon: 'info',
          confirmButtonColor: '#9b9b9b'
        });
      } else {
        // Continuar con la calificación
        if (typeof notas === 'undefined' || notas === null || notas === '') {
          Swal.fire({
            title: 'Primero debe consultar las actividades para poder calificarlas',
            icon: 'info',
            confirmButtonColor: '#9b9b9b'
          });
        } else {
          if (response[0].calificado == "1" && response[0].calificacion_curso != "2") {
            // Mostrar alerta de confirmación
            Swal.fire({
              title: 'Este curso ha sido calificado',
              text: 'Al aceptar se actualizarán las notas',
              icon: 'warning',
              showCancelButton: true,
              iconColor: '#9b9b9b',
              confirmButtonColor: '#9b9b9b',
              cancelButtonColor: '#ff0000',
              confirmButtonText: 'Aceptar',
              cancelButtonText: 'Cancelar'
            }).then((result) => {
              if (result.isConfirmed) {
                // Si el usuario acepta, realizar la calificación
                $.ajax({
                  url: 'controllers/calificaciones_actividades_prof.php',
                  type: 'POST',
                  dataType: 'JSON',
                  data: { opcn: 'calificar', notas: notas }
                })
                  .done(function (data) {
                    if (data.error) {
                      notyfy({
                        text: data.msj,
                        type: 'error'
                      });
                    } else {
                      notyfy({
                        text: data.msj,
                        type: 'success'
                      });
                      /* setTimeout(() => {
                        window.location.reload();
                      }, 1000); */
                    }
                  })
                  .fail(function () {
                    console.log('error');
                  });
              }
            });
          } else {
            // Si el curso no ha sido calificado, proceder normalmente
            $.ajax({
              url: 'controllers/calificaciones_actividades_prof.php',
              type: 'POST',
              dataType: 'JSON',
              data: { opcn: 'calificar', notas: notas }
            })
              .done(function (data) {
                if (data.error) {
                  notyfy({
                    text: data.msj,
                    type: 'error'
                  });
                } else {
                  notyfy({
                    text: data.msj,
                    type: 'success'
                  });
                  /* setTimeout(() => {
                    window.location.reload();
                  }, 1000); */
                }
              })
              .fail(function () {
                console.log('error');
              });
          }
        }
      }
    }
  });
}



function estadoCursoActual(scheduleId) {
  let array = {
    opcn: 'verificar_curso',
    schedule_id: selectedValue
  };

  $.ajax({
    type: 'post',
    url: 'controllers/calificaciones_actividades_prof.php',
    data: array,
    success: function (response) {
      response = JSON.parse(response);
      if (response[0].calificacion_curso == "2") {
        document.getElementById('btn-terminar').innerHTML = 'Curso Terminado'
      }
      document.getElementById('btn-terminar').innerHTML = 'Finalizar Curso'
    }.fail(function () {
      console.log('error');
    })
  });
}

function IrCalificar() {
  // Capturamos los valores de los elementos
  let type = document.getElementById('hidden-type').value;
  let startDate = document.getElementById('hidden-start_date').value;
  let endDate = document.getElementById('hidden-end_date').value;
  let scheduleId = document.getElementById('schedule_id').value;

  // Construimos la URL con los parámetros en el orden adecuado
  let url = `calificaciones.php?schedule_id=${scheduleId}&fecha_inicial=${encodeURIComponent(startDate)}&fecha_final=${encodeURIComponent(endDate)}&typeC=${encodeURIComponent(type)}`;

  // Redirigimos a la nueva página
  window.location.href = url;
}