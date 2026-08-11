<?php  
if (isset($_POST['opcn']) && $_POST['opcn']=='listar') {
    include_once('../models/cursos_prof_estados.php');

$respuesta =Cursos_pro::listarCursos();

echo json_encode($respuesta);

}
?>