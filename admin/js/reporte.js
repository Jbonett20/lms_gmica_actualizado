$(document).ready(function() {
	
	$.ajax({
		url: 'controllers/crear_tickets.php',
		type: 'POST',
		dataType: 'JSON',
		data: {opcn: 'generar_Reporte'},
	})
	.done(function(data) {
		console.log(data);
		
		    var fechafinal
		    var tabla  = '';

			for (var i = 0; i < data.length; i++) {
			 var editar = '<a id="editar" class="label label-success" data-toggle="modal" data-target="#modal_editar" data-user_id="'+data[i].user_id+'" data-nombre="'+data[i].nombre+'" data-id_tickets="'+data[i].id_tickets+'" data-email="'+data[i].email+'"><i class="fa fa-pencil"></i></a> ';
			  // fechaC = data[i].date_creation.substr(-20,10);
			  // fechaS = data[i].date_solution.substr(-20,10);
			  if (data[i].date_solution != null) {
			  	var fechaInicio = new Date(data[i].date_creation.substr(-20,10))
			    var fechaFin    = new Date(data[i].date_solution.substr(-20,10))
			    var diff = fechaFin - fechaInicio;
			        
			        if (diff/(1000*60*60) > 0) {
			        	fechafinal = diff/(1000*60*60)+' Horas';
			           
			        }else if (diff/(1000*60*60) == 0) {
			        	fechaInicio = new Date(data[i].date_creation).getTime();
					    fechaFin    = new Date(data[i].date_solution).getTime();
					    diff = fechaFin - fechaInicio;
					    fechafinal = diff/(1000*60);
					    
			           	
				           if (fechafinal < 1.0) {
				          
				        	  fechafinal = diff/(1000*60)+ ' Segundos';
				        	}else{
				        		fechafinal = diff/(1000*60)+ ' Minutos';
				        	}

				        	
			        }

			  }else{
			  		fechafinal = ''
			  }
			  
			  tabla+='<tr>';
              tabla+='<td>'+data[i].id_tickets+'</td>';
              tabla+='<td>'+data[i].date_creation+'</td>';
              tabla+='<td>'+data[i].identificacion+'</td>';
              tabla+='<td>'+data[i].nombre+'</td>';
              tabla+='<td> <div style="overflow-y: scroll; height:150px; width: auto;background-color: #ffffff82;">'+data[i].Description+'</div></td>';
              if (data[i].image == '') {
				  	tabla+='<td> </td>';			  	  
			  }else{
			  	  	tabla+='<td>'+ 'https://autotrain.com.co/Tickets/assets/Logos_tickets/library/'+data[i].image+'</td>';
			  }
              tabla+='<td>'+data[i].plataforma+'</td>';
             
              if (data[i].status == 0) {
			  	    tabla+='<td style="color:green">Abierto</td>';
			  }else{
			  	    tabla+='<td style="color:red">Cerrado</td>';
			  }

			  		tabla+='<td>'+data[i].desarrollador+'</td>';
              		tabla+='<td> <div style="overflow-y: scroll; height:150px; width: auto;background-color: #ffffff82;">'+data[i].description_solution+'</div></td>';

              if (data[i].image_solution == '' || data[i].image_solution == null) {
				  	tabla+='<td> </td>';			  	  
			  }else{
			  	  	tabla+='<td>'+ 'https://autotrain.com.co/Tickets/assets/Logos_tickets/library/'+data[i].image_solution+'</td>';
			  }
              
           	  if (data[i].date_solution != null) {
			  	    tabla+='<td>'+data[i].date_solution+'</td>';
			  }else{
			  	  	tabla+='<td style="color:green">En espera</td>';
			  }
				    tabla+='<td style="color:green">'+fechafinal+'</td>';
			  
			 
			  tabla+='</tr>';


		    }
		    $('#tabla_reporte tbody').html(tabla)
			$('#tabla_reporte').DataTable({
			"language": {
                      "sProcessing": "Procesando...",
                      "sLengthMenu": "",
                      "sZeroRecords": "No se encontraron resultados",
                      "sEmptyTable": "Ningun dato disponible en esta tabla",
                      "sInfo": "Mostrando registros del Inicio al Final de un total de TOTAL registros",
                      "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                      "sInfoFiltered": "(de MAX registros)",
                      "sInfoPostFix": "",
                      "sSearch": "Buscar:",
                      "sUrl": "",
                      "sInfoThousands": ",",
                      "sLoadingRecords": "Cargando...",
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
                      pageLength: 12,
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
                       columns: [0,1,2,3,4,5],
                      }
                      },
                      {extend: 'print',text: '<i class="las la-print">IMPRIMIR</i>', filename: 'clientes_autotrain'}
                      ],
                        
                        deferRender:    true,
			            scrollX:        true,
			            scrollCollapse: true,
			            scroller: true
		});

	})
	.fail(function() {
		console.log("error");
	})
	
});

