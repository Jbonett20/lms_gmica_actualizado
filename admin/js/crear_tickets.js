$(document).ready(function() {
	consultar_Plataformas()
	consul_tickets_generate()


});


var info = '';
function consultar_Plataformas(){

	$.ajax({
		url: 'controllers/crear_tickets.php',
		type: 'POST',
		dataType: 'JSON',
		data: {opcn: 'consultar_Plataformas'},
	})
	.done(function(data) {
		//console.log(data);
		info = data
		var datos = "";
		for (var i = 0; i < data.length; i++) {
			   datos += '<option value="'+data[i].id_plataforma+'">'+data[i].plataforma+' </option>';

			   if (data[i].id_plataforma == 1) {
			   	 $('#img_plataforma').attr('src', '../assets/Logos_tickets/'+data[i].imagen+'');
			   }
	      
		}

		$('#plataforma_id').html(datos)
		$('#plataforma_id').select2({
			placeholder: "Seleccione una plataforma",
		    allowClear: true
		});
		imagen()

	})
	.fail(function() {
		console.log("error");
	})	

}

//var plataforma_id = '';
$('#plataforma_id').change(function(event) {
	plataforma_id = $('#plataforma_id').val()
	imagen(plataforma_id)

	if (plataforma_id== 1) {
		$('#color_fondo').css('background','white')
	} else if (plataforma_id== 6) {
		$('#color_fondo').css('background','rgb(245 245 245 / 45%)')

	}else {
		$('#color_fondo').css('background','#00000073')

	}




});


function imagen(plataforma_id){
	

	//console.log('esto es : '+plataforma_id);
	// console.log(info);

		for (var i = 0; i < info.length; i++) {
			
			if (info[i].id_plataforma == plataforma_id) {
			   	$('#img_plataforma').attr('src', '../assets/Logos_tickets/'+info[i].imagen+'');
			   	//console.log('si')

			   }
			 
		}
    
}

//------------------Insertar Archivos---------------------------------//
        $("#frm_tickets").submit(function(e) {
            e.preventDefault();
        
            var data = new FormData();
            var file = document.getElementById('file-photo').files[0];
            var photo_new = file == undefined ? '' : file ;
              data.append('photo_new', photo_new );

            var other_data = $( this ).serializeArray();
            $.each(other_data,function(key,input){
              data.append(input.name,input.value);
            });

            // console.log(other_data)
            // console.log(file)
            // console.log(photo_new)
            // console.log(data)

            data.append('opcn', 'insertar_tickets' );
            
            $.ajax({
                  url:          'controllers/crear_tickets.php',
                  data:         data,
                  contentType:  false,
                  processData:  false,
                  type:         'POST',
                  dataType:     'JSON',
            })
                .done(function(data) {
                	//console.log(data)
                	consul_tickets_generate()
                	swal("Se ha generado su Ticket!", "daremos respuesta en un plazo maximo de 72 horas!", "success");
                	$("#frm_tickets")[0].reset();
                	 $("#photo").attr('src','')
                	   $('#DIV1').css('display','none')
      					$('#DIV2').css('display','block')

              

                })
                .fail(function() {
                    console.log("error");
                })

        });


function consul_tickets_generate(){
$('#tabla_info').DataTable().clear().destroy();
	$.ajax({
		url: 'controllers/crear_tickets.php',
		type: 'POST',
		dataType: 'JSON',
		data: {opcn: 'consul_tickets_generate'},
	})
	.done(function(data) {
		//console.log(data);
		var table = '';
		var status = '';
		for (var i = 0; i < data.length; i++) {
			 var editar = '<a id="editar" class="label label-success" data-toggle="modal" data-target="#modal_editar" data-user_id="'+data[i].user_id+'" data-nombre="'+data[i].nombre+'" data-id_tickets="'+data[i].id_tickets+'"><i class="fa fa-eye"></i>';
			 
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
		
		
		  tabla = $('#tabla_info').DataTable({
			order:[[1,"DESC"]],
			'destroy': true,
			"language": {
		      "sProcessing": "Procesando...",
		      "sZeroRecords": "No se encontraron resultados",
		      "sEmptyTable": "Ningun dato disponible en esta tabla",
		      "oPaginate": {
		      "sFirst": "Primero",
		      "sLast": "0‰3ltimo",
		      "sNext": "Siguiente",
		      "sPrevious": "Anterior"
		      },
		      "oAria": {
		      "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
		      "sSortDescending": ": Activar para ordenar la columna de manera descendente"
		      }
		      }
		      ,
		      dom: 'lBfrtip',
		      pageLength: 15,
		      buttons: [
		      {extend : 'excelHtml5',
		      text: '<i class="las la-file-excel">EXCEL</i>',
		      filename: 'clientes_autotrain',
		      },
		      {extend : 'pdfHtml5',
		      text: '<i class="las la-file-pdf">PDF</i>',
		      //orientation: 'landscape',
		      filename: 'clientes_autotrain',
		      exportOptions: {
		      // columns: [0,1,2,3,4,5,6,7,8],
		      }
		      },
		      {extend: 'print',text: '<i class="las la-print">IMPRIMIR</i>', filename: 'clientes_autotrain'}
		      ]
        
		});
	})
	.fail(function() {
		console.log("error");
	})
	
}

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


 $('#atras').click(function(event) {
      $('#DIV1').css('display','none')
      $('#DIV2').css('display','block')

      $("#file-photo").val('')
	  $("#textarea").val('')
	  $("#photo").attr('src','')
  });



$("#atras").hover(function(){
     $(this).css({'background': '#b33f3f', 'color': '#fffefe', 'border': '2px solid #c52f2b', 'border-radius': '69px', 'padding': '0px 15px 0px 15px', 'font-size': '24px', 'margin-bottom': '3px', });
    }, function(){
     $(this).css({'background': 'white', 'color': 'black', 'border': '2px solid #c52f2b', 'border-radius': '69px', 'padding': '0px 15px 0px 15px', 'font-size': '24px', 'margin-bottom': '3px', });
  });



  $('#add_tickets').click(function(event) {
  	
      $('#DIV1').css('display','block')
      $('#DIV2').css('display','none')
  });



$("#add_tickets").hover(function(){
     $(this).css({'background': '#b33f3f', 'color': '#fffefe', 'border': '2px solid #c52f2b', 'border-radius': '69px', 'padding': '0px 15px 0px 15px', 'font-size': '24px', 'margin-bottom': '3px', });
    }, function(){
     $(this).css({'background': 'white', 'color': 'black', 'border': '2px solid #c52f2b', 'border-radius': '69px', 'padding': '0px 15px 0px 15px', 'font-size': '24px', 'margin-bottom': '3px', });
  });

$('body').on('click', '#editar', function(event) {
	event.preventDefault();
			
			    id_tickets = $(this).data('id_tickets');
			var user_id = $(this).data('user_id');
			var nombre = $(this).data('nombre')
			//console.log(id_tickets +' '+ user_id);

			$.ajax({
				url: 'controllers/crear_tickets.php',
				type: 'POST',
				dataType: 'JSON',
				data: {opcn: 'consul_Tic_user',user_id, id_tickets},
			})
			.done(function(data) {
				//console.log(data);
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
						//console.log('si esta respondido')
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
