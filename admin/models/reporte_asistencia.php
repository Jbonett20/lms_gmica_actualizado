<?php
include_once(__DIR__ . '/../../config/init_db.php');
DB::$encoding = 'utf8';
class ReporteAsistencia
{

   public function getCursos($pais_id)
{
    try {
        $where = "
            lcu2.user_id = u.user_id
            AND lc.status_id = 1
        ";
        if (!empty($pais_id) && $pais_id !== 'todos') {
            $pais_id = (int)$pais_id; // Sanitiza
            $where .= " AND lr.region_id = $pais_id";
        }

        $where .= " GROUP BY lc.course_id";

        $query = "
            SELECT lc.course_id, lc.course, lc.type
            FROM ludus_charges_users lcu2
            INNER JOIN ludus_charges_courses lcc ON lcu2.charge_id = lcc.charge_id
            INNER JOIN ludus_courses lc ON lcc.course_id = lc.course_id
            INNER JOIN ludus_users u ON lcu2.user_id = u.user_id
            INNER JOIN ludus_region lr ON u.pais = lr.region_id
            WHERE $where
        ";

        $Rows_config = DB::query($query);

        if (empty($Rows_config)) {
            return [
                'success' => false,
                'message' => 'No hay cursos disponibles.'
            ];
        }

        return [
            'success' => true,
            'data' => $Rows_config
        ];

    } catch (\Exception $e) {
        return [
            'success' => false,
            'message' => 'Error al consultar.',
            'error' => $e->getMessage()
        ];
    }
}
public function getYears($pais_id, $curso_id)
{
    try {
        $curso_id = (int) $curso_id;
        $where = "lc.status_id = 1
                  AND lc.course_id = {$curso_id}";
        if (!empty($pais_id) && $pais_id !== 'todos') {
            $pais_id = (int) $pais_id; 
            $where .= " AND lr.region_id = {$pais_id}";
        }
        $query = "SELECT 
                lc.course_id, 
                lc.course, 
                lc.type,
                YEAR(s.start_date) AS anio_inicio
            FROM ludus_charges_users lcu2
            INNER JOIN ludus_charges_courses lcc 
                ON lcu2.charge_id = lcc.charge_id
            INNER JOIN ludus_courses lc 
                ON lcc.course_id = lc.course_id
            INNER JOIN ludus_users u 
                ON lcu2.user_id = u.user_id
            INNER JOIN ludus_region lr 
                ON u.pais = lr.region_id
            LEFT JOIN ludus_schedule s 
                ON s.course_id = lc.course_id
            WHERE {$where}
            -- GROUP BY s.schedule_id and YEAR(s.start_date)
             GROUP BY  YEAR(s.start_date)
             ORDER BY s.start_date DESC
        ";
 
        $rows = DB::query($query);

        if (empty($rows)) {
            return [
                'success' => false,
                'message' => 'No hay años disponibles.'
            ];
        }

        return [
            'success' => true,
            'data'    => $rows
        ];

    } catch (\Exception $e) {
        return [
            'success' => false,
            'message' => 'Error al consultar.',
            'error'   => $e->getMessage()
        ];
    }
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

    $course_id = $cursoId == '' ? '' : " AND sch.course_id = $cursoId ";
    $pais_id = $paisId == 'todos' ? '' : " AND u.pais = $paisId ";
    $condicionCursoPais = ($paisId == 'todos') 
    ? '' 
    : " AND (co.pais_id = '0' OR FIND_IN_SET($paisId, co.pais_id)) ";

    $year = (int)$year;
    $mes_inicial = (int)$mes_inicial;
    $mes_final = (int)$mes_final;
    if ($mes_inicial > $mes_final) {
        $fecha_inicio = date("Y-m-d", strtotime("$year-$mes_inicial-01")); 
        $fecha_final = date("Y-m-d", strtotime(($year + 1) . "-$mes_final-30"));
    } else {
        $fecha_inicio = date("Y-m-d", strtotime("$year-$mes_inicial-01"));
        $fecha_final = date("Y-m-d", strtotime("$year-$mes_final-30"));
    }
    $fechaCondicion = "sch.start_date BETWEEN '$fecha_inicio' AND '$fecha_final'";

    $filtros = "$fechaCondicion $course_id $pais_id
                AND u.status_id = 1
                AND d.status_id = 1
                AND sch.status_id = 1";

    if ($rol2 == 'true') {
        $filtros = "d.dealer_id = $dealer_id AND " . $filtros;
    }

    $query = "WITH sesiones_filtradas AS (
        SELECT
            inv.invitation_id,
            co.newcode,
            co.course,
            co.type,
            a.area,
            z.zone,
            u.first_name,
            u.last_name,
            u.identification,
            sch.schedule_id,
            t.first_name AS nom_instructor,
            t.last_name AS ape_instructor,
            sch.inscriptions,
            sch.start_date,
            sch.end_date,
            li.living,
            more.score,
            d.dealer,
            h.headquarter,
            inv.status_id,
            lr.region AS pais,
            lc.charge AS charge,
            u.user_id,
            IFNULL((
                SELECT IFNULL(lau.resultado, '0')
                FROM ludus_modules_activities lma
                LEFT JOIN ludus_activities_schedule las 
                    ON lma.activity_id = las.activity_id AND las.schedule_id = sch.schedule_id
                LEFT JOIN ludus_activities_user lau 
                    ON las.activity_schedule_id = lau.activity_schedule_id AND lau.user_id = u.user_id
                WHERE lma.module_id = mo.module_id
                    AND (lma.tipo = 'Evaluacion' OR lma.tipo = 'Evaluacion Final')
                    AND lma.porcentaje > 0
                ORDER BY lma.porcentaje DESC
                LIMIT 1
            ), ' ') AS evaluacionFinal,
            IFNULL((
                SELECT 
                    ROUND(COUNT(rd.result) * (100.0 / r.cant_question))
                FROM ludus_reviews r
                INNER JOIN ludus_modules_activities la ON r.review_id = la.review_id
                INNER JOIN ludus_reviews_answer_diagnosticos ra 
                    ON ra.review_id = r.review_id AND ra.user_id = u.user_id AND ra.invitation_id = inv.invitation_id
                INNER JOIN ludus_reviews_answer_detail_diagnostico rd 
                    ON rd.reviews_answer_id = ra.reviews_answer_id
                WHERE la.tipo = 'Evaluacion Diagnostico'
                    AND rd.result = 'SI'
                GROUP BY r.review
                ORDER BY r.date_edition DESC
                LIMIT 1
            ), '') AS evaluacionDiagnostico,
            IFNULL((SELECT lcas.comentario 
                    FROM ludus_comentarios_asistencia lcas 
                    INNER JOIN ludus_schedule ls ON lcas.schedule_id = ls.schedule_id
                    WHERE lcas.inv_id = inv.invitation_id 
                        AND lcas.user_id = u.user_id 
                        AND lcas.schedule_id = ls.schedule_id), '') AS observacion,
            ROW_NUMBER() OVER (
                PARTITION BY u.user_id, co.course_id
                ORDER BY 
                    more.score DESC,
                    CASE 
                        WHEN inv.status_id = 2 AND more.score IS NOT NULL THEN 1
                        WHEN inv.status_id = 2 THEN 2
                        WHEN inv.status_id = 3 THEN 3
                        ELSE 4
                    END,
                    sch.start_date DESC
            ) AS rn
        FROM ludus_invitation inv
        INNER JOIN ludus_schedule sch ON sch.schedule_id = inv.schedule_id
        INNER JOIN ludus_livings li ON li.living_id = sch.living_id
        INNER JOIN ludus_modules mo ON sch.module_id = mo.module_id
        INNER JOIN ludus_courses co ON mo.course_id = co.course_id $condicionCursoPais
        INNER JOIN ludus_users u ON u.user_id = inv.user_id
        INNER JOIN ludus_charges_users lcu ON lcu.user_id = u.user_id
        INNER JOIN ludus_charges lc ON lc.charge_id = lcu.charge_id
        INNER JOIN ludus_headquarters h ON u.headquarter_id = h.headquarter_id
        INNER JOIN ludus_dealers d ON h.dealer_id = d.dealer_id
        left JOIN ludus_areas a ON h.area_id = a.area_id
        left JOIN ludus_zone z ON a.zone_id = z.zone_id
        INNER JOIN ludus_region lr ON lr.region_id = u.pais
        LEFT JOIN ludus_modules_results_usr more ON more.invitation_id = inv.invitation_id
        INNER JOIN ludus_users t ON t.user_id = sch.teacher_id
        WHERE $filtros
    )
    SELECT *
    FROM sesiones_filtradas
    WHERE rn = 1;
    ";
    return DB::query($query);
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

    $course_id = $course_id == '' ? '' : " AND sch.course_id = $course_id ";
    $paisid = $pais_id == 'todos' ? '' : " AND u.pais = $pais_id ";
     $condicionCursoPais = ($pais_id == 'todos') 
    ? '' 
    : " AND (co.pais_id = '0' OR FIND_IN_SET($pais_id, co.pais_id)) ";

    $year = (int)$datatime_curso;
    $mes_inicial = (int)$mes_inicio;
    $mes_final = (int)$mes_final;

    if ($mes_inicial > $mes_final) {
        $fecha_inicio = date("Y-m-d", strtotime("$year-$mes_inicial-01")); 
        $fecha_final = date("Y-m-d", strtotime(($year + 1) . "-$mes_final-30"));
    } else {
        $fecha_inicio = date("Y-m-d", strtotime("$year-$mes_inicial-01"));
        $fecha_final = date("Y-m-d", strtotime("$year-$mes_final-30"));
    }

    $fechaCondicion = "sch.start_date BETWEEN '$fecha_inicio' AND '$fecha_final'";
    $filtros = "$fechaCondicion $course_id $paisid
                AND u.status_id = 1
                AND d.status_id = 1
                AND sch.status_id = 1";

    if ($rol2 == 'true') {
        $filtros = "d.dealer_id = $dealer_id AND " . $filtros;
    }

    $query = "WITH sesiones_filtradas AS (
        SELECT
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
            t.first_name AS nom_instructor,
            t.last_name AS ape_instructor,
            sch.inscriptions,
            sch.start_date,
            sch.end_date,
            li.living,
            more.score,
            d.dealer,
            inv.status_id,
            lr.region AS pais,
            lc.charge AS charge,
            u.user_id,
            IFNULL((
                SELECT IFNULL(lau.resultado, '0')
                FROM ludus_modules_activities lma
                LEFT JOIN ludus_activities_schedule las 
                    ON lma.activity_id = las.activity_id AND las.schedule_id = sch.schedule_id
                LEFT JOIN ludus_activities_user lau 
                    ON las.activity_schedule_id = lau.activity_schedule_id AND lau.user_id = u.user_id
                WHERE lma.module_id = mo.module_id
                    AND (lma.tipo = 'Evaluacion' OR lma.tipo = 'Evaluacion Final')
                    AND lma.porcentaje > 0
                ORDER BY lma.porcentaje DESC
                LIMIT 1
            ), ' ') AS evaluacionFinal,
            IFNULL((
                SELECT 
                    ROUND(COUNT(rd.result) * (100.0 / r.cant_question))
                FROM ludus_reviews r
                INNER JOIN ludus_modules_activities la ON r.review_id = la.review_id
                INNER JOIN ludus_reviews_answer_diagnosticos ra 
                    ON ra.review_id = r.review_id AND ra.user_id = u.user_id AND ra.invitation_id = inv.invitation_id
                INNER JOIN ludus_reviews_answer_detail_diagnostico rd 
                    ON rd.reviews_answer_id = ra.reviews_answer_id
                WHERE la.tipo = 'Evaluacion Diagnostico'
                    AND rd.result = 'SI'
                GROUP BY r.review
                ORDER BY r.date_edition DESC
                LIMIT 1
            ), '') AS evaluacionDiagnostico,
            IFNULL((
                SELECT lcas.comentario
                FROM ludus_comentarios_asistencia lcas
                INNER JOIN ludus_schedule ls ON lcas.schedule_id = ls.schedule_id
                WHERE lcas.inv_id = inv.invitation_id 
                    AND lcas.user_id = u.user_id 
                    AND lcas.schedule_id = ls.schedule_id
            ), '') AS observacion,
            ROW_NUMBER() OVER (
                PARTITION BY u.user_id, co.course_id
                ORDER BY 
                    more.score DESC,
                    CASE 
                        WHEN inv.status_id = 2 AND more.score IS NOT NULL THEN 1
                        WHEN inv.status_id = 2 THEN 2
                        WHEN inv.status_id = 3 THEN 3
                        ELSE 4
                    END,
                    sch.start_date DESC
            ) AS rn
        FROM ludus_invitation inv
        INNER JOIN ludus_schedule sch ON sch.schedule_id = inv.schedule_id
        INNER JOIN ludus_livings li ON li.living_id = sch.living_id
        INNER JOIN ludus_modules mo ON sch.module_id = mo.module_id
       INNER JOIN ludus_courses co ON mo.course_id = co.course_id $condicionCursoPais
        INNER JOIN ludus_users u ON u.user_id = inv.user_id
        INNER JOIN ludus_charges_users lcu ON lcu.user_id = u.user_id
        INNER JOIN ludus_charges lc ON lc.charge_id = lcu.charge_id
        INNER JOIN ludus_headquarters h ON u.headquarter_id = h.headquarter_id
        INNER JOIN ludus_dealers d ON h.dealer_id = d.dealer_id
        left JOIN ludus_areas a ON h.area_id = a.area_id
        left JOIN ludus_zone z ON a.zone_id = z.zone_id
        INNER JOIN ludus_region lr ON lr.region_id = u.pais
        LEFT JOIN ludus_modules_results_usr more ON more.invitation_id = inv.invitation_id
        INNER JOIN ludus_users t ON t.user_id = sch.teacher_id
        WHERE $filtros
    )
    SELECT *
    FROM sesiones_filtradas
    WHERE rn = 1;
    ";

    return DB::query($query);
}

}
