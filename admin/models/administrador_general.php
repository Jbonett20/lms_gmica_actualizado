<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

class Cursos_pro {
    public static function listarCursos($cargo,$level) {
        include_once('../../config/database.php');
        include_once('../../config/config.php');
    
        session_start();
        $DataBase_Acciones = new Database();
        $usuario = $_SESSION['idUsuario'];
    
    
    
        $query_sql = "SELECT DISTINCT 
                    c.*, 
                    ls.schedule_id,
                    ls.finalizado,
                    ls.calificado,
                    ls.calificacion_curso,
                    ls.start_date,
                    ls.end_date,
                    i.invitation_id,
                    lm.module_id,
                    
                    -- Verificar si existen actividades en el módulo
                    CASE 
                        WHEN (SELECT COUNT(*) FROM ludus_modules_activities WHERE module_id = lm.module_id) > 0 THEN 'SI'
                        ELSE 'NO'
                    END AS actividades,

                    -- Verificar si existen videos en la biblioteca
                    CASE 
                        WHEN (SELECT COUNT(*) FROM ludus_library_videos WHERE schedule_id = ls.schedule_id) > 0 THEN '1'
                        ELSE '0'
                    END AS videoCargado,

                    -- Verificar si existe asignación en la invitación
                    CASE 
                        WHEN (SELECT COUNT(*) FROM ludus_invitation WHERE schedule_id = ls.schedule_id) > 0 THEN '1'
                        ELSE '0'
                    END AS asignacion,
                        -- Verificar el tipo de curso es VCT o ILT y si tiene actividades
                    CASE 
                        WHEN (SELECT COUNT(*) FROM ludus_modules_activities WHERE module_id = lm.module_id) = 0 AND (c.type='VCT' OR c.type='ILT' ) THEN 'SI'
                        ELSE 'NO'
                    END AS urlCalificado
                    
                FROM 
                    ludus_courses c
                INNER JOIN 
                    ludus_charges_courses lch ON c.course_id = lch.course_id
                LEFT JOIN 
                    ludus_schedule ls ON c.course_id = ls.course_id
                INNER JOIN 
                    ludus_modules lm ON c.course_id = lm.course_id
                LEFT JOIN 
                    ludus_invitation i ON ls.schedule_id = i.schedule_id -- Asumiendo que esta relación es correcta
                WHERE 
                    lch.charge_id = $cargo 
                    AND lch.level_id = $level 
                    AND c.status_id = 1
                    GROUP BY ls.schedule_id
                ";
        $Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
        /* print_r($query_sql); */
        unset($DataBase_Acciones);
        return $Rows_config;
    }
  
       
}
?>
