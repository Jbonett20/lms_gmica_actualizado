<?php
header('Content-Type: application/json');
if (isset($_POST['cursoID'])) {
    include_once('../models/progresoDetalle.php');
    $cursoID = $_POST['cursoID'];
    $response = progresCursosUser::progresoCurso($cursoID);
    echo json_encode($response);
} else {
    echo json_encode(['error' => 'cursoID no recibido']);
}
?>


