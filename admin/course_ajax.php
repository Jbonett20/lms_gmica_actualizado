<?php
if(isset($_POST['idAnswer1'])){
    include_once("models/course_detail.php");
    $Cursos_Class = new Cursos();
    $respuesta1 = $Cursos_Class->consultaRespuestaSeguridad($_POST['idAnswer1']);
    $respuesta2 = $Cursos_Class->consultaRespuestaSeguridad($_POST['idAnswer2']);
    if( $respuesta1['answer'] == $_POST['answer1'] && $respuesta2['answer'] == $_POST['answer2'] ){
        echo('{"resultado":0}');
    }elseif( $respuesta1['answer'] == $_POST['answer1'] ){
        echo('{"resultado":1}');
    }elseif( $respuesta2['answer'] == $_POST['answer2'] ){
        echo('{"resultado":2}');
    }else{
        echo('{"resultado":3}');
    }

}//fin isset $_POST id
unset($Cursos_Class);
?>
