/* import  {SweeAlert} from '../helpers/js/SweeAlert.js';  */

$(function () {
  var oMemTable = $("#TableData").dataTable({
    bProcessing: true,
    bServerSide: true,
    sAjaxSource: "controllers/programaciones.php?action=getElementsAjax",
    sPaginationType: "bootstrap",
    sDom: "<'row separator bottom'<'col-md-5'T><'col-md-3'l><'col-md-4'f>r>t<'row'<'col-md-6'i><'col-md-6'p>>",
    aaSorting: [[2, "desc"]],
    sScrollX: "100%",
    sScrollXInner: "100%",
    bScrollCollapse: true,
    oLanguage: {
      sLengthMenu: "Mostrando _MENU_ Registros por pagina",
      sZeroRecords: "No hay registros",
      sInfo: "Mostrando _START_ a _END_ de _TOTAL_ registros",
      sInfoEmpty: "Mostrando 0 to 0 of 0 registros",
      sInfoFiltered: "",
      sEmptyTable: "No hay registros",
      sSearch: "Buscar",
      oPaginate: {
        sNext: "Siguiente",
        sPrevious: "Anterior",
        sFirst: "Inicio",
        sLast: "Fin",
      },
    },
  });
});

$(".js-data-example-ajax").select2({
  ajax: {
    url: "controllers/aulavirtual_admin.php",
    dataType: "json",
    type: "POST",
    // Additional AJAX parameters go here; see the end of this chapter for the full code of this example
  },
});

$(document).ready(function () {
  Consulta_DataInicial();
  $("#start_date_day").change(function () {
    $("#end_date_day").val($("#start_date_day").val());
  });
  // Select Placeholders
  $("#start_date_day").bdatepicker({
    format: "yyyy-mm-dd",
    startDate: "2015-01-01",
  });
  $("#start_date_time").timepicker({
    minuteStep: 15,
    template: "modal",
    showSeconds: true,
    showMeridian: false,
    modalBackdrop: true,
    defaultTime: "08:00:00",
    showInputs: false,
  });
  $("#end_date_day").bdatepicker({
    format: "yyyy-mm-dd",
    startDate: "2015-01-01",
  });
  $("#end_date_time").timepicker({
    minuteStep: 15,
    template: "modal",
    showSeconds: true,
    showMeridian: false,
    modalBackdrop: true,
    defaultTime: "17:00:00",
    showInputs: false,
  });
  $("#max_inscription_date").bdatepicker({
    format: "yyyy-mm-dd",
    startDate: "2015-01-01",
  });
  $("#status_id").select2({
    placeholder: "Seleccione un estado",
    allowClear: true,
  });
  $("#living_id").select2({
    placeholder: "Seleccione un estado",
    allowClear: true,
  });
  $("#module_id").select2({
    placeholder: "Seleccione un módulo",
    allowClear: true,
  });
  $("#course_id").select2({
    placeholder: "Seleccione un estado",
    allowClear: true,
  });
  $("#teacher_id").select2({
    placeholder: "Seleccione un estado",
    allowClear: true,
  });
  $("#start_date_search").bdatepicker({
    format: "yyyy-mm-dd",
    startDate: "2015-01-01",
  });
  $("#end_date_search").bdatepicker({
    format: "yyyy-mm-dd",
    startDate: "2015-01-01",
  });
  $("#status_id_search").select2({
    placeholder: "Seleccione un estado",
    allowClear: true,
  });
  $("#course_id_search").select2({
    placeholder: "Seleccione un estado",
    allowClear: true,
  });
  $("#teacher_id_search").select2({
    placeholder: "Seleccione un estado",
    allowClear: true,
  });
  $("#living_id_search").select2({
    placeholder: "Seleccione un estado",
    allowClear: true,
  });

  $(".loader").fadeOut()
  /* $('.loader').hide() */

});

function CambioProg(campo) {
  var CampoAct = $("#Cambio_Prog").val() + ", " + campo;
  $("#Cambio_Prog").val(CampoAct);
  event.preventDefault();
}

$("#formulario_data").submit(function (event) {
  event.preventDefault();
  /* muestra la precarga */
  $(".loader").fadeIn();
  if (valida()) {  
    if ($("#opcn").val() == "crear") {
      Operacion("Crear");
  /*     Swal.fire({
        icon: 'success',
        title: 'Éxito',
        text: 'Programacion realizada satisfactoriamente',
        confirmButtonColor: '#3085d6',
      }) */

      // Redirigir a la página deseada después de completar la operación
      /* window.location.href = 'programaciones.php'; */
    } else if ($("#opcn").val() == "editar") {
      Operacion("Actualizar");


    } else {
      //notyfy({
      //text: "No se ha logrado completar la operación",
      //type: "error", // alert|error|success|information|warning|primary|confirm
      //});
      Swal.fire({
        icon: 'success',
        title: 'Éxito',
        text: 'No se ha logrado completar la operación',
        confirmButtonColor: '#3085d6',
      })
    }
  }


});

$("#retornaElemento").click(function () {
  window.location = "programaciones.php";
});

function valida() {
  var valid = 0;
  $("#start_date_day").css("border-color", "#efefef");
  $("#start_date_time").css("border-color", "#efefef");
  $("#end_date_day").css("border-color", "#efefef");
  $("#end_date_time").css("border-color", "#efefef");
  $("#max_inscription_date").css("border-color", "#efefef");
  $("#min_size").css("border-color", "#efefef");
  $("#max_size").css("border-color", "#efefef");
  $("#waiting_size").css("border-color", "#efefef");
  var valid = 0;
  $(".loader").fadeOut() 
  if ($("#start_date_day").val() == "") {
    $("#start_date_day").css("border-color", "#BD272C");
    valid = 1;
  }
  if ($("#start_date_time").val() == "") {
    $("#start_date_time").css("border-color", "#BD272C");
    valid = 1;
  }
  if ($("#end_date_day").val() == "") {
    $("#end_date_day").css("border-color", "#BD272C");
    valid = 1;
  }
  if ($("#end_date_time").val() == "") {
    $("#end_date_time").css("border-color", "#BD272C");
    valid = 1;
  }
  if ($("#max_inscription_date").val() == "") {
    $("#max_inscription_date").css("border-color", "#BD272C");
    valid = 1;
  }
  if ($("#min_size").val() == "") {
    $("#min_size").css("border-color", "#BD272C");
    valid = 1;
  }
  if ($("#max_size").val() == "") {
    $("#max_size").css("border-color", "#BD272C");
    valid = 1;
  }
  if ($("#waiting_size").val() == "") {
    $("#waiting_size").css("border-color", "#BD272C");
    valid = 1;
  }
  if (valid == 0) {
    return true;

  } else {
    /*   notyfy({
        text: "Por favor verifíque la información que esta pendiente",
        type: "warning", // alert|error|success|information|warning|primary|confirm
      }); */

    Swal.fire({
      icon: 'warning',
      title: 'Alerta',
      text: 'Por favor verifíque la información que esta pendiente',
      confirmButtonColor: '#3085d6',
    })
  }
}

function Operacion(msg) {
  $.ajax({
    url: "controllers/programaciones.php",
    data: $("#formulario_data").serialize(),
    type: "post",
    dataType: "json",
    success: function (data) {
      const { error, resultado } = data;
      if (error && resultado === "NO") {
        Swal.fire({
          icon: 'success',
          title: 'Info',
          text: 'No hay inscritos en el curso, ir a asignación e inscribir estudiantes',
          confirmButtonColor: '#3085d6',
        });
        return;
      }

      var res0 = data.resultado;
      if (res0 == "SI") {    
        let sesion =' '+data['scheduleid'];
        Swal.fire({
          icon: 'success',
          title: 'Éxito',
          text: `La operación ha sido completada satisfactoriamente, la sesión es la: ${sesion}`,
          confirmButtonColor: '#3085d6',
        });
        $(".loader").fadeOut(); 
       } else if (resultado === 'EXISTE_PROGRAMACION') {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'Ya existe una programación para esa Hora..',
          confirmButtonColor: '#3085d6',
        });
      
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: "No se ha logrado " +
            msg +
            " la información, por favor confirme su conexión y realicela nuevamente",
          confirmButtonColor: '#3085d6',
        });
      }
    },
  });
}
function Consulta_DataInicial() {
  if ($("#living_id").length) {
    //Verifica si ya existe la programación
    var Schedule_id_sel = "0";
    if ($("#idElemento").length) {
      Schedule_id_sel = $("#idElemento").val();
    }
    //Verifica si ya existe la programación
    //Busca el número máximo de participantes por living
    var data = new FormData();
    data.append("living_id", $("#living_id").val());
    data.append("course_id", $("#course_id").val());
    data.append("opcn", "Cupos");
    var url = "controllers/programaciones.php";
    $.ajax({
      url: url,
      type: "post",
      contentType: false,
      data: data,
      processData: false,
      dataType: "json",
      cache: false,
      success: function (data) {
        if (data.resultado == "SI") {
          if ($("#max_size").val() == "0") {
            $("#max_size").val(data.CuposMax);
            $("#min_size").val(data.CuposMin);
            $("#waiting_size").val(data.CuposWait);
          }
          $("#city_id").val(data.city_id);
          consulta_Modulos();
          //ConsultaDisponibilidad($('#living_id').val(), $('#course_id').val(), $('#max_size').val(), $('#min_size').val(), data.city_id, Schedule_id_sel);
        }
      },
    });
    //Busca el número máximo de participantes por living
  }
}

function consulta_Modulos() {
  var Schedule_id_sel = "0";
  if ($("#idElemento").length) {
    Schedule_id_sel = $("#idElemento").val();
  }

  var data = new FormData();
  data.append("living_id", $("#living_id").val());
  data.append("course_id", $("#course_id").val());
  data.append("opcn", "Cupos");
  var url = "controllers/programaciones.php";
  $.ajax({
    url: url,
    type: "post",
    contentType: false,
    data: data,
    processData: false,
    dataType: "json",
    cache: false,
    success: function (data) {
      const { modulos } = data
      console.log(data)
      inputLink = document.getElementById("link_curso")
      modulos[0].type === "VCT" ? inputLink.style.display = "block" : inputLink.style.display = "none";

      if (data.resultado == "SI") {
        $("#module_id").select2("destroy");
        var sel_mo = ``;
        data.modulos.forEach(function (e, i) {
          sel_mo +=
            `<option value="` + e.module_id + `">` + e.module + `</option>`;
        });
        $("#module_id").html(sel_mo);
        //$("#module_id").select2("val", "");
        $("#module_id").select2({
          placeholder: "Seleccione un módulo",
          allowClear: true,
        });
        $("#detProgramacion").html("");
        ConsultaDisponibilidad(
          $("#living_id").val(),
          $("#course_id").val(),
          $("#max_size").val(),
          $("#min_size").val(),
          $("#city_id").val(),
          Schedule_id_sel,
          $("#module_id").val()
        );
      }
    },
  });
}

function Consulta_DataCambio(mensaje) {
  if ($("#living_id").length) {
    CambioProg(mensaje);
    $("#loading_programacion").removeClass("hide");
    //Verifica si ya existe la programación
    var Schedule_id_sel = "0";
    if ($("#idElemento").length) {
      Schedule_id_sel = $("#idElemento").val();
    }
    //Verifica si ya existe la programación
    //Busca el número máximo de participantes por living
    var data = new FormData();
    data.append("living_id", $("#living_id").val());
    data.append("course_id", $("#course_id").val());
    data.append("opcn", "Cupos");
    var url = "controllers/programaciones.php";
    $.ajax({
      url: url,
      type: "post",
      contentType: false,
      data: data,
      processData: false,
      dataType: "json",
      cache: false,
      success: function (data) {
        if (data.resultado == "SI") {
          $("#max_size").val(data.CuposMax);
          $("#min_size").val(data.CuposMin);
          $("#waiting_size").val(data.CuposWait);
          $("#city_id").val(data.city_id);
          ConsultaDisponibilidad(
            $("#living_id").val(),
            $("#course_id").val(),
            data.CuposMax,
            data.CuposMin,
            data.city_id,
            Schedule_id_sel,
            $("#module_id").val()
          );
          console.log(data.modulos);

          //var sel_mo = `<option value=""></option>`;
          //data.modulos.forEach(function (e, i) {
          //sel_mo += `<option value="` + e.module_id + `">` + e.module + `</option>`
          //});
          //$('#module_id').html(sel_mo);
        }
      },
    });

    $("#loading_programacion").addClass("hide");
    //Busca el número máximo de participantes por living
  }
  event.preventDefault();
}

function Consulta_CambioCupos(mensaje) {
  $("#loading_programacion").removeClass("hide");
  CambioProg(mensaje);
  //Verifica si ya existe la programación
  var Schedule_id_sel = "0";
  if ($("#idElemento").length) {
    Schedule_id_sel = $("#idElemento").val();
  }
  //Verifica si ya existe la programación
  if ($("#living_id").length) {
    ConsultaDisponibilidad(
      $("#living_id").val(),
      $("#course_id").val(),
      $("#max_size").val(),
      $("#min_size").val(),
      $("#city_id").val(),
      Schedule_id_sel,
      $("#module_id").val(),
      $("#S_headquarter_id").val()
    );
  }
  $("#loading_programacion").addClass("hide");
}

function ConsultaDisponibilidad(
  living_id,
  course_id,
  max_size,
  min_size,
  city_id,
  Schedule_id_sel,
  module_id,
  healcuorter_id
) {
  $("#detProgramacion").load(
    "det_programacion.php",
    {
      living_id: living_id,
      course_id: course_id,
      max_size: max_size,
      min_size: min_size,
      city_id: city_id,
      Schedule_id_sel: Schedule_id_sel,
      module_id: module_id,
      healcuorter_id: healcuorter_id
    },
    function (response, status, xhr) {
      if (status == "error") {
        var msg = "Ha ocurrido un error: ";
        notyfy({
          text: msg + xhr.status + " " + xhr.statusText,
          type: "error", // alert|error|success|information|warning|primary|confirm
        });
      } else {
        EstableceTitulos();
      }
    }
  );
}

function EstableceTitulos() {
  // By suppling no content attribute, the library uses each elements title attribute by default
  $("a[href][title]").qtip({
    content: {
      text: false, // Use each elements title attribute
    },
    style: {
      tip: "leftMiddle",
      color: "white",
      background: "#A2D959",
      name: "green",
    }, // Give it some style
  });
  // NOTE: You can even omit all options and simply replace the regular title tooltips like so:
  // $('#content a[href]').qtip();
}

// juan Carlos Villar
schedule_id = "";
$("body").on("click", ".actividades", function () {
  var module_id = $(this).data("module_id");
  schedule_id = $(this).data("schedule_id");
  $.ajax({
    url: "controllers/programaciones.php",
    type: "POST",
    dataType: "JSON",
    data: { opcn: "getModulesActivities", module_id: module_id, schedule_id },
  })
    .done(function (data) {
      tabla = "";
      data.forEach(function (e) {
        tabla += `<tr data-activity_schedule_id='${e.activity_schedule_id}' data-type="${e.type}" data-schedule_id='${e.schedule_id}' data-activity_id='${e.activity_id}' class='fila'>
            <td>${e.activity}</td>
            <td>
                <label class="switch">
                    <input type="checkbox" class="check-actividad"  ${e.is_checked == 1 ? 'checked' : ''}>
                    <span class="slider round"></span>
                </label>
            </td>
                      <td>
              <button class="btn-inactivar-act" 
                      style="background-color:#dc3545;
                            color:#fff;
                            padding:6px 12px;
                            border:none;
                            font-size:10px;
                            font-weight:300;
                            cursor:pointer;
                            border-radius:5px !important;
                            transition:background-color 0.2s ease-in-out;">
                Inactivar
              </button>
            </td>

            <td><input class="inicio fecha form-control" type="text" value="${e.desde}" disabled/></td>
            <td><input class="fin fecha form-control" type="text" value="${e.hasta}" disabled/></td>
        </tr>
        `;
      });
      if (tabla == "") {
        tabla = "Módulo sin actividades";
      }

      $("#tabla_actividades tbody").html(tabla);
      $(".fecha").bdatepicker({
        format: "yyyy-mm-dd",
        startDate: "2015-01-01",
      });
    })
    .fail(function () {
      console.log("error");
    });
});
  // programacion de actividades sin el boton de seleccionar 21/03/2024
/* $("#btn_fech_act").click(function (e) {
  e.preventDefault();
  var datos = [];
  var valida = true;
  $(".fila").each(function (i) {
    if ($(this).find(".inicio").val().trim() == "") {
      valida = false;
      $(this).find(".inicio").css("border", "1px solid red");
    }
    if ($(this).find(".fin").val().trim() == "") {
      valida = false;
      $(this).find(".fin").css("border", "1px solid red");
    }
    var activity_id = $(this).data("activity_id");
    var activity_schedule_id = $(this).data("activity_schedule_id");
    datos.push({
      desde: $(this).find(".inicio").val(),
      hasta: $(this).find(".fin").val(),
      activity_id: activity_id,
      activity_schedule_id: activity_schedule_id,
      schedule_id: schedule_id,
    });
  });

  console.log(valida);
  if (!valida) {
    alert("Por favor rellene los campos en rojo");
    return false;
  }
  $(".btn").prop("disabled", true);
  $.ajax({
    url: "controllers/programaciones.php",
    type: "POST",
    dataType: "JSON",
    data: { opcn: "programar_actividades", datos: datos },
  })
    .done(function (data) {
      if (!data.error) {
        location.reload();
      } else {
        $(".btn").prop("disabled", false);
      }
    })
    .fail(function () {
      console.log("error");
    });
});
 */
// nueva funcion para programar actividades 21/03/2024
$('body').on('change', '.check-actividad', function () {
  let fila = $(this).closest('.fila');
  let inicioInput = fila.find('.inicio');
  let finInput = fila.find('.fin');
  let tipo = fila.data('type');
  let inicia = inicioInput.val().trim();

  if ($(this).prop('checked')) {
    if (inicia !== '0000-00-00' && inicia.trim() !== '') {
        if(tipo!='MFR'){
        inicioInput.prop('readonly', false).prop('disabled', false);
        finInput.prop('disabled', false);
        finInput.prop('required', true);
        }else{
        inicioInput.prop('readonly', true).prop('disabled', true);
        finInput.prop('disabled', false);
        finInput.prop('required', true);
        }
  
    } else {
      inicioInput.prop('readonly', false);
      inicioInput.prop('disabled', false);
      finInput.prop('disabled', false);
      inicioInput.prop('required', true);
      finInput.prop('required', true);
    }

  } else {
    inicioInput.prop('readonly', false);
    inicioInput.prop('disabled', true);
    finInput.prop('disabled', true);
    inicioInput.prop('required', false);
    finInput.prop('required', false);
  }
});


$('#btn_fech_act').click(function (e) {
  e.preventDefault();
  var datos = [];
  var valida = true;

  $('.fila').each(function () {
      if ($(this).find('.check-actividad').prop('checked')) {
          if ($(this).find('.inicio').val().trim() == '' || $(this).find('.inicio').val()== '0000-00-00' ) {
              valida = false;
              $(this).find('.inicio').css('border', '1px solid red');
          }
          if ($(this).find('.fin').val().trim() == '' || $(this).find('.fin').val()== '0000-00-00') {
              valida = false;
              $(this).find('.fin').css('border', '1px solid red');
          }
      }

      var activity_id = $(this).data('activity_id');
      var activity_schedule_id = $(this).data('activity_schedule_id');
      var tipo = $(this).data('type');
    

      datos.push({
          desde: $(this).find('.inicio').val(),
          hasta: $(this).find('.fin').val(),
          activity_id: activity_id,
          tipo:tipo,
          activity_schedule_id: activity_schedule_id,
          schedule_id: schedule_id
      });
  });
  if (!valida) {
      alert('Por favor rellene los campos en rojo con fechas validas');
      return false;
  }

  $('.btn').prop('disabled', true);
  $.ajax({
      url: 'controllers/programaciones.php',
      type: 'POST',
      dataType: 'JSON',
      data: { opcn: 'programar_actividades', datos: datos }
  })
  .done(function (data) {
      if (!data.error) {
        Swal.fire({
          title:'Actividades programadas con exito',
          icon: 'info',
          confirmButtonColor: '#3085d6'
        });
          location.reload();
      } else {
        Swal.fire({
          title:data.mensaje ,
          icon: 'info',
          confirmButtonColor: '#3085d6'
        });
          $('.btn').prop('disabled', false);
      }
  })
  .fail(function () {
      console.log('error');
  }); 
});

//inactivar actividades de la programacion 
$('body').on('click', '.btn-inactivar-act', function () {
  console.log(Event.target)
  let fila = $(this).closest('.fila');
  let activity_id = fila.data('activity_id');
  let schedule_id = fila.data('schedule_id');

  Swal.fire({
    title: "¿Está seguro de inactivar esta actividad?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Sí, inactivar",
    cancelButtonText: "Cancelar"
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: "controllers/programaciones.php",
        type: "POST",
        dataType: "JSON",
        data: {
          opcn: "inactivar_actividad",
          activity_id: activity_id,
          schedule_id: schedule_id
        },
      })
        .done(function (data) {
          if (!data.error) {
            Swal.fire({
              icon: "success",
              title: "Actividad inactivada correctamente",
              showConfirmButton: false,
              timer: 1500
            });
            fila.remove(); // ❌ elimina la fila de la tabla directamente
          } else {
            Swal.fire({
              title: data.mensaje,
              icon: "info",
              confirmButtonColor: "#9b9b9b"
            });
          }
        })
        .fail(function () {
          console.log("Error en la petición");
        });
    }
  });
});

function confirma_maximo(valorIngresado, cantCtrl, dealer_id) {
  // Convertir el valor ingresado a número
  const valorIngresadoNumerico = parseInt(valorIngresado, 10);

  // Obtener el valor del input oculto relacionado
  const maximoPermitidoInput = document.querySelector(`#max_${cantCtrl}`);
  const maximoPermitido = maximoPermitidoInput ? parseInt(maximoPermitidoInput.value, 10) : 0;

  // Validar si el valor ingresado es mayor al máximo permitido
  if (valorIngresadoNumerico > maximoPermitido) {
    alert(`El máximo de cupos permitidos es ${maximoPermitido}. El valor ha sido corregido automáticamente.`);

    // Corregir el valor del input visible
    const inputElement = document.querySelector(`#S_max_size_${dealer_id}`);
    if (inputElement) {
      inputElement.value = maximoPermitido; // Corregir automáticamente
    }
  }
}

function confirma_maximo2(valorIngresado, cantCtrl, dealer_id) {
  // Convertir el valor ingresado a número
  const valorIngresadoNumerico = parseInt(valorIngresado, 10);

  // Obtener el valor del input oculto relacionado
  const maximoPermitidoInput = document.querySelector(`#max2_${cantCtrl}`);
  const maximoPermitido = maximoPermitidoInput ? parseInt(maximoPermitidoInput.value, 10) : 0;

  // Validar si el valor ingresado es mayor al máximo permitido
  if (valorIngresadoNumerico > maximoPermitido) {
    alert(`El máximo de cupos permitidos es ${maximoPermitido}. El valor ha sido corregido automáticamente.`);

    // Corregir el valor del input visible
    const inputElement = document.querySelector(`#N_max_size_${dealer_id}`);
    if (inputElement) {
      inputElement.value = maximoPermitido; // Corregir automáticamente
    }
  }
}

function confirma_min(valorIngresado, cantCtrl, dealer_id) {
  // Convertir el valor ingresado a número
  const valorIngresadoNumerico = parseInt(valorIngresado, 10);

  // Obtener el valor del input oculto relacionado
  const maximoPermitidoInput = document.querySelector(`#max_${cantCtrl}`);
  const maximoPermitido = maximoPermitidoInput ? parseInt(maximoPermitidoInput.value, 10) : 0;

  // Validar si el valor ingresado es mayor al máximo permitido
  if (valorIngresadoNumerico > maximoPermitido) {
    alert(`El máximo de cupos permitidos es ${maximoPermitido}. El valor ha sido corregido automáticamente.`);

    // Corregir el valor del input visible
    const inputElement = document.querySelector(`#S_min_size_${dealer_id}`);
    if (inputElement) {
      inputElement.value = maximoPermitido; // Corregir automáticamente
    }
  }
}

function confirma_min2(valorIngresado, cantCtrl, dealer_id) {
  // Convertir el valor ingresado a número
  const valorIngresadoNumerico = parseInt(valorIngresado, 10);

  // Obtener el valor del input oculto relacionado
  const maximoPermitidoInput = document.querySelector(`#max2_${cantCtrl}`);
  const maximoPermitido = maximoPermitidoInput ? parseInt(maximoPermitidoInput.value, 10) : 0;

  // Validar si el valor ingresado es mayor al máximo permitido
  if (valorIngresadoNumerico > maximoPermitido) {
    alert(`El máximo de cupos permitidos es ${maximoPermitido}. El valor ha sido corregido automáticamente.`);

    // Corregir el valor del input visible
    const inputElement = document.querySelector(`#N_min_size_${dealer_id}`);
    if (inputElement) {
      inputElement.value = maximoPermitido; // Corregir automáticamente
    }
  }
}



document.addEventListener("keydown", function (event) {
  const element = event.target;

  // Verifica si el elemento activo es un input o un textarea
  if ((element.tagName === "INPUT" || element.tagName === "TEXTAREA") && event.key === "Enter") {
    event.preventDefault(); // Bloquea la acción predeterminada (como enviar un formulario)
    // alert("El uso de la tecla Enter está bloqueado en este campo."); // Mensaje opcional
  }
});

