<?php


class charges_level_con
{
    public static function listar($chargeId, $nivel)
    {
        include_once('../../config/init_db.php');
        @session_start();
        DB::$encoding = 'utf8';
        $idQuien = $_SESSION['idUsuario'];

        // Captura el level_id basado en el nivel proporcionado
        $levelid = 0;
        switch ($nivel) {
            case 'NIVEL 1':
                $levelid = 4;
                break;
            case 'NIVEL 2':
                $levelid = 3; 
                break;
            case 'NIVEL 3':
                $levelid = 2; 
                break;
            case 'NIVEL 4':
                $levelid = 1; 
                break;
            case 'NIVEL 5':
                $levelid = 5; 
                break;
            default:
                $levelid = 0; 
                break;
        }

        // Obtengo todos los cursos por su trayectoria y su nivel
        $query_sql = "SELECT DISTINCT
            c.course_id, c.course, c.type, c.date_creation, c.newcode
        FROM
            ludus_charges_courses cc,
            ludus_courses c
        WHERE
            cc.charge_id = $chargeId 
            AND cc.level_id = $levelid 
            AND cc.course_id = c.course_id 
            AND c.course NOT LIKE '%error%'
            AND c.status_id =1
        ORDER BY
            cc.level_id ASC";
           

        $cursoAll = DB::query($query_sql);

        // Consulta para obtener los resultados de los cursos programados
        $query = "SELECT DISTINCT 
            c.course_id, re.score, re.date_creation AS fecha, ls.calificacion_curso
        FROM  
            ludus_charges_courses cc
        JOIN ludus_courses c ON
            cc.course_id = c.course_id
        JOIN ( 
            SELECT 
                m_r.course_id, 
                tm.date_creation, 
                AVG(tm.score) AS score 
            FROM 
                ludus_modules m_r
            LEFT JOIN (
                SELECT 
                    module_id, 
                    date_creation,  
                    MAX(score) AS score  
                FROM  
                    ludus_modules_results_usr 
                WHERE 
                    user_id = '$idQuien'
                GROUP BY
                    module_id
            ) AS tm ON m_r.module_id = tm.module_id
            GROUP BY
                m_r.course_id
        ) AS re ON
            cc.course_id = re.course_id
        JOIN ludus_level l ON
            cc.level_id = l.level_id
        LEFT JOIN ludus_schedule ls ON
            ls.course_id = c.course_id
        WHERE
            cc.charge_id = '$chargeId' 
            AND l.level = '$nivel' 
            AND re.date_creation IS NOT NULL 
            AND ls.status_id != 2
            AND ls.calificacion_curso = 2
            AND c.course NOT LIKE '%error%'
        ORDER BY
            cc.level_id ASC, c.course_id";
        $cursosProgramados = DB::query($query);
        foreach ($cursoAll as &$curso) {
            foreach ($cursosProgramados as $programado) {
                if ($curso['course_id'] === $programado['course_id']) {
                    $curso['score'] = $programado['score'];
                    $curso['fecha'] = $programado['fecha'];
                    $curso['calificacion_curso'] = $programado['calificacion_curso'];
                    break; 
                }
            }
        }
        return $cursoAll; 
    }
}
