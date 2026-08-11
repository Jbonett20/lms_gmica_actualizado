<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
        case 'POST':
            include_once('../models/op_actividades.php');
            $obj = new ResActividades();
            switch ($_POST['opcn']) {
                case 'responder_actividad':
                    include_once('../src/funciones_globales.php');
                    
                    if( isset($_POST['archivo_actual']) ){
                        unlink('../../assets/actividades_usuarios/'.$_POST['archivo_actual']);
                    }

                    if(isset($_FILES["adjunto"])){
                      $ruta = '../../assets/actividades_usuarios/';
                      $tmp_name = $_FILES["adjunto"]["tmp_name"];
                      $image = $_FILES['adjunto']['name'];
                      $iniciales = 'autoTrain_actividad_usr';
                      $archivo = Funciones::renombrar_y_subir_archivo($ruta, $tmp_name, $image, $iniciales, '' );
                      $_POST['archivo'] = $archivo;
                    }


                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $activity_schedule_id = $vars['id'];
                    $_POST['activity_schedule_id'] = $activity_schedule_id;
                    
                    $res = $obj->responder_actividad($_POST);
                    echo json_encode($res);
                break;
            }
        break;
        case 'GET':
            if( isset($_GET['id'])){
                include_once('models/op_actividades.php');
                $obj = new ResActividades();
                $actividad = $obj->getActividadPendinete($_GET['id']);

            }
          
        break;
        default:
        
        break;
      }
 ?>