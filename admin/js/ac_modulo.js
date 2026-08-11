(function () {
  var total_disponible = 0;
  $(document).ready(function () {
    $("#div_evaluacion").css("display", "none");

    $("select").select2({
      placeholder: "Seleccionar",
      allowClear: true,
    });

    total_disponible = 100 - $("#total_nota").val();
    function getUrlParameter(name) {
      name = name.replace(/[\[]/, "\\[").replace(/[\]]/, "\\]");
      var regex = new RegExp("[\\?&]" + name + "=([^&#]*)");
      var results = regex.exec(location.search);
      return results === null
        ? null
        : decodeURIComponent(results[1].replace(/\+/g, " "));
    }
    var id = getUrlParameter("id");

    if (id) {
      $.ajax({
        url: "controllers/ac_modulo.php", // Cambia esto por la ruta de tu controlador
        type: "POST", // Puede ser 'GET' si tu controlador lo requiere
        data: { id: id, opcn: "captipo" },
        dataType: "json",
        success: function (response) {
          $("#hiddenInput").val(response);
        },
        error: function (xhr, status, error) {
          console.error("Error en la solicitud AJAX:", error);
        },
      });
    } else {
      console.warn('No se encontró el parámetro "id" en la URL.');
    }

    actualizarResultado();
  });

  $("#tipo").change(function (e) {
    e.preventDefault();

    var tipoSeleccionado = $(this).val();

    if (tipoSeleccionado == "Evaluacion") {
      $("#div_evaluacion").css("display", "block");
    } else {
      $("#div_evaluacion").css("display", "none");
    }

    // Control para actividades WBT
    controlarWBT(tipoSeleccionado);
  });

  // Función para controlar el comportamiento de WBT
  function controlarWBT(tipo) {
    var esWBT = (tipo === "Actividad WBT" || tipo === "Evaluacion WBT");

    // Buscar los radio buttons de adjunto (para formulario normal)
    var radioLocal = $("input[name=opcion_adjunto][value=0]");
    var radioRepositorio = $("input[name=opcion_adjunto][value=1]");
    var adjuntoLocal = $("#adjunto_local");
    var adjuntoRepositorio = $("#adjunto_repositorio");
    var tipoArchivo = $("#tipo_archivo");
    if (esWBT) {
      // Forzar selección Local
      if (radioLocal.length > 0) {
        radioLocal.prop("checked", true);
        radioRepositorio.prop("disabled", true);
        tipoArchivo.val("0");

        // Mostrar solo local, ocultar repositorio
        adjuntoLocal.show();
        adjuntoRepositorio.hide();

        // Cambiar el accept del input a solo .zip
        $("#adjunto").attr("accept", ".zip");
      }
    } else {
      // Restaurar comportamiento normal
      if (radioRepositorio.length > 0) {
        radioRepositorio.prop("disabled", false);
      }
      // Remover restricción de accept
      $("#adjunto").removeAttr("accept");
    }
  }

  $("#tipo1").change(function (e) {
    e.preventDefault();

    var tipoSeleccionado = $(this).val();

    // Control para actividades WBT en modal editar
    controlarWBT1(tipoSeleccionado);
  });

  // Función para controlar el comportamiento de WBT en modal editar
  function controlarWBT1(tipo) {
    var esWBT = (tipo === "Actividad WBT" || tipo === "Evaluacion WBT");

    // Buscar los radio buttons de adjunto del modal
    var radioLocal = $("input[name=adjunto_opcion1][value=0]");
    var radioRepositorio = $("input[name=adjunto_opcion1][value=1]");
    var adjuntoLocal = $("#adjunto_local1");
    var adjuntoRepositorio = $("#adjunto_repositorio1");
    var tipoArchivo = $("#tipo_archivo1");

    if (esWBT) {
      // Forzar selección Local
      if (radioLocal.length > 0) {
        radioLocal.prop("checked", true);
        radioRepositorio.prop("disabled", true);
        tipoArchivo.val("0");

        // Mostrar solo local, ocultar repositorio
        adjuntoLocal.show();
        adjuntoRepositorio.hide();

        // Cambiar el accept del input a solo .zip
        $("#adjunto1").attr("accept", ".zip");
      }
    } else {
      // Restaurar comportamiento normal
      if (radioRepositorio.length > 0) {
        radioRepositorio.prop("disabled", false);
      }
      // Remover restricción de accept
      $("#adjunto1").removeAttr("accept");
    }
  }

  $("#porcentaje").on("input", function () {
    this.value = this.value.replace(/[^0-9]/g, "");
  });
  $("#porcentaje").keyup(function (e) {
    // console.log($(this).val())
    // console.log(total_nota)
    if ($(this).val() > total_disponible) {
      $(this).val(total_disponible);
    }
  });

  $("#frm").submit(async function (e) {
    e.preventDefault();
    const formData = new FormData();
    formData.append("opcn", "crear");
    formData.append("activity", $("#activity").val());
    formData.append("tipoCurso", $("#tipoCurso").val());
    formData.append("orden", $("#orden").val());
    formData.append("tipo", $("#tipo").val());
    formData.append("resultado", $("#resultado").val());
    formData.append("porcentaje", $("#porcentaje").val());
    formData.append("adjuntos", $("#adjuntos").val());
    formData.append("review_id", $("#review_id").val());
    formData.append("instrucciones", $("#instrucciones").val());
    formData.append("video", $("#video").val());
    formData.append("tipovideo", $("#tipovideo").val());
    formData.append("tipo_archivo", $("#tipo_archivo").val());
    formData.append("adjunto_url", $("#adjunto_url").val());

    if ($("#activity").val() == "") {
      Swal.fire({
        title: "Aviso",
        text: "Agrega el nombre de la actividad",
        icon: "warning",
        confirmButtonText: "Aceptar",
        confirmButtonColor: "#9b9b9b",
      });

      // alert("Agrega el nombre de la actividad");
      return false;
    }
    if (
      $("#orden").val() == "" &&
      $("#tipo").val() != "Evaluacion Diagnostico"
    ) {
      Swal.fire({
        title: "Aviso",
        text: "Agrega un orden",
        icon: "warning",
        confirmButtonText: "Aceptar",
        confirmButtonColor: "#9b9b9b",
      });
      // alert("Agrega un orden");
      return false;
    }

    if (
      $("#resultado").val() == "Cuantitativo" &&
      $("#porcentaje").val() === "" &&
      $("#tipo").val() != "Evaluacion Diagnostico"
    ) {
      Swal.fire({
        title: "Aviso",
        text: "Agrega el porcentaje",
        icon: "warning",
        confirmButtonText: "Aceptar",
        confirmButtonColor: "#9b9b9b",
      });
      // alert("Agrega el porcentaje");
      return false;
    }

    if ($("#tipo").val() == "Evaluacion" && $("#review_id").val() === null) {
      Swal.fire({
        title: "Aviso",
        text: "Agrega una evaluación",
        icon: "warning",
        confirmButtonText: "Aceptar",
        confirmButtonColor: "#9b9b9b",
      });
      // alert("Agrega una evaluación");
      return false;
    }
    var tipovideo = document.getElementById("tipovideo").value;
    var video = document.getElementById("video").value;
    if (video != "") {
      if (tipovideo === "0" && $("#tipo").val() != "Evaluacion") {
        // Verificar si el video es un enlace de YouTube
        if (!esEnlaceYouTube(video)) {
          Swal.fire({
            title: "Aviso",
            text: "El enlace del video debe ser de YouTube.",
            icon: "warning",
            confirmButtonText: "Aceptar",
            confirmButtonColor: "#9b9b9b",
          });
          // alert("El enlace del video debe ser de YouTube.");
          return false;
        }
      }

      if (tipovideo === "1" && $("#tipo").val() != "Evaluacion") {
        // Verificar si el video es un enlace de YouTube
        if (!esEnlaceRepositorio(video)) {
          Swal.fire({
            title: "Aviso",
            text: "El enlace del video debe ser del repositorio",
            icon: "warning",
            confirmButtonText: "Aceptar",
            confirmButtonColor: "#9b9b9b",
          });
          // alert("El enlace del video debe ser del Repositorio");
          return false;
        }
      }

      // tipovideo === "2" (Otros) no requiere validación, cualquier link es válido
    }

    var archivo = document.getElementById("adjunto");
    var tipoActividad = $("#tipo").val();
    var esWBT = (tipoActividad === "Actividad WBT" || tipoActividad === "Evaluacion WBT");
    // console.log(archivo.files[0]);

    if ($("#instrucciones").val() == "") {
      Swal.fire({
        title: "Aviso",
        text: "Agrega las instrucciones",
        icon: "warning",
        confirmButtonText: "Aceptar",
        confirmButtonColor: "#9b9b9b",
      });
      return false;
    }

    // Validación especial para WBT
    if (esWBT) {
      if (archivo.files[0] === undefined) {
        Swal.fire({
          title: "Aviso",
          text: "Para actividades WBT es obligatorio adjuntar un archivo .zip",
          icon: "warning",
          confirmButtonText: "Aceptar",
          confirmButtonColor: "#9b9b9b",
        });
        return false;
      }

      // Validar que sea un archivo .zip
      var nombreArchivo = archivo.files[0].name;
      var extension = nombreArchivo.split('.').pop().toLowerCase();

      if (extension !== 'zip') {
        Swal.fire({
          title: "Aviso",
          text: "Para actividades WBT el archivo debe ser .zip",
          icon: "warning",
          confirmButtonText: "Aceptar",
          confirmButtonColor: "#9b9b9b",
        });
        return false;
      }

      formData.append("adjunto", archivo.files[0]);
    } else {
      // Validación normal para actividades no-WBT
      if (archivo.files[0] === undefined && $("#adjunto_url").val() === "") {
        const result = await Swal.fire({
          title: "No has adjuntado ningún archivo a esta actividad",
          text: "¿Desea continuar?",
          icon: "warning",
          showCancelButton: true,
          confirmButtonText: "Sí, continuar",
          confirmButtonColor: "#9b9b9b",
          cancelButtonText: "No, cancelar",
          cancelButtonColor: "#FF0000",
        });

        if (!result.isConfirmed) {
          return false; // Si no se confirma, no se continúa
        }
      } else if (archivo.files[0] !== undefined) {
        formData.append("adjunto", archivo.files[0]);
      }
    }

    // $(".btn").attr("disabled", true);
    $("#contenedor").css("display", "block");
    $.ajax({
      url: "controllers/ac_modulo.php",
      type: "post",
      dataType: "json",
      data: formData,
      cache: false,
      contentType: false,
      processData: false,
    }).done(function (data) {
      $(".btn").attr("disabled", false);

      // Ocultar la precarga después de la respuesta
      $("#contenedor").css("display", "none");
      if (data.error) {
        Swal.fire({
          title: "Error",
          text: data.msj,
          icon: "error",
          confirmButtonText: "Aceptar",
          confirmButtonColor: "#9b9b9b",
        });
      } else {
        Swal.fire({
          title: data.msj,
          icon: "success",
          confirmButtonText: "Aceptar",
          confirmButtonColor: "#9b9b9b",
        }).then(() => {
          // Recargar la página después de que el usuario cierre el cuadro de diálogo
          location.reload();
        });
      }

      // $(".btn").attr("disabled", false);
      // if (data.error) {
      //   notyfy({
      //     text: data.msj,
      //     type: "error", // alert|error|success|information|warning|primary|confirm
      //   });
      // } else {
      //   notyfy({
      //     text: data.msj,
      //     type: "success", // alert|error|success|information|warning|primary|confirm
      //   });
      //   location.reload();
      // }
    });
  });

  $(".borrar").click(async function (e) {
    e.preventDefault();
    var activity_id = $(this).data("activity_id");
    console.log(activity_id);

    // Reemplazar confirm por Swal.fire
    const result = await Swal.fire({
      title: "¿Estás seguro de borrar esta actividad?",
      // text: "Esta acción no se puede deshacer.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonText: "Sí, borrar",
      cancelButtonText: "Cancelar",
      confirmButtonColor: "#9b9b9b",
      cancelButtonColor: "#999",
    });

    if (!result.isConfirmed) {
      return;
    }

    // Reemplazar notyfy por Swal.fire para mensajes
    $.ajax({
      url: "controllers/ac_modulo.php",
      type: "POST",
      dataType: "JSON",
      data: { opcn: "borrar", activity_id: activity_id },
    })
      .done(function (data) {
        if (data.error) {
          Swal.fire({
            text: data.msj,
            icon: "error",
            confirmButtonColor: "#d33",
          });
        } else {
          Swal.fire({
            text: data.msj,
            icon: "success",
            confirmButtonColor: "#9b9b9b",
          }).then(() => {
            location.reload();
          });
        }
      })
      .fail(function () {
        Swal.fire({
          text: "Ocurrió un error, por favor intenta nuevamente.",
          icon: "error",
          confirmButtonColor: "#d33",
        });
      });
  });

  // $(".borrar").click(function (e) {
  //   e.preventDefault();
  //   var activity_id = $(this).data("activity_id");
  //   console.log(activity_id)
  //   if (!confirm("¿Estas seguro de borrar esta actividad?")) {
  //     return;
  //   }
  //   $.ajax({
  //     url: "controllers/ac_modulo.php",
  //     type: "POST",
  //     dataType: "JSON",
  //     data: { opcn: "borrar", activity_id: activity_id },
  //   })
  //     .done(function (data) {
  //       if (data.error) {
  //         notyfy({
  //           text: data.msj,
  //           type: "error", // alert|error|success|information|warning|primary|confirm
  //         });
  //       } else {
  //         notyfy({
  //           text: data.msj,
  //           type: "success", // alert|error|success|information|warning|primary|confirm
  //         });
  //         location.reload();
  //       }
  //     })
  //     .fail(function () {
  //       console.log("error");
  //     });
  // });
})();

function actualizarResultado() {
  var tipoElement = $("#tipo"); // Select2 para el tipo
  var resultadoElement = $("#resultado"); // Select2 para el resultado
  var porcentajeElement = $("#porcentaje");
  var adjuntosElement = $("#adjuntos");
  var adjuntoElement = $("#adjunto_div");
  var divEvaluacionElement = $("#div_evaluacion");
  var videoElement = $("#div_video");
  var tipovideoElement = $("#tipo_video_con");
  let nombreActivity = $("#activity");
  var hiddenInputValue = $("#hiddenInput").val(); // Obtener valor del input oculto

  var tipoSeleccionado = tipoElement.val();
  console.log(tipoSeleccionado, hiddenInputValue);
  console.log(hiddenInputValue);

  $("#orden").attr("readonly", false);
  $("#orden").attr("placeholder", "");
  $("#porcentaje").attr("readonly", false);
  $("#porcentaje").attr("placeholder", "");

  if (tipoSeleccionado === "Evaluacion Diagnostico") {
    $("#orden").attr("readonly", true);
    $("#orden").attr("placeholder", "0");
    $("#porcentaje").attr("readonly", true);
    $("#porcentaje").attr("placeholder", "0");
  }

  if (
    (tipoSeleccionado === "Evaluacion" ||
      tipoSeleccionado === "Evaluacion Diagnostico") &&
    hiddenInputValue !== "MFR"
  ) {
    resultadoElement.val("Cuantitativo").trigger("change");
    nombreActivity.removeAttr("readonly");
    adjuntoElement.hide();
    divEvaluacionElement.show();
    videoElement.hide();
    tipovideoElement.hide();
    adjuntosElement.hide();
  } else if (tipoSeleccionado === "Evaluacion" && hiddenInputValue === "MFR") {
    console.log("Condición Evaluacion con hiddenInput igual a MFR cumplida");

    // Actualizar el valor de resultado para Select2
    resultadoElement.val("Cualitativo").trigger("change"); // Cambiar y reflejar en la interfaz

    // Otros ajustes
    nombreActivity.removeAttr("readonly"); // Habilitar edición de activity
    adjuntoElement.hide();
    divEvaluacionElement.show();
    videoElement.hide();
    tipovideoElement.hide();
    adjuntosElement.hide();
  } else if (tipoSeleccionado === "Evaluacion Final") {
    console.log("Condición Evaluacion Final cumplida");

    // Actualizar el valor de resultado para Select2
    resultadoElement.val("Cuantitativo").trigger("change"); // Cambiar y reflejar en la interfaz

    // Otros ajustes
    nombreActivity.val("Evaluacion Final");
    nombreActivity.attr("readonly", "true"); // Hacer readonly el campo
    adjuntoElement.hide();
    divEvaluacionElement.show();
    videoElement.hide();
    tipovideoElement.hide();
    adjuntosElement.hide();
  } else {
    resultadoElement.disabled = tipoSeleccionado === "Evaluacion";
    adjuntoElement.show();
    divEvaluacionElement.hide();
    videoElement.show();
    tipovideoElement.show();
    adjuntosElement.show();
  }
  // Otras condiciones...
}

function actualizarResultado1() {
  var tipoElement = document.getElementById("tipo1");
  var resultadoElement = document.getElementById("resultado1");
  var porcentajeElement = document.getElementById("porcentaje1");
  var adjuntosElement = $("#adjuntos1");
  var adjuntoElement = $("#adjunto1");
  var divEvaluacionElement = $("#div_evaluacion1");
  var videoElement = $("#video1");
  var tipovideoElement = $("#tipo_video_con1");

  // Obtener el valor seleccionado en 'tipo'
  var tipoSeleccionado = tipoElement.value;

  // Actualizar el valor de 'resultado' basado en 'tipo'
  if (
    tipoSeleccionado === "Evaluacion" ||
    tipoSeleccionado === "Evaluacion Final"
  ) {
    resultadoElement.value = "Cuantitativo";
    resultadoElement.disabled = true;
    adjuntoElement.hide();
    divEvaluacionElement.show();
    videoElement.hide();
    tipovideoElement.hide();
    adjuntosElement.hide();
  } else {
    resultadoElement.disabled = false;
    adjuntoElement.show();
    divEvaluacionElement.hide();
    videoElement.show();
    tipovideoElement.show();
    adjuntosElement.show();
  }
}

function bloquearPorcentaje() {
  var resultadoSelect = document.getElementById("resultado");
  var porcentajeSelect = document.getElementById("porcentaje");

  // Verifica si el valor de 'tipo' es 'Evaluacion'
  if (resultadoSelect.value === "Cualitativo") {
    // Si es 'Evaluacion', establece el valor de 'resultado' en 'Cuantitativo' y deshabilítalo
    porcentajeSelect.value = 0; // Elimina el contenido
    porcentajeSelect.disabled = true;
  } else if (resultadoSelect.value === "Cuantitativo") {
    porcentajeSelect.value = "";
    porcentajeSelect.disabled = false;
  } else {
    // Si no es 'Evaluacion', habilita 'resultado' y restablece su valor
    porcentajeSelect.disabled = false;
  }
}
function bloquearPorcentaje1() {
  var resultadoSelect = document.getElementById("resultado1");
  var porcentajeSelect = document.getElementById("porcentaje1");

  // Verifica el valor de 'resultado'
  if (resultadoSelect.value === "Cualitativo") {
    // Deshabilita el campo y limpia su contenido
    porcentajeSelect.value = "";
    porcentajeSelect.disabled = true;
  } else if (resultadoSelect.value === "Cuantitativo") {
    // Habilita el campo para ingresar datos
    porcentajeSelect.disabled = false;
  } else {
    // Si es cualquier otro valor, habilita el campo por defecto
    porcentajeSelect.disabled = false;
  }
}
$(".editar").click(function (e) {
  e.preventDefault();
  // console.log("hola editar")
  var activity_id = $(this).data("activity_id");
  // console.log(activity_id)
  $.ajax({
    url: "controllers/ac_modulo.php",
    type: "POST",
    dataType: "JSON",
    data: { opcn: "cargar_editar", activity_id: activity_id },
  })
    .done(function (data) {
      // console.log(data)
      $("#activity1").val(data.activity);
      $("#orden1").val(data.orden);
      $("#tipo1").val(data.tipo);
      $("#tipo1").trigger("change.select2");
      $("#resultado1").val(data.resultado);
      $("#resultado1").trigger("change.select2");
      $("#porcentaje1").val(data.porcentaje);
      $("#adjuntos1").val(data.adjuntos);
      $("#adjuntos1").trigger("change.select2");
      $("#review_id1").val(data.review_id);
      $("#review_id1").trigger("change.select2");
      $("#instrucciones1").val(data.instrucciones);
      $("#video1").val(data.link_video);
      $("#activity_id").val(activity_id);
      $("#module_id").val(module_id);
      $("#tipovideo1").val(data.tipo_video);

      if (data.tipo_video === "0") {
        $("input[name=opcion][value=0]").prop("checked", true);
      } else if (data.tipo_video === "1") {
        $("input[name=opcion][value=1]").prop("checked", true);
      }

      $("#editar_codigo").modal("show");
    })
    .fail(function () {
      console.log("error");
    });
});

$("#frm1").submit(async function (e) {
  e.preventDefault();
  console.log("Guardar actividad");
  const formData = new FormData();
  formData.append("opcn", "editar");
  formData.append("activity", $("#activity1").val());
  formData.append("orden", $("#orden1").val());
  formData.append("tipo", $("#tipo1").val());
  formData.append("resultado", $("#resultado1").val());
  formData.append("porcentaje", $("#porcentaje1").val());
  formData.append("adjuntos", $("#adjuntos1").val());
  formData.append("review_id", $("#review_id1").val());
  formData.append("instrucciones", $("#instrucciones1").val());
  formData.append("video", $("#video1").val());
  formData.append("id", $("#activity_id").val());
  formData.append("module_id", $("#module_id").val());
  formData.append("tipovideo", $("#tipovideo1").val());

  // Agregar campos de repositorio para adjuntos
  formData.append("tipo_archivo", $("#tipo_archivo1").val());
  formData.append("adjunto_url", $("#adjunto_url1").val());

  if ($("#activity1").val() == "") {
    Swal.fire({
      title: "Aviso",
      text: "Agrega el nombre de la actividad",
      icon: "warning",
      confirmButtonText: "Aceptar",
      confirmButtonColor: "#9b9b9b",
    });
    // alert("Agrega el nombre de la actividad");
    return false;
  }
  if ($("#orden1").val() == "") {
    Swal.fire({
      title: "Aviso",
      text: "Agrega un orden",
      icon: "warning",
      confirmButtonText: "Aceptar",
      confirmButtonColor: "#9b9b9b",
    });
    // alert("Agrega un orden");
    return false;
  }

  // if ($("#resultado1").val() == "Cuantitativo" && $("#porcentaje").val() === "") {
  //   alert("Agrega el porcentaje");
  //   return false;
  // }

  if ($("#tipo1").val() == "Evaluación" && $("#review_id").val() === null) {
    Swal.fire({
      title: "Aviso",
      text: "Agrega una evaluación",
      icon: "warning",
      confirmButtonText: "Aceptar",
      confirmButtonColor: "#9b9b9b",
    });
    // alert("Agrega una evaluación");
    return false;
  }

  var tipovideo = document.getElementById("tipovideo1").value;
  var video = document.getElementById("video1").value;
  if (video != "") {
    if (tipovideo === "0" && $("#tipo1").val() != "Evaluacion") {
      // Verificar si el video es un enlace de YouTube
      if (!esEnlaceYouTube(video)) {
        Swal.fire({
          title: "Aviso",
          text: "El enlace del video debe ser de YouTube",
          icon: "warning",
          confirmButtonText: "Aceptar",
          confirmButtonColor: "#9b9b9b",
        });
        // alert("El enlace del video debe ser de YouTube.");
        return false;
      }
    }
    if (tipovideo === "1" && $("#tipo1").val() != "Evaluacion") {
      // Verificar si el video es un enlace de YouTube
      if (!esEnlaceRepositorio(video)) {
        Swal.fire({
          title: "Aviso",
          text: "El enlace del video debe ser del repositorio",
          icon: "warning",
          confirmButtonText: "Aceptar",
          confirmButtonColor: "#9b9b9b",
        });
        // alert("El enlace del video debe ser del Repositorio");
        return false;
      }
    }

    // tipovideo === "2" (Otros) no requiere validación, cualquier link es válido
  }

  var archivo = document.getElementById("adjunto1");
  var tipoArchivo = $("#tipo_archivo1").val();
  var adjuntoUrl = $("#adjunto_url1").val();
  var tipoActividad = $("#tipo1").val();
  var esWBT = (tipoActividad === "Actividad WBT" || tipoActividad === "Evaluacion WBT");
  // console.log(archivo.files[0]);

  if ($("#instrucciones1").val() == "") {
    Swal.fire({
      title: "Aviso",
      text: "Agrega las instrucciones",
      icon: "warning",
      confirmButtonText: "Aceptar",
      confirmButtonColor: "#9b9b9b",
    });
    // alert("Agrega las instrucciones");
    return false;
  }

  // if (archivo.files[0] === undefined) {
  //   Swal.fire({
  //       title: "Sin archivo adjunto",
  //       text: "No has adjuntado ningún archivo a esta actividad, ¿desea continuar?",
  //       icon: "warning",
  //       showCancelButton: true,
  //       confirmButtonText: "Sí, continuar",
  //       cancelButtonText: "Cancelar",
  //       confirmButtonColor: "#9b9b9b",
  //       cancelButtonColor: "#d33"
  //   }).then((result) => {
  //       if (result.isConfirmed) {
  //           // Si el usuario confirma, continúa con el flujo
  //           formData.append("adjunto1", archivo.files[0]);
  //       } else {
  //           // Si el usuario cancela, detén la ejecución
  //           return false;
  //       }
  //   });
  // } else {
  //     formData.append("adjunto1", archivo.files[0]);
  // }

  // Validación especial para WBT
  if (esWBT) {
    if (archivo.files[0] === undefined) {
      Swal.fire({
        title: "Aviso",
        text: "Para actividades WBT es obligatorio adjuntar un archivo .zip",
        icon: "warning",
        confirmButtonText: "Aceptar",
        confirmButtonColor: "#9b9b9b",
      });
      return false;
    }

    // Validar que sea un archivo .zip
    var nombreArchivo = archivo.files[0].name;
    var extension = nombreArchivo.split('.').pop().toLowerCase();

    if (extension !== 'zip') {
      Swal.fire({
        title: "Aviso",
        text: "Para actividades WBT el archivo debe ser .zip",
        icon: "warning",
        confirmButtonText: "Aceptar",
        confirmButtonColor: "#9b9b9b",
      });
      return false;
    }

    formData.append("adjunto1", archivo.files[0]);
  } else {
    // Validación normal para actividades no-WBT
    if (tipoArchivo === "0" && archivo.files[0] === undefined) {
      const result = await Swal.fire({
        title: "No has adjuntado ningún archivo a esta actividad",
        text: "¿Desea continuar?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, continuar",
        confirmButtonColor: "#9b9b9b",
        cancelButtonText: "No, cancelar",
        cancelButtonColor: "#FF0000",
      });

      if (!result.isConfirmed) {
        return false; // Si no se confirma, no se continúa
      }
    } else if (tipoArchivo === "0" && archivo.files[0]) {
      formData.append("adjunto1", archivo.files[0]);
    } else if (tipoArchivo === "1" && !adjuntoUrl) {
      const result = await Swal.fire({
        title: "No has seleccionado un archivo del repositorio",
        text: "¿Desea continuar?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, continuar",
        confirmButtonColor: "#9b9b9b",
        cancelButtonText: "No, cancelar",
        cancelButtonColor: "#FF0000",
      });

      if (!result.isConfirmed) {
        return false;
      }
    }
  }

  // if (archivo.files[0] === undefined) {
  //   if (
  //     !confirm(
  //       "No has adjuntado ningún archivo a esta actividad, \n ¿desea continuar?"
  //     )
  //   ) {
  //     return false;
  //   }
  // } else {
  //   formData.append("adjunto1", archivo.files[0]);
  // }

  $(".btn").attr("disabled", true);
  $.ajax({
    url: "controllers/ac_modulo.php",
    type: "post",
    dataType: "json",
    data: formData,
    cache: false,
    contentType: false,
    processData: false,
  }).done(function (data) {
    $(".btn").attr("disabled", false);
    if (data.error) {
      Swal.fire({
        title: data.msj,
        icon: "success",
        confirmButtonText: "Aceptar",
        confirmButtonColor: "#9b9b9b",
      });
    } else {
      Swal.fire({
        icon: "success",
        title: "Actividad completada exitosamente",
        showConfirmButton: false,
        timer: 1500,
      });

      location.reload();
    }
  });

  // .done(function (data) {
  // $(".btn").attr("disabled", false);
  // if (data.error) {
  //   Swal.fire({
  //     text: data.msj,
  //     icon: "success",
  //     confirmButtonText: "Aceptar",
  //     confirmButtonColor: '#9b9b9b'
  //   });
  //   // notyfy({
  //   //   text: data.msj,
  //   //   type: "alert", // alert|error|success|information|warning|primary|confirm
  //   // });
  // } else {
  //   // Crear un contenedor para el mensaje
  //   const successMessage = document.createElement("div");
  //   successMessage.textContent = "Actividad modificada exitosamente";
  //   successMessage.style.position = "fixed";
  //   successMessage.style.top = "0";
  //   successMessage.style.left = "0";
  //   successMessage.style.width = "100%";
  //   successMessage.style.backgroundColor = "#4caf50"; // Color de fondo verde
  //   successMessage.style.color = "#fff"; // Texto blanco
  //   successMessage.style.textAlign = "center";
  //   successMessage.style.padding = "10px";
  //   successMessage.style.fontSize = "15px";
  //   successMessage.style.zIndex = "10000"; // Asegura que esté encima de otros elementos
  //   successMessage.style.opacity = "0"; // Inicialmente invisible
  //   successMessage.style.transition = "opacity 1s ease"; // Transición suave para aparecer y desaparecer

  //   // Añadir el mensaje al body
  //   document.body.appendChild(successMessage);

  //   // Iniciar la animación para aparecer suavemente
  //   setTimeout(() => {
  //     successMessage.style.opacity = "1"; // Hacerlo visible suavemente
  //   }, 10); // Retraso mínimo para aplicar la transición

  //   // Mantener el mensaje visible durante 3 segundos
  //   setTimeout(() => {
  //     // Luego de 3 segundos, comienza a desaparecer
  //     successMessage.style.opacity = "0";
  //   }, 7000);

  //   // Eliminar el mensaje completamente después de la transición (5 segundos)
  //   setTimeout(() => {
  //     successMessage.remove();
  //   }, 7000);

  //   location.reload();
  // }
});

function seleccionarOpcion(valor) {
  document.getElementById("tipovideo").value = valor;

  // Intentar con los elementos del formulario normal
  let youtubeInput = document.getElementById("youtube_input");
  let repositorioSelects = document.getElementById("repositorio_selects");
  let selectCurso = '#search_curso';
  let selectArchivo = '#select_archivo';

  // Si no existen, intentar con los del formulario MFR
  if (!youtubeInput) {
    youtubeInput = document.getElementById("youtube_input_mfr");
    repositorioSelects = document.getElementById("repositorio_selects_mfr");
    selectCurso = '.search-curso-mfr';
    selectArchivo = '.select-archivo-mfr';
  }

  const videoInput = document.getElementById("video");

  if (!youtubeInput || !repositorioSelects) {
    // Si no existen los elementos, solo cambiar el placeholder del input
    if (videoInput) {
      if (valor === 0) {
        videoInput.placeholder = "Link video YouTube";
      } else if (valor === 1) {
        videoInput.placeholder = "Link de Repositorio";
      } else if (valor === 2) {
        videoInput.placeholder = "Link de cualquier video";
      }
    }
    return;
  }

  if (valor === 0) {
    // Mostrar input de YouTube
    youtubeInput.style.display = "block";
    repositorioSelects.style.display = "none";
    if (videoInput) {
      videoInput.value = "";
      videoInput.placeholder = "Link video YouTube";
    }
  } else if (valor === 1) {
    // Mostrar selects de repositorio
    youtubeInput.style.display = "none";
    repositorioSelects.style.display = "block";

    // Inicializar búsqueda de cursos
    initRepositorioSelects(selectCurso, selectArchivo);
  } else if (valor === 2) {
    // Mostrar input para cualquier link (Otros)
    youtubeInput.style.display = "block";
    repositorioSelects.style.display = "none";
    if (videoInput) {
      videoInput.value = "";
      videoInput.placeholder = "Link de cualquier video";
    }
  }
}

// Función para inicializar los selects del repositorio
function initRepositorioSelects(selectorCurso = '#search_curso', selectorArchivo = '#select_archivo') {
  const TOKEN = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL2F1dG90cmFpbmFjYWRlbXkvcmVwb3NpdG9yaW9sbXMiLCJzdWIiOnsidXN1YXJpb2lkIjoxfSwiaWF0IjoxNzA5MjM5MDY5fQ.VKzfjfYkhtzM2xVKD-pWBUs7oI9N7d3a7yCaA0icSPE';

  const isMFR = selectorCurso.includes('mfr');
  const inputBusqueda = $(selectorCurso);
  const divResultados = isMFR ? $('.resultados-cursos-mfr') : $('#resultados_cursos');
  const selectArchivo = $(selectorArchivo);

  let timeoutBusqueda;
  let cursoSeleccionado = null;

  // Evento de búsqueda en el input
  inputBusqueda.off('input').on('input', function () {
    clearTimeout(timeoutBusqueda);
    const termino = $(this).val().trim();

    if (termino.length < 3) {
      divResultados.hide().empty();
      return;
    }

    timeoutBusqueda = setTimeout(function () {
      buscarCursos(termino);
    }, 300);
  });

  function buscarCursos(termino) {
    const url = `https://autotrainacademy.com/api_repositorio_lms/api/archivos/buscar-cursos?q=${encodeURIComponent(termino)}`;

    // Mostrar indicador de carga
    divResultados.html('<div style="padding: 12px; text-align: center; color: #666;"><i class="fa fa-spinner fa-spin"></i> Buscando...</div>').show();

    $.ajax({
      url: url,
      method: 'GET',
      headers: {
        'Authorization': 'Bearer ' + TOKEN,
        'Content-Type': 'application/json'
      },
      success: function (data) {
        mostrarResultados(data);
      },
      error: function (error) {
        console.error('Error al buscar cursos:', error);
        divResultados.css({
          'padding': '12px',
          'text-align': 'center',
          'background': 'white',
          'border': '1px solid #ddd',
          'border-radius': '4px'
        }).html('<div style="color: #dc3545;"><i class="fa fa-exclamation-circle"></i> Error al buscar cursos</div>').show();
      }
    });
  }

  function mostrarResultados(data) {
    divResultados.empty();

    // Aplicar estilos al contenedor de resultados
    divResultados.css({
      'position': 'absolute',
      'background': 'white',
      'border': '1px solid #ddd',
      'border-radius': '4px',
      'box-shadow': '0 2px 8px rgba(0,0,0,0.15)',
      'max-height': '300px',
      'overflow-y': 'auto',
      'z-index': '1000',
      'width': inputBusqueda.outerWidth() + 'px',
      'margin-top': '2px'
    });

    if (!data.data || data.data.length === 0) {
      divResultados.html('<div style="padding: 12px; color: #999; text-align: center;">No se encontraron cursos</div>').show();
      return;
    }

    data.data.forEach(function (item) {
      const cursoDiv = $('<div>')
        .css({
          'padding': '12px 15px',
          'cursor': 'pointer',
          'border-bottom': '1px solid #f0f0f0',
          'transition': 'background-color 0.2s'
        })
        .html('<strong style="color: #333; font-size: 14px;">' + item.curso.nombre + '</strong><br>' +
          '<small style="color: #666; font-size: 12px;">' + item.curso.numero_serie + '</small>')
        .hover(
          function () { $(this).css('background-color', '#f8f9fa'); },
          function () { $(this).css('background-color', 'white'); }
        )
        .on('click', function () {
          seleccionarCurso(item);
        });

      divResultados.append(cursoDiv);
    });

    // Remover border-bottom del último elemento
    divResultados.find('div:last').css('border-bottom', 'none');

    divResultados.show();
  }

  function seleccionarCurso(item) {
    cursoSeleccionado = item;
    inputBusqueda.val(item.curso.nombre);
    divResultados.hide();

    const divArchivos = isMFR ? $('.resultados-archivos-mfr') : $('#resultados_archivos');

    if (!item.archivos || item.archivos.length === 0) {
      selectArchivo.val('Este curso no tiene archivos')
        .css({
          'background-color': '#f5f5f5',
          'cursor': 'not-allowed'
        })
        .prop('readonly', true);
      return;
    }

    // Habilitar el input de archivos
    selectArchivo.val('Seleccione un archivo...')
      .css({
        'background-color': 'white',
        'cursor': 'pointer'
      })
      .prop('readonly', true);

    // Evento click en el input de archivos
    selectArchivo.off('click').on('click', function () {
      if (!item.archivos || item.archivos.length === 0) return;

      divArchivos.empty();

      // Aplicar estilos al contenedor de archivos
      divArchivos.css({
        'position': 'absolute',
        'background': 'white',
        'border': '1px solid #ddd',
        'border-radius': '4px',
        'box-shadow': '0 2px 8px rgba(0,0,0,0.15)',
        'max-height': '250px',
        'overflow-y': 'auto',
        'z-index': '1000',
        'width': selectArchivo.outerWidth() + 'px',
        'margin-top': '2px'
      });

      // Filtrar solo archivos MP4
      const archivosMp4 = item.archivos.filter(function (archivo) {
        return archivo.extension && archivo.extension.toLowerCase() === 'mp4';
      });

      if (archivosMp4.length === 0) {
        divArchivos.html('<div style="padding: 12px; color: #999; text-align: center;">No hay archivos MP4 disponibles</div>');
        divArchivos.show();
        return;
      }

      archivosMp4.forEach(function (archivo, index) {
        const archivoDiv = $('<div>')
          .css({
            'padding': '12px 15px',
            'cursor': 'pointer',
            'border-bottom': index < archivosMp4.length - 1 ? '1px solid #f0f0f0' : 'none',
            'transition': 'background-color 0.2s'
          })
          .html('<strong style="color: #333; font-size: 14px;">' + archivo.nombre + '</strong><br>' +
            '<small style="color: #666; font-size: 12px;">MP4 - ' + archivo.tipo + '</small>')
          .hover(
            function () { $(this).css('background-color', '#f8f9fa'); },
            function () { $(this).css('background-color', 'white'); }
          )
          .on('click', function () {
            selectArchivo.val(archivo.nombre);
            $('#video').val(archivo.ruta);
            divArchivos.hide();
          });

        divArchivos.append(archivoDiv);
      });

      divArchivos.show();
    });
  }

  // Ocultar resultados al hacer click fuera
  $(document).on('click', function (e) {
    const divArchivos = isMFR ? $('.resultados-archivos-mfr') : $('#resultados_archivos');

    if (!$(e.target).closest(inputBusqueda).length && !$(e.target).closest(divResultados).length) {
      divResultados.hide();
    }

    if (!$(e.target).closest(selectArchivo).length && !$(e.target).closest(divArchivos).length) {
      divArchivos.hide();
    }
  });
}

function seleccionarOpcion1(valor) {
  document.getElementById("tipovideo1").value = valor;

  let youtubeInput = document.getElementById("youtube_input1");
  let repositorioSelects = document.getElementById("repositorio_selects1");

  if (valor === 0) {
    // Mostrar input de YouTube
    youtubeInput.style.display = "block";
    repositorioSelects.style.display = "none";
    document.getElementById("video1").placeholder = "Link video YouTube";
  } else if (valor === 1) {
    // Mostrar selectores de repositorio
    youtubeInput.style.display = "none";
    repositorioSelects.style.display = "block";

    // Inicializar los selectores de repositorio si aún no se han inicializado
    if (!repositorioSelects.dataset.initialized) {
      initRepositorioSelects1('#search_curso1', '#select_archivo1');
      repositorioSelects.dataset.initialized = 'true';
    }
  } else if (valor === 2) {
    // Mostrar input para cualquier link (Otros)
    youtubeInput.style.display = "block";
    repositorioSelects.style.display = "none";
    document.getElementById("video1").placeholder = "Link de cualquier video";
  }
}

function esEnlaceYouTube(url) {
  // Expresión regular para verificar un enlace de YouTube
  var regex = /^(http(s)?:\/\/)?((w){3}.)?youtu(be|.be)?(\.com)?\/.+/;
  return regex.test(url);
}
function esEnlaceRepositorio(url) {
  // Expresión regular para verificar un enlace del Repositorio
  var regex = /^https?:\/\/repositoriolms\.s3\.amazonaws\.com\/.+\.mp4$/;
  return regex.test(url);
}

// Función para seleccionar tipo de adjunto (local o repositorio)
function seleccionarOpcionAdjunto(valor) {
  document.getElementById("tipo_archivo").value = valor;

  // Intentar con los elementos del formulario normal
  let adjuntoLocal = document.getElementById("adjunto_local");
  let adjuntoRepositorio = document.getElementById("adjunto_repositorio");
  let selectCurso = '#search_curso_adjunto';
  let selectArchivo = '#select_archivo_adjunto';

  // Si no existen, intentar con los del formulario MFR
  if (!adjuntoLocal) {
    adjuntoLocal = document.getElementById("adjunto_local_mfr");
    adjuntoRepositorio = document.getElementById("adjunto_repositorio_mfr");
    selectCurso = '.search-curso-adjunto-mfr';
    selectArchivo = '.select-archivo-adjunto-mfr';
  }

  if (!adjuntoLocal || !adjuntoRepositorio) {
    return;
  }

  if (valor === 0) {
    // Mostrar input de archivo local
    adjuntoLocal.style.display = "block";
    adjuntoRepositorio.style.display = "none";
    document.getElementById("adjunto_url").value = "";
  } else {
    // Mostrar selects de repositorio
    adjuntoLocal.style.display = "none";
    adjuntoRepositorio.style.display = "block";

    // Inicializar búsqueda de archivos del repositorio
    initRepositorioAdjuntos(selectCurso, selectArchivo);
  }
}

// Función para inicializar los selects del repositorio para adjuntos (solo PDF)
function initRepositorioAdjuntos(selectorCurso = '#search_curso_adjunto', selectorArchivo = '#select_archivo_adjunto') {
  const TOKEN = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL2F1dG90cmFpbmFjYWRlbXkvcmVwb3NpdG9yaW9sbXMiLCJzdWIiOnsidXN1YXJpb2lkIjoxfSwiaWF0IjoxNzA5MjM5MDY5fQ.VKzfjfYkhtzM2xVKD-pWBUs7oI9N7d3a7yCaA0icSPE';

  const isMFR = selectorCurso.includes('mfr');
  const inputBusqueda = $(selectorCurso);
  const divResultados = isMFR ? $('.resultados-cursos-adjunto-mfr') : $('#resultados_cursos_adjunto');
  const selectArchivo = $(selectorArchivo);

  let timeoutBusqueda;
  let cursoSeleccionado = null;

  // Evento de búsqueda en el input
  inputBusqueda.off('input').on('input', function () {
    clearTimeout(timeoutBusqueda);
    const termino = $(this).val().trim();

    if (termino.length < 3) {
      divResultados.hide().empty();
      return;
    }

    timeoutBusqueda = setTimeout(function () {
      buscarCursos(termino);
    }, 300);
  });

  function buscarCursos(termino) {
    const url = `https://autotrainacademy.com/api_repositorio_lms/api/archivos/buscar-cursos?q=${encodeURIComponent(termino)}`;

    // Mostrar indicador de carga
    divResultados.html('<div style="padding: 12px; text-align: center; color: #666;"><i class="fa fa-spinner fa-spin"></i> Buscando...</div>').show();

    $.ajax({
      url: url,
      method: 'GET',
      headers: {
        'Authorization': 'Bearer ' + TOKEN,
        'Content-Type': 'application/json'
      },
      success: function (data) {
        mostrarResultados(data);
      },
      error: function (error) {
        console.error('Error al buscar cursos:', error);
        divResultados.css({
          'padding': '12px',
          'text-align': 'center',
          'background': 'white',
          'border': '1px solid #ddd',
          'border-radius': '4px'
        }).html('<div style="color: #dc3545;"><i class="fa fa-exclamation-circle"></i> Error al buscar cursos</div>').show();
      }
    });
  }

  function mostrarResultados(data) {
    divResultados.empty();

    // Aplicar estilos al contenedor de resultados
    divResultados.css({
      'position': 'absolute',
      'background': 'white',
      'border': '1px solid #ddd',
      'border-radius': '4px',
      'box-shadow': '0 2px 8px rgba(0,0,0,0.15)',
      'max-height': '300px',
      'overflow-y': 'auto',
      'z-index': '1000',
      'width': inputBusqueda.outerWidth() + 'px',
      'margin-top': '2px'
    });

    if (!data.data || data.data.length === 0) {
      divResultados.html('<div style="padding: 12px; color: #999; text-align: center;">No se encontraron cursos</div>').show();
      return;
    }

    data.data.forEach(function (item) {
      const cursoDiv = $('<div>')
        .css({
          'padding': '12px 15px',
          'cursor': 'pointer',
          'border-bottom': '1px solid #f0f0f0',
          'transition': 'background-color 0.2s'
        })
        .html('<strong style="color: #333; font-size: 14px;">' + item.curso.nombre + '</strong><br>' +
          '<small style="color: #666; font-size: 12px;">' + item.curso.numero_serie + '</small>')
        .hover(
          function () { $(this).css('background-color', '#f8f9fa'); },
          function () { $(this).css('background-color', 'white'); }
        )
        .on('click', function () {
          seleccionarCurso(item);
        });

      divResultados.append(cursoDiv);
    });

    // Remover border-bottom del último elemento
    divResultados.find('div:last').css('border-bottom', 'none');

    divResultados.show();
  }

  function seleccionarCurso(item) {
    cursoSeleccionado = item;
    inputBusqueda.val(item.curso.nombre);
    divResultados.hide();

    const divArchivos = isMFR ? $('.resultados-archivos-adjunto-mfr') : $('#resultados_archivos_adjunto');

    if (!item.archivos || item.archivos.length === 0) {
      selectArchivo.val('Este curso no tiene archivos')
        .css({
          'background-color': '#f5f5f5',
          'cursor': 'not-allowed'
        })
        .prop('readonly', true);
      return;
    }

    // Habilitar el input de archivos
    selectArchivo.val('Seleccione un archivo...')
      .css({
        'background-color': 'white',
        'cursor': 'pointer'
      })
      .prop('readonly', true);

    // Evento click en el input de archivos
    selectArchivo.off('click').on('click', function () {
      if (!item.archivos || item.archivos.length === 0) return;

      divArchivos.empty();

      // Aplicar estilos al contenedor de archivos
      divArchivos.css({
        'position': 'absolute',
        'background': 'white',
        'border': '1px solid #ddd',
        'border-radius': '4px',
        'box-shadow': '0 2px 8px rgba(0,0,0,0.15)',
        'max-height': '250px',
        'overflow-y': 'auto',
        'z-index': '1000',
        'width': selectArchivo.outerWidth() + 'px',
        'margin-top': '2px'
      });

      // Filtrar archivos (todos excepto MP4)
      const archivosPermitidos = item.archivos.filter(function (archivo) {
        const ext = archivo.extension ? archivo.extension.toLowerCase() : '';
        return ext && ext !== 'mp4';
      });

      if (archivosPermitidos.length === 0) {
        divArchivos.html('<div style="padding: 12px; color: #999; text-align: center;">No hay archivos disponibles (excepto MP4)</div>');
        divArchivos.show();
        return;
      }

      archivosPermitidos.forEach(function (archivo, index) {
        const archivoDiv = $('<div>')
          .css({
            'padding': '12px 15px',
            'cursor': 'pointer',
            'border-bottom': index < archivosPermitidos.length - 1 ? '1px solid #f0f0f0' : 'none',
            'transition': 'background-color 0.2s'
          })
          .html('<strong style="color: #333; font-size: 14px;">' + archivo.nombre + '</strong><br>' +
            '<small style="color: #666; font-size: 12px;">' + (archivo.extension ? archivo.extension.toUpperCase() : '') + ' - ' + archivo.tipo + '</small>')
          .hover(
            function () { $(this).css('background-color', '#f8f9fa'); },
            function () { $(this).css('background-color', 'white'); }
          )
          .on('click', function () {
            selectArchivo.val(archivo.nombre);
            $('#adjunto_url').val(archivo.ruta);
            divArchivos.hide();
          });

        divArchivos.append(archivoDiv);
      });

      divArchivos.show();
    });
  }

  // Ocultar resultados al hacer click fuera
  $(document).on('click', function (e) {
    const divArchivos = isMFR ? $('.resultados-archivos-adjunto-mfr') : $('#resultados_archivos_adjunto');

    if (!$(e.target).closest(inputBusqueda).length && !$(e.target).closest(divResultados).length) {
      divResultados.hide();
    }

    if (!$(e.target).closest(selectArchivo).length && !$(e.target).closest(divArchivos).length) {
      divArchivos.hide();
    }
  });
}
