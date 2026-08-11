<?php
class Trayectorias
{
	function consultaTrayectorias($idCharge_Tray, $idUser_Tray)
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
         $DataBase_Acciones = new Database();
		#$paisId = $_SESSION['countrie_id'];
		$paisData = $DataBase_Acciones->SQL_SelectMultipleRows(
    		"SELECT pais FROM ludus_users WHERE user_id = '$idUser_Tray'");

		$paisId = !empty($paisData) ? $paisData[0]['pais'] : null;

		$query_sql = "SELECT DISTINCT
						lcc.*,
						lm.module_id,
						lc.newcode, lc.course, lc.type,
						COALESCE(MAX(lmr.score),
						0) AS score,
						COALESCE(lmr.date_creation, '') AS date_creation,
						CASE 
							WHEN MAX(lmr.score) >= 80 AND lmr.status_id = 5 THEN 'HOMOLOGADO'
							WHEN MAX(lmr.score) >= 80 THEN 'GANADO' 
							WHEN MAX(lmr.score) < 80 THEN 'PERDIDO' 
							WHEN lmr.module_id IS NULL THEN 'POR VER' 
							ELSE 'PERDIDO'
						END AS
						status
					FROM
						ludus_charges_courses lcc
					INNER JOIN ludus_courses lc ON
						lc.course_id = lcc.course_id AND (lc.pais_id = '0' OR FIND_IN_SET($paisId, lc.pais_id)) AND lc.status_id = 1
					INNER JOIN(
						SELECT
							course_id,
							MIN(module_id) module_id
						FROM
							ludus_modules
						GROUP BY
							course_id
					) lm
					ON
						lm.course_id = lcc.course_id
					LEFT JOIN(
						SELECT module_id,
							date_creation,
							MAX(score) AS score,
							status_id
						FROM
							ludus_modules_results_usr
						WHERE
							user_id = '$idUser_Tray'
						GROUP BY
							module_id
					) lmr
					ON
						lmr.module_id = lm.module_id
					WHERE
						lcc.charge_id = '$idCharge_Tray'
						AND lc.status_id = 1
						AND lc.homologar_curso_id IS NULL
					GROUP BY
						lcc.course_id
					ORDER BY
						lcc.level_id ASC,
						lc.course_id;";

						//echo $query_sql;
						// die();
		

		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	function consultaTrayectorias_cant($idCharge_Tray, $idUser_Tray)
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT cc.level_id, count(*) as cantidad
						FROM ludus_charges_courses cc, ludus_courses c, (SELECT m_r.course_id, AVG(tm.score) as score
						FROM ludus_modules m_r, (SELECT module_id, MAX(score) as score 
								FROM ludus_modules_results_usr 
								WHERE user_id = '$idUser_Tray' 
								GROUP BY module_id) as tm
						WHERE m_r.module_id = tm.module_id
						GROUP BY m_r.course_id) re
						WHERE cc.charge_id = '$idCharge_Tray' AND cc.course_id = c.course_id AND c.course_id = re.course_id  AND c.course NOT LIKE '%error%' 
						GROUP BY cc.level_id ASC";
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	function consultaTrayectoria_res($idCharge_Tray)
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
		/* 	$query_sql_anterior = "SELECT cc.level_id, count(*) as cantidad
						FROM ludus_charges_courses cc, ludus_courses c
						WHERE cc.charge_id = '$idCharge_Tray' AND cc.course_id = c.course_id  AND c.course NOT LIKE '%error%' 
						GROUP BY cc.level_id DESC"; */
						$query_sql =	"SELECT cc.level_id, COUNT(*) AS cantidad
				FROM ludus_charges_courses cc
				JOIN ludus_courses c ON cc.course_id = c.course_id
				WHERE cc.charge_id = '$idCharge_Tray'
				AND c.status_id = 1
				AND c.course NOT LIKE '%error%'
				GROUP BY cc.level_id
				ORDER BY cc.level_id DESC;  
				";

		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	function consultaAutodirigidos($idCharges_Auto, $idUser_Tray)
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT distinct c.newcode,c.course,c.type,re.score, c.course_id, re.date_creation
						FROM ludus_courses c, (SELECT m_r.course_id, tm.date_creation, AVG(tm.score) as score
						FROM ludus_modules m_r, (SELECT module_id, date_creation, MAX(score) as score 
								FROM ludus_modules_results_usr 
								WHERE user_id = '$idUser_Tray' 
								GROUP BY module_id) as tm
						WHERE m_r.module_id = tm.module_id
						GROUP BY m_r.course_id) re
						WHERE c.course_id = re.course_id AND c.type = 'WBT' AND c.course_id NOT IN (SELECT cc.course_id FROM ludus_charges_courses cc WHERE cc.charge_id IN ('$idCharges_Auto'))
						ORDER BY c.course, c.course";

		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	function consultaSinTrayectoria($idCharges_Auto, $idUser_Tray)
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT distinct c.newcode,c.course,c.type,re.score, c.course_id, re.date_creation
						FROM ludus_courses c, (SELECT m_r.course_id, tm.date_creation, AVG(tm.score) as score
						FROM ludus_modules m_r, (SELECT module_id, date_creation, MAX(score) as score 
								FROM ludus_modules_results_usr 
								WHERE user_id = '$idUser_Tray' 
								GROUP BY module_id) as tm
						WHERE m_r.module_id = tm.module_id
						GROUP BY m_r.course_id) re
						WHERE c.course_id = re.course_id AND c.type <> 'WBT' AND c.course_id NOT IN (SELECT cc.course_id FROM ludus_charges_courses cc WHERE cc.charge_id IN ('$idCharges_Auto'))
						ORDER BY c.course, c.course";
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}
}
