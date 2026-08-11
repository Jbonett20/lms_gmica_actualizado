<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

class Consultar {

    public static function verificar()
{
    include_once('../config/database.php');
    include_once('../config/config.php');
    DB::$encoding = 'utf8';
    @session_start();

    $user_id = (int)$_SESSION['idUsuario'];
    $validate = true; // Assume validation is true unless proven otherwise
    $data = '';

    // Query to get courses and schedule information
    $query = "SELECT 
                co.course_id, 
                co.course,
                co.type, 
                sch.schedule_id,
                sch.finalizado
              FROM 
                ludus_activities_schedule aces
                INNER JOIN ludus_modules_activities moac ON aces.activity_id = moac.activity_id
                INNER JOIN ludus_invitation ins ON aces.schedule_id = ins.schedule_id
                INNER JOIN ludus_schedule sch ON aces.schedule_id = sch.schedule_id
                INNER JOIN ludus_modules mo ON sch.module_id = mo.module_id
                INNER JOIN ludus_courses co ON co.course_id = mo.course_id
                LEFT JOIN ludus_activities_user actus ON actus.activity_schedule_id = aces.activity_schedule_id
                  AND actus.user_id = $user_id
              WHERE 
                ins.user_id = $user_id 
                AND co.status_id = 1 
                AND sch.status_id = 1 
                AND sch.finalizado =1
                AND sch.start_date<=CURRENT_TIMESTAMP
                AND sch.calificacion_curso != 2
                AND (
                    (co.type = 'MFR' AND sch.finalizado = 1)
                    OR (co.type != 'MFR')
                )
              GROUP BY 
                co.course_id, 
                co.course, 
                co.type, 
                sch.schedule_id, 
                sch.finalizado
              ORDER BY 
                aces.desde DESC, 
                mo.module_id ASC, 
                moac.orden ASC";

    $cursos = DB::query($query);

    foreach ($cursos as $curso) {
        $schedule_id = (int)$curso['schedule_id'];

        // Get all activities for the schedule
        $activities_query = "
            SELECT 
                las.activity_schedule_id 
            FROM 
                ludus_activities_schedule las
            WHERE 
                las.schedule_id = $schedule_id
        ";
        $activities = DB::query($activities_query);

        // Get completed activities
        $completed_activities_query = "
            SELECT DISTINCT actus.activity_schedule_id
            FROM ludus_activities_user actus
            JOIN ludus_activities_schedule actsched
                ON actus.activity_schedule_id = actsched.activity_schedule_id
            WHERE actus.user_id = $user_id
            AND actsched.schedule_id = $schedule_id";
           
        $completed_activities = DB::query($completed_activities_query);

        $total_activities = count($activities);
        $completed_count = count($completed_activities);
        
        // Determine if all activities are completed
        if ($total_activities !== $completed_count) {
            $validate = false; // Set to false if any activity is pending
            break; // Exit the loop if any schedule has pending activities
        }
    }

    // Return the appropriate message based on the validation result
    if ($validate) {
        $data = "<b style='color:#000'>TE FELICITAMOS POR TU PUNTUALIDAD EN LA REALIZACIÓN DE TUS ACTIVIDADES. ¡ESTÁS AL DÍA!</b>";
    } else {
        $data = "<b style='color:#F53309'>SE TE INFORMA QUE TIENES ACTIVIDADES PENDIENTES POR REALIZAR</b>";
    }

    return $data;
}

}
