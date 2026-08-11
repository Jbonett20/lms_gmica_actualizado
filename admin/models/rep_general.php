<?php
class RepGeneralesClass
{
	function consultaUsuarios($end_date, $cargos)
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
		@session_start();
		$dealer_id = $_SESSION['dealer_id'];

		if (isset($_SESSION['max_rol']) && $_SESSION['max_rol'] > 4) {
			$query_sql = "SELECT u.user_id, u.identification, u.last_name, u.first_name, u.email, u.phone, h.headquarter, d.dealer, a.area, z.zone
						FROM ludus_users u, ludus_charges_users cu, ludus_charges c, ludus_headquarters h, ludus_dealers d, ludus_areas a, ludus_zone z
						WHERE u.status_id = 1 AND u.user_id = cu.user_id AND cu.charge_id = c.charge_id AND c.status_id = 1 AND c.charge_id NOT IN (126,123,125) AND
						u.headquarter_id = h.headquarter_id AND h.dealer_id = d.dealer_id AND h.area_id = a.area_id AND a.zone_id = z.zone_id
						AND cu.charge_id IN ($cargos)
						ORDER BY d.dealer, h.headquarter, u.last_name, u.first_name";
		} else {
			$query_sql = "SELECT u.user_id, u.identification, u.last_name, u.first_name, u.email, u.phone, h.headquarter, d.dealer, a.area, z.zone
						FROM ludus_users u, ludus_charges_users cu, ludus_charges c, ludus_headquarters h, ludus_dealers d, ludus_areas a, ludus_zone z
						WHERE u.status_id = 1 AND u.user_id = cu.user_id AND cu.charge_id = c.charge_id AND c.status_id = 1 AND c.charge_id NOT IN (126,123,125) AND
						u.headquarter_id = h.headquarter_id AND h.dealer_id = d.dealer_id AND d.dealer_id = $dealer_id AND h.area_id = a.area_id AND a.zone_id = z.zone_id
						AND cu.charge_id IN ($cargos)
						ORDER BY d.dealer, h.headquarter, u.last_name, u.first_name";
		}


		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
		$query_Cargo = "SELECT c.charge, c.charge_id, u.user_id
						FROM ludus_charges_users u, ludus_charges c
						WHERE u.charge_id = c.charge_id";
		$Rows_Cargos = $DataBase_Acciones->SQL_SelectMultipleRows($query_Cargo);
		$query_Notas = "SELECT s.user_id, m.course_id, avg(s.maxscore) as avgscore
						FROM ludus_modules m, (SELECT user_id, module_id, max(score) AS maxscore
						FROM ludus_modules_results_usr
						WHERE date_creation <= '$end_date 23:59:59'
						GROUP BY user_id, module_id) s
						WHERE m.module_id = s.module_id
						GROUP BY s.user_id, m.course_id";
		$Rows_Notas = $DataBase_Acciones->SQL_SelectMultipleRows($query_Notas);
		for ($i = 0; $i < count($Rows_config); $i++) {
			$user_id = $Rows_config[$i]['user_id'];
			//Cargos
			for ($y = 0; $y < count($Rows_Cargos); $y++) {
				if ($user_id == $Rows_Cargos[$y]['user_id']) {
					$Rows_config[$i]['Charges'][] = $Rows_Cargos[$y];
				}
			}
			//Cargos
			//Notas
			for ($y = 0; $y < count($Rows_Notas); $y++) {
				if ($user_id == $Rows_Notas[$y]['user_id']) {
					$Rows_config[$i]['Notas'][] = $Rows_Notas[$y];
				}
			}
			//Notas
		}
		unset($DataBase_Acciones);
		return $Rows_config;
	}


	function consultaUsuariosRepGeneral($end_date, $cargos, $dealer_ids, $countries)
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
		@session_start();

		$dealer_id = $_SESSION['dealer_id'];
		if (!empty($dealer_ids) && $dealer_ids != 0) {
			$where = " AND d.dealer_id IN ($dealer_ids)";
		} else {
			$where = " AND 1";
		}

		if (!empty($countries) && $countries != 0) {
			$pais = "IN($countries)";
		} else {
			$pais = " = u.pais";
		}
		if (isset($_SESSION['max_rol']) && $_SESSION['max_rol'] > 4) {
			$query_sql_anterior = "SELECT u.user_id, u.identification, u.last_name, u.first_name, u.email, u.phone, h.headquarter, d.dealer, a.area, z.zone
						FROM ludus_users u, ludus_charges_users cu, ludus_charges c, ludus_headquarters h, ludus_dealers d, ludus_areas a, ludus_zone z
						WHERE u.status_id = 1 AND u.user_id = cu.user_id AND cu.charge_id = c.charge_id AND c.status_id = 1 AND c.charge_id NOT IN (126,123,125) AND
						u.headquarter_id = h.headquarter_id AND h.dealer_id = d.dealer_id AND h.area_id = a.area_id AND a.zone_id = z.zone_id
						AND cu.charge_id IN ($cargos)
						ORDER BY d.dealer, h.headquarter, u.last_name, u.first_name";
			/* SE AGREGA CAMPO PAIS */
			/* 	$query_sql_anterior_2 = "SELECT
									u.user_id,
									u.identification,
									u.last_name,
									u.first_name,
									u.email,
									u.phone,
									u.pais as paisid,
									lr.region as pais,
									h.headquarter,
									d.dealer,
									a.area,
									z.zone
								FROM
									ludus_users u,
									ludus_charges_users cu,
									ludus_charges c,
									ludus_headquarters h,
									ludus_dealers d,
									ludus_areas a,
									ludus_zone z,
									ludus_region lr
								WHERE
									u.status_id = 1 AND u.user_id = cu.user_id AND cu.charge_id = c.charge_id AND c.status_id = 1 AND c.charge_id NOT IN(126, 123, 125) AND u.headquarter_id = h.headquarter_id AND h.dealer_id = d.dealer_id AND h.area_id = a.area_id AND a.zone_id = z.zone_id AND cu.charge_id IN($cargos) AND lr.region_id $pais
								$where
								ORDER BY
								    lr.region,
									d.dealer,
									h.headquarter,
									u.last_name,
									u.first_name"; */
			$query_sql = "
										SELECT
											u.user_id,
											u.identification,
											u.last_name,
											u.first_name,
											u.email,
											u.phone,
											u.pais as paisid,
											lr.region as pais,
											h.headquarter,
											d.dealer,
											a.area,
											z.zone
										FROM
											ludus_users u
											JOIN ludus_charges_users cu ON u.user_id = cu.user_id
											JOIN ludus_charges c ON cu.charge_id = c.charge_id
											JOIN ludus_headquarters h ON u.headquarter_id = h.headquarter_id
											JOIN ludus_dealers d ON h.dealer_id = d.dealer_id
											JOIN ludus_areas a ON h.area_id = a.area_id
											JOIN ludus_zone z ON a.zone_id = z.zone_id
											JOIN ludus_region lr ON u.pais = lr.region_id
										WHERE
											u.status_id = 1
											AND c.status_id = 1
											AND c.charge_id NOT IN (126, 123, 125)
											AND cu.charge_id IN ($cargos)
											AND lr.region_id $pais
											$where
										ORDER BY
											lr.region,
											d.dealer,
											h.headquarter,
											u.last_name,
											u.first_name
									";
		} else {
			$query_sql_anterios = "SELECT u.user_id, u.identification, u.last_name, u.first_name, u.email, u.phone, h.headquarter, d.dealer, a.area, z.zone
						FROM ludus_users u, ludus_charges_users cu, ludus_charges c, ludus_headquarters h, ludus_dealers d, ludus_areas a, ludus_zone z
						WHERE u.status_id = 1 AND u.user_id = cu.user_id AND cu.charge_id = c.charge_id AND c.status_id = 1 AND c.charge_id NOT IN (126,123,125) AND
						u.headquarter_id = h.headquarter_id AND h.dealer_id = d.dealer_id AND d.dealer_id = $dealer_id AND h.area_id = a.area_id AND a.zone_id = z.zone_id
						AND cu.charge_id IN ($cargos)
						ORDER BY d.dealer, h.headquarter, u.last_name, u.first_name";
			/* SE AGREGA CAMPO PAIS */

			/* $query_sql_anterior_2 = "SELECT
								u.user_id,
								u.identification,
								u.last_name,
								u.first_name,
								u.email,
								u.phone,
								u.pais as paisid,
								lr.region as pais,
								h.headquarter,
								d.dealer,
								a.area,
								z.zone,
								lru.rol_id
							FROM
								ludus_users u,
								ludus_charges_users cu,
								ludus_charges c,
								ludus_headquarters h,
								ludus_dealers d,
								ludus_areas a,
								ludus_zone z,
								ludus_region lr,
								 ludus_roles_users lru
							WHERE
								u.status_id = 1 
								 AND u.user_id = cu.user_id
								 AND cu.charge_id = c.charge_id 
								 AND c.status_id = 1 
								 AND c.charge_id NOT IN(126, 123, 125) 
								 AND u.headquarter_id = h.headquarter_id 
								 AND h.dealer_id = d.dealer_id 
								 AND d.dealer_id = $dealer_id 
								 AND h.area_id = a.area_id 
								 AND a.zone_id = z.zone_id 
								 AND cu.charge_id IN($cargos) 
								 AND lr.region_id $pais
								 AND lru.user_id = u.user_id
                                 AND lru.rol_id = 6
							ORDER BY
							    lr.region,
								d.dealer,
								h.headquarter,
								u.last_name,
								u.first_name"; */
			$query_sql = "
												SELECT
													u.user_id,
													u.identification,
													u.last_name,
													u.first_name,
													u.email,
													u.phone,
													u.pais as paisid,
													lr.region as pais,
													h.headquarter,
													d.dealer,
													a.area,
													z.zone,
													lru.rol_id
												FROM
													ludus_users u
													JOIN ludus_charges_users cu ON u.user_id = cu.user_id
													JOIN ludus_charges c ON cu.charge_id = c.charge_id
													JOIN ludus_headquarters h ON u.headquarter_id = h.headquarter_id
													JOIN ludus_dealers d ON h.dealer_id = d.dealer_id
													JOIN ludus_areas a ON h.area_id = a.area_id
													JOIN ludus_zone z ON a.zone_id = z.zone_id
													JOIN ludus_region lr ON u.pais = lr.region_id
													JOIN ludus_roles_users lru ON u.user_id = lru.user_id
												WHERE
													u.status_id = 1
													AND c.status_id = 1
													AND c.charge_id NOT IN (126, 123, 125)
													AND d.dealer_id = $dealer_id
													AND cu.charge_id IN ($cargos)
													AND lr.region_id $pais
													AND lru.rol_id = 6
												ORDER BY
													lr.region,
													d.dealer,
													h.headquarter,
													u.last_name,
													u.first_name
											";
		}


		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);

		// Iterar sobre cada usuario en $Rows_config
		foreach ($Rows_config as $i => $user) {
			// Obtener los cursos asignados para el usuario actual
			$asignaciones = DB::query("SELECT DISTINCT ls.course_id
				FROM ludus_invitation i 
				INNER JOIN ludus_schedule ls ON i.schedule_id = ls.schedule_id
				WHERE i.user_id = {$user['user_id']}
				AND ls.status_id = 1");

			// Guardar los course_id en un array y eliminar duplicados
			$course_ids = !empty($asignaciones) ? array_column($asignaciones, 'course_id') : [];
			$Rows_config[$i]['asignados'] = array_values(array_unique($course_ids));
		}
        // Iterar sobre cada usuario
		foreach ($Rows_config as $i => $user) {
			// Obtener los cursos asignados y sus puntuaciones para el usuario actual
			$verificar = DB::query("
				SELECT DISTINCT 
					ls.course_id, 
					i.user_id, 
					i.status_id AS asistio,
					AVG(lmr.score) AS avgscore
				FROM 
					ludus_invitation i 
				INNER JOIN 
					ludus_schedule ls ON i.schedule_id = ls.schedule_id
				LEFT JOIN 
					ludus_modules_results_usr lmr ON i.invitation_id = lmr.invitation_id
				WHERE 
					i.user_id = {$user['user_id']}
					AND ls.status_id = 1
				GROUP BY 
					ls.course_id, i.user_id, i.status_id
			");

			// Guardar los resultados en el arreglo correspondiente
			$Rows_config[$i]['verificar'] = !empty($verificar) ? $verificar : [];
		}

		$query_Cargo = "SELECT c.charge, c.charge_id, u.user_id
						FROM ludus_charges_users u, ludus_charges c
						WHERE u.charge_id = c.charge_id";
		$Rows_Cargos = $DataBase_Acciones->SQL_SelectMultipleRows($query_Cargo);
		$query_Notas = "SELECT s.user_id, m.course_id, avg(s.maxscore) as avgscore
						FROM ludus_modules m, (SELECT user_id, module_id, max(score) AS maxscore
						FROM ludus_modules_results_usr
						WHERE date_creation <= '$end_date 23:59:59'
						GROUP BY user_id, module_id) s
						WHERE m.module_id = s.module_id
						GROUP BY s.user_id, m.course_id";
						
  

		$Rows_Notas = $DataBase_Acciones->SQL_SelectMultipleRows($query_Notas);
		for ($i = 0; $i < count($Rows_config); $i++) {
			$user_id = $Rows_config[$i]['user_id'];
			$Rows_config[$i]['Notas'] = [];
			//Cargos
			for ($y = 0; $y < count($Rows_Cargos); $y++) {
				if ($user_id == $Rows_Cargos[$y]['user_id']) {
					$Rows_config[$i]['Charges'][] = $Rows_Cargos[$y];
				}
			}
			//Cargos
			//Notas
			for ($y = 0; $y < count($Rows_Notas); $y++) {
				if ($user_id == $Rows_Notas[$y]['user_id']) {
					$Rows_config[$i]['Notas'][] = $Rows_Notas[$y];
				}
			}
			//Notas
		}
		unset($DataBase_Acciones); 
		return $Rows_config;
	}
	function consultaTrayectorias($cargos)
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
		@session_start();
		$query_trayectorias = "SELECT c.charge, c.charge_id FROM ludus_charges c WHERE c.status_id = 1 AND c.charge_id NOT IN (126,123,125) AND c.charge_id IN ($cargos) ORDER BY c.charge";
		$DataBase_Acciones = new Database();
		$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_trayectorias);
		$query_cursos = "SELECT c.charge, c.charge_id, co.course, co.newcode, l.level, co.type, co.course_id
					FROM ludus_charges c, ludus_charges_courses cc, ludus_courses co, ludus_level l
					WHERE c.status_id = 1
						AND c.charge_id NOT IN (126,123,125)
						AND c.charge_id IN ($cargos)
						AND c.charge_id = cc.charge_id
						AND cc.course_id = co.course_id AND co.status_id = 1
						AND cc.level_id = l.level_id
						AND cc.status_id = 1
					ORDER BY c.charge ASC, l.level_id DESC";
		$Rows_cursos = $DataBase_Acciones->SQL_SelectMultipleRows($query_cursos);
		for ($i = 0; $i < count($Rows_config); $i++) {
			$charge_id = $Rows_config[$i]['charge_id'];
			for ($y = 0; $y < count($Rows_cursos); $y++) {
				if ($charge_id == $Rows_cursos[$y]['charge_id']) {
					$Rows_config[$i]['Cursos'][] = $Rows_cursos[$y];
				}
			}
		}
		unset($DataBase_Acciones);
		return $Rows_config;
	}

	function consultaCursosNiveles($cargos)
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
		@session_start();
		$DataBase_Acciones = new Database();
		$query_cursos = "SELECT count(*) cantidad, l.level_id, l.level from ludus_charges_courses cha
									inner join ludus_level l
										on cha.level_id = l.level_id
									WHERE cha.charge_id in($cargos)
									GROUP BY level_id";
		$Rows = $DataBase_Acciones->SQL_SelectMultipleRows($query_cursos);
		unset($DataBase_Acciones);

		$res = array();
		$res['MASTER'] 	= 0;
		$res['SENIOR'] 	= 0;
		$res['JUNIOR'] 	= 0;
		$res['COMUN'] 	= 0;
		foreach ($Rows as $key => $value) {
			if ($value['level'] == 'MASTER') {
				$res['MASTER'] = $value['cantidad'];
			} else if ($value['level'] == 'BASICO 2') {
				$res['SENIOR'] = $value['cantidad'];
			} else if ($value['level'] == 'BASICO 1') {
				$res['JUNIOR'] = $value['cantidad'];
			} else if ($value['level'] == 'CURSOS LIBRES') {
				$res['COMUN'] = $value['cantidad'];
			}
		}


		return $res;
	}

	function consultaCursosNivelesRepGeneral($cargo)
	{
		include_once('../config/config.php');
		@session_start();
		$niveles = DB::query("SELECT
									ll.level nombre,
									ll.level_id
								FROM
									ludus_level ll
								LEFT JOIN ludus_charges_courses lcc ON
									lcc.level_id = ll.level_id AND lcc.charge_id = $cargo
								GROUP BY
									ll.level_id
								ORDER BY
									ll.level_id
								DESC");
		/* echo "<pre>";
								print_r($niveles);
								die(); */

		foreach ($niveles as $key => $value) {
			$niveles[$key]["courses"] = DB::query("SELECT
													course_id,
													course,
													type as tipo,
													newcode
												FROM
													ludus_courses
												WHERE
													course_id IN(
													SELECT
														course_id
													FROM
														ludus_charges_courses
													WHERE
														charge_id = $cargo AND level_id = {$value['level_id']}  AND status_id = 1
													GROUP BY
														course_id
												)  AND course NOT LIKE '%error%'");
			$niveles[$key]["total"] = count($niveles[$key]["courses"]);
		}
		return $niveles;
	}
	public static function consultaDealerXpais($regions) {
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		@session_start();
		
		
	
		
		$DataBase_Acciones = new Database();
		$query = "SELECT 
			d.dealer_id,
			d.dealer,
			r.region_id,
			r.region,
			z.zone_id,
			z.zone,
			a.area_id,
			a.area
		FROM 
			ludus_dealers d
		INNER JOIN 
			ludus_headquarters h ON d.dealer_id = h.dealer_id
		INNER JOIN 
			ludus_areas a ON h.area_id = a.area_id AND a.status_id = 1
		INNER JOIN 
			ludus_zone z ON a.zone_id = z.zone_id AND z.status_id = 1
		INNER JOIN 
			ludus_region r ON z.region_id = r.region_id AND r.status_id = 1
		WHERE 
			d.status_id = 1";
	
		$filteredRegions = array_filter($regions);
	
		if (!empty($filteredRegions)) {
			$placeholders = implode(',', $filteredRegions);
			$query .= " AND r.region_id IN ($placeholders)";
		}
	
		$query .= " GROUP BY d.dealer_id";
		$Rows = $DataBase_Acciones->SQL_SelectMultipleRows($query);
		return $Rows; 
	}
	
}
