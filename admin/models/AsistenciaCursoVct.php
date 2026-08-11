<?php
Class Cursos{

	public static function TomarAsistencia($schedule_id){
		include_once( '../../config/init_db.php' );
		@session_start();
		$idQuien = $_SESSION['idUsuario'];

		$query_sql = "UPDATE ludus_invitation SET status_id = 2 WHERE user_id = $idQuien AND schedule_id = $schedule_id ";  
		$Rows_config = DB::query($query_sql);

		$res = array();
		if( $Rows_config ){
			$res['error'] = false;
			$res['msj'] = 'Asistencia tomada correctamete';
			$res['type'] = 'success';

		}else{
			$res['error'] = true;
			$res['msj'] = 'No se pudo tomar la asistencia';
			$res['type']= 'error';

		}
		return $res;
		
	}



}//fin class
