//importar todo el archivo Crud de la carpeta helpers
import Crud from "../../helpers/js/Crud.js";
import { Toas } from "../../helpers/js/Toas.js";
const urlParams = new URLSearchParams(window.location.search);
const course_id = urlParams.get("course_id");
const scheduleid = urlParams.get("schedule_id");

let contid;
//lo primero que se ejecuta
document.addEventListener("DOMContentLoaded", function (e) {
  buscar();
  e.preventDefault();
});

function listarAcordeon(course_id, sesion) {
  const zonaHoraria = Intl.DateTimeFormat().resolvedOptions().timeZone;
  let crud = new Crud(
    `app/controllers/Actividades_acordeon.php?opc=${course_id}&scheduleId=${sesion}&zona=${zonaHoraria}`,
  );
  crud.listar((res) => {
    console.log(res);
    if(res.data.length <= 0){
        console.log("No hay actividades para este curso y sesión.");
      return;
    }
    const primerElemento = res.data[0];
    const activityScheduleId = primerElemento.module;
    document.getElementById("Filtro").innerText = activityScheduleId;
    console.log(res);
    pintarActividad(res);
    
  });
}
function pintarActividad(res) {
  const ahora = new Date();
  const pad = (num) => num.toString().padStart(2, "0");
  const year = ahora.getFullYear();
  const month = pad(ahora.getMonth() + 1);
  const day = pad(ahora.getDate());
  const hours = pad(ahora.getHours());
  const minutes = pad(ahora.getMinutes());
  const seconds = pad(ahora.getSeconds());
  const formattedDate = `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;

  let acordeon = "";
  acordeon += `<div class="accordion accordion-flush" id="accordionFlushExample">`;
  let x = 1;
  let total = 0;
  let rea = 0;
  let pen = 0;

  let tituloCheckbox = `
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
  <div style="display: flex; gap: 5px; justify-content: flex-end; padding-right: 60px; width: 100%;">
      <strong style="font-size: 14px; display: block;">Guía del estado actividades:</strong>
      <div style="width: 20px; height: 20px; background-color: #5cb24d; border-radius: 50%;"></div><p>No disponible</p>
      <div style="width: 20px; height: 20px; background-color: #188afd; border-radius: 50%;"></div><p>Activa</p>
      <div style="width: 20px; height: 20px; background-color: #a2ccf5; border-radius: 50%;"></div><p>Vista</p>
      <div style="width: 20px; height: 20px; background-color: #9fa5aa; border-radius: 50%;"></div><p>Cerrada</p>
      <div style="width: 20px; height: 20px; background-color: #f3445c; border-radius: 50%;"></div><p>Vencida</p>
  </div>

  <div style="text-align: center;">
      <strong style="font-size: 14px; display: block;">Actividades</strong>
      <strong style="font-size: 14px; display: block;">realizadas</strong>
  </div>
</div>
`;

  acordeon = tituloCheckbox + acordeon;

  res.data.forEach((el, i) => {
    let FechaInicio = el.desde < formattedDate ? 1 : 0;
    let fechaFin = el.hasta < formattedDate ? 1 : 0;

    let color = `<div style="width: 20px; height: 20px; background-color: ${el.color}; border-radius: 50%;"></div>`;
    
    // Detectar si la actividad es SCORM (WBT)
    let esActividadSCORM = (el.tipo === 'Actividad WBT' || el.tipo === 'Evaluacion WBT');
    
    // Construir enlace de guía o visor SCORM
    let adjuntoGuia;
    if (el.adjunto) {
        if (esActividadSCORM && el.archivo_inicio) {
            // Para SCORM: abrir visor estudiante
            let urlScorm = `../assets/actividades/${el.adjunto}/${el.archivo_inicio}`;
            let urlVisor = `visor_scorm_estudiante.php?activity_schedule_id=${el.activity_schedule_id}&url=${encodeURIComponent(urlScorm)}&titulo=${encodeURIComponent(el.activity)}`;
            adjuntoGuia = `<p style="display: inline-block;"><strong>GUIA: </strong><a href="${urlVisor}" style="font-size: 14px; color: #667eea !important; text-decoration: underline;" target="_blank"><i class="fa fa-graduation-cap"></i> Abrir actividad SCORM</a></p>`;
        } else {
            // Para archivos normales
            adjuntoGuia = `<p style="display: inline-block;"><strong>GUIA: </strong><a href="../assets/actividades/${el.adjunto}" style="font-size: 14px; color: #2572a8 !important; text-decoration: underline;" target="_blank">Ir a la guía</a></p>`;
        }
    } else {
        adjuntoGuia = `<p><strong>GUIA: </strong>Sin guía</p>`;
    }
    
    let adjuntoEntrega = el.archivo
      ? `<p style="display: inline-block;"><strong>ADJUNTO: </strong><a href="../assets/actividades_usuarios/${el.archivo}" style="font-size: 14px; color: #2572a8 !important; text-decoration: underline;" target="_blank">Ir al archivo</a><p>`
      : `<p><strong>ADJUNTO: </strong>Sin adjunto<p>`;
    let porcentaje =
      el.porcentaje > 0
        ? `<p style="margin-right:10px;"><strong>PORCENTAJE:</strong> ${el.porcentaje}</p>`
        : `<p><strong>PORCENTAJE: </strong>No calificable<p>`;
    let comentarioProf = el.coments_teacher
      ? `<p style="margin-right:10px;"><strong>COMENTARIOS PROFESOR:</strong> ${el.coments_teacher}</p>`
      : `<p><strong>COMENTARIOS PROFESOR: </strong>Sin comentario<p>`;
    
    // Detectar si comentarios es JSON (datos SCORM)
    let comentarioAlumno;
    if (el.comentarios) {
        let isJSON = false;
        try {
            if (el.comentarios.trim().startsWith('{')) {
                let datosScorm = JSON.parse(el.comentarios);
                isJSON = true;
                
                // Formatear datos SCORM en tabla
                let puntuacion = datosScorm['cmi.core.score.raw'] || datosScorm['cmi.score.raw'] || 'N/A';
                let tiempoSesion = datosScorm['cmi.core.session_time'] || datosScorm['cmi.session_time'] || 'N/A';
                let ultimaActualizacion = datosScorm['last_update'] || 'N/A';
                
                comentarioAlumno = `
                    <div style="margin-top: 10px;">
                        <p style="margin-right:10px;"><strong>DATOS SCORM DE LA ACTIVIDAD:</strong></p>
                        <table style="border-collapse: collapse; width: 100%; max-width: 600px; margin-top: 5px;">
                            <tr style="border: 1px solid #ddd;">
                                <td style="padding: 8px; background-color: #f2f2f2; font-weight: bold; width: 50%;">Puntuación</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">${puntuacion}</td>
                            </tr>
                            <tr style="border: 1px solid #ddd;">
                                <td style="padding: 8px; background-color: #f2f2f2; font-weight: bold;">Tiempo de sesión</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">${tiempoSesion}</td>
                            </tr>
                            <tr style="border: 1px solid #ddd;">
                                <td style="padding: 8px; background-color: #f2f2f2; font-weight: bold;">Última actualización</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">${ultimaActualizacion}</td>
                            </tr>
                        </table>
                    </div>`;
            }
        } catch (e) {
            // No es JSON válido, continuar normal
        }
        
        if (!isJSON) {
            comentarioAlumno = `<p style="margin-right:10px;"><strong>COMENTARIOS ALUMNO:</strong> ${el.comentarios}</p>`;
        }
    } else {
        comentarioAlumno = `<p><strong>COMENTARIOS ALUMNO: </strong>Sin comentario<p>`;
    }
    
    let nota = el.resultado
      ? `<p style="margin-right:10px;"><strong>NOTA:</strong> ${el.resultado}</p>`
      : `<p><strong>NOTA: </strong>Sin calificar</p>`;
      const intentosRestantes = parseInt(el.intentos) - parseInt(el.intentos_user || 0);
       let infoIntentos = `<p><strong>INTENTOS:</strong> ${el.intentos_user || 0} de ${el.intentos} utilizados (${intentosRestantes} restantes)</p>`;
    // Nueva validación para `link`
    let link = "";
    if (FechaInicio === 1 && fechaFin === 0) {
      // Dentro del rango de fechas
      if (el.teacher_id && el.teacher_id != 0) {
        link = `<p><strong>Nota:</strong> Actividad calificada.</p>`;
      } else {
        if (el.link && el.link !== "" && el.asistio == "SI") {
          link = `
                  <a style="color: black; text-decoration: underline; font-size: 12px;" href="${el.link}">
                      <span class="btn btn-success" style="border-radius: 5px;">
                          <strong><i class="fa fa-eye"> VER</i></strong>
                      </span>
                  </a>`;
        } else {
          link = `<p><strong>Nota:</strong> No hay enlace disponible para esta actividad.</p>`;
        }
      }
    } else if (FechaInicio === 0) {
      link = `<p><strong>Nota:</strong> La actividad aún no está disponible para esta fecha.</p>`;
    } else {
      link = `<p><strong>RESPONDER:</strong> La fecha límite de esta actividad ha vencido.</p>`;
    }

    let realizado =
      el.realizado == 1
        ? `<button style="background: #abafb2" id="btnacordeon${x}" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne${i}" aria-expanded="false" aria-controls="flush-collapseOne${i}">`
        : `<button style="background: #79797a" id="btnacordeon${x}" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne${i}" aria-expanded="false" aria-controls="flush-collapseOne${i}">`;

    acordeon += `
      <div class="accordion-item" data-idactivity="${el.activities_user_id}">
          <h2 class="accordion-header d-flex align-items-center justify-content-between" id="flush-headingOne${i}">
              ${realizado}
              <p style="margin-right:10px; color:#ffffff"><strong>MODULO:</strong> ${el.module}</p> 
              <p style="color:#ffffff"><strong>ACTIVIDAD</strong> ${el.orden}: ${el.activity}</p>
              </button>
              <div class="d-flex align-items-center ms-3" style="gap: 5px;">
                  ${color}
                   <form id="myForm">
                      <div class="form-check form-switch m-1px p-1px">
                          <label id="checkbox" class="form-check-label visually-hidden" for="flexSwitchCheckDefault">Realizada</label>
                          <input class="form-check-input" type="checkbox" data-contid="${i}" data-act="${el.activity_schedule_id}" data-inv="${el.invitation_id}" data-x="${x}" data-idactivity="${el.activities_user_id}" ${el.chequeado === "1" ? "checked" : ""} id="flexSwitchCheckDefault">
                      </div>
                  </form>
              </div>
          </h2>
          <div id="flush-collapseOne${i}" class="accordion-collapse collapse" aria-labelledby="flush-headingOne${i}" data-bs-parent="#accordionFlushExample">
              <div class="accordion-body" id="colorexp">
                  <p style="margin-right:10px; display: inline-block;"><strong>DESDE:</strong> ${el.desde}</p>
                  <p style="display: inline-block;"><strong>HASTA:</strong> ${el.hasta}</p><br>
                  ${porcentaje}
                  ${comentarioProf}
                  ${comentarioAlumno}
                  ${adjuntoGuia}
                  ${adjuntoEntrega}
                  ${nota}
                  ${infoIntentos}
                  ${link}
              </div>
          </div>
      </div>`;
    x++;
    total++;
    if (el.realizado == 1) {
      rea++;
    } else {
      pen++;
    }
  });

  document.getElementById("totalActividadesValor").innerText = total;
  document.getElementById("actividadesRealizadasValor").innerText = rea;
  document.getElementById("actividadesSinRealizarValor").innerText = pen;

  acordeon += `</div>`;
  $("#acordeon").html(acordeon);
  // Delegación de eventos para manejar el evento onchange de los checkboxes
  document
    .querySelector("#acordeon")
    .addEventListener("change", function (event) {
      if (event.target && event.target.matches('input[type="checkbox"]')) {
        checkRealizado(event);
      }
    });
}

function buscar() {
  let crud = new Crud("app/controllers/Actividades_acordeon.php");
  crud.listar((res) => {
    if (res.length <= 0) {
      return;
    }

    let cur = '<option value="">Seleccione un curso</option>';
    cur += res.data
      .map((m) => {
        return `<option value="${m.course_id}" data-sesion="${m.sesion}">SESION-${m.sesion}  ${m.course}</option>`;
      })
      .join(" ");

    document.getElementById("selectCurso").innerHTML = cur;
    $("#selectCurso").select2();
  });
}

document
  .getElementById("frmBuscarActividades")
  .addEventListener("submit", (e) => {
    e.preventDefault();
    const select = document.getElementById("selectCurso");

    if (!select) {
      console.error("No se encontró el elemento selectCurso");
      return;
    }

    const curso_id = select.value;
    const sesion =
      select.options[select.selectedIndex].getAttribute("data-sesion");

    listarAcordeon(curso_id, sesion);
  });

/**document
  .getElementById("frmBuscarActividades")
  .addEventListener("submit", (e) => {
    e.preventDefault();

    let curso_id = document.getElementById("selectCurso").value;
    let sesion =
      select.options[select.selectedIndex].getAttribute("data-sesion");
    listarAcordeon(curso_id, sesion);
  });
//@ jorge bonett */

function checkRealizado(event) {
  const checkbox = event.target;
  const idActividad = checkbox.getAttribute("data-act");
  const estado = checkbox.checked ? 1 : 0;
  let datos = {};
  datos.idActividad = idActividad;
  datos.estado = estado;
  let crud = new Crud(`app/controllers/Actividades_acordeon.php`);
  crud.crear(datos, (res) => {
    let { error, mensaje } = res;
    Toas("success", error, mensaje);
  });
}
