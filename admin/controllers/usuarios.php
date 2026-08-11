<?php

if (isset($_POST['opcn'])) {
	//ini_set("session.cookie_lifetime",1900);
	//ini_set("session.gc_maxlifetime",1900);
	session_start();
	if ($_POST['opcn'] === "login") {
		header('Content-Type: application/json');
		include('../models/usuarios.php');
		$usuario_Class = new Usuarios();

		$identification = trim($_POST['username'] ?? '');
		$password = trim($_POST['password'] ?? '');

		if (empty($identification)) {
			echo json_encode(['status' => 'ERROR', 'message' => 'Debe ingresar su identificación']);
			exit;
		}

		if (empty($password)) {
			echo json_encode(['status' => 'ERROR', 'message' => 'Debe ingresar una contraseña']);
			exit;
		}

		$user = $usuario_Class->getUserByIdentification($identification);

		if (!$user) {
			echo json_encode(['status' => 'ERROR', 'message' => 'Usuario no existe o está inactivo']);
			exit;
		}

		// Validar contraseña usando loginCheck
		$validUser = $usuario_Class->loginCheck($identification, $password);
		if (!$validUser) {
			echo json_encode(['status' => 'ERROR', 'message' => 'Contraseña incorrecta']);
			exit;
		}

		if ((int)$user['emailvalidado'] === 0) {
			if ((int)$user['enviocorreovalidacion'] === 0) {
				$usuario_Class->sendValidationEmail($user['user_id']);
				echo json_encode([
					'status' => 'PENDING_FIRST_TIME',
					'message' => 'Se ha enviado un correo de validación. Verifique su bandeja de entrada.'
				]);
				exit;
			} else {
				echo json_encode([
					'status' => 'PENDING_AWAITING',
					'message' => 'Ya se envió un correo de validación. Revise su correo electrónico.'
				]);
				exit;
			}
		}

								if ((int)$user['emailvalidado'] === 1) {
			// Guardamos la identificación en sesión para usarla al elegir el medio
			$_SESSION['otp_identification'] = $identification;

			// Datos enmascarados para mostrar las opciones de envío del código
			$contacto = $usuario_Class->getContactInfo($user['user_id']);
			$telefono = $contacto['telefono'] ?? null;

			echo json_encode([
				'status'        => 'CHOOSE_METHOD',
				'message'       => 'Seleccione el medio para recibir su código de verificación',
				'email_masked'  => Usuarios::maskEmail($user['email'] ?? ''),
				'email_exists'  => !empty($user['email']),
				'phone_masked'  => $telefono ? Usuarios::maskPhone($telefono) : '',
				'phone_exists'  => !empty($telefono),
			]);
			exit;
		}

		echo json_encode(['status' => 'ERROR', 'message' => 'No se pudo procesar la solicitud']);
		exit;
	}

	if ($_POST['opcn'] === "send_otp") {
		header('Content-Type: application/json');
		include('../models/usuarios.php');
		$usuario_Class = new Usuarios();

		// Identificación desde sesión (enviada durante el login) o desde POST
		$identification = trim($_POST['username'] ?? ($_SESSION['otp_identification'] ?? ''));
		$medio = trim($_POST['medio'] ?? 'email');

		if (empty($identification)) {
			echo json_encode(['status' => 'ERROR', 'message' => 'Debe ingresar su identificación']);
			exit;
		}

		if (!in_array($medio, ['email', 'phone'], true)) {
			echo json_encode(['status' => 'ERROR', 'message' => 'Medio de envío inválido']);
			exit;
		}

		$user = $usuario_Class->getUserByIdentification($identification);

		if (!$user) {
			echo json_encode(['status' => 'ERROR', 'message' => 'Usuario no existe o está inactivo']);
			exit;
		}

		if ((int)$user['emailvalidado'] !== 1) {
			echo json_encode(['status' => 'ERROR', 'message' => 'Debe validar primero su correo electrónico']);
			exit;
		}

				// Si el medio elegido es teléfono, validamos que el usuario tenga número
		if ($medio === 'phone') {
			$contacto = $usuario_Class->getContactInfo($user['user_id']);
			if (empty($contacto['telefono'])) {
				echo json_encode([
					'status' => 'ERROR',
					'message' => 'El usuario no tiene un número de teléfono registrado. Use su correo electrónico.'
				]);
				exit;
			}
		}

		// Genera el OTP y lo envía por el medio seleccionado (email o SMS)
		$usuario_Class->generateAndSaveOtp($user['user_id'], $medio);

		echo json_encode([
			'status' => 'OTP_SENT',
			'medio'  => $medio,
			'message' => $medio === 'phone'
				? 'Se ha enviado un código OTP por SMS a su teléfono.'
				: 'Se ha enviado un código OTP a su correo electrónico.'
		]);
		exit;
	}
	
	if ($_POST['opcn'] === "validate_otp") {
		header('Content-Type: application/json');
		include('../models/usuarios.php');
		$usuario_Class = new Usuarios();

		$identification = trim($_POST['username'] ?? '');
		$otp = trim($_POST['otp'] ?? '');

		if (empty($identification)) {
			echo json_encode(['status' => 'ERROR', 'message' => 'Debe ingresar su identificación']);
			exit;
		}

		if (empty($otp)) {
			echo json_encode(['status' => 'ERROR', 'message' => 'Debe ingresar el código OTP']);
			exit;
		}

		$user = $usuario_Class->getUserByIdentification($identification);

		if (!$user) {
			echo json_encode(['status' => 'ERROR', 'message' => 'Usuario no existe']);
			exit;
		}

		// Validar OTP
		$result = $usuario_Class->validateOtp($user['user_id'], $otp);

		if ($result === "OK") {
			// Iniciar sesión igual que loginSalescontec
			$cant_user = $usuario_Class->loginSalescontec($user['user_id']);
			if ($cant_user > 0) {
				session_regenerate_id(true);
				$_SESSION["ultimoAcceso"] = date("Y-n-j H:i:s");
				$usuario_Class->ConsultaEncuestasSatIBTVCT();
				$usuario_Class->ConsultaEncuestasSatWBT();
				$usuario_Class->ConsultaEncuestasUsrPorCargo();
				$usuario_Class->ConsultaEvaluacionCargo();
				$usuario_Class->ConsultaEvaluacionCurso();
				$usuario_Class->ConsultaEncuestaObl_Ger();
				
				echo json_encode(['status' => 'OK', 'message' => 'Autenticación exitosa']);
				exit;
			} else {
				echo json_encode(['status' => 'ERROR', 'message' => 'Error al iniciar sesión']);
				exit;
			}
		} else {
			echo json_encode(['status' => 'ERROR', 'message' => $result]);
			exit;
		}
	}
	
	if ($_POST['opcn'] == "token") {
		include('../models/usuarios.php');
		$usuario_Class = new Usuarios();
		$cant_user = $usuario_Class->loginSalescontec($_POST['usuarioid']);
		if ($cant_user > 0) {
			session_regenerate_id(true);
			$_SESSION["ultimoAcceso"] = date("Y-n-j H:i:s");
			$cant_user = $usuario_Class->ConsultaEncuestasSatIBTVCT();
			$cant_user = $usuario_Class->ConsultaEncuestasSatWBT();
			$cant_user = $usuario_Class->ConsultaEncuestasUsrPorCargo();
			$cant_user = $usuario_Class->ConsultaEvaluacionCargo();
			$cant_user = $usuario_Class->ConsultaEvaluacionCurso();
			$cant_user = $usuario_Class->ConsultaEncuestaObl_Ger();
			/* header("location: ../login.php"); */
		} else {
			$_SESSION['errorLogin'] = "ErrorPresentado";
			/* header("location: ../login.php"); */
		}
		$res =  json_encode($cant_user);
		unset($usuario_Class);
		return $res;
	}

	// Removed original login block here to prevent conflict with new login
	// else if ($_POST['opcn'] == "contrasenaold") {
	// 	include('../models/usuarios.php');
	// 	$usuario_Class = new Usuarios();
	// 	$cant_user = $usuario_Class->login($usuario, $contrasena);
	// 	if ($cant_user > 0) {
	// 		$_SESSION["ultimoAcceso"] = date("Y-n-j H:i:s");
	// 		$cant_user = $usuario_Class->ConsultaEncuestasSatIBTVCT();
	// 		$cant_user = $usuario_Class->ConsultaEncuestasSatWBT();
	// 		$cant_user = $usuario_Class->ConsultaEncuestasUsrPorCargo();
	// 		$cant_user = $usuario_Class->ConsultaEvaluacionCargo();
	// 		$cant_user = $usuario_Class->ConsultaEvaluacionCurso();
	// 		$cant_user = $usuario_Class->ConsultaEncuestaObl_Ger();
	// 		header("location: ../login.php");
	// 	} else {
	// 		$_SESSION['errorLogin'] = "ErrorPresentado";
	// 		header("location: ../login.php");
	// 	}
	// 	unset($usuario_Class);
	// } 
	else if ($_POST['opcn'] == "contrasena") {
		include('../models/usuarios.php');
		$idUsuario = $_POST['idUsuario'];
		$contrasena = $_POST['contrasena'];
		$usuario_Class = new Usuarios();
		$op_user = $usuario_Class->cambiaContrasena($idUsuario, $contrasena);
		if ($op_user > 0) {
			echo ('{"resultado":"SI"}');
		} else {
			echo ('{"resultado":"NO"}');
		}
		unset($usuario_Class);
	} else if ($_POST['opcn'] == "remember") {
		include('../models/usuarios.php');
		$email = $_POST['email'];
		$email 	= stripslashes(str_replace(' AND ', '', $email));
		$email	= str_replace(' OR ', '', $email);
		$email	= str_replace('=', '', $email);
		$usuario_Class = new Usuarios();
		$op_user = $usuario_Class->consultaDatosUsuario_By('email', $email);
		if ($op_user > 0) {
			$result = $usuario_Class->cambiaContrasena($op_user['user_id'], $op_user['identification']);
			$_SESSION['successRecord'] = "ProcesoEjecutado";
			//echo('{"resultado":"SI"}');
			header("location: ../recordar_pss");
		} else {
			$_SESSION['errorRecord'] = "ErrorPresentado";
			//echo('{"resultado":"NO"}');
			header("location: ../recordar_pss");
		}
	} else if ($_POST['opcn'] == "registrarme") {
		include('../models/usuarios.php');
		$usuario_Class = new Usuarios();
		$res = $usuario_Class->registrarme($_POST);
		echo json_encode($res);
	}
} else {
	session_start();
	$_SESSION['errorLogin'] = "ErrorPresentado";
	header("location: ../login.php");
}

