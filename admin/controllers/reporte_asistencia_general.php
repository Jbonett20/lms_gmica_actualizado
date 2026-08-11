<?php

$method = $_SERVER['REQUEST_METHOD'];
switch ($method) {
    case 'POST':
        include_once('models/reporte_asistencia_general.php');
        $obj = new ReporteAsistencia();
        $cursos = $obj->getCursos();
        switch ($_POST['opcn']) {
            case 'getEncuestas':
                $reporte = $obj->getReporte($_POST);
                break;
            case 'descargar':
                $reporte = $obj->getReporte($_POST);
                
                // Forzamos cabeceras correctas para UTF-8
                header('Content-type: application/vnd.ms-excel;charset=utf-8');
                header('Content-Disposition: attachment; filename=Reporte_de_Asistencia_general.xls');
                
                // IMPRESCINDIBLE: Enviamos el BOM UTF-8 para que Excel interprete bien los caracteres reparados
                echo "\xEF\xBB\xBF"; 

                $tabla = "<table border='1'>
                            <thead>
                            <h1 style=text-align:center style=color:#000099>Reporte  de asistencia</h1>
                                <tr>
                                    <th>Sesion</th>
                                    <th>Curso</th>
                                    <th>Tipo</th>
                                    <th>Codigo</th>
                                    <th>Sede</th>
                                    <th>Trayectoria</th>
                                    <th>Pais</th>
                                    <th>Ciudad</th>
                                    <th>Zona</th>
                                    <th>Concesionario</th>
                                    <th>Alumno</th>
                                    <th>Identificacion</th>
                                    <th>Fecha inicial</th>
                                    <th>Hora</th>
                                    <th>Fecha final</th>
                                    <th>Hora</th>
                                    <th>Lugar</th>
                                    <th>Profesor</th>
                                    <th>Asistencia</th>
                                    <th>Nota</th>
                                    <th>Inscritos</th>
                                </tr>
                            </thead>
                            <tbody>";
                foreach ($reporte as $key => $value) {
                    $startDate = new DateTime($value['start_date']);
                    $endDate = new DateTime($value['end_date']);
                    $fechaInicio =$startDate->format('Y-m-d');
                    $fechaFin=$endDate->format('Y-m-d');

                    $horaInicial = $startDate->format('H:i:s');
                    $horaFinal = $endDate->format('H:i:s');
                    if ($value['status_id'] == 1) {
                        $inscriptions = 'Invitado';
                    } elseif ($value['status_id'] == 2) {
                        $inscriptions = 'Asistio';
                    } elseif ($value['status_id'] == 3) {
                        $inscriptions = 'No asistio';
                    }

                    // REPARACIÓN DEL CAMPO ZONE:
                    // Cambiamos el preg_replace destructivo por utf8_decode para limpiar los caracteres rotos
                    $zona_limpia = utf8_decode($value['zone']);
                    
                    // Reemplazo manual por si acaso existe la comilla rota de O'Higgins
                    $zona_limpia = str_replace('â€™', "'", $zona_limpia);

                    $tabla .= "<tr>
                                                <td>" . $value['schedule_id'] . "</td>
                                                <td>" . $value['course'] . "</td>
                                                <td>" . $value['type'] . "</td>
                                                <td>" . $value['newcode'] . "</td>
                                                <td>" . $value['headquarter'] . "</td>
                                                <td>" . $value['charge'] . "</td>
                                                <td>" . $value['pais'] . "</td>
                                                <td>" . $value['area'] . "</td>
                                                <td>" . $zona_limpia . "</td>
                                                <td>" . $value['dealer'] . "</td>
                                                <td>" . $value['first_name'] . ' ' . $value['last_name'] . "</td>
                                                <td>" . $value['identification'] . "</td>
                                                <td>" . $fechaInicio . "</td>
                                                <td>" . $horaInicial . "</td>
                                                <td>" . $fechaFin . "</td>
                                                <td>" . $horaFinal . "</td>
                                                <td>" . $value['living'] . "</td>
                                                <td>" . mb_convert_case($value['nom_instructor'], MB_CASE_TITLE, 'UTF-8') . ' ' . mb_convert_case($value['ape_instructor'], MB_CASE_TITLE, 'UTF-8') . "</td>
                                                <td>" . $inscriptions . "</td>
                                                <td>" . $value['score'] . "</td>
                                                <td>" . $value['inscriptions'] . "</td>
                                            </tr>";
                }
                $tabla .= "</tbody>
                        </table>";
                echo $tabla;
                die();
                break;
        } // fin switch $_POST['opcn']        
        break;
    case 'GET':
        include_once('models/reporte_asistencia_general.php');
        $obj = new ReporteAsistencia();
        $cursos = $obj->getCursos();
        break;
}