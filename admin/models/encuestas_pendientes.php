<?php

class Encuestas_pendientes
{

	public static function getEncuentas_pendientes_anterior()
	{
		include_once('../config/init_db.php');
		DB::$encoding = 'utf8';
		@session_start();
		$idQuien = $_SESSION['idUsuario'];
		$roles = 0;
		$NOW_data 	= date("Y-m-d");
		$charge_id_user = "SELECT charge_id FROM ludus_charges_users WHERE user_id = '$idQuien'";
		$course_id_user = "SELECT s.course_id 
                   FROM ludus_schedule AS s 
                   INNER JOIN ludus_invitation AS i 
                   ON s.schedule_id = i.schedule_id 
                   INNER JOIN ludus_courses AS c
                   ON s.course_id = c.course_id
                   WHERE i.user_id = '$idQuien' 
                   AND i.status_id = '2'
                   AND s.end_date <= '$NOW_data'
                   AND c.type != 'MFR'";

		$menuSql = "SELECT en.encuesta_id, en.encuesta, en.fecha_inicio, en.fecha_fin, en.despliegue_mensual, en.status_id 
					FROM ludus_encuestas en
					INNER JOIN ludus_encuestas_dealers ende ON en.encuesta_id = ende.encuesta_id
					INNER JOIN ludus_headquarters h ON ende.dealer_id = h.dealer_id
					INNER JOIN ludus_encuestas_charges ec ON en.encuesta_id = ec.encuesta_id
					INNER JOIN ludus_users u ON h.headquarter_id = u.headquarter_id
					LEFT JOIN ludus_encuestas_courses lec ON en.encuesta_id = lec.encuesta_id
					WHERE u.user_id = $idQuien
					AND en.status_id = 1
					AND en.fecha_inicio <= '$NOW_data'
					AND en.fecha_fin >= '$NOW_data'
					AND ec.charge_id IN ($charge_id_user)
					AND (lec.course_id IN ($course_id_user) OR lec.course_id IS NULL)
					OR (en.status_id = 1 
					AND en.despliegue_mensual = 'SI' 
					AND ec.charge_id IN ($charge_id_user) 
					AND (lec.course_id IN ($course_id_user) OR lec.course_id IS NULL));";
		$encuesta = DB::queryFirstRow($menuSql);
		if (is_null($encuesta)) {
			return false;
		}

		//Primer día del mes
		$month = date('m');
		$year = date('Y');
		$primer_dia_mes = date('Y-m-d', mktime(0, 0, 0, $month, 1, $year));

		$encuesta_id = isset($encuesta['encuesta_id']) ? $encuesta['encuesta_id'] : 0;
		$fecha_mes = (isset($encuesta['despliegue_mensual']) && $encuesta['despliegue_mensual'] == 'SI') ? " and creacion >= '$primer_dia_mes 00:00:00' " : '';
		$query_respuesta_usuario = "SELECT * from ludus_encuestas_respuestas_usuarios
										where encuesta_id = $encuesta_id
											and user_id = $idQuien
											$fecha_mes;";

		$respuesta_usuario = DB::queryFirstRow($query_respuesta_usuario);
		if (is_null($respuesta_usuario)) { // no ha respondido la encuesta
			$queyr_preguta = "SELECT * FROM ludus_encuestas_preguntas where encuesta_id = $encuesta_id ;";
			$encuesta['preguntas'] = DB::query($queyr_preguta);
		} else {
			return false;
		}
		return $encuesta;
	}
	public static function getEncuestasPendientes()
	{
		include_once('../config/init_db.php');
		DB::$encoding = 'utf8';
		@session_start();
		$idQuien = $_SESSION['idUsuario'];
		$NOW_data 	= date("Y-m-d");
		$charge_id_user = "SELECT charge_id FROM ludus_charges_users WHERE user_id = '$idQuien'";

		$course_id_user = "SELECT s.course_id 
                   FROM ludus_schedule AS s 
                   INNER JOIN ludus_invitation AS i 
                   ON s.schedule_id = i.schedule_id 
                   INNER JOIN ludus_courses AS c
                   		ON s.course_id = c.course_id
                   WHERE i.user_id = '$idQuien'
				   							AND s.status_id = 1
                   AND i.status_id = '2'
                   AND s.end_date <= '$NOW_data'
                   AND c.type != 'MFR'";

		$menuSql = "SELECT 
				en.encuesta_id, 
				en.encuesta, 
				s.schedule_id, 
				s.course_id,
				s.end_date AS fecha_finalizacion_clase,
				en.fecha_inicio,
				en.fecha_fin,
				en.despliegue_mensual,
				en.status_id,
				lec.course_id,
				lc.course
		FROM ludus_encuestas en
		INNER JOIN ludus_encuestas_courses lec ON en.encuesta_id = lec.encuesta_id
		INNER JOIN ludus_courses lc ON lc.course_id = lec.course_id
		INNER JOIN ludus_schedule s ON lec.course_id = s.course_id
		INNER JOIN ludus_invitation i ON s.schedule_id = i.schedule_id
		INNER JOIN ludus_encuestas_charges ec ON en.encuesta_id = ec.encuesta_id
		INNER JOIN ludus_users u ON u.user_id = i.user_id
		INNER JOIN ludus_headquarters h ON u.headquarter_id = h.headquarter_id
		INNER JOIN ludus_encuestas_dealers ende ON en.encuesta_id = ende.encuesta_id AND ende.dealer_id = h.dealer_id
		WHERE u.user_id = $idQuien
			AND en.status_id = 1
			AND i.status_id = '2'
			AND ec.charge_id IN ($charge_id_user)
			AND DATE_FORMAT(s.end_date, '%Y-%m-%d') <= '$NOW_data' 
			AND s.end_date >= en.fecha_inicio
			AND s.end_date <= en.fecha_fin
		GROUP BY en.encuesta_id -- , s.schedule_id
		ORDER BY s.end_date DESC;";

		$encuesta = DB::query($menuSql);
		if (is_null($encuesta) || empty($encuesta)) {
			return false;
		}
		// Primer día del mes
		$month = date('m');
		$year = date('Y');
		$primer_dia_mes = date('Y-m-d', mktime(0, 0, 0, $month, 1, $year));

		// Inicializar resultados
		$resultados = [];

		$todasRespondidas = true; // Variable para verificar si todas han sido respondidas

		// Agrupar encuestas y cursos
		foreach ($encuesta as $encues) {
			$encuesta_id = $encues['encuesta_id'];
			$course_id = $encues['course_id'];

			// Verificar si el usuario ya ha respondido la encuesta para este curso
			$fecha_mes = (isset($encues['despliegue_mensual']) && $encues['despliegue_mensual'] == 'SI') ? " AND creacion >= '$primer_dia_mes 00:00:00'" : '';
			
			$query_respuesta_usuario = "SELECT * FROM ludus_encuestas_respuestas_usuarios
								  WHERE encuesta_id = $encuesta_id
								  AND user_id = $idQuien
								  -- AND course_id = $course_id
								  $fecha_mes;";

			$respuesta_usuario = DB::queryFirstRow($query_respuesta_usuario);

			// Si el usuario no ha respondido, agregar la encuesta a los resultados
			if (empty($respuesta_usuario)) {
				$todasRespondidas = false;
				if (!isset($resultados[$encuesta_id])) {
					$resultados[$encuesta_id] = [
						'encuesta_id' => $encues['encuesta_id'],
						'encuesta' => $encues['encuesta'],
						'fecha_inicio' => $encues['fecha_inicio'],
						'fecha_fin' => $encues['fecha_fin'],
						'despliegue_mensual' => $encues['despliegue_mensual'],
						'status_id' => $encues['status_id'],
						'cursos' => [],
						'preguntas' => []
					];
				}

				// Agregar curso a la encuesta
				if (isset($encues['course_id'])) {
					$resultados[$encuesta_id]['cursos'][$encues['course_id']] = [
						'course_id' => $encues['course_id'],
						'course' => $encues['course']
					];
				}
			}
		}

		// Si todas las encuestas han sido respondidas, no retornar nada
		if ($todasRespondidas) {
			return null;
		}

		// Obtener preguntas por encuesta
		foreach ($resultados as $encuesta_id => &$encuestaData) {
			$query_pregunta = "SELECT * FROM ludus_encuestas_preguntas WHERE encuesta_id = $encuesta_id;";
			$encuestaData['preguntas'] = DB::query($query_pregunta);
		}

		return array_values($resultados);
	}

	public function getEncuestas()
	{
		include_once('../config/init_db.php');
		//DB::$encoding = 'utf8';
		//@session_start();
		$idQuien = $_SESSION['idUsuario'];
		$roles = 0;
		$query_enc = "SELECT en.encuesta_id, en.encuesta, en.fecha_inicio, en.fecha_fin, en.despliegue_mensual, en.creacion, en.status_id, u.first_name, u.last_name  from ludus_encuestas en
						INNER JOIN ludus_users u
						on en.creador = u.user_id";
		$encuesta = DB::query($query_enc);

		//Encuesta por empresas
		$query_enc_dea = "SELECT de.dealer, de.dealer_id, ende.encuesta_id from ludus_encuestas_dealers ende
							INNER JOIN ludus_dealers de
							on ende.dealer_id = de.dealer_id";
		$encuestas_dealers = DB::query($query_enc_dea);

		foreach ($encuesta as $key => $value) {
			$encuesta[$key]['empresas'] = array();
			foreach ($encuestas_dealers as $key2 => $value2) {
				if ($value['encuesta_id'] == $value2['encuesta_id']) {
					$encuesta[$key]['empresas'][] = $value2;
				}
			}
		}
		//Fin encuesta por empresas

		//Encuesta por cargos
		$query_enc_cha = "SELECT encha.encuesta_id, cha.charge_id, cha.charge FROM ludus_encuestas_charges encha
							inner join ludus_charges cha
								on encha.charge_id = cha.charge_id;";
		$encuestas_charges = DB::query($query_enc_cha);

		foreach ($encuesta as $key => $value) {
			$encuesta[$key]['cargos'] = array();
			foreach ($encuestas_charges as $key2 => $value2) {
				if ($value['encuesta_id'] == $value2['encuesta_id']) {
					$encuesta[$key]['cargos'][] = $value2;
				}
			}
		}
		//Fin encuesta por cargos

		//Encuesta por cursos
		$query_enc_cha = "SELECT enco.encuesta_id, co.course_id, co.course FROM ludus_encuestas_courses enco
									inner join ludus_courses co
										on enco.course_id = co.course_id; ";
		$encuestas_charges = DB::query($query_enc_cha);

		foreach ($encuesta as $key => $value) {
			$encuesta[$key]['cursos'] = array();
			foreach ($encuestas_charges as $key2 => $value2) {
				if ($value['encuesta_id'] == $value2['encuesta_id']) {
					$encuesta[$key]['cursos'][] = $value2;
				}
			}
		}
		//Fin encuesta por cursos

		$query_enc_pre = "SELECT * from ludus_encuestas_preguntas;";
		$encuestas_preguntas = DB::query($query_enc_pre);

		foreach ($encuesta as $key => $value) {
			$encuesta[$key]['preguntas'] = array();
			foreach ($encuestas_preguntas as $key2 => $value2) {
				if ($value['encuesta_id'] == $value2['encuesta_id']) {
					$encuesta[$key]['preguntas'][] = $value2;
				}
			}
		}

		return $encuesta;
	}

	public function consultaDealers()
	{
		include_once('../config/init_db.php');
		$query_sql = "SELECT * FROM ludus_dealers where status_id = 1;";
		$Rows_config = DB::query($query_sql);
		return $Rows_config;
	}

	public function consultaCharges()
	{
		include_once('../config/init_db.php');
		$query_sql = "SELECT * FROM ludus_charges where status_id = 1;";
		$Rows_config = DB::query($query_sql);
		return $Rows_config;
	}

	public function consultaCourses()
	{
		include_once('../config/init_db.php');
		$query_sql = "SELECT * FROM ludus_courses where  status_id = 1;";
		$Rows_config = DB::query($query_sql);
		return $Rows_config;
	}
	public function consultaCoursesTipo($tipoCurso)
	{
		if (file_exists('../config/init_db.php')) {
			include_once('../config/init_db.php');
		} else {
			include_once('../../config/init_db.php');
		}
		DB::$encoding = 'utf8';

		$query_sql = "SELECT * FROM ludus_courses WHERE status_id = 1";

		if ($tipoCurso !== 'todos') {
			$query_sql .= " AND type = '$tipoCurso'";
		}


		$Rows_config = DB::query($query_sql);

		return $Rows_config;
	}



	public function getEncuesta($encuesta_id)
	{
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';
		$query_enc = "SELECT en.encuesta_id, en.encuesta, en.fecha_inicio, en.fecha_fin, en.despliegue_mensual, en.status_id, en.creacion, u.first_name, u.last_name  from ludus_encuestas en
						INNER JOIN ludus_users u
						on en.creador = u.user_id
						and en.encuesta_id = $encuesta_id";
		$encuesta = DB::query($query_enc);

		$query_enc_dea = "SELECT de.dealer, de.dealer_id, ende.encuesta_id from ludus_encuestas_dealers ende
							INNER JOIN ludus_dealers de
							on ende.dealer_id = de.dealer_id";
		$encuestas_dealers = DB::query($query_enc_dea);

		//encuesta por empresas
		foreach ($encuesta as $key => $value) {
			$encuesta[$key]['empresas'] = array();
			foreach ($encuestas_dealers as $key2 => $value2) {
				if ($value['encuesta_id'] == $value2['encuesta_id']) {
					$encuesta[$key]['empresas'][] = $value2;
				}
			}
		}
		// fin encuesta por encuesta

		//Encuesta por cargos
		$query_enc_cha = "SELECT encha.encuesta_id, cha.charge_id, cha.charge FROM ludus_encuestas_charges encha
							inner join ludus_charges cha
								on encha.charge_id = cha.charge_id;";
		$encuestas_charges = DB::query($query_enc_cha);

		foreach ($encuesta as $key => $value) {
			$encuesta[$key]['cargos'] = array();
			foreach ($encuestas_charges as $key2 => $value2) {
				if ($value['encuesta_id'] == $value2['encuesta_id']) {
					$encuesta[$key]['cargos'][] = $value2;
				}
			}
		}
		//Fin encuesta por cargos

		//Encuesta por cursos
		$query_enc_cha = "SELECT enco.encuesta_id, co.course_id, co.course FROM ludus_encuestas_courses enco
									inner join ludus_courses co
										on enco.course_id = co.course_id; ";
		$encuestas_charges = DB::query($query_enc_cha);

		foreach ($encuesta as $key => $value) {
			$encuesta[$key]['cursos'] = array();
			foreach ($encuestas_charges as $key2 => $value2) {
				if ($value['encuesta_id'] == $value2['encuesta_id']) {
					$encuesta[$key]['cursos'][] = $value2;
				}
			}
		}
		//Fin encuesta por cursos

		$query_enc_pre = "SELECT * from ludus_encuestas_preguntas;";
		$encuestas_preguntas = DB::query($query_enc_pre);

		foreach ($encuesta as $key => $value) {
			$encuesta[$key]['preguntas'] = array();
			foreach ($encuestas_preguntas as $key2 => $value2) {
				if ($value['encuesta_id'] == $value2['encuesta_id']) {
					$encuesta[$key]['preguntas'][] = $value2;
				}
			}
		}

		return $encuesta[0];
	}

	public function crearEncuesta($p)
	{
		// print_r($p);
		// die();
		include_once('../../config/init_db.php');
		@session_start();
		$idQuien = $_SESSION['idUsuario'];
		DB::$encoding = 'utf8';
		$fecha_inicio = $p['despliegue_mensual'] == 'SI' ? '00-00-00' : $p['fecha_inicio'];
		$fecha_fin = $p['despliegue_mensual'] == 'SI' ? '00-00-00' : $p['fecha_fin'];
		$estado = $p['estado'];
		$despliegue_mensual = $p['despliegue_mensual'];
		$encuesta = $p['encuesta'];
		// print_r($p);
		// die();
		$NOW_data 	= date("Y-m-d") . " " . date("H") . ":" . date("i:s");
		$query_insert_enc = "INSERT INTO ludus_encuestas
						(
						encuesta,
						creador,
						creacion,
						fecha_inicio,
						despliegue_mensual,
						status_id,
						fecha_fin
						)
						VALUES
						(
						'$encuesta',
						$idQuien,
						'$NOW_data',
						'$fecha_inicio',
						'$despliegue_mensual',
						'$estado',
						'$fecha_fin'
						);";
		$result_enc = DB::query($query_insert_enc);
		$encuesta_id = DB::insertId();

		$creacion 	= date("Y-m-d") . " " . date("H") . ":" . date("i:s");

		if ($result_enc) {

			//crear encuesta por empresas
			foreach ($p['dealer_id'] as $key => $value) {
				$query_insert_dea = "INSERT INTO ludus_encuestas_dealers
										(
										encuesta_id,
										dealer_id)
										VALUES
										(
										$encuesta_id,
										$value);";
				$result_dea = DB::query($query_insert_dea);
			}
			//Fin crear encuesta por empresas

			//Crear encuesta por cargos
			if (!empty($p['charge_id'])) {
				foreach ($p['charge_id'] as $key => $charge_id) {
					$query_insert_cha = "INSERT INTO ludus_encuestas_charges
												(
												encuesta_id,
												charge_id,
												creador,
												creacion,
												estatus_id)
												VALUES
												(
												$encuesta_id,
												$charge_id,
												$idQuien,
												'$creacion',
												1);";
					DB::query($query_insert_cha);
				}
			}
			//Fin encuesta por cargos

			//Crear encuesta por cursos
			if (!empty($p['course_id'])) {
				foreach ($p['course_id'] as $key => $course_id) {
					$query_check = "SELECT COUNT(*) AS count FROM ludus_encuestas_courses WHERE course_id = $course_id";
					$result = DB::queryFirstRow($query_check);

					if ($result['count'] > 0) {
						// Si existe una encuesta con ese curso, realiza el UPDATE
						$query_update = "UPDATE ludus_encuestas e
                             INNER JOIN ludus_encuestas_courses ec ON e.encuesta_id = ec.encuesta_id
                             SET e.status_id = 0
                             WHERE ec.course_id = $course_id";
						DB::query($query_update);
					}
					// Ahora realiza el INSERT para la nueva encuesta
					$query_insert_co = "INSERT INTO ludus_encuestas_courses
										(
										encuesta_id,
										course_id,
										creador,
										creacion,
										estatus_id)
										VALUES
										(
										$encuesta_id,
										$course_id,
										$idQuien,
										'$creacion',
										1);";
					DB::query($query_insert_co);
				}
			}

			//Fin encuesta por cursos

			// Verificar si hay preguntas abiertas
			if (!empty($p['array_preguntas_abiertas'])) {
				foreach ($p['array_preguntas_abiertas'] as $key => $value) {
					$query_insert_pre = "INSERT INTO ludus_encuestas_preguntas
                                (
                                encuesta_id,
                                encuesta_pregunta,
                                tipo_respuetsa
                                )
                                VALUES
                                (
                                $encuesta_id,
                                '{$value['encuesta_pregunta']}',
                                2
                                );";
					$result_pre = DB::query($query_insert_pre);
				}
			}

			// Verificar si hay preguntas cerradas
			if (!empty($p['array_preguntas_cerradas'])) {
				foreach ($p['array_preguntas_cerradas'] as $key => $value) {
					$query_insert_pre = "INSERT INTO ludus_encuestas_preguntas
                                (
                                encuesta_id,
                                encuesta_pregunta,
                                tipo_respuetsa
                                )
                                VALUES
                                (
                                $encuesta_id,
                                '{$value['encuesta_pregunta']}',
                                1
                                );";
					$result_pre = DB::query($query_insert_pre);
				}
			}
		}

		$res = array();
		if ($result_enc && $result_dea && $result_pre) {
			$res['error'] 	= false;
			$res['msj'] 	= 'Encuesta guardada correctamente';
		} else {
			$res['error'] 	= true;
			$res['msj'] 	= 'Algo salió mal, intenta nuevamente';
		}

		return $res;
	}

	public function editarEncuesta($p)
	{
		// print_r($p);
		// die();
		@session_start();
		$idQuien = $_SESSION['idUsuario'];
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';
		$encuesta_id = $p['encuesta_id'];
		$check_respuestas = "SELECT COUNT(*) as total FROM ludus_encuestas_respuestas_usuarios WHERE encuesta_id = $encuesta_id;";
		$result_check = DB::query($check_respuestas);
		$total_respuestas = $result_check[0]['total'];

		if ($total_respuestas > 0) {
			$res = array();
			$res['error'] 	= true;
			$res['msj'] 	= 'No se puede editar la encuesta porque ya tiene respuestas registradas.';
			return $res;
		}
		$fecha_inicio = $p['despliegue_mensual'] == 'SI' ? '00-00-00' : $p['fecha_inicio'];
		$fecha_fin = $p['despliegue_mensual'] == 'SI' ? '00-00-00' : $p['fecha_fin'];
		$estado = $p['estado'];
		$despliegue_mensual = $p['despliegue_mensual'];
		$encuesta = $p['encuesta'];

		// borrar encuesta de las empreas

		$truncate_dealers = "DELETE FROM ludus_encuestas_dealers WHERE encuesta_id = $encuesta_id;";
		DB::query($truncate_dealers);

		// borrar encuesta de los cursos
		$encuesta_id = $p['encuesta_id'];
		$truncate_dealers = "DELETE FROM ludus_encuestas_courses WHERE encuesta_id = $encuesta_id;";
		DB::query($truncate_dealers);

		// borrar encuesta de los cargos
		$encuesta_id = $p['encuesta_id'];
		$truncate_dealers = "DELETE FROM ludus_encuestas_charges WHERE encuesta_id = $encuesta_id;";
		DB::query($truncate_dealers);


		$truncate_preg = "DELETE FROM ludus_encuestas_preguntas WHERE encuesta_id = $encuesta_id;";
		$res_trun_preg = DB::query($truncate_preg);
		// print_r($p);
		// die();

		$NOW_data 	= date("Y-m-d") . " " . date("H") . ":" . date("i:s");
		$query_insert_enc = "UPDATE ludus_encuestas
								SET
								encuesta 			= '$encuesta',
								creador 			=  $idQuien,
								creacion 			= '$NOW_data',
								fecha_inicio 		= '$fecha_inicio',
								despliegue_mensual 	= '$despliegue_mensual',
								status_id 			= '$estado',
								fecha_fin 			= '$fecha_fin'
								WHERE encuesta_id 	= $encuesta_id	;";
		$result_enc = DB::query($query_insert_enc);

		$creacion 	= date("Y-m-d") . " " . date("H") . ":" . date("i:s");
		if ($result_enc) {

			foreach ($p['dealer_id'] as $key => $dealer_id) {
				$query_insert_dea = "INSERT INTO ludus_encuestas_dealers
										(
										encuesta_id,
										dealer_id)
										VALUES
										(
										$encuesta_id,
										$dealer_id);";
				DB::query($query_insert_dea);
			}

			foreach ($p['charge_id'] as $key => $charge_id) {
				$query_insert_cha = "INSERT INTO ludus_encuestas_charges
											(
											encuesta_id,
											charge_id,
											creador,
											creacion,
											estatus_id)
											VALUES
											(
											$encuesta_id,
											$charge_id,
											$idQuien,
											'$creacion',
											1);";
				DB::query($query_insert_cha);
			}
			if (!empty($p['course_id'])) {
				foreach ($p['course_id'] as $key => $course_id) {
					$query_insert_co = "INSERT INTO ludus_encuestas_courses
												(
												encuesta_id,
												course_id,
												creador,
												creacion,
												estatus_id)
												VALUES
												(
												$encuesta_id,
												$course_id,
												$idQuien,
												'$creacion',
												1);
												;";
					DB::query($query_insert_co);
				}
			}

			// Verificar si hay preguntas abiertas
			if (!empty($p['array_preguntas_abiertas'])) {
				foreach ($p['array_preguntas_abiertas'] as $key => $value) {
					$query_insert_pre = "INSERT INTO ludus_encuestas_preguntas
                                (
                                encuesta_id,
                                encuesta_pregunta,
                                tipo_respuetsa
                                )
                                VALUES
                                (
                                $encuesta_id,
                                '{$value['encuesta_pregunta']}',
                                2
                                );";
					$result_pre = DB::query($query_insert_pre);
				}
			}

			// Verificar si hay preguntas cerradas
			if (!empty($p['array_preguntas_cerradas'])) {
				foreach ($p['array_preguntas_cerradas'] as $key => $value) {
					$query_insert_pre = "INSERT INTO ludus_encuestas_preguntas
                                (
                                encuesta_id,
                                encuesta_pregunta,
                                tipo_respuetsa
                                )
                                VALUES
                                (
                                $encuesta_id,
                                '{$value['encuesta_pregunta']}',
                                1
                                );";
					$result_pre = DB::query($query_insert_pre);
				}
			}
		}

		$res = array();
		if ($result_pre) {
			$res['error'] 	= false;
			$res['msj'] 	= 'Encuesta guardada correctamente';
		} else {
			$res['error'] 	= true;
			$res['msj'] 	= 'Algo salió mal, intenta nuevamente';
		}

		return $res;
	}

	public static function guardarEncuesta($p)
	{
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';
		@session_start();
		$idQuien = $_SESSION['idUsuario'];

		$query_aux = "SELECT headquarter_id FROM ludus_users where user_id = $idQuien;";
		$res_aux = DB::queryFirstRow($query_aux);
		$headquarter_id = $res_aux['headquarter_id'];

		//capturar el profesor del curso
		$filterCursoId = array_column($p['datos'], 'course_id_encuesta');
		$cursoId = $filterCursoId['0'];
		$sq = "SELECT ls.teacher_id 	FROM ludus_invitation i
					INNER JOIN ludus_schedule ls ON i.schedule_id = ls.schedule_id
					WHERE i.user_id = '$idQuien' AND ls.course_id ='$cursoId' AND ls.status_id = 1
					ORDER BY ls.schedule_id DESC
					LIMIT 1;";
		$resTeacher = DB::queryFirstRow($sq);
		$teacher_id = $resTeacher['teacher_id'];

		$query_aux_d = "SELECT dealer_id FROM ludus_headquarters WHERE headquarter_id = $headquarter_id";
		$res_aux_d = DB::queryFirstRow($query_aux_d);
		$dealer_id = $res_aux_d['dealer_id'];
		$encuesta_id = $p['encuesta_id'];
		$NOW_data 	= date("Y-m-d") . " " . date("H") . ":" . date("i:s");
		foreach ($p['datos'] as $key => $value) {
			$encuesta_pregunta_id = $value['encuesta_pregunta_id'];
			$puntaje = $value['puntaje'];
			$courseIdEncuesta = $value['course_id_encuesta'];
			$query = "INSERT INTO ludus_encuestas_respuestas_usuarios
					(
					encuesta_id,
					encuesta_pregunta_id,
					puntaje,
					dealer_id,
					headquarter_id,
					user_id,
					creacion,
					course_id,
					teacher_id)
					VALUES
					(
					$encuesta_id,
					$encuesta_pregunta_id,
					'$puntaje',
					$dealer_id,
					$headquarter_id,
					$idQuien,
					'$NOW_data',
					$courseIdEncuesta,
					$teacher_id
					)";

			$result = DB::query($query);
		}

		$res = array();
		if ($result) {
			$res['error'] = false;
			$res['msj'] = 'Encuesta guardada correctamente';
		} else {
			$res['error'] = true;
			$res['msj'] = 'No se pudo guardar la encuesta, intenta nuevamente';
		}
		return $res;
	}
	public static function guardarEncuesta_mfr($p)
	{
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';
		@session_start();
		$idQuien = $_SESSION['idUsuario'];
		$schedule = $p['schedule'];
		$query_aux = "SELECT headquarter_id FROM ludus_users where user_id = $idQuien;";
		$res_aux = DB::queryFirstRow($query_aux);
		$headquarter_id = $res_aux['headquarter_id'];


		$query_aux_d = "SELECT dealer_id FROM ludus_headquarters WHERE headquarter_id = $headquarter_id";
		$res_aux_d = DB::queryFirstRow($query_aux_d);
		$dealer_id = $res_aux_d['dealer_id'];

		$encuesta_id = $p['encuesta_id'];
		$course_id = $p['course_id'];
		//obtener profesor
		$sq = "SELECT ls.teacher_id 	FROM ludus_invitation i
		INNER JOIN ludus_schedule ls ON i.schedule_id = ls.schedule_id
		WHERE i.user_id = '$idQuien' AND ls.course_id ='$course_id' AND ls.status_id = 1
		ORDER BY ls.schedule_id DESC
		LIMIT 1;";
		$resTeacher = DB::queryFirstRow($sq);
		$teacher_id = $resTeacher['teacher_id'];
		$NOW_data 	= date("Y-m-d") . " " . date("H") . ":" . date("i:s");
		foreach ($p['datos'] as $key => $value) {
			$query = "INSERT INTO ludus_encuestas_respuestas_usuarios
					(
					encuesta_id,
					encuesta_pregunta_id,
					puntaje,
					dealer_id,
					headquarter_id,
					user_id,
					creacion,
                    schedule_id,
					course_id,
					teacher_id)
					
					VALUES
					(
					$encuesta_id,
					{$value['encuesta_pregunta_id']},
					'{$value['puntaje']}',
					$dealer_id,
					$headquarter_id,
					$idQuien,
					'$NOW_data',
                    '$schedule',
					 $course_id,
					 $teacher_id
					);";
			$result = DB::query($query);
		}

		$res = array();
		if ($result) {
			$res['error'] = false;
			$res['msj'] = 'Encuesta guardada correctamente';
		} else {
			$res['error'] = true;
			$res['msj'] = 'No se pudo guardar la encuesta, intenta nuevamente';
		}
		return $res;
	}
}
