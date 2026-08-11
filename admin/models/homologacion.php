<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
class Usuariosh
{



    public static function mostrarUsuario()
    {
        include_once('../config/init_db.php');
        DB::$encoding = 'utf8';


        $resultado = DB::query("SELECT u.*, r.rol 
                                FROM eb_usuarios u
                                INNER JOIN eb_roles r ON u.rolid = r.rolid
                            ");

        return $resultado;
    }

    public static function listarUsuarios($courseId)
{
    include_once('../../config/init_db.php');
    DB::$encoding = 'utf8';

    // Obtener el módulo relacionado al curso
    $moduloId = DB::queryFirstField(
        "SELECT module_id FROM ludus_modules WHERE course_id = %i LIMIT 1",
        $courseId
    );

    // Obtener todos los charge_id relacionados al curso
    $chargeIds = DB::queryFirstColumn(
        "SELECT charge_id FROM ludus_charges_courses WHERE course_id = %i",
        $courseId
    );

    if (empty($chargeIds)) {
        return [];
    }

    // Buscar usuarios que tengan alguno de esos cargos y que no tengan resultados en el módulo
    $resultado = DB::query("SELECT DISTINCT u.user_id, u.first_name, u.last_name,u.pais,reg.region
                            FROM ludus_users u
                            INNER JOIN ludus_charges_users cu ON cu.user_id = u.user_id
                            LEFT JOIN ludus_modules_results_usr r 
                            ON u.user_id = r.user_id AND r.module_id = %i
                            inner JOIN ludus_region reg ON u.pais = reg.region_id
                            WHERE cu.charge_id IN %li AND (r.score<100 OR r.score IS NULL) AND u.status_id=1
                            ORDER BY u.last_name, u.first_name
                        ", $moduloId, $chargeIds);

    return $resultado;
}


    public static function asignarUsuariosAModulo($invitationId, $usuarios)
    {
        include_once('../../config/init_db.php');
        DB::$encoding = 'utf8';

        // Buscar module_id relacionado con el invitation_id
        $modulo = DB::queryFirstField(
            'SELECT module_id FROM ludus_modules WHERE course_id = %i LIMIT 1',
            $invitationId
        );

        if (!$modulo) {
            return ['status' => 'error', 'mensaje' => 'No se encontró el módulo para esta invitación.'];
        }

        // Procesar cada usuario
        foreach ($usuarios as $userId) {
            // Verificar si el usuario ya tiene registros en este módulo
            $registroExistente = DB::queryFirstRow(
                'SELECT module_result_usr_id, invitation_id FROM ludus_modules_results_usr 
                WHERE user_id = %i AND module_id = %i 
                ORDER BY date_creation DESC 
                LIMIT 1',
                $userId, $modulo
            );

            if ($registroExistente) {
                // Si existe, actualizar el registro más reciente
                DB::update('ludus_modules_results_usr', [
                    'score' => 100,
                    'approval' => 'SI',
                ], 'module_result_usr_id=%i', $registroExistente['module_result_usr_id']);

                // Actualizar el status_id de la invitación relacionada si existe
                if (!empty($registroExistente['invitation_id']) && $registroExistente['invitation_id'] > 0) {
                    DB::update('ludus_invitation', [
                        'status_id' => 2
                    ], 'invitation_id=%i AND user_id=%i', $registroExistente['invitation_id'], $userId);
                }
            } else {
                // Si no existe, insertar un nuevo registro
                DB::insert('ludus_modules_results_usr', [
                    'user_id' => $userId,
                    'module_id' => $modulo,
                    'score' => 100,
                    'approval' => 'SI',
                    'invitation_id' => 0,
                    'date_creation' => date('Y-m-d H:i:s'),
                    'status_id' => 5,
                    'score_review' => 0,
                    'score_waybill' => 0,
                    'score_evaluation' => 0,
                    'creator' => 2,
                    'editor_ev' => 0
                ]);
            }
        }

        return ['status' => 'ok', 'mensaje' => 'Usuarios asignados correctamente.'];
    }

    public static function listarHomologados($courseId)
    {
        include_once('../../config/init_db.php');
        DB::$encoding = 'utf8';

        // Obtener el módulo asociado
        $moduloId = DB::queryFirstField(
            "SELECT module_id FROM ludus_modules WHERE course_id = %i LIMIT 1",
            $courseId
        );

        if (!$moduloId) {
            return []; // Sin módulo = sin resultados
        }

        // Obtener usuarios con status_id = 5 para ese módulo
        $resultado = DB::query("SELECT 
                                CONCAT(u.first_name, ' ', u.last_name) AS nombre,
                                u.identification,
                                u.email
                            FROM ludus_modules_results_usr r
                            INNER JOIN ludus_users u ON r.user_id = u.user_id
                            WHERE r.module_id = %i AND r.status_id = 5
    ", $moduloId);

        return $resultado;
    }
}
