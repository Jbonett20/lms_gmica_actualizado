<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$method = $_SERVER['REQUEST_METHOD'];
switch ($method) {
       
    case 'GET':
        include_once('../models/rep_actu_datos_user.php');
        $reporte = ReporteDatos::getDatos();
		
		echo json_encode($reporte);

        break;
    case 'POST':
        include_once('../models/rep_actu_datos_user.php');
        $reporte = ReporteDatos::delete($_POST);
        echo json_encode($reporte);
        break;
    default:
        // Método no permitido
        header('HTTP/1.0 405 Method Not Allowed');
        break;    
}
