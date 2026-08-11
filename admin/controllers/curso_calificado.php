<?php  
if (isset($_POST['opcn']) && $_POST['opcn']=='listar') {
    include_once('../models/curso_calificado.php');

$respuesta =cursos_pro::listarCursos();

echo json_encode($respuesta);

}
?>