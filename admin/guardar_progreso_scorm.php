<?php
/**
 * Guardar Progreso SCORM en Base de Datos
 * Guarda y actualiza datos en ludus_activities_user
 */
session_start();
header('Content-Type: application/json');

// Verificar sesión
if (!isset($_SESSION['idUsuario'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

require_once('../config/init_db.php');

try {
    DB::$encoding = 'utf8';
    $user_id = $_SESSION['idUsuario'];
    
    // Recibir datos
    $elemento = isset($_POST['elemento']) ? $_POST['elemento'] : '';
    $valor = isset($_POST['valor']) ? $_POST['valor'] : '';
    $activity_schedule_id = isset($_POST['activity_schedule_id']) ? intval($_POST['activity_schedule_id']) : 0;
    
    if ($activity_schedule_id == 0) {
        throw new Exception('ID de actividad no válido');
    }
    
    // Log para debugging
    error_log("SCORM Data: user_id=$user_id, activity=$activity_schedule_id, elemento=$elemento, valor=$valor");
    
    // Verificar si existe el registro
    $existe = DB::queryFirstRow("
        SELECT activities_user_id, resultado, comentarios 
        FROM ludus_activities_user 
        WHERE user_id = %i AND activity_schedule_id = %i
    ", $user_id, $activity_schedule_id);
    
    // Obtener module_result_usr_id mediante las relaciones correctas
    $module_result = DB::queryFirstRow("
        SELECT mr.module_result_usr_id 
        FROM ludus_activities_schedule acs
        INNER JOIN ludus_invitation inv ON acs.schedule_id = inv.schedule_id AND inv.user_id = %i
        INNER JOIN ludus_modules_results_usr mr ON mr.invitation_id = inv.invitation_id
        WHERE acs.activity_schedule_id = %i
        LIMIT 1
    ", $user_id, $activity_schedule_id);
    
    $module_result_usr_id = $module_result ? $module_result['module_result_usr_id'] : 0;
    
    // Preparar datos según el tipo de elemento SCORM
    $datos_scorm = [];
    $score = 0;
    $estado_completo = '';
    
    // SCORM 1.2
    if ($elemento == 'cmi.core.score.raw' || $elemento == 'cmi.score.raw') {
        $score = floatval($valor);
    }
    if ($elemento == 'cmi.core.lesson_status' || $elemento == 'cmi.completion_status') {
        $estado_completo = $valor; // completed, incomplete, passed, failed, etc.
    }
    
    // SCORM 2004
    if ($elemento == 'cmi.score.scaled') {
        $score = floatval($valor) * 100; // Convertir de 0-1 a 0-100
    }
    if ($elemento == 'cmi.success_status') {
        $estado_completo = $valor;
    }
    
    // Guardar en array para el campo comentarios (JSON)
    if ($existe) {
        // Decodificar comentarios existentes
        $comentarios = json_decode($existe['comentarios'], true);
        if (!is_array($comentarios)) {
            $comentarios = [];
        }
    } else {
        $comentarios = [];
    }
    
    // Actualizar el campo específico
    $comentarios[$elemento] = $valor;
    $comentarios['last_update'] = date('Y-m-d H:i:s');
    
    $comentarios_json = json_encode($comentarios, JSON_UNESCAPED_UNICODE);
    
    if ($existe) {
        // ACTUALIZAR registro existente
        $update_data = ['date_edition' => date('Y-m-d H:i:s')];
        
        // Solo actualizar score si viene un score válido
        if ($score > 0) {
            $update_data['resultado'] = $score;
        }
        
        // Siempre actualizar comentarios
        $update_data['comentarios'] = $comentarios_json;
        
        DB::update('ludus_activities_user', $update_data, 
            "activities_user_id=%i", $existe['activities_user_id']);
        
        echo json_encode([
            'success' => true,
            'action' => 'update',
            'score' => $score,
            'estado' => $estado_completo,
            'elemento' => $elemento
        ]);
        
    } else {
        // CREAR nuevo registro
        DB::insert('ludus_activities_user', [
            'user_id' => $user_id,
            'activity_schedule_id' => $activity_schedule_id,
            'module_result_usr_id' => $module_result_usr_id,
            'resultado' => $score,
            'intentos' => 1,
            'comentarios' => $comentarios_json,
            'archivo' => '',
            'date_edition' => date('Y-m-d H:i:s'),
            'coments_teacher' => '',
            'date_teacher' => date('Y-m-d H:i:s'),
            'realizado' => '1',
            'teacher_id' => 0
        ]);
        
        echo json_encode([
            'success' => true,
            'action' => 'insert',
            'score' => $score,
            'estado' => $estado_completo,
            'elemento' => $elemento
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    error_log("Error guardando SCORM: " . $e->getMessage());
    echo json_encode([
        'error' => true,
        'message' => $e->getMessage()
    ]);
}
?>
