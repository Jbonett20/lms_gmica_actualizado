<?php

$method = $_SERVER['REQUEST_METHOD'];
switch ($method) {
    case 'POST':
        include_once('../models/homologacion.php');


        switch ($_POST['opcn']) {


            case 'mostrarUsuario':

                $resultado = Usuariosh::mostrarUsuario();
                echo json_encode($resultado);
                break;
            case 'listarUsuarios':

                $resultado = Usuariosh::listarUsuarios($_POST['id']);
                echo json_encode($resultado);
                break;
            case 'asignarUsuariosAModulo':
                include_once('../models/homologacion.php');
                $invitationId = $_POST['invitation_id'];
                $usuarios = $_POST['usuarios']; // array

                $resultado = Usuariosh::asignarUsuariosAModulo($invitationId, $usuarios);
                echo json_encode($resultado);
                break;
            case 'listarHomologados':
                
                $resultado = Usuariosh::listarHomologados($_POST['id']);
                echo json_encode($resultado);
                break;
        }
}
