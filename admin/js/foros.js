$(document).ready(function () {
  $("#perfil").select2({
    placeholder: "Seleccione un Perfil",
    allowClear: true,
  });
  $("#trayectoria").select2({
    placeholder: "Seleccione una Trayectoria",
    allowClear: true,
  });
  $("#perfiledit").select2({
    placeholder: "Seleccione un Perfil",
    allowClear: true,
  });
  $("#trayectoriaedit").select2({
    placeholder: "Seleccione una Trayectoria",
    allowClear: true,
  });
  $("#pais").select2({
    placeholder: "Seleccione un país",
    allowClear: true,
    width: "100%",
    theme: "bootstrap-5"
  });

  $("#paisedit").select2({
    placeholder: "Seleccione un país",
    allowClear: true,
    width: "100%",
    theme: "bootstrap-5"
  });


  consultar_trayectorias();
  consultar_paises();
  consultar_perfiles();
  consultar_hilo();
});
//perfiles
function consultar_perfiles() {
  $.ajax({
    url: "controllers/foros_tutor_detalle.php",
    type: "POST",
    dataType: "JSON",
    data: { opcn: "consultar_perfiles" },
  })
    .done(function (data) {
      //console.log(data);

      let datos = "";
      for (var i = 0; i < data.length; i++) {
        datos +=
          '<option value = "' +
          data[i].perfil_id +
          '">' +
          data[i].perfil +
          "</option>";
      }
      $("#perfil").html(datos);
      $("#perfiledit").html(datos);
    })
    .fail(function () {
      console.log("error");
    });
}

function consultar_trayectorias() {
  $.ajax({
    url: "controllers/foros_tutor_detalle.php",
    type: "POST",
    dataType: "JSON",
    data: { opcn: "consultar_trayectorias" },
  })
    .done(function (data) {
      //console.log(data);
      let datos = "";
      for (var i = 0; i < data.length; i++) {
        datos +=
          '<option value="' +
          data[i].charge_id +
          '">' +
          data[i].charge +
          " </option>";
      }

      $("#trayectoria").html(datos);
      $("#trayectoriaedit").html(datos);
    })
    .fail(function () {
      console.log("error");
    });
}
function consultar_paises() {

  $.ajax({
    url: "controllers/foros_tutor_detalle.php",
    type: "POST",
    dataType: "JSON",
    data: { opcn: "consultar_paises" },
  })
    .done(function (data) {
      let opciones = '<option value="0">Seleccione un país</option>';
      for (let i = 0; i < data.length; i++) {
        opciones +=
          '<option value="' +
          data[i].region_id +
          '">' +
          data[i].region +
          "</option>";
      }

      $("#pais").empty().html(opciones);
      $("#paisedit").empty().html(opciones);
    })
    .fail(function () {
      console.log("Error al cargar países");
    });
}

$("#frm_hilo").submit(function (event) {
  /* Act on the event */
  event.preventDefault();
  //data = $(this).serializeArray()
  var data = [];
  data.push({ name: "titulo", value: $("#titulo").val() });
  data.push({ name: "descripcion", value: $("#descripcion").val() }); // Agregar descripción
  data.push({ name: "id_perfiles", value: $("#perfil").val() });
  data.push({ name: "id_trayectorias", value: $("#trayectoria").val() });
  data.push({ name: "pais", value: $("#pais").val() });
  data.push({ name: "opcn", value: "crear_hilo" });

  $.ajax({
    url: "controllers/foros_tutor_detalle.php",
    type: "POST",
    dataType: "JSON",
    data: data,
  })

    .done(function (data) {
      console.log(data);

      // Mostrar mensaje de confirmación con Swal.fire
      Swal.fire({
        icon: "success", // Icono de éxito
        title: "Foro creado exitosamente",
        confirmButtonColor: "#9b9b9b",
        heightAuto: false,
        confirmButtonText: "Aceptar"
      }).then((result) => {
        if (result.isConfirmed) {
          // Limpiar campos después de cerrar el modal
          $("#modal_crear").modal("hide");
          $("#titulo").val("");
          $("#descripcion").val("");
          $("#perfil").val("").trigger("change");
          $("#trayectoria").val("").trigger("change");

          // Redirigir o consultar el hilo
          window.location.href = "foro.php";
          consultar_hilo();
        }
      });
    })
    .fail(function () {
      // Mensaje de error si falla la petición Ajax
      Swal.fire({
        icon: "error",
        heightAuto: false,
        title: "Error al crear el foro",
        text: "Ocurrió un problema al intentar crear el foro. Inténtalo de nuevo más tarde.",
        confirmButtonText: "Aceptar",
        confirmButtonColor: "#9b9b9b"
      });
      console.log("error");
    });
});


// .done(function (data) {
//   console.log(data);
//   $("#modal_crear").modal("hide");
//   $("#titulo").val("");
//   $("#descripcion").val(""); // Limpiar campo de descripción
//   $("#perfil").val("").trigger("change");
//   $("#trayectoria").val("").trigger("change");
//   window.location.href = "foro.php";
//   consultar_hilo();
// })
// .fail(function () {
//   console.log("error");
// });
// });

function consultar_hilo() {
  $.ajax({
    url: "controllers/foros_tutor_detalle.php",
    type: "POST",
    dataType: "JSON",
    data: { opcn: "consultar_hilo" },
  })
    .done(function (data) {
      console.log(data);
      try {
        if (data.length === 0) {
          throw new Error("No tiene ningún foro asignado");
        }
        renderForos(data);
      } catch (error) {
        toastr.info(`${error.message}`, "Alerta");
      }
    })
    .fail(function () {
      console.log("error");
    });
}

function renderForos(foros) {
  console.log(foros);
  var html = "";
  let rol = $("#rol_id").data("value");
  console.log(rol);

  foros.forEach(function (key, idx) {
    var f = new Date(key.date_creation);
    var fecha = f.getDate() + "-" + (f.getMonth() + 1) + "-" + f.getFullYear();
    var imagen = key.image != "" ? key.image : "default.jpg";
    var editarButton = document.createElement('button');
    editarButton.className = 'btn btn-warning bt-xs lang editar-btn';
    editarButton.setAttribute('data-foro_id', key.foro_id);
    editarButton.innerHTML = '<i class="fa fa-pencil"></i> Editar';
    editarButton.addEventListener('click', function () {
      editar(key.foro_id);
    });

    var editar = rol == 'admin' ? editarButton.outerHTML : '';
    var descripcionHtml = "";
    if (key.descripcion && key.descripcion.trim() !== "" && key.descripcion != 'null') {
      descripcionHtml = `<p>${key.descripcion}</p>`;
    }

    var aux = `<div class="media innerAll inner-2x border-bottom margin-none">
      <div class="pull-left media-object" style="width:100px">
        <div class="text-center">
          <a href="ver_perfil.php?back=usuarios&id=${key.creador_id}" class="clearfix" target="_blank">
            <img src="../assets/images/usuarios/${key.image}" class="rounded-none" style="max-width: 70px"/>
          </a>
          <small class="text-small">Moderador</small>
        </div>
      </div>
      <div class="media-body">
        <span class="pull-right">Creado: <small class="label label-default">${fecha}</small></span>
        <h5><span class="lang" key="escribio">Escrito por:</span><a href="foros_tutor_detalle.php?foro_id=${key.foro_id}" class="text-primary">${key.first_name + " " + key.last_name}</a> </h5>
        <div class="row">
          <div class="col-md-9">
            <h4>${key.foro_name}</h4>
            ${descripcionHtml}
          </div>
          <div class="col-md-3">
            <a class="pull-left innerAll half " href="foros_tutor_detalle.php?foro_id=${key.foro_id}">
              <span class="img-responsive" style="width: 10px;" id="imgModal_Lanzamiento" title="${key.foro_name}">
              </span>
            </a>
          </div>
        </div>
        <small class="display-block text-muted">
          <a href="foros_tutor_detalle.php?foro_id=${key.foro_id}" class="btn btn-success lang" key="Entrar al foro"><i class="fa fa-angle-double-right"></i> Entrar al foro </a>
          ${editar}
        </small>
      </div>
    </div>`;
    html += aux;
  });
  $("#listado_post").html(html);
  General(); // FUNCION PARA CAMBIAR EL LENGUAJE
}

$(document).on('click', '.editar-btn', function () {
  var foro_id = $(this).data('foro_id');
  editar(foro_id);
});

function editar(foro_id) {
  $("#modal_editar").modal("show");
  $.ajax({
    url: "controllers/foros_tutor_detalle.php",
    type: "POST",
    dataType: "JSON",
    data: { opcn: "consult_hilo_forid", foro_id: foro_id },
  })
    .done(function (data) {
      //console.log('consulta')
      console.log(data);
      var trayectoria_id = [];
      var perfiledit = [];
      for (var i = 0; i < data.length; i++) {
        perfiledit.push(data[i].perfil_id);
        trayectoria_id.push(data[i].trayectoria_id);

        $("#tituloedit").val(data[i].foro_name);
        $("#descripcionedit").val(data[i].descripcion);
        $("#foro_id").val(data[i].foro_id);
        $("#paisedit").val(data[0].pais_id).trigger("change");

      }
      console.log(perfiledit);
      console.log(trayectoriaedit);
      $("#perfiledit").val(perfiledit).trigger("change");
      $("#trayectoriaedit").val(trayectoria_id).trigger("change");
    })
    .fail(function () {
      console.log("error");
    });
}

$("#frm_edit_hilo").submit(function (e) {
  e.preventDefault();
  var data = [];
  data.push({ name: "foro_id", value: $("#foro_id").val() });
  data.push({ name: "tituloedit", value: $("#tituloedit").val() });
  data.push({ name: "descripcionedit", value: $("#descripcionedit").val() });
  data.push({ name: "perfiledit", value: $("#perfiledit").val() });
  data.push({ name: "trayectoriaedit", value: $("#trayectoriaedit").val() });
  data.push({ name: "paisedit", value: $("#paisedit").val() });
  data.push({ name: "opcn", value: "editar_hilo" });
  // 		console.log($(foro_id).val());
  // return;
  $.ajax({
    url: "controllers/foros_tutor_detalle.php",
    type: "POST",
    dataType: "JSON",
    data: data,
  })
    .done(function (data) {
      //console.log('editado')
      //console.log(data);
      $("#modal_editar").modal("hide");
      consultar_hilo();
    })
    .fail(function () {
      console.log("error");
    });
});
