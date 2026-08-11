$(document).ready(function () {
    encuesta_id = $('#encuesta_id').val();
    course_id = $('#course_id').val();
    cant_preg = $('#cant_preg').val();
  });
  
  var respuestas = [];
  
  $(document).on('change', '.respuesta', function (e) {
    var encuesta_pregunta_id = $(this).parents('.form-group').data('encuesta_pregunta_id');
    var pos = $(this).parents('.form-group').data('pos');
    respuestas[pos] = { encuesta_pregunta_id: encuesta_pregunta_id, puntaje: $(this).val() };
  });
  
  $('#enviar').click(function (e) {
    e.preventDefault();
    let schedule_curso= document.getElementById('schedule_curso').value;
    var contador = 0;
    $(".form-group").each(function (index, e) {
        var input = $(this).find('.respuesta');
        if (input.is(':radio')) {
            if (input.is(':checked')) {
                contador++;
            }
        } else if (input.is('input:text')) {
            if (input.val().trim() !== "") {
                contador++;
            }
        }
    });
    
    if (contador < cant_preg) {
        alert('Te faltan preguntas por responder');
        return false;
    }
  
    $("#enviar").prop("disabled", true);
  
    $.ajax({
        url: 'controllers/encuestas_guardar.php',
        type: 'POST',
        dataType: 'JSON',
        data: { opcn: 'guardarEncuesta', encuesta_id: encuesta_id,course_id:course_id, datos: respuestas,schedule:schedule_curso }
    })
    .done(function (data) {
        if (!data.error) {
            notyfy({
                text: data.msj,
                type: 'success' // alert|error|success|information|warning|primary|confirm
            });
            setTimeout(function () { window.location.href='index.php' }, 2000);
        } else {
            notyfy({
                text: data.msj,
                type: 'error' // alert|error|success|information|warning|primary|confirm
            });
        }
    })
    .fail(function () {
        console.log('error');
    });
  });
  