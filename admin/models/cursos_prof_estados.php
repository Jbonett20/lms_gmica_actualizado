<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

class Cursos_pro {
    public static function listarCursos() {
        include_once('../../config/database.php');
        include_once('../../config/config.php');
    
        session_start();
        $DataBase_Acciones = new Database();
    
        $rolId = $_SESSION['id_rol'][0]['rol_id'];
        $usuario = $_SESSION['idUsuario'];
    
        if ($rolId == 1) {
            // Si el rol es 1, traer todos los cursos activos
            $condition = "ls.status_id = 1 
                AND c.status_id = 1 AND m.status_id = 1";
        } else {
            // Si el rol no es 1, traer solo los cursos del usuario logueado
            $condition = "ls.status_id = 1
                AND c.status_id = 1 AND m.status_id = 1
                AND ls.teacher_id = $usuario";
        }
    
        $query_sql = "SELECT 
            ls.*,
            c.course_id,
            c.course,
            c.type AS course_type,
            m.module_id,
            m.module,
            m.type,
            CASE 
                WHEN ls.finalizado = 1 AND ls.calificacion_curso = 2 THEN 'Cerrado'
                WHEN CURRENT_TIMESTAMP BETWEEN ls.start_date AND ls.end_date AND ls.calificacion_curso != 2  THEN 'En proceso'
                WHEN CURRENT_TIMESTAMP > ls.end_date AND ls.calificacion_curso < 2 THEN 'Vencido'
                WHEN CURRENT_TIMESTAMP < ls.start_date THEN 'Asignado'
                ELSE 'Sin estado'
            END AS estado,
            CASE
				WHEN CURRENT_TIMESTAMP < ls.start_date THEN 'green' 
				WHEN CURRENT_TIMESTAMP BETWEEN ls.start_date AND ls.end_date AND ls.calificacion_curso != 2  THEN 'blue' 
				WHEN ls.finalizado = 1 AND ls.calificacion_curso = 2 THEN 'grey' 
				WHEN CURRENT_TIMESTAMP > ls.end_date AND ls.calificacion_curso < 2 THEN 'red' 
				ELSE 'Sin color' -- Caso por defecto
				END AS color
        FROM 
            ludus_schedule ls
            INNER JOIN ludus_courses c ON ls.course_id = c.course_id
            INNER JOIN ludus_modules m ON ls.module_id = m.module_id  
        WHERE 
            $condition
        ORDER BY
            CASE 
                WHEN ls.finalizado = 1 AND ls.calificacion_curso = 0 THEN 1  -- Sin calificar
                WHEN ls.calificacion_curso <2 AND ls.end_date < CURRENT_DATE THEN  2  -- pasado de fecha
                WHEN ls.finalizado = 0 THEN 3                                    -- En proceso
                WHEN ls.finalizado = 1 AND ls.calificacion_curso = 2 THEN 4    -- Cerrado
            END";
        $Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query_sql);
        unset($DataBase_Acciones);
        return $Rows_config;
    }
    
}
?>
