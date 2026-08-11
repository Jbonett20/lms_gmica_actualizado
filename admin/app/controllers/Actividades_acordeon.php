<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
$method = $_SERVER["REQUEST_METHOD"];
$data = json_decode(file_get_contents("php://input"), true);
require "../models/Actividades_acordeon.php";

switch ($method) {
    //@ jorge bonett
    case "POST":
        $result = Actividades::ActividadCheck($data['idActividad'], $data['estado']);
        break;

    case "GET":
        $result = Actividades::cursos();
        if (isset($_GET['opc'])) {
            $result =  Actividades::listarXcurso($_GET['opc'], $_GET['scheduleId'], $_GET['zona']);
        }
        break;

    case "PUT":
        $result = Actividades::editar($data);
        break;
}

echo json_encode($result);
