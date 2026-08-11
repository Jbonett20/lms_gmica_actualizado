<?php  
if (isset($_POST['opcn']) && $_POST['opcn']=='cursoSinCalificar') {

    include_once('../models/curso_sincalificar.php');

$respuesta =cursos_pro::listarCursos();

echo json_encode($respuesta);

}
if(isset($_POST['opcn']) && $_POST['opcn']=='cursoSinTerminar'){
    include_once('../models/curso_sincalificar.php');
    $respuesta =cursos_pro::listarCursoSinTerminar();

    echo json_encode($respuesta);
}
?>