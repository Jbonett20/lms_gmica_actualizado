<?php
Class Eventos {
	function consultaEventos($start,$end){
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$dealer_id = $_SESSION['dealer_id'];
			$query_sql = "SELECT e.* FROM ludus_events e WHERE e.date_event BETWEEN '$start' AND '$end' ";
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	function CrearEvento($event,$media_id,$date_event,$living,$description){
		include_once('../config/database.php');
		include_once('../config/config.php');
		@session_start();
		$idQuien = $_SESSION['idUsuario'];
		$DataBase_Log = new Database();
		$insertSQL_EE = "INSERT INTO ludus_events (event,description,date_event,editor,date_edition,media_id,living,status_id) 
		VALUES ('$event','$description','$date_event','$idQuien',NOW(),'$media_id','$living',1)";
		$resultado = $DataBase_Log->SQL_Insert($insertSQL_EE);
		return $resultado;
		unset($DataBase_Log);
	}
	function ActualizaEvento($event_id, $event, $media_id, $date_event, $living, $description, $estado){
		include_once('../config/database.php');
		include_once('../config/config.php');
		$DataBase_Log = new Database();
		$updateSQL_ER = "UPDATE ludus_events 
						SET event = '$event',
							media_id = '$media_id',
							date_event = '$date_event',
							living = '$living',
							description = '$description',
							status_id = '$estado'
						WHERE event_id = '$event_id'";
		$resultado = $DataBase_Log->SQL_Update($updateSQL_ER);
		return $resultado;
		unset($DataBase_Log);
	}
	function consultaMedDatos(){
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT *
					FROM ludus_media m
					WHERE m.status_id = 1 AND m.type = 1
					ORDER BY m.media ";
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	function consultaGaleria($idRegistro){
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT m.*
			FROM ludus_events a, ludus_media_detail m
			WHERE a.event_id = '$idRegistro' AND a.media_id = m.media_id ";//LIMIT 0,20
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	function consultaEvento($id){
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT *
					FROM ludus_events m
					WHERE m.event_id = '$id' ";
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
}
