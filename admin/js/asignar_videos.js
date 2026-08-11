$(document).ready(function () {
  init();
  $('#sesion').select2({
    placeholder: "Selecciona las sesiones",
    allowClear: true,
    width: '100%'
  });
  $('#status_id').select2({
    allowClear: true,
    width: '100%'
  });
  $('#curso_vct').select2({
    allowClear: true,
    width: '100%'
  });
  $('#curso_vct').change(function () {
    let selectedValue = $(this).val();
    let datos = { course_id: selectedValue };
    $.ajax({
      url: "controllers/getCursoVct.php",
      type: "POST",
      data: datos,
      success: function (response) {
        // Convertir la respuesta en un array de objetos (si no es ya un array)
        let schedules = JSON.parse(response);

        // Verificar si hay datos en la respuesta
        if (schedules.length > 0) {
          // Seleccionar el contenedor y mostrarlo
          let sesionContainer = $('#sesion-container');
          sesionContainer.show();
          sesionContainer.empty();

          // Crear el label
          var label = $('<label>', {
            class: 'control-label',
            text: 'Sesión del Curso:'
          });

          // Crear el select
          var sesionSelect = $('<select>', {
            name: 'sesion[]',
            id: 'sesion',
            multiple: true,
            width:'100%'
          });
          sesionContainer.append(label, sesionSelect);
          $('#sesion').select2({
            placeholder: 'Seleccione una o más sesiones',
            allowClear: true
          });
          // Recorrer los datos y crear las opciones
          schedules.forEach(schedule => {
            let optionText = `${schedule.schedule_id} - ${schedule.start_date} - ${schedule.end_date}`;
            let option = `<option value="${schedule.schedule_id}">${optionText}</option>`;
            sesionSelect.append(option);
          });
        } else {
          console.log("No hay datos para mostrar.");
        }
      },
      error: function (xhr, status, error) {
        console.error("Error:", status, error);
      }
    });

    // Mostrar el contenedor de sesiones solo si hay una opción seleccionada
    // if(selectedScheduleId) {
    //     $('#sesion-container').show();

    //     // Filtrar las sesiones en base al schedule_id seleccionado
    //     $('#sesion option').each(function(){
    //         let optionScheduleId = $(this).data('schedule-id');
    //         if(optionScheduleId == selectedScheduleId || !optionScheduleId) {
    //             $(this).show(); // Mostrar la opción
    //         } else {
    //             $(this).hide(); // Ocultar la opción que no corresponde
    //         }
    //     });
    // } else {
    //     // Ocultar el select de sesión si no se ha seleccionado un curso
    //     $('#sesion-container').hide();
    // }
  });
  // $('#toggleActivar').bootstrapToggle()
  // Aplica Select2 y define el ancho
  // $('#sesion').select2({
  //   width: '600px' // Puedes cambiarlo a 'auto', 'resolve' o un valor específico
  // });
  // $('#curso_vct').select2({
  //   width: '600px' // Puedes cambiarlo a 'auto', 'resolve' o un valor específico
  // });
  // Select Placeholders
  //   $("#segment_id").select2({
  //     placeholder: "Seleccione un estado",
  //     allowClear: true
  // });

  // $("#status_id").select2({
  //     placeholder: "Seleccione un estado",
  //     allowClear: true
  // });
  // $("#charge_id").select2({
  //     placeholder: "Seleccione la (las) trayectorias",
  //     allowClear: true
  // });

  // $("#dealer_id").select2({
  //     placeholder: "Seleccione la (las) empresas",
  //     allowClear: true
  // });
  // $("#rol_id").select2({
  //     placeholder: "Seleccione el perfil",
  //     allowClear: true
  // });
  // $("#schedule_id").select2({
  //   placeholder: "SELECCIONE UNA OPCION",
  //   allowClear: true
  // });
});

function init() {

  $.ajax({
    url: 'controllers/asignar_videos.php',
    type: 'POST',
    dataType: 'JSON',
    data: { opcn: 'init' },
  })
    .done(function (data) {
      var tabla = `<thead>
                    <tr>
                      <th>
                        <div style="border-right: 1px solid #d65050">IMAGEN</div>
                      </th>
                       <th>
                        <div style="border-right: 1px solid #d65050">
                        Sesion
                        </div>
                      </th>
                      <th>
                        <div style="border-right: 1px solid #d65050">
                        Descripción
                        </div>
                      </th>
                      <th>
                        <div style="border-right: 1px solid #d65050">
                        Creador y fecha de creación
                        </div>
                      </th>
                      <th>
                        <div>
                        Opciones
                        </div>
                      </th>
                    </tr>
                  </thead>
                  <tbody>`;
      data.forEach(function (e, i) {
        var accesousuario = `<button type="button" id="btn_accesoUsuario" data-toggle="modal" data-target="#accesoUsuario" class="accesoUsuario btn btn-warning btn-xs  " style="display: none" data-schedule_id = "` + e.schedule_id + `"><i class="fa fa-unlock"></i></button>`

        tabla += `<tr>
              <td align="center" > <a href="`+ e.file + `" target="_blank"><img src="../assets/Biblioteca_Cursos_VCT/imagenes/` + e.image + `" style="width: 50%;"></a></td>
              <td align="center" > <span class="text-uppercase" style="font-size: 12px;"><strong>`+ e.schedule_id + `</strong></span><br><span class="text-uppercase" style="font-size: 12px;"><strong>Desde: </strong>` + e.start_date + `</span><br><span class="text-uppercase" style="font-size: 12px;"><strong>Hasta: </strong>` + e.end_date + `</span><br><span style="font-size: 11px;">` + e.course + `</td>
              <td align="center" > <span class="text-uppercase" style="font-size: 12px;"></strong>`+ e.name + `</strong></span><br><span style="font-size: 11px;">` + e.description + `</span><span id = "vct_id" data-schedule_id = "` + e.schedule_id + `"></span><br>` + e.estado + `</td>
              <td align="center" >Por: `+ e.first_name + ` ` + e.last_name + ` el ` + e.date_creation + `</td>
              <td align="center" flex-direction: column; align-items: center;">
                <a style="color: red; text-decoration: none; margin-bottom: 5px;" onclick="eliminar(` + e.library_id + `, '` + e.image + `', '` + e.file + `')">
                  <i class="fas fa-trash" style="font-size: 20px;"></i>
                </a>
                <!-- Aquí está el código comentado para el botón de editar -->
                <!-- <a style="color: black; text-decoration: none;" data-toggle="modal">
                  <p data-library_id="` + e.library_id + `" data-calificacion_curso="` + e.calificacion_curso + `" data-schedule="` + e.schedule_id + `" class="editar" style="margin: 0;">
                    <i class="fas fa-edit" style="font-size:20px;"></i>
                  </p>
                </a> -->
                <p data-library_id="` + e.library_id + `" style="margin-top: 5px;">` + accesousuario + `</p>
              </td>
            </tr>`

      });
      tabla += '</tbody>';
      $('#tabla').html(tabla);
      $('#cant_registros').html(data.length);

    })
    .fail(function () {
      console.log("error");
    });
}

opcn = '';
$('#agregar').click(function (event) {

  opcn = 'crear';

  $('#upload_form').trigger("reset");
  $('#curso_vct').val('');
  $('#sesion').val([]);

  let sesionContainer = $('#sesion-container');
  sesionContainer.hide();
  $('#sesion').val([]);

  $('#url').val('');
  $('#image').val(''); 
  $('#file1').val(''); 
  $('#checkbox').prop('checked', false); 
});



library_id = '';
$('body').on('click', '.editar', function (event) {

  opcn = 'editar';
  library_id = $(this).data('library_id')
  calificacion_curso = $(this).data('calificacion_curso')
  if (calificacion_curso === 2) {
    alert('No se puede modificar este video ya que el curso está finalizado.');
    $('#Modalprogress_bar').modal('hide')
    return;
  }
  $('#Modalprogress_bar').modal('show');
  console.log(library_id);
  event.preventDefault();
  $.ajax({
    url: 'controllers/asignar_videos.php',
    type: 'POST',
    dataType: 'JSON',
    data: { opcn: 'consultar_libreria', library_id: library_id },
  })
    .done(function (data) {
      cargos = [];
      data.cargos.forEach(function (e, i) {
        cargos.push(e.charge_id);
      });
      $("#charge_id").val(cargos).trigger('change');

      dealer = [];
      data.concesionarios.forEach(function (e, i) {
        dealer.push(e.dealer_id);
      });
      $("#dealer_id").val(dealer).trigger('change');

      roles = [];
      data.roles.forEach(function (e, i) {
        roles.push(e.rol_id);
      });
      $("#rol_id").val(roles).trigger('change');

      $('#name').val(data.libreria.name);
      $('#description').val(data.libreria.description);
      $('#url').val(data.libreria.file);
      $('#curso_vct').val(data.libreria.course_id).trigger('change');
      //que se muestre en el select dinamico la sesion del curso 
      let sesionContainer = $('#sesion-container');
      sesionContainer.show();

      // Limpiar el select y agregar opciones dinámicas
      let sesionSelect = $('#sesion');
      sesionSelect.empty(); // Limpia las opciones existentes

      // Crea el texto y la opción
      let optionText = `${data.libreria.schedule_id} - ${data.libreria.start_date} - ${data.libreria.end_date}`;
      let option = `<option value="${data.libreria.schedule_id}">${optionText}</option>`;

      // Añade la nueva opción
      sesionSelect.append(option);
      sesionSelect.val(data.libreria.schedule_id);
      sesionSelect.trigger('change');
      // Asegúrate de que el valor esté seleccionado
      


      // $("#segment_id").val(data.libreria.specialty_id).trigger('change');
      $("#status_id").val(data.libreria.status_id).trigger('change');
      $("#schedule_id").val(data.libreria.schedule_id).trigger('change');

      $('#status').html('')
      //oculta la modal y la notificacion despues de 3 segundos Freddy mendoza/05/07/2020

      setTimeout(function () { $('.notyfy_message').click(); }, 3000);

    })
    .fail(function () {
      console.log("error");
    });

});
function eliminar(library_id, image, file) {
  Swal.fire({
    title: "¿Está seguro?",
    text: "¿Está seguro de eliminar este video del curso VCT?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Sí, eliminar",
    cancelButtonText: "Cancelar",
    confirmButtonColor: "#9b9b9b",
    cancelButtonColor: "#FF0000"
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: 'controllers/asignar_videos.php',
        type: 'POST',
        dataType: 'JSON',
        data: { opcn: 'eliminar', library_id: library_id, image: image, file: file },
      })
        .done(function (data) {
          Swal.fire({
            title: "Eliminado",
            text: data.msj,
            icon: data.type,
            confirmButtonColor: "#9b9b9b"
          });
          init(); // Si tienes esta función para recargar o actualizar
        })
        .fail(function () {
          Swal.fire({
            title: "Error",
            text: "Ocurrió un error al intentar eliminar.",
            icon: "error"
          });
        });
    }
  });
}

function eliminar_old(library_id, image, file) {
  var r = confirm("¿Está seguro de eliminar este video del curso VCT?");
  if (r) {
    $.ajax({
      url: 'controllers/asignar_videos.php',
      type: 'POST',
      dataType: 'JSON',
      data: { opcn: 'eliminar', library_id: library_id, image: image, file: file },
    })
      .done(function (data) {
        notyfy({
          text: data.msj,
          type: data.type
        });
        init();
      })
      .fail(function () {
        console.log("error");
      });

  } else {
    return false;
  }
};




// Inicio Funcion para seleaccionar un archivo o una URL
// url_archivo = false;
// $('#checkbox').click(function  input (){
//   if($("#checkbox").is(':checked')) {
//     url_archivo = true;
//     $('#archivo_Biblioteca_Cursos_VCT').css('display', 'none');
//     $('#video_youtube').css('display', 'block');
//   } else {

//     url_archivo = false;
//     $('#archivo_Biblioteca_Cursos_VCT').css('display', 'block');
//     $('#video_youtube').css('display', 'none');
//   }
// });
// Fin Funcion para seleaccionar un archivo o una URL

//Inicio para subir o crear los archivos
function _(el) {
  return document.getElementById(el);
}

function _(el) {
  return document.getElementById(el);
}

function uploadFile() {
  // Verificar existencia de url_archivo
  var url_archivo = $('#url').length > 0 && $('#url').val() !== '';

  if ($('#name').val() == '') {
    Swal.fire({
      title: 'Aviso',
      text: 'Ingresa un nombre',
      icon: 'warning',
      confirmButtonText: 'Aceptar',
      confirmButtonColor: '#9b9b9b'
    });
    return;
  }

  if ($('#description').val() == '') {
    Swal.fire({
      title: 'Aviso',
      text: 'Ingresa una descripción',
      icon: 'warning',
      confirmButtonText: 'Aceptar',
      confirmButtonColor: '#9b9b9b'
    });
    return;
  }

  if ($('#curso_vct').val() == '') {
    Swal.fire({
      title: 'Aviso',
      text: 'Ingresa un Curso VCT',
      icon: 'warning',
      confirmButtonText: 'Aceptar',
      confirmButtonColor: '#9b9b9b'
    });
    return;
  }

  if (!url_archivo) {
    Swal.fire({
      title: 'Aviso',
      text: 'Escribe una URL para tu archivo',
      icon: 'warning',
      confirmButtonText: 'Aceptar',
      confirmButtonColor: '#9b9b9b'
    });
    return;
  }

  var formdata = new FormData();
  formdata.append('opcn', opcn);

  // Adjuntar la imagen solo si se seleccionó
  var imageElement = _("image");
  if (imageElement && imageElement.files.length > 0) {
    var image = imageElement.files[0];
    formdata.append("image", image);
  }

  formdata.append('name', $('#name').val());
  formdata.append('name_file', $('#url').val());
  formdata.append('description', $('#description').val());
  formdata.append('status_id', $('select[name=status_id]').val());
  formdata.append('curso_vct', $('#curso_vct').val());
  formdata.append('sesion', $('#sesion').val());
  formdata.append('url', $('#url').val());
  formdata.append('library_id', library_id);

  var ajax = new XMLHttpRequest();

  ajax.upload.addEventListener("progress", progressHandler, false);
  ajax.addEventListener("load", completeHandler, false);
  ajax.addEventListener("error", errorHandler, false);
  ajax.addEventListener("abort", abortHandler, false);

  ajax.open("POST", "controllers/asignar_videos.php");
  ajax.send(formdata);
}


function uploadFile_old() {

  // Verificar existencia de url_archivo
  var url_archivo = $('#url').length > 0 && $('#url').val() !== '';

  if ($('#name').val() == '') {
    notyfy({
      text: 'Ingresa un nombre',
      type: 'warning'
    });
    return;
  }

  if ($('#description').val() == '') {
    notyfy({
      text: 'Ingresa una descripción',
      type: 'warning'
    });
    return;
  }
  if ($('#curso_vct').val() == '') {
    notyfy({
      text: 'Ingresa un Curso VCT',
      type: 'warning'
    });
    return;
  }

  if (opcn == 'editar') {
    if ($('#image').val() == '') {
      var confirma = confirm("No has seleccionado una imagen, no se modificará la actual, desea continuar?");
      if (confirma) {
      } else {
        return;
      }
    }

    // if( $('#file1').val() == '' ){
    //       var confirma = confirm("No has seleccionado un archivo, no se modificará el actual, desea continuar?");
    //       if( confirma ){
    //       }else{
    //         return;
    //       }
    //     }

  } else {

    // if ($('#image').val() == '') {
    //   notyfy({
    //     text: 'Selecciona una imagen para tu archivo',
    //     type: 'warning'
    //   });
    //   return;
    // }

    if (url_archivo) {
      if ($('#url').length == 0) {
        notyfy({
          text: 'Escribe una url para tu archivo',
          type: 'warning'
        });
        return;
      }
    } else {
      if ($('#file1').val() == '') {
        notyfy({
          text: 'Selecciona un archivo',
          type: 'warning'
        });
        return;
      }
    }
  }

  var image = _("image").files[0];

  var newFileName = !url_archivo ? $('#file1').val() : $('#url').val();



  // notyfy({
  //     text: 'El archivo excede el tamaño máximo permitido (1 Mb) o no es jpg único formato válido',
  //     type: 'error' // alert|error|success|information|warning|primary|confirm
  // });

  if (!url_archivo) {
    //console.log('sisisi')
    //Inicio renombrando el archivo para evitar puntos ( . ) adicionales al inertar en la base de datos
    //   var fileName = document.getElementById('file1').files[0].name;
    //   arrayFileName = fileName.split(".");
    //   newFileName ="";

    //   for (var i = 0; i < arrayFileName.length; i++) {
    //     if (i == (arrayFileName.length-1)) {
    //       newFileName +='.';
    //     }
    //      newFileName += arrayFileName[i];
    //   }

    // }else{
    newFileName = $('#url').val();
  }

  var formdata = new FormData();
  if (!url_archivo) {
    formdata.append("file1", _("file1").files[0]);
  }
  formdata.append('opcn', opcn);
  formdata.append("image", image);
  formdata.append('name', $('#name').val());
  formdata.append('name_file', newFileName);
  formdata.append('description', $('#description').val());
  // formdata.append('segment_id',$('#segment_id').val());
  formdata.append('status_id', $('select[name=status_id]').val());
  formdata.append('curso_vct', $('#curso_vct').val());
  formdata.append('sesion', $('#sesion').val());
  formdata.append('url', $('#url').val());
  formdata.append('library_id', library_id);

  var ajax = new XMLHttpRequest();

  ajax.upload.addEventListener("progress", progressHandler, false);
  ajax.addEventListener("load", completeHandler, false);
  if (!url_archivo) {
    ajax.upload.addEventListener("progress", progressHandler, false);
    ajax.addEventListener("load", completeHandler, false);
    ajax.addEventListener("error", errorHandler, false);
    ajax.addEventListener("abort", abortHandler, false);
  }

  ajax.open("POST", "controllers/asignar_videos.php");
  ajax.send(formdata);
}

function progressHandler(event) {
  var percent = (event.loaded / event.total) * 100;
  _("progressBar").style.width = Math.round(percent) + '%';
  _("status").innerHTML = Math.round(percent) + '% Cargando... por favor espere';
}
function completeHandler(event) {
  var datos = JSON.parse(event.target.responseText);
  console.log(datos)
  _("status").innerHTML = datos.msj

  setTimeout(_("progressBar").style.width = "0", 3000);

  // notyfy({
  //   text: 'Archivo cargado correctamente ',
  //   type: 'success' // alert|error|success|information|warning|primary|confirm
  // });
  Swal.fire({
		title: "Archivo cargado correctamente",
		icon: "success",
		confirmButtonText: "Aceptar",
		confirmButtonColor: '#9b9b9b'
	});
  init();
  //oculta la modal y la notificacion despues de 3 segundos Freddy mendoza/05/07/2020
  $('#Modalprogress_bar').modal('hide')
  setTimeout(function () { $('.notyfy_message').click(); }, 3000);
}
function errorHandler(event) {
  _("status").innerHTML = "Upload Failed";
}
function abortHandler(event) {
  _("status").innerHTML = "Upload Aborted";
}
//Fin funcion para cargar el archivo
var vct_id = '';


$('body').on('click', '#btn_accesoUsuario', function (event) {
  atras()
  $('#primero').css('display', 'none')
  $('#segundo').css('display', 'block')
  $('#busqueda').val('');
  vct_id = $(this).data('schedule_id');
  $.ajax({
    url: 'controllers/asignar_videos.php',
    type: 'POST',
    dataType: 'JSON',
    data: { opcn: 'consultar_Usuarios', vct_id: vct_id },
  })
    .done(function (data) {
      console.log(data);
      var table = ''

      for (var i = 0; i < data.length; i++) {
        // console.log(data[i].invitados)

        // console.log(data[i].nombre)



        table += '<tr>';
        table += '<td>' + data[i].identification + '</td>';
        table += '<td data-user_id = "' + data[i].user_id + '">' + data[i].nombre + '</td>';
        table += '<td><div class="col-md-6"><i class="fa fa-circle" aria-hidden="true" style="font-size: 20px;"></i> <span>' + data[i].date_creation + '</span><br><strong>' + data[i].dias + '</strong> </div> <div class="col-md-6"><input type="checkbox" ' + data[i].checked + '  onchange="activarMenu(' + i + ')" data-user_id = "' + data[i].user_id + '" data-schedule_id="' + vct_id + '" data-toggle="toggle" data-on="SI" data-off="No" data-onstyle="success" data-offstyle="danger" id="toggleActivar' + i + '"></div></td>';
        table += '</tr>';


      }

      $('#asignar_usuario tbody').html(table)
      // $('#toggleActivar').bootstrapToggle('destroy')
      // for (var i = 0; i < data.length; i++) {
      //   $('#toggleActivar'+i).bootstrapToggle()

      // }


    })

});


function activarMenu(i) {
  //console.log(i)
  opcion = $('#toggleActivar' + i).prop('checked')
  user_id = $('#toggleActivar' + i).data('user_id')
  schedule_id = $('#toggleActivar' + i).data('schedule_id')
  $('#toggleActivar').bootstrapToggle('destroy')
  console.log(user_id + ' ' + opcion + ' ' + schedule_id)

  $.ajax({
    url: 'controllers/asignar_videos.php',
    type: 'POST',
    dataType: 'JSON',
    data: { opcn: 'asignar_video', opcion: opcion, user_id: user_id, schedule_id: schedule_id },
  })
    .done(function (data) {
      console.log("success");
    })
    .fail(function () {
      console.log("error");
    })

}

function atras() {
  $('#atras').click(function (event) {
    $('#primero').css('display', 'block')
    $('#segundo').css('display', 'none')
  });
}


$("#atras").hover(function () {
  $(this).css({ 'background': '#b33f3f', 'color': '#fffefe', 'border': '2px solid #c52f2b', 'border-radius': '69px', 'padding': '0px 15px 0px 15px', 'font-size': '24px', 'margin-bottom': '3px', });
}, function () {
  $(this).css({ 'background': 'white', 'color': 'black', 'border': '2px solid #c52f2b', 'border-radius': '69px', 'padding': '0px 15px 0px 15px', 'font-size': '24px', 'margin-bottom': '3px', });
});


$('#busqueda').keyup(function (event) {
  // event.preventDefault;
  var datos = $(this).val()
  //console.log(datos+' '+vct_id)
  $.ajax({
    url: 'controllers/asignar_videos.php',
    type: 'POST',
    dataType: 'JSON',
    data: { opcn: 'busqueda', datos: datos, vct_id: vct_id },
  })
    .done(function (data) {
      console.log(data);
      var table = '';
      for (var i = 0; i < data.length; i++) {
        table += '<tr>';
        table += '<td>' + data[i].identification + '</td>';
        table += '<td data-user_id = "' + data[i].user_id + '">' + data[i].nombre + '</td>';
        table += '<td><div class="col-md-6"><i class="fa fa-circle" aria-hidden="true" style="font-size: 20px;"></i></div> <div class="col-md-6"><input type="checkbox" ' + data[i].checked + '  onchange="activarMenu(' + i + ')" data-user_id = "' + data[i].user_id + '" data-schedule_id="' + vct_id + '" data-toggle="toggle" data-on="SI" data-off="No" data-onstyle="success" data-offstyle="danger" id="toggleActivar' + i + '"></div></td>';
        table += '</tr>';

      }
      $('#asignar_usuario tbody').html(table)

      // $('#toggleActivar').bootstrapToggle('destroy')
      // for (var i = 0; i < data.length; i++) {
      //   $('#toggleActivar'+i).bootstrapToggle()

      // }
    })
    .fail(function () {
      console.log("error");
    })

});

