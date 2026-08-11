
<?php

$method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
        case 'POST':
            include_once('../models/asignacion_cursos.php');
            
            switch ($_POST['opcn']) {   

                case 'consultar_outside_user':
                    $respuesta = outside_user::consultar_outside_user();
                    echo json_encode($respuesta);
                    break;             

                case 'consultarCurso_id':
                    $respuesta = outside_user::consultarCurso_id($_POST['id']);
                    echo json_encode($respuesta);
                    break;

                case 'consultar_allCursos':
                        $respuesta = outside_user::consultar_allCursos();
                        echo json_encode($respuesta);
                    break;

                case 'editar_asignacion':
                    $respuesta = outside_user::editar_asignacion($_POST);
                     echo json_encode($respuesta);
                    break;
        break;
            }// fin switch $_POST['opcn']


      }
      
 ?>