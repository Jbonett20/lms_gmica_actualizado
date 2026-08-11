// Variables globales
let encuesta_id = 0;
let array_preguntas_cerradas = [];
let array_preguntas_abiertas = [];
let opcen = '';

$(document).ready(function () {
  // Inicialización de select2 y datepickers
  $("select").select2({
    placeholder: "Seleccionar",
    allowClear: true
  });

  $('#fecha_inicio').bdatepicker({
    format: "yyyy-mm-dd",
    startDate: "2015-01-01"
  });

  $('#fecha_fin').bdatepicker({
    format: "yyyy-mm-dd",
    startDate: "2015-01-01"
  });

  // Eventos
  $('.editar').click(function (e) {
    e.preventDefault();
    opcn = 'editar';
    encuesta_id = $(this).data('encuesta_id');
    obtenerEncuesta(encuesta_id);
  });

  $('.agregar_pregunta').click(function (e) {
    e.preventDefault();
    agregarPregunta('cerrada');
  });

  $('.agregar_preguntaA').click(function (e) {
    e.preventDefault();
    agregarPregunta('abierta');
  });

  $('body').on('click', '.eliminar_pregunta', function (e) {
    e.preventDefault();
    eliminarPregunta('cerrada', $(this).data('array'));
  });

  $('body').on('click', '.eliminar_preguntaA', function (e) {
    e.preventDefault();
    eliminarPregunta('abierta', $(this).data('array'));
  });

  $('#enviar').click(function (e) {
    e.preventDefault();
    enviarEncuesta();
  });

  $('#despliegue_mensual').change(function (e) {
    e.preventDefault();
    if ($(this).val() == 'SI') {
      $('#fechas').css('display', 'none');
    } else {
      $('#fechas').css('display', 'block');
    }
  });

  $('#agregar').click(function (e) {
    e.preventDefault();
    agregarNuevaEncuesta();
  });
});

function obtenerEncuesta(encuesta_id) {
  $.ajax({
    url: 'controllers/encuestas_pendientes.php',
    type: 'POST',
    dataType: 'JSON',
    data: { opcn: 'getEncuesta', encuesta_id: encuesta_id }
  })
  .done(function (data) {
    cargarDatosEncuesta(data);
  })
  .fail(function () {
    console.log('error');
  });
}

function cargarDatosEncuesta(data) {
  data.empresas = Array.isArray(data.empresas) ? data.empresas : [];
  data.cursos = Array.isArray(data.cursos) ? data.cursos : [];
  data.cargos = Array.isArray(data.cargos) ? data.cargos : [];
  data.preguntas = Array.isArray(data.preguntas) ? data.preguntas : [];

  var dealer_id = data.empresas.map(e => e.dealer_id);
  $("#dealer_id").val(dealer_id).trigger('change');

  var course_id = data.cursos.map(e => e.course_id);
  renderCourseSelect(data.cursos, course_id);

  var charge_id = data.cargos.map(e => e.charge_id);
  $("#charge_id").val(charge_id).trigger('change');

  array_preguntas_cerradas = data.preguntas.filter(p => p.tipo_respuetsa == 1);
  array_preguntas_abiertas = data.preguntas.filter(p => p.tipo_respuetsa == 2);

  pintar_tabla_preguntas(array_preguntas_cerradas);
  pintar_tabla_preguntasA(array_preguntas_abiertas);

  $("#estado").val(data.status_id).trigger('change');
  $("#despliegue_mensual").val(data.despliegue_mensual).trigger('change');
  $("#encuesta").val(data.encuesta);
  $("#fecha_inicio").val(data.fecha_inicio);
  $("#fecha_fin").val(data.fecha_fin);
}

function renderCourseSelect(cursos, selectedIds) {
  $('#selCurso').show();
  var $courseContainer = $('#courseContainer');
  $courseContainer.empty();
  let $courseSelect = $('<select>', {
    multiple: true,
    style: 'width: 100%;',
    id: 'course_id',
    name: 'course_id[]'
  });
  $courseContainer.append($courseSelect);
  $courseSelect.select2();
  $courseSelect.empty();

  if (cursos.length > 0) {
    $.each(cursos, function(index, curso) {
      var label = curso.type ? (curso.type + ' - ' + curso.course) : curso.course;
      $courseSelect.append(
        $('<option>').val(curso.course_id).text(label)
      );
    });
  } else {
    $courseSelect.append(
      $('<option>').text('No se encontraron cursos.').prop('disabled', true)
    );
  }

  if (Array.isArray(selectedIds) && selectedIds.length > 0) {
    var selectedStr = selectedIds.map(id => String(id));
    $courseSelect.val(selectedStr).trigger('change');
  }
}

function pintar_tabla_preguntas(preguntas) {
  var tabla = preguntas.map((e, i) => `
    <tr>
      <td>${e.encuesta_pregunta}</td>
      <td><span data-array="${i}" class="eliminar_pregunta label label-danger"><i class="fa fa-trash-o"></i></span></td>
    </tr>
  `).join('');
  $('#mitabla').html(tabla);
}

function pintar_tabla_preguntasA(preguntas) {
  var tabla = preguntas.map((e, i) => `
    <tr>
      <td>${e.encuesta_pregunta}</td>
      <td><span data-array="${i}" class="eliminar_preguntaA label label-danger"><i class="fa fa-trash-o"></i></span></td>
    </tr>
  `).join('');
  $('#mitablaA').html(tabla);
}

function agregarPregunta(tipo) {
  var descripcion = tipo === 'cerrada' ? $('#description').val().trim() : $('#descriptionA').val().trim();
  if (descripcion === '') {
    alert('La pregunta está vacía');
    return false;
  }
  if (tipo === 'cerrada') {
    $('#description').val('').focus();
    array_preguntas_cerradas.push({ encuesta_pregunta: descripcion, tipo_respuesta: 1 });
    pintar_tabla_preguntas(array_preguntas_cerradas);
  } else {
    $('#descriptionA').val('').focus();
    array_preguntas_abiertas.push({ encuesta_pregunta: descripcion, tipo_respuesta: 2 });
    pintar_tabla_preguntasA(array_preguntas_abiertas);
  }
}

function eliminarPregunta(tipo, index) {
  if (tipo === 'cerrada') {
    array_preguntas_cerradas.splice(index, 1);
    pintar_tabla_preguntas(array_preguntas_cerradas);
  } else {
    array_preguntas_abiertas.splice(index, 1);
    pintar_tabla_preguntasA(array_preguntas_abiertas);
  }
}

function enviarEncuesta() {
  let encuesta = $('#encuesta').val().trim();
  if (encuesta === '') { alert('Campo encuesta está vacío'); return false; }
  let tipoCurso = $('#typecurso').val();

  if (opcn === 'crear' && tipoCurso === 'sel') {
    alert('Escoja el tipo de curso');
    return;
  }
  let tipo = $('#course_id').val();
  if ($('#course_id').length && tipo == null) {
    alert('El campo curso esta vacio');
    return;
  }
  var despliegue_mensual = $('#despliegue_mensual').val();
  if (despliegue_mensual === '') { alert('Campo despliegue está vacío'); return false; }
  if (despliegue_mensual === 'NO') {
    var fecha_inicio = $('#fecha_inicio').val();
    var fecha_fin = $('#fecha_fin').val();
    if (fecha_inicio === '') { alert('Fecha inicio está vacía'); return false; }
    if (fecha_fin === '') { alert('Fecha fin está vacía'); return false; }
  }

  var dealer_id = $('#dealer_id').val();
  if (dealer_id === null) { alert('Escoja al menos una empresa'); return false; }

  var course_id = $('#course_id').val();
  // if (course_id === null) { alert('Escoja al menos un curso'); return false; }
  var charge_id = $('#charge_id').val();
  var estado = $('#estado').val();

  // Validación de preguntas
 

  if (array_preguntas_cerradas.length === 0 && array_preguntas_abiertas.length === 0) {
    alert('Debe agregar al menos una pregunta');
    return false;
  }

  var data = {
    opcn: opcn,
    encuesta: encuesta,
    dealer_id: dealer_id,
    course_id: course_id,
    charge_id: charge_id,
    despliegue_mensual: despliegue_mensual,
    fecha_inicio: fecha_inicio,
    fecha_fin: fecha_fin,
    estado: estado,
    encuesta_id: encuesta_id,
    array_preguntas_cerradas: array_preguntas_cerradas,
    array_preguntas_abiertas: array_preguntas_abiertas
  };

  $.ajax({
    url: 'controllers/encuestas_pendientes.php',
    type: 'POST',
    dataType: 'JSON',
    data: data
  })
  .done(function (data) {
    if (!data.error) {
      alert(data.msj);
      location.reload();
    } else {
      alert(data.msj);
      location.reload();
      document.getElementById('frm').style.display = 'none';
    }
  })
  .fail(function () {
    console.log('error');
  });
}



function agregarNuevaEncuesta() {
  opcn = 'crear';
  array_preguntas_cerradas = [];
  array_preguntas_abiertas = [];
  $('#mitabla').html('');
  $('#mitablaA').html('');
  $("#dealer_id").val({}).trigger('change');
  $('#description').val('');
  $('#descriptionA').val('');
  $('#fecha_inicio').val('');
  $('#fecha_fin').val('');
  $('#estado').val('1').trigger('change');
  $('#encuesta').val('');
  $('#typecurso').val('sel');
  $('#courseContainer').empty();
  $('#selCurso').hide();
}

function habilitarCurso() {
  var chargeSelect = document.getElementById("charge_id");
  var courseSelect = document.getElementById("course_id");
  document.getElementById("typecurso").disabled = false;
  
}  

function habilitarCargo() {
  var dealerSelect = document.getElementById("dealer_id");
  var chargeSelect = document.getElementById("charge_id");
  chargeSelect.disabled = dealerSelect.value.length === 0;
}

$('#typecurso').on('change', function() {
  let tipoCurso = $('#typecurso').val();
  cargarCursosPorTipo(tipoCurso, getSelectedCourses());
});

function getSelectedCourses() {
  var $select = $('#course_id');
  if ($select.length === 0) {
    return [];
  }
  return $select.find('option:selected').map(function () {
    return {
      id: $(this).val(),
      text: $(this).text()
    };
  }).get();
}

function cargarCursosPorTipo(tipoCurso, selectedCourses) {
  if (!tipoCurso || tipoCurso === 'sel') {
    return;
  }

  // Habilitar y mostrar el contenedor de cursos
  $('#selCurso').show();
  $('#typecurso').css('background-color', '#a4a4a4');

  $.ajax({
    url: 'controllers/encuestas_pendientes.php',
    type: 'POST',
    data: {
      opcn: 'consultaCoursesTipo',
      tipoCurso: tipoCurso
    },
    success: function(response) {
      var cursos = JSON.parse(response);
      var $courseContainer = $('#courseContainer');
      $courseContainer.empty();
      let $courseSelect = $('<select>', {
        multiple: true,
        style: 'width: 100%;',
        id: 'course_id',
        name: 'course_id[]'
      });
      $courseContainer.append($courseSelect);
      $courseSelect.select2();
      $courseSelect.empty();

      if (cursos.length > 0) {
        $.each(cursos, function(index, curso) {
          $courseSelect.append(
            $('<option>').val(curso.course_id).text(curso.type + ' - ' + curso.course)
          );
        });
      } else {
        $courseSelect.append(
          $('<option>').text('No se encontraron cursos.').prop('disabled', true)
        );
      }

      if (Array.isArray(selectedCourses) && selectedCourses.length > 0) {
        var selectedIds = selectedCourses.map(function (c) { return String(c.id); });

        // Reinsertar cursos seleccionados que no estén en la lista nueva
        selectedCourses.forEach(function (course) {
          if ($courseSelect.find('option[value="' + course.id + '"]').length === 0) {
            $courseSelect.append(
              $('<option>').val(course.id).text(course.text)
            );
          }
        });

        $courseSelect.val(selectedIds).trigger('change');
      }
    },
    error: function(xhr, status, error) {
      console.error('Error:', error);
      $('#result').html('Hubo un error al procesar la solicitud.');
    }
  });
}



