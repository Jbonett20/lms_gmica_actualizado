<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$method = $_SERVER['REQUEST_METHOD'];
switch ($method) {
    case 'POST':

        switch ($_POST['opcn']) {
            case 'cambiardiapositiva':
                include_once('../models/virtualclass.php');
                $obj = new CursosVCT();
                $partes = parse_url($_SERVER['HTTP_REFERER']);
                parse_str($partes['query'], $vars);
                $schedule = $vars['schedule'];
                $diapositiva = $_POST['diapositiva'];
                $res = $obj->cambiardiapositiva($diapositiva, $schedule);
                echo json_encode($res);
                break;
            case 'ctrModulos':
                include_once('../models/actividades.php');
                $obj = Actividades::mdlModulos($_POST['curso']);
                echo json_encode($obj);
                break;
            case 'ctrActividades':
                include_once('../models/actividades.php');
                $obj = new Actividades();
                $actividades = $obj->mdlActividades($_POST['curso'],'',);
                echo json_encode($actividades);
                break;
            case 'ctrActividadesIni':
                include_once('../models/actividades.php');
                $obj = new Actividades();
                $actividades = $obj->mdlActividadesIni('',);
                echo json_encode($actividades);
                break;
            
                case 'ctrActividadesEspe':
                    include_once('../models/actividades.php');
                    $obj = new Actividades();
                    $actividades = $obj->mdlActividadesEspe($_POST['course_id'],'',);
                    echo json_encode($actividades);
                    break;
            case 'ctrCursos':
                include_once('../models/actividades.php');
                $obj = new Actividades();
                $cursos = $obj->mdlCursos();
                echo json_encode($cursos);
                break;
        }
        break;
    case 'GET':
        switch (@$_GET['opc']) {
            case 'ctrActividades':
                include_once('models/actividades.php');
                $obj = new Actividades();
                $actividades = $obj->mdlActividades('', $_GET['curso'], $_GET['modulo']);
                break;
        }
        break;
}
