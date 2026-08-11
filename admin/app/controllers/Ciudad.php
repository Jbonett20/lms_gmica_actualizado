<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
$method = $_SERVER["REQUEST_METHOD"];
$data = json_decode(file_get_contents("php://input"), true);
require "../models/Ciudad.php";

switch ($method) {
    case "POST":
        $result = Ciudad::crear($data);
        break;

    case "GET":
        $result = isset($_GET['id']) ? Ciudad::listarCiudadXDepartamento($_GET['id']) :  Ciudad::listarCiudadAll();
        break;

    case "PUT":
        $result = Ciudad::editar($data);
        
        break;

    case "DELETE":
        print_r($data);
        break;
}

echo json_encode($result);