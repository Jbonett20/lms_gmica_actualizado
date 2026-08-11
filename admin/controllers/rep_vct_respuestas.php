<?php

$method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
        case 'POST':
            include_once('../models/virtualclass.php');
            $obj = new CursosVCT();
            switch ($_POST['opcn']) {
                case 'cambiardiapositiva':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $schedule = $vars['schedule'];
                    $diapositiva = $_POST['diapositiva'];
                    $res = $obj->cambiardiapositiva($diapositiva, $schedule);
                    echo json_encode($res);
                break;
            }// fin switch $_POST['opcn']        
        break;
        case 'GET':
            if (!isset($_GET['question_id']) or !isset($_GET['token']) ) {
                header("Location: index.php");
            }else{
                include_once('models/virtualclass.php');
                $cursos_Class = new CursosVCT();
                $datos = $cursos_Class->reporte_respuestas($_GET['question_id'], $_GET['schedule']);
                // echo '<pre>';
                // print_r($datos);
                // die();
            }
        break;
      }
 ?>