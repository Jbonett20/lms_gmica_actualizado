<?php

require_once("../../config/database.php");


$method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
        case 'POST':
            include_once('../models/rep_download_courses.php');

            switch ($_POST['opcn']) {

                case 'consultar_views':
                    $respuesta = Asistentesviews::consultar_Views();
                    echo json_encode($respuesta);
                    break;
                 case 'consultar_libreria':
                    $library_id = $_POST['library_id'];
                    $respuesta = Asistentesviews::consultar_user($library_id);
                    echo json_encode($respuesta);
                    break;
        break;
            }// fin switch $_POST['opcn']


      }
 ?>