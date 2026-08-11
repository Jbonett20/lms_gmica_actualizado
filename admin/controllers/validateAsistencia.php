<?php
require_once '../models/validateAsistencia.php';

$method = $_SERVER['REQUEST_METHOD'];

header('Content-Type: application/json'); 

switch ($method) {
    case 'POST':
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        if (!isset($data['scheduleId'])) {
            echo json_encode(['success' => false, 'message' => 'ID de horario no recibido']);
            exit;
        }

        $scheduleId = $data['scheduleId'];
        $invitacion = validateAsistencia::verificarAsig($scheduleId);

        if ($invitacion && $invitacion['status_id'] == 2) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Método no permitido']);
        break;
}


