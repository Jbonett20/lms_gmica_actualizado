<?php
class Libraries
{

	// consultar todos los archivos sin excepcion
	function consultaLibraries()
	{
		include_once('../config/init_db.php');
		DB::$encoding = 'utf8'; // defaults to latin1 if omitted
		@session_start();
		$dealer_id = $_SESSION['dealer_id'];
		$cargo = $this->consulta_cargos_usuarios();
		$cargo_id = $cargo[0]['charge_id'];

		if (isset($_SESSION['max_rol']) && $_SESSION['max_rol'] > 5) {
			$query_sql = "SELECT l.*, u.image as imguser, u.first_name, u.last_name, s.segment_library
				FROM ludus_libraries l, ludus_users u, ludus_library_segment s
				WHERE l.user_id = u.user_id
                and s.library_segment_id = l.segment_id
                ORDER BY l.date_creation DESC";
		} else {

			$query_sql = "SELECT  distinct l.library_id, l.*, u.image as imguser, u.first_name, u.last_name
				FROM ludus_libraries l, ludus_users u, ludus_library_dealer ld, ludus_library_charge lc
				WHERE l.user_id = u.user_id
				and ld.library_id = l.library_id
				and ld.dealer_id = $dealer_id
                and lc.library_id = l.º
                and lc.charge_id = $cargo_id
				ORDER BY l.date_creation DESC;";
		}
		$Rows_config = DB::query($query_sql);

		return $Rows_config;
	}

	function CrearLike($library_id)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		if (isset($_SESSION['idUsuario'])) {
			$idQuien = $_SESSION['idUsuario'];
			$NOW_data 	= date("Y-m-d") . " " . (date("H")) . ":" . date("i:s");
			$DataBase_Log = new Database();
			$insertSQL_ER = "INSERT INTO ludus_library_likes (user_id,date_edition,library_id) VALUES ('$idQuien','$NOW_data','$library_id')";
			$resultado_IN = $DataBase_Log->SQL_Insert($insertSQL_ER);
			if ($resultado_IN > 0) {
				$updateSQL_ER = "UPDATE ludus_libraries
							SET likes = likes+1
							WHERE library_id = '$library_id'";
				$resultado = $DataBase_Log->SQL_Update($updateSQL_ER);
				$updateSQL_ER = "SELECT * FROM ludus_library_likes where library_id = '$library_id'";
				$resultado = $DataBase_Log->SQL_SelectMultipleRows($updateSQL_ER);
				unset($DataBase_Log);
				return count($resultado);
			}
		} else {
			return 'sin_session'; // simular un error en la peticion php
		} //END if
	}

	function crearView($library_id)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		if (isset($_SESSION['idUsuario'])) {
			$idQuien = $_SESSION['idUsuario'];
			$NOW_data 	= date("Y-m-d") . " " . (date("H")) . ":" . date("i:s");
			$DataBase_Log = new Database();
			$insertSQL_ER = "INSERT INTO ludus_library_views
								(
								library_id,
								user_id,
								date_edition,
								play,
								finish)
								VALUES
								(
								$library_id,
								$idQuien,
								'$NOW_data',
								0,
								0
								);";
			$resultado_IN = $DataBase_Log->SQL_Insert($insertSQL_ER);

			$vistos = 0;
			if ($resultado_IN > 0) {
				$updateSQL_ER = "SELECT * FROM ludus_library_views where library_id = '$library_id'";
				$vistos = $DataBase_Log->SQL_SelectMultipleRows($updateSQL_ER);
				$vistos = count($vistos);

				$updateSQL_ER = "UPDATE ludus_libraries
							SET views = $vistos
							WHERE library_id = '$library_id'";
				$resultado = $DataBase_Log->SQL_Update($updateSQL_ER);

				unset($DataBase_Log);
				return $vistos;
			}
		} else {
			return 'sin_session'; // simular un error en la peticion php
		} //END if
	}

	public function consultar_segment($segment)
	{
		include_once('../../config/init_db.php');
		$query = "SELECT * FROM ludus_libraries where status_id = 1 and segment_id = $segment limit 16";
		$Rows = DB::query($query);
		return $Rows;
	}

	public function getLibrary($specialty_id)
	{
		@session_start();
		$idQuien = $_SESSION['idUsuario'];
		$user_id = $_SESSION['idUsuario'];
		$dealer_id = $_SESSION['dealer_id'];
		include_once('../config/init_db.php');
		DB::$encoding = 'utf8';

		$query_anterior = "SELECT DISTINCT ll.* FROM ludus_libraries ll
				  WHERE ll.status_id = 1
				   AND ll.specialty_id = $specialty_id ";

		$datosUser = DB::queryFirstRow("SELECT
											GROUP_CONCAT(DISTINCT lru.rol_id) AS roles,
											GROUP_CONCAT(DISTINCT lcu.charge_id) AS chargue,
											lu.pais as paisid
										FROM
											ludus_users lu
										INNER JOIN ludus_roles_users lru ON
											lu.user_id = lru.user_id
										INNER JOIN ludus_charges_users lcu ON
											lu.user_id = lcu.user_id
										WHERE
											lu.user_id = $user_id;");

		$chargues = ($datosUser['chargue']);
		$roles = ($datosUser['roles']);
		$paisid = ($datosUser['paisid']);


		$query = ("SELECT DISTINCT 
												ll.*,
												CASE 
													WHEN ll.file LIKE '%youtube.com%' THEN 'video'
													WHEN ll.file LIKE '%.mp4' THEN 'video'
													ELSE 'archivo'
												END AS tipoarchivo
											FROM
												ludus_libraries ll 
												INNER JOIN ludus_specialties ls ON ls.specialty_id=ll.specialty_id
												INNER JOIN ludus_library_charge llc ON llc.library_id =ll.library_id
												INNER JOIN ludus_library_dealer lld ON lld.library_id = ll.library_id
												INNER JOIN ludus_library_rol llr ON llr.library_id= ll.library_id
												INNER JOIN ludus_roles_users lru ON lru.rol_id=llr.rol_id
												INNER JOIN ludus_library_region lrg ON lrg.library_id = ll.library_id
												
											WHERE
												ll.specialty_id = $specialty_id
												AND lru.user_id = $user_id
												AND llr.rol_id  IN($roles)
												AND llc.charge_id IN($chargues)
												AND lld.dealer_id = $dealer_id
												AND lrg.pais_id =$paisid
												GROUP BY ll.library_id
												ORDER BY ll.orden ASC;
												");


		/*  print_r($query);
die(); */
		$Rows = DB::query($query);
		return $Rows;
	}



	function consultar_biblioteca()
	{
		include_once('../../config/init_db.php');
		$query = "SELECT * FROM ludus_libraries where status_id = 1;";
		$Rows = DB::query($query);
		return $Rows;
	}

	function buscar($txtbuscar)
	{
		include_once('../config/init_db.php');
		$query = "SELECT *,
													CASE 
													WHEN file LIKE '%youtube.com%' THEN 'video'
													WHEN file LIKE '%.mp4' THEN 'video'
													ELSE 'archivo'
												END AS tipoarchivo
		
		 FROM ludus_libraries WHERE name like '%$txtbuscar%';";
		$respuesta  = DB::query($query);
		return $respuesta;
	}

	public function mostrar_botones()
	{
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';
		$resultado = DB::query("SELECT specialty_id, specialty, status_id FROM ludus_specialties WHERE status_id = 1");

		return $resultado;
	}
}
