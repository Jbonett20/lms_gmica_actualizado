$(document).ready(function() {
	consultar_Tickets()
});

function consultar_Tickets(){
$('#tabla_info').DataTable().clear().destroy();
	$.ajax({
		url: 'controllers/crear_tickets.php',
		type: 'POST',
		dataType: 'JSON',
		data: {opcn: 'consultar_Tickets'},
	})
	.done(function(data) {
		console.log(data);
		var table = '';
		var status = '';
		for (var i = 0; i < data.length; i++) {
			 var editar = '<a id="editar" class="label label-success" data-toggle="modal" data-target="#modal_editar" data-user_id="'+data[i].user_id+'" data-nombre="'+data[i].nombre+'" data-id_tickets="'+data[i].id_tickets+'" data-email="'+data[i].email+'"><i class="fa fa-pencil"></i></a> ';
			 
			  table+='<tr>';
              table+='<td>'+data[i].id_tickets+'</td>';
              table+='<td>'+data[i].date_creation+'</td>';
              table+='<td>'+data[i].identificacion+'</td>';
              table+='<td>'+data[i].nombre+'</td>';
              table+='<td>'+data[i].plataforma+'</td>';
              if (data[i].date_solution != null) {
			  	  table+='<td>'+data[i].date_solution+'</td>';
			  }else{
			  	  table+='<td style="color:green">En espera</td>';

			  };

              if (data[i].status == 0) {
			  	  table+='<td style="color:green">Abierto</td>';
			  }else{
			  	  table+='<td style="color:red">Cerrado</td>';

			  }
              table+='<td>'+editar+'</td>';

              // table+='<td>'+data[i].Description+'</td>';
              // table+='<td>'+data[i].image+'</td>';
              // table+='<td>'+data[i].date_solution+'</td>';
              // table+='<td>'+data[i].id_encargado+'</td>';
              // table+='<td>'+data[i].description_solution+'</td>';
              // table+='<td>'+data[i].image_solution+'</td>';
			  table+='</tr>';


		}

		$('#tabla_info tbody').html(table)
		//$('#tabla_info').DataTable();
		var table = $('#tabla_info').DataTable({
			order:[[1,"desc"]],
			'destroy': true
		});


		})
		.fail(function() {
			console.log("error");
		})
}
var nombre = '';
var email = '';
var id_tickets = '';
$('body').on('click', '#editar', function(event) {
	event.preventDefault();
	           // limpiar formulario
				$("#frm_response")[0].reset();
				$("#photo").attr('src','')

			    id_tickets = $(this).data('id_tickets');
			var user_id = $(this).data('user_id');
			    nombre = $(this).data('nombre');
			    email = $(this).data('email');
			//console.log(id_tickets +' '+ user_id);

			$.ajax({
				url: 'controllers/crear_tickets.php',
				type: 'POST',
				dataType: 'JSON',
				data: {opcn: 'consul_Tic_user',user_id, id_tickets},
			})
			.done(function(data) {
				console.log(data);
				var datos1 = '';
				var datos2 = '';
				var valida = false;
				for (var i = 0; i < data.length; i++) {
					if (data[i].tabla == 'generated') {
						$('#nombre_generate').html(nombre);
						$('#mensaje').html(data[i].Description +' '+nombre);
						datos1+=`	<spa>Tickets_id: ${id_tickets}</span> <> <spa>De: ${nombre}</span>
					                <textarea name="mensaje_g" style="width: 100%;height: 317px;margin: 0px;border: 2px solid; color: black">${data[i].Description}
					                </textarea><img src="../assets/Logos_tickets/library/${data[i].image}" alt="" style="width:100%">`;
					} 
				   else if(data[i].tabla == 'response'){
						console.log('si esta respondido')
						valida = true;
						datos2 +=`<spa>Respuesta por: ${data[i].nombre}</span>
					                <textarea id="mensaje_r" name="mensaje_r" style="width: 100%;height: 317px;margin: 0px;border: 2px solid; color: black">${data[i].Description}
					                </textarea><img id="photo" src="../assets/Logos_tickets/library/${data[i].image}" alt="" style="width:100%">`;
					}
				}
					
				$('#generated').html(datos1);
				if (valida) {
					$('#response').html(datos2)
					$('#response2').css({display: 'none'});
				}else{
					$('#response').empty()
					$('#response2').css({display: 'block'});

				}
				
				$('img').addClass('zoom');
				

			})
			.fail(function() {
				console.log("error");
			})
			
	
});


//previsualizar foto antes de subirla

$(function() {

  $('#file-photo').change(function(e) {
      addImage(e);
     });

     function addImage(e){
      var file = e.target.files[0],
      imageType = /image.*/;

      if (!file.type.match(imageType))
       return;

      var reader = new FileReader();
      reader.onload = fileOnload;
      reader.readAsDataURL(file);
     }

     function fileOnload(e) {
      var result=e.target.result;
      $('#photo').attr("src",result).hide().fadeIn('slow');

     }

});

//------------------Insertar Archivos---------------------------------//
        $("#frm_response").submit(function(e) {
            e.preventDefault();
            
            var data = new FormData();
            // var file = document.getElementById('file-archivo').files[0];
            // var photo_new = file == undefined ? '' : file ;
             var file = document.getElementById('file-photo').files[0];
            var photo_new = file == undefined ? '' : file;
            data.append('photo_new', photo_new);

            var other_data = $(this).serializeArray();
            $.each(other_data, function(key, input) {
                data.append(input.name, input.value);
            });

            // console.log(other_data)
            // console.log(file)
            // console.log(photo_new)
            // console.log(data)var emailnombre
            data.append('id_tickets',id_tickets )
            data.append('nombre',nombre )
            data.append('email',email )
            data.append('opcn', 'ticket_response');
            
            $.ajax({
                  url:          'controllers/crear_tickets.php',
                  data:         data,
                  contentType:  false,
                  processData:  false,
                  type:         'POST',
                  dataType:     'JSON',
            })
                .done(function(data) {
                	console.log(data)
                    // if (data.error) {
                    //     alert(data.msj)
                    // } else {
                    //     $('#addUsuarioModal').modal('hide');
                    //     $('#resultados').css('display', 'block')
                    //     $("#resultados").fadeOut(5000)
                    //     consultarusuarios()
                    // }
                    // $('#modal_editar').modal('hide');
                    $('.cerrar').click();
                swal("Se ha generado tu ticket!", "Respuesta Envianda!", "success");

                consultar_Tickets()

                })
                .fail(function() {
                    console.log("error");
                })

        });





