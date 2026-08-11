<?php 
if (isset($_POST['opcn'])) {
	include_once('../models/crear_tickets.php');
	
	$tickets = new tickets;

	if ($_POST['opcn']=='consultar_Plataformas') {
		
		$resul = $tickets->consultar_Plataformas();
		echo json_encode($resul);
	}
	if ($_POST['opcn']=='insertar_tickets') {

		 if( isset( $_FILES['photo_new'] ) ){
                            
                            //$obj_global = new Funciones();

                            $ruta       =   '../../assets/Logos_tickets/library/'; // carpeta donde se va a copiar el archivo
                            $temporal   =   $_FILES['photo_new']['tmp_name']; // Archivo temporal del archivo
                            $nombre     =   $_FILES['photo_new']['name']; // nombre temppral del archivo
                            $iniciales  =   'archivo'; // Iniciales que se le quiere poner al archivo, esto es para renombrarlo
                            $archivo_anterior = '';
							$extencion      =   strtolower(substr( $nombre, -5 ) ); // Capruramos los 6 ultimos caracteres del nombre dle archivo y lo convertimos a minuscula
							                           // print_r($extencion);
                            $array_ext      =   explode('.', $extencion); // partimos el nombre del archivo por el punto y armamos un array
                           // print_r($array_ext);
                            
                   			// esta condicion se realizo por este caso ..jpg, las imagenes tenian dos puntos y se guardaban sin extencion 
                   			//modificado el martes 22 Dic 2020 freddy mendoza
                            if ($array_ext[1]) {
                            	$extencion      =   '.'.$array_ext[1];
                            } else if ($array_ext[2]) {
                            		$extencion      =   '.'.$array_ext[2];
                            }else if ($array_ext[3]) {
                            		$extencion      =   '.'.$array_ext[3];
                            }


                   		   $hoy   =   getdate(); /*Funcion que captura fecha y hora en un array*/

                   	       $fecha =   $hoy['year'].$hoy['mon'].$hoy['mday'].$hoy['hours'].$hoy['minutes'].$hoy['seconds'];
                           $fecha	.= 	rand(0, 100);
                           $nombre_final  =   $iniciales.'_'.$fecha.$extencion;

                          if ( copy ( $temporal, $ruta.$nombre_final ) ) {

                            $accion = $nombre_final;

                            if ( file_exists( $ruta.$archivo_anterior ) and $archivo_anterior != '' ) {

                                $respuesta['existe'] = "existe";
                                if( unlink( $ruta.$archivo_anterior ) ){
                                    $respuesta['borrado'] = "borrado";
                                }else{
                                    echo "no borrado";
                                }

                            }else{
                                //echo "no existe";
                            }

                           }else{

                             echo "no copiado";
                             $accion = false;
                            }
                       
                         

                             if( !$accion ){
                                    echo $json['msj'] = 'Error al subir imagen';
                                }else{
                                    $_POST['Imagen_url']  = $accion;
                                    $tickets_v = tickets::crear_tickets($_POST);
                                    echo json_encode($tickets_v);
                                }

                        }else{
                        	 $_POST['Imagen_url'] = '';
                            $tickets_v = tickets::crear_tickets($_POST);
                            echo json_encode($tickets_v);
                        }
	}
	if ($_POST['opcn']=='consultar_Tickets') {
		//print_r($_SESSION);
		$resul = $tickets->consultar_Tickets();
		echo json_encode($resul);
	}
	if ($_POST['opcn']=='consul_Tic_user') {
			
			$result= $tickets::consul_Tic_user($_POST);
			echo json_encode($result);
	}
	if ($_POST['opcn']=='ticket_response') {

		 if( isset( $_FILES['photo_new'] ) ){
                            
                            //$obj_global = new Funciones();

                            $ruta       =   '../../assets/Logos_tickets/library/'; // carpeta donde se va a copiar el archivo
                            $temporal   =   $_FILES['photo_new']['tmp_name']; // Archivo temporal del archivo
                            $nombre     =   $_FILES['photo_new']['name']; // nombre temppral del archivo
                            $iniciales  =   'archivo'; // Iniciales que se le quiere poner al archivo, esto es para renombrarlo
                            $archivo_anterior = '';
							$extencion      =   strtolower(substr( $nombre, -5 ) ); // Capruramos los 6 ultimos caracteres del nombre dle archivo y lo convertimos a minuscula
							                           // print_r($extencion);
                            $array_ext      =   explode('.', $extencion); // partimos el nombre del archivo por el punto y armamos un array
                           // print_r($array_ext);

                   			// esta condicion se realizo por este caso ..jpg, las imagenes tenian dos puntos y se guardaban sin extencion 
                   			//modificado el martes 22 Dic 2020 freddy mendoza
                            if ($array_ext[1]) {
                            	$extencion      =   '.'.$array_ext[1];
                            } else if ($array_ext[2]) {
                            		$extencion      =   '.'.$array_ext[2];
                            }else if ($array_ext[3]) {
                            		$extencion      =   '.'.$array_ext[3];
                            }


                   		   $hoy   =   getdate(); /*Funcion que captura fecha y hora en un array*/

                   	       $fecha =   $hoy['year'].$hoy['mon'].$hoy['mday'].$hoy['hours'].$hoy['minutes'].$hoy['seconds'];
                           $fecha	.= 	rand(0, 100);
                           $nombre_final  =   $iniciales.'_'.$fecha.$extencion;

                          if ( copy ( $temporal, $ruta.$nombre_final ) ) {

                            $accion = $nombre_final;

                            if ( file_exists( $ruta.$archivo_anterior ) and $archivo_anterior != '' ) {

                                $respuesta['existe'] = "existe";
                                if( unlink( $ruta.$archivo_anterior ) ){
                                    $respuesta['borrado'] = "borrado";
                                }else{
                                    echo "no borrado";
                                }

                            }else{
                                //echo "no existe";
                            }

                           }else{

                             echo "no copiado";
                             $accion = false;
                            }
                       
                         

                             if( !$accion ){
                                    echo $json['msj'] = 'Error al subir imagen';
                                }else{
                                    $_POST['Imagen_url']  = $accion;
                                    $tickets_v = tickets::ticket_response($_POST);
                                    echo json_encode($tickets_v);
                                }

                        }else{
                        	$_POST['Imagen_url'] ='';
                            $tickets_v = tickets::ticket_response($_POST);
                            echo json_encode($tickets_v);
                        }
	}
	if ($_POST['opcn']=='consul_tickets_generate') {
		
		$result= $tickets::consul_tickets_generate();
			echo json_encode($result);
	}
    if ($_POST['opcn']=='generar_Reporte') {

        $result = $tickets::generar_Reporte();
                  echo json_encode($result);
    }

}