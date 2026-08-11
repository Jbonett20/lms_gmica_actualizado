<?php

$method = $_SERVER['REQUEST_METHOD'];
switch ($method) {
    case 'POST':
        switch ($_POST['opcn']) {
            case 'getAll':
                include_once('../models/reporte_curso.php');
                $obj = new ReporteCurso();
                $reporte = $obj->getReporte($_POST);
                echo json_encode($reporte);
                break;

            case 'descargar':
                include_once('models/reporte_curso.php');
                $obj = new ReporteCurso();
                $reporte = $obj->getReporteExcel($_POST);
                header('Content-type: application/vnd.ms-excel;charset=iso-8859-15');
                header('Content-Disposition: attachment; filename=Reporte_de_Asistencia.xls');

                $tabla = "<table border='1'>
                <thead>
                    <tr>
                        <th>CURSO</th>
                        <th>TRAYECTORIA CURSO</th>
                        <th>ALUMNO</th>
                        <th>TRAYECTORIA ALUMNO</th>
                        <th>IDENTIFICACION</th>
                        <th>EMAIL</th>
                        <th>EMPRESA</th>
                        <th>SEDE</th>
                        <th>PAIS</th>
                        <th>ESTADO</th>
                    </tr>
                </thead>
                <tbody>";

                foreach ($reporte as $value) {
                 $sesiones = ($value['estado_asignacion'] == 'SIN ASIGNAR') ? 'SIN ASIGNAR' : $value['sesiones'];
               if ($value['estado_asignacion'] == 'HOMOLOGADO') {
                        $sesiones = 'HOMOLOGADO';
                    }

                    $tabla .= "<tr>
                    <td>" . htmlentities($value['course']) . "</td>
                     <td>" . htmlentities($value['trayectoria']) . "</td>
                    <td>" . htmlentities($value['nombre']) . "</td>
                    <td>" . htmlentities($value['cargos']) . "</td>
                    <td>" . htmlentities($value['identification']) . "</td>
                    <td>" . htmlentities($value['email']) . "</td>
                    <td>" . htmlentities($value['empresa']) . "</td>
                    <td>" . htmlentities($value['sede']) . "</td>                 
                    <td>" . htmlentities($value['pais']) . "</td>
                    <td>" . htmlentities($sesiones) . "</td>
                </tr>";
                }

                $tabla .= "</tbody></table>";
                echo $tabla;
                die();
        }
        break;
    case 'GET':
        include_once('models/reporte_curso.php');
        $obj = new ReporteCurso();
        $cursos = $obj->getCursos();
        $paises = $obj->getPaises();

        break;
}
