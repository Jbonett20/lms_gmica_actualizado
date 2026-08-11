$(document).on("ready", function () {
  $("#selColor").css("background-color", $("#selColor").val());
  confirmaSeleccionados();
  let tipoCurso = "";
  let colorSeleccionado = "";
  if ($("#calendar_asignaciones").length) {
    cargarCalendario(tipoCurso, colorSeleccionado);
  }
  if ($("#calendar_dash_ins").length) {
    $("#calendar_dash_ins").fullCalendar({
      //lang: 'es',
      header: {
        left: "prev,next today",
        center: "title",
        right: "month,agendaWeek,agendaDay",
      },
      editable: false,
      droppable: false,
      events: rootPath + "/admin/ajax/calendar_asignaciones.php?opcn=ins",
      loading: function (bool) {
        if (bool) $("#loading").show();
        else $("#loading").hide();
      },
      eventRender: function (event, element) {
        element.qtip({
          //content: event.description,
          content: {
            text: event.description,
            title: {
              text: event.title,
            },
          },
          style: { classes: "qtip-rounded qtip-" + event.color },
          hide: {
            fixed: true, // Helps to prevent the tooltip from hiding ocassionally when tracking!
          },
          position: {
            my: "bottom center",
            at: "top center",
          },
        });
      },
    });
  }
  // if ($('#calendar_dash_ins').length) {
  // 	$('#calendar_dash_ins').fullCalendar({
  // 		//lang: 'es',
  // 		header: {
  // 			left: 'prev,next today',
  // 			center: 'title',
  // 			right: 'month,agendaWeek,agendaDay'
  // 		},
  // 		editable: false,
  // 		droppable: false,
  // 		events: rootPath + "/admin/ajax/calendar_asignaciones.php?opcn=ins",
  // 		loading: function (bool) {
  // 			if (bool) $('#loading').show();
  // 			else $('#loading').hide();
  // 		},
  // 		eventRender: function (event, element) {
  // 			element.qtip({
  // 				//content: event.description,
  // 				content: {
  // 					text: event.description,
  // 					title: {
  // 						text: event.title
  // 					}
  // 				},
  // 				style: { classes: 'qtip-rounded qtip-' + event.color },
  // 				hide: {
  // 					fixed: true // Helps to prevent the tooltip from hiding ocassionally when tracking!
  // 				},
  // 				position: {
  // 					my: 'bottom center',
  // 					at: 'top center'
  // 				}
  // 			});
  // 		}
  // 	});
  // }
  $("#EnvResults").click(function () {
    Swal.fire({
      title: "¿Está seguro de almacenar la asignación?",
      // text: 'Esta acción no se puede deshacer.',
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#9b9b9b", // gris para el botón de aceptar
      cancelButtonColor: "#d33", // Rojo para el botón de cancelar
      confirmButtonText: "Aceptar",
      cancelButtonText: "Cancelar",
    }).then((result) => {
      if (result.isConfirmed) {
        GuardarAsignacion(); // Llama a la función si se confirma
      } else if (result.dismiss === Swal.DismissReason.cancel) {
        Swal.fire({
          title: "Cancelado",
          text: "Se ha cancelado la asignación.",
          icon: "error",
          confirmButtonText: "Aceptar",
          confirmButtonColor: "#9b9b9b",
        });
      }
    });
  });

  // $('#EnvResults').click(function () {
  // 	notyfy({
  // 		text: 'Esta seguro de almacenar la asignación',
  // 		type: 'confirm',
  // 		dismissQueue: true,
  // 		layout: 'top',
  // 		buttons: ([{
  // 			addClass: 'btn btn-success btn-small btn-icon glyphicons ok_2',
  // 			text: '<i></i> Aceptar',
  // 			onClick: function ($notyfy) {
  // 				$notyfy.close();
  // 				GuardarAsignacion();
  // 			}
  // 		}, {
  // 			addClass: 'btn btn-danger btn-small btn-icon glyphicons remove_2',
  // 			text: '<i></i> Cancelar',
  // 			onClick: function ($notyfy) {
  // 				$notyfy.close();
  // 				notyfy({
  // 					force: true,
  // 					text: '<strong>Se ha cancelado la asignación<strong>',
  // 					type: 'error',
  // 					layout: 'top'
  // 				});
  // 			}
  // 		}])
  // 	});
  // });
  if (parseInt($("#Cant_cap").text()) <= 0) {
    desactiva_ck();
  }
  if ($("#dealer_id").attr("type") != "hidden") {
    $("#dealer_id").select2({
      placeholder: "Seleccione un estado",
      allowClear: true,
    });
  }
  $("#busqueda_pal").keyup(function () {
    var PalabraBusqueda = $("#busqueda_pal").val().toUpperCase();
    $(".reg_busqueda").each(function (index, element) {
      if (PalabraBusqueda != "") {
        var ElementText = $(element).text().toUpperCase();
        var index_del = ElementText.indexOf(PalabraBusqueda);
        if (index_del > 0) {
          $(element).show();
        } else {
          $(element).hide();
        }
      } else {
        $(element).show();
      }
    });
  });
  ValInicial();

  $("#boton_filtro").click(function () {
    var datos = {};
    datos.dealer_id = $("#dealer_id").val();
    datos.filtro = $("#busqueda_pal").val();
    datos.schedule_id = $("#schedule_id").val();
    datos.usuarios = listarUsuarios();
    datos.opcn = "buscar";
    //console.log( datos );
    $.post(
      "controllers/asignaciones.php",
      datos,
      function (data) {
        $("#tablaUsuarios").append(data);
        $(".nuevos").bootstrapSwitch();
        if (parseInt($("#Cant_cap").text()) > 0) {
          activa_ck();
          activa_ck_sel();
        }
        $(".make-switch").removeClass("nuevos");
      },
      "html"
    );
  });
});

// Manejar clic en el botón de filtrar
$("#btnFiltrar").click(function () {
  tipoCurso = $("#tipoCurso").val();
  colorSeleccionado = $("#selColor").val();
  cargarCalendario(tipoCurso, colorSeleccionado);
});

$("#selColor").change(function () {
  colorSeleccionado = $(this).val();
  $(this).css("background-color", colorSeleccionado);
});

function cargarCalendario(tipoCurso, colorSeleccionado) {
  console.log("tipoCurso:", tipoCurso);
  console.log("colorSeleccionado:", colorSeleccionado);

  // Construir la URL dinámica
  let eventsUrl = rootPath + "/admin/ajax/calendar_asignaciones.php?opcn=asig";
  if (tipoCurso && tipoCurso !== "") {
    eventsUrl += "&tipoCurso=" + tipoCurso;
  }
  if (colorSeleccionado && colorSeleccionado !== "") {
    eventsUrl += "&colorSeleccionado=" + colorSeleccionado;
  }

  // Eliminar el calendario existente y sus eventos
  $("#calendar_asignaciones").fullCalendar("destroy");

  // Inicializar el calendario desde cero
  $("#calendar_asignaciones").fullCalendar({
    header: {
      left: "prev,next today",
      center: "title",
      right: "month,agendaWeek,agendaDay",
    },
    editable: false,
    droppable: false,
    events: eventsUrl,
    loading: function (bool) {
      if (bool) $("#loading").show();
      else $("#loading").hide();
    },
    eventRender: function (event, element) {
      element.qtip({
        content: {
          text: event.description,
          title: {
            text: event.title,
          },
        },
        style: { classes: "qtip-rounded qtip-" + event.color },
        hide: {
          fixed: true,
        },
        position: {
          my: "bottom center",
          at: "top center",
        },
      });
    },
  });
}

//====================================================================================
//Funciones globales
//====================================================================================
function listarUsuarios() {
  var elementos = document.getElementsByName("id");
  var usr = "0";
  for (var i = 0; i < elementos.length; i++) {
    usr += "," + elementos[i].value;
  }
  return usr;
}
function ValInicial() {
  var CantidadCapacidad = parseInt($("#Cant_cap").text());
  var CantidadSeleccionada = parseInt($("#Cant_sel").text());
  if (CantidadCapacidad > 0) {
    activa_ck();
  }
  if (CantidadSeleccionada > 0) {
    activa_ck_sel();
  }
}
var DataSeleccionados = [];

function confirmaSeleccionados() {
  $(".make-switch").each(function (index, element) {
    var id_el = $(element).prop("id");
    var nom_check = id_el.replace("Sw_", "");
    var CodAsg = nom_check.replace("ChkAsig", "");
    var CodAsg_agr = parseInt(CodAsg);
    if ($("#" + nom_check).prop("checked")) {
      DataSeleccionados[DataSeleccionados.length] = CodAsg_agr;
    }
  });
}
function activa_ck_sel() {
  $(".make-switch").each(function (index, element) {
    var idSw = $(element).attr("id");
    var idEl = idSw.substr(3);
    if ($("#" + idEl).prop("checked") != false) {
      $("#" + idSw).bootstrapSwitch("setActive", true);
      $("#" + idEl).attr("disabled", false);
    } else {
      //$('#'+idSw).bootstrapSwitch('setActive', false);
      //$("#"+idEl).attr("disabled", true);
    }
  });
}
function CheckAsigna(control, user_id) {
  if ($(control).prop("checked") == false) {
    //console.log($("#Cant_cap").text());
    if (parseInt($("#Cant_cap").text()) > 0) {
      activa_ck();
    }

    var cant_Activos = 0;
    $(".make-switch").each(function (index, element) {
      var idSw = $(element).attr("id");
      var idEl = idSw.substr(3);
      if ($("#" + idEl).prop("checked") != false) {
        cant_Activos = cant_Activos + 1;
      }
    });

    var cantidadOriginal = parseInt($("#Cant_capOriginal").val());
    var cantidad_capac = cantidadOriginal - cant_Activos;

    $("#Cant_sel").text(cant_Activos);
    $("#Cant_cap").text(cantidad_capac);

    var index_del = DataSeleccionados.indexOf(user_id);
    if (index_del > -1) {
      DataSeleccionados.splice(index_del, 1);
    }
    if (parseInt($("#Cant_cap").text()) <= 0) {
      desactiva_ck();
    } else {
      activa_ck();
    }
  }
  if ($(control).prop("checked")) {
    if (parseInt($("#Cant_cap").text()) <= 1) {
      desactiva_ck();
    }

    var cant_Activos = 0;
    $(".make-switch").each(function (index, element) {
      var idSw = $(element).attr("id");
      var idEl = idSw.substr(3);
      if ($("#" + idEl).prop("checked") != false) {
        cant_Activos = cant_Activos + 1;
      }
    });

    var cantidadOriginal = parseInt($("#Cant_capOriginal").val());
    var cantidad_capac = cantidadOriginal - cant_Activos;
    $("#Cant_sel").text(cant_Activos);
    $("#Cant_cap").text(cantidad_capac);

    DataSeleccionados[DataSeleccionados.length] = user_id;
  }
}
function desactiva_ck_ajax() {
  $(".make-switch").each(function (index, element) {
    var idSw = $(element).attr("id");
    var idEl = idSw.substr(3);
    if ($("#" + idEl).prop("checked") == false) {
      $("#" + idSw).bootstrapSwitch("setActive", false);
      $("#" + idEl).attr("disabled", true);
    }
  });
}
function desactiva_ck() {
  Swal.fire({
    title:
      "Ha llegado al número máximo de usuarios que puede asignar según el cupo del curso",
    icon: "info",
    confirmButtonText: "Aceptar",
    confirmButtonColor: "#9b9b9b",
  });
  $(".make-switch").each(function (index, element) {
    var idSw = $(element).attr("id");
    var idEl = idSw.substr(3);
    if ($("#" + idEl).prop("checked") == false) {
      $("#" + idSw).bootstrapSwitch("setActive", false);
      $("#" + idEl).attr("disabled", true);
    }
  });
}
function activa_ck() {
  $(".make-switch").each(function (index, element) {
    var idSw = $(element).attr("id");
    var idEl = idSw.substr(3);
    if ($("#" + idEl).attr("disabled") == "disabled") {
      $("#" + idSw).bootstrapSwitch("setActive", true);
      $("#" + idEl).attr("disabled", false);
    }
  });
}
function GuardarAsignacion() {
  $("#loading_asignacion").removeClass("hide");
  $("#EnvResults").prop("disabled", true);
  var data = new FormData();
  data.append("DataSeleccionados", DataSeleccionados.join(","));
  data.append("schedule_id", $("#schedule_id").val());
  data.append("dealer_id", $("#dealer_id").val());
  data.append("opcn", "GuardarSchedule");
  var url = "controllers/asignaciones.php";
  $.ajax({
    url: url,
    type: "post",
    contentType: false,
    data: data,
    processData: false,
    dataType: "json",
    cache: false,
    success: function (data) {
      $("#EnvResults").prop("disabled", false);
      if (!data.error) {
        Swal.fire({
          title: "Asignación completada exitosamente",
          icon: "success",
          confirmButtonText: "Aceptar",
          confirmButtonColor: "#9b9b9b",
        });
        // notyfy({
        // 	text: 'La asignación ha sido almacenada correctamente',
        // 	type: 'success' // alert|error|success|information|warning|primary|confirm
        // });
      } else {
        notyfy({
          text: data.message,
          type: data.tipo, // alert|error|success|information|warning|primary|confirm
        });
      }
      $("#loading_asignacion").addClass("hide");
    },
  });
}
$(document).ready(function () {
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
});

// Cerrar curso MFR
$("#Cerrar_MFR").click(function () {
  Swal.fire({
    title: "¿Estás seguro de Activar actividad o Terminar el curso?",
    text: "Esta acción no se puede deshacer.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#9b9b9b", // Botón de confirmar (gris)
    cancelButtonColor: "#d33", // Botón de cancelar (rojo)
    confirmButtonText: "Finalizar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      var datos = {};
      datos.schedule_id = $.getURL("schedule_id") || 0;
      datos.opcn = "finalizar_curso_MFR";

      $.ajax({
        url: "controllers/asignaciones.php?opcn=finalizar_curso_MFR",
        data: datos,
        type: "post",
        dataType: "json",
      })
        .done(function (data) {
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
              window.location.reload();
            });
          }
        })
        .always(function () {
          $("#finalizar").prop("disabled", false);
        });
    }
  });
});

// Cerrar curso VCT
$("#Cerrar_vct").click(function () {
  Swal.fire({
    title: "¿Estás seguro de Activar actividad o Terminar el curso?",
    text: "Esta acción no se puede deshacer.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#9b9b9b", // Botón de confirmar (gris)
    cancelButtonColor: "#d33", // Botón de cancelar (rojo)
    confirmButtonText: "Finalizar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      var datos = {};
      datos.schedule_id = $.getURL("schedule_id") || 0;
      datos.opcn = "finalizar_curso_vct";

      $.ajax({
        url: "controllers/asignaciones.php?opcn=finalizar_curso_vct",
        data: datos,
        type: "post",
        dataType: "json",
      })
        .done(function (data) {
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
              window.location.reload();
            });
          }
        })
        .always(function () {
          $("#finalizar").prop("disabled", false);
        });
    }
  });
});

// Asignación masiva
$("#btn_asignacion").click(function () {
	if (!confirm('¿Estas seguro de asignar todas estás cedulas?')) { return false; }

	var data = new FormData();

	if( $('#txt_asignacion').val().trim() == "" ){alert("Campo  vacio"); return;}

	data.append('cedulas', $('#txt_asignacion').val());
	data.append('schedule_id', $('#schedule_id').val());
	data.append('dealer_id', $('#dealer_id').val());
	data.append('opcn', 'cagaMasivaAsignaciones');
	var url = "controllers/asignaciones.php";
	$.ajax({
		url: url,
		type: 'post',
		contentType: false,
		data: data,
		processData: false,
		dataType: "json",
		cache: false,
		success: function (data) {
			$('#EnvResults').prop('disabled', false);
		/*  alert("La asignación ha sido almacenada correctamente");
		console.log(data); */ 
			if (!data.error) {
				notyfy({
					text: 'La asignación ha sido almacenada correctamente',
					type: 'success' // alert|error|success|information|warning|primary|confirm
				});
				/* alert("La asignación ha sido almacenada correctamente"); */
				
				setTimeout(() => {	
					location.reload()
				}, 3000);
			} else {
				notyfy({
					text: data.message,
					type: data.tipo // alert|error|success|information|warning|primary|confirm
				});
			}
			$('#loading_asignacion').addClass('hide'); 
		}
	});
});

$(document).on("click", '[data-target="#modalAsignados"]', function () {
  const scheduleId = $(this).data("schedule");
  $("#contenidoAsignados").html(
    '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Cargando empresas y usuarios...</p></div>'
  );

  fetch(
    `controllers/asignaciones.php?accion=obtenerEmpresasUsuarios&schedule_id=${scheduleId}`
  )
    .then((res) => res.json())
    .then((data) => {
      let html = "";

      if (data.length === 0) {
        html =
          '<div class="alert alert-warning text-center">No hay empresas ni usuarios asignados.</div>';
      } else {
        data.forEach((empresa) => {
          html += `
						<div class="card shadow-sm mb-4 border-0">
							<div class="card-header bg-dark text-white">
								<h4 class="mb-1">${empresa.dealer}</h4>
								<div class="small mt-2">
									<span class="badge bg-info me-1" style="color: #000000;">Total cupos:  ${empresa.max_size}</span>
									<span class="badge bg-success me-1">Asignados:  ${empresa.inscriptions}</span>
									<span class="badge bg-warning" style="color:rgb(255, 255, 255);">Disponibles:  ${empresa.disponibles}</span>
								</div>
							</div>
							<div class="card-body bg-light">
								<ul class="list-group list-group-flush ms-2">
					`;

          if (empresa.usuarios.length === 0) {
            html +=
              '<li class="list-group-item text-muted fst-italic">Sin usuarios asignados.</li>';
          } else {
            empresa.usuarios.forEach((usuario) => {
              html += `<li class="list-group-item">${usuario.first_name} ${usuario.last_name} - (${usuario.identification})-<small class="text-light opacity-75">(${usuario.headquarter})</small></li>`;
            });
          }

          html += `
								</ul>
							</div>
						</div>
					`;
        });
      }

      $("#contenidoAsignados").html(html);
    })
    .catch((err) => {
      console.error("Error:", err);
      $("#contenidoAsignados").html(
        '<div class="alert alert-danger text-center">Ocurrió un error al cargar los datos.</div>'
      );
    });
});

// ----------- --------------
