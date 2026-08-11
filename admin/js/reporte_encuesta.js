$(document).ready(function () {
  $("#Selpais, #courseSel").select2();
  $("#encuesta_id").select2({
    placeholder: "Seleccione una encuesta",
    allowClear: true,
  });
  getEncuesta();

  //evento en el select de encuesta
  $("#encuesta_id").on("change", (e) => {
    let encuesta_id = e.target.value;
    let course_id = $("#courseSel");
    let pais_id = $("#Selpais");
    if (!encuesta_id) {
      // selec de cursos
      let course_id = $("#courseSel");
      course_id.empty();
      course_id.prop("disabled", true);
      course_id.val("").trigger("change");
      //select de pais
      let pais_id = $("#Selpais");
      pais_id.prop("disabled", true);
      pais_id.val("").trigger("change");
      return;
    }

    // selec de cursos
    course_id.prop("disabled", false);
    //select de pais
    pais_id.prop("disabled", false);
    getCurso(encuesta_id);
  });
  $("#courseSel").on("change", (e) => {
    let pais_id = $("#Selpais");
    pais_id.val("todos").trigger("change");
  });

  //consultar el informe de encuesta
  let tabla; // variable global

  $("#btn_consultar").on("click", () => {
    let cursoId = $("#courseSel").val();
    let paisId = $("#Selpais").val();
    let encuesta_id = $("#encuesta_id").val();

    if (!paisId || !cursoId || !encuesta_id) {
      alert("Por favor selecciona una opción válida en todos los campos.");
      return;
    }

    let datos = {
      opcn: "getReporte",
      encuesta_id,
      paisId,
      cursoId,
    };

    fetch("controllers/reporte_encuesta.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(datos),
    })
      .then((response) => response.json())
      .then((data) => {
        console.log("Datos recibidos");
        if (tabla) {
          tabla.clear().destroy();
        }

        // Inicializar DataTable con los nuevos datos
        tabla = $("#tablaReporte").DataTable({
          data: data,
          columns: [
            { data: "identification" },
            {
              data: function (row) {
                return row.first_name + " " + row.last_name;
              },
            },
            { data: "region" },
            { data: "headquarter" },
            { data: "dealer" },
            { data: "user_charges" },
            { data: "course" },
            { data: "encuesta" },
            { data: "encuesta_pregunta" },
            { data: "puntaje" },
            { data: "creacion" },
          ],
          language: {
            url: "//cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json",
          },
        });
      })
      .catch((error) => {
        console.error("Error en la petición:", error);
      });
  });
});

function getCurso(encustaid) {
  let course_id = $("#courseSel");
  let pais_id = $("#Selpais");

  let datos = {
    opcn: "getCursos",
    encustaid,
  };

  fetch("controllers/reporte_encuesta.php", {
    method: "post",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify(datos),
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.Succes == true) {
        let { cursos, paises } = data;
        course_id.empty();
        course_id
          .append('<option value="todos">Todos los cursos</option>')
          .trigger("change");
        cursos.forEach((element) => {
          course_id.append(
            `<option value="${element.course_id}">${element.course}--${element.type}</option>`,
          );
        });

        //select de paises
        pais_id.empty();
        pais_id
          .append('<option value="todos">Todos los paises</option>')
          .trigger("change");
        paises.forEach((element) => {
          pais_id.append(
            `<option value="${element.region_id}">${element.region}</option>`,
          );
        });
      }
    })
    .catch((error) => {
      console.error("Error en la peticion: ", error);
    });
}
function validate() {
  let cursoId = $("#courseSel").val();
  let paisId = $("#Selpais").val();
  let encuesta_id = $("#encuesta_id").val();

  if (!paisId || !cursoId || !encuesta_id) {
    alert("Por favor selecciona una opción válida en todos los campos.");
    return false;
  }

  return true;
}

function getEncuesta() {
  $.ajax({
    url: "controllers/reporte_encuesta.php",
    method: "GET",
    dataType: "json",
    success: function (data) {
      console.log("respuesta exitosa");
    },
    error: function (xhr, status, error) {
      console.error("Error en la petición AJAX: ", error);
    },
  });
}
