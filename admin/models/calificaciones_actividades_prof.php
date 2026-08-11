<?php
class CalificacionesActividades_prof
{

	function getCoursesTeacher($p)
	{
		extract($p);
		include_once('../../config/init_db.php');
		@session_start();

		$idQuien = $_SESSION['idUsuario'];
		DB::$encoding = 'utf8';
		$fecha_inicial = $p['fecha_inicial'];
		$fecha_final = $p['fecha_final'];
		$rol = false;
		foreach ($_SESSION['id_rol'] as $key => $value) {
			if ($value['rol_id'] == 1) {
				$rol = true;
				break;
			}
		}

		//var_dump($rol);
		$query_aux = $rol ? '' : " and sch.teacher_id = $idQuien ";
		$query = "SELECT DISTINCT  mo.module_id, 
						mo.module, 
						co.course_id,
						co.course, 
						sch.schedule_id, 
						sch.start_date, 
						sch.end_date, 
						sch.status_id, 
						sch.teacher_id,
						co.status_id,
						mo.status_id
					FROM ludus_modules mo
					INNER join ludus_schedule sch
						on mo.module_id = sch.module_id
					INNER join ludus_courses co
						on mo.course_id = co.course_id
					INNER JOIN  ludus_modules_activities moac
				    ON mo.module_id = moac.module_id
					WHERE 
					sch.start_date BETWEEN '$fecha_inicial 00:00:00' and '$fecha_final 23:59:59'
					$query_aux	
					AND sch.status_id=1 AND co.status_id=1 AND mo.status_id=1 AND sch.finalizado=1 AND sch.calificacion_curso <2;
									/* GROUP BY mo.module_id */";

		$Rows_config = DB::query($query);

		return $Rows_config;
	} // fin CrearCalificacion

	function getAcitivitieUser($p)
	{
		extract($p);
		include_once('../../config/init_db.php');
		@session_start();
		DB::$encoding = 'utf8';

		$user_id = isset($user_id) ? trim($user_id) : 0;
		if (empty($user_id) || $user_id == 0) {
			$condicion = ' 1 AND ';
		} else {
			$condicion = 'u.user_id = ' . intval($user_id) . ' AND ';
		}

		/* $condicion = $user_id == 0 ? ' 1 AND ' : 'u.user_id = '. $user_id. ' AND ' ; */
		// Consulta principal para obtener los registros
		$query_ModulesCourse = "SELECT 
                            actus.*, 
                            u.identification, 
                            u.first_name, 
                            u.last_name, 
                            moac.activity, 
                            moac.activity_id, 
                            actus.teacher_id, 
                            moac.tipo, 
                            moac.porcentaje,
                            lm.type,
                            ls.calificacion_curso, 
                            (SELECT COUNT(*) 
                             FROM ludus_modules_activities 
                             WHERE ludus_modules_activities.activity_id = acsch.activity_id) AS total_actividades
                        FROM ludus_activities_schedule acsch
                        INNER JOIN ludus_activities_user actus
                            ON acsch.activity_schedule_id = actus.activity_schedule_id
                        INNER JOIN ludus_users u
                            ON actus.user_id = u.user_id
                        INNER JOIN ludus_modules_activities moac
                            ON moac.activity_id = acsch.activity_id
                        INNER JOIN ludus_schedule ls
                            ON acsch.schedule_id = ls.schedule_id
                        INNER JOIN ludus_modules lm
                            ON lm.module_id = moac.module_id
                        WHERE {$condicion} ls.schedule_id = $schedule_id
						ORDER BY u.first_name, u.identification";
		// Ejecutar la consulta principal
		$rows = DB::query($query_ModulesCourse);

		// Consulta secundaria para calcular el parámetro
		$query_Parametro = "SELECT 
                        CASE 
                            WHEN ls.calificacion_curso = 0 
                                AND (SELECT COUNT(*) 
                                     FROM ludus_modules_activities 
                                     WHERE ludus_modules_activities.activity_id = acsch.activity_id) > 0 
                                AND (lm.type = 'ILT' OR lm.type = 'VCT')
                            THEN 1
                            ELSE 2
                        END AS parametro
                    FROM ludus_activities_schedule acsch
                    INNER JOIN ludus_schedule ls
                        ON acsch.schedule_id = ls.schedule_id
                    INNER JOIN ludus_modules_activities moac
                        ON moac.activity_id = acsch.activity_id
                    INNER JOIN ludus_modules lm
                        ON lm.module_id = moac.module_id
                    WHERE ls.schedule_id = $schedule_id
                    LIMIT 1"; // Solo devuelve un registro

		$query_TYPE = "SELECT 
                            lm.type,
							ls.start_date,
							ls.end_date
                        FROM ludus_schedule ls
                        INNER JOIN ludus_modules lm
                            ON lm.module_id = ls.module_id
                        WHERE ls.schedule_id = $schedule_id";

		// Ejecutar la consulta principal
		$TYPE = DB::query($query_TYPE);

		// Ejecutar la consulta del parámetro
		$parametro = DB::queryFirstField($query_Parametro);

		// Retornar ambos resultados
		return [
			'registros' => $rows,
			'parametro' => $parametro,
			'tipocurso' => $TYPE,
		];
	}


	// fin CrearCalificacion


	function calificar($p)
	{
		include_once('../../config/init_db.php');
		include_once('../models/HomologarCurso.php');
		@session_start();
		DB::$encoding = 'utf8';
		$idQuien = $_SESSION['idUsuario'];
		$NOW_data 	= date("Y-m-d") . " " . date("H") . ":" . date("i:s");
		//print_r($p);
		$registros = 0;
		$Rows_config = false;
		foreach ($p as $key => $value) {

			$superAdmin = false;
			$calificado = false;
			if ($value['teacher_id'] <> 0) {
				//if ( $_SESSION['max_rol'] == 6) {
				if (true) {
					$superAdmin = true;
				} else {
					continue;
				}
			} else {
				$calificado = true;
			}


			$registros++;
			$query_ModulesCourse = "UPDATE ludus_activities_user
							SET
							teacher_id 			= $idQuien,
							coments_teacher 	= '{$value['coments_teacher']}',
							date_teacher 		= '$NOW_data',
							resultado 			= {$value['resultado']}
							WHERE activities_user_id = {$value['activities_user_id']};";
			$Rows_config = DB::query($query_ModulesCourse);

			$clase = "SELECT schedule_id from ludus_activities_schedule where activity_schedule_id = {$value['activity_schedule_id']};";
			$res_clase = DB::queryFirstRow($clase);

			$schedule_id = $res_clase['schedule_id'];
			//caliificar la programacion
			$consulta = "UPDATE ludus_schedule SET calificado = 1 WHERE schedule_id = $schedule_id;";
			$calificado = DB::query($consulta);


			$query_act_usr = "SELECT act.activity_id, actus.resultado, moac.porcentaje,
											sum( ROUND( (moac.porcentaje * actus.resultado / 100), 0 ) ) puntaje_real
										from ludus_activities_schedule act
											left join ludus_activities_user actus
												on act.activity_schedule_id = actus.activity_schedule_id
													and actus.user_id = {$value['user_id']}
											inner join ludus_modules_activities moac
												on act.activity_id = moac.activity_id
										where act.schedule_id = $schedule_id;";
			$res_final = DB::queryFirstRow($query_act_usr);

			//print_r( $res_final );

			$score_final = $res_final['puntaje_real'];
			$module_result_usr_id = $res_final;
			$update_nota = "UPDATE ludus_modules_results_usr set score = $score_final where module_result_usr_id = {$value['module_result_usr_id']};";
			$Rows_config = DB::query($update_nota);
			//homologar curso
			HomologarCurso::consultaCursoHomologado($value['module_result_usr_id'], $value['user_id'], $score_final);

		}

		$res = array();
		if ($Rows_config) {
			$res['error'] = false;
			$res['msj'] = "Se calificaron $registros registros";
		} else {
			$res['error'] = true;
			$res['msj'] = "No se realizaron cambios";
		}
		return $res;
	}
	function ComprobarEstadoDelCurso($schedule_id)
	{
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';

		$verificar = DB::query("SELECT calificado,calificacion_curso FROM ludus_schedule WHERE schedule_id = $schedule_id");

		if (count($verificar) > 0) {
			$res = $verificar;
		} else {
			$res = "El curso $schedule_id no existe";
		}

		return $res;
	}

	function terminarCurso($schedule_id, $cerrar = 1)
	{
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';

		$temirnarTodo = DB::query("UPDATE ludus_schedule SET calificacion_curso= $cerrar  where schedule_id = $schedule_id");


		if ($temirnarTodo) {
			$res = "el curso $schedule_id se ha terminado exitosamente";
		} else {
			$res = "Error al modificar Schedule";
		}

		return $res;
	}


	// fin CrearCalificacion
}
