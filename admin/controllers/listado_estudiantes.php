<?php
//@jorge bonettt
header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
include_once('../models/listado_estudiantes.php');
$rawData = file_get_contents('php://input');

$datos = json_decode($rawData, true);
switch ($method) {
    case 'POST':
        if (isset($_POST['opcn']) && $_POST['opcn'] == 'crear') {
           
            $data = [
                'name' => $_POST['name'],
                'estudiantes' => $_POST['sel_estudiantes'], 
                'cargos' => $_POST['cargos'],
                'level' => $_POST['level'],
                'status_id' => $_POST['status_id']
            ];
            $resultado = datosUsurios::crearLista($data);
            
            echo json_encode($resultado); 
        }

         if (isset($datos['opcn']) && $datos['opcn'] == 'getListas') {
            $listaId=$datos['listaId']; 
           $resultado = datosUsurios::getListaId($listaId);
           echo json_encode($resultado); 
         }
         if (isset($_POST['opcn']) && $_POST['opcn'] == 'editar') {
        
            $data = [
                'listaId' => $_POST['lista_id'],  
                'name' => $_POST['name_edit'],  
                'estudiantes' => isset($_POST['estudiantes']) ? $_POST['estudiantes'] : [], 
                'cargos' => $_POST['cargos'],  
                'level' => $_POST['level'], 
                'status_id' => $_POST['status_id_edit']  
            ];

            $resultado = datosUsurios::editarLista($data);
        
            // Devolver la respuesta como JSON
            echo json_encode($resultado);
        }
        if (isset($_POST['opcn']) && $_POST['opcn'] == 'getUsuariosPorLista') {
            $listaId = $_POST['listaId']; 
            $resultado = datosUsurios::getUsuariosPorLista($listaId);
            echo json_encode($resultado); 
        }
        if (isset($_POST['opcn']) && $_POST['opcn'] == 'eliminar') {
            $listaId = $_POST['listaId']; 
            $resultado = datosUsurios::eliminarLista($listaId);
            echo json_encode($resultado); 
        }
        if (isset($_POST['opcn']) && $_POST['opcn'] == 'estudiantesCharges') {
            $chargeId = $_POST['chargeId']; 
            $resultado = datosUsurios::consultaEstudiantes($chargeId);
            echo json_encode($resultado); 
        }
        break;
        case 'GET':
            if (isset($_GET['opcn']) && $_GET['opcn'] == 'listar') {
           
                $resultado = datosUsurios::listar();
                
                echo json_encode($resultado); 
            }
            break;
            
    default:
        // Otros casos
        break;
}

 

