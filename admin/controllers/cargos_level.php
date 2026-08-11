<?php 
$method = $_SERVER['REQUEST_METHOD'];
switch ($method) {
    case 'POST':
        include_once('../models/cargos_level.php');
        
        switch ($_POST['opcn']) {   
            case 'listar':
                $chargeId = $_POST['id_charges'];
                $respuesta = charges_level::listar($chargeId);
                echo json_encode($respuesta);
                break;            

            case 'establecer':
                $respuesta = charges_level::establecer($_POST['data']);
                echo json_encode($respuesta);
                break;
           }
           break;
}
?>
