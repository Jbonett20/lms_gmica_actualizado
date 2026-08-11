<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST');

$method = $_SERVER['REQUEST_METHOD'];
require_once(__DIR__ . '/../models/reporte_encuesta.php');
if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    if (isset($_POST['opcn']) && $_POST['opcn'] === 'descargar') {

        require_once(__DIR__ . '/../models/reporte_encuesta.php');
        $obj = new ReporteEncuestas();
        $encuesta_id = $_POST['encuesta_id'];
        $paisId = $_POST['Selpais'];
        $cursoId = $_POST['courseSel'];
        $reporte = $obj->getReporteExcel($encuesta_id, $paisId, $cursoId);

        if (!empty($reporte)) {
            header('Content-type: application/vnd.ms-excel;charset=utf-8');
            header('Content-Disposition: attachment; filename=Reporte_de_Encuesta.xls');

            $tabla = "<html>
                        <meta http-equiv='Content-Type' content='text/html; charset=utf-8'>
                        <body>
                        <table border='1'>
                                            <thead>
                                                <tr>
                                                    <th>IDENTIFICACIÓN</th>
                                                    <th>NOMBRE</th>
                                                    <th>PAÍS</th>
                                                    <th>SEDE</th>
                                                    <th>EMPRESA</th>
                                                    <th>TRAYECTORIA</th>
                                                    <th>CURSO</th>
                                                    <th>PROFESOR</th>
                                                    <th>ENCUESTA</th>
                                                    <th>PREGUNTA DE LA ENCUESTA</th>
                                                    <th>RESPUESTA</th>
                                                    <th>FECHA DE RESPUESTA</th>
                                                </tr>
                                            </thead>
                                            <tbody>";
                                    foreach ($reporte as $value) {
                                        $tabla .= "<tr>
                                                <td>" . $value['identification'] . "</td>
                                                <td>" . $value['first_name'] . ' ' . $value['last_name'] . "</td>
                                                <td>" . $value['region'] . "</td>
                                                <td>" . $value['headquarter'] . "</td>
                                                <td>" . $value['dealer'] . "</td>
                                                <td>" . ucwords(strtolower(@$value['user_charges'])) . "</td>
                                                <td>" . $value['course'] . "</td>
                                                <td>" . ucwords(strtolower(@$value['profesor'])) . "</td>
                                                <td>" . $value['encuesta'] . "</td>
                                                <td>" . formatearTexto($value['encuesta_pregunta']) . "</td>
                                                <td>" . $value['puntaje'] . "</td>
                                                <td>" . $value['creacion'] . "</td>
                                            </tr>";
                                    }
                                    $tabla .= "</tbody></table>
                        </body>
                        </html>";
            echo $tabla;
            exit;
        } else {
            // Si no hay datos, redirige sin mostrar nada
            header("Location: reporte_encuesta.php");
            exit;
        }
    }

    if (!isset($data['opcn'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Falta parámetro "opcn"']);
        exit;
    }

    $obj = new ReporteEncuestas();

    switch ($data['opcn']) {
        case 'getReporte':
            $reporte = $obj->getReporte($data);
            echo json_encode(mb_convert_encoding($reporte, 'UTF-8', 'UTF-8'));
            break;

        case 'getCursos':
            $reporte = $obj->getCursos($data['encustaid']);

            echo json_encode(mb_convert_encoding($reporte, 'UTF-8', 'UTF-8'));
            break;

        default:
            http_response_code(400);
            echo json_encode(['error' => 'Opción "opcn" no válida']);
            break;
    }
} elseif ($method === 'GET') {
    $obj = new ReporteEncuestas();
    $encuesta = $obj->getEncuestas();
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
}


function formatearTexto($texto) {
    $texto = mb_strtolower($texto, 'UTF-8'); // todo a minúscula

    // primera letra en mayúscula (ignorando espacios y signos como ¿)
    $texto = preg_replace_callback('/(^|[¿?!.]\s*)(\p{L})/u', function ($matches) {
        return $matches[1] . mb_strtoupper($matches[2], 'UTF-8');
    }, $texto);

    return $texto;
}