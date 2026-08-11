$(document).ready(function() {
  mostrar_botones()
  
});
//$(function() {
  function like(id) {
    var audio = document.getElementById("audio");
    audio.play();
    console.log('dadsd');
    $.ajax({
      url: 'controllers/biblioteca.php',
      type: 'POST',
      dataType: 'json',
      data: {opcn: 'like', id:id}
    })
    .done(function(data) {
      console.log(data);
      if (!data.error) {
        console.log(data)
        $('#like_'+id).html(data.likes);
      }
    })
    .fail(function() {
      console.log('error')
    })
  }

  function view(id) {

    $.ajax({
      url: 'controllers/biblioteca.php',
      type: 'POST',
      dataType: 'json',
      data: {opcn: 'views', id:id}
    })
    .done(function(data) {
      console.log(data);
      if (!data.error) {
        console.log(data)
        $('#views_'+id).html(data.views);
      }
    })
    .fail(function() {
  
    })
  }

  function mostrar_botones() {
    console.log("mostar boton")
     $.ajax({
       url: 'controllers/biblioteca.php',
       type: 'POST',
       dataType: 'json',
       data: {opcn:'mostrar_botones'},
   })
   .done(function (res){
       console.log(res)
       let tr = ""
       res.forEach(el => {
            tr += `
            <div class="especialidad-btn-wrapper" style="display: inline-flex; justify-content: center; align-items: center; margin: 2px;">
              <a id="boton_menu" class="btn btn-colorgm especialidad-btn" data-specialty-id="${el.specialty_id}" onclick="filtro(${el.specialty_id})">${el.specialty}</a>
            </div>
            `
       });
       $('#botones_menu').html(tr);
       // Ajustar estilos para que los botones nunca se monten
       $(".especialidad-btn").css({
         "font-size": "12px",
         "padding": "4px 12px",
         "margin": "0",
         "width": "auto",
         "white-space": "nowrap",
         "overflow": "visible",
         "text-overflow": "unset"
       });
       $("#botones_menu").css({
         "display": "flex",
         "flex-wrap": "wrap",
         "gap": "6px",
         "justify-content": "center"
       });
       })
          
     
  
   .fail(function( ){
       console.log("error");
   })
    
  }

  function filtro(specialtyId) {
    console.log("boton filtro");
    console.log(specialtyId);
    
    var token = getToken(); // Obtener el token
    var baseUrl = "biblioteca.php";
    var queryString = "?token=" + encodeURIComponent(token) + "&specialty_id=" + encodeURIComponent(specialtyId);
    var newUrl = baseUrl + queryString;
  
    // Redirigir a la nueva URL
    window.location.href = newUrl;
  }

  function getToken() {
    // Implementa la lógica para obtener el token
    // Puede ser una llamada a una API, una generación aleatoria, o cualquier otro método que prefieras
    // Aquí se muestra un ejemplo simple de generación aleatoria
    return Math.random().toString(36).substr(2);
  }

//});