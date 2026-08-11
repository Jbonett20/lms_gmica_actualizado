<?php 
$method = $_SERVER['REQUEST_METHOD'];
switch ($method) {
    case 'POST':
        include_once('../models/charges_level_con.php');
        
        switch ($_POST['opcn']) {   
            case 'consultar':
                $chargeId = $_POST['id_charges'];
                $nivel = $_POST['nivel'];
                $respuesta = charges_level_con::listar($chargeId,$nivel);
                echo json_encode($respuesta);
                break;            
           }
           break;
}
?>
