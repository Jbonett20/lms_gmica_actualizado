<?php 

class tickets{

	public static function consultar_Plataformas(){
		include('../../config/init_db.php');
		session_start();
		//print_r($_SESSION['controlTickets']);
		//print_r($_SESSION['eMailUsuario']);
		DB::$encoding = 'utf8';
		$query= "SELECT * FROM ludus_tickets_plataformas WHERE status = 1";
		$result = DB::query($query);
		return $result;
	}
//tickets creado por el administrador de la plataforma
	public static function crear_tickets($p){
		extract($p);
		include('../../config/init_db.php');
		session_start();
		DB::$encoding = 'utf8';
		$user_id = $_SESSION['idUsuario'];
		$email   = $_SESSION['eMailUsuario'];
		$nombre = $_SESSION['NameUsuario'];
		/* echo '<pre>';
		print_r($_SESSION);
		die(); */
		/* $user_id = $_SESSION['controlTickets']['user_id'];
		$email   = $_SESSION['controlTickets']['email'];
		$nombre = $_SESSION['controlTickets']['nombre']; */
		$status = 0;

		$query = "INSERT INTO ludus_tickets_generated(user_id, Description, image, id_plataforma, status)
							VALUES ($user_id,'$mensaje','$Imagen_url',$plataforma_id,$status)";
		$result = DB::query($query);
		
		$res = array();
		if( $result){
			$id_tickets = DB::insertId();
			$res['error'] = false;
			$res['msj'] = 'Mensaje Enviado';
		//	tickets::enviar_email_autotrain($mensaje,$Imagen_url,$plataforma_id,$id_tickets,$nombre);
		}else{
			$res['error'] = true;
			$res['msj'] = 'Error al enviar mensaje';
			$res['type']= 'error';
		}
		return $res;
	}
//consulta todos los tickets (vista desarrollador)
	public static function consultar_Tickets(){
		include('../../config/init_db.php');
		DB::$encoding = 'utf8';
		$query = "SELECT g.id_tickets,g.user_id,g.Description,g.image,g.status,g.date_creation,g.id_plataforma,u.first_name as nombre,u.identification as identificacion,p.plataforma,'generated' tabla, r.date_solution,u.email
					FROM ludus_tickets_generated g 
                    INNER JOIN ludus_users u ON u.user_id = g.user_id
                    INNER JOIN ludus_tickets_plataformas p on p.id_plataforma = g.id_plataforma
                    LEFT JOIN ludus_tickets_reply r on r.id_tickets = g.id_tickets
					ORDER BY g.date_creation  DESC";
		$result = DB::query($query);

		return $result;
	}
//Consuta tickets en ver o editar
	public static function consul_Tic_user($p){
		include('../../config/init_db.php');
		extract($p);
		DB::$encoding = 'utf8';
		// print_r($p);
		// return;
		$query="SELECT g.id_tickets,g.user_id,g.Description,g.image,g.status,g.date_creation,g.id_plataforma,u.first_name as nombre,u.email,'generated' tabla FROM ludus_tickets_generated g 
				INNER JOIN ludus_users u ON u.user_id = g.user_id 
				WHERE id_tickets = $id_tickets AND u.user_id = $user_id
				UNION 
				SELECT r.id_ticketsr,r.user_id,r.description_solution,r.image_solution,'',r.date_solution,'',u.first_name as nombre,u.email,'response' tabla 
				FROM ludus_tickets_reply r 
				INNER JOIN ludus_users u ON u.user_id = r.user_id 
				WHERE id_tickets = $id_tickets";
		$result = DB::query($query);
		return $result;
		
	}
// tickets respuesta por los desarrolladores
	public static function ticket_response($p){
		extract($p);
		include('../../config/init_db.php');
		session_start();
		$user_id = $_SESSION['idUsuario'];
		/* $user_id = $_SESSION['controlTickets']['user_id']; */
		DB::$encoding = 'utf8';
		$query = "INSERT INTO ludus_tickets_reply(user_id, description_solution	, image_solution, id_tickets) VALUES ($user_id,'$mensaje','$Imagen_url',$id_tickets)";
		$result = DB::query($query);
		
		$res = array();
		if( $result){
			$res['error'] = false;
			$res['msj'] = 'Mensaje Enviado';
		//	tickets::enviar_Email($mensaje,$Imagen_url,$id_tickets,$email,$nombre);
			$query = DB::query("UPDATE  ludus_tickets_generated SET status = 1 WHERE id_tickets = $id_tickets");
		}else{
			$res['error'] = true;
			$res['msj'] = 'Error al enviar mensaje';
			$res['type']= 'error';
		}
		return $res;
	}
//Consulta solo los tickets creador por el administrador de una palataforma(vista administrador)
	public static function consul_tickets_generate(){
		include('../../config/init_db.php');
		session_start();
		DB::$encoding = 'utf8';
		$user_id = $_SESSION['idUsuario'];
	/* 	echo '<pre>';
		print_r($user_id);
		die(); */
		$query_anterior = "SELECT g.id_tickets,g.user_id,g.Description,g.image,g.status,g.date_creation,g.id_plataforma,u.nombre,u.identificacion,p.plataforma,'generated' tabla, r.date_solution
					FROM ludus_tickets_generated g 
                    INNER JOIN usuarios u ON u.user_id = g.user_id
                    INNER JOIN ludus_tickets_plataformas p on p.id_plataforma = g.id_plataforma
                    LEFT JOIN ludus_tickets_reply r on r.id_tickets = g.id_tickets
                    WHERE u.user_id = $user_id  ORDER BY r.date_solution DESC";
      		 $query = "SELECT
							g.id_tickets,
							g.user_id,
							g.Description,
							g.image,
							g.status,
							g.date_creation,
							g.id_plataforma,
							u.first_name as nombre,
    						u.identification as identificacion,
							p.plataforma,
							'generated' tabla,
							r.date_solution
						FROM
							ludus_tickets_generated g
						INNER JOIN ludus_users u ON
							u.user_id = g.user_id
						INNER JOIN ludus_tickets_plataformas p ON
							p.id_plataforma = g.id_plataforma
						LEFT JOIN ludus_tickets_reply r ON
							r.id_tickets = g.id_tickets
						WHERE
							u.user_id = $user_id
						ORDER BY
							r.date_solution
						DESC
							";
	 
	   $result = DB::query($query);

        return $result;
	}

// Reporte
	public static function generar_Reporte(){
		include('../../config/init_db.php');

		$query_anterior = "SELECT g.id_tickets,g.user_id,g.Description,g.image,g.status,g.date_creation,g.id_plataforma,u.nombre,u.identificacion,u.email,p.plataforma,'generated' tabla, r.date_solution, us.nombre desarrollador, r.description_solution, r.image_solution FROM ludus_tickets_generated g INNER JOIN usuarios u ON u.user_id = g.user_id INNER JOIN ludus_tickets_plataformas p on p.id_plataforma = g.id_plataforma LEFT JOIN ludus_tickets_reply r on r.id_tickets = g.id_tickets left JOIN usuarios us ON us.user_id = r.user_id ORDER BY g.date_creation DESC";
		DB::$encoding = 'utf8';
		$query ="SELECT
							g.id_tickets,
							g.user_id,
							g.Description,
							g.image,
							g.status,
							g.date_creation,
							g.id_plataforma,
							u.first_name as nombre,
							u.identification as identificacion,
							u.email,
							p.plataforma,
							'generated' tabla,
							r.date_solution,
							us.first_name desarrollador,
							r.description_solution,
							r.image_solution
						FROM
							ludus_tickets_generated g
						INNER JOIN ludus_users u ON
							u.user_id = g.user_id
						INNER JOIN ludus_tickets_plataformas p ON
							p.id_plataforma = g.id_plataforma
						LEFT JOIN ludus_tickets_reply r ON
							r.id_tickets = g.id_tickets
						LEFT JOIN ludus_users us ON
							us.user_id = r.user_id
						ORDER BY
							g.date_creation
						DESC;";
		$result = DB::query($query);
		return $result;
	}

//email enviado por el desarrollador (Respuesta al ticket)
	 public static function enviar_Email($mensaje,$Imagen_url,$id_tickets,$email,$nombre){
	 			//print_r($email);
	 			if($Imagen_url == ''){
					$Imagen_url = 'logoLudus.png';
				}
				$to = "$email,colombia@autotrain.com,fmendoza@luduscolombia.com.co";
				$subject = "Tickets AutoTrain Academy";
				$headers = "MIME-Version: 1.0" . "\r\n";
				$headers .= "Cc:fmendoza@luduscolombia.com.co,rarrieta@luduscolombia.com.co,tcalvo@luduscolombia.com.co,jvillar@luduscolombia.com.co,colombia@autotrain.com\r\n";
				$headers = "From: colombia@autotrain.com" . "\r\n" . "Content-type:text/html;charset=UTF-8";
				$nombre = strtolower($nombre);
				$message = "
				<html>
				<head>
					<meta charset='utf-8'>
					<meta http-equiv='X-UA-Compatible' content='IE=edge'>
					<title>AutoTrain</title>
				</head>
				<body>
				 <div id = 'contenido' style='color:black'>
					<div id='imagen de cabecera' style='text-align: center;'>
						<img src='https://autotrainacademy.com/assets/images/distinciones/Logo_AutoTrain_Academy_32.png' alt=''>
					</div>
						<div id='contenedor' style='text-align: center;'>
							
							<h2>Bienvenido/a al mejor espacio de apendizaje de AutoTrain</h2>
							<p style='text-transform: capitalize;font-size: 16px;'>Hola,  $nombre</p>

							<p style='font-size: 16px;'>Tienes una respuesta del Tickets Nº $id_tickets </p>

							<p style='font-size: 16px;'>Solución del tickets: $mensaje</p>
							<img src='https://autotrain.com.co/Tickets/assets/Logos_tickets/library/$Imagen_url'>

						</div>
				    </div>
					    <footer>
					    <div style='text-align: center;'>
					    	<p>Por favor no responder a este correo.</p>
							    <a href='https://autotrainacademy.com/' target='_blank'> Para m&aacute;s informaci&oacute;n ingresa a nuestra plataforma AutoTrain, Click Aqui! </a>
					    </div>
							  
						</footer>
						
				</body>
				</html> ";
				 //print_r($message);
				   mail($to, $subject, $message, $headers);
        }
//email enviado por el administrador de la plataforma a los desarrolladores
         public static function enviar_email_autotrain($mensaje,$Imagen_url,$plataforma_id,$id_tickets,$nombre){
	 			//print_r($Imagen_url);

		        $plataforma = '';
		        if ($plataforma_id == 1) {
					$plataforma = 'AutoTrain';
				}if ($plataforma_id == 2) {
					$plataforma = 'ACDelco';
				}if ($plataforma_id == 3) {
					$plataforma = 'CatPro ';
				}if ($plataforma_id == 4) {
					$plataforma = 'Isuzu';
				}if ($plataforma_id == 5) {
					$plataforma = 'CAT';
				}if ($plataforma_id == 6) {
					$plataforma = 'Jaguar Land Rover';
				}if($Imagen_url == ''){
					$Imagen_url = 'logoLudus.png';
				}

				$to = "fmendoza@luduscolombia.com.co,rarrieta@luduscolombia.com.co,tcalvo@luduscolombia.com.co,jvillar@luduscolombia.com.co,colombia@autotrain.com";
				$subject = "Tickets AutoTrain Academy";
				$headers = "MIME-Version: 1.0" . "\r\n"; 
				$headers = "From: colombia@autotrain.com" . "\r\n" . "Content-type:text/html;charset=UTF-8";
				$nombre = strtolower($nombre);
				$message = "
				<html>
				<head>
					<meta charset='utf-8'>
					<meta http-equiv='X-UA-Compatible' content='IE=edge'>
					<title>AutoTrain</title>
				</head>
				<body>
				 <div id = 'contenido' style='color:black'>
					<div id='imagen de cabecera' style='text-align: center;'>
						<img src='https://autotrainacademy.com/assets/images/distinciones/Logo_AutoTrain_Academy_32.png' alt=''>
					</div>
						<div id='contenedor' style='text-align: center;'>
							
							<h2>Bienvenido/a al mejor espacio de apendizaje de AutoTrain</h2>
							<p style='font-size: 16px;'>Se ha generado un Ticket</p>
							<p style='font-size: 16px;'>Plataforma: $plataforma</p>
							<p style='text-transform:capitalize;font-size:16px'>Usuario: $nombre</p>
							<p style='font-size: 16px;'>Tickets: Nº $id_tickets.</p>

							<p style='font-size: 16px;'>Descripción del problema: $mensaje</p>
							<img src='https://autotrain.com.co/Tickets/assets/Logos_tickets/library/$Imagen_url'>

						</div>
				    </div>
					    <footer>
						    <div style='text-align: center;'>
						    	<p>Por favor no responder a este correo.</p>
								    <a href='https://autotrainacademy.com/' target='_blank'> Para m&aacute;s informaci&oacute;n ingresa a nuestra plataforma AutoTrain, Click Aqui!</a>
						    </div>
						</footer>
				</body>
				</html> ";
				 //print_r($message);
				   mail($to, $subject, $message, $headers);
        }

}//Fin CLASS	
	
