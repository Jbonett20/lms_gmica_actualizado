<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
$method = $_SERVER["REQUEST_METHOD"];
$data = json_decode(file_get_contents("php://input"), true);
require "../models/Departamento.php";

switch ($method) {
    case "POST":
        $result = Departamento::crear($data);
        break;

    case "GET":
        $result = ($_GET['tipo']==='tabla') ? Departamento::listarDepartamentoXPais($_GET['id']) : Departamento::listarDepartamentoXPaisAgrupado($_GET['id']);
        break;

    case "PUT":
        print_r($method);
        print_r($data);
        // $result = Bitacora::editar($data);
        break;

    case "DELETE":
        print_r($data);
        break;
}
echo json_encode($result);