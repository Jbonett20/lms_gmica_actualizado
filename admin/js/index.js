import { SweeAlertConfirm } from "../helpers/js/SweeAlert.js";
/* pcabio de comentarios */
// cambio
/*Comentarios para la cortinilla
    var Timer_ImgLanza = setTimeout('Init_Lanzamiento()', 6500);
    var ImgLanza = ['Cortinilla_arte-01.png','Cortinilla_arte-02.png','Cortinilla_arte-03.png'];
    function Init_Lanzamiento(){
        var ImgLanzar = $('#ValImgSel_Lanzamiento').val();
        if(ImgLanzar==0){
            $('#ValImgSel_Lanzamiento').val(1);
            $("#imgModal_Lanzamiento").attr("src","../assets/gallery/modal/"+ImgLanza[1]);
        }else if(ImgLanzar==1){
            $('#ValImgSel_Lanzamiento').val(2);
            $("#imgModal_Lanzamiento").attr("src","../assets/gallery/modal/"+ImgLanza[2]);
        }else{
            $('#ValImgSel_Lanzamiento').val(0);
            $("#imgModal_Lanzamiento").attr("src","../assets/gallery/modal/"+ImgLanza[0]);
        }
        if( $("#modal-lanzamiento").attr('class') == "modal fade in" ){
            Timer_ImgLanza = setTimeout('Init_Lanzamiento()', 6500);
            console.log('Lanzando imagen cortina');
        }
    }
Comentarios para la cortinilla*/
var VerMasVarControl = 0;
let rolUserTeacher = document.getElementById('userRolid').value;
$(document).ready(function () {

  //   $('#Table_DatosTomados').DataTable({
  //     pagingType: "simple", // Configura el tipo de paginación a "simple"
  //     pageLength: 10, // Establece la cantidad de filas por página
  //     // Otras configuraciones y opciones de DataTables
  // });

  if ("#modal-streaming".length > 0) {
    $("#modal-streaming").modal("show");
  }
  $("#modal-datos").modal("show");
  $("#modal-lanzamiento").modal("show");
  $("#VerMasIndex").hide();
  $("#modal-lanzamiento").modal("show");
  if ($("#calendar_actual").length) {
    const zonaHoraria = Intl.DateTimeFormat().resolvedOptions().timeZone;
    console.log(zonaHoraria); 

    $("#calendar_actual").fullCalendar({
      eventClick: function (params) {
        return validarInscripcion(params);
      },
      lang: "es",
      header: {
        left: "prev,next ",
        center: "title",
        right: "",
      },
      editable: false,
      droppable: false,
      events: rootPath +`/admin/ajax/calendar_asignaciones.php?opcn=usr&timezone=${zonaHoraria}`,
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
        if (event.color === "#a2ccf5" || event.color ==="#188afd") {
          element.css("color", "#000");
        }
      },
    });
  }
  CursosEstudiante();
  programaciones_vencidas();
});
// $(function() {
//   var oMemTable = $('#Table_DataTomados').dataTable({
//       "bProcessing": true,
//       "bServerSide": true,
//       "sAjaxSource": "controllers/usuarios_all.php?action=getElementsAjax",
//       "sPaginationType": "bootstrap",
//       "sDom": "<'row separator bottom'<'col-md-5'T><'col-md-3'l><'col-md-4'f>r>t<'row'<'col-md-6'i><'col-md-6'p>>",
//       "aaSorting": [[ 0, "asc" ]],
//       "sScrollX": "100%",
//       "sScrollXInner": "100%",
//       "bScrollCollapse": true,
//       "oLanguage": {
//           "sLengthMenu": "Mostrando _MENU_ registros por pagina",
//           "sZeroRecords": "No hay registros",
//           "sInfo": "Mostrando _START_ a _END_ de _TOTAL_ registros",
//           "sInfoEmpty": "Mostrando 0 to 0 of 0 registros",
//           "sInfoFiltered": "",
//           "sEmptyTable": "No hay registros",
//           "sSearch": "Buscar",
//           "oPaginate":{
//               "sNext" : "Siguiente",
//               "sPrevious" : "Anterior",
//               "sFirst" : "Inicio",
//               "sLast" : "Fin"
//           }
//       }
//   });
// });


// Asumiendo que ya tienes una forma de abrir el modal, puedes usar openModal.

let currentPage = 1;
const itemsPerPage = 5;
let cursosData = [];

function renderTable(page) {
  let paginacion = document.getElementById('paginationControls');
  paginacion.style.display = 'block';
  const start = (page - 1) * itemsPerPage;
  const end = start + itemsPerPage;
  const paginatedCursos = cursosData.slice(start, end);

  const cursosHtml = paginatedCursos.map((e) => {
    let statusIcon = e.status == 1
      ? '<i class="fa fa-clock" style="color:red;font-size:20px;"></i>'
      : '<i class="fa fa-check-circle" style="color:#008000;font-size:20px;"></i>';

    return `<tr>
                    <td style="text-align: center; vertical-align: middle;">${e?.course}</td>
                    <td style="text-align: center; vertical-align: middle;">${e?.type}</td>
                    <td style="text-align: center;">
                        <a style="color: black; text-decoration: underline; font-size: 12px;" href="actividadesCurso.php?course_id=${e?.course_id}&schedule_id=${e?.schedule_id}">
                            <span class="btn btn-success btn-sm btn-mini" style="border-radius:5px;">Entrar</span>
                        </a>
                    </td>
                    <td style="text-align: center; vertical-align: middle;">${statusIcon}</td>
                </tr>`;
  }).join(" ");

  document.getElementById("bodyMisCursos").innerHTML = cursosHtml;
  document.getElementById("pageInfo").innerText = `Página ${page} de ${Math.ceil(cursosData.length / itemsPerPage)}`;
  document.getElementById("cant-regi").innerText = `${cursosData.length}`
  document.getElementById("prevPage").disabled = page === 1;
  document.getElementById("nextPage").disabled = page === Math.ceil(cursosData.length / itemsPerPage);
}

function CursosEstudiante() {
  $.ajax({
    type: "POST",
    url: "controllers/actividades.php",
    data: {
      opcn: "ctrCursos",
    },
    dataType: "JSON",
    success: function (data) {
      if (!data.cursos || data.cursos.length === 0) {
        return;
      }
      cursosData = data.cursos.sort((a, b) => b.status - a.status);
      renderTable(currentPage);
    },
  });
}

document.getElementById("prevPage").addEventListener("click", () => {
  if (currentPage > 1) {
    currentPage--;
    renderTable(currentPage);
  }
});

document.getElementById("nextPage").addEventListener("click", () => {
  if (currentPage < Math.ceil(cursosData.length / itemsPerPage)) {
    currentPage++;
    renderTable(currentPage);
  }
});





/* valida inscripciones recibe params que ya trae la data */

async function validarInscripcion(params) {
  // $('#calendar_actual').fullCalendar('refetchEvents');
  console.log("params", params);
  /* const ahora = new Date(); */
  const ahora = new Date();
  if (params.type === 'MFR') {
    return false;
  }
  if (params.tipo == "Actividad" && params.diagnostico =='NO') {

    if (params.url == "") {
      if (params.respondio == "SI") {
        SweetAlerMessages("info", "Alerta", "Ya respondiste esta actividad!");
        return;
      } else {
        if (params.tipo_actividad === "Actividad WBT" || params.tipo_actividad === "Evaluacion WBT") {
           // Abrir actividad SCORM en nueva ventana
           const urlScorm = params.urlScorm;
           const titulo = params.title || 'Actividad SCORM';
           const activityScheduleId = params.id;
           
           const urlVisor = `visor_scorm_estudiante.php?activity_schedule_id=${activityScheduleId}&url=${encodeURIComponent(urlScorm)}&titulo=${encodeURIComponent(titulo)}`;
           
           window.open(urlVisor, '_blank', 'width=1200,height=800');
           updateActivitisClick(params);
          return;
        }
        SweetAlerMessages("info", "Alerta", "Tiempo vencido, No respondiste esta actividad!");
        return;
      }
    } else {
      if (params.start) {
        const fechaInicio = new Date(params.start);

        if ((fechaInicio <= ahora) && params.cursofinalizado=="1") {
          // Validar si no asistió y no hay URL
          console.log('params', params);
          
          if (params.asistio == "No" && (!params.url || params.url === "")) {
            SweetAlerMessages("info", "Acceso restringido", "No puedes ver esta actividad porque no asististe al curso.");
            event.preventDefault();
            return;
          } else {
            // Verificar si es actividad SCORM
            if (params.tipo_actividad === "Actividad WBT" || params.tipo_actividad === "Evaluacion WBT") {
              const urlScorm = params.urlScorm;
              const titulo = params.title || 'Actividad SCORM';
              const activityScheduleId = params.id;
              
              const urlVisor = `visor_scorm_estudiante.php?activity_schedule_id=${activityScheduleId}&url=${encodeURIComponent(urlScorm)}&titulo=${encodeURIComponent(titulo)}`;
              
              window.open(urlVisor, '_blank', 'width=1200,height=800');
              updateActivitisClick(params);
              return;
            }
            
            // Para otras actividades
            updateActivitisClick(params);
            if (params.url) {
              window.location.href = params.url;
            }
          }
       
          return
          // Redirigir al URL
          // location.href = params.url;
          // Alternativamente, para abrir en una nueva pestaña, usa:
          // window.open(params.url, "_blank");
        } else {
          SweetAlerMessages("info", "Alerta", "La actividad aún no esta disponible.");
           event.preventDefault();
          return; // Asegúrate de que el flujo se detenga aquí
        }
      } else {
        SweetAlerMessages("info", "Alerta", "Fecha de inicio no definida.");
        return; // Asegúrate de que el flujo se detenga aquí
      }
    }
    return false;
  }

  if (params.tipo === "Actividad" && params.diagnostico === "SI") {
    const fechaInicial = new Date(params.fechaInicialCurso);
    const fechaActual = new Date();
    const diferenciaEnMilisegundos = fechaInicial - fechaActual;
    const diferenciaEnMinutos = diferenciaEnMilisegundos / 60000;

    if (diferenciaEnMinutos > 15) {
      SweetAlerMessages("info", "Alerta", "Usted puede realizar la evaluación de diagnóstico faltando 15 minutos.");
      event.preventDefault(); // Detiene la redirección
      return false;
    }

    if (diferenciaEnMinutos <= -15) {
      SweetAlerMessages("info", "Alerta", "Usted ya no puede realizar la evaluación de diagnóstico.");
      event.preventDefault(); // Detiene la redirección
      return false;
    }
    updateActivitisClick(params)
  }





  var ir = false;
  // console.log( "comparacion ",time_var > params.end, "time_var", time_var, "params.end", params.end );
  if (params.tipo == "circular") {
    ir = true;
  } else {
    let fechaInicial = new Date(params.start);
    //let fechaActual = new Date();
    let fechaActual = new Date();
    let diferenciaEnMilisegundos = fechaInicial - fechaActual;
    let diferenciaEnMinutos = diferenciaEnMilisegundos / 60000;



    if (params.finalizado == 1) {
      SweetAlerMessages("info", "Alerta", "El  curso ya finalizo!")
      return
    }

    if (params.type === 'ILT') {
      return;
    }
    if (diferenciaEnMinutos <= -20 && rolUserTeacher == 0) {
      const dates = {
        scheduleId: params.id
      };

      fetch("controllers/validateAsistencia.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify(dates)
      })
        .then(response => response.json())
        .then(data => {
          if (data.success === false) {
            SweetAlerMessages(
              "info",
              "Alerta",
              "El curso ya comenzó, el acceso ya no está permitido. Le recordamos que el acceso al curso es máximo 20 minutos después de la hora de inicio."
            );
            return;
          } else {
            window.open(params.urlEvento, '_blank');
          }
        })
        .catch(error => console.error("Error en la solicitud:", error));
      return;
    }


    if (diferenciaEnMinutos > 15 && rolUserTeacher == 0) {
      SweetAlerMessages("info", "Alerta", "Usted puede acceder al curso faltando 15 minutos.")
      return;
    }
    if (rolUserTeacher == 1) {
      window.open(params.urlEvento, '_blank');
      return;
    }
    const respuesta = await SweeAlertConfirm(
      "¿Esta seguro de marcar asistencia?",
      "Si, marcar",
      "Cancelar"
    );
    if (respuesta.isConfirmed) {
      agregarAsistencia(params);
    }

  }


  /* var cadena = params.urlEvento; // vct_detail.php?id=772&schedule=3800
  var aux = cadena.split("?"); //['vct_detail.php','id=772&schedule=3800']
  var pares = aux[1].split("&"); //['id=772','schedule=3800']
  var data = new FormData();
  var url = "controllers/virtualclass.php";
  for (var i = 0; i < pares.length; i++) {
    var parametro = pares[i].split("=");
    data.append(parametro[0], parametro[1]);
  } */


  function VerMas_Mostrar() {
    if (VerMasVarControl == 0) {
      $("#VerMasIndex").show();
      $("#btnVerMas_Index").html("Ver menos...");
      VerMasVarControl = 1;
    } else {
      $("#VerMasIndex").hide();
      $("#btnVerMas_Index").html("Ver más...");
      VerMasVarControl = 0;
    }
  }
  $(function () {
    var oMemTable_T = $("#Table_DataTomados").dataTable({
      sPaginationType: "bootstrap",
      sDom: "<'row separator bottom'>",
      aaSorting: [[0, "asc"]],
      sScrollX: "100%",
      sScrollXInner: "100%",
      bScrollCollapse: true,
      oLanguage: {
        sLengthMenu: "Mostrando _MENU_ Registros por página",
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
    $("#dateRangeFrom").bdatepicker({
      format: "yyyy-mm-dd",
      startDate: "1915-01-01",
    });
    $("#dateRangeTo").bdatepicker({
      format: "yyyy-mm-dd",
      startDate: "1915-01-01",
    });
  });

  (function ($) {
    $(window).on("load", function () {
      setTimeout(function () {
        $("#news-featured-2").owlCarousel({
          slideSpeed: 500,
          paginationSpeed: 600,
          navigation: true,
          autoPlay: 5000,
          items: 4,
          itemsCustom: [
            [0, 1],
            [450, 1],
            [600, 1],
            [700, 1],
            [880, 2],
            [1100, 2],
            [1200, 3],
            [1400, 4],
            [1600, 4],
          ],
          navigationText: ["Anterior", "Siguiente"],
        });
        $("#LoadingDisponibles").addClass("hide");
      }, 100);
      setTimeout(function () {
        $("#news-featured-2-1").owlCarousel({
          slideSpeed: 500,
          paginationSpeed: 600,
          navigation: true,
          autoPlay: 5000,
          items: 4,
          itemsCustom: [
            [0, 1],
            [450, 1],
            [600, 1],
            [700, 1],
            [880, 2],
            [1100, 2],
            [1200, 3],
            [1400, 4],
            [1600, 4],
          ],
          navigationText: ["Anterior", "Siguiente"],
        });
        $("#LoadingInscritos").addClass("hide");
      }, 100);
      setTimeout(function () {
        $("#banner-home").owlCarousel({
          slideSpeed: 500,
          paginationSpeed: 600,
          navigation: false,
          autoPlay: 5000,
          items: 1,
          navigationText: ["Anterior", "Siguiente"],
        });
      }, 100);
    });
  })(jQuery);
  /*
  23/11/2016
  Andres Vega
  Funcion para almacenar mediante AJAX el registro de un click a un banner
  */

  function stop_vid() {
    $("video")[0].pause();
  }
  function clickBanner(id) {
    $.ajax({
      url: "controllers/banners.php",
      data: { opcn: "click", id: id },
      type: "post",
    });
  } //fin funcion clickBanner

  /*Funciones para streaming*/
  /*var Interval_contador;
      var apiKey  = '45696832',
      sessionId   = '1_MX40NTY5NjgzMn5-MTQ4ODQwMTk3NzYxOH5MSnJLV1Y5SjNKbGh5RXFGazVIRkFBdVp-fg',
      token       = 'T1==cGFydG5lcl9pZD00NTY5NjgzMiZzaWc9Y2M2ODhiMzRjZGU0ZTFkODdjMDM2OTZhZjQ2NGU5MDM3YTdlNTE2NTpzZXNzaW9uX2lkPTFfTVg0ME5UWTVOamd6TW41LU1UUTRPRFF3TVRrM056WXhPSDVNU25KTFYxWTVTak5LYkdoNVJYRkdhelZJUmtGQmRWcC1mZyZjcmVhdGVfdGltZT0xNDg4NDAxOTkzJm5vbmNlPTAuMzEyODc0MTc4NDc0OTIyNyZyb2xlPXB1Ymxpc2hlciZleHBpcmVfdGltZT0xNDg4NDg4Mzky';
      var extensionId = 'ijgfggkmnahehfeimghpomadjmmkiphd';
      var ffWhitelistVersion; // = '36';
      var session = OT.initSession(apiKey, sessionId);
      session.connect(token, function(error) {
        if (error) {
          //alert('Error connecting to session: ' + error.message);
          return;
        }
        if($('#emisor_id').length){
          $('#imagenPreview').hide();
          var publisher = OT.initPublisher('camera-publisher',{
            width: '720px',
            height: '500px',
            insertMode: "append",
            name: 'Transmisión Jaime Gil',
            left: '86px'
          });
          session.publish(publisher);
          resizeTam();
        }
      });
      session.on('streamCreated', function(event) {
          $('#imagenPreview').hide();
          session.subscribe(event.stream, 'camera-subscriber', {
            width: '720px',
            height: '500px',
            insertMode: "append",
            name: 'Transmisión Jaime Gil',
            left: '86px'
          });
          resizeTam();
      });
      function resizeTam(){
          $(".OT_root").each(function (index,element) {
              $(element).css('left','85px');
              Interval_contador = setInterval(CuentaConectados,3000);
          });
      }
      function CuentaConectados(){
          var data = new FormData();
          data.append('opcn','CantConectados');
          var url = "controllers/index_streaming.php";
          $.ajax({
              url:url,
              type:'post',
              contentType:false,
              data:data,
              processData:false,
              dataType: "json",
              cache:false,
              success: function(data) {
                  var Cantidad_Conec = data.cantidad;
                  $('#ContadorVisitantes').html('Visitantes: '+Cantidad_Conec);
              }
          });
      }*/
  /*Funciones para streaming*/




  /**
   * @author Manuel Romero 
   * @description función sweet Alerts
   * @param {String}
   */
  function SweetAlerMessages(icon, title, message) {
    Swal.fire({
      icon: icon,
      title: title,
      text: message,
      confirmButtonColor: '#9b9b9b',
    })
  }


  function agregarAsistencia(params) {
    var data = new FormData();
    var url = "controllers/virtualclass.php";
    let tiempo = 0;
    var tiempo_enviar =
      params.start - new Date() > 0 ? params.start - new Date() : tiempo * -1;
    data.append("tiempo", tiempo_enviar);
    data.append("opcn", "inscripcion");
    data.append("schedule", params.id);
    data.append("id", params.course_id);
    $.ajax({
      url: url,
      type: "post",
      contentType: false,
      data: data,
      processData: false,
      dataType: "json",
      cache: false,
      async: false,
    })
      .done(function (data) {
        console.log('data', data);
        if (data.resultado !== "si") {
          notyfy({
            text: data.mensaje,
            type: "error",
          });
          return
        }
        //  ir = true;
        //  if (params.urlEvento) window.location.href = params.urlEvento;
        if (params.urlEvento) window.open(params.urlEvento, '_blank');
      })
      .fail(function () {
        notyfy({
          text: "Error intentando conectar con el servidor, verifique su sesión de usuario o conexión de internet.",
          type: "error",
        });
      });
    // return ir
  } // fin params.tipo curso

}
function updateActivitisClick(params) {
  /*  var urlParams = new URLSearchParams(window.location.search);
   const id = urlParams.get('id'); */
  $.ajax({
    type: "post",
    url: "controllers/actividades_click.php",
    data: { 'opcn': 'click', 'activityscheduleid': params.id },
    dataType: "json",
    success: function (response) {
      console.log(response);
    }
  });
}

//validar si ya tiene una asistencia para dejarlo volver a ingresar a la clase
function validadateAsistencia(params) {
  if (params.tipo == "curso" && params.type == "VCT") {
    $.ajax({
      type: "post",
      url: "controllers/validateAsistencia.php",
      data: { 'opcn': 'ver', 'scheduleId': params.id },
      dataType: "json",
      success: function (response) {
        return response;
      }
    });
  }

}

function programaciones_vencidas() {
  $.ajax({
    type: "POST",
    url: "controllers/programaciones.php",
    data: {
      opcn: "ctrProgramaciones",
    },
    dataType: "JSON",
    success: function (data) {
      console.log(data)
      if (data == "nada") {
        return
      }
      /* Swal.fire({
        icon: 'warning',
        title: 'Atencion',
        text: 'Una o mas programaciones estan llegando a la fecha limite para inscripcion',
        confirmButtonColor: '#3085d6',
      }) */
    },
  });

}
