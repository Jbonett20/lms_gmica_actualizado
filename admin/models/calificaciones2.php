<?php
Class Calificaciones {
	//si	
	function consultaDatos($schedule_id){
		$ruta = '../../../';
		include_once($ruta.'../config/database.php');
		// include_once('../config/config.php');
		$query_sql = "SELECT i.date_send, u.user_id, u.identification, u.first_name, u.last_name, i.invitation_id, i.status_id, h.headquarter, u.email
						FROM ludus_invitation i, ludus_users u, ludus_headquarters h
						WHERE i.schedule_id = '$schedule_id' AND i.user_id = u.user_id AND u.status_id = 1 AND u.headquarter_id = h.headquarter_id
						ORDER BY h.headquarter, u.first_name, u.last_name ";
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		for($i=0;$i<count($Rows_config);$i++) {
			$usr = $Rows_config[$i]['user_id'];
			$inv = $Rows_config[$i]['invitation_id'];
			$query_CalifAnt = "SELECT ru.score, ru.approval, li.status_id
							FROM ludus_modules_results_usr ru, ludus_invitation li
							WHERE ru.user_id = '$usr' AND ru.invitation_id = li.invitation_id AND 
							li.schedule_id = '$schedule_id' AND li.user_id = '$usr' AND li.invitation_id = '$inv' ";
			$Rows_Historico = $DataBase_Acciones->SQL_SelectMultipleRows($query_CalifAnt);
			$Rows_config[$i]['Califica_Historico'] = $Rows_Historico;
			$query_Charges = "SELECT c.charge
							FROM ludus_charges_users u, ludus_charges c
							WHERE u.user_id = '$usr' AND u.charge_id = c.charge_id";
			$Rows_Cargos = $DataBase_Acciones->SQL_SelectMultipleRows($query_Charges);
			$Rows_config[$i]['Cargos'] = $Rows_Cargos;
		}
		unset($DataBase_Acciones);
		return $Rows_config;
	}

	//si
	function consultaSesion($schedule_id){
		$ruta = '../../../';
		include_once($ruta.'../config/database.php');
		// include_once('../config/config.php');
		// $idQuien = $_SESSION['idUsuario'];
		$query_sql = "SELECT s.schedule_id, s.start_date, s.end_date, c.course, l.living, l.address, c.course_id, c.code, i.city, u.first_name, u.last_name, c.newcode, c.type
						FROM ludus_schedule s, ludus_courses c, ludus_livings l, ludus_cities i, ludus_users u
						WHERE s.course_id = c.course_id AND s.schedule_id = '$schedule_id' AND s.living_id = l.living_id
						AND l.city_id = i.city_id AND s.teacher_id = u.user_id 
						ORDER BY c.course";
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	
	/*
	//si
	function consultaDatosUsuario($idUsuario){
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT u.*, headquarter
						FROM ludus_users u, ludus_headquarters c
						WHERE u.user_id = '$idUsuario' AND u.headquarter_id = c.headquarter_id";
		$DataBase_Class = new Database();
		$row_consulta = $DataBase_Class->SQL_SelectRows($query_sql);
		unset($DataBase_Class);
		return $row_consulta;
	}

	//si
	function consultaUsuariosIns($schedule_id){
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT u.first_name, u.last_name, u.user_id, u.identification, h.headquarter
				FROM ludus_dealer_schedule s, ludus_headquarters h, ludus_users u
				WHERE s.schedule_id = $schedule_id AND s.min_size>0 AND s.max_size>0
				AND s.dealer_id = h.dealer_id AND h.headquarter_id = u.headquarter_id AND u.status_id = 1
				ORDER BY h.headquarter, u.first_name";//LIMIT 0,20
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	// si
	function CalificaOJT($Schedule_idOJT,$userOJT_id,$ObservOJT,$CalifOJT,$course_idOJT){
		include_once('../config/database.php');
		include_once('../config/config.php');
		@session_start();
		$idQuien = $_SESSION['idUsuario'];
		$DataBase_Acciones = new Database();
		$module_id = 0;
		$query_ModulesCourse = "SELECT m.module_id
								FROM ludus_courses c, ludus_modules m
								WHERE c.course_id = '$course_idOJT' AND c.course_id = m.course_id ";
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_ModulesCourse);

		$Query_ins_Invitacion = "INSERT INTO ludus_invitation VALUES (NULL,$Schedule_idOJT,$userOJT_id,NOW(),NULL,2,NOW(),2,$idQuien)";
		$resultado_Inv = $DataBase_Acciones->SQL_Insert($Query_ins_Invitacion);
		if($resultado_Inv>0){
			foreach ($Rows_config as $iID => $Modules) {
				$module_id = $Modules['module_id'];
				$approval_Ojt = 'NO';
				if($CalifOJT>79){
					$approval_Ojt = 'SI';
				}
				$Query_ins_Nota = "INSERT INTO ludus_modules_results_usr VALUES (NULL,$CalifOJT,0,0,0,$userOJT_id,$module_id,'$approval_Ojt','',NOW(),1,$idQuien,$resultado_Inv)";
				$resultado_nota = $DataBase_Acciones->SQL_Insert($Query_ins_Nota);
				if($resultado_nota>0){
					$Query_insertHojaRuta = "INSERT INTO ludus_waybills (module_result_usr_id,user_id,teacher_id,date_creation,score,status_id) VALUES ('$resultado_nota','$userOJT_id','$idQuien',NOW(),0,1)";
					$resultado_HR = $DataBase_Acciones->SQL_Insert($Query_insertHojaRuta);
					$Query_ins_Obs = "INSERT INTO ludus_modules_results_usr_notes VALUES ($resultado_nota,$ObservOJT,$idQuien,NOW())";
					$resultado = $DataBase_Acciones->SQL_Insert($Query_ins_Obs);
				}
			}
		}
		unset($DataBase_Acciones);
		return $resultado_Inv;
	}*/
}
