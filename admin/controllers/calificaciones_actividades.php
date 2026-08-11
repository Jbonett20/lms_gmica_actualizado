<?php

$method = $_SERVER['REQUEST_METHOD'];
switch ($method) {
    case 'POST':
        include_once('../models/calificaciones_actividades.php');
        $obj = new CalificacionesActividades();
        switch ($_POST['opcn']) {
            case 'getCoursesTeacher':
                $res = $obj->getCoursesTeacher($_POST);
                echo json_encode($res);
                break;
            case 'getAcitivitieUser':
                $res = $obj->getAcitivitieUser($_POST);
                echo json_encode($res);
                break;
            case 'calificar':
                $res = $obj->calificar($_POST['notas']);
                echo json_encode($res);
                break;
            case 'terminar':
                include('../models/Schedule.php');
                include('../models/CerrarActividad.php');
                $schedule_id = $_POST['schedule_id'];
                $scheduleData =    Schedule::getSchedule($_POST['schedule_id']);
                $isActivity = CerrarActividad::getModuleActivityes($scheduleData['module_id']);
                if ($isActivity['tipo'] == 'MFR' || ($isActivity['tipo'] == 'VCT' && $isActivity['total'] > 0) || ($isActivity['tipo'] == 'ILT' && $isActivity['total'] > 0)) {
                    $cursoCerrado = 2;
                } else {
                    $cursoCerrado = 1;
                }

                $res = $obj->terminarCurso($schedule_id, $cursoCerrado);
                echo json_encode($res);
                break;
            case 'verificar_curso':
              /*   print_r($_POST['schedule_id']);
                return; */
                $res = $obj->ComprobarEstadoDelCurso($_POST['schedule_id']);
                echo json_encode($res);
                break;
        } // fin switch $_POST['opcn']        
        break;
    case 'GET':
        //   include_once('models/calificaciones_actividades.php');
        //   $obj = new CalificacionesActividades();
        //   $cursos = $obj->getCoursesTeacher($_POST);
        break;
}