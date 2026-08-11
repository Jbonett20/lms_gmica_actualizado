<?php

Class Encuestas_mfr{
	public static function getEncuentas_pendientes_mfr($curso_id,$schedule){
		include_once('../config/init_db.php');
		 DB::$encoding = 'utf8';
		@session_start();
		$idQuien = $_SESSION['idUsuario'];
		$roles = 0;
		$NOW_data 	= date("Y-m-d");
		$charge_id_user = "SELECT charge_id FROM ludus_charges_users WHERE user_id = '$idQuien'";
		$course_id_user = "SELECT s.course_id FROM ludus_schedule AS s INNER JOIN ludus_invitation AS i ON s.schedule_id = i.schedule_id WHERE i.user_id = '$idQuien'";
		
		$menuSql = "SELECT en.encuesta_id, en.encuesta, en.fecha_inicio, en.fecha_fin, en.despliegue_mensual, en.status_id, lc.type, lc.course,lc.course_id FROM ludus_encuestas en
		INNER JOIN ludus_encuestas_dealers ende ON en.encuesta_id = ende.encuesta_id
		INNER JOIN ludus_headquarters h ON ende.dealer_id = h.dealer_id
		INNER JOIN ludus_encuestas_charges ec ON en.encuesta_id = ec.encuesta_id
		INNER JOIN ludus_users u ON h.headquarter_id = u.headquarter_id
		INNER JOIN ludus_encuestas_courses lec ON en.encuesta_id = lec.encuesta_id
		INNER JOIN ludus_courses AS lc ON lec.course_id = lc.course_id

		and u.user_id = $idQuien
		where en.status_id = 1
		and en.fecha_inicio <= '$NOW_data'
		and en.fecha_fin >= '$NOW_data'
		and ec.charge_id IN ($charge_id_user)
		and lec.course_id = $curso_id
		or (en.status_id = 1 and en.despliegue_mensual = 'SI' and ec.charge_id IN ($charge_id_user) and lec.course_id = $curso_id)";
        /* print_r($menuSql);
        die(); */
		$encuesta = DB::queryFirstRow($menuSql);
		if( is_null($encuesta) ){
			return false;
		}

		//Primer día del mes
		$month = date('m');
      	$year = date('Y');
		$primer_dia_mes = date('Y-m-d', mktime(0,0,0, $month, 1, $year));

		$encuesta_id = isset($encuesta['encuesta_id']) ? $encuesta['encuesta_id'] : 0 ;
		$fecha_mes = (isset($encuesta['despliegue_mensual']) && $encuesta['despliegue_mensual'] == 'SI' )? " and creacion >= '$primer_dia_mes 00:00:00' " : '' ;
		$query_respuesta_usuario = "SELECT * from ludus_encuestas_respuestas_usuarios
										where encuesta_id = $encuesta_id
											and user_id = $idQuien
											and schedule_id = $schedule
											$fecha_mes;";

		$respuesta_usuario = DB::queryFirstRow($query_respuesta_usuario);
		if( is_null($respuesta_usuario)){ // no ha respondido la encuesta
			$queyr_preguta = "SELECT * FROM ludus_encuestas_preguntas where encuesta_id = $encuesta_id ;";
			$encuesta['preguntas'] = DB::query($queyr_preguta);
		}else{
			return false;
		}
		return $encuesta;
	}
  
	
}
