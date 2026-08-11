<?php
require_once("../../config/database.php");

$method = $_SERVER['REQUEST_METHOD'];
switch ($method) {
    case 'POST':
        include_once('../models/menu.php');

        switch ($_POST['opcn']) {

            case 'get_menu':
                $respuesta['menu'] = Menu::getMenu();
                echo json_encode($respuesta);
                break;
            case 'act_menu':
                $respuesta['menu'] = Menu::act_menu($_POST['status_id'], $_POST['menu_id']);
                echo json_encode($respuesta);
                break;
            case 'get_permisos':
                $respuesta['menu'] = Menu::get_permisos($_POST['menu_id']);
                echo json_encode($respuesta);
                break;
            case 'act_perm':
                $respuesta['menu'] = Menu::act_perm($_POST['status_id'], $_POST['menu_id'], $_POST['rol_id']);
                echo json_encode($respuesta);
                break;
        }


}
