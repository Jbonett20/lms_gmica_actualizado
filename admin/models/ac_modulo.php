<?php

class Ac_modulo
{

	public function getActividades($module_id)
	{
		include_once('../config/init_db.php');
		DB::$encoding = 'utf8';
		@session_start();

		$query_mo = "SELECT * FROM ludus_modules where module_id = $module_id ";
		$modulo = DB::queryFirstRow($query_mo);

		$query_eval = "SELECT review_id, review FROM ludus_reviews where status_id = 1;";
		$evaluaciones = DB::query($query_eval);

		$query_act_anterior = "SELECT ac.*, mo.module, u.first_name, u.last_name, re.review, st.status
										FROM ludus_modules_activities ac
											INNER JOIN ludus_modules mo
												on ac.module_id = mo.module_id
											INNER JOIN ludus_status st
												on ac.status_id = st.status_id
											INNER JOIN ludus_users u
												on ac.editor = u.user_id
											LEFT JOIN ludus_reviews re
												on ac.review_id = re.review_id
											where ac.module_id = $module_id
											ORDER BY ac.orden desc";

		$query_act = "SELECT
    ac.*,
    mo.module,
    u.first_name,
    u.last_name,
    re.review,
    st.status,
    CASE 
        WHEN re.review IS NOT NULL THEN re.review
        WHEN ac.link_video IS NOT NULL THEN ac.link_video
        ELSE '' 
    END AS visualizar,
    CASE 
        WHEN re.review IS NOT NULL THEN 1
        ELSE
            CASE 
                WHEN ac.link_video = '' THEN 0
                ELSE 2
            END
    END AS tipoArchivo,
    CASE 
        WHEN ac.tipo = 'Evaluacion Final' THEN 1 
        ELSE 0 
    END AS eval
FROM
    ludus_modules_activities ac
INNER JOIN ludus_modules mo ON
    ac.module_id = mo.module_id
INNER JOIN ludus_status st ON
    ac.status_id = st.status_id
INNER JOIN ludus_users u ON
    ac.editor = u.user_id
LEFT JOIN ludus_reviews re ON
    ac.review_id = re.review_id
WHERE
    ac.module_id = $module_id
ORDER BY
    ac.orden ASC;
";

		/* 	print_r($query_act);
			die(); */

		$actividades = DB::query($query_act);

		$datos = array();
		$datos['mod'] = $modulo;
		$datos['act'] = $actividades;
		$datos['evaluaciones'] = $evaluaciones;
		return $datos;
	}


	public function valida_actividades($p, $db = false)
	{
		if (!$db) {
			include_once('../../config/init_db.php');
		}
		$json = [];
		try {
			extract($p);
			DB::$encoding = "utf8";
			$query_valida = "SELECT * FROM ludus_modules_activities where module_id = $module_id and activity = '$activity';";
			$res_valida = DB::query($query_valida);
			if (!empty($res_valida)) {
				throw new  MeekroDBException("El nombre de la actividad ya existe para este módulo");
			}
			$json['error'] = false;
			$json['msj']   = "";
		} catch (MeekroDBException $e) {
			$json['error'] = true;
			$json['msj']   = $e->getMessage();
		} catch (Exception $e) {
			$json['error'] = true;
			$json['msj']   = $e->getMessage();
		}
		return $json;
	}
	public function crearActividades($p, $db = false)
	{

		if (!$db) {
			include_once('../../config/init_db.php');
		}
		$json = [];
		try {
			extract($p);
			@session_start();
			$editor = $_SESSION['idUsuario'];
			DB::$encoding = "utf-8";
			$date_edition = date("Y-m-d") . " " . date("H") . ":" . date("i:s");
			if ($tipoCurso == "MFR" && $tipo == "Evaluacion") {
				$porcentaje = 0;
			}
			if ($tipo == "Evaluacion") {
				$query_check_review = "SELECT * FROM ludus_modules_activities 
                           WHERE module_id = $module_id AND review_id = $review_id AND tipo ='Evaluacion'";
				$result_check_review = DB::query($query_check_review);

				if (!empty($result_check_review)) {
					throw new  MeekroDBException("La evaluación ya está asociada a otra actividad en este módulo");
				}
			}

			if ($tipo == "Evaluacion Diagnostico") {
				$query_check_review_diag = "SELECT * FROM ludus_modules_activities 
                           WHERE module_id = $module_id AND tipo ='Evaluacion Diagnostico'";
				$result_check_review_diag = DB::query($query_check_review_diag);

				if (!empty($result_check_review_diag)) {
					throw new  MeekroDBException("El módulo ya cuenta con una evaluación de diagnóstico.");
				}
			}
			$adjunto = $tipo_archivo == 0 ? $adjunto : $adjunto_url;
			$archivo_inicio = isset($archivo_inicio) ? $archivo_inicio : '';
			$query_insert_enc = "INSERT INTO ludus_modules_activities
                                        (
                                        module_id,
                                        activity,
                                        orden,
                                        tipo,
                                        resultado,
                                        porcentaje,
                                        adjuntos,
                                        status_id,
                                        date_edition,
                                        editor,
                                        instrucciones,
                                        adjunto,
                                        review_id,
                                        link_video,
										tipo_video,
										tipo_archivo,
										archivo_inicio
                                        )
                                        VALUES
                                        (
                                         $module_id,
                                        '$activity',
                                        '$orden',
                                        '$tipo',
                                        '$resultado',
                                        '$porcentaje',
                                        '$adjuntos',
                                        1,
                                        '$date_edition',
                                        '$editor',
                                        '$instrucciones',
                                        '$adjunto',
                                        '$review_id',
                                        '$video',
                                        '$tipovideo',
										'$tipo_archivo',
										'$archivo_inicio'
                                        );
                                        ";
			DB::query($query_insert_enc);
			$json['error'] = false;
			$json['msj'] = 'Actividad creada correctamente';
		} catch (MeekroDBException $e) {
			$json['error'] = true;
			$json['msj']   = $e->getMessage();
			$json['msjQuery']   = $e->getQuery();
		} catch (Exception $e) {
			$json['error'] = true;
			$json['msj']   = $e->getMessage();
		}
		return $json;
	}

	public function borrar($p)
	{

		extract($p);
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';

		//valida cuando una actividad tenga una programacion activa
		$query_valida = "SELECT * FROM ludus_activities_schedule
									where activity_id = $activity_id and desde != '0000-00-00 00:00:00';";
		$res = DB::query($query_valida);
		//valida si la actividad tiene porcentaje mayor a 0
		$query_valida_porcen = "SELECT porcentaje FROM ludus_modules_activities
									where activity_id = $activity_id;";
		$res_porcen = DB::queryFirstField($query_valida_porcen);
		$json = array();
		if (count($res) > 0 && $res_porcen != '0') {
			$json['error'] = true;
			$json['msj']   = 'No se puede borrar la actividad porque ya se le asigno una programacion';
		} else {

			$query = "DELETE FROM ludus_activities_schedule WHERE activity_id = '$activity_id';";
			$result = DB::query($query);

			$query = "DELETE FROM ludus_modules_activities WHERE activity_id = '$activity_id';";
			$result = DB::query($query);

			if ($result) {
				$json['error'] = false;
				$json['msj']   = 'Actividad borrada correctamente';
			} else {
				$json['error'] = false;
			}
		}

		return $json;
	}


	public function getActividad($p)
	{
		extract($p);
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';

		$query_valida = "SELECT adjunto FROM ludus_modules_activities where  activity_id = $activity_id;";
		$res = DB::queryFirstRow($query_valida);
		if (isset($res) && $res != '') {
			$adjunto = $res['adjunto'];
		} else {
			$adjunto = '';
		}
		return $adjunto;
	}

	public function editar($p)
	{
		extract($p);
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';
		$valida_porcentaje = "SELECT
		CASE WHEN 
			(SUM(porcentaje) + $porcentaje) > 100 THEN true ELSE false END as validarporcentaje
	  	FROM
			ludus_modules_activities
	  	WHERE
	   		module_id= $module_id AND activity_id != $id;";
		$res = DB::queryFirstRow($valida_porcentaje);
		if ($res['validarporcentaje'] === '1') {
			$res = array('error' => true, 'msj' => 'Debes poner un porcentaje menor.');
			return $res;
		}
		$archivo_inicio = isset($archivo_inicio) ? $archivo_inicio : '';
		if ($adjunto1 === '') {
			// Si está vacío, actualiza sin modificar la columna adjunto pero sí archivo_inicio si viene
			if ($archivo_inicio !== '') {
				$query_valida = "UPDATE ludus_modules_activities 
				SET activity = '$activity', 
					orden = '$orden', 
					tipo = '$tipo', 
					resultado = '$resultado', 
					porcentaje = '$porcentaje', 
					adjuntos = '$adjuntos', 
					review_id = '$review_id', 
					instrucciones = '$instrucciones', 
					link_video = '$video',
					tipo_video = '$tipovideo',
					archivo_inicio = '$archivo_inicio'
					
				WHERE activity_id = $id";
			} else {
				$query_valida = "UPDATE ludus_modules_activities 
				SET activity = '$activity', 
					orden = '$orden', 
					tipo = '$tipo', 
					resultado = '$resultado', 
					porcentaje = '$porcentaje', 
					adjuntos = '$adjuntos', 
					review_id = '$review_id', 
					instrucciones = '$instrucciones', 
					link_video = '$video',
					tipo_video = '$tipovideo'
					
				WHERE activity_id = $id";
			}
		} else {
			$query_valida = "UPDATE ludus_modules_activities 
			SET activity = '$activity', 
				orden = '$orden', 
				tipo = '$tipo', 
				resultado = '$resultado', 
				porcentaje = '$porcentaje', 
				adjuntos = '$adjuntos',
				adjunto = '$adjunto1', 
				review_id = '$review_id', 
				instrucciones = '$instrucciones', 
				link_video = '$video',
				tipo_video = '$tipovideo',
				archivo_inicio = '$archivo_inicio'

			WHERE activity_id = $id";
		}
		$res = DB::query($query_valida);
		return $res;
	}
	public function pinta_edit($p)
	{
		extract($p);
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';
		$query_valida = "SELECT * FROM ludus_modules_activities where  activity_id = $activity_id;";
		$res = DB::queryFirstRow($query_valida);
		return $res;
	}
	public function captipo($p)
	{
		extract($p);

		// Incluye la configuración de la base de datos
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';

		// Consulta para obtener el valor de 'type' según el 'module_id'
		$query = "SELECT type FROM ludus_modules WHERE module_id = %i;";
		$res = DB::queryFirstField($query, $module_id);
		// Retorna el valor obtenido
		return $res;
	}
}
