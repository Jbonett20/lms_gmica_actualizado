<?php
include_once(__DIR__ . '/../../config/init_db.php');
DB::$encoding = 'utf8';
class ReporteCurso
{

    public function getCursos()
    {

        $query = "SELECT * FROM ludus_courses where status_id=1  AND course NOT LIKE '%error%'";
        $Rows_config = DB::query($query);
        return $Rows_config;
    }
    public function getPaises()
    {

        $query = "SELECT * FROM ludus_region where status_id=1 ";
        $Rows_config = DB::query($query);
        return $Rows_config;
    }

    public static function getReporte($p)
    {
        extract($p);
        @session_start();
        $dealer_id = $_SESSION['dealer_id'];
        $roladmin = array_filter($_SESSION['id_rol'], function ($rol) {
            return $rol['rol_id'] == 2;
        });
        $rol2 = !empty($roladmin) ? 'true' : 'false';
        $course_id = intval($course_id);
        $pais_id = intval($pais_id);
        $estado = intval($estado);

        $query = "SELECT module_id 
          FROM ludus_modules 
          WHERE course_id = $course_id 
          LIMIT 1";

        $module_result = DB::queryFirstField($query);

        $estado_condicion = "";
        if ($estado == 1) {
            $estado_condicion = "AND inv.invitation_id IS NULL";
        } elseif ($estado == 2) {
            $estado_condicion = "AND inv.invitation_id IS NOT NULL";
        }

        $dealer_condicion = "";
        if ($rol2 == 'true') {
            $dealer_condicion = "AND h.dealer_id = $dealer_id";
        }

        $query = "SELECT 
            u.user_id,
            CONCAT(u.last_name, ' ', u.first_name) AS nombre,
            u.identification,
            u.email,
            r.region AS pais,
            d.dealer AS empresa,
            h.headquarter AS sede,
           (SELECT 
                GROUP_CONCAT(DISTINCT luch.charge ORDER BY luch.charge SEPARATOR ', ')
            FROM ludus_users lu
            INNER JOIN ludus_charges_users lchlu ON lu.user_id = lchlu.user_id
            INNER JOIN ludus_charges luch ON lchlu.charge_id = luch.charge_id
            WHERE lu.user_id = u.user_id
            GROUP BY lu.user_id) AS cargos,
            CASE
            WHEN EXISTS (
                SELECT 1
                FROM ludus_modules_results_usr mru
                WHERE mru.user_id = u.user_id
                AND mru.status_id = 5
                AND mru.module_id = $module_result
                ) THEN 'HOMOLOGADO'
                 WHEN EXISTS (
                    SELECT 1 FROM ludus_invitation i
                    INNER JOIN ludus_schedule s ON i.schedule_id = s.schedule_id
                    WHERE i.user_id = u.user_id AND s.course_id = $course_id
                ) THEN 'ASIGNADO'
                ELSE 'SIN ASIGNAR'
                END AS estado_asignacion,

            GROUP_CONCAT(DISTINCT CONCAT('SESION:', s.schedule_id, ' - FECHA:', s.start_date) SEPARATOR ' | ') as sesiones

        FROM ludus_users u
        INNER JOIN ludus_charges_users lcu 
            ON u.user_id = lcu.user_id
        INNER JOIN ludus_roles_users lru 
            ON u.user_id = lru.user_id
        INNER JOIN ludus_headquarters h 
            ON u.headquarter_id = h.headquarter_id
        INNER JOIN ludus_dealers d 
            ON h.dealer_id = d.dealer_id
        INNER JOIN ludus_charges lch 
            ON lcu.charge_id = lch.charge_id
        INNER JOIN ludus_region r 
            ON u.pais = r.region_id
        LEFT JOIN ludus_invitation inv 
            ON inv.user_id = u.user_id 
            AND inv.schedule_id IN (
                SELECT schedule_id 
                FROM ludus_schedule 
                WHERE course_id = $course_id
            )
        LEFT JOIN ludus_schedule s
            ON inv.schedule_id = s.schedule_id
        LEFT JOIN ludus_modules lm 
            ON lm.course_id = $course_id
        LEFT JOIN ludus_modules_results_usr lmr 
            ON lmr.user_id = u.user_id AND lmr.module_id = lm.module_id AND lmr.status_id = 5

        WHERE lcu.charge_id IN (
            SELECT lcc.charge_id
            FROM ludus_charges_courses lcc
            inner JOIN ludus_courses c ON lcc.course_id = c.course_id AND (c.pais_id = '0' OR FIND_IN_SET($pais_id, c.pais_id))
             AND lcc.status_id = 1
        )
        AND u.pais = $pais_id
        AND u.status_id = 1
        AND lru.rol_id = 6
        AND lch.status_id = 1
        $estado_condicion
        $dealer_condicion
        GROUP BY u.user_id";

        $response = [];
        $Rows_config = DB::query($query);

        $trayec = "SELECT 
            c.course_id,
            c.course,
            GROUP_CONCAT(DISTINCT lch2.charge ORDER BY lch2.charge SEPARATOR ', ') AS trayectoria
        FROM 
            ludus_courses c
        INNER JOIN 
            ludus_charges_courses lchc2 ON c.course_id = lchc2.course_id
        INNER JOIN 
            ludus_charges lch2 ON lchc2.charge_id = lch2.charge_id
        WHERE 
            c.course_id = $course_id AND (c.pais_id = '0' OR FIND_IN_SET($pais_id, c.pais_id)) 
            AND c.status_id = 1
            AND lch2.status_id = 1
            AND lchc2.status_id = 1
        GROUP BY 
            c.course_id, c.course";

        $resultrayec = DB::queryFirstRow($trayec);

        foreach ($Rows_config as $value) {
            $value['trayectoria'] = $resultrayec['trayectoria'];
            $response[] = $value;
        }
        // echo '<pre>';
        // print_r($response);
        // echo '</pre>';
        // die();


        return $response;
    }


    public static function getReporteExcel($p)
    {
        extract($p);
        @session_start();
        $dealer_id = $_SESSION['dealer_id'];
        $roladmin = array_filter($_SESSION['id_rol'], function ($rol) {
            return $rol['rol_id'] == 2;
        });
        $rol2 = !empty($roladmin) ? 'true' : 'false';

        $course_id = intval($course_id);
        $pais_id = intval($pais_id);
        $estado = intval($estado);

        $estado_condicion = "";
        if ($estado == 1) {
            $estado_condicion = "AND inv.invitation_id IS NULL";
        } elseif ($estado == 2) {
            $estado_condicion = "AND inv.invitation_id IS NOT NULL";
        }
        $dealer_condicion = "";
        if ($rol2 == 'true') {
            $dealer_condicion = "AND h.dealer_id = $dealer_id";
        }

        $query = "SELECT module_id 
          FROM ludus_modules 
          WHERE course_id = $course_id 
          LIMIT 1";

        $module_result = DB::queryFirstField($query);
        $query = "SELECT 
                u.user_id,
                CONCAT(u.last_name, ' ', u.first_name) AS nombre,
                u.identification,
                u.email,
                r.region AS pais,
                d.dealer AS empresa,
                h.headquarter AS sede,
                   (SELECT 
                        GROUP_CONCAT(DISTINCT luch.charge ORDER BY luch.charge SEPARATOR ', ')
                    FROM ludus_users lu
                    INNER JOIN ludus_charges_users lchlu ON lu.user_id = lchlu.user_id
                    INNER JOIN ludus_charges luch ON lchlu.charge_id = luch.charge_id
                    WHERE lu.user_id = u.user_id
                    GROUP BY lu.user_id) AS cargos,
                lch.charge AS trayectoria,
                 GROUP_CONCAT(DISTINCT CONCAT('SESION:', s.schedule_id, ' - FECHA:', s.start_date) SEPARATOR ' | ') as sesiones,
                 CASE
                WHEN EXISTS (
                    SELECT 1
                    FROM ludus_modules_results_usr mru
                    WHERE mru.user_id = u.user_id
                    AND mru.status_id = 5
                    AND mru.module_id = $module_result
                ) THEN 'HOMOLOGADO'
                WHEN inv.invitation_id IS NOT NULL THEN 'ASIGNADO'
                ELSE 'SIN ASIGNAR'
            END AS estado_asignacion
            FROM ludus_users u
            INNER JOIN ludus_charges_users lcu 
                ON u.user_id = lcu.user_id
                  INNER JOIN ludus_roles_users lru 
            ON u.user_id = lru.user_id
            INNER JOIN ludus_headquarters h 
                ON u.headquarter_id = h.headquarter_id
            INNER JOIN ludus_dealers d 
                ON h.dealer_id = d.dealer_id
            INNER JOIN ludus_charges lch 
                ON lcu.charge_id = lch.charge_id
            INNER JOIN ludus_region r 
                ON u.pais = r.region_id
            LEFT JOIN ludus_invitation inv 
                ON inv.user_id = u.user_id 
                AND inv.schedule_id IN (
                    SELECT schedule_id 
                    FROM ludus_schedule 
                    WHERE course_id = $course_id
                )
            LEFT JOIN ludus_schedule s
            ON inv.schedule_id = s.schedule_id
            WHERE lcu.charge_id IN (
                    SELECT lcc.charge_id
                    FROM ludus_charges_courses lcc
                    INNER JOIN ludus_courses c ON lcc.course_id = c.course_id AND (c.pais_id = '0' OR FIND_IN_SET($pais_id, c.pais_id))
                    AND lcc.status_id = 1
                )
            AND u.pais = $pais_id
            AND u.status_id = 1
            AND  lru.rol_id=6
            AND lch.status_id=1
            $estado_condicion 
            $dealer_condicion
             GROUP BY u.user_id";
        $response = [];
        $Rows_config = DB::query($query);
        $curso = "SELECT c.course_id, c.course FROM  ludus_courses c where c.course_id=$course_id";
        $resulCurso = DB::queryFirstRow($curso);
        $trayec = "SELECT 
                c.course_id,
                c.course,
                GROUP_CONCAT(DISTINCT lch2.charge ORDER BY lch2.charge SEPARATOR ', ') AS trayectoria
                FROM 
                    ludus_courses c
                INNER JOIN 
                    ludus_charges_courses lchc2 ON c.course_id = lchc2.course_id
                INNER JOIN 
                    ludus_charges lch2 ON lchc2.charge_id = lch2.charge_id
                WHERE 
                    c.course_id = $course_id AND (c.pais_id = '0' OR FIND_IN_SET($pais_id, c.pais_id)) 
                     AND c.status_id =1
                     AND lch2.status_id=1
                     AND lchc2.status_id=1
                GROUP BY 
                    c.course_id, c.course";
        $resultrayec = DB::queryFirstRow($trayec);
        foreach ($Rows_config as $value) {
            $value['course'] = $resulCurso['course'];
            $value['trayectoria'] = $resultrayec['trayectoria'];
            $response[] = $value;
        }
        return $response;
    }
}
