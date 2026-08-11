$(document).ready(function() {
  // animacion de entrada
  setTimeout(function(){
            $("#mibody").fadeIn(1000);
            $("#load").html("");
    }, 1000);
  CargarImagenes();
});



function CargarImagenes()
{
    $(".post-carga").each(function(){
        $(this).attr('src', $(this).data('src')).load(function(){
            $(this).fadeIn(1000);
        });
    }); 
}

// $(window).load(function(){
//     CargarImagenes();
// });

clic = 0;
function consultarvideos(opcn, buscar, segmento){
    $(".contenidoInterno").on('click', 'a', function(){
      mostrar = $(this).attr('id');
      console.log('Mi id es = '+mostrar);
       if (mostrar.length > 0) {
          autoplay = 0;
        }
    });

    // if (mostrar.length() > 0) {
    //   autoplay = 0;
    // }
    
  CargarImagenes();
  if (opcnmostrar= 'consultartodosProducto') {
      clic = 0;
    }else{
      clic = 1;
    }
    
    // $('#contenidoVertical').html('<div id="cargando_pagina"><img style="width: 15px; " src="../assets/loading-course.gif"> </div>');
        var data = new FormData();
        data.append('opcn',opcn);
        data.append('consultainstantanea',buscar);
        data.append('segmento',segmento);

        var url = "controllers/biblioteca2.php";
        $.ajax({
            url:url,
            type:'post',
            contentType:false,
            data:data,
            processData:false,
            dataType: "json",
            // dataType: "text",
            async: true,
            cache:false,
            success: function(data) {
                  if (data == 'sessionOff'){
                    mensajeSinSession();
                    return false;
                  }
                   var contenido ='';
                   var archivo ='';
                   var filtro ='';
                   var imagen = '';
                   var data_toggle = '';
                   var segmento = '';
                 for (var i = 0; i < data.length; i++) {

                                    if (data[i]['file'].indexOf("youtube") > -1) {
                                      var res = data[i]['file'].split("=");
                                      archivo = res[1];
                                      filtro = 'youtube';
                                      imagen = data[i]['image'];
                                      library_id = data[i]['library_id'];
                                      segmento = data[i]['segment_id'];
                                      // data_toggle = 'filtro_videosProducto';
                                    }else if(data[i]['file'].indexOf(".mp3") > -1){
                                      archivo =data[i]['file'];
                                      filtro = 'mp3';
                                      imagen = data[i]['image'];
                                      library_id = data[i]['library_id'];
                                      segmento = data[i]['segment_id'];
                                      // data_toggle = 'filtro_audiolibrosProducto';
                                    }else if(data[i]['file'].indexOf(".mp4") > -1){
                                      archivo =data[i]['file'];
                                      filtro = 'mp4';
                                      imagen = data[i]['image'];
                                      library_id = data[i]['library_id'];
                                      segmento = data[i]['segment_id'];
                                      // data_toggle = 'filtro_videosProducto';
                                    }else if(data[i]['file'].indexOf(".mov") > -1){
                                      archivo =data[i]['file'];
                                      filtro = 'mp4';
                                      imagen = data[i]['image'];
                                      library_id = data[i]['library_id'];
                                      segmento = data[i]['segment_id'];
                                      // data_toggle = 'filtro_videosProducto';
                                    }else if(data[i]['file'].indexOf(".pdf") > -1){
                                      archivo =data[i]['file'];
                                      filtro = 'pdf';
                                      imagen = data[i]['image'];
                                      library_id = data[i]['library_id'];
                                      segmento = data[i]['segment_id'];
                                      // data_toggle = 'filtro_archivosProducto';
                                    }else if(data[i]['file'].indexOf(".html") > -1){
                                      archivo =data[i]['file'];
                                      filtro = 'html';
                                      imagen = data[i]['image'];
                                      library_id = data[i]['library_id'];
                                      segmento = data[i]['segment_id'];
                                      // data_toggle = 'filtro_archivosProducto';
                                    }else if(data[i]['file'].indexOf(".pptx") > -1){
                                      archivo =data[i]['file'];
                                      filtro = 'pptx';
                                      imagen = data[i]['image'];
                                      library_id = data[i]['library_id'];
                                      segmento = data[i]['segment_id'];
                                      // data_toggle = 'filtro_archivosProducto';
                                    }else{
                                      archivo = '';
                                      filtro = '';
                                      imagen = '';
                                      data_toggle = '';
                                      segmento = '';
                                    } 
                                    //console.log(data[i]['name']);
                                    contenido += '<div class="widget widget-heading-simple widget-body-gray widget-offers">';
                                    contenido += '<div class="widget-body">';
                                    contenido += '<!-- Media item -->';
                                    contenido += '<div class="media">';
                                    contenido += '<a onclick="cambiarcontenidoproducto(\''+archivo+'\' , \''+filtro+'\', \''+imagen+'\', \''+library_id+'\', \''+segmento+'\');" data-toggle="tab" href="#'+data_toggle+'"><div class="img cargador" ><img class="post-carga media-object pull-left thumb hidden-tablet hidden-phone" src="../assets/Biblioteca/m/'+imagen+'" style="width: 168px; height: 94px;"></div></a>';
                                    contenido += '<div class="media-body">';
                                    contenido += '<strong><h><a class="a" onclick="cambiarcontenidoproducto(\''+archivo+'\', \''+filtro+'\', \''+imagen+'\', \''+library_id+'\', \''+segmento+'\');" data-toggle="tab" href="#'+data_toggle+'">'+data[i]['name']+'</a></h></strong>';
                                    contenido += '<p>'+data[i]['description'].toLowerCase()+'</p>';
                                    contenido += '<div class="row ">';
                                    // contenido += '<button class="btn btn-primary btn-xs"><i class="fa fa-fw icon-refresh-star-fill"></i></button>';
                                    // contenido += '<button class="btn btn-primary btn-xs"><i class="fa fa-fw icon-manager"></i></button>';
                                    // contenido += '<button class="btn btn-primary btn-xs"><i class="fa fa-cloud-download"></i><a href="../assets/Biblioteca/'+data[i]['file']+'" download>.</button>';
                                    contenido += '</div>  ';
                                    contenido += '</div>';
                                    contenido += '</div>    ';
                                    contenido += '</div>';
                                    contenido += '</div>';
                                    //Cambia el contenido interno de acuerdo al primer archivo que se lista
                                    if (autoplay == 0) {
                                      if (i==0) {
                                        cambiarcontenidoproducto(archivo, filtro, imagen, library_id, segmento);
                                      }
                                    }
                }// FIN for
                $('#contenidoVertical').html(contenido);
                $('#contenidoVertical').hide().fadeIn();
                CargarImagenes();
            }
        }).fail(function() { 
          mensajeSinSession();
       
      });
}

$( "#txtSearch" ).keyup(function() {
  autoplay = 1;
  console.log('buscar');
  consultarvideos('consultainstantanea', $( "#txtSearch" ).val(), 0);
});

$('#btnEnviarComentario').click(function(){
      var txt_comentario = $('#txt_comentario').val();
      if (txt_comentario == '') {
        $('#txt_comentario').css('border', '2px solid #d65050');
        $( "#txt_comentario" ).focus();
        return false;
      }

      var library_id = $('#library_id').val();
      
      var NameUsuario = $('#NameUsuario').val();
      var dealer = $('#dealer').val();
      var imagen = $('#imagen').val();

      
      var usuarioID = $('#user_id').val();
      var f = new Date();
      var id_comentario_usuario = usuarioID +""+f.getTime();

       var contenido ='';
       contenido += '<div id="comentario_'+id_comentario_usuario+'" class="timeline-top-info content-filled border-bottom">';
       contenido += '<a class="pull-left" href="#"><img src="../assets/images/usuarios/'+imagen+'" alt="photo" class="media-object" width="35"></a>';
       contenido += '<div class="media-body"> <strong> '+dealer+'</strong>';
       contenido += '<a class="a" href="ver_perfil.php?back=usuarios&amp;id='+usuarioID+'" target="_blank" > '+NameUsuario+'</a>';
       contenido += '<p id="P'+id_comentario_usuario+'" class="comentarios" style="color: white">'+txt_comentario+' </p>  ';
       contenido += '<div class="timeline-bottom" id="statusComentario_id'+id_comentario_usuario+'"><i class="fa fa-clock-o"></i> Enviando comentario</div>';
       contenido += '</div>';
       contenido += '</div>';    
      $('#comentarios').append(contenido);
      $('#txt_comentario').val('');

        var data = new FormData();
        data.append('opcn','crearComentario');
        data.append('library_id',library_id);
        data.append('txt_comentario',txt_comentario);
        data.append('id_comentario_usuario',id_comentario_usuario);
        
        var url = "controllers/biblioteca2.php";
        $.ajax({
            url:url,
            type:'post',
            contentType:false,
            data:data,
            processData:false,
            dataType: "json",
            // dataType: "text",
            async: true,
            cache:false,
            success: function(data) {
              // console.log(data);
                  if (data == 'sessionOff'){
                    mensajeSinSession();
                    return false;
                  }
                  $('#P'+id_comentario_usuario).append('<span class="label label-danger"><a href="#" onclick="eliminarComentario(\''+data['id']+'\', \''+data['id_comentario_usuario']+'\'); return false;" data-toggle="modal" style="color: white;"><i class="fa fa-trash-o"></i></a></span>'); 
                  $('#statusComentario_id'+id_comentario_usuario).html('<i class="fa fa-clock-o"></i> '+data['fecha']);            
            }
        }).fail(function() { 
          mensajeSinSession();
       
      });

});


function mensajeSinSession(){
         setTimeout(function() {

                    $(".notyfy_container").fadeOut(4000);

              },4000); 

             //document.getElementById("vistos").innerHTML = '<span class="label label-danger">Realizando la consulta, por favor espere…</span>';
             document.getElementById("vistos").innerHTML = '';
             document.getElementById("Atencion").innerHTML = '<div id="gritter-notice-wrapper"><div id="gritter-item-7" class="gritter-item-wrapper gritter-primary"><div class="gritter-top"></div><div class="gritter-item"><span class="gritter-title">Atención</span><p>has perdido tu conexion con el servidor, verifica que estes conectado a internet e intenta nuevamente, por favor valida haciendo clic aquí <a href="http://www.gmacademy.co" target="_blank">Clic aqui para iniciar sesion</a> </p></div></div></div>';

             setTimeout(function() {

                    $(".gritter-item-wrapper").fadeOut(5000); 

              },3000);
}

function cambiarcontenidoproducto(archivo, filtro, imagen, library_id, segmento){
  
  console.log('filtro = '+filtro+', archivo = '+archivo+', imagen = '+imagen+', segmento = '+segmento);
   $('.mostrar').html('');
  if (segmento == 1) {
    $('#tab-Producto').tab('show');
      if (filtro == 'youtube') {
              $('#tab-filtrovideosProducto').tab('show');
              $('#filtro_videosProducto').html('<iframe width="700" height="500" src="https://www.youtube.com/embed/'+archivo+'?autoplay=1" allowfullscreen></iframe>');  
              $('#filtro_videosProducto').hide().fadeIn(1000);
            }else if (filtro == 'pdf'){
                $('#tab-filtroarchivosProducto').tab('show');
                $('#filtro_archivosProducto').html('<a target="_blank" href="../assets/Biblioteca/'+archivo+'"><img align="auto" src="../assets/Biblioteca/m/'+imagen+'" style="width: 700px;height: 500px;"></a>');  
                $('#filtro_archivosProducto').hide().fadeIn(1000);
            }else if (filtro == 'pptx'){
                $('#tab-filtroarchivosProducto').tab('show');
                $('#filtro_archivosProducto').html('<a target="_blank" href="../assets/Biblioteca/'+archivo+'"><img align="auto" src="../assets/Biblioteca/m/'+imagen+'" style="width: 700px;height: 500px;"></a>');
                $('#filtro_archivosProducto').hide().fadeIn(1000);
            }else if (filtro == 'mp3'){
                $('#tab-filtroaudiolibrosProducto').tab('show');
                  var div ='';
                  div +='<div class="row">';
                  div += '<img align="middle" src="../assets/Biblioteca/m/'+imagen+'" style="width: 700px;height: 500px;">';
                  div +='<div class="row">';
                  div += '<audio src="../assets/Biblioteca/'+archivo+'" controls autoplay style="width: 700px;"></audio>';
                  div += '</div>';
                  div += '</div>';
                  $('#filtro_audiolibrosProducto').html(div);
                  $('#filtro_audiolibrosProducto').hide().fadeIn(1000);
            }else if (filtro == 'mp4'){
                $('#tab-filtrovideosProducto').tab('show');
                $('#filtro_videosProducto').html('<video width="700px" height="400px" controls autoplay><source src="../assets/Biblioteca/'+archivo+'" type="video/mp4">Your browser does not support the video tag.</video>');
                $('#filtro_videosProducto').hide().fadeIn(1000);
            }else if (filtro == 'html'){
                $('#tab-filtroarchivosProducto').tab('show');
                $('#filtro_archivosProducto').html('<a target="_blank" href="'+archivo+'"><img align="auto" src="../assets/Biblioteca/m/'+imagen+'" style="width: 700px;height: 500px;"></a>');
                $('#filtro_archivosProducto').hide().fadeIn(1000);
            }
  }else if(segmento == 2){
      $('#tab-HabTecnicas').tab('show');
      if (filtro == 'youtube') {
              $('#tab-filtrovideosHabTecnicas').tab('show');
              $('#filtro_videosProducto').html('<iframe width="700" height="500" src="https://www.youtube.com/embed/'+archivo+'?autoplay=1" allowfullscreen></iframe>');  
              $('#filtro_videosProducto').hide().fadeIn(1000);
            }else if (filtro == 'pdf'){
                $('#tab-filtroarchivosHabTecnicas').tab('show');
                $('#filtro_archivosProducto').html('<a target="_blank" href="../assets/Biblioteca/'+archivo+'"><img align="auto" src="../assets/Biblioteca/m/'+imagen+'" style="width: 700px;height: 500px;"></a>');  
                $('#filtro_archivosProducto').hide().fadeIn(1000);
            }else if (filtro == 'pptx'){
                $('#tab-filtroarchivosHabTecnicas').tab('show');
                $('#filtro_archivosProducto').html('<a target="_blank" href="../assets/Biblioteca/'+archivo+'"><img align="auto" src="../assets/Biblioteca/m/'+imagen+'" style="width: 700px;height: 500px;"></a>');  
                $('#filtro_archivosProducto').hide().fadeIn(1000);
            }else if (filtro == 'mp3'){
                $('#tab-filtroaudiolibrosHabTecnicas').tab('show');
                  var div ='';
                  div += '<img align="middle" src="../assets/Biblioteca/m/'+imagen+'" style="width: 700px;height: 500px;">';
                  div += '<audio src="../assets/Biblioteca/'+archivo+'" controls autoplay style="width: 700px;"></audio>';
                  $('#filtro_audiolibrosProducto').html(div);  
                  $('#filtro_audiolibrosProducto').hide().fadeIn(1000);
            }else if (filtro == 'mp4'){
                $('#tab-filtrovideosHabTecnicas').tab('show');
                $('#filtro_videosProducto').html('<video width="700px" height="400px" controls autoplay><source src="../assets/Biblioteca/'+archivo+'" type="video/mp4">Your browser does not support the video tag.</video>');  
                $('#filtro_videosProducto').hide().fadeIn(1000);
            }else if (filtro == 'html'){
                $('#tab-filtroarchivosHabTecnicas').tab('show');
                $('#filtro_archivosProducto').html('<a target="_blank" href="'+archivo+'"><img align="auto" src="../assets/Biblioteca/m/'+imagen+'" style="width: 700px;height: 500px;"></a>');  
                $('#filtro_archivosProducto').hide().fadeIn(1000);
            }
  }else if(segmento == 3){
    $('#tab-HabBlandas').tab('show');
    if (filtro == 'youtube') {
              $('#tab-videosBlandas').tab('show');
              $('#filtro_videosBlandas').html('<iframe width="700" height="500" src="https://www.youtube.com/embed/'+archivo+'?autoplay=1" allowfullscreen></iframe>');
              $('#filtro_videosBlandas').hide().fadeIn(1000);
            }else if (filtro == 'pdf'){
                $('#tab-archivosBlandas').tab('show');
                $('#filtro_archivosBlandas').html('<a target="_blank" href="../assets/Biblioteca/'+archivo+'"><img align="auto" src="../assets/Biblioteca/m/'+imagen+'" style="width: 700px;height: 500px;"></a>');
                $('#filtro_archivosBlandas').hide().fadeIn(1000);
            }else if (filtro == 'pptx'){
                $('#tab-archivosBlandas').tab('show');
                $('#filtro_archivosBlandas').html('<a target="_blank" href="../assets/Biblioteca/'+archivo+'"><img align="auto" src="../assets/Biblioteca/m/'+imagen+'" style="width: 700px;height: 500px;"></a>');
                $('#filtro_archivosBlandas').hide().fadeIn(1000);
            }else if (filtro == 'mp3'){
              $('#tab-audiolibrosBlandas').tab('show');
                  var div ='';
                  div +='<div class="row">';
                  div += '<img align="middle" src="../assets/Biblioteca/m/'+imagen+'" style="width: 700px;height: 500px;">';
                  div +='<div class="row">';
                  div += '<audio src="../assets/Biblioteca/'+archivo+'" controls autoplay style="width: 700px;"></audio>';
                  div += '</div>';
                  div += '</div>';
                  $('#filtro_audiolibrosBlandas').html(div);
                  $('#filtro_audiolibrosBlandas').hide().fadeIn(1000);
            }else if (filtro == 'mp4'){
                $('#tab-videosBlandas').tab('show');
                $('#filtro_videosBlandas').html('<video width="700px" height="400px" controls autoplay><source src="../assets/Biblioteca/'+archivo+'" type="video/mp4">Your browser does not support the video tag.</video>');
                $('#filtro_videosBlandas').hide().fadeIn(1000);
            }else if (filtro == 'html'){
                $('#tab-archivosBlandas').tab('show');
                $('#filtro_archivosBlandas').html('<a target="_blank" href="'+archivo+'"><img align="auto" src="../assets/Biblioteca/m/'+imagen+'" style="width: 700px;height: 500px;"></a>');
                $('#filtro_archivosBlandas').hide().fadeIn(1000);
            }
  }else if(segmento == 4){
    $('#tab-KnowHowChevr').tab('show');
     if (filtro == 'youtube') {
              $('#tab-videosKnowHowChevr').tab('show');
              $('#filtro_videosKnowHowChevr').html('<iframe width="700" height="500" src="https://www.youtube.com/embed/'+archivo+'?autoplay=1" allowfullscreen></iframe>');
              $('#filtro_videosKnowHowChevr').hide().fadeIn(1000);
            }else if (filtro == 'pdf'){
                $('#tab-archivosKnowHowChevr').tab('show');
                $('#filtro_archivosKnowHowChevr').html('<a target="_blank" href="../assets/Biblioteca/'+archivo+'"><img align="auto" src="../assets/Biblioteca/m/'+imagen+'" style="width: 700px;height: 500px;"></a>');
                $('#filtro_archivosKnowHowChevr').hide().fadeIn(1000);
            }else if (filtro == 'pptx'){
                $('#tab-archivosKnowHowChevr').tab('show');
                $('#filtro_archivosKnowHowChevr').html('<a target="_blank" href="../assets/Biblioteca/'+archivo+'"><img align="auto" src="../assets/Biblioteca/m/'+imagen+'" style="width: 700px;height: 500px;"></a>');
                $('#filtro_archivosKnowHowChevr').hide().fadeIn(1000);
            }else if (filtro == 'mp3'){
              $('#tab-audiolibrosKnowHowChevr').tab('show');
                  var div ='';
                  div += '<img align="middle" src="../assets/Biblioteca/m/'+imagen+'" style="width: 700px;height: 500px;">';
                  div += '<audio src="../assets/Biblioteca/'+archivo+'" controls autoplay style="width: 700px;"></audio>';
                  $('#filtro_audiolibrosKnowHowChevr').html(div);
                  $('#filtro_audiolibrosKnowHowChevr').hide().fadeIn(1000); 
            }else if (filtro == 'mp4'){
                $('#tab-videosKnowHowChevr').tab('show');
                $('#filtro_videosKnowHowChevr').html('<video width="700px" height=400px%" controls autoplay><source src="../assets/Biblioteca/'+archivo+'" type="video/mp4">Your browser does not support the video tag.</video>');
                $('#filtro_videosKnowHowChevr').hide().fadeIn(1000);
            }else if (filtro == 'html'){
                $('#tab-archivosKnowHowChevr').tab('show');
                $('#filtro_archivosKnowHowChevr').html('<a target="_blank" href="'+archivo+'"><img align="auto" src="../assets/Biblioteca/m/'+imagen+'" style="width: 700px;height: 500px;"></a>');
                $('#filtro_archivosKnowHowChevr').hide().fadeIn(1000);
            }
  }

  // $('.mostrar').fadeIn(2000);
  $('#library_id').val(library_id);
  $('#comentarios').html('<div id="cargando_pagina"><img style="width: 15px; " src="../assets/loading-course.gif"> </div>');
            // consultar conmentarios
            var data = new FormData();
        data.append('opcn','consultarComentarios');
        data.append('library_id',library_id);
        var url = "controllers/biblioteca2.php";
        $.ajax({
            url:url,
            type:'post',
            contentType:false,
            data:data,
            processData:false,
            dataType: "json",
            // dataType: "text",
            async: true,
            cache:false,
            success: function(data) {
              // console.log(data);
                  if (data == 'sessionOff'){
                    mensajeSinSession();
                    return false;
                  }
              contenido ='';
              for (var i = 0; i < data.length; i++) {
                 contenido += '<div id="comentario_'+data[i]['library_comments_id']+'" class="timeline-top-info content-filled border-bottom">';
                 contenido += '<a class="pull-left" href="#"><img src="../assets/images/usuarios/'+data[i]['image']+'" alt="photo" class="media-object" width="35"></a>';
                 contenido += '<div class="media-body"> <strong> ' +data[i]['dealer']+'</strong>';
                 contenido += '<a class="a" href="ver_perfil.php?back=usuarios&amp;id=708" target="_blank" > ' +data[i]['first_name']+' '+data[i]['last_name']+'</a>';
                 contenido += '<p class="comentarios" style="color: white"> '+data[i]['comments'];
                 if ($('#user_id').val() == data[i]['user_id']) {
                  contenido += '<span class="label label-danger"><a href="#" onclick="eliminarComentario(\''+data[i]['library_comments_id']+'\',\''+data[i]['library_comments_id']+'\'); return false;" data-toggle="modal" style="color: white;"><i class="fa fa-trash-o"></i></a></span>';
                 }
                 contenido += '</p> ';
                 contenido += '<div class="timeline-bottom" ><i class="fa fa-clock-o"></i> ' +data[i]['date_edition']+'</div>';
                 contenido += '</div>';
                 contenido += '</div>';
              }//FIn for
                $('#comentarios').html(contenido);
          
            }// Fin function data
        }).fail(function() { 
          mensajeSinSession();
      });
}

function eliminarComentario(library_id, id_comentario) {
  
  bootbox.confirm("Estás seguro de elminar este comentario?", function(result) 
        {
           if (result) {
                var data = new FormData();
                data.append('opcn','eliminarComentario');
                data.append('library_id',library_id);
                var url = "controllers/biblioteca2.php";
                $.ajax({
                    url:url,
                    type:'post',
                    contentType:false,
                    data:data,
                    processData:false,
                    dataType: "json",
                    // dataType: "text",
                    async: true,
                    cache:false,
                    success: function(data) {
                      
                          if (data == 'sessionOff'){
                            mensajeSinSession();
                            return false;
                          }
                          $('#comentario_'+id_comentario).remove();
                  
                    }// Fin function data
                }).fail(function() { 
                  mensajeSinSession();
               
              });
           }// Fin is
         });//fin botox
}
function modal_vistos(id, name, fecha, imagen, name_user){

  retorna = 0;

          var ruta = "../assets/images/usuarios/";
          $('#nombre_archivo_visto').text(name);
          $('#fecha').text(fecha);
          $('#nombre_usuario').text(name_user);
          $("#imagen").attr('src', ruta+imagen);
          document.getElementById("vistos").innerHTML = '<span class="label label-success">Realizando la consulta, por favor espere…</span>';


   console.log("id igual a "+ id  + "Nombre = "+ name +" fecha igual a = " + fecha + " Imagen = " + imagen);
   var data = new FormData();
    data.append('library_id',id);
    data.append('opcn','quien_lo_vio');
    var url = "controllers/biblioteca.php";
    $.ajax({
        url:url,
        type:'post',
        contentType:false,
        data:data,
        processData:false,
        //dataType: "json",
        dataType: "text",
        async: true,
        cache:false,
        success: function(data) {

          retorna = 1;
          document.getElementById("vistos").innerHTML = "";

              if (data == 'sin_session') {
                document.getElementById("Atencion").innerHTML = '<div id="gritter-notice-wrapper"><div id="gritter-item-7" class="gritter-item-wrapper gritter-primary"><div class="gritter-top"></div><div class="gritter-item"><span class="gritter-title">Atención</span><p>has perdido tu conexion con el servidor, verifica que estes conectado a internet e intenta nuevamente, por favor valida haciendo clic aquí <a href="http://www.gmacademy.co" target="_blank">Clic aqui para iniciar sesion</a> </p></div></div></div>';
                 setTimeout(function() {

                    $(".gritter-item-wrapper").fadeOut(5000); 

              },3000);

              }else{

              document.getElementById("vistos").innerHTML = data;

              }

          //console.log(name);   
        }
    })
    .fail(function() { 

              setTimeout(function() {

                    $(".notyfy_container").fadeOut(4000);

              },4000); 

             //document.getElementById("vistos").innerHTML = '<span class="label label-danger">Realizando la consulta, por favor espere…</span>';
             document.getElementById("vistos").innerHTML = '';
             document.getElementById("Atencion").innerHTML = '<div id="gritter-notice-wrapper"><div id="gritter-item-7" class="gritter-item-wrapper gritter-primary"><div class="gritter-top"></div><div class="gritter-item"><span class="gritter-title">Atención</span><p>has perdido tu conexion con el servidor, verifica que estes conectado a internet e intenta nuevamente, por favor valida haciendo clic aquí <a href="http://www.gmacademy.co" target="_blank">Clic aqui para iniciar sesion</a> </p></div></div></div>';

             setTimeout(function() {

                    $(".gritter-item-wrapper").fadeOut(5000); 

              },3000);
      })

    //setTimeout(oculta_modal(), 5000);

    console.log(retorna);

    if (retorna == 0) {
      return true;
    }else{
      return false;
    }

}

// Selec que estan dentro de form para cargar o actualizar lso archivos
$(document).ready(function(){
    // Select Placeholders
    $("#type_library").select2({
        placeholder: "Seleccione un estado",
        allowClear: true
    });

    $("#status_id").select2({
        placeholder: "Seleccione un estado",
        allowClear: true
    });
    $("#charge_id").select2({
        placeholder: "Seleccione las trayectorias",
        allowClear: true
    });
    
    $("#course_id").select2({
        placeholder: "Seleccione el (los) cursos",
        allowClear: true
    });
   
    $("#dealer_id").select2({
        placeholder: "Seleccione las empresas",
        allowClear: true
    });
    $("#rol_id").select2({
        placeholder: "Seleccione el perfil",
        allowClear: true
    });
    $("#librarylibrary_id").select2({
        placeholder: "Seleccione el (los) documentos",
        allowClear: true
    });
    $("#private").select2({
        placeholder: "Seleccione el la seguridad",
        allowClear: true
    });

    $("#url").prop('disabled', false); //input activado
$("#file1").prop('disabled', true); // input inactivado
        
});
//Fin select


// Inicio Funcion para seleaccionar un archivo o una URL
var valida_input = 0;

$('#checkbox').click(function  input (){
  if(valida_input % 2 == 0) {
$("#url").prop('disabled', true);
$("#url").val("");
$("#url").attr("placeholder", "URL desactivada, seleccione archivo");
$("#file1").prop('disabled', false);
  }else{
$("#url").prop('disabled', false);
$("#file1").prop('disabled', true);
$("#file1").val("");
$("#url").val("");
$("#url").attr("placeholder", "URL Ej: https://www.youtube.com");
  }
valida_input = valida_input+1;
});
// function  input (){
//   if(valida_input % 2 == 0) {
// $("#url").prop('disabled', true);
// $("#url").val("");
// $("#url").attr("placeholder", "URL desactivada, seleccione archivo");
// $("#file1").prop('disabled', false);
//   }else{
// $("#url").prop('disabled', false);
// $("#file1").prop('disabled', true);
// $("#file1").val("");
// $("#url").val("");
// $("#url").attr("placeholder", "URL Ej: https://www.youtube.com");
//   }
// valida_input = valida_input+1;
// }

// Fin Funcion para seleaccionar un archivo o una URL


// Funcion para recibir los likes de los usuarios
function LikeLibrary(library_id){


  //console.log('Conexion = '+validar_conexion_ajax());

  // if (validar_conexion() == false) {
  //    alert(' Revisa tu conexión a internet');
  //   return false;
  // }

    var data = new FormData();
    data.append('library_id',library_id);
    data.append('opcn','LikeLibrary');
    var url = "controllers/biblioteca.php";
    $.ajax({
        url:url,
        type:'post',
        contentType:false,
        data:data,
        processData:false,
        dataType: "json",
        cache:false,
        success: function(data) {
            if(data.resultado=="SI"){

                   var currentFile = "";
                        // Check for audio element support.
                        if (window.HTMLAudioElement) {

                            try {
                                var oAudio = document.getElementById('myaudio');
                                var btn = document.getElementById('play'); 
                                var audioURL = document.getElementById('audiofile'); 

                                
                                if (audioURL.value !== currentFile) {
                                    oAudio.src = audioURL.value;
                                    currentFile = audioURL.value;                       
                                }

                                
                                if (oAudio.paused) {
                                    oAudio.play();
                                    btn.textContent = "Pause";
                                    oAudio.currentTime = 0;
                                }
                                else {
                                    oAudio.pause();
                                    btn.textContent = "Play";
                                    oAudio.currentTime = 0;
                                }
                            }
                            catch (e) {
                                
                                 if(window.console && console.error("Error:" + e));
                            }
                        }
                var Cantlikes = parseInt($('#CantLikes'+library_id).text());
                $('#CantLikes'+library_id).text(Cantlikes+1);
            }else{
           
                notyfy({
                    text: 'Ya votaste por esta multimedia anteriormente, muchas gracias',
                    type: 'warning' // alert|error|success|information|warning|primary|confirm
                });
            }

             setTimeout(function() {

                    $(".notyfy_container").fadeOut(4000);

              },4000);     
        }
    })
    .fail(function() {

        document.getElementById("Atencion").innerHTML = '<div id="gritter-notice-wrapper"><div id="gritter-item-7" class="gritter-item-wrapper gritter-primary"><div class="gritter-top"></div><div class="gritter-item"><span class="gritter-title">Atención</span><p>has perdido tu conexion con el servidor, verifica que estes conectado a internet e intenta nuevamente, por favor valida haciendo clic aquí <a href="http://www.gmacademy.co" target="_blank">Clic aqui para iniciar sesion</a> </p></div></div></div>';
        //$(".gritter-item-wrapper").slideDown(1000);

  
        setTimeout(function() {

                    $(".gritter-item-wrapper").fadeOut(5000); 

              },3000);  

    })
    //.done(function() { document.getElementById("estado_conexion_ajax").innerHTML = '';})
}
// Fin funcion like

//Inicio Funcion para capturar quien vio o descargo el archivo
function ViewLibary(library_id){

  console.log('si'); 

    num = 0;
  
    var data = new FormData();
    data.append('library_id',library_id);
    data.append('opcn','ViewLibary');
    var url = "controllers/biblioteca.php";
    $.ajax({
        url:url,
        type:'post',
        contentType:false,
        data:data,
        processData:false,
        dataType: "json",
        async: false,
        cache:false,
        success: function(data) {
            if(data.resultado=="SI"){

                num = 1;
               
                 console.log('num es igual a '+num+' en ajax'); 
                var Cantviews = parseInt($('#CantViews'+library_id).text());
                $('#CantViews'+library_id).text(Cantviews+1);
                
            }
        }
    })
    .fail(function() { 
      
      document.getElementById("Atencion").innerHTML = '<div id="gritter-notice-wrapper"><div id="gritter-item-7" class="gritter-item-wrapper gritter-primary"><div class="gritter-top"></div><div class="gritter-item"><span class="gritter-title">Atención</span><p>has perdido tu conexion con el servidor, verifica que estes conectado a internet e intenta nuevamente, por favor valida haciendo clic aquí <a href="http://www.gmacademy.co" target="_blank">Clic aqui para iniciar sesion</a> </p></div></div></div>';
      setTimeout(function() {

                    $(".gritter-item-wrapper").fadeOut(5000); 

              },3000); 
      
    })

        setTimeout(function() {

                    $(".gritter-item-wrapper").fadeOut(5000); 

              },3000); 

              console.log(num); 

    if(num == 1){
      return true;
    }else{
      return false;
    }
    
}

//Fin funcion ver libreria
//Inicio funcion, para actualizar los atributos del arhchivo
function UpdateLibrary(){

  if (validar_conexion()) {

    var data = new FormData();    
  data.append('library_id', $('#library_id').val());
  data.append('opcn','editar');
  data.append('name',$('#name').val());
  data.append('description',$('#description').val());
  data.append('keywords',$('#keywords').val());
  data.append('type_library',$('select[name=type_library]').val());
  data.append('status_id',$('select[name=status_id]').val());
  data.append('charge_id', $('#charge_id').val());
  data.append('course_id', $('#course_id').val());
  data.append('dealer_id', $('#dealer_id').val());
  data.append('rol_id', $('#rol_id').val());
  data.append('librarylibrary_id', $('#librarylibrary_id').val());
  data.append('private', $('#private').val());


    var url = "controllers/biblioteca.php";
    $.ajax({
        url:url,
        type:'post',
        contentType:false,
        data:data,
        processData:false,
        dataType: "json",
        cache:false,
        success: function(data) {
            if(data.resultado=="SI"){

              notyfy({
                    text: 'Archivo actualizado correctamente ',
                    type: 'success' // alert|error|success|information|warning|primary|confirm
                });
                
            }else{
                notyfy({
                    text: 'A ocurrido un error, intenta nuevamente',
                    type: 'warning' // alert|error|success|information|warning|primary|confirm
                });
            }
        }
    })
.fail(function() { document.getElementById("Atencion").innerHTML = '<div id="gritter-notice-wrapper"><div id="gritter-item-7" class="gritter-item-wrapper gritter-primary"><div class="gritter-top"></div><div class="gritter-item"><span class="gritter-title">Atención</span><p>has perdido tu conexion con el servidor, verifica que estes conectado a internet e intenta nuevamente </p></div></div></div>'; })


  }

}
//Fin ACtualizar archivo


//Inicio para subir o crear los archivos
function _(el){
  return document.getElementById(el);
}

function uploadFile(){

  //Validar chaeck box 
  if($('#checkbox').prop('checked')==false) {
    console.log('No esta seleccionado');
  
  var comprobar = $('#file1').val().length * $('#image').val().length * $('#name').val().length * $('#description').val().length * $('#keywords').val().length;

  }else{

    var comprobar = $('#url').val().length * $('#image').val().length * $('#name').val().length * $('#description').val().length * $('#keywords').val().length;
    var tamano_file = 0;
  }

  if(comprobar>0){
  var file = _("file1").files[0];
  var image = _("image").files[0];

  //Limitando el tamaño del archivo en bytes
     /*$('.input-file').change(function (){
     var sizeByte = this.files[0].size;
     var siezekiloByte = parseInt(sizeByte / 1024);

     if(siezekiloByte > $(this).attr('size')){
         alert('El tamaño supera el limite permitido');
         $(this).val('');
     }
   });*/
  // fin

  if(tamano_file>=100000000){
            notyfy({
                text: 'El archivo excede el tamaño máximo permitido (1 Mb) o no es jpg único formato válido',
                type: 'error' // alert|error|success|information|warning|primary|confirm
            });
        }else{

          //Inicio renombrando el archivo para evitar puntos ( . ) adicionales al inertar en la base de datos
          var fileName = document.getElementById('file1').files[0].name;
          arrayFileName = fileName.split(".");
          newFileName ="";

          for (var i = 0; i < arrayFileName.length; i++) {
            if (i == (arrayFileName.length-1)) {
              newFileName +='.';
            }
             newFileName += arrayFileName[i];
          }
          //console.log(newFileName);
          //Fin enombrando el archivo para evitar puntos ( . ) adicionales al inertar en la base de datos 

  var formdata = new FormData();
  formdata.append("file1", file);
  formdata.append("image", image);
  formdata.append('name',$('#name').val());
  formdata.append('name_file',newFileName);
  formdata.append('description',$('#description').val());
  formdata.append('keywords',$('#keywords').val());
  formdata.append('type_library',$('select[name=type_library]').val());
  formdata.append('status_id',$('select[name=status_id]').val());
  formdata.append('opcn',$('#opcn').val());
  formdata.append('charge_id', $('#charge_id').val());
  formdata.append('course_id', $('#course_id').val());
  formdata.append('dealer_id', $('#dealer_id').val());
  formdata.append('rol_id', $('#rol_id').val());
  formdata.append('librarylibrary_id', $('#librarylibrary_id').val());
  formdata.append('private', $('#private').val());
  formdata.append('url', $('#url').val());

  var ajax = new XMLHttpRequest();

  ajax.upload.addEventListener("progress", progressHandler, false);
  ajax.addEventListener("load", completeHandler, false);
  if($('#checkbox').prop('checked')==false) {
  ajax.upload.addEventListener("progress", progressHandler, false);
  ajax.addEventListener("load", completeHandler, false);
  ajax.addEventListener("error", errorHandler, false);
  ajax.addEventListener("abort", abortHandler, false);
  }

  ajax.open("POST", "controllers/biblioteca.php");
  ajax.send(formdata);

}
}
else{

  notyfy({
      text: 'Completa la informacion antes de subir un archivo',
      type: 'warning'
  });

  return false;

}

}

function progressHandler(event){
  _("loaded_n_total").innerHTML = "Se han cargado "+event.loaded+" bytes de "+event.total;
  var percent = (event.loaded / event.total) * 100;
  _("progressBar").style.width = Math.round(percent)+'%';
  // _("progressBar").value = Math.round(percent);
  _("status").innerHTML = Math.round(percent)+'% Cargando... por favor espere'+'"';
}
function completeHandler(event){
  _("status").innerHTML = event.target.responseText;
  setTimeout(_("progressBar").style.width = "0", 3000);

   notyfy({
                    text: 'Archivo cargado correctamente ',
                    type: 'success' // alert|error|success|information|warning|primary|confirm
                });
   $('#Modalprogress_bar').modal('hide');
   $( "#txtSearch" ).focus();
  // _("progressBar").style.width = "0";
  // _("progressBar").value = 0;
}
function errorHandler(event){
  _("status").innerHTML = "Upload Failed";
}
function abortHandler(event){
  _("status").innerHTML = "Upload Aborted";
}
//Fin funcion para cargar el archivo

/*!
 * jQuery blockUI plugin
 * Version 2.70.0-2014.11.23
 * Requires jQuery v1.7 or later
 *
 * Examples at: http://malsup.com/jquery/block/
 * Copyright (c) 2007-2013 M. Alsup
 * Dual licensed under the MIT and GPL licenses:
 * http://www.opensource.org/licenses/mit-license.php
 * http://www.gnu.org/licenses/gpl.html
 *
 * Thanks to Amir-Hossein Sobhi for some excellent contributions!
 */

;(function() {
/*jshint eqeqeq:false curly:false latedef:false */
"use strict";

  function setup($) {
    $.fn._fadeIn = $.fn.fadeIn;

    var noOp = $.noop || function() {};

    // this bit is to ensure we don't call setExpression when we shouldn't (with extra muscle to handle
    // confusing userAgent strings on Vista)
    var msie = /MSIE/.test(navigator.userAgent);
    var ie6  = /MSIE 6.0/.test(navigator.userAgent) && ! /MSIE 8.0/.test(navigator.userAgent);
    var mode = document.documentMode || 0;
    var setExpr = $.isFunction( document.createElement('div').style.setExpression );

    // global $ methods for blocking/unblocking the entire page
    $.blockUI   = function(opts) { install(window, opts); };
    $.unblockUI = function(opts) { remove(window, opts); };

    // convenience method for quick growl-like notifications  (http://www.google.com/search?q=growl)
    $.growlUI = function(title, message, timeout, onClose) {
      var $m = $('<div class="growlUI"></div>');
      if (title) $m.append('<h1>'+title+'</h1>');
      if (message) $m.append('<h2>'+message+'</h2>');
      if (timeout === undefined) timeout = 3000;

      // Added by konapun: Set timeout to 30 seconds if this growl is moused over, like normal toast notifications
      var callBlock = function(opts) {
        opts = opts || {};

        $.blockUI({
          message: $m,
          fadeIn : typeof opts.fadeIn  !== 'undefined' ? opts.fadeIn  : 700,
          fadeOut: typeof opts.fadeOut !== 'undefined' ? opts.fadeOut : 1000,
          timeout: typeof opts.timeout !== 'undefined' ? opts.timeout : timeout,
          centerY: false,
          showOverlay: false,
          onUnblock: onClose,
          css: $.blockUI.defaults.growlCSS
        });
      };

      callBlock();
      var nonmousedOpacity = $m.css('opacity');
      $m.mouseover(function() {
        callBlock({
          fadeIn: 0,
          timeout: 30000
        });

        var displayBlock = $('.blockMsg');
        displayBlock.stop(); // cancel fadeout if it has started
        displayBlock.fadeTo(300, 1); // make it easier to read the message by removing transparency
      }).mouseout(function() {
        $('.blockMsg').fadeOut(1000);
      });
      // End konapun additions
    };

    // plugin method for blocking element content
    $.fn.block = function(opts) {
      if ( this[0] === window ) {
        $.blockUI( opts );
        return this;
      }
      var fullOpts = $.extend({}, $.blockUI.defaults, opts || {});
      this.each(function() {
        var $el = $(this);
        if (fullOpts.ignoreIfBlocked && $el.data('blockUI.isBlocked'))
          return;
        $el.unblock({ fadeOut: 0 });
      });

      return this.each(function() {
        if ($.css(this,'position') == 'static') {
          this.style.position = 'relative';
          $(this).data('blockUI.static', true);
        }
        this.style.zoom = 1; // force 'hasLayout' in ie
        install(this, opts);
      });
    };

    // plugin method for unblocking element content
    $.fn.unblock = function(opts) {
      if ( this[0] === window ) {
        $.unblockUI( opts );
        return this;
      }
      return this.each(function() {
        remove(this, opts);
      });
    };

    $.blockUI.version = 2.70; // 2nd generation blocking at no extra cost!

    // override these in your code to change the default behavior and style
    $.blockUI.defaults = {
      // message displayed when blocking (use null for no message)
      message:  '<h1>Procesando datos, por favor espere...</h1>',

      title: null,    // title string; only used when theme == true
      draggable: true,  // only used when theme == true (requires jquery-ui.js to be loaded)

      theme: false, // set to true to use with jQuery UI themes

      // styles for the message when blocking; if you wish to disable
      // these and use an external stylesheet then do this in your code:
      // $.blockUI.defaults.css = {};
      css: {
        padding:  0,
        margin:   0,
        width:    '30%',
        top:    '40%',
        left:   '35%',
        textAlign:  'center',
        color:    '#000',
        border:   '3px solid #aaa',
        backgroundColor:'#fff',
        cursor:   'wait'
      },

      // minimal style set used when themes are used
      themedCSS: {
        width:  '30%',
        top:  '40%',
        left: '35%'
      },

      // styles for the overlay
      overlayCSS:  {
        backgroundColor:  '#000',
        opacity:      0.6,
        cursor:       'wait'
      },

      // style to replace wait cursor before unblocking to correct issue
      // of lingering wait cursor
      cursorReset: 'default',

      // styles applied when using $.growlUI
      growlCSS: {
        width:    '350px',
        top:    '10px',
        left:   '',
        right:    '10px',
        border:   'none',
        padding:  '5px',
        opacity:  0.6,
        cursor:   'default',
        color:    '#fff',
        backgroundColor: '#000',
        '-webkit-border-radius':'10px',
        '-moz-border-radius': '10px',
        'border-radius':    '10px'
      },

      // IE issues: 'about:blank' fails on HTTPS and javascript:false is s-l-o-w
      // (hat tip to Jorge H. N. de Vasconcelos)
      /*jshint scripturl:true */
      iframeSrc: /^https/i.test(window.location.href || '') ? 'javascript:false' : 'about:blank',

      // force usage of iframe in non-IE browsers (handy for blocking applets)
      forceIframe: false,

      // z-index for the blocking overlay
      baseZ: 1000,

      // set these to true to have the message automatically centered
      centerX: true, // <-- only effects element blocking (page block controlled via css above)
      centerY: true,

      // allow body element to be stetched in ie6; this makes blocking look better
      // on "short" pages.  disable if you wish to prevent changes to the body height
      allowBodyStretch: true,

      // enable if you want key and mouse events to be disabled for content that is blocked
      bindEvents: true,

      // be default blockUI will supress tab navigation from leaving blocking content
      // (if bindEvents is true)
      constrainTabKey: true,

      // fadeIn time in millis; set to 0 to disable fadeIn on block
      fadeIn:  200,

      // fadeOut time in millis; set to 0 to disable fadeOut on unblock
      fadeOut:  400,

      // time in millis to wait before auto-unblocking; set to 0 to disable auto-unblock
      timeout: 0,

      // disable if you don't want to show the overlay
      showOverlay: true,

      // if true, focus will be placed in the first available input field when
      // page blocking
      focusInput: true,

            // elements that can receive focus
            focusableElements: ':input:enabled:visible',

      // suppresses the use of overlay styles on FF/Linux (due to performance issues with opacity)
      // no longer needed in 2012
      // applyPlatformOpacityRules: true,

      // callback method invoked when fadeIn has completed and blocking message is visible
      onBlock: null,

      // callback method invoked when unblocking has completed; the callback is
      // passed the element that has been unblocked (which is the window object for page
      // blocks) and the options that were passed to the unblock call:
      //  onUnblock(element, options)
      onUnblock: null,

      // callback method invoked when the overlay area is clicked.
      // setting this will turn the cursor to a pointer, otherwise cursor defined in overlayCss will be used.
      onOverlayClick: null,

      // don't ask; if you really must know: http://groups.google.com/group/jquery-en/browse_thread/thread/36640a8730503595/2f6a79a77a78e493#2f6a79a77a78e493
      quirksmodeOffsetHack: 4,

      // class name of the message block
      blockMsgClass: 'blockMsg',

      // if it is already blocked, then ignore it (don't unblock and reblock)
      ignoreIfBlocked: false
    };

    // private data and functions follow...

    var pageBlock = null;
    var pageBlockEls = [];

    function install(el, opts) {
      var css, themedCSS;
      var full = (el == window);
      var msg = (opts && opts.message !== undefined ? opts.message : undefined);
      opts = $.extend({}, $.blockUI.defaults, opts || {});

      if (opts.ignoreIfBlocked && $(el).data('blockUI.isBlocked'))
        return;

      opts.overlayCSS = $.extend({}, $.blockUI.defaults.overlayCSS, opts.overlayCSS || {});
      css = $.extend({}, $.blockUI.defaults.css, opts.css || {});
      if (opts.onOverlayClick)
        opts.overlayCSS.cursor = 'pointer';

      themedCSS = $.extend({}, $.blockUI.defaults.themedCSS, opts.themedCSS || {});
      msg = msg === undefined ? opts.message : msg;

      // remove the current block (if there is one)
      if (full && pageBlock)
        remove(window, {fadeOut:0});

      // if an existing element is being used as the blocking content then we capture
      // its current place in the DOM (and current display style) so we can restore
      // it when we unblock
      if (msg && typeof msg != 'string' && (msg.parentNode || msg.jquery)) {
        var node = msg.jquery ? msg[0] : msg;
        var data = {};
        $(el).data('blockUI.history', data);
        data.el = node;
        data.parent = node.parentNode;
        data.display = node.style.display;
        data.position = node.style.position;
        if (data.parent)
          data.parent.removeChild(node);
      }

      $(el).data('blockUI.onUnblock', opts.onUnblock);
      var z = opts.baseZ;

      // blockUI uses 3 layers for blocking, for simplicity they are all used on every platform;
      // layer1 is the iframe layer which is used to supress bleed through of underlying content
      // layer2 is the overlay layer which has opacity and a wait cursor (by default)
      // layer3 is the message content that is displayed while blocking
      var lyr1, lyr2, lyr3, s;
      if (msie || opts.forceIframe)
        lyr1 = $('<iframe class="blockUI" style="z-index:'+ (z++) +';display:none;border:none;margin:0;padding:0;position:absolute;width:100%;height:100%;top:0;left:0" src="'+opts.iframeSrc+'"></iframe>');
      else
        lyr1 = $('<div class="blockUI" style="display:none"></div>');

      if (opts.theme)
        lyr2 = $('<div class="blockUI blockOverlay ui-widget-overlay" style="z-index:'+ (z++) +';display:none"></div>');
      else
        lyr2 = $('<div class="blockUI blockOverlay" style="z-index:'+ (z++) +';display:none;border:none;margin:0;padding:0;width:100%;height:100%;top:0;left:0"></div>');

      if (opts.theme && full) {
        s = '<div class="blockUI ' + opts.blockMsgClass + ' blockPage ui-dialog ui-widget ui-corner-all" style="z-index:'+(z+10)+';display:none;position:fixed">';
        if ( opts.title ) {
          s += '<div class="ui-widget-header ui-dialog-titlebar ui-corner-all blockTitle">'+(opts.title || '&nbsp;')+'</div>';
        }
        s += '<div class="ui-widget-content ui-dialog-content"></div>';
        s += '</div>';
      }
      else if (opts.theme) {
        s = '<div class="blockUI ' + opts.blockMsgClass + ' blockElement ui-dialog ui-widget ui-corner-all" style="z-index:'+(z+10)+';display:none;position:absolute">';
        if ( opts.title ) {
          s += '<div class="ui-widget-header ui-dialog-titlebar ui-corner-all blockTitle">'+(opts.title || '&nbsp;')+'</div>';
        }
        s += '<div class="ui-widget-content ui-dialog-content"></div>';
        s += '</div>';
      }
      else if (full) {
        s = '<div class="blockUI ' + opts.blockMsgClass + ' blockPage" style="z-index:'+(z+10)+';display:none;position:fixed"></div>';
      }
      else {
        s = '<div class="blockUI ' + opts.blockMsgClass + ' blockElement" style="z-index:'+(z+10)+';display:none;position:absolute"></div>';
      }
      lyr3 = $(s);

      // if we have a message, style it
      if (msg) {
        if (opts.theme) {
          lyr3.css(themedCSS);
          lyr3.addClass('ui-widget-content');
        }
        else
          lyr3.css(css);
      }

      // style the overlay
      if (!opts.theme /*&& (!opts.applyPlatformOpacityRules)*/)
        lyr2.css(opts.overlayCSS);
      lyr2.css('position', full ? 'fixed' : 'absolute');

      // make iframe layer transparent in IE
      if (msie || opts.forceIframe)
        lyr1.css('opacity',0.0);

      //$([lyr1[0],lyr2[0],lyr3[0]]).appendTo(full ? 'body' : el);
      var layers = [lyr1,lyr2,lyr3], $par = full ? $('body') : $(el);
      $.each(layers, function() {
        this.appendTo($par);
      });

      if (opts.theme && opts.draggable && $.fn.draggable) {
        lyr3.draggable({
          handle: '.ui-dialog-titlebar',
          cancel: 'li'
        });
      }

      // ie7 must use absolute positioning in quirks mode and to account for activex issues (when scrolling)
      var expr = setExpr && (!$.support.boxModel || $('object,embed', full ? null : el).length > 0);
      if (ie6 || expr) {
        // give body 100% height
        if (full && opts.allowBodyStretch && $.support.boxModel)
          $('html,body').css('height','100%');

        // fix ie6 issue when blocked element has a border width
        if ((ie6 || !$.support.boxModel) && !full) {
          var t = sz(el,'borderTopWidth'), l = sz(el,'borderLeftWidth');
          var fixT = t ? '(0 - '+t+')' : 0;
          var fixL = l ? '(0 - '+l+')' : 0;
        }

        // simulate fixed position
        $.each(layers, function(i,o) {
          var s = o[0].style;
          s.position = 'absolute';
          if (i < 2) {
            if (full)
              s.setExpression('height','Math.max(document.body.scrollHeight, document.body.offsetHeight) - (jQuery.support.boxModel?0:'+opts.quirksmodeOffsetHack+') + "px"');
            else
              s.setExpression('height','this.parentNode.offsetHeight + "px"');
            if (full)
              s.setExpression('width','jQuery.support.boxModel && document.documentElement.clientWidth || document.body.clientWidth + "px"');
            else
              s.setExpression('width','this.parentNode.offsetWidth + "px"');
            if (fixL) s.setExpression('left', fixL);
            if (fixT) s.setExpression('top', fixT);
          }
          else if (opts.centerY) {
            if (full) s.setExpression('top','(document.documentElement.clientHeight || document.body.clientHeight) / 2 - (this.offsetHeight / 2) + (blah = document.documentElement.scrollTop ? document.documentElement.scrollTop : document.body.scrollTop) + "px"');
            s.marginTop = 0;
          }
          else if (!opts.centerY && full) {
            var top = (opts.css && opts.css.top) ? parseInt(opts.css.top, 10) : 0;
            var expression = '((document.documentElement.scrollTop ? document.documentElement.scrollTop : document.body.scrollTop) + '+top+') + "px"';
            s.setExpression('top',expression);
          }
        });
      }

      // show the message
      if (msg) {
        if (opts.theme)
          lyr3.find('.ui-widget-content').append(msg);
        else
          lyr3.append(msg);
        if (msg.jquery || msg.nodeType)
          $(msg).show();
      }

      if ((msie || opts.forceIframe) && opts.showOverlay)
        lyr1.show(); // opacity is zero
      if (opts.fadeIn) {
        var cb = opts.onBlock ? opts.onBlock : noOp;
        var cb1 = (opts.showOverlay && !msg) ? cb : noOp;
        var cb2 = msg ? cb : noOp;
        if (opts.showOverlay)
          lyr2._fadeIn(opts.fadeIn, cb1);
        if (msg)
          lyr3._fadeIn(opts.fadeIn, cb2);
      }
      else {
        if (opts.showOverlay)
          lyr2.show();
        if (msg)
          lyr3.show();
        if (opts.onBlock)
          opts.onBlock.bind(lyr3)();
      }

      // bind key and mouse events
      bind(1, el, opts);

      if (full) {
        pageBlock = lyr3[0];
        pageBlockEls = $(opts.focusableElements,pageBlock);
        if (opts.focusInput)
          setTimeout(focus, 20);
      }
      else
        center(lyr3[0], opts.centerX, opts.centerY);

      if (opts.timeout) {
        // auto-unblock
        var to = setTimeout(function() {
          if (full)
            $.unblockUI(opts);
          else
            $(el).unblock(opts);
        }, opts.timeout);
        $(el).data('blockUI.timeout', to);
      }
    }

    // remove the block
    function remove(el, opts) {
      var count;
      var full = (el == window);
      var $el = $(el);
      var data = $el.data('blockUI.history');
      var to = $el.data('blockUI.timeout');
      if (to) {
        clearTimeout(to);
        $el.removeData('blockUI.timeout');
      }
      opts = $.extend({}, $.blockUI.defaults, opts || {});
      bind(0, el, opts); // unbind events

      if (opts.onUnblock === null) {
        opts.onUnblock = $el.data('blockUI.onUnblock');
        $el.removeData('blockUI.onUnblock');
      }

      var els;
      if (full) // crazy selector to handle odd field errors in ie6/7
        els = $('body').children().filter('.blockUI').add('body > .blockUI');
      else
        els = $el.find('>.blockUI');

      // fix cursor issue
      if ( opts.cursorReset ) {
        if ( els.length > 1 )
          els[1].style.cursor = opts.cursorReset;
        if ( els.length > 2 )
          els[2].style.cursor = opts.cursorReset;
      }

      if (full)
        pageBlock = pageBlockEls = null;

      if (opts.fadeOut) {
        count = els.length;
        els.stop().fadeOut(opts.fadeOut, function() {
          if ( --count === 0)
            reset(els,data,opts,el);
        });
      }
      else
        reset(els, data, opts, el);
    }

    // move blocking element back into the DOM where it started
    function reset(els,data,opts,el) {
      var $el = $(el);
      if ( $el.data('blockUI.isBlocked') )
        return;

      els.each(function(i,o) {
        // remove via DOM calls so we don't lose event handlers
        if (this.parentNode)
          this.parentNode.removeChild(this);
      });

      if (data && data.el) {
        data.el.style.display = data.display;
        data.el.style.position = data.position;
        data.el.style.cursor = 'default'; // #59
        if (data.parent)
          data.parent.appendChild(data.el);
        $el.removeData('blockUI.history');
      }

      if ($el.data('blockUI.static')) {
        $el.css('position', 'static'); // #22
      }

      if (typeof opts.onUnblock == 'function')
        opts.onUnblock(el,opts);

      // fix issue in Safari 6 where block artifacts remain until reflow
      var body = $(document.body), w = body.width(), cssW = body[0].style.width;
      body.width(w-1).width(w);
      body[0].style.width = cssW;
    }

    // bind/unbind the handler
    function bind(b, el, opts) {
      var full = el == window, $el = $(el);

      // don't bother unbinding if there is nothing to unbind
      if (!b && (full && !pageBlock || !full && !$el.data('blockUI.isBlocked')))
        return;

      $el.data('blockUI.isBlocked', b);

      // don't bind events when overlay is not in use or if bindEvents is false
      if (!full || !opts.bindEvents || (b && !opts.showOverlay))
        return;

      // bind anchors and inputs for mouse and key events
      var events = 'mousedown mouseup keydown keypress keyup touchstart touchend touchmove';
      if (b)
        $(document).bind(events, opts, handler);
      else
        $(document).unbind(events, handler);

    // former impl...
    //    var $e = $('a,:input');
    //    b ? $e.bind(events, opts, handler) : $e.unbind(events, handler);
    }

    // event handler to suppress keyboard/mouse events when blocking
    function handler(e) {
      // allow tab navigation (conditionally)
      if (e.type === 'keydown' && e.keyCode && e.keyCode == 9) {
        if (pageBlock && e.data.constrainTabKey) {
          var els = pageBlockEls;
          var fwd = !e.shiftKey && e.target === els[els.length-1];
          var back = e.shiftKey && e.target === els[0];
          if (fwd || back) {
            setTimeout(function(){focus(back);},10);
            return false;
          }
        }
      }
      var opts = e.data;
      var target = $(e.target);
      if (target.hasClass('blockOverlay') && opts.onOverlayClick)
        opts.onOverlayClick(e);

      // allow events within the message content
      if (target.parents('div.' + opts.blockMsgClass).length > 0)
        return true;

      // allow events for content that is not being blocked
      return target.parents().children().filter('div.blockUI').length === 0;
    }

    function focus(back) {
      if (!pageBlockEls)
        return;
      var e = pageBlockEls[back===true ? pageBlockEls.length-1 : 0];
      if (e)
        e.focus();
    }

    function center(el, x, y) {
      var p = el.parentNode, s = el.style;
      var l = ((p.offsetWidth - el.offsetWidth)/2) - sz(p,'borderLeftWidth');
      var t = ((p.offsetHeight - el.offsetHeight)/2) - sz(p,'borderTopWidth');
      if (x) s.left = l > 0 ? (l+'px') : '0';
      if (y) s.top  = t > 0 ? (t+'px') : '0';
    }

    function sz(el, p) {
      return parseInt($.css(el,p),10)||0;
    }

  }


  /*global define:true */
  if (typeof define === 'function' && define.amd && define.amd.jQuery) {
    define(['jquery'], setup);
  } else {
    setup(jQuery);
  }

})();


