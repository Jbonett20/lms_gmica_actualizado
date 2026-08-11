<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
class ReporteEncuestas
{

    public static function getEncuestas()
    {
        try {
            require_once(__DIR__ . '/../../config/init_db.php');


            $query = "SELECT * FROM ludus_encuestas where status_id =1";
            $datos = DB::query($query);

            return $datos;
        } catch (Exception $e) {
            throw new Exception("Error al consultar", $e->getMessage());
        }
    }
    public function getCursos($encustaid)
    {
        try {
            include_once('../../config/init_db.php');
            $res = [];
            $query = "SELECT lec.course_id,c.course,c.type FROM ludus_encuestas e 
							INNER JOIN ludus_encuestas_courses lec ON e.encuesta_id = lec.encuesta_id
							INNER JOIN ludus_courses c ON lec.course_id =c.course_id
							where e.status_id =1 AND e.encuesta_id = $encustaid 
							GROUP BY c.course_id";
            $datos = DB::query($query);

            if (!empty($datos)) {

                $querypaises = "SELECT r.region_id, r.region FROM ludus_region r 
									WHERE r.status_id = 1
									GROUP BY r.region_id";
                $TotalPaises = db::query($querypaises);
                (!empty($TotalPaises)) ? $res['paises'] = $TotalPaises : $res['paises'] = [];
                $res['Succes'] = true;
                $res['msg'] = 'Consulta exitosa';
                $res['cursos'] = $datos;
            } else {
                $res['Succes'] = false;
                $res['msg'] = 'Error en la consulta';
                $res['cursos'] = [];
            }


            return  $res;
        } catch (Exception $e) {
            throw new Exception("Error al consultar", $e->getMessage());
        }
    }
    public function getPaises()
    {
        include_once('../config/init_db.php');
        $query = "SELECT * FROM ludus_region WHERE status_id = 1";
        $Rows_config = DB::query($query);
        return $Rows_config;
    }


    public static function getReporte($p)
    {
        extract($p);

        include_once('../../config/init_db.php');

        if (!isset($encuesta_id) || empty($encuesta_id)) {
            return [];
        }

        $filtros = "WHERE en.encuesta_id = $encuesta_id";

        // Filtro por país si no es 'todos'
        if ($paisId !== 'todos') {
            $filtros .= " AND u.pais = $paisId";
        }

        // Filtro por curso si no es 'todos'
        if ($cursoId !== 'todos') {
            $filtros .= " AND enres.course_id = $cursoId";
        }

        $query = "SELECT DISTINCT
                en.encuesta, 
                enpre.encuesta_pregunta, 
                enres.puntaje, 
                enres.creacion, 
                d.dealer, 
                h.headquarter, 
                u.user_id,
                u.first_name, 
                u.last_name, 
                u.identification, 
                concat(lut.first_name,' ',lut.last_name) profesor,
                lr.region,
                MAX(enres.puntaje) AS puntaje,
                MAX(enres.creacion) AS ultima_respuesta,
                lc.course, 
                GROUP_CONCAT(DISTINCT lch.charge ORDER BY lch.charge SEPARATOR ', ') AS user_charges
            FROM ludus_encuestas_respuestas_usuarios enres
            LEFT JOIN ludus_courses lc ON lc.course_id = enres.course_id
            LEFT JOIN ludus_schedule ls ON ls.schedule_id = enres.schedule_id
            LEFT JOIN ludus_users lut ON lut.user_id = ls.teacher_id
            INNER JOIN ludus_encuestas_preguntas enpre ON enres.encuesta_pregunta_id = enpre.encuesta_pregunta_id
            INNER JOIN ludus_encuestas en ON enres.encuesta_id = en.encuesta_id
            INNER JOIN ludus_users u ON u.user_id = enres.user_id
            INNER JOIN ludus_charges_users lchu ON u.user_id = lchu.user_id
            INNER JOIN ludus_charges lch ON lchu.charge_id = lch.charge_id
            INNER JOIN ludus_headquarters h ON h.headquarter_id = enres.headquarter_id
            INNER JOIN ludus_dealers d ON d.dealer_id = enres.dealer_id
            LEFT JOIN ludus_users u2 ON u2.user_id = enres.teacher_id
            INNER JOIN ludus_region lr ON u.pais = lr.region_id
            $filtros
            GROUP BY en.encuesta, enpre.encuesta_pregunta, u.user_id
            ORDER BY enres.creacion DESC";

        $Rows_config = DB::query($query);

        return $Rows_config;
    }
    public static function getReporteExcel($encuesta_id, $paisId, $cursoId)
    {
        include_once('../config/init_db.php');

        if (!isset($encuesta_id) || empty($encuesta_id)) {
            return [];
        }

        $filtros = "WHERE en.encuesta_id = $encuesta_id";

        // Filtro por país si no es 'todos'
        if ($paisId !== 'todos') {
            $filtros .= " AND u.pais = $paisId";
        }

        // Filtro por curso si no es 'todos'
        if ($cursoId !== 'todos') {
            $filtros .= " AND enres.course_id = $cursoId";
        }

        $queryOld = "SELECT DISTINCT
                        en.encuesta, 
                        enpre.encuesta_pregunta, 
                        enres.puntaje, 
                        enres.creacion, 
                        d.dealer, 
                        h.headquarter, 
                        u.user_id,
                        u.first_name, 
                        u.last_name, 
                        u.identification, 
                        concat(lut.first_name,' ',lut.last_name) profesor,
                        lr.region,
                        MAX(enres.puntaje) AS puntaje,
                        MAX(enres.creacion) AS ultima_respuesta,
                        lc.course, 
                        GROUP_CONCAT(DISTINCT lch.charge ORDER BY lch.charge SEPARATOR ', ') AS user_charges
                    FROM ludus_encuestas_respuestas_usuarios enres
                    LEFT JOIN ludus_courses lc ON lc.course_id = enres.course_id
                    LEFT JOIN ludus_schedule ls ON ls.schedule_id = enres.schedule_id
                    LEFT JOIN ludus_users lut ON lut.user_id = ls.teacher_id
                    INNER JOIN ludus_encuestas_preguntas enpre ON enres.encuesta_pregunta_id = enpre.encuesta_pregunta_id
                    INNER JOIN ludus_encuestas en ON enres.encuesta_id = en.encuesta_id
                    INNER JOIN ludus_users u ON u.user_id = enres.user_id
                    INNER JOIN ludus_charges_users lchu ON u.user_id = lchu.user_id
                    INNER JOIN ludus_charges lch ON lchu.charge_id = lch.charge_id
                    INNER JOIN ludus_headquarters h ON h.headquarter_id = enres.headquarter_id
                    INNER JOIN ludus_dealers d ON d.dealer_id = enres.dealer_id
                    LEFT JOIN ludus_users u2 ON u2.user_id = enres.teacher_id
                    INNER JOIN ludus_region lr ON u.pais = lr.region_id
                    $filtros
                    GROUP BY en.encuesta, enpre.encuesta_pregunta, u.user_id
                    ORDER BY enres.creacion DESC";

        $query ="SELECT DISTINCT
                    en.encuesta,
                    upper(enpre.encuesta_pregunta) AS encuesta_pregunta,
                    enres.creacion,
                    upper(d.dealer) AS dealer,
                    upper(h.headquarter) AS headquarter,
                    u.user_id,
                    upper(u.first_name) AS first_name,
                    upper(u.last_name) AS last_name,
                    u.identification,
                    COALESCE(
                        MAX(upper(CONCAT(u2.first_name, ' ', u2.last_name))), 
                        MAX(upper(CONCAT(u3.first_name, ' ', u3.last_name))),
                        'Sin Profesor'
                    ) AS profesor,
                    upper(lr.region) AS region,
                    MAX(enres.puntaje) AS puntaje,
                    MAX(enres.creacion) AS ultima_respuesta,
                    lc.course,
                    GROUP_CONCAT(
                        DISTINCT lch.charge
                        ORDER BY lch.charge SEPARATOR ', '
                    ) AS user_charges
                FROM
                    ludus_encuestas_respuestas_usuarios enres
                LEFT JOIN ludus_courses lc ON
                    lc.course_id = enres.course_id
                INNER JOIN ludus_encuestas_preguntas enpre ON
                    enres.encuesta_pregunta_id = enpre.encuesta_pregunta_id
                INNER JOIN ludus_encuestas en ON
                    enres.encuesta_id = en.encuesta_id
                INNER JOIN ludus_users u ON
                    u.user_id = enres.user_id
                INNER JOIN ludus_charges_users lchu ON
                    u.user_id = lchu.user_id
                INNER JOIN ludus_charges lch ON
                    lchu.charge_id = lch.charge_id
                INNER JOIN ludus_headquarters h ON
                    h.headquarter_id = enres.headquarter_id
                INNER JOIN ludus_dealers d ON
                    d.dealer_id = enres.dealer_id
                LEFT JOIN ludus_users u2 ON
                    u2.user_id = enres.teacher_id
                LEFT JOIN ludus_schedule sch ON 
                    sch.schedule_id = enres.schedule_id
                LEFT JOIN ludus_users u3 ON 
                    u3.user_id = sch.teacher_id
                INNER JOIN ludus_region lr ON
                    u.pais = lr.region_id
                $filtros
                GROUP BY
                    en.encuesta,
                    enpre.encuesta_pregunta,
                    u.user_id,
                    enres.schedule_id,
                    enres.creacion,
                    d.dealer,
                    h.headquarter,
                    u.first_name,
                    u.last_name,
                    u.identification,
                    lr.region,
                    lc.course";

        $Rows_config = DB::query($query);

        return $Rows_config;
    }
}
