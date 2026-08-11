<?php
// Validar si tiene encuesta pendiente

if(isset($_GET)){
    include_once('models/encuestas_mfr.php');
    $schedule = $_GET['schedule'];
    $curso_id = $_GET['curso_id'];
    $encuesta = Encuestas_mfr::getEncuentas_pendientes_mfr($curso_id, $schedule);
}
?>

