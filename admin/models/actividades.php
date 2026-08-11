<?php
class Actividades
{

	function getActivities($ajax = '')
	{
		@session_start();
		$user_id = $_SESSION['idUsuario'];
		include_once("$ajax../config/database.php");
		include_once("$ajax../config/config.php");
		$DataBase_Class = new Database();
		$query_sql = "SELECT 
					aces.activity_schedule_id, 
					sch.schedule_id, 
					moac.activity, 
					moac.activity_id, 
					moac.tipo, 
					moac.adjunto, 
					moac.porcentaje, 
					moac.review_id, 
					aces.*, 
					mo.module,
					mo.type,
					mo.course_id, 
					co.course,
					co.type, 
					actus.resultado, 
					actus.archivo, 
					actus.teacher_id, 
					actus.comentarios, 
					actus.coments_teacher, 
					sch.finalizado AS cursoFinalizado,
					sch.teacher_id AS profesor,
					CASE
                     WHEN  sch.finalizado = 0 THEN '#5cb24d'
					   -- Si la calificación es 2
                    WHEN sch.finalizado = 1 AND sch.calificacion_curso = 2  THEN '#9fa5aa'  
					-- Si la actividad ya fue vista, predomina esta condición
					 WHEN sch.finalizado = 1 AND (SELECT COUNT(*) FROM ludud_activities_users_clicks lausc 
                     WHERE lausc.userid = $user_id AND aces.activity_schedule_id = lausc.activityscheduleid) > 0 OR (actus.realizado =1) THEN '#a2ccf5'                   
                    -- Si la actividad está disponible
                    WHEN sch.finalizado = 1 AND  aces.desde <= CURRENT_TIMESTAMP AND aces.hasta > CURRENT_TIMESTAMP THEN '#188afd'  
                    -- Si la actividad ya pasó y la calificación no es 2
                    WHEN sch.finalizado = 1 AND  aces.desde < CURRENT_TIMESTAMP AND aces.hasta < CURRENT_TIMESTAMP AND sch.calificacion_curso != 2 THEN '#f3445c'                  
                    -- Color por defecto
                    ELSE '#5cb24d'
                END AS colorclick,
				ins.invitation_id
				FROM 
					ludus_activities_schedule aces
				INNER JOIN 
					ludus_modules_activities moac ON aces.activity_id = moac.activity_id
				INNER JOIN 
					ludus_invitation ins ON aces.schedule_id = ins.schedule_id
				INNER JOIN 
					ludus_schedule sch ON aces.schedule_id = sch.schedule_id
				INNER JOIN 
					ludus_modules mo ON sch.module_id = mo.module_id
				INNER JOIN 
					ludus_courses co ON co.course_id = mo.course_id
				LEFT JOIN 
					ludus_activities_user actus ON actus.activity_schedule_id = aces.activity_schedule_id AND actus.user_id = $user_id
				WHERE 
					ins.user_id = $user_id 
					AND mo.status_id = 1 
					AND sch.status_id = 1
				ORDER BY 
					aces.desde ASC, mo.module_id ASC, moac.orden ASC";

		$actividades = $DataBase_Class->SQL_SelectMultipleRows($query_sql);

		$ahora = date("Y-m-d") . " " . date("H") . ":" . date("i:s");

		foreach ($actividades as $key => $value) {

			//$actividades[$key]['resultado'] = is_null($value['resultado']) ? 0 : $value['resultado'] ;
			$link = '';
			if ($ahora > $value['hasta']) {

				if (empty($value['resultado'])) {
					$actividades[$key]['boton_responder'] = '';
					$actividades[$key]['respondio'] = 'NO';
					$actividades[$key]['color'] = $actividades[$key]['colorclick'];
				} else {
					$actividades[$key]['boton_responder'] = '';
					$actividades[$key]['respondio'] = 'SI';
					$actividades[$key]['color'] = $actividades[$key]['colorclick'];
					$actividades[$key]['resultado'] = $value['teacher_id'] == 0 ? 'Pendiente' : $value['resultado'];
				}
			} else {
				if ($value['teacher_id'] == 0) {
					if ($value['tipo'] == 'Taller' || $value['tipo'] == 'Practica' || $value['tipo'] == 'Calificacion') {
						$link = 'op_actividades.php?id=' . $value['activity_schedule_id'];
					}
					if ($value['tipo'] == 'Evaluacion' || $value['tipo'] == 'Evaluacion Final') {
						$link = 'evaluar.php?review_id=' . $value['review_id'] . '&activity_schedule_id=' . $value['activity_schedule_id'];
					}

					$actividades[$key]['link'] = $link;
					$actividades[$key]['respondio'] = 'NO';
					$actividades[$key]['color'] = $actividades[$key]['colorclick'];
				} else {
					$actividades[$key]['boton_responder'] = '';
					$actividades[$key]['respondio'] = 'SI';
					$actividades[$key]['color'] = $actividades[$key]['colorclick'];
					$actividades[$key]['resultado'] = $value['teacher_id'] == 0 ? 'Pendiente' : $value['resultado'];
				}
			}

			if ($value['tipo'] == 'Evaluacion Diagnostico') {
				$buscarResultado = $DataBase_Class->SQL_SelectRows("SELECT * FROM ludus_reviews_answer_diagnosticos lrad 
												INNER JOIN ludus_reviews_answer_detail_diagnostico lradd ON lradd.reviews_answer_id = lrad.reviews_answer_id
												WHERE lrad.invitation_id = '{$value["invitation_id"]}'");

				if (!empty($buscarResultado)) {
					$actividades[$key]['respondio'] = 'SI';
				}
				
				if (empty($buscarResultado)) {
					$linkEvaDiag = 'evaluar.php?review_id=' . $value['review_id'] . '&activity_schedule_id=' . $value['activity_schedule_id'];
					$actividades[$key]['link'] = $linkEvaDiag;
				}
			}
		}
		unset($DataBase_Class);
		return $actividades;
	}
function getActivitiesAsig($timezone,$ajax = '')
	{
		@session_start();
		$user_id = $_SESSION['idUsuario'];
		include_once("$ajax../config/database.php");
		include_once("$ajax../config/config.php");
		$DataBase_Class = new Database();
		$query_sql = "SELECT 
					aces.activity_schedule_id, 
					sch.schedule_id, 
					moac.activity, 
					moac.activity_id, 
					moac.tipo, 
					moac.adjunto, 
					moac.archivo_inicio,
					moac.porcentaje, 
					moac.review_id, 
					sch.start_date,
					sch.end_date,
					sch.calificacion_curso,
					aces.*, 
					mo.module,
					mo.type,
					mo.course_id, 
					co.course,
					co.type, 
					actus.resultado, 
					actus.archivo, 
					actus.teacher_id, 
					actus.comentarios, 
					actus.coments_teacher, 
					sch.finalizado AS cursoFinalizado,
					sch.teacher_id AS profesor,
				ins.invitation_id
				FROM 
					ludus_activities_schedule aces
				INNER JOIN 
					ludus_modules_activities moac ON aces.activity_id = moac.activity_id
				INNER JOIN 
					ludus_invitation ins ON aces.schedule_id = ins.schedule_id
				INNER JOIN 
					ludus_schedule sch ON aces.schedule_id = sch.schedule_id
				INNER JOIN 
					ludus_modules mo ON sch.module_id = mo.module_id
				INNER JOIN 
					ludus_courses co ON co.course_id = mo.course_id
				LEFT JOIN 
					ludus_activities_user actus ON actus.activity_schedule_id = aces.activity_schedule_id AND actus.user_id = $user_id
				WHERE 
					ins.user_id = $user_id 
					AND mo.status_id = 1 
					AND sch.status_id = 1
				ORDER BY 
					aces.desde ASC, mo.module_id ASC, moac.orden ASC";

		$actividades = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		$zonaColombia = new DateTimeZone('America/Bogota');
			$zonaDestino = new DateTimeZone($timezone);
			$now = new DateTime('now', $zonaDestino);


		foreach ($actividades as $key => $value) {
			

			// Convertimos campos de tiempo
			$desde = new DateTime($value['desde'], $zonaColombia);
			$hasta = new DateTime($value['hasta'], $zonaColombia);
			$desde->setTimezone($zonaDestino);
			$hasta->setTimezone($zonaDestino);

			//fecha inicial del curso 
			$starday = new DateTime($value['start_date'], $zonaColombia);
			$endday = new DateTime($value['end_date'], $zonaColombia);
			$starday->setTimezone($zonaDestino);
			$endday->setTimezone($zonaDestino);

			$finalizado = (int) $value['cursoFinalizado'];
			$calificacion = isset($value['calificacion_curso']) ? (int) $value['calificacion_curso'] : null;
			$realizado = isset($value['realizado']) ? (int) $value['realizado'] : 0;
			$visto = $DataBase_Class->SQL_SelectRows("SELECT COUNT(*) FROM ludud_activities_users_clicks WHERE userid = $user_id AND activityscheduleid = {$value['activity_schedule_id']}");
			// Asignamos color en PHP según zona horaria
			$color = '#5cb24d'; // default
			if ($finalizado == 0) {
				$color = '#5cb24d';
			} elseif ($finalizado == 1 && $calificacion == 2) {
				$color = '#9fa5aa';
			} elseif ($finalizado == 1 && ($visto > 0 || $realizado == 1)) {
				$color = '#a2ccf5';
			} elseif ($finalizado == 1 && $desde <= $now && $hasta > $now) {
				$color = '#188afd';
			} elseif ($finalizado == 1 && $desde < $now && $hasta < $now && $calificacion != 2) {
				$color = '#f3445c';
			}

			$actividades[$key]['colorclick'] = $color;
			$actividades[$key]['desde']=$desde->format('Y-m-d H:i:s');
			$actividades[$key]['hasta']=$hasta->format('Y-m-d H:i:s');
			$actividades[$key]['start_date']=$starday->format('Y-m-d H:i:s');
			$actividades[$key]['end_date']=$endday->format('Y-m-d H:i:s');
			


			//$actividades[$key]['resultado'] = is_null($value['resultado']) ? 0 : $value['resultado'] ;
			$link = '';
			if ($now > $hasta) {

				if (empty($value['resultado'])) {
					$actividades[$key]['boton_responder'] = '';
					$actividades[$key]['respondio'] = 'NO';
					$actividades[$key]['color'] = $actividades[$key]['colorclick'];
				} else {
					$actividades[$key]['boton_responder'] = '';
					$actividades[$key]['respondio'] = 'SI';
					$actividades[$key]['color'] = $actividades[$key]['colorclick'];
					$actividades[$key]['resultado'] = $value['teacher_id'] == 0 ? 'Pendiente' : $value['resultado'];
				}
			} else {
				if ($value['teacher_id'] == 0) {
					if ($value['tipo'] == 'Taller' || $value['tipo'] == 'Practica' || $value['tipo'] == 'Calificacion') {
						$link = 'op_actividades.php?id=' . $value['activity_schedule_id'];
					}
					if ($value['tipo'] == 'Evaluacion' || $value['tipo'] == 'Evaluacion Final') {
						$link = 'evaluar.php?review_id=' . $value['review_id'] . '&activity_schedule_id=' . $value['activity_schedule_id'];
					}

					$actividades[$key]['link'] = $link;
					$actividades[$key]['respondio'] = 'NO';
					$actividades[$key]['color'] = $actividades[$key]['colorclick'];
				} else {
					$actividades[$key]['boton_responder'] = '';
					$actividades[$key]['respondio'] = 'SI';
					$actividades[$key]['color'] = $actividades[$key]['colorclick'];
					$actividades[$key]['resultado'] = $value['teacher_id'] == 0 ? 'Pendiente' : $value['resultado'];
				}
			}

			if ($value['tipo'] == 'Evaluacion Diagnostico') {
				$buscarResultado = $DataBase_Class->SQL_SelectRows("SELECT * FROM ludus_reviews_answer_diagnosticos lrad 
												INNER JOIN ludus_reviews_answer_detail_diagnostico lradd ON lradd.reviews_answer_id = lrad.reviews_answer_id
												WHERE lrad.invitation_id = '{$value["invitation_id"]}'");

				if (!empty($buscarResultado)) {
					$actividades[$key]['respondio'] = 'SI';
				}

				if (empty($buscarResultado)) {
					$linkEvaDiag = 'evaluar.php?review_id=' . $value['review_id'] . '&activity_schedule_id=' . $value['activity_schedule_id'];
					$actividades[$key]['link'] = $linkEvaDiag;
				}
			}
		}
		unset($DataBase_Class);
		return $actividades;
	}
	function mdlActividades($curso, $ajax = '')
	{
		@session_start();
		$user_id = $_SESSION['idUsuario'];
		include_once("$ajax../../config/database.php");
		include_once("$ajax../../config/config.php");
		$DataBase_Class = new Database();
		$query_sql = "SELECT aces.activity_schedule_id, moac.activity, moac.activity_id, moac.tipo,mo.type, moac.adjunto, moac.porcentaje, moac.review_id, aces.*, mo.module, co.course, actus.resultado, actus.intentos intentos_user, moac.intentos, actus.archivo, actus.teacher_id, actus.comentarios, actus.coments_teacher, sch.teacher_id profesor
						FROM ludus_activities_schedule aces
								INNER JOIN ludus_modules_activities moac
									ON aces.activity_id = moac.activity_id
								INNER JOIN ludus_invitation ins
									on aces.schedule_id = ins.schedule_id
								INNER JOIN ludus_schedule sch
									on aces.schedule_id = sch.schedule_id
								INNER JOIN ludus_modules mo
									on sch.module_id = mo.module_id
								INNER JOIN ludus_courses co
									on co.course_id = mo.course_id
								LEFT JOIN ludus_activities_user actus
									ON actus.activity_schedule_id = aces.activity_schedule_id
									and actus.user_id = $user_id
								where ins.user_id = $user_id AND co.course_id = $curso
								order by aces.desde desc, mo.module_id ASC, moac.orden ASC;";
		//echo $query_sql;
		$actividades = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		$ahora = date("Y-m-d") . " " . date("H") . ":" . date("i:s");

		foreach ($actividades as $key => $value) {
			//$actividades[$key]['resultado'] = is_null($value['resultado']) ? 0 : $value['resultado'] ;
			$link = '';
			if ($ahora > $value['hasta']) {
				if (is_null($value['resultado'])) {
					$actividades[$key]['boton_responder'] = '';
					$actividades[$key]['respondio'] = 'NO';
					$actividades[$key]['color'] = 'red';
				} else {
					$actividades[$key]['boton_responder'] = '';
					$actividades[$key]['respondio'] = 'SI';
					$actividades[$key]['color'] = 'green';
					$actividades[$key]['resultado'] = $value['teacher_id'] == 0 ? 'Pendiente' : $value['resultado'];
				}
			} else {
				if ($value['teacher_id'] == 0) {

					if ($value['tipo'] == 'Taller' || $value['tipo'] == 'Practica' || $value['tipo'] == 'Calificacion') {
						$link = 'op_actividades.php?id=' . $value['activity_schedule_id'];
					}
					if ($value['tipo'] == 'Evaluacion' || $value['tipo'] == 'Evaluacion Final') {
						$link = 'evaluar.php?review_id=' . $value['review_id'] . '&activity_schedule_id=' . $value['activity_schedule_id'];
					}
					$actividades[$key]['link'] = $link;
					$actividades[$key]['respondio'] = 'NO';
					$actividades[$key]['color'] = 'green';
				} else {
					$actividades[$key]['boton_responder'] = '';
					$actividades[$key]['respondio'] = 'SI';
					$actividades[$key]['color'] = 'green';
					$actividades[$key]['resultado'] = $value['teacher_id'] == 0 ? 'Pendiente' : $value['resultado'];
				}
			}
		}
		// echo "<pre>";
		// print_r($actividades);
		// return;
		unset($DataBase_Class);
		return $actividades;
	}

	function mdlActividadesIni($ajax = '')
	{
		@session_start();
		$user_id = $_SESSION['idUsuario'];
		include_once("$ajax../../config/database.php");
		include_once("$ajax../../config/config.php");
		$DataBase_Class = new Database();
		$query_sql = "SELECT aces.activity_schedule_id, moac.activity, moac.activity_id, moac.tipo, moac.adjunto, moac.porcentaje, moac.review_id, aces.*, mo.module, co.course, actus.resultado, actus.intentos intentos_user, moac.intentos, actus.archivo, actus.teacher_id, actus.comentarios, actus.coments_teacher, sch.teacher_id profesor
						FROM ludus_activities_schedule aces
								INNER JOIN ludus_modules_activities moac
									ON aces.activity_id = moac.activity_id
								INNER JOIN ludus_invitation ins
									on aces.schedule_id = ins.schedule_id
								INNER JOIN ludus_schedule sch
									on aces.schedule_id = sch.schedule_id
								INNER JOIN ludus_modules mo
									on sch.module_id = mo.module_id
								INNER JOIN ludus_courses co
									on co.course_id = mo.course_id
								LEFT JOIN ludus_activities_user actus
									ON actus.activity_schedule_id = aces.activity_schedule_id
									and actus.user_id = $user_id
								where ins.user_id = $user_id 
								order by aces.desde desc, mo.module_id ASC, moac.orden ASC;";
		//echo $query_sql;
		$actividades = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		$ahora = date("Y-m-d") . " " . date("H") . ":" . date("i:s");

		foreach ($actividades as $key => $value) {
			//$actividades[$key]['resultado'] = is_null($value['resultado']) ? 0 : $value['resultado'] ;
			$link = '';
			if ($ahora > $value['hasta']) {
				if (is_null($value['resultado'])) {
					$actividades[$key]['boton_responder'] = '';
					$actividades[$key]['respondio'] = 'NO';
					$actividades[$key]['color'] = 'red';
				} else {
					$actividades[$key]['boton_responder'] = '';
					$actividades[$key]['respondio'] = 'SI';
					$actividades[$key]['color'] = 'green';
					$actividades[$key]['resultado'] = $value['teacher_id'] == 0 ? 'Pendiente' : $value['resultado'];
				}
			} else {
				if ($value['teacher_id'] == 0) {

					if ($value['tipo'] == 'Taller' || $value['tipo'] == 'Practica' || $value['tipo'] == 'Calificacion') {
						$link = 'op_actividades.php?id=' . $value['activity_schedule_id'];
					}
					if ($value['tipo'] == 'Evaluacion' || $value['tipo'] == 'Evaluacion Final') {
						$link = 'evaluar.php?review_id=' . $value['review_id'] . '&activity_schedule_id=' . $value['activity_schedule_id'];
					}
					$actividades[$key]['link'] = $link;
					$actividades[$key]['respondio'] = 'NO';
					$actividades[$key]['color'] = 'green';
				} else {
					$actividades[$key]['boton_responder'] = '';
					$actividades[$key]['respondio'] = 'SI';
					$actividades[$key]['color'] = 'green';
					$actividades[$key]['resultado'] = $value['teacher_id'] == 0 ? 'Pendiente' : $value['resultado'];
				}
			}
		}
		// echo "<pre>";
		// print_r($actividades);
		// return;
		unset($DataBase_Class);
		return $actividades;
	}
	// cambio
	function mdlActividadesEspe($course_id, $ajax = '')
	{
		@session_start();
		$user_id = $_SESSION['idUsuario'];
		include_once("$ajax../../config/database.php");
		include_once("$ajax../../config/config.php");
		$DataBase_Class = new Database();
		$query_sql = "SELECT aces.activity_schedule_id, moac.activity, moac.activity_id, moac.tipo, moac.adjunto, moac.porcentaje, moac.review_id, aces.*, mo.module, co.course, actus.resultado, actus.intentos intentos_user, moac.intentos, actus.archivo, actus.teacher_id, actus.comentarios, actus.coments_teacher, sch.teacher_id profesor
						FROM ludus_activities_schedule aces
								INNER JOIN ludus_modules_activities moac
									ON aces.activity_id = moac.activity_id
								INNER JOIN ludus_invitation ins
									on aces.schedule_id = ins.schedule_id
								INNER JOIN ludus_schedule sch
									on aces.schedule_id = sch.schedule_id
								INNER JOIN ludus_modules mo
									on sch.module_id = mo.module_id
								INNER JOIN ludus_courses co
									on co.course_id = mo.course_id
								LEFT JOIN ludus_activities_user actus
									ON actus.activity_schedule_id = aces.activity_schedule_id
									and actus.user_id = $user_id
								where ins.user_id = $user_id AND co.course_id = $course_id
								order by aces.desde desc, mo.module_id ASC, moac.orden ASC;";
		//echo $query_sql;
		$actividades = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		$ahora = date("Y-m-d") . " " . date("H") . ":" . date("i:s");

		foreach ($actividades as $key => $value) {
			//$actividades[$key]['resultado'] = is_null($value['resultado']) ? 0 : $value['resultado'] ;
			$link = '';
			if ($ahora > $value['hasta']) {
				if (is_null($value['resultado'])) {
					$actividades[$key]['boton_responder'] = '';
					$actividades[$key]['respondio'] = 'NO';
					$actividades[$key]['color'] = 'red';
				} else {
					$actividades[$key]['boton_responder'] = '';
					$actividades[$key]['respondio'] = 'SI';
					$actividades[$key]['color'] = 'green';
					$actividades[$key]['resultado'] = $value['teacher_id'] == 0 ? 'Pendiente' : $value['resultado'];
				}
			} else {
				if ($value['teacher_id'] == 0) {

					if ($value['tipo'] == 'Taller' || $value['tipo'] == 'Practica' || $value['tipo'] == 'Calificacion') {
						$link = 'op_actividades.php?id=' . $value['activity_schedule_id'];
					}
					if ($value['tipo'] == 'Evaluacion' || $value['tipo'] == 'Evaluacion Final') {
						$link = 'evaluar.php?review_id=' . $value['review_id'] . '&activity_schedule_id=' . $value['activity_schedule_id'];
					}
					$actividades[$key]['link'] = $link;
					$actividades[$key]['respondio'] = 'NO';
					$actividades[$key]['color'] = 'green';
				} else {
					$actividades[$key]['boton_responder'] = '';
					$actividades[$key]['respondio'] = 'SI';
					$actividades[$key]['color'] = 'green';
					$actividades[$key]['resultado'] = $value['teacher_id'] == 0 ? 'Pendiente' : $value['resultado'];
				}
			}
		}
		// echo "<pre>";
		// print_r($actividades);
		// return;
		unset($DataBase_Class);
		return $actividades;
	}


	public function mdlCursos()
	{
		include("../../config/init_db.php");
		DB::$encoding = 'utf8';
		@session_start();

		$user_id = $_SESSION['idUsuario'];
		$data = ['cursos' => []];
		$query = "SELECT 
						co.course_id, 
						co.course,
						co.type, 
						sch.schedule_id,
						sch.finalizado
					FROM 
						ludus_activities_schedule aces
						INNER JOIN ludus_modules_activities moac ON aces.activity_id = moac.activity_id
						INNER JOIN ludus_invitation ins ON aces.schedule_id = ins.schedule_id
						INNER JOIN ludus_schedule sch ON aces.schedule_id = sch.schedule_id
						INNER JOIN ludus_modules mo ON sch.module_id = mo.module_id
						INNER JOIN ludus_courses co ON co.course_id = mo.course_id
						LEFT JOIN ludus_activities_user actus ON actus.activity_schedule_id = aces.activity_schedule_id
							AND actus.user_id = $user_id
					WHERE 
						ins.user_id = $user_id 
						AND co.status_id = 1 
						AND sch.status_id = 1 
						AND sch.finalizado =1
						AND sch.start_date<=CURRENT_TIMESTAMP
						AND sch.calificacion_curso != 2
						AND (
							(co.type = 'MFR' AND sch.finalizado = 1)
							OR (co.type != 'MFR')
						)
					GROUP BY 
						co.course_id, 
						co.course, 
						co.type, 
						sch.schedule_id, 
						sch.finalizado
					ORDER BY 
						aces.desde DESC, 
						mo.module_id ASC, 
						moac.orden ASC;
						";
		$cursos = DB::query($query);

		foreach ($cursos as $curso) {
			$schedule_id = $curso['schedule_id'];
			$activities_query = "
            SELECT 
                las.activity_schedule_id 
            FROM 
                ludus_activities_schedule las
            WHERE 
                las.schedule_id = $schedule_id
        ";
			$activities = DB::query($activities_query);

			// Get completed activities
			$completed_activities_query = "
            SELECT DISTINCT actus.activity_schedule_id
            FROM ludus_activities_user actus
            JOIN ludus_activities_schedule actsched
                ON actus.activity_schedule_id = actsched.activity_schedule_id
            WHERE actus.user_id = $user_id
            AND actsched.schedule_id = $schedule_id";
			$completed_activities = DB::query($completed_activities_query);


			$total_activities = count($activities);
			$completed_count = count($completed_activities);
			$status = ($total_activities == $completed_count) ? 0 : 1;
			$data['cursos'][] = [
				'course_id' => $curso['course_id'],
				'course' => $curso['course'],
				'type' => $curso['type'],
				'finalizado' => $curso['finalizado'],
				'schedule_id' => $schedule_id,
				'status' => $status
			];
		}
		return $data;
	}


	public static function mdlModulos($curso)
	{
		include("../../config/init_db.php");
		@session_start();
		$user_id = $_SESSION['idUsuario'];
		DB::$encoding = 'utf8';
		$query = "SELECT mo.module_id, mo.module FROM ludus_activities_schedule aces
						INNER JOIN ludus_modules_activities moac
								ON aces.activity_id = moac.activity_id
						INNER JOIN ludus_invitation ins
								on aces.schedule_id = ins.schedule_id
						INNER JOIN ludus_schedule sch
								on aces.schedule_id = sch.schedule_id
						INNER JOIN ludus_modules mo
								on sch.module_id = mo.module_id
						INNER JOIN ludus_courses co
								on co.course_id = mo.course_id
						LEFT JOIN ludus_activities_user actus
								ON actus.activity_schedule_id = aces.activity_schedule_id
								and actus.user_id = $user_id 
						where ins.user_id = $user_id AND sch.status_id=1
						AND co.course_id = $curso 
            GROUP BY mo.module_id
						order by aces.desde desc, mo.module_id ASC, moac.orden ASC;";
		print_r($query);
		die();
		return DB::query($query);
	}
}
