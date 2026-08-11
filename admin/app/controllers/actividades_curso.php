<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
$method = $_SERVER["REQUEST_METHOD"];
$data = json_decode(file_get_contents("php://input"), true);
require "../models/Actividades_acordeon.php";
//@ jorge bonett
switch ($method) {
    case "POST":
        $result = Actividades::ActividadCheck($data['idActividad'],$data['estado']);
        break;
        
    case "GET":

       if(isset($_GET['opc'])){
            $result =  Actividades::listar($_GET['opc'], $_GET['scheduleid'],$_GET['zona'],'',);
       }
    break;
      
    case "PUT":
        $result = Actividades::editar($data);
        break;

    case "DELETE":
       // print_r($data);
        break;
}

echo json_encode($result);