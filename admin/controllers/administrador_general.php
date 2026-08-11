<?php
//@jorge bonettt
$method = $_SERVER['REQUEST_METHOD'];
switch ($method) {
    case 'POST':
        if (isset($_POST['opcn']) && $_POST['opcn'] == 'listar') {
         
            include_once('../models/administrador_general.php');
            $cargo = $_POST['cargos'];
            $level = $_POST['nivel'];
            $respuesta = Cursos_pro::listarCursos($cargo,$level);
            echo json_encode($respuesta);
        }
        break;
    }
 

