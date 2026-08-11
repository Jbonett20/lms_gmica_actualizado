<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
$method = $_SERVER["REQUEST_METHOD"];
$data = json_decode(file_get_contents("php://input"), true);
require "../models/Pais.php";

switch ($method) {
    case "POST":
        $result = Pais::crear($data);
        break;
        
    case "GET":
        $result = (isset($_GET['region_id'])) ? Pais::consultarPaisXId($_GET['region_id']) : Pais::listar();
        break;

    case "PUT":
        $result = Pais::editar($data);
        break;

    case "DELETE":
        print_r($data);
        break;
}

echo json_encode($result);