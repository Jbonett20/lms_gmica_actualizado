<?php

require_once("../../config/database.php");


$method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
        case 'POST':
            include_once('../models/rep_asischat_vct.php');
            
            switch ($_POST['opcn']) {                  

                case 'consultar_Broad':
                    $respuesta = chatvct::consultar_schedule();
                    echo json_encode($respuesta);
                    break;
                 case 'consultar_asistantes':
                    $schedule_id = $_POST['schedule_id'];
                    $respuesta['data'] = chatvct::consultar_asistentesvct($schedule_id);
                    echo json_encode($respuesta);
                    break;
                case 'mensaje_chat':
                    $respuesta = chatvct::mensaje_chat($_POST['schedule_id']);
                     echo json_encode($respuesta);
                    break;
        break;
            }// fin switch $_POST['opcn']


      }
 ?>