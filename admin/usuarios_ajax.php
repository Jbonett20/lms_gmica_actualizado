<?php
if(isset($_POST['opcn']) && $_POST['opcn']=="cargar"){
	include('models/usuarios.php');
	include('src/funciones_globales.php');
	include_once('models/Email.php');
	$usuario_Class = new Usuarios();
	$contador = 0;
	//$titulos = array('NOMBRES','APELLIDOS','IDENTIFICACIÓN','EMAIL','TELÉFONO','NACIMIENTO (YYYY-MM-DD)','INGRESO A LA EMPRESA (YYYY-MM-DD)','CARGO CONCESIONARIO','CONTRATACIÓN','GENERO','TIPO USUARIO','TRAYECTORIA', 'NIVEL ACADEMICO');
	$errores = [];
	$archivo_csv = Funciones::guardarCSV('archivo_csv','csv_','../assets/filescsv/');
	if(strpos($archivo_csv, "default") !== false){
		echo("No se pudo cargar el archivo ".$archivo_csv);
	}else{ //fin if -- validacion de que se halla cargado bien el archivo
		$archivo = fopen('../assets/filescsv/'.$archivo_csv, "r");
		

		while (($data = fgetcsv($archivo, 1000, ";")) == true) {
			$yaRegistrado = [];
			$contador++;
			if($contador > 1){ // omitira los titulos
				@session_start();
				// $documento = is_numeric( $data[0] ) ? $data[0] : '' ;
				$documento = $data[0];
				$n_correo = trim( $data[6] );
				$n_correo = str_replace(' ', '', $n_correo);
				/*
				consulta si el usuario ingresado ya existe
				*/
				// if( $documento != "" && $documento > 100000 ){
				if( $documento != "" ){
					$yaRegistrado = $usuario_Class->consultaUsuario($documento);
					//print_r($yaRegistrado);
				}else{
					/*
					Valida que el numero de documento sea valido
					*/
					$errores[] = Array("error"=>"No es un numero de documento valido","linea"=>$contador);
					continue;
				}
				/*
				recorre y valida que todos los campos tengan datos
				*/
				for ( $i=0; $i <= 2 ; $i++ ) {
					if($data[$i] == ""){
						if( $i != 9 ){
							$errores[] = Array("error"=>"No pueden haber campos en blanco","linea"=>$contador." : ".($i+1));
							//echo("campo ".$i);
							continue;
						}

					}
				}
				/*
				Si el correo no esta en blanco, valida que no este registrado con otro usuario
				*/
				if( $n_correo != "" ){

					$conf_correo = $usuario_Class->getCorreo( $n_correo );
					if( isset( $conf_correo['error'] ) ){
						$errores[] = Array( "error"=> $conf_correo['mensaje']." <strong>$n_correo</strong>" ,"linea"=>$contador);
						continue;
					}elseif( isset( $conf_correo['email'] ) && isset( $conf_correo['identification'] ) && $conf_correo['identification'] != $data[0] ){
						$errores[] = Array( "error"=> "El correo ya esta registrado con otro usuario" ,"linea"=>$contador);
						continue;
					}
				}else{
					$n_correo="No tiene";
				}
				$concesionario = $usuario_Class->consultarSede($data[4]);
				if( is_null($concesionario) ){ $errores[] = Array( "error"=> "La sede no existe" ,"linea"=>$contador); continue;  }
				$data[9] = ucfirst(strtolower($data[9]));
				if( ($data[9] == 'Primaria/Secundaria' || $data[9] == 'Tecnico' || $data[9] == 'Tecnologo' || $data[9] == 'Profesional' || $data[9] == 'Posgrado') ){}else{ $errores[] = Array( "error"=> "Nivel educativo no existe" ,"linea"=>$contador); continue;  }
				if($concesionario['dealer_id'] == $_SESSION['dealer_id'] || $_SESSION['max_rol'] >= 5 ){
					// $date_ary = explode('-',$data[11]);
					// if( count( $date_ary ) > 2 && checkdate($date_ary[1], $date_ary[2], $date_ary[0]) ){
					// 	$datenew = date_create($data[11]);
					// 	$fechaNacimiento = date_format($datenew,"Y-m-d");
					// }else{
					// 	$errores[] = Array("error"=>"la fecha debe ser <strong>aaaa-mm-dd</strong> $data[11]","linea"=>$contador);
					// 	continue;
					// }
					// $daten_ary2 = explode('-',$data[12]);
					// if( count( $daten_ary2 ) > 2 && checkdate($daten_ary2[1], $daten_ary2[2], $daten_ary2[0]) ){
					// 	$datenew2 = date_create($data[12]);
					// 	$fechaGM = date_format($datenew2 , "Y-m-d");
					// }else{
					// 	$errores[] = Array("error"=>"la fecha debe ser <strong>aaaa-mm-dd</strong> $data[12]","linea"=>$contador);
					// 	continue;
					// }
					$fecha = date("Y-m-d")." ".(date("H")).":".date("i:s");
					$fechaGM = date("Y-m-d")." ".(date("H")).":".date("i:s");
					$data[8] = ucfirst(strtolower($data[8]));
					switch(trim($data[8])){
						case "Masculino": $genero = 1; break;
						case "Femenino": $genero = 2; break;
						default: $genero = 0; break;
					}
					if( count($errores) == 0 && isset($yaRegistrado['user_id']) ){ //actualiza los datos si el usuario ya existe
						$nombre = trim( $data[2] );
						$apellido = trim( $data[1] );
						$fecha = date("Y-m-d")." ".(date("H")).":".date("i:s");
						$fechaGM = date("Y-m-d")." ".(date("H")).":".date("i:s");
						$nombre_sanitizado  = mb_convert_encoding($nombre, 'UTF-8', 'UTF-8');
						$apellido_sanitizado  = mb_convert_encoding($apellido, 'UTF-8', 'UTF-8');

						Usuarios::updateHeadquarterHistory( $concesionario['headquarter_id'], $documento );
						$rol_id=$data[11];

						$query = "UPDATE ludus_users SET last_name ='$apellido_sanitizado', first_name = '$nombre_sanitizado', email = '$n_correo', phone = '{$data[7]}', pais = '{$data[10]}', headquarter_id = {$concesionario['headquarter_id']}, status_id = 1, ";
						$query .= "gender = $genero, education = '{$data[9]}' WHERE identification = '$documento'; ";
						$utf_query =($query);
						$id = $usuario_Class->actualizarRegistro($utf_query);
						if($rol_id==2 || $rol_id==6 || $rol_id==7  || $rol_id==8 || $rol_id==9){
							$datos_roles = $usuario_Class->consultaDatosRoles($yaRegistrado['user_id']);
							
							if (!empty($datos_roles)) {
								$rolExist = array_filter($datos_roles, function($role) use ($rol_id) {
									return $role['rol_id'] == $rol_id;  // Compara con 'rol_id' dentro del sub-array
								});
								
								// Si el rol no existe, lo asignamos
								if (empty($rolExist)) {
									// Verificar si el rol ya está asignado al usuario en la base de datos
									$rolAsignado = $usuario_Class->verificarRolAsignado($yaRegistrado['user_id'], $rol_id);
									
									// Si no está asignado, asignamos el rol
									if (!$rolAsignado) {
										$resultadoRol = $usuario_Class->CrearRoles($yaRegistrado['user_id'], $rol_id);
									} else {
										continue;
									}
								}
							} else {
								// Si no hay datos de roles, lo asignamos directamente
								$resultadoRol = $usuario_Class->CrearRoles($yaRegistrado['user_id'], $rol_id);
							}
							
							
						}
						
						 
						$consulta = $usuario_Class->consultaTipoUsuario($data[5]);
						if( is_null($consulta) ){ $errores[] = Array( "error"=> "La trayectoria no existe" ,"linea"=>$contador); continue;  }
						$cargo = $consulta['charge_id'];
						$user_id = $yaRegistrado['user_id'];
						$delete_query = "DELETE FROM ludus_charges_users WHERE user_id = $user_id";
						$resultado = $usuario_Class->actualizarRegistro($delete_query);
						$NOW_data 	= date("Y-m-d")." ".date("H").":".date("i:s");
						$query_charges = "INSERT INTO ludus_charges_users (charge_id,user_id,date_creation,status_id) VALUES ($cargo,$user_id,'$NOW_data',1)";
						$resultado = $usuario_Class->cargarRegistro($query_charges);
					
						/* $borrarrol = $usuario_Class->BorraRoles() */


					}elseif( count($errores) == 0 && !isset($yaRegistrado['user_id']) ){ //inserta un nuevo usuario
						$password = password_hash($data[0], PASSWORD_DEFAULT);
						$nombre = trim( $data[2] );
						$apellido = trim( $data[1] );
						$nombre_sanitizado  = mb_convert_encoding($nombre, 'UTF-8', 'UTF-8');
						$apellido_sanitizado  = mb_convert_encoding($apellido, 'UTF-8', 'UTF-8');
						$nombreCompleto = $nombre . ' ' .$apellido;
						$correo = trim( $data[6] );
						$identificacion = $data[0];
						$query = "INSERT INTO ludus_users (last_name,first_name,identification, password,email,phone,pais,date_birthday,date_creation,headquarter_id,status_id,date_startgm,local_charge,gender,education, image)";
						$query .= " VALUES ('$apellido_sanitizado','$nombre_sanitizado','{$data[0]}','$password','$correo','{$data[7]}','{$data[10]}','0000-00-00','$fecha',{$concesionario['headquarter_id']},1,'$fechaGM','{$data[5]}',$genero,'{$data[9]}', 'default.png')";

						
						$utf_query = ($query);
						$id = $usuario_Class->cargarRegistro($utf_query);
						$rol_id=$data[11];	
						 	/* se manda el emails */
					   
						if(!empty($id)) {
							// Enviar correo de creación de cuenta
							$asunto = "CREACION DE CUENTA";
							$variable_email = [];
							$variable_email[] = ['nombre' => '%nombre%', 'valor' => $nombreCompleto];
							$variable_email[] = ['nombre' => '%usuario%', 'valor' =>$identificacion];
							$variable_email[] = ['nombre' => '%clave%', 'valor' => $identificacion];
							Email::enviar($correo, $asunto, $variable_email, "templates_email/Email_registro.php");
							
							// Enviar correo de verificación de email
							if (!empty($correo) && $correo !== 'No tiene') {
								try {
									$usuario_Class->sendValidationEmail($id);
								} catch (Exception $e) {
									error_log("Error enviando correo de verificación: " . $e->getMessage());
								}
							}
						}
					   	/* Fin envió de Emails */
						Usuarios::insertHeadquarterHistory( $concesionario['headquarter_id'], $id );

						$consulta = $usuario_Class->consultaTipoUsuario($data[5]);
						$cargo = $consulta['charge_id'];
						$query_charges = "INSERT INTO ludus_charges_users (charge_id,user_id,date_creation,status_id) VALUES ($cargo,$id,'$fecha',1)";
						
						
						$resultado = $usuario_Class->cargarRegistro($query_charges);
						if($rol_id==2 || $rol_id==6 || $rol_id==7  || $rol_id==8 || $rol_id==9){
							$query_rol = "INSERT INTO ludus_roles_users (rol_id,user_id,date_creation,status_id) VALUES ($rol_id,$id,'$fecha',1)";
						    $resultadoRol = $usuario_Class->cargarRegistro($query_rol);
						}
						

					}

				}else{ //si el documento del registro se hara para un documento de otra sede no se puede actualizar
					$errores[] = Array("error"=>"Documento del usuario registrado en otra sede","linea"=>$contador);
					continue;
				}
				//unset($yaRegistrado);
			} //fin if(contador > 1)
		} //fin while
		fclose($archivo);
		$resultado = "CANTIDAD DE REGISTROS <span id='totalRegisto'></span>: ".($contador-1)."<br>";
		$resultado .= "CANTIDAD DE REGISTROS <span class='text-primary'>CORRECTOS</span>: ".($contador-1-count($errores))."<br>";
		$resultado .= "CANTIDAD DE REGISTROS <span class='text-danger'>INCORRECTOS</span>: ".count($errores)."<br><br>";
		if(count($errores)>0){
			$resultado .= "<table class='table table-striped'>";
			$resultado .= "<tr><th>error</th><th>linea:campo</th></tr>";
			foreach ($errores as $keyE => $keyEDato) {
				$resultado .= "<tr><td>".$keyEDato['error']."</td><td>".$keyEDato['linea']."</td></tr>";
			}
			$resultado .= "</table>";
		}
		echo($resultado);
	}
	unset($usuario_Class);
}
if(isset($_GET['opcion']) && $_GET['opcion']=="plantilla"){
	//header("Content-disposition: attachment; filename=plantilla.xlsx");
	header("Content-disposition: attachment; filename=plantilla.csv");
	header("Content-type: application/vnd.ms-excel");
	readfile("../assets/filescsv/plantilla.csv");
	//readfile("../assets/filescsv/plantilla.xlsx");
}
