$(document).ready(function () {
  //alert('hola')
});





function vervideo(url, scheduleId,asistencia,estado) {
  console.log('Asistio: ', asistencia)
  if(estado==2){
    window.open(url, '_blank');
    window.location.reload(); 
  }
 if(asistencia=='NO'){
  Swal.fire({
    title: '¿Deseas continuar?',
    text: "Se tomará la asistencia",
    iconColor: '#9b9b9b',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#9b9b9b',
    cancelButtonColor: '#9b9b9b',
    confirmButtonText: 'Sí, continuar',
    cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.isConfirmed) {
      let datos = {
        scheduleId
      };
      console.log(datos)
      $.ajax({
        type: "post",
        url: "controllers/AsistenciaCursoVct.php",
        data: datos,
        dataType: "json",
        success: function (data) {
          if (data.type == 'success') {
            Swal.fire({
              title: 'Asistencia registrada',
                text: 'Se ha tomado la asistencia correctamente.',
                icon: 'success',
                iconColor: '#9b9b9b', 
                confirmButtonColor: '#9b9b9b'
              }).then(() => {
              window.open(url, '_blank');
               window.location.reload(); 
            });
          } else {
            Swal.fire(
              'Error',
              'Hubo un problema al registrar la asistencia.',
              'error'
            );
          }
        },
        error: function () {
          Swal.fire(
            'Error',
            'No se pudo conectar al servidor.',
            'error'
          );
        }
      });
    } 
  });
  }else{
    Swal.fire({
      title: '¿Deseas continuar?',
      text: "Ya usted tiene una asistencia registrada, puede continuar y ver solo el video",
      iconColor: '#9b9b9b',
      icon: 'info',
      showCancelButton: true,
      confirmButtonColor: '#9b9b9b',
      cancelButtonColor: '#9b9b9b',
      confirmButtonText: 'Sí, continuar',
      cancelButtonText: 'Cancelar'
    }).then((result) => {
      if (result.isConfirmed) {
        window.open(url, '_blank');
      }
 })}
}

var vid = document.getElementById("video");

function playVid() {
  vid.play();
}

function pauseVid() {
  vid.pause();
}

$('#cerrar').click(function (event) {
  /* Act on the event */
  vid.pause();
});

$('.DivCourse_Detail').click(function (event) {
  /* Act on the event */
  var titulo = $(this).data('completo')
  // console.log(titulo)
  $('.modal-title').html(titulo);
});

