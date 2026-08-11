<?php
class Cargos
{
	function consultaDatossedes($sWhere, $sOrder, $sLimit)
	{
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		@session_start();
		$query_sql = "SELECT c.*, s.first_name as nom_edita, s.last_name as ape_edita, z.course,  d.first_name as first_prof, d.last_name as last_prof, l.living, z.newcode, m.duration_time, m.module
			FROM ludus_schedule c, ludus_users s, ludus_status e, ludus_courses z, ludus_users d, ludus_livings l, ludus_modules m
			WHERE c.editor = s.user_id AND c.status_id = e.status_id
			-- AND c.course_id = z.course_id
			AND c.teacher_id = d.user_id AND l.living_id = c.living_id AND z.course_id = m.course_id AND m.module_id=c.module_id ";
		//Aplica los filtros
		if (isset($_SESSION['course_id_search_prfl']) && ($_SESSION['course_id_search_prfl'] != "0")) {
			$course_id_search = $_SESSION['course_id_search_prfl'];
			$query_sql .= " AND z.course_id = '$course_id_search' ";
		}
		if (isset($_SESSION['teacher_id_search_prfl']) && ($_SESSION['teacher_id_search_prfl'] != "0")) {
			$teacher_id_search = $_SESSION['teacher_id_search_prfl'];
			$query_sql .= " AND d.user_id = '$teacher_id_search' ";
		}
		if (isset($_SESSION['status_id_search_prfl']) && ($_SESSION['status_id_search_prfl'] != "0")) {
			$status_id_search = $_SESSION['status_id_search_prfl'];
			$query_sql .= " AND c.status_id = '$status_id_search' ";
		}
		if (isset($_SESSION['living_id_search_prfl']) && ($_SESSION['living_id_search_prfl'] != "0")) {
			$living_id_search = $_SESSION['living_id_search_prfl'];
			$query_sql .= " AND l.living_id = '$living_id_search' ";
		}
		if (isset($_SESSION['start_date_search_prfl']) && ($_SESSION['start_date_search_prfl'] != "0")) {
			$start_date_search = $_SESSION['start_date_search_prfl'];
			$query_sql .= " AND c.start_date >=  '$start_date_search' ";
		}
		if (isset($_SESSION['end_date_search_prfl']) && ($_SESSION['end_date_search_prfl'] != "0")) {
			$end_date_search = $_SESSION['end_date_search_prfl'];
			$query_sql .= " AND c.start_date <=  '$end_date_search' ";
		}
		//Aplica los filtros
		if ($sWhere != '') {
			$query_sql .= " AND (c.schedule_id LIKE '%$sWhere%' or c.start_date LIKE '%$sWhere%' OR c.end_date LIKE '%$sWhere%' OR c.date_creation LIKE '%$sWhere%' OR c.date_edition LIKE '%$sWhere%' OR s.first_name LIKE '%$sWhere%' OR s.last_name LIKE '%$sWhere%' OR z.course LIKE '%$sWhere%' OR z.newcode LIKE '%$sWhere%' OR c.max_inscription_date LIKE '%$sWhere%'  OR c.min_size LIKE '%$sWhere%' OR c.max_size LIKE '%$sWhere%' OR c.waiting_size LIKE '%$sWhere%' OR z.course LIKE '%$sWhere%' OR d.first_name LIKE '%$sWhere%' OR d.last_name LIKE '%$sWhere%' OR l.living LIKE '%$sWhere%' ) ";
		}
		$query_sql .= $sOrder;
		$query_sql .= ' ' . $sLimit;
		$DataBase_Acciones = new Database();
		//echo $query_sql;
		//die();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	public static function DatosCompletosProgramacion($idRegistro)
	{
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';
		$query_sql = "SELECT c.*, s.first_name as nom_edita, s.last_name as ape_edita, z.course, z.type,
							d.first_name as first_prof, d.last_name as last_prof, l.living, l.address, s.email, d.email as email_prof, z.newcode,
							m.module, m.newcode as codemod
					FROM ludus_schedule c, ludus_users s, ludus_status e, ludus_courses z, ludus_users d, ludus_livings l, ludus_modules m
					WHERE c.editor = s.user_id
					AND c.status_id = e.status_id
					AND c.course_id = z.course_id
					AND m.module_id=c.module_id
					AND c.teacher_id = d.user_id
					AND l.living_id = c.living_id
					AND c.schedule_id = '$idRegistro' ";

		$Rows_config = DB::queryFirstRow($query_sql);
		return $Rows_config;
	}
	function DatosCompletosInvolucrados_Jefes($idRegistro)
	{
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$query_sql = "SELECT DISTINCT u.email
					FROM ludus_dealer_schedule s, ludus_headquarters h, ludus_users u, ludus_roles_users r
					WHERE s.schedule_id = '$idRegistro' AND s.max_size > 0 AND s.dealer_id = h.dealer_id AND h.headquarter_id = u.headquarter_id AND
					u.user_id = r.user_id AND r.rol_id = 4 ";
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		$emails = "";
		for ($i = 0; $i < count($Rows_config); $i++) {
			$var_User = $Rows_config[$i]['email'];
			$emails .= $var_User . ",";
		}
		unset($DataBase_Acciones);
		return $emails;
	}
	function DatosCompletosInvolucrados($idRegistro)
	{
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$query_sql = "SELECT DISTINCT u.email,CONCAT( u.first_name,' ',u.last_name ) as nombre
					FROM ludus_invitation i, ludus_users u
					WHERE i.schedule_id = '$idRegistro' AND i.user_id = u.user_id";
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	function consultaCantidadFull($sWhere, $sOrder, $sLimit)
	{
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		@session_start();
		$query_sql = "SELECT c.*, s.first_name as nom_edita, s.last_name as ape_edita, z.course,  d.first_name as first_prof, d.last_name as last_prof, l.living, z.newcode
			FROM ludus_schedule c, ludus_users s, ludus_status e, ludus_courses z, ludus_users d, ludus_livings l
			WHERE c.editor = s.user_id AND c.status_id = e.status_id AND c.course_id = z.course_id AND c.teacher_id = d.user_id AND l.living_id = c.living_id ";
		//Aplica los filtros
		if (isset($_SESSION['course_id_search_prfl']) && ($_SESSION['course_id_search_prfl'] != "0")) {
			$course_id_search = $_SESSION['course_id_search_prfl'];
			$query_sql .= " AND z.course_id = '$course_id_search' ";
		}
		if (isset($_SESSION['teacher_id_search_prfl']) && ($_SESSION['teacher_id_search_prfl'] != "0")) {
			$teacher_id_search = $_SESSION['teacher_id_search_prfl'];
			$query_sql .= " AND d.user_id = '$teacher_id_search' ";
		}
		if (isset($_SESSION['status_id_search_prfl']) && ($_SESSION['status_id_search_prfl'] != "0")) {
			$status_id_search = $_SESSION['status_id_search_prfl'];
			$query_sql .= " AND c.status_id = '$status_id_search' ";
		}
		if (isset($_SESSION['living_id_search_prfl']) && ($_SESSION['living_id_search_prfl'] != "0")) {
			$living_id_search = $_SESSION['living_id_search_prfl'];
			$query_sql .= " AND l.living_id = '$living_id_search' ";
		}
		if (isset($_SESSION['start_date_search_prfl']) && ($_SESSION['start_date_search_prfl'] != "0")) {
			$start_date_search = $_SESSION['start_date_search_prfl'];
			$query_sql .= " AND c.start_date >=  '$start_date_search' ";
		}
		if (isset($_SESSION['end_date_search_prfl']) && ($_SESSION['end_date_search_prfl'] != "0")) {
			$end_date_search = $_SESSION['end_date_search_prfl'];
			$query_sql .= " AND c.start_date <=  '$end_date_search' ";
		}
		//Aplica los filtros
		if ($sWhere != '') {
			$query_sql .= " AND (c.start_date LIKE '%$sWhere%' OR c.end_date LIKE '%$sWhere%' OR c.date_creation LIKE '%$sWhere%' OR c.date_edition LIKE '%$sWhere%' OR s.first_name LIKE '%$sWhere%' OR s.last_name LIKE '%$sWhere%' OR z.course LIKE '%$sWhere%' OR z.newcode LIKE '%$sWhere%' OR c.max_inscription_date LIKE '%$sWhere%'  OR c.min_size LIKE '%$sWhere%' OR c.max_size LIKE '%$sWhere%' OR c.waiting_size LIKE '%$sWhere%' OR z.course LIKE '%$sWhere%' OR d.first_name LIKE '%$sWhere%' OR d.last_name LIKE '%$sWhere%' OR l.living LIKE '%$sWhere%' ) ";
		}
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectCantidad($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	function consultaCantidad()
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
		@session_start();
		$query_sql = "SELECT c.*, s.first_name as nom_edita, s.last_name as ape_edita, z.course,  d.first_name as first_prof, d.last_name as last_prof, l.living, z.newcode
			FROM ludus_schedule c, ludus_users s, ludus_status e, ludus_courses z, ludus_users d, ludus_livings l
			WHERE c.editor = s.user_id AND c.status_id = e.status_id AND c.course_id = z.course_id AND c.teacher_id = d.user_id AND l.living_id = c.living_id "; //LIMIT 0,20
		//Aplica los filtros
		if (isset($_SESSION['course_id_search_prfl']) && ($_SESSION['course_id_search_prfl'] != "0")) {
			$course_id_search = $_SESSION['course_id_search_prfl'];
			$query_sql .= " AND z.course_id = '$course_id_search' ";
		}
		if (isset($_SESSION['teacher_id_search_prfl']) && ($_SESSION['teacher_id_search_prfl'] != "0")) {
			$teacher_id_search = $_SESSION['teacher_id_search_prfl'];
			$query_sql .= " AND d.user_id = '$teacher_id_search' ";
		}
		if (isset($_SESSION['status_id_search_prfl']) && ($_SESSION['status_id_search_prfl'] != "0")) {
			$status_id_search = $_SESSION['status_id_search_prfl'];
			$query_sql .= " AND c.status_id = '$status_id_search' ";
		}
		if (isset($_SESSION['living_id_search_prfl']) && ($_SESSION['living_id_search_prfl'] != "0")) {
			$living_id_search = $_SESSION['living_id_search_prfl'];
			$query_sql .= " AND l.living_id = '$living_id_search' ";
		}
		if (isset($_SESSION['start_date_search_prfl']) && ($_SESSION['start_date_search_prfl'] != "0")) {
			$start_date_search = $_SESSION['start_date_search_prfl'];
			$query_sql .= " AND c.start_date >=  '$start_date_search' ";
		}
		if (isset($_SESSION['end_date_search_prfl']) && ($_SESSION['end_date_search_prfl'] != "0")) {
			$end_date_search = $_SESSION['end_date_search_prfl'];
			$query_sql .= " AND c.start_date <=  '$end_date_search' ";
		}
		//Aplica los filtros
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectCantidad($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	function BorraSchedule_ind($schedule_id, $dealer_id, $dataSeleccionados)
	{
		include_once('../../config/database.php');
		include('../../config/config.php');
		$resultado = 0;
		if ($dataSeleccionados == "0,") {
			$dataSeleccionados = "0,0";
		}
		$DataBase_Log = new Database();
		$updateSQL_ER = "DELETE FROM ludus_dealer_schedule WHERE schedule_id = '$schedule_id' AND dealer_id NOT IN ($dataSeleccionados) )";
		$resultado_br = $DataBase_Log->SQL_Update($updateSQL_ER);
		return $resultado;
		unset($DataBase_Log);
	}
	/* function insertScheduleAnterior($start_date_day, $start_date_time, $end_date_day, $end_date_time, $max_inscription_date, $living_id, $min_size, $max_size, $waiting_size, $course_id, $teacher_id, $module_id, $teacher_id_aux, $link)
	{
		@session_start();
		include_once('../../config/database.php');
		include('../../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$review_date_day = (strtotime($end_date_day . "+ 7 days"));
		$review_date_day =  date("Y-m-d", $review_date_day) . " 00:00:01";

		$DataBase_Log = new Database();

		$insertSQL_EE = "INSERT INTO ludus_schedule (status_id,creator,editor,date_creation,date_edition,start_date,end_date,max_inscription_date, review_date,living_id,min_size,max_size,waiting_size,course_id,teacher_id, module_id, finalizado, link_aula_virtual) VALUES ('1','$idQuien','$idQuien','$NOW_data','$NOW_data','$start_date_day $start_date_time', '$end_date_day $end_date_time','$max_inscription_date','$review_date_day','$living_id','$min_size','$max_size','$waiting_size','$course_id','$teacher_id', '$module_id', 0 , '$link')";
		// echo($insertSQL_EE);
		$schedule_id = $DataBase_Log->SQL_Insert($insertSQL_EE);
		foreach ($teacher_id_aux as $key => $teacher_id_av) {
			$query_aux = "INSERT INTO ludus_teachers_aux
								(teacher_id,
								schedule_id
								)
								VALUES
								(
								$teacher_id_av,
								$schedule_id);";
			$DataBase_Log->SQL_Update($query_aux);
		}
		unset($DataBase_Log);
		return $schedule_id;
	} */
	function insertSchedule($start_date_day, $start_date_time, $end_date_day, $end_date_time, $max_inscription_date, $living_id, $min_size, $max_size, $waiting_size, $course_id, $teacher_id, $module_id, $teacher_id_aux, $link)
	{
		@session_start();
		include_once('../../config/database.php');
		include('../../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$review_date_day = (strtotime($end_date_day . "+ 7 days"));
		$review_date_day =  date("Y-m-d", $review_date_day) . " 00:00:01";

		$DataBase_Log = new Database();
		$checkSQL = "SELECT schedule_id FROM ludus_schedule WHERE start_date = '$start_date_day $start_date_time'";
		$existingCourse = $DataBase_Log->SQL_SelectRows($checkSQL);

		if ($existingCourse) {
			echo json_encode(array("error" => false, "resultado" => "EXISTE_PROGRAMACION"));
			exit;
		}
		$insertSQL_EE = "INSERT INTO ludus_schedule (status_id,creator,editor,date_creation,date_edition,start_date,end_date,max_inscription_date, review_date,living_id,min_size,max_size,waiting_size,course_id,teacher_id, module_id, finalizado, link_aula_virtual) VALUES ('1','$idQuien','$idQuien','$NOW_data','$NOW_data','$start_date_day $start_date_time', '$end_date_day $end_date_time','$max_inscription_date','$review_date_day','$living_id','$min_size','$max_size','$waiting_size','$course_id','$teacher_id', '$module_id', 0 , '$link')";
		$schedule_id = $DataBase_Log->SQL_Insert($insertSQL_EE);
		foreach ($teacher_id_aux as $key => $teacher_id_av) {
			$query_aux = "INSERT INTO ludus_teachers_aux
								(teacher_id,
								schedule_id
								)
								VALUES
								(
								$teacher_id_av,
								$schedule_id);";
			$DataBase_Log->SQL_Update($query_aux);
		}
		unset($DataBase_Log);
		return $schedule_id;
	}
	function Crear_InvDealer($dealer_id, $schedule_id, $min_size, $max_size, $headquarterId)
	{
		@session_start();
		include_once('../../config/database.php');
		include('../../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		DB::$encoding = 'utf8';
		$DataBase_Log = new Database();
		$resultado = 0;
		/*$insertSQL_EE = "INSERT INTO erum_logacceso (idquien,tipo,descripcion,fecha) VALUES ('$idQuien','2','Ha creado la configuración cargos: $nombre en el listado: $listado','$NOW_data')";
		$resultado_in = $DataBase_Log->SQL_Insert($insertSQL_EE);*/
		/*if($max_size<=0){
			$deleteSQL_EE = "DELETE FROM ludus_dealer_schedule WHERE dealer_id = '$dealer_id' AND schedule_id = '$schedule_id'";
			$resultado = $DataBase_Log->SQL_Update($deleteSQL_EE);
			//echo($deleteSQL_EE.'<br>');
		}*/
		//$query = "SELECT * FROM ludus_dealer_schedule WHERE dealer_id = $dealer_id AND schedule_id = $schedule_id AND status_id = 1";
		//echo($query);
		//	$resultSet = $DataBase_Log->SQL_SelectRows($query);

		//	if (!isset($resultSet['dealer_id'])) {
		$insertSQL_EE = "INSERT INTO ludus_dealer_schedule (dealer_id,
															schedule_id,
															min_size,
															max_size,
															total_size,
															headquarter_id,
															inscriptions,
															creator,
															editor,
															status_id)
				VALUES ($dealer_id,
				$schedule_id,
				$min_size,
				$max_size,
				0,
				$headquarterId,
				0,
				$idQuien,
				$idQuien,
				1
				)";
		//echo($insertSQL_EE.'<br>');
		$resultado = $DataBase_Log->SQL_Insert($insertSQL_EE);
		//	}
		unset($DataBase_Log);
		return $resultado;
	}
	function Editar_InvDealer($dealer_id, $schedule_id, $min_size, $max_size, $headquarterid)
	{
		@session_start();
		include_once('../../config/database.php');
		include('../../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$DataBase_Log = new Database();
		/*if($max_size<=0){
			$deleteSQL_EE = "DELETE FROM ludus_dealer_schedule WHERE dealer_id = '$dealer_id' AND schedule_id = '$schedule_id'";
			$resultado = $DataBase_Log->SQL_Update($deleteSQL_EE);
			//echo($deleteSQL_EE.'<br>');
		}*/
		$updateSQL_ER_anterior = "UPDATE ludus_dealer_schedule SET min_size='$min_size',max_size='$max_size',date_edition='$NOW_data',editor='$idQuien' WHERE dealer_id = '$dealer_id' AND schedule_id = '$schedule_id' ";
		$updateSQL_ER = " UPDATE
									ludus_dealer_schedule
								SET
									min_size = '$min_size',
									MAX_SIZE = '$max_size',
									date_edition = '$NOW_data',
									editor = '$idQuien'
								WHERE
									dealer_id = '$dealer_id' 
									AND schedule_id = '$schedule_id'
								    AND headquarter_id = '$headquarterid'";

		$resultado = $DataBase_Log->SQL_Update($updateSQL_ER);
		//echo($updateSQL_ER.'<br>');
		unset($DataBase_Log);
		return $resultado;
	}
	function Actualizarcargos($id, $status_id, $start_date_day, $start_date_time, $end_date_day, $end_date_time, $max_inscription_date, $living_id, $min_size, $max_size, $waiting_size, $course_id, $teacher_id, $module_id, $link)
	{
		@session_start();
		include_once('../../config/database.php');
		include('../../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$review_date_day = (strtotime($end_date_day . "+ 7 days"));
		$review_date_day =  date("Y-m-d", $review_date_day) . " 00:00:01";

		$DataBase_Log = new Database();
		$updateSQL_ER = "UPDATE ludus_schedule SET start_date = '$start_date_day $start_date_time', status_id = '$status_id', editor = '$idQuien', date_edition = '$NOW_data', end_date = '$end_date_day $end_date_time', max_inscription_date = '$max_inscription_date', review_date = '$review_date_day', living_id = '$living_id', min_size = '$min_size', max_size = '$max_size', waiting_size = '$waiting_size', course_id = '$course_id', teacher_id = '$teacher_id', module_id = $module_id, link_aula_virtual = '$link' WHERE schedule_id = '$id'";

		$resultado = $DataBase_Log->SQL_Update($updateSQL_ER);
		return $resultado;
	}

	function ActualizarIntructoresAux($p)
	{
		include_once('../../config/database.php');
		include('../../config/config.php');

		$DataBase_Log = new Database();

		$query_del = "DELETE from ludus_teachers_aux where schedule_id = {$p['idElemento']}";
		$resultado = $DataBase_Log->SQL_Update($query_del);

		if (isset($p['teacher_id_aux']) && !empty($p['teacher_id_aux'])) {
			foreach ($p['teacher_id_aux'] as $key => $teacher_id_av) {
				$query_aux = "INSERT INTO ludus_teachers_aux
										(teacher_id,
										schedule_id
										)
										VALUES
										(
										$teacher_id_av,
										{$p['idElemento']});";
				$resultado = $DataBase_Log->SQL_Update($query_aux);
			}
		}
		return $resultado;
	}

	function consultaRegistro($idRegistro)
	{

		if (file_exists('../config/database.php')) {
			include_once('../config/database.php');
			include_once('../config/config.php');
		} else {
			include_once('../../config/database.php');
			include_once('../../config/config.php');
		}

		$query_sql = "SELECT ls.*,  c.type
						FROM
							ludus_schedule ls
						INNER JOIN ludus_courses c ON
							ls.course_id = c.course_id
						WHERE
							ls.schedule_id = '$idRegistro'"; //LIMIT 0,20
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	function consultaCupos($prof, $living_id)
	{
		if ($prof == "js") {
			include_once('../../config/database.php');
			include_once('../../config/config.php');
		} else {
			include_once('../config/database.php');
			include_once('../config/config.php');
		}
		$query_sql = "SELECT l.vacant, l.city_id
			FROM ludus_livings l
			WHERE l.living_id = '$living_id' "; //LIMIT 0,20
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	function consultaCursos($prof)
{
    if ($prof == "js") {
        include_once('../../config/database.php');
        include_once('../../config/config.php');
    } else {
        include_once('../config/database.php');
        include_once('../config/config.php');
    }

    $query_sql = "SELECT 
							c.course_id, 
							c.course, 
							c.newcode 
						FROM 
							ludus_courses c
						INNER JOIN 
							ludus_modules mo ON c.course_id = mo.course_id
						LEFT JOIN 
							(SELECT module_id, SUM(porcentaje) AS total_porcentaje 
							FROM ludus_modules_activities 
							GROUP BY module_id) ma ON mo.module_id = ma.module_id
						WHERE 
							c.status_id = 1 
							AND (
								(c.type = 'MFR' AND ma.total_porcentaje = 100) 
								OR 
								(c.type <> 'MFR' AND (ma.total_porcentaje = 100 OR ma.total_porcentaje IS NULL)) 
							)
						ORDER BY 
							c.course_id DESC";

    $DataBase_Class = new Database();
    $Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
    unset($DataBase_Class);
    return $Rows_config;
}

	function consultaCursosProgramados($prof)
	{
		if ($prof == "js") {
			include_once('../../config/database.php');
			include_once('../../config/config.php');
		} else {
			include_once('../config/database.php');
			include_once('../config/config.php');
		}
		$query_sql = "SELECT
    c.course_id,
    c.course,
    c.newcode,
    ls.schedule_id,
    ls.module_id
    
FROM
    ludus_courses c
    INNER JOIN ludus_schedule ls
    ON c.course_id=ls.schedule_id
WHERE
    c.status_id = 1
ORDER BY
    c.course_id
DESC";
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Class);
		return $Rows_config;
	}
	/* se consultas los schedules asociodoa a la parogramacion */
	public static	function consultaDealerSchedule($heladcuarterid, $schedule_id)
	{
		include_once('../../config/init_db.php');

		$query_sql = "SELECT * FROM `ludus_dealer_schedule` 
										WHERE headquarter_id = $heladcuarterid 
										AND schedule_id = $schedule_id ";
		$Rows_config  = DB::queryFirstRow($query_sql);

		return $Rows_config;
	}


	function consultaProfesores($prof)
	{
		if ($prof == "js") {
			include_once('../../config/database.php');
			include_once('../../config/config.php');
		} else {
			include_once('../config/database.php');
			include_once('../config/config.php');
		}
		$query_sql = "SELECT c.user_id, c.first_name, c.last_name
						FROM ludus_users c, ludus_roles_users u
						WHERE c.status_id = 1 AND c.user_id = u.user_id AND u.status_id = 1 AND u.rol_id = 7
						ORDER BY c.first_name";
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Class);
		return $Rows_config;
	}




	function consultaProfesoresAux($schedule_id)
	{
		include_once('../config/database.php');
		include_once('../config/config.php');

		$query_sql = "SELECT * FROM ludus_teachers_aux ta
						inner join ludus_users u
							on ta.teacher_id = u.user_id
						where ta.schedule_id = $schedule_id";
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Class);
		return $Rows_config;
	}
	function consultaSalones($prof)
	{
		if ($prof == "js") {
			include_once('../../config/database.php');
			include_once('../../config/config.php');
		} else {
			include_once('../config/database.php');
			include_once('../config/config.php');
		}
		$query_sql = "SELECT c.living_id, c.living, c.city_id, c.address
						FROM ludus_livings c
						WHERE c.status_id = 1
						ORDER BY c.living";
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Class);
		return $Rows_config;
	}


	function consultaDisponibles_lugar_anterior($prof, $living_id, $course_id, $city_id, $Schedule_id_sel, $module_id)
	{
		if ($prof == "js") {
			include_once('../../config/database.php');
			include_once('../../config/config.php');
		} else {
			include_once('../config/database.php');
			include_once('../config/config.php');
		}
		$query_sql = "SELECT c.newcode, c.type, c.course, d.dealer, d.dealer_id, a.area,h.headquarter_id,GROUP_CONCAT(DISTINCT h.headquarter_id) headquarter_id,COUNT(DISTINCT u.user_id) as cant_usr
					FROM ludus_charges_courses cc, ludus_charges_users cu, ludus_users u, ludus_courses c, ludus_headquarters h, ludus_dealers d, ludus_areas a,ludus_roles_users lru
					WHERE cc.course_id = c.course_id AND cc.charge_id = cu.charge_id AND cu.user_id = u.user_id AND u.headquarter_id = h.headquarter_id  AND lru.user_id = u.user_id AND lru.rol_id = 6 AND h.dealer_id = d.dealer_id AND cc.course_id = '$course_id'
					AND cu.user_id NOT IN (SELECT mr.user_id FROM ludus_modules_results_usr mr, ludus_modules m, ludus_courses c WHERE mr.score > 80 AND mr.module_id = m.module_id AND m.course_id = c.course_id AND c.status_id = 1 AND c.course_id = '$course_id' AND mr.module_id = '$module_id')
					AND h.area_id = '$city_id' AND h.area_id = a.area_id AND u.status_id = 1 AND cc.status_id = 1 AND c.status_id = 1
					GROUP BY c.newcode, c.type, c.course, a.area, d.dealer, d.dealer_id
					ORDER BY cant_usr DESC";
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);

		$query_usuarios = "SELECT distinct d.dealer_id, u.user_id, u.first_name, u.last_name, u.identification, d.dealer, h.headquarter, u.identification,h.headquarter_id
					FROM ludus_charges_courses cc, ludus_charges_users cu, ludus_users u, ludus_courses c, ludus_headquarters h, ludus_dealers d, ludus_roles_users lru
					WHERE cc.course_id = c.course_id AND cc.charge_id = cu.charge_id AND cu.user_id = u.user_id AND u.headquarter_id = h.headquarter_id AND lru.user_id = u.user_id AND lru.rol_id = 6 AND h.dealer_id = d.dealer_id AND cc.course_id = '$course_id'
					AND cu.user_id NOT IN (SELECT mr.user_id FROM ludus_modules_results_usr mr, ludus_modules m, ludus_courses c WHERE mr.score > 80 AND mr.module_id = m.module_id AND m.course_id = c.course_id AND c.status_id = 1 AND c.course_id = '$course_id' AND mr.module_id = '$module_id')
					AND h.area_id = '$city_id' AND u.status_id = 1 AND cc.status_id = 1 AND c.status_id = 1
					ORDER BY d.dealer, h.headquarter";
		$Rows_usuarios = $DataBase_Class->SQL_SelectMultipleRows($query_usuarios);

		$query_YaProg = "SELECT dealer_id, min_size, max_size, headquarter_id FROM ludus_dealer_schedule WHERE schedule_id = $Schedule_id_sel";

		$Rows_programaciones = $DataBase_Class->SQL_SelectMultipleRows($query_YaProg);

		for ($i = 0; $i < count($Rows_config); $i++) {
			$var_User = $Rows_config[$i]['headquarter_id'];
			//Cargos del usuario
			// for ($y = 0; $y < count($Rows_usuarios); $y++) {
			// if ($var_User == $Rows_usuarios[$y]['headquarter_id']) {
			// 	$Rows_config[$i]['personas'][] = $Rows_usuarios[$y];
			// }
			$Rows_config[$i]['personas'] = $DataBase_Class->SQL_SelectMultipleRows("SELECT distinct d.dealer_id, u.user_id, u.first_name, u.last_name, u.identification, d.dealer, h.headquarter, u.identification,h.headquarter_id
				FROM ludus_charges_courses cc, ludus_charges_users cu, ludus_users u, ludus_courses c, ludus_headquarters h, ludus_dealers d, ludus_roles_users lru
				WHERE cc.course_id = c.course_id AND cc.charge_id = cu.charge_id AND cu.user_id = u.user_id AND u.headquarter_id = h.headquarter_id AND lru.user_id = u.user_id AND lru.rol_id = 6 AND h.dealer_id = d.dealer_id AND cc.course_id = '$course_id'
				AND cu.user_id NOT IN (SELECT mr.user_id FROM ludus_modules_results_usr mr, ludus_modules m, ludus_courses c WHERE mr.score > 80 AND mr.module_id = m.module_id AND m.course_id = c.course_id AND c.status_id = 1 AND c.course_id = '$course_id' AND mr.module_id = '$module_id')
				AND h.area_id = '$city_id' AND u.headquarter_id IN ($var_User) AND u.status_id = 1 AND cc.status_id = 1 AND c.status_id = 1
				ORDER BY d.dealer, h.headquarter");
			// }
			//Cargos del usuario 
			//Programacion Anterior
			for ($y = 0; $y < count($Rows_programaciones); $y++) {
				if ($var_User == $Rows_programaciones[$y]['headquarter_id']) {
					$Rows_config[$i]['minsize_ya'] = $Rows_programaciones[$y]['min_size'];
					$Rows_config[$i]['maxsize_ya'] = $Rows_programaciones[$y]['max_size'];
				}
			}
			//Programacion Anterior

			/* foreach ($Rows_programaciones as $programacion) {
				$programacion_ids = explode(',', $programacion['headquarter_id']);
				foreach ($programacion_ids as $headquarter_id) {
					if (in_array($headquarter_id, $var_Users)) {
						$Rows_config[$i]['minsize_ya'] = $programacion['min_size'];
						$Rows_config[$i]['maxsize_ya'] = $programacion['max_size'];
						break;
					}
				}
			}
 */
		}
		unset($DataBase_Class);
		return $Rows_config;
	}


	function consultaDisponibles_lugar($prof, $living_id, $course_id, $city_id, $Schedule_id_sel, $module_id)
	{
		if ($prof == "js") {
			include_once('../../config/database.php');
			include_once('../../config/config.php');
		} else {
			include_once('../config/database.php');
			include_once('../config/config.php');
		}
		$query_sql = "SELECT c.newcode, c.type, c.course, d.dealer, d.dealer_id, a.area,h.headquarter_id,GROUP_CONCAT(DISTINCT h.headquarter_id) headquarter_id,COUNT(DISTINCT u.user_id) as cant_usr
					FROM ludus_charges_courses cc, ludus_charges_users cu, ludus_users u, ludus_courses c, ludus_headquarters h, ludus_dealers d, ludus_areas a,ludus_roles_users lru
					WHERE cc.course_id = c.course_id AND cc.charge_id = cu.charge_id AND cu.user_id = u.user_id AND u.headquarter_id = h.headquarter_id  AND lru.user_id = u.user_id AND lru.rol_id = 6 AND h.dealer_id = d.dealer_id AND cc.course_id = '$course_id'
					AND cu.user_id NOT IN (SELECT mr.user_id FROM ludus_modules_results_usr mr, ludus_modules m, ludus_courses c WHERE mr.score > 80 AND mr.module_id = m.module_id AND m.course_id = c.course_id AND c.status_id = 1 AND c.course_id = '$course_id' AND mr.module_id = '$module_id')
					AND h.area_id = '$city_id' AND h.area_id = a.area_id AND u.status_id = 1 AND cc.status_id = 1 AND c.status_id = 1
					GROUP BY c.newcode, c.type, c.course, a.area, d.dealer, d.dealer_id
					ORDER BY cant_usr DESC";

		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);

		$query_usuarios = "SELECT distinct d.dealer_id, u.user_id, u.first_name, u.last_name, u.identification, d.dealer, h.headquarter, u.identification,h.headquarter_id
					FROM ludus_charges_courses cc, ludus_charges_users cu, ludus_users u, ludus_courses c, ludus_headquarters h, ludus_dealers d, ludus_roles_users lru
					WHERE cc.course_id = c.course_id AND cc.charge_id = cu.charge_id AND cu.user_id = u.user_id AND u.headquarter_id = h.headquarter_id AND lru.user_id = u.user_id AND lru.rol_id = 6 AND h.dealer_id = d.dealer_id AND cc.course_id = '$course_id'
					AND cu.user_id NOT IN (SELECT mr.user_id FROM ludus_modules_results_usr mr, ludus_modules m, ludus_courses c WHERE mr.score > 80 AND mr.module_id = m.module_id AND m.course_id = c.course_id AND c.status_id = 1 AND c.course_id = '$course_id' AND mr.module_id = '$module_id')
					AND h.area_id = '$city_id' AND u.status_id = 1 AND cc.status_id = 1 AND c.status_id = 1
					ORDER BY d.dealer, h.headquarter";
		$Rows_usuarios = $DataBase_Class->SQL_SelectMultipleRows($query_usuarios);

		$query_YaProg = "SELECT dealer_id, min_size, max_size, headquarter_id FROM ludus_dealer_schedule WHERE schedule_id = $Schedule_id_sel";

		$Rows_programaciones = $DataBase_Class->SQL_SelectMultipleRows($query_YaProg);

		for ($i = 0; $i < count($Rows_config); $i++) {
			$var_User =  $Rows_config[$i]['headquarter_id'];


			// Cargos del usuario
			$Rows_config[$i]['personas'] = $DataBase_Class->SQL_SelectMultipleRows("SELECT distinct d.dealer_id, u.user_id, u.first_name, u.last_name, u.identification, d.dealer, h.headquarter, u.identification, h.headquarter_id
				FROM ludus_charges_courses cc, ludus_charges_users cu, ludus_users u, ludus_courses c, ludus_headquarters h, ludus_dealers d, ludus_roles_users lru
				WHERE cc.course_id = c.course_id AND cc.charge_id = cu.charge_id AND cu.user_id = u.user_id AND u.headquarter_id = h.headquarter_id AND lru.user_id = u.user_id AND lru.rol_id = 6 AND h.dealer_id = d.dealer_id AND cc.course_id = '$course_id'
				AND cu.user_id NOT IN (SELECT mr.user_id FROM ludus_modules_results_usr mr, ludus_modules m, ludus_courses c WHERE mr.score > 80 AND mr.module_id = m.module_id AND m.course_id = c.course_id AND c.status_id = 1 AND c.course_id = '$course_id' AND mr.module_id = '$module_id')
				AND h.area_id = '$city_id' AND u.headquarter_id IN($var_User) AND u.status_id = 1 AND cc.status_id = 1 AND c.status_id = 1
				ORDER BY d.dealer, h.headquarter");


			// Programacion Anterior
			/* $var_Users = explode(',',$var_User);  */
			$var_Users = explode(',', $Rows_config[$i]['headquarter_id']);
			foreach ($Rows_programaciones as $programacion) {
				if (in_array($programacion['headquarter_id'], $var_Users)) {
					$Rows_config[$i]['minsize_ya'] = $programacion['min_size'];
					$Rows_config[$i]['maxsize_ya'] = $programacion['max_size'];
					break;
				}
			}
		}

		unset($DataBase_Class);
		return $Rows_config;
	}






	function consultaDisponibles_nolugar($prof, $living_id, $course_id, $city_id, $Schedule_id_sel, $module_id)
	{
		if ($prof == "js") {
			include_once('../../config/database.php');
			include_once('../../config/config.php');
		} else {
			include_once('../config/database.php');
			include_once('../config/config.php');
		}
		$query_sql = "SELECT c.type, c.newcode, c.course, d.dealer, d.dealer_id,GROUP_CONCAT(DISTINCT h.headquarter_id) headquarter_id, COUNT(DISTINCT u.user_id) as cant_usr
					FROM ludus_charges_courses cc, ludus_charges_users cu, ludus_users u, ludus_courses c, ludus_headquarters h, ludus_dealers d, ludus_roles_users lru
					WHERE cc.course_id = c.course_id AND cc.charge_id = cu.charge_id AND cu.user_id = u.user_id AND u.headquarter_id = h.headquarter_id AND h.dealer_id = d.dealer_id AND lru.user_id = u.user_id AND lru.rol_id = 6 AND cc.course_id = '$course_id'
					AND cu.user_id NOT IN (SELECT mr.user_id FROM ludus_modules_results_usr mr, ludus_modules m, ludus_courses c WHERE mr.score > 80 AND mr.module_id = m.module_id AND m.course_id = c.course_id AND c.status_id = 1 AND c.course_id = '$course_id' AND mr.module_id = '$module_id')
					AND h.area_id <> '$city_id' AND u.status_id = 1 AND cc.status_id = 1 AND c.status_id = 1
					GROUP BY c.type, c.newcode, c.course, d.dealer, d.dealer_id
					ORDER BY dealer";
				
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);

		$query_ciud = "SELECT DISTINCT d.dealer_id,h.headquarter_id,a.area_id,UPPER(a.area) as area
					FROM ludus_charges_courses cc, ludus_charges_users cu, ludus_users u, ludus_courses c, ludus_headquarters h, ludus_dealers d, ludus_areas a
					WHERE cc.course_id = c.course_id AND cc.charge_id = cu.charge_id AND cu.user_id = u.user_id AND u.headquarter_id = h.headquarter_id AND h.dealer_id = d.dealer_id AND cc.course_id = '$course_id'
					AND cu.user_id NOT IN (SELECT mr.user_id FROM ludus_modules_results_usr mr, ludus_modules m, ludus_courses c WHERE mr.score > 80 AND mr.module_id = m.module_id AND m.course_id = c.course_id AND c.status_id = 1 AND c.course_id = '$course_id' AND mr.module_id = '$module_id')
					AND h.area_id <> '$city_id' AND h.area_id = a.area_id AND u.status_id = 1 AND cc.status_id = 1 AND c.status_id = 1
					ORDER BY d.dealer_id, a.area_id";
					
		$DataBase_Class = new Database();
		$Rows_ciudades = $DataBase_Class->SQL_SelectMultipleRows($query_ciud);

		$query_usuarios = "SELECT distinct d.dealer_id, u.user_id, u.first_name, u.last_name, u.identification, d.dealer, h.headquarter, u.identification, a.area,h.headquarter_id
					FROM ludus_charges_courses cc, ludus_charges_users cu, ludus_users u, ludus_courses c, ludus_headquarters h, ludus_dealers d, ludus_areas a, ludus_roles_users lru
					WHERE cc.course_id = c.course_id AND cc.charge_id = cu.charge_id AND cu.user_id = u.user_id AND u.headquarter_id = h.headquarter_id AND h.dealer_id = d.dealer_id AND lru.user_id = u.user_id AND lru.rol_id = 6 AND cc.course_id = '$course_id'
					AND cu.user_id NOT IN (SELECT mr.user_id FROM ludus_modules_results_usr mr, ludus_modules m, ludus_courses c WHERE mr.score > 80 AND mr.module_id = m.module_id AND m.course_id = c.course_id AND c.status_id = 1 AND c.course_id = '$course_id' AND mr.module_id = '$module_id')
					AND h.area_id <> '$city_id' AND h.area_id = a.area_id AND u.status_id = 1 AND cc.status_id = 1 AND c.status_id = 1
					ORDER BY d.dealer, h.headquarter";
					//	echo '<pre>';
					//print_r($query_usuarios);
					//die();
		$Rows_usuarios = $DataBase_Class->SQL_SelectMultipleRows($query_usuarios);


		$query_YaProg = "SELECT dealer_id, min_size, max_size, headquarter_id  FROM ludus_dealer_schedule WHERE schedule_id = $Schedule_id_sel";
		$Rows_programaciones = $DataBase_Class->SQL_SelectMultipleRows($query_YaProg);

		for ($i = 0; $i < count($Rows_config); $i++) {
			$var_User = $Rows_config[$i]['headquarter_id'];
			//Personas
			//   for ($y = 0; $y < count($Rows_usuarios); $y++) {
			//   	if ($var_User == $Rows_usuarios[$y]['headquarter_id']) {
			//   		$Rows_config[$i]['personas'][] = $Rows_usuarios[$y];
			//   	}
			//  }
			$Rows_config[$i]['personas'] = $DataBase_Class->SQL_SelectMultipleRows("SELECT distinct d.dealer_id, u.user_id, u.first_name, u.last_name, u.identification, d.dealer, h.headquarter, u.identification,h.headquarter_id
				FROM ludus_charges_courses cc, ludus_charges_users cu, ludus_users u, ludus_courses c, ludus_headquarters h, ludus_dealers d, ludus_roles_users lru
				WHERE cc.course_id = c.course_id AND cc.charge_id = cu.charge_id AND cu.user_id = u.user_id AND u.headquarter_id = h.headquarter_id AND lru.user_id = u.user_id AND lru.rol_id = 6 AND h.dealer_id = d.dealer_id AND cc.course_id = '$course_id'
				AND cu.user_id NOT IN (SELECT mr.user_id FROM ludus_modules_results_usr mr, ludus_modules m, ludus_courses c WHERE mr.score > 80 AND mr.module_id = m.module_id AND m.course_id = c.course_id AND c.status_id = 1 AND c.course_id = '$course_id' AND mr.module_id = '$module_id')
				AND h.area_id <> '$city_id' AND u.headquarter_id IN ($var_User) AND u.status_id = 1 AND cc.status_id = 1 AND c.status_id = 1
				ORDER BY d.dealer, h.headquarter");
			//Ciudades del dealer
			$headquarter_ids = explode(',', $var_User);
			for ($y = 0; $y < count($Rows_ciudades); $y++) {
				if (in_array($Rows_ciudades[$y]['headquarter_id'], $headquarter_ids)) {
					$Rows_config[$i]['ciudades'][] = $Rows_ciudades[$y]['area'];
				}
			}
			//Ciudades del dealer
			//Programacion Anterior
			/* for ($y = 0; $y < count($Rows_programaciones); $y++) {
				if ($var_User == $Rows_programaciones[$y]['headquarter_id']) {
					$Rows_config[$i]['minsize_ya'] = $Rows_programaciones[$y]['min_size'];
					$Rows_config[$i]['maxsize_ya'] = $Rows_programaciones[$y]['max_size'];
				}
			} */
			//Programacion Anterior

			$var_Users = explode(',', $var_User);
			foreach ($Rows_programaciones as $programacion) {
				if (in_array($programacion['headquarter_id'], $var_Users)) {
					$Rows_config[$i]['minsize_ya'] = $programacion['min_size'];
					$Rows_config[$i]['maxsize_ya'] = $programacion['max_size'];
					break;
				}
			}
		}
		//  echo '<pre>';
		//  print_r($Rows_config);
		//  die();
		unset($DataBase_Class);
		return $Rows_config;
	}
	function consultaCreada($prof, $Schedule_id_sel)
	{
		if ($prof == "js") {
			include_once('../../config/database.php');
			include_once('../../config/config.php');
		} else {
			include_once('../config/database.php');
			include_once('../config/config.php');
		}
		$query_sql = "SELECT * FROM ludus_dealer_schedule s WHERE s.schedule_id = $Schedule_id_sel ORDER BY dealer_id";
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Class);
		return $Rows_config;
	}
	function ConsultaNotificaciones($FechaConsulta)
	{
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$query_sql = "SELECT s.schedule_id, s.start_date, s.end_date, l.living, l.address, concat(t.first_name,' ',t.last_name) as profesor, concat(c.newcode,' : ',c.course) as curso, d.dealer,
			d.dealer_id, u.user_id, concat(u.first_name,' ',u.last_name) as coordinador, u.email
						FROM ludus_schedule s, ludus_livings l, ludus_users t, ludus_courses c, ludus_dealer_schedule ds, ludus_dealers d, ludus_roles_users ru, ludus_users u, ludus_headquarters h
						WHERE s.start_date BETWEEN '$FechaConsulta 00:00:00' AND '$FechaConsulta 23:59:59'
						AND s.status_id = 1
						AND s.living_id = l.living_id
						AND s.teacher_id = t.user_id
						AND s.course_id = c.course_id
						AND s.schedule_id = ds.schedule_id
						AND ds.min_size > 0 AND ds.max_size > 0 AND ds.inscriptions > 0 AND ds.status_id = 1
						AND ds.dealer_id = d.dealer_id
						AND ru.rol_id = 4 AND ru.user_id = u.user_id
						AND u.headquarter_id = h.headquarter_id
						AND h.dealer_id = d.dealer_id
						AND u.email IS NOT NULL";
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Class);
		return $Rows_config;
	}
	function ConsultaQuienesTienen($FechaConsulta)
	{
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$query_sql = "SELECT s.schedule_id, s.start_date, s.end_date, l.living, l.address, concat(t.first_name,' ',t.last_name) as profesor,
					concat(c.newcode,' : ',c.course) as curso, concat(u.first_name,' ',u.last_name) as alumno, u.email
					FROM ludus_schedule s, ludus_livings l, ludus_users t, ludus_courses c, ludus_users u, ludus_invitation i
					WHERE s.start_date BETWEEN '$FechaConsulta 00:00:00' AND '$FechaConsulta 23:59:59'
					AND s.status_id = 1
					AND s.living_id = l.living_id
					AND s.teacher_id = t.user_id
					AND s.course_id = c.course_id
					AND s.schedule_id = i.schedule_id
					AND i.user_id = u.user_id
					AND u.email IS NOT NULL AND u.email like '%@%' AND u.email like '%.%'";
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Class);
		return $Rows_config;
	}
	function consultaTodaProgramacion()
	{
		include_once('../config/init_db.php');
		@session_start();
		$query_sql = "SELECT c.*, s.first_name as nom_edita, s.last_name as ape_edita, z.course,  d.first_name as first_prof, d.last_name as last_prof, l.living, z.newcode, '' AS trayectorias, sp.specialty, m.duration_time
			FROM ludus_schedule c, ludus_users s, ludus_status e, ludus_courses z, ludus_users d, ludus_livings l, ludus_specialties sp, ludus_modules m
			WHERE c.editor = s.user_id AND c.status_id = e.status_id AND c.course_id = z.course_id AND c.teacher_id = d.user_id AND l.living_id = c.living_id AND z.specialty_id = sp.specialty_id AND z.course_id = m.course_id ";
		//Aplica los filtros
		if (isset($_SESSION['course_id_search_prfl']) && ($_SESSION['course_id_search_prfl'] != "0")) {
			$course_id_search = $_SESSION['course_id_search_prfl'];
			$query_sql .= " AND z.course_id = '$course_id_search' ";
		}
		if (isset($_SESSION['teacher_id_search_prfl']) && ($_SESSION['teacher_id_search_prfl'] != "0")) {
			$teacher_id_search = $_SESSION['teacher_id_search_prfl'];
			$query_sql .= " AND d.user_id = '$teacher_id_search' ";
		}
		if (isset($_SESSION['status_id_search_prfl']) && ($_SESSION['status_id_search_prfl'] != "0")) {
			$status_id_search = $_SESSION['status_id_search_prfl'];
			$query_sql .= " AND c.status_id = '$status_id_search' ";
		}
		if (isset($_SESSION['living_id_search_prfl']) && ($_SESSION['living_id_search_prfl'] != "0")) {
			$living_id_search = $_SESSION['living_id_search_prfl'];
			$query_sql .= " AND l.living_id = '$living_id_search' ";
		}
		if (isset($_SESSION['start_date_search_prfl']) && ($_SESSION['start_date_search_prfl'] != "0")) {
			$start_date_search = $_SESSION['start_date_search_prfl'];
			$query_sql .= " AND c.start_date >=  '$start_date_search' ";
		}
		if (isset($_SESSION['end_date_search_prfl']) && ($_SESSION['end_date_search_prfl'] != "0")) {
			$end_date_search = $_SESSION['end_date_search_prfl'];
			$query_sql .= " AND c.start_date <=  '$end_date_search' ";
		}
		//Aplica los filtros
		$query_sql .= " ORDER BY c.start_date ASC";
		$Rows_config = DB::query($query_sql);

		$cursos = DB::query('SELECT cc.course_id, c.charge FROM ludus_charges_courses cc, ludus_charges c WHERE cc.charge_id = c.charge_id');

		$cuenta_r = count($Rows_config);
		for ($i = 0; $i < $cuenta_r; $i++) {
			foreach ($cursos as $key => $c) {
				if ($Rows_config[$i]['course_id'] == $c['course_id']) {
					$Rows_config[$i]['trayectorias'] .= " - " . $c['charge'];
				}
			}
		}

		return $Rows_config;
	}
	//==============================================================================
	//Consulta los datos del schedule
	//==============================================================================
	function consultaAsignacion($schedule_id, $prof = "")
	{
		include_once($prof . '../config/database.php');
		include_once($prof . '../config/config.php');
		DB::$encoding = 'utf8';
		$idQuien = $_SESSION['idUsuario'];
		$query_sql = "SELECT s.schedule_id, s.start_date, s.end_date, c.course, s.module_id, l.living, l.address, s.status_id, d.area, s.max_size, s.inscriptions, s.max_inscription_date, c.newcode, c.type, s.image_ics
						FROM ludus_schedule s, ludus_courses c, ludus_livings l, ludus_areas d
						WHERE s.course_id = c.course_id AND s.living_id = l.living_id AND s.schedule_id = '$schedule_id' AND l.city_id = d.area_id ";
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	//==============================================================================
	//guarda el nombre del archivo en el schedule
	//==============================================================================
	function guardarICS($schedule, $archivo, $prof = "")
	{
		include_once($prof . '../config/database.php');
		include_once($prof . '../config/config.php');
		$query = "UPDATE ludus_schedule SET image_ics = '$archivo' WHERE schedule_id = $schedule";
		//echo( $query );
		$DataBase_Log = new Database();
		$resultado = $DataBase_Log->SQL_Update($query);
		return $resultado;
	}
	//==============================================================================
	//Consulta el nombre del salon seleccinado
	//==============================================================================
	function consultaSalon($living_id, $prof = "")
	{
		include_once($prof . '../config/database.php');
		include_once($prof . '../config/config.php');
		$query_sql = "SELECT l.*
						FROM ludus_livings l
						WHERE l.living_id = $living_id ";
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	//==============================================================================
	//Consulta el nombre del salon seleccinado
	//==============================================================================
	public static function consultaInstructos($user_id, $prof = "")
	{
		include_once($prof . '../config/init_db.php');
		$query_sql = "SELECT u.user_id, u.email, u.first_name, u.last_name, u.identification
						FROM ludus_users u
						WHERE u.user_id = $user_id ";
		$Rows_config = DB::queryFirstRow($query_sql);
		return $Rows_config;
	}

	public function getModulesCourse($schedule_id, $prof = "")
	{
		include_once($prof . '../config/init_db.php');
		$query_sql = "SELECT mo.module_id, mo.module from ludus_modules mo
						INNER JOIN ludus_courses co
							on mo.course_id = co.course_id
						INNER JOIN ludus_schedule sch
							on co.course_id = sch.course_id
							and sch.schedule_id = $schedule_id";
		$Rows_config = DB::query($query_sql);
		return $Rows_config;
	}

	public function getModules($course_id)
	{
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';

		$query_sql = "SELECT 
                    module_id, 
                    module, 
                    type
                  FROM 
                    ludus_modules
                  WHERE 
                    course_id = %i";

		$Rows_config = DB::query($query_sql, $course_id);

		return $Rows_config;
	}

	public function getModulesActivities($module_id, $schedule_id)
	{
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';

		// $query_sql_anterior = "SELECT acsc.activity_schedule_id, acsc.schedule_id, moac.module_id, moac.activity_id, moac.activity, acsc.desde, acsc.hasta
		// 					FROM ludus_modules_activities moac
		// 					LEFT JOIN ludus_activities_schedule acsc
		// 						ON moac.activity_id = acsc.activity_id
		// 							and  acsc.schedule_id = $schedule_id
		// 					where moac.module_id = $module_id
		// 					order by orden asc";
		$query_sql = "SELECT
		acsc.activity_schedule_id,
		acsc.schedule_id,
		moac.module_id,
		moac.activity_id,
		moac.activity,
		acsc.desde,
		acsc.hasta,
		lm.type,
		CASE 
        WHEN acsc.desde IS NOT NULL 
             -- AND acsc.desde <> '' 
             -- AND acsc.desde > '0000-00-00' 
             AND acsc.desde > '1970-01-01' 
        THEN 1 
        ELSE 0 
    END AS is_checked
		
	FROM
		ludus_modules_activities moac
	LEFT JOIN ludus_activities_schedule acsc ON
		moac.activity_id = acsc.activity_id AND acsc.schedule_id =$schedule_id
	LEFT JOIN ludus_modules lm ON
		moac.module_id = lm.module_id
	WHERE
		moac.module_id =$module_id
	ORDER BY
		orden ASC";



		// $query_sql = "SELECT
		// 								las.activity_schedule_id,
		// 								lma.module_id,
		// 								lma.activity_id,
		// 								lma.activity,
		// 								las.schedule_id,
		// 								las.desde,
		// 								las.hasta
		// 							FROM
		// 								ludus_modules_activities lma
		// 							INNER JOIN ludus_modules lm ON
		// 								lm.module_id = lma.module_id
		// 							INNER JOIN ludus_schedule ls ON
		// 								ls.module_id = lm.module_id
		// 							LEFT JOIN ludus_activities_schedule las ON
		// 								las.schedule_id = ls.schedule_id
		// 							WHERE
		// 								lm.module_id = $module_id
		// 								AND ls.schedule_id = $schedule_id
		// 							GROUP BY las.schedule_id, las.activity_id, las.activity_schedule_id";
		$Rows_config = DB::query($query_sql);
		// var_dump($Rows_config); die();
		foreach ($Rows_config as $key => $value) {
			if (is_null($value['desde'])) {
				$Rows_config[$key]['desde'] = '';
			}

			if (is_null($value['hasta'])) {
				$Rows_config[$key]['hasta'] = '';
			}

			if (is_null($value['activity_schedule_id'])) {
				$Rows_config[$key]['activity_schedule_id'] = '';
			}


			if (is_null($value['schedule_id'])) {
				$Rows_config[$key]['schedule_id'] = '';
			}

			if (is_null($value['desde'])) {
				$Rows_config[$key]['desde'] = '';
			} else {
				$Rows_config[$key]['desde'] = substr($value['desde'], 0, -9);
			}

			if (is_null($value['hasta'])) {
				$Rows_config[$key]['hasta'] = '';
			} else {
				$Rows_config[$key]['hasta'] = substr($value['hasta'], 0, -9);
			}
		}

		return $Rows_config;
	}

	public function programar_actividades_old($p)
	{
		include_once('../../config/init_db.php');
		DB::$error_handler = false;
		DB::$throw_exception_on_error = true;

		try {
			@session_start();
			$json = array();
			$date_edition 	= date("Y-m-d") . " " . date("H") . ":" . date("i:s");
			$editor = $_SESSION['idUsuario'];
			DB::$encoding = 'utf8';
			$json['msj'] = 'No se realizó ningún cambio';
			$json['error'] = true;

			if (!empty($p)) {
				foreach ($p as $key => $value) {
					if (!empty($p[$key]["hasta"])) {
						$fecha_hasta = explode(" ", $p[$key]["hasta"]);
						if (count($fecha_hasta) == 1) { // Solo contiene la fecha, sin hora
							$p[$key]["hasta"] .= " 23:00:00";
						}
					} else {
						$p[$key]["hasta"] = date("Y-m-d") . " 23:00:00"; // Si está vacío, asignar fecha actual con hora
					}
					if (empty($p[$key]["activity_schedule_id"])) {
						DB::query("INSERT INTO ludus_activities_schedule
											(
											activity_id,
											schedule_id,
											desde,
											hasta,
											editor,
											date_edition
											)
											VALUES
											(
											'{$p[$key]["activity_id"]}',
											'{$p[$key]["schedule_id"]}',
											 '{$p[$key]["desde"]}',
                                             '{$p[$key]["hasta"]}',
											$editor,
											'$date_edition'
											)");
						$json['msj'] = 'Actividad creada';
					} else {
						$update = "UPDATE ludus_activities_schedule
												SET
												desde = '{$p[$key]["desde"]}',
                                                hasta = '{$p[$key]["hasta"]}',
												editor 					= $editor,
												date_edition 			= '$date_edition'
												WHERE activity_schedule_id = '{$p[$key]["activity_schedule_id"]}'";

						DB::query($update);

						$json['msj'] = 'Actividad actualizada';
					}
				}
				$json['error'] = false;
			}
		} catch (MeekroDBException $e) {
			$json['msj'] = 'No se realizó ningún cambio';
			$json['error'] = true;
		}
		DB::$error_handler = 'meekrodb_error_handler';
		DB::$throw_exception_on_error = false;
		return $json;
	}

	public function programar_actividades($p)
	{
		include_once('../../config/init_db.php');
		DB::$error_handler = false;
		DB::$throw_exception_on_error = true;

		try {
			@session_start();
			$json = array();
			$date_edition 	= date("Y-m-d") . " " . date("H") . ":" . date("i:s");
			$editor = $_SESSION['idUsuario'];
			DB::$encoding = 'utf8';
			$json['msj'] = 'No se realizó ningún cambio';
			$json['error'] = true;

			if (!empty($p)) {
				foreach ($p as $key => $value) {
					if (!empty($p[$key]["hasta"] && $p[$key]["hasta"] != '0000-00-00')) {
						$fecha_hasta = explode(" ", $p[$key]["hasta"]);
						if (count($fecha_hasta) == 1) {
							$p[$key]["hasta"] .= " 23:59:59";
						}
					} else {
						$p[$key]["hasta"] = '0000-00-00 00:00:00';
						$p[$key]["desde"] = '0000-00-00 00:00:00';
					}
					//else {
					// 	$p[$key]["hasta"] = date("Y-m-d") . " 23:00:00"; // Si está vacío, asignar fecha actual con hora
					// }
					if (!empty($p[$key]["desde"])  && $p[$key]["desde"] != '0000-00-00 00:00:00') {
						if (empty($p[$key]["activity_schedule_id"])) {
							DB::query("INSERT INTO ludus_activities_schedule
											(
											activity_id,
											schedule_id,
											desde,
											hasta,
											editor,
											date_edition
											)
											VALUES
											(
											'{$p[$key]["activity_id"]}',
											'{$p[$key]["schedule_id"]}',
											 '{$p[$key]["desde"]}',
                                             '{$p[$key]["hasta"]}',
											$editor,
											'$date_edition'
											)");
							$json['msj'] = 'Actividad creada';
						} else {
							$update = "UPDATE ludus_activities_schedule
												SET
												desde = '{$p[$key]["desde"]}',
                                                hasta = '{$p[$key]["hasta"]}',
												editor 					= $editor,
												date_edition 			= '$date_edition'
												WHERE activity_schedule_id = '{$p[$key]["activity_schedule_id"]}'";

							DB::query($update);

							$json['msj'] = 'Actividad actualizada';
						}
					}
				}
				$json['error'] = false;
			}
		} catch (MeekroDBException $e) {
			$json['msj'] = 'No se realizó ningún cambio';
			$json['error'] = true;
		}
		DB::$error_handler = 'meekrodb_error_handler';
		DB::$throw_exception_on_error = false;
		return $json;
	}


	public function ctrProgramaciones()
	{
		include("../../config/init_db.php");
		DB::$encoding = 'utf8';
		@session_start();
		$user_id = $_SESSION['idUsuario'];
		// confirma que el usuario tenga el rol super administrador
		$admin = DB::query("SELECT * FROM `ludus_roles_users` where user_id = $user_id AND rol_id = 1");
		if (empty($admin)) {
			$resultado = "nada";
			return $resultado;
		}
		// Calcular la fecha actual y la fecha máxima de inscripción
		$currentDate = date('Y-m-d'); // Fecha actual 
		$maxInscriptionDate = date('Y-m-d', strtotime('+5 days')); // + 5 días 

		// Consulta SQL
		$schedule = DB::query("SELECT * FROM `ludus_schedule` WHERE `max_inscription_date` BETWEEN '$currentDate' AND '$maxInscriptionDate'");
		if (empty($schedule)) {
			$resultado = "nada";
			return $resultado;
		}
		return $schedule;
	}
	public function inactivarActividadesProgramadas($actividadId, $scheduleId)
{
    include("../../config/init_db.php");
    DB::$encoding = 'utf8';
    @session_start();
    $user_id = $_SESSION['idUsuario'];

    // Verificar si existe el registro
    $registro = DB::queryFirstRow(
        "SELECT activity_schedule_id 
         FROM ludus_activities_schedule 
         WHERE activity_id = %i AND schedule_id = %i",
        $actividadId,
        $scheduleId
    );

    if ($registro) {
        // Eliminar el registro
        DB::delete(
            "ludus_activities_schedule",
            "activity_id=%i AND schedule_id=%i",
            $actividadId,
            $scheduleId
        );

        return [
            "error" => false,
            "mensaje" => "Actividad eliminada correctamente"
        ];
    } else {
        return [
            "error" => true,
            "mensaje" => "No existe una actividad programada con esos datos"
        ];
    }
}

}
