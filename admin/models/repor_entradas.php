<?php
class ReporteEntradas
{

	public function getCursos()
	{
		include_once('../config/init_db.php');
		$query = "SELECT * FROM ludus_courses where status_id=1  AND course NOT LIKE '%error%'";
		$Rows_config = DB::query($query);
		return $Rows_config;
	}

	public static function getReporte_old($p)
	{

		extract($p);
		@session_start();
		$dealer_id = $_SESSION['dealer_id'];
		$rolCoor = array_filter($_SESSION['id_rol'], function ($rol) {
			return $rol['rol_id'] == 9;
		});
		$rol9 = !empty($rolCoor) ? 'true' : 'false';
		$course_id = $course_id == '' ? '' : " and sch.course_id = $course_id ";
		include_once('../config/init_db.php');
		DB::$encoding = 'utf8';
		$query_anterior = "SELECT inv.invitation_id, co.newcode, co.course, co.type, h.headquarter, a.area, z.zone, u.first_name, u.last_name, u.identification, sch.schedule_id, t.first_name nom_instructor, t.last_name ape_instructor, sch.inscriptions, sch.start_date, sch.end_date, li.living, inv.status_id, more.score, d.dealer, h.headquarter, inv.status_id
					FROM ludus_invitation inv
						INNER JOIN ludus_schedule sch
							on sch.schedule_id = inv.schedule_id
						INNER JOIN ludus_livings li
							on li.living_id = sch.living_id
						INNER JOIN ludus_modules mo
							on sch.module_id = mo.module_id
						INNER JOIN ludus_courses co
							on mo.course_id = co.course_id
						INNER JOIN ludus_users u
							on u.user_id = inv.user_id
						INNER JOIN ludus_headquarters h
							on h.headquarter_id = inv.headquarter_id
						INNER JOIN ludus_dealers d
							on h.dealer_id = d.dealer_id
						INNER JOIN ludus_areas a
							on h.area_id = a.area_id
						INNER JOIN ludus_zone z
							on a.zone_id = z.zone_id
						LEFT JOIN ludus_modules_results_usr more
							on more.invitation_id = inv.invitation_id
						INNER JOIN ludus_users t
							on t.user_id = sch.teacher_id
						where sch.start_date between '$start_date' and '$end_date' 
								$course_id AND u.status_id = 1
						group by inv.invitation_id";

		                      $query = "SELECT
											inv.invitation_id,
											co.newcode,
											co.course,
											co.type,
											h.headquarter,
											a.area,
											z.zone,
											u.first_name,
											u.last_name,
											u.identification,
											sch.schedule_id,
											t.first_name nom_instructor,
											t.last_name ape_instructor,
											sch.inscriptions,
											sch.start_date,
											sch.end_date,
											li.living,
											inv.status_id,
											more.score,
											d.dealer,
											h.headquarter,
											inv.status_id,
											lr.region as pais,
											lc.charge as charge
											FROM
											ludus_invitation inv
											INNER JOIN ludus_schedule sch ON
											sch.schedule_id = inv.schedule_id
											INNER JOIN ludus_livings li ON
											li.living_id = sch.living_id
											INNER JOIN ludus_modules mo ON
											sch.module_id = mo.module_id
											INNER JOIN ludus_courses co ON
											mo.course_id = co.course_id
											INNER JOIN ludus_users u ON
											u.user_id = inv.user_id
											INNER JOIN ludus_charges_users lcu on lcu.user_id= u.user_id
   											INNER JOIN ludus_charges lc ON lc.charge_id = lcu.charge_id
											INNER JOIN ludus_headquarters h ON
											h.headquarter_id = inv.headquarter_id
											INNER JOIN ludus_dealers d ON
											h.dealer_id = d.dealer_id
											INNER JOIN ludus_areas a ON
											h.area_id = a.area_id
											INNER JOIN ludus_zone z ON
											a.zone_id = z.zone_id
											INNER JOIN ludus_region lr on lr.region_id = z.region_id
											LEFT JOIN ludus_modules_results_usr more ON
											more.invitation_id = inv.invitation_id
											INNER JOIN ludus_users t ON
											t.user_id = sch.teacher_id
											WHERE ";
										if ($rol9 == 'true') {

											$query .= "d.dealer_id = $dealer_id AND sch.start_date BETWEEN '$start_date' AND '$end_date' $course_id 
																			AND u.status_id = 1
																			AND d.status_id = 1
																			AND sch.status_id = 1
																			GROUP BY
																			inv.invitation_id ";
										} else {
											$query .= "sch.start_date BETWEEN '$start_date' AND '$end_date' $course_id 
																			AND u.status_id = 1
																			AND d.status_id = 1
																			AND sch.status_id = 1
																			GROUP BY
																			inv.invitation_id";
										} 

									/* print_r($query);
													die();  */
									$Rows_config = DB::query($query);
									return $Rows_config;
	}
	
	public static function getReporte($p)
{
    extract($p);
    include_once('../config/init_db.php');
    DB::$encoding = 'utf8';

    $query = "
        SELECT  
            u.first_name AS nombre,
            u.last_name AS apellido,
            u.identification,
            lch.charge,
            d.dealer AS empresa,
            h.headquarter AS sede,
            r.region AS pais,
            COUNT(l.log_id) AS ingresos,
            l.origen AS desde
        FROM 
            ludus_log l
        INNER JOIN 
            ludus_users u ON l.user_id = u.user_id
        INNER JOIN 
            ludus_region r ON u.pais = r.region_id
        INNER JOIN 
            ludus_charges_users lchu ON u.user_id = lchu.user_id
        INNER JOIN 
            ludus_charges lch ON lchu.charge_id = lch.charge_id
        INNER JOIN 
            ludus_headquarters h ON u.headquarter_id = h.headquarter_id
        INNER JOIN 
            ludus_dealers d ON h.dealer_id = d.dealer_id
        WHERE 
            r.region IS NOT NULL ";

    // Agregar filtro de fechas
    if (!empty($start_date) && !empty($end_date)) {
        $query .= " AND l.date_creation BETWEEN '$start_date' AND '$end_date'";
    }

    $query .= "
        GROUP BY 
            u.first_name, u.last_name, u.identification, lch.charge, d.dealer, h.headquarter, r.region, l.origen";

    $Rows_config = DB::query($query);
    return $Rows_config;
}

}
