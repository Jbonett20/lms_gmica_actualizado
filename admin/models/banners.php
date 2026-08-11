<?php
class Banners
{
	function consultaCantidad()
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT *
			FROM ludus_banners"; //LIMIT 0,20
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectCantidad($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	/* para subir a produccion */
	/*
	Andres Vega
	19/08/2016
	Funcion para consultar el numero de registros de banners almacenados
	*/
	function consultaRegistro($idRegistro)
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT b.banner_id,t.banners_type,t.banner_type_id,b.banner_name,b.perfiles,b.ciclo,b.file_name,b.status_id,u.first_name,u.last_name,b.start_date,b.end_date,b.banner_url,b.charge_id,b.create_date,b.dealers_id,b.gender,b.repetir
			FROM ludus_users u, ludus_banners_type t, ludus_banners b
			WHERE t.banner_type_id = b.banner_type_id AND u.user_id = b.user_id
			AND b.banner_id = '$idRegistro'"; //LIMIT 0,20
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	} //fin metodo consultaRegistro
	/*
	Andres Vega
	18/08/2016
	funcion para insertar los datos de un registro sobre un banner
	*/
	function CrearBanner_old($tipoBanner, $bannerName, $fileName, $status, $startDate, $endDate, $url, $charge, $dealers, $gender)
	{
		@session_start();
		include_once('../config/database.php');
		include_once('../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$NOW_data = date("Y-m-d") . " " . (date("H")) . ":" . date("i:s");
		$DataBase_Log = new Database();
		$insertSQL_EE = "INSERT INTO ludus_banners
		(banner_type_id,banner_name,file_name,status_id,user_id,start_date,end_date,banner_url,charge_id,create_date,dealers_id,gender)
		VALUES ($tipoBanner,'$bannerName','$fileName',$status,$idQuien,'$startDate','$endDate','$url','$charge','$NOW_data','$dealers',$gender)";
		$resultado = $DataBase_Log->SQL_Insert($insertSQL_EE);
		unset($DataBase_Log);
		return $resultado;
	}

	/*
	Andres Vega
	18/08/2016
	funcion que actualiza un registro con la nueva informacion del banner
	*/
	function CrearBanner($tipoBanner, $bannerName, $fileName, $status, $startDate, $endDate, $url, $charge, $dealers, $gender, $repetir, $ciclo = null, $perfiles = null)
	{
		@session_start();
		include_once('../config/database.php');
		include_once('../config/config.php');
		$DataBase_Log = new Database();
	
		$idQuien = $_SESSION['idUsuario'];
		$NOW_data = date("Y-m-d H:i:s");
	
		// Verificamos si existe ya un banner de tipo 7
		if ($tipoBanner == 7) {
			$query = "SELECT COUNT(*) as count FROM ludus_banners WHERE banner_type_id = 7";
			$result = $DataBase_Log->SQL_SelectRows($query);
			
			// Si ya existe un banner de tipo 7, retornamos un mensaje o manejamos el error
			if ($result['count'] > 0) {
				return "Error: Ya existe un banner de tipo 7.";
			}
		}
	
		// Construcción de la consulta SQL
		$insertSQL_EE = "INSERT INTO ludus_banners 
		(banner_type_id, banner_name, file_name, status_id, user_id, start_date, end_date, banner_url, charge_id, create_date, dealers_id, gender, perfiles, ciclo, repetir) 
		VALUES (
			$tipoBanner, 
			'$bannerName', 
			'$fileName', 
			$status, 
			$idQuien, 
			'$startDate', 
			'$endDate', 
			'$url', 
			'$charge', 
			'$NOW_data', 
			'$dealers', 
			$gender, 
			" . ($perfiles !== null ? "'$perfiles'" : "NULL") . ", 
			" . ($ciclo !== null ? $ciclo : "NULL") . ", 
			" . ($repetir !== null ? $repetir : "NULL") . "
		)";
	
		$resultado = $DataBase_Log->SQL_Insert($insertSQL_EE);
		unset($DataBase_Log);
	
		return $resultado;
	}
	

	function ActualizarBanner($id, $tipoBanner, $bannerName, $fileName, $status, $startDate, $endDate, $url, $charge, $dealers, $gender, $repetir = null, $ciclo = null, $perfiles = null)
	{
		@session_start();
		include_once('../config/database.php');
		include_once('../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$NOW_data = date("Y-m-d H:i:s");
		$DataBase_Log = new Database();

		// Construcción de la consulta SQL
		$updateSQL_ER = "UPDATE ludus_banners
		SET banner_type_id = $tipoBanner, 
			banner_name = '$bannerName', 
			file_name = '$fileName',
			status_id = $status,
			user_id = $idQuien,
			start_date = '$startDate',
			end_date = '$endDate',
			banner_url = '$url',
			charge_id = '$charge',
			create_date = '$NOW_data', 
			dealers_id = '$dealers',
			gender = $gender,
			perfiles = " . ($perfiles !== null ? "'$perfiles'" : "NULL") . ", 
			ciclo = " . ($ciclo !== null ? $ciclo : "NULL") . ", 
			repetir = " . ($repetir !== null ? $repetir : "NULL") . "
		WHERE banner_id = $id";

		$resultado = $DataBase_Log->SQL_Update($updateSQL_ER);
		unset($DataBase_Log);
		return $resultado;
	}

	/*
	Andres Vega
	17/08/2016
	funcion para consultar los datos de la tabla de tipos de banners
	*/
	public function tipoBanner()
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT *
			FROM ludus_banners_type";
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Class);
		return $Rows_config;
	} //fin funcion tipoBanner
	/*
	funcion que trae los datos de los cargos de acuerdo a su estado
	@prof= 				Indica de donde debe realizar la navegacion en el proyecto para importar
	@status_id= 	Es el estado de los cargos que va a consultar
	*/
	function consultaAllDatosCargos($prof, $status_id)
	{
		if ($prof == "js") {
			include_once('../../config/database.php');
			include_once('../../config/config.php');
		} else {
			include_once('../config/database.php');
			include_once('../config/config.php');
		}
		if ($status_id != '') {
			$status = "c.status_id = '$status_id'";
		} else {
			$status = "c.status_id > 0";
		}
		$query_sql = "SELECT c.charge_id, c.charge
						FROM ludus_charges c
						WHERE $status
						ORDER BY c.charge";
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Class);
		return $Rows_config;
	} //fin consultaAllDatosCargos
	/*
	Andres Vega
	19/08/2016
	Funcion que trae los datos del registro seleccionado para ser editados
	*/
	/*
	Cristian
	Semana del 24 de septiembre
	Se agrega $sWhere,$sOrder,$sLimit,$prof= ""
	*/
	public function consultaDatosBanners($sWhere, $sOrder, $sLimit, $prof = "")
	{
		include_once($prof . '../config/database.php');
		include_once($prof . '../config/config.php');
		$query_sql = "SELECT b.banner_id,t.banners_type,b.banner_name,b.file_name,b.status_id,u.first_name,u.last_name,b.start_date,b.end_date,b.banner_url,b.charge_id,b.create_date,b.dealers_id,b.gender,
			(SELECT count(bu.banner_user_id) FROM ludus_banners_users bu WHERE bu.banner_id = b.banner_id ) AS clicks
			FROM ludus_users u, ludus_banners_type t, ludus_banners b
			WHERE t.banner_type_id = b.banner_type_id AND u.user_id = b.user_id";
		if ($sWhere != '') {
			$query_sql .= " AND (t.banners_type LIKE '%$sWhere%' OR b.banner_name LIKE '%$sWhere%' OR b.file_name LIKE '%$sWhere%' OR b.status_id LIKE '%$sWhere%' OR u.first_name LIKE '%$sWhere%' OR u.last_name LIKE '%$sWhere%' OR b.start_date LIKE '%$sWhere%' OR b.end_date LIKE '%$sWhere%' OR b.banner_url LIKE '%$sWhere%' OR b.create_date LIKE '%$sWhere%'  )";
		}
		$query_sql .= $sOrder;
		$query_sql .= ' ' . $sLimit;
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	/*
	Cristian
	Semana del 24 de septiembre
	Se crea una consulta igual a consultaDatosBanners pero a esta no se le pone la variable $query_sql
	*/
	public function consultaCantidadFull($sWhere, $sOrder, $sLimit, $prof = "")
	{
		include_once($prof . '../config/database.php');
		include_once($prof . '../config/config.php');
		$query_sql = "SELECT b.banner_id,t.banners_type,b.banner_name,b.file_name,b.status_id,u.first_name,u.last_name,b.start_date,b.end_date,b.banner_url,b.charge_id,b.create_date,b.dealers_id,b.gender,
			(SELECT count(bu.banner_user_id) FROM ludus_banners_users bu WHERE bu.banner_id = b.banner_id ) AS clicks
			FROM ludus_users u, ludus_banners_type t, ludus_banners b
			WHERE t.banner_type_id = b.banner_type_id AND u.user_id = b.user_id";
		if ($sWhere != '') {
			$query_sql .= " AND (t.banners_type LIKE '%$sWhere%' OR b.banner_name LIKE '%$sWhere%' OR b.file_name LIKE '%$sWhere%' OR b.status_id LIKE '%$sWhere%' OR u.first_name LIKE '%$sWhere%' OR u.last_name LIKE '%$sWhere%' OR b.start_date LIKE '%$sWhere%' OR b.end_date LIKE '%$sWhere%' OR b.banner_url LIKE '%$sWhere%' OR b.create_date LIKE '%$sWhere%'  )";
		}
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	} //fin funcion consultaDatosRegistro
	/*
	Andres Vega
	24/08/2016
	funcion para consultar los concesionarios activos
	*/
	public function consultaConcesionarios()
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT * FROM ludus_dealers";
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones); // Destruimos la variable para liberar memoria
		return $Rows_config;
	} //fin consultaConcesionarios
	/*
	Andres Vega
	24/08/2016
	Funcion que trae los banners superiores
	*/
	public function consultaTop($dealer)
	{
		@session_start();
		include_once('../config/database.php');
		include_once('../config/config.php');
		$idQuien = $_SESSION['idUsuario']; //dealer_id
		$genero = "0";
		if (isset($_SESSION['gender'])) {
			$genero = $_SESSION['gender'];
		}
		$NOW_data = date("Y-m-d");
		$cargos = $this->consultaCargos($idQuien);
		$query1 = "SELECT *
		FROM ludus_banners
		WHERE status_id = 1 AND start_date <= '$NOW_data' AND end_date >= '$NOW_data'
			AND banner_type_id = 1
			AND ( gender = $genero OR gender = 0 )
			AND (dealers_id = ''
				OR charge_id = '')";
		$query_sql = $query1 . " UNION "; //Genera la union de las tablas
		$query_sql .= "SELECT b.*
		FROM ludus_banners b
		WHERE status_id = 1 AND start_date <= '$NOW_data' AND end_date >= '$NOW_data'
			AND banner_type_id = 1
			AND ( gender = $genero OR gender = 0 )
			AND FIND_IN_SET('$dealer',dealers_id)";
		if (count($cargos) > 0) {
			$query_sql .= " AND ( FIND_IN_SET('{$cargos[0]['charge_id']}',b.charge_id)";
			if (count($cargos) > 1) {
				for ($i = 1; $i < count($cargos); $i++) {
					$query_sql .= " OR FIND_IN_SET('{$cargos[$i]['charge_id']}',b.charge_id)";
				}
			}
			$query_sql .= " )";
		}
		$query_sql .= " ORDER BY RAND() LIMIT 0,10";
		//echo($query_sql);
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	} //fin funcion consultaTop
	/*
	Andres Vega
	24/08/2016
	Funcion que trae los banners del calendario
	*/
	public function consultaCal($dealer)
	{
		@session_start();
		include_once('../config/database.php');
		include_once('../config/config.php');
		$idQuien = $_SESSION['idUsuario']; //dealer_id
		$genero = "0";
		if (isset($_SESSION['gender'])) {
			$genero = $_SESSION['gender'];
		}
		$NOW_data = date("Y-m-d");
		$cargos = $this->consultaCargos($idQuien);
		$query1 = "SELECT *
		FROM ludus_banners
		WHERE status_id = 1 AND start_date <= '$NOW_data' AND end_date >= '$NOW_data'
			AND banner_type_id = 2
			AND ( gender = $genero OR gender = 0 )
			AND ( dealers_id = ''
			OR charge_id = '' )  ";
		$query_sql = $query1 . "UNION "; //Genera la union de las tablas
		$query_sql .= "SELECT b.*
		FROM ludus_banners b
		WHERE status_id = 1 AND start_date <= '$NOW_data' AND end_date >= '$NOW_data'
			AND banner_type_id = 2
			AND ( gender = $genero OR gender = 0 )
			AND FIND_IN_SET('$dealer',dealers_id)";
		if (count($cargos) > 0) {
			$query_sql .= " AND ( FIND_IN_SET('{$cargos[0]['charge_id']}',b.charge_id)";
			if (count($cargos) > 1) {
				for ($i = 1; $i < count($cargos); $i++) {
					$query_sql .= " OR FIND_IN_SET('{$cargos[$i]['charge_id']}',b.charge_id)";
				}
			}
			$query_sql .= " )";
		}
		$query_sql .= " ORDER BY RAND() LIMIT 0,1";
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	} //fin funcion consultaTop
	/*
	Andres Vega
	24/08/2016
	Funcion que trae los banners bajo la historia
	*/
	public function consultaHis($dealer)
	{
		@session_start();
		include_once('../config/database.php');
		include_once('../config/config.php');
		$idQuien = $_SESSION['idUsuario']; //dealer_id
		$genero = "0";
		if (isset($_SESSION['gender'])) {
			$genero = $_SESSION['gender'];
		}
		$NOW_data = date("Y-m-d");
		$cargos = $this->consultaCargos($idQuien);
		$query1 = "SELECT *
		FROM ludus_banners
		WHERE status_id = 1 AND start_date <= '$NOW_data' AND end_date >= '$NOW_data'
			AND banner_type_id = 3
			AND ( gender = $genero OR gender = 0 )
			AND ( dealers_id = ''
			OR charge_id = '' ) ";
		$query_sql = $query1 . " UNION "; //Genera la union de las tablas
		$query_sql .= "SELECT b.*
		FROM ludus_banners b
		WHERE status_id = 1 AND start_date <= '$NOW_data' AND end_date >= '$NOW_data'
			AND banner_type_id = 3
			AND ( gender = $genero OR gender = 0 )
			AND FIND_IN_SET('$dealer',dealers_id)";
		if (count($cargos) > 0) {
			$query_sql .= " AND ( FIND_IN_SET('{$cargos[0]['charge_id']}',b.charge_id)";
			if (count($cargos) > 1) {
				for ($i = 1; $i < count($cargos); $i++) {
					$query_sql .= " OR FIND_IN_SET('{$cargos[$i]['charge_id']}',b.charge_id)";
				}
			}
			$query_sql .= " )";
		}
		$query_sql .= " ORDER BY RAND() LIMIT 0,3";
		//echo($query_sql);
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	} //fin funcion consultaHis
	/*
	Andres Vega
	24/08/2016
	Funcion que trae los banners Modales
	*/
	public function consultaMod($dealer)
	{
		@session_start();
		include_once('../config/database.php');
		include_once('../config/config.php');
		$idQuien = $_SESSION['idUsuario']; //dealer_id
		$genero = "0";
		if (isset($_SESSION['gender'])) {
			$genero = $_SESSION['gender'];
		}
		$NOW_data = date("Y-m-d");
		$cargos = $this->consultaCargos($idQuien);
		$query_sql = "SELECT *
		FROM ludus_banners b
		WHERE b.status_id = 1 AND b.start_date <= '$NOW_data' AND b.end_date >= '$NOW_data'
			AND ( b.banner_type_id = 4 OR b.banner_type_id = 5 )
			AND ( b.gender = $genero OR b.gender = 0 )
			AND ( FIND_IN_SET('$dealer',b.dealers_id) OR b.dealers_id = '' )";
		if (count($cargos) > 0) {
			$query_sql .= " AND ( FIND_IN_SET('{$cargos[0]['charge_id']}',b.charge_id)";
			if (count($cargos) > 1) {
				for ($i = 1; $i < count($cargos); $i++) {
					$query_sql .= " OR FIND_IN_SET('{$cargos[$i]['charge_id']}',b.charge_id)";
				}
			}
			$query_sql .= " OR b.charge_id = '' ) ";
		}
		$query_sql .= " ORDER BY RAND() LIMIT 0,1";
		//echo($query_sql);
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	} 
	
	//fin funcion consultaMod

// funcion banner de actualizacion de datos 
	public function consultaDatos() {
		@session_start();
		include_once('../config/database.php');
		include_once('../config/config.php');
		
		$idQuien = $_SESSION['idUsuario'];
		$perfiles = $this->roles($idQuien);
		
		if (is_array($perfiles) && !empty($perfiles)) {
			$rolesid = array_column($perfiles, 'rol_id');
			$rolesid_str = implode(',', $rolesid);
		} else {
			$rolesid_str = '';
		}
		
		$NOW_data = date("Y-m-d");
		if (!empty($rolesid_str)) {
			$find_in_set_conditions = [];
			foreach ($rolesid as $role) {
				$find_in_set_conditions[] = "FIND_IN_SET('$role', b.perfiles) > 0";
			}
			$find_in_set_query = implode(' OR ', $find_in_set_conditions);
			
			$query_sql = "SELECT *
			FROM ludus_banners b
			WHERE b.status_id = 1
			AND b.banner_type_id = 7
			AND ($find_in_set_query)
			AND NOT EXISTS (
				SELECT 1
				FROM ludus_banners_users_datos d
				WHERE d.bannerid = b.banner_id
					AND d.usuarioid = $idQuien
					AND d.check = 1
			)";
		} else {
			$query_sql = "SELECT * FROM ludus_banners b WHERE 0"; 
		}
		
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectRows($query_sql);
		unset($DataBase_Acciones);
		
		if (!empty($Rows_config) && is_array($Rows_config)) {
			if (isset($Rows_config['banner_id'])) {
				$Rows_config = [$Rows_config];
			}
	
			foreach ($Rows_config as &$banner) {
				$startDate = new DateTime($banner['start_date']);
				$endDate = new DateTime($banner['end_date']);
				$now = new DateTime(); 
		

			  if ($now >= $startDate && $now <= $endDate) {
				      $banner['pintar'] = 1; 
			      } elseif ($banner['repetir'] == 1) {
						if (!empty($banner['ciclo']) && $banner['ciclo'] > 0) {
							$shouldPaint = false;
						
							// Verificar si se debe pintar en los próximos meses
							for ($i = 0; $i <= $banner['ciclo']; $i++) {
								$futureStartDate = clone $startDate;	  
								$futureStartDate->modify("+{$i} month");
					            $futureEndDate = clone $endDate;
								$futureEndDate->modify("+{$i} month");
								if ($now >= $futureStartDate && $now <= $futureEndDate) {
									$shouldPaint = true;
									break;
								}
							}
							$banner['pintar'] = $shouldPaint ? 1 : 0;
						} else {
							$banner['pintar'] = 1; 
						}
					
				} else {
					$banner['pintar'] = 0; 
				}
				//validacion de roles para direccionar a la url correspondiente comentado por si acaso se debe utilizar 
					/*if (in_array(1, $rolesid) || in_array(2, $rolesid) || in_array(9, $rolesid)) {
					$banner['banner_url'] = 'usuarios.php';
				} elseif (in_array(7, $rolesid) || in_array(6, $rolesid)) {
					$banner['banner_url'] = 'ed_usuarios.php?back=ver_perfil&opcn=editar&id=' . $idQuien.'&banner=' . $banner['banner_id'];
				} else {
					$banner['banner_url'] = '#';
				}*/

				if (in_array(1, $rolesid) || in_array(2, $rolesid) || in_array(9, $rolesid) || in_array(7, $rolesid) || in_array(6, $rolesid)) {
					$banner['banner_url'] = 'ed_usuarios.php?back=ver_perfil&opcn=editar&id=' . $idQuien.'&banner=' . $banner['banner_id'];
				} 
			}
			return $Rows_config;
		}
	}
	//fin funcion actualizar datos 
	private function roles($id)
	{
		@session_start();
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT rol_id FROM `ludus_roles_users` where user_id = $id AND status_id = 1";
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}

	private function consultaCargos($id)
	{
		@session_start();
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT c.charge_id FROM ludus_charges_users c WHERE user_id = $id AND status_id = 1";
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	} //fin funcion consultaCargos
	/*
	Andres Vega
	23/11/2016
	Funcion que crea un registro en la tabla [ ludus_banners_users ] con el id del usuario y el banner al que genero el click
	@banner_id: Es el parametro que indica el id que se va a almacenar
	*/
	public function guardarClick($banner_id)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$user_id = $_SESSION['idUsuario'];
		$NOW_data = date("Y-m-d") . " " . (date("H")) . ":" . date("i:s");
		$DataBase_Acciones = new Database();
		$query_sql = "INSERT INTO ludus_banners_users (user_id,banner_id,date_creation) VALUES ($user_id,$banner_id,'$NOW_data')";
		//echo($query_sql);
		$Rows_config = $DataBase_Acciones->SQL_Insert($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	} //fin funcion guardarClick

}//fin clase Banners
