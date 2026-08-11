<?php

include('../models/tomar_asistencia.php');
include('../models/Schedule.php');
include('../models/calificaciones_actividades.php');

if (isset($_POST['opcn']) && $_POST['opcn'] === 'calificarasistencia') {

    $calificado=Schedule::getScheduleEstado($_POST['schedule']);
    $estado =1;
    $texto ="Asistencias asignadas correctamente";
   if($calificado==1){
    $estado =2;
    $texto ="Asistencias asignadas correctamente y curso cerrado completamente";
   }
    $Users_select = array_filter(explode(',', $_POST['ArrIds']));
    $schedule = $_POST['schedule'];
    $obj = new CalificacionesActividades();
    $obj->terminarCurso($schedule,$estado);
    $usuariosConAsistencia = array_filter($Users_select, function ($usuarioid) {
        $clave = 'ChkCali' . trim($usuarioid);
        return isset($_POST[$clave]) && !empty($_POST[$clave])  && $_POST[$clave] === 'SI';
    });

    $UserNoAsistio = empty($usuariosConAsistencia) ? array_filter($Users_select) : array_filter(array_diff($Users_select, $usuariosConAsistencia));

    if (empty($UserNoAsistio)) {
        echo('{"error":"false","icon":"info","msg":"'.$texto.'"}');
        
        return;
    }
    if ($UserNoAsistio) {

        $userno = implode(",", $UserNoAsistio);
        $res = Asistencia::UpdateAsistencia($schedule, $userno, 3);
        if(!$res['error']){
            $res['msg']=$texto;
        }
    }

    echo json_encode($res);
}
