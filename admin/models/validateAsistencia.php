<?php
include_once("../../config/init_db.php");
@session_start();

class validateAsistencia
{
    public static function ver($tipo, $activity_schedule_id)
    {
        DB::$encoding = 'utf8';
        $userid = $_SESSION['idUsuario'];

        // Solo se valida asistencia si el tipo es "VCT" o "ILT"
        if ($tipo === "VCT" || $tipo === "ILT") {
            $actividad = DB::queryFirstRow(
                "SELECT schedule_id FROM ludus_activities_schedule WHERE activity_schedule_id = %i",
                $activity_schedule_id
            );

            if ($actividad) {
                $scheduleId = $actividad['schedule_id'];

                $datos = DB::query(
                    "SELECT status_id FROM ludus_invitation WHERE schedule_id = %s AND user_id = %i",
                    $scheduleId,
                    $userid
                );

                // Revisar si al menos uno tiene status_id = 2
                if (!empty($datos)) {
                    foreach ($datos as $fila) {
                        if ($fila['status_id'] == 2) {
                            return 2; // asistió
                        }
                    }
                    return 0; // no asistió
                }
            }

            return 0; // no hay actividad o invitación
        }

        // Para otros tipos de actividad se considera asistido por defecto
        return 2;
    }

    public static function verificarAsig($scheduleId) {
        DB::$encoding = 'utf8';
        $userid = $_SESSION['idUsuario'];
    
        return DB::queryFirstRow(
            "SELECT status_id FROM ludus_invitation WHERE schedule_id = %i AND user_id = %i",
            $scheduleId,
            $userid
        );
    }
    
}
