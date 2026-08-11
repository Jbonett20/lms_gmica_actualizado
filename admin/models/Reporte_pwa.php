<?php
Class ReportePwa {
	public static function getReporte($p){
		extract($p);
		include_once('../config/init_db.php');

		$query = "SELECT
                        CONCAT(u.first_name, ' ', u.last_name) AS nombre_completo,
                        u.identification,
                        DATE(l.date_creation) AS fecha_creacion,
                        l.ip_address,
                        l.origen,
                        l.device_type,
                        l.message,
                        lr.region AS pais,
                        d.dealer AS empresa,
                        (
                            SELECT GROUP_CONCAT(DISTINCT ch.charge SEPARATOR ', ')
                            FROM ludus_charges_users chu
                            INNER JOIN ludus_charges ch ON chu.charge_id = ch.charge_id AND ch.status_id = 1
                            WHERE chu.user_id = u.user_id AND chu.status_id = 1
                        ) AS trayectoria
                    FROM
                        ludus_log l
                    INNER JOIN ludus_users u ON
                        l.user_id = u.user_id
                    LEFT JOIN ludus_region lr ON
                        u.pais = lr.region_id
                    LEFT JOIN ludus_headquarters h ON
                        u.headquarter_id = h.headquarter_id
                    LEFT JOIN ludus_dealers d ON
                        h.dealer_id = d.dealer_id
                    WHERE 1=1
                    AND (
                        u.first_name LIKE '%$search_query%'
                        OR u.last_name LIKE '%$search_query%'
                        OR u.identification = '$search_query'
                    )";

        // Filtro por rango de fechas (solo si se proporcionan ambas fechas)
        if (!empty($start_date1) && !empty($end_date1)) {
            $query .= " AND l.date_creation BETWEEN '$start_date1' AND DATE_ADD('$end_date1', INTERVAL 1 DAY)";
        }

        // Filtro por país
        if (!empty($pais_id)) {
            $query .= " AND u.pais = '$pais_id'";
        }

        // Filtro por empresa (a través de la sede)
        if (!empty($empresa_id)) {
            $query .= " AND h.dealer_id = '$empresa_id'";
        }

        // Filtro por trayectoria
        if (!empty($trayectoria_id)) {
            $query .= " AND u.user_id IN (
                            SELECT chu2.user_id
                            FROM ludus_charges_users chu2
                            WHERE chu2.charge_id = '$trayectoria_id' AND chu2.status_id = 1
                        )";
        }

        $query .= " ORDER BY l.date_creation";

		$Rows_config = DB::query($query);
		return $Rows_config;
	}
}
