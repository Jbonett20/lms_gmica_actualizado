import { SweeAlert } from "../helpers/js/SweeAlert.js";
$(document).ready(function() {
	consultar_chatforo()
	//consult_allmsj()


});
var id_mensaje = 0; 
var id_chatnew = 0;

$('#env_comentario').click(function() {
	comentarMensaje();
});

	setInterval(function(){ consult_allmsj(); }, 100);

 //setTimeout(function(){ consult_allmsj(); },100 );
function consult_allmsj(){
	$.ajax({
		url: 'controllers/foros_tutor_detalle.php',
		type: 'POST',
		dataType: 'JSON',
		data: {opcn: 'consultar_mensajes'},
	})
	.done(function(data) {
	    if (data.length != 0) {
			$('#mensajes').html('')
			$('#foro_name').html('Foro: ' + data[0].foro_name);
		}
		
		let message = '';
	    
			$.each(data, function(index, val) {
				 message += `<div class="media innerAll inner-2x border-bottom margin-none" value="${val.forochat_id}">
					<div class="pull-left media-object" style="width:100px">
						<div class="text-center">
							<a href="#" class="clearfix">
								<img src="../assets/images/usuarios/${val.image}" class="rounded-none" style="width: 74px;"/>
							</a>
							<small class="text-small">Miembro Activo</small>
							
						</div>
					</div>
					<div class="media-body">
						<small class="pull-right label label-default">${val.date_cration}</small>
						<h5><a href="" class="text-primary">${val.name_user}</a> <span>escribió:</span></h5>
						<p style="text-transform: capitalize; color:black;">${val.mensaje}</p>
						<small class="display-block text-muted">
							Escrito por <a href="" style="text-transform: capitalize;">${val.name_user}</a> | 
							Posteado en <a href="" style="text-transform: capitalize;">${val.foro_name}</a> |
							<span class="text-success"><i class="fa fa-check"></i> Aprobada</span>
						</small>
						<br>
						<button type="button" class="btn btn-light btn-sm" data-toggle="modal" data-target="#modalComentarios" data-mensaje="${val.mensaje}" data-user="${val.user_id}" data-forochat-id="${val.forochat_id}">Comentarios (${val.count_comentarios})</button>
					</div>
					<div class="text-right innerAll">
					<button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#dialogo1" data-forochat="${val.forochat_id}" data-user="${val.user_id}">Comentar</button>
				</div>
				</div>`;
				   id_chatnew = val.forochat_id

			});
			 		 if (id_chatnew > id_mensaje) {
						  	$('.widget #lis_chat').append(message);
						  	id_mensaje = id_chatnew
					 	}

	}).fail(function() {
		console.log("error");
	})
 
	
}

$('#dialogo1').on('show.bs.modal', function (event) {
	let button = $(event.relatedTarget); 
	let forochat_id = button.data('forochat'); 
	$(this).find('#forochat_id_modal').val(forochat_id);
});

function comentarMensaje() {
    let forochat_id = $('#forochat_id_modal').val();
    let comentario = $('#comentarie').val();
    let enviarSolicitud = true; // Variable para controlar el envío de la solicitud

    if (comentario === '' || !comentario.trim()) {
        let message = $('#er');
        message.text('El comentario no puede estar vacío.').css('color', 'red');
        enviarSolicitud = false; 
		
    }

    if (enviarSolicitud) {
        $.ajax({
            url: 'controllers/foros_tutor_detalle.php',
            type: 'POST',
            dataType: 'JSON',
            data: { opcn: 'comentarMensaje', forochat_id: forochat_id, comentario: comentario },
            success: function(data) {
                console.log(data);
                setTimeout(function() {
                    location.reload(); 
                }, 400);
            },
            error: function(xhr, status, error) {
                console.error('Error en la solicitud AJAX:', error);
            }
        });
    }

    return false;
}




function recortarTexto(texto, limitePalabras) {
    let palabras = texto.split(' ');
    if (palabras.length > limitePalabras) {
        palabras = palabras.slice(0, limitePalabras);
        return palabras.join(' ') + '...';
    } else {
        return texto;
    }
}
$('#modalComentarios').on('show.bs.modal', function(event) {
    let button = $(event.relatedTarget);
    let forochatId = button.data('forochat-id'); 
    let mensaje = button.data('mensaje'); 

	let tituloCorto = recortarTexto(mensaje, 10); 
    
    let modal = $(this);
    modal.find('.modal-title').text(tituloCorto);
    $.ajax({
        url: 'controllers/foros_tutor_detalle.php',
        type: 'POST',
        dataType: 'JSON',
        data: { opcn: 'obtenerComentarios', forochatId: forochatId },
        success: function(data) {
            let comentariosHTML = '';

			$.each(data.comentarios, function(index, comentario) {
				comentariosHTML += '<div class="card">';
				comentariosHTML += '<div class="card-body">';
				comentariosHTML += '<h5 class="card-title"><strong>' + comentario.name_user + '</strong></h5>';
				comentariosHTML += '<p class="card-text">' + comentario.comentario + '</p>';
				comentariosHTML += '<small class="text-muted">' + comentario.fecha_creacion + '</small>';
				comentariosHTML += '</div>';
				comentariosHTML += '<hr>'; 		
				comentariosHTML += '</div>'; 
			});
			$('#comentariosBody').css({
				'max-height': '400px', 
				'overflow-y': 'auto' 
			});
            $('#comentariosBody').html(comentariosHTML);
        },
        error: function(xhr, status, error) {
            console.error(error);
        }
    });
});
// limpiar los campos de la modal que muestra los comentarios
$('.btn_cerrar_comentario').click(function(){
	  $('#comentariosBody').html('');
	  $('#modalComentarios').modal('hide');
});

$('#modalComentarios').on('hidden.bs.modal', function(event) {
	$('#comentariosBody').html('');
});
// fin

// limpiar los campos de la modal que envia los comentarios
$('.btn_cerrar_comentar').click(function(){
	$('#comentarie').val('');
	$('#modalComentarios').modal('hide');
    $('#er').text('');
});

$('#dialogo1').on('hidden.bs.modal', function(event) {
  $('#comentarie').val('');
  $('#er').text('');
});
// fin
function consultar_chatforo(){
	$.ajax({
		url: 'controllers/foros_tutor_detalle.php',
		type: 'POST',
		dataType: 'JSON',
		data: {opcn: 'consultar_chatforo'},
	})
	.done(function(data) {
		//console.log(data);
		if (data.length == 0) {
			$('#foro_name').html('Foro: ')
			$('#mensajes').html('no hay mensajes')
		}else{
			$('#foro_name').html('Foro: '+data[0]['foro_name'])
		}
		
		let message = '';
		
			$.each(data, function(index, val) {
				
				 message += `<div class="media innerAll inner-2x border-bottom margin-none" data-value="${val.forochat_id}">
					<div class="pull-left media-object" style="width:100px">
						<div class="text-center">
							<a href="#" class="clearfix">
								<img src="../assets/images/usuarios/${val.image}" class="rounded-none" style="width: 74px;"/>
							</a>
							<small class="text-small">Miembro Activo</small>
							
						</div>
					</div>
					<div class="media-body">
						<small class="pull-right label label-default">${val.date_cration}</small>
						<h5><a href="" class="text-primary">${val.name_user}</a> <span>escribió:</span></h5>
						<p style="color:black;">${val.mensaje}</p>
						<small class="display-block text-muted">
							Escrito por <a href="" style="text-transform: capitalize;">${val.name_user}</a> | 
							Posteado en <a href="" style="text-transform: capitalize;">${val.foro_name}</a> |
							<span class="text-success"><i class="fa fa-check"></i> Aprobada</span>
						</small>
					</div>
				</div>`;
				
				if (data.length-1) {
					 id_mensaje = val.forochat_id;
					//console.log('entra en IF');
				}else{
					id_mensaje = val.forochat_id;
				}		
			});

			$('.widget #lis_chat').html(message);
			//console.log(id_mensaje);
	

	})
	.fail(function() {
		console.log("error");
	})
	
}

function newMessage(){
let	message = $('#message').val()
	if($.trim(message) == '') {
		SweeAlert("error", "Error", `Debe escribir al menos un mensaje`);
		return false;
	}

	$.ajax({
		url: 'controllers/foros_tutor_detalle.php',
		type: 'POST',
		dataType: 'JSON',
		data: {opcn: 'enviar_message', message:message},
	})
	.done(function(data) {
		//console.log(data);
		 $('#message').val(null)
		 consult_allmsj()
		// let message = ''
		// $.each(data, function(index, val) {
		// 	  message += `<div class="media innerAll inner-2x border-bottom margin-none">
		// 			<div class="pull-left media-object" style="width:100px">
		// 				<div class="text-center">
		// 					<a href="#" class="clearfix">
		// 						<img src="../assets/images/usuarios/${val.image}" class="rounded-none" style="width: 74px;"/>
		// 					</a>
		// 					<small class="text-small">Miembro Activo</small>
		// 					<div class="innerT half">
		// 						<a href="" class="text-muted"><i class="icon-user-1"></i></a>
		// 						<a href="" class="text-muted"><i class="icon-trophy-fill"></i></a>
		// 						<a href="" class="text-muted"><i class="icon-star-fill"></i></a>
		// 					</div>
		// 				</div>
		// 			</div>
		// 			<div class="media-body">
		// 				<small class="pull-right label label-default">15/05/2015 12:45:19</small>
		// 				<h5><a href="" class="text-primary">${val.name_user}</a> <span>escribió:</span></h5>
		// 				<p style= "text-transform: capitalize; color:black;">${val.mensaje}</p>
		// 				<small class="display-block text-muted">
		// 					Escrito por <a href="" style="text-transform: capitalize;">${val.name_user}</a> | 
		// 					Posteado en <a href="" style="text-transform: capitalize;">${val.foro_name}</a> |
		// 					<span class="text-success"><i class="fa fa-check"></i> Aprobada</span>
		// 				</small>
		// 			</div>
		// 		</div>`;
		// });
		
		// 	$('.widget #lis_chat').html(message);
			//consultar_chatforo();

	})
	.fail(function() {
		console.log("error");
	})
	
	
}


$(window).on('keydown', function(e) {
	  if (e.which == 13) {
	  	
	    newMessage();
	    return false;
	  }
});

$('#frm_menssage').submit(function(event) {
	event.preventDefault();
	
    newMessage();


});

