<?php
Class Libros {
	function consultaLibro($id, $prof="" ){
		include_once($prof.'../config/database.php');
		include_once($prof.'../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$query_sql = "SELECT * FROM ludus_playbook WHERE playbook_detid = '$id' ORDER BY playbook_id";
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
}
