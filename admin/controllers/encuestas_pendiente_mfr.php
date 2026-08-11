<?php
// Validar si tiene encuesta pendiente
if (isset($_POST['opcn'])) {
    // Validar si 'schedule' y 'cursoid' están definidos en $_POST
    if (isset($_POST['schedule']) && isset($_POST['cursoid'])) {
        $schedule = $_POST['schedule'];
        $curso_id = $_POST['cursoid'];
        
        include_once('../models/encuestas_pendientes_mfr.php');
        
        // Asegurarse de que los valores no están vacíos
        if (!empty($curso_id) && !empty($schedule)) {
            $encuesta = Encuestas_pendientes::getEncuentas_pendientes_mfr($curso_id, $schedule);
            echo json_encode($encuesta);
        } else if($_POST['opcn']=="guardarEncuesta") {
            $encuesta = Encuestas_pendientes::guardarEncuesta($_POST);
            echo json_encode($encuesta);
        }
         }else{
            echo json_encode(['error' => 'Valores de curso_id o schedule vacíos']);
        }
    } 
    else if(isset($_POST) && $_POST['opcn']=="guardarEncuesta") {
        $encuesta = Encuestas_pendientes::guardarEncuesta($_POST);
        echo json_encode($encuesta);
    }
    else {
        echo json_encode(['error' => 'Claves schedule o cursoid no definidas en POST']);
    }

?>

