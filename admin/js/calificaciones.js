$(document).ready(function () {
  // $("#EnvResults").hide();
  $("#btnAsistencia").hide();
  if ($("#userOJT_id").length) {
    $("#userOJT_id").select2({
      placeholder: "Seleccione una sesión",
      allowClear: true,
    });
    $("#formulario_CalifOJT").submit(function (event) {
      event.preventDefault();
      if (validaCalOJT()) {
        return true;
      } else {
        return false;
      }
      
    });
  }
  $("#fecha_inicial").bdatepicker({
    format: "yyyy-mm-dd",
    startDate: "2014-01-01",
  });
  $("#fecha_final").bdatepicker({
    format: "yyyy-mm-dd",
    startDate: "2014-01-01",
  });
  $("#schedule_id").select2({
    placeholder: "Seleccione una sesión",
    allowClear: true,
  });

  $("#fecha_inicial").change(function () {
    if (
      $("#fecha_inicial").val().length == 10 &&
      $("#fecha_final").val().length == 10
    ) {
      ConsultaSesion();
    }
  });
  $("#fecha_final").change(function () {
    if (
      $("#fecha_inicial").val().length == 10 &&
      $("#fecha_final").val().length == 10
    ) {
      ConsultaSesion();
    }
  });
  $("#formulario_search").submit(function (event) {
    if (valida()) {
      return true;
    } else {
      return false;
    }
    event.preventDefault();
  });
  $("#EnvResults").click(function () {
    notyfy({
      text: "Esta seguro de almacenar la calificación y terminar el curso? verifique si el curso tiene actividades antes de proseguir",
      type: "confirm",
      dismissQueue: true,
      layout: "top",
      buttons: [
        {
          addClass: "btn btn-success btn-small btn-icon glyphicons ok_2",
          text: "<i></i> Aceptar",
          onClick: function ($notyfy) {
            $notyfy.close();
            GuardarAsignacion();
            window.location.reload();
            $("#EnvResults").hide();
          },
        },
        {
          addClass: "btn btn-danger btn-small btn-icon glyphicons remove_2",
          text: "<i></i> Cancelar",
          onClick: function ($notyfy) {
            $notyfy.close();
            notyfy({
              force: true,
              text: "<strong>Se ha cancelado la calificación<strong>",
              type: "error",
              layout: "top",
            });
          },
        },
      ],
    });
  });
  $("#CalificarAsistencia").click(function () {
    Swal.fire({
      title: "¿Está seguro de la acción?",
      text: "Esta seguro de almacenar la calificación y terminar el curso? verifique si el curso tiene actividades y esten calificadas antes de proseguir?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#9b9b9b",
      cancelButtonColor: "#d33",
      confirmButtonText: "Aceptar, Deseo finalizar el curso",
      cancelButtonText: "No, Cancelar",
    }).then((result) => {
      if (result.isConfirmed) {
        GuardarAsistencia();
        $("#CalificarAsistencia").hide();
        location.reload();
      }
    });
  });
  validaActividades();
});

function ConsultaSesion() {
  var fec_ini = $("#fecha_inicial").val();
  var fec_fin = $("#fecha_final").val();
  $("#schedule_id").html("");
  $.post(
    "controllers/calificaciones.php",
    { opcn: "sesiones", fec_ini: fec_ini, fec_fin: fec_fin },
    function (data) {
      $("#schedule_id").html(data);
      $("#schedule_id").select2({
        placeholder: "Seleccione una sucursal",
        allowClear: true,
      });
    }
  );
}

function valida() {
  var valid = 0;
  if ($("#schedule_id").val() == null) {
    valid = 1;
  }
  if (valid == 0) {
    if (confirm("¿Desea consultar para calificar esta sesión?")) {
      return true;
    } else {
      notyfy({
        text: "ha cancelado la operación",
        type: "information", // alert|error|success|information|warning|primary|confirm
      });
      return false;
    }
  } else {
    notyfy({
      text: "Debe seleccionar una sesión para poder realizar la calificación",
      type: "warning", // alert|error|success|information|warning|primary|confirm
    });
  }
}

function validaCalOJT() {
  var valid = 0;
  $("#CalifOJT").css("border-color", "#efefef");
  var valid = 0;
  if ($("#CalifOJT").val() == "") {
    $("#CalifOJT").css("border-color", "#b94a48");
    valid = 1;
  }
  if ($("#CalifOJT").val() > 100) {
    $("#CalifOJT").css("border-color", "#b94a48");
    valid = 1;
  }
  if (valid == 0) {
    if (confirm("¿Desea crear esta calificación?")) {
      return true;
    } else {
      notyfy({
        text: "ha cancelado la operación",
        type: "information", // alert|error|success|information|warning|primary|confirm
      });
      return false;
    }
  } else {
    notyfy({
      text: "Por favor revise la información antes de calificar",
      type: "warning", // alert|error|success|information|warning|primary|confirm
    });
  }
}
let usuarioActual = null;


function CheckAsigna(control, user_id, asis,acti) {
  const inputNota= document.getElementById('Calif'+user_id)
  inputNota.setAttribute('disabled','disabled')
  const textarea = $('#text_coment_' + user_id);
  const comentario = textarea.val();

  if ($(control).prop("checked") == false) {
    if (asis == 2) {
      usuarioActual = user_id;
      $('#mod_coment').modal('toggle')
    }
    $("#Calif" + user_id).val();
    // $("#Calif" + user_id).attr("disabled", true);
    $(control).val("NO");
  }
  if ($(control).prop("checked")) {
      if(acti==0){
        inputNota.removeAttribute('disabled');
      }
     
    if (asis == 2 && comentario.trim() !== "") {
      // Limpia el comentario
      textarea.val('');

    }

    // $("#Calif" + user_id).attr("disabled", false);
    $(control).val("SI");
  }
}

function GuardarAsignacion() {
  $("#loading_calificacion").removeClass("hide");
  $.ajax({
    url: "controllers/calificaciones.php",
    data: $("#formulario_data").serialize(),
    type: "post",
    dataType: "json",
    success: function (data) {
      var res0 = data.resultado;
      if (res0 == "SI") {
        notyfy({
          text: "La operación ha sido completada satisfactoriamente",
          type: "success", // alert|error|success|information|warning|primary|confirm
        });
      } else {
        notyfy({
          text:
            "No se ha logrado " +
            msg +
            " la información, por favor confirme su conexión y realicela nuevamente",
          type: "error", // alert|error|success|information|warning|primary|confirm
        });
      }
      $("#loading_calificacion").addClass("hide");
    },
  });
}
//capturra lo q se escriba en la modal de comentario 

$('#btn_coment').on('click', function () {
  const comentario = $('#comemtario_modal').val();
  if(comentario.trim() == ""){
    alert("No puedes guardar por que no hay comentario")
  return 
  }

  if (usuarioActual !== null) {
    $('#text_coment_' + usuarioActual).val(comentario);

    document.activeElement.blur();
    $('#mod_coment').modal('hide');
    $('#comemtario_modal').val('');
    usuarioActual = null;
  }
});
//si se cierra la modal del cometario sin guardar nada 
$('#mod_coment').on('hidden.bs.modal', function () {
   if (document.activeElement) {
    document.activeElement.blur();
  }
  if (usuarioActual !== null) {
    const chk = $('#ChkCali' + usuarioActual);
    const textarea = $('#text_coment_' + usuarioActual);
    const textareaModal = $('#comemtario_modal');
    textarea.val('');
    textareaModal.val('')

    usuarioActual = null;
        chk.trigger('click');
    // Marcar el checkbox
    chk.prop("checked", true);
    chk.val('SI');

  }
});






//se califica la asistencia para ILT con actividades
$("#btnAsistencia").click(function (e) {
  e.preventDefault();
  let data = $("#formulario_data").serializeArray();

  data.push({
    name: "opcn",
    value: "calificarasistencia",
  });

  Swal.fire({
    title: "Confirmación",
    text: "¿Desea guardar la asistencia?",
    icon: "info",
    showCancelButton: true,
    confirmButtonColor: "#9b9b9b",
    cancelButtonColor: "#d33",
    confirmButtonText: "Aceptar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      $.ajax({
        url: "controllers/tomar_asistencia.php",
        data: data,
        type: "post",
        dataType: "json",
        success: function ({ error, icon, msg }) {
          console.log(error);
          Swal.fire({
            icon: icon,
            title: msg,
            confirmButtonColor: "#9b9b9b", // Cambia el color aquí
          }).then(() => {
            location.reload();
          });
        },
      });
    }
  });
});

function GuardarAsistencia() {
  let data = $("#formulario_data").serializeArray();
  data.push({
    name: "opcn",
    value: "asistencia",
  });
  $.ajax({
    url: "controllers/calificaciones.php",
    data: data,
    type: "post",
    dataType: "json",
    success: function (data) {
      var res0 = data.resultado;
      if (res0 == "SI") {
        notyfy({
          text: "La operación ha sido completada satisfactoriamente",
          type: "success",
        });
      } else {
        notyfy({
          text:
            "No se ha logrado " +
            msg +
            " la información, por favor confirme su conexión y realicela nuevamente",
          type: "error",
        });
      }
      $("#loading_calificacion").addClass("hide");
    },
  });
}

function validaActividades() {
  $(document).ready(function () {
    $("#ConsultaRepLog").click(function (event) {
      console.log(":::::hey::::");

      event.preventDefault();
      $("#ResultadosSesiones").show();
      $("#formulario_data").show();
      document.querySelectorAll(".chk-cali").forEach((chk) => {
        chk.setAttribute("data-default", chk.checked);
      });
      let tipoValor = $("#type").val();
      let valorActi = $("#acti").val();
      let finallyValue = $("#finally").val();
      let final = $("#calificacion_curso").val();
      let btnAsistencia = $("#btnAsistencia");
      /*   let btnCalificarAsistencia = $('#CalificarAsistencia') */


        if (
           tipoValor === 'VCT' || 
          tipoValor === "MFR" ||
          tipoValor === "WBT" ||
          tipoValor === "OJT"
        ) {
          // $("#EnvResults").show().prop("disabled", false);
          btnAsistencia.hide();
          /*  btnCalificarAsistencia.hide() */
        } else if (
          (tipoValor === "ILT" || tipoValor === "VCT") &&
          valorActi > 0
        ) {
          $("#EnvResults").hide();
          if (final == 2) {
            btnAsistencia.hide();
            /*   btnCalificarAsistencia.hide() */
          } else if (final == 1) {
            btnAsistencia.hide();
            /*  btnCalificarAsistencia.show().prop('disabled', false) */
          } else {
            btnAsistencia.show().prop("disabled", false);
            /* btnCalificarAsistencia.hide() */
          }
        } else {
          btnAsistencia.hide();
          /*  btnCalificarAsistencia.hide() */
          $("#EnvResults").show().prop("disabled", false);
        }
    });
  });
}

const guardarAsistencia = function (e) {
  e.preventDefault();
  swal({
    title: "Tomar asistencia y habilitar actividades",
    text: "Al cerrar el curso se tomará la asistencia final y se habilitarán las actividades. Esta acción es única y no se puede deshacer. ¿Estás seguro de continuar?",
    icon: "warning",
    buttons: true,
    dangerMode: true,
    closeOnClickOutside: false,
    closeOnEsc: false,
  }).then((willDelete) => {
    if (willDelete) {
      const todosLosCheckbox = document.querySelectorAll(".chk-cali");
      const todosLosComents = document.querySelectorAll(".coments");
      let asistencias = [];
      let comentarios = [];
      // Recorre los comentarios
      todosLosComents.forEach(td => {
        const textarea = td.querySelector("textarea");

        if (textarea) {
          const idTextarea = textarea.id; 
          const user_id = idTextarea.split("_").pop();
          const textoComentario = textarea.value.trim();
          const invitation_id = textarea.getAttribute("data-inv");
          const email = textarea.getAttribute("data-email");
          const curso = textarea.getAttribute("data-curso");
          const nombre = textarea.getAttribute("data-nombre");
          const apellido = textarea.getAttribute("data-apellido");

          // Solo si hay comentario, lo agrega al array
          if (textoComentario !== "") {
            comentarios.push({
              user_id,
              comentario: textoComentario,
              invitation_id,
              email,
              curso,
              nombre,
              apellido
            });
          }
        }
      });

      todosLosCheckbox.forEach((checkbox) => {
        const userIdMatch = checkbox.id.match(/\d+/);
        const user_id = userIdMatch ? userIdMatch[0] : null;
        const invitation_id = checkbox.getAttribute("data-inv");
        asistencias = [
          ...asistencias,
          {
            user_id,
            status_id: checkbox.checked ? 2 : 3,
            invitation_id,
          },
        ];
      });
            // Mostrar el contenedor de carga
            $('#contenedor').css('display', 'block');
            $.ajax({
              type: "POST",
              url: "controllers/calificaciones.php",
              data: {
                asistencias,
                comentarios,
                opcn: "guardarAsistencia",
                scheduleId: $("#schedule_id").val(),
              },
              dataType: "json",
              success: function (response) {
                console.log(response,'jorge bonett')
               $('#contenedor').css('display', 'none');
                $("#tablaCalificaciones").load(
                  `components/estudiantesSesionCalificaciones.php?schedule_id=${$(
                    "#schedule_id"
                  ).val()}`,
                  function () {
                    $(".make-switch").bootstrapSwitch();
                    document.querySelectorAll(".chk-cali").forEach((chk) => {
                      chk.setAttribute("data-default", chk.checked);
                    });
                  }
                );
                notyfy({
                  text: response.message,
                  type: "success",
                });
              },
              
              error: function (xhr, status, error) {
                $('#contenedor').css('display', 'none');
                const obj = JSON.parse(xhr.responseText);
                notyfy({
                  text: obj.message,
                  type: "error",
                });
              },
            }); 

      console.log("Asistencias:", asistencias);
    }
  });
};

function seleccionarTodos(masterCheckbox) {
  const todosLosCheckbox = document.querySelectorAll(".chk-cali");

  if (masterCheckbox.checked) {
    todosLosCheckbox.forEach((chk) => {
      chk.checked = true;
      chk.dispatchEvent(new Event("change"));
    });
  } else {
    todosLosCheckbox.forEach((chk) => {
      const original = chk.getAttribute("data-default") === "true";
      chk.checked = original;
      chk.dispatchEvent(new Event("change"));
    });
  }
}
