<?php

$method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
		case 'POST':
			include_once('models/repor_entradas.php');
			$obj = new ReporteEntradas();
			
            switch ($_POST['opcn']) {
				case 'getEncuestas':
					$reporte = $obj->getReporte($_POST);
				break;
				case 'descargar':
					$reporte = $obj->getReporte($_POST);
					 header('Content-type: application/vnd.ms-excel;charset=iso-8859-15');
            		header('Content-Disposition: attachment; filename=Reporte de Entrada.xls'); 
						$tabla = "<table border='1'>
							<thead>
							<h1 style=text-align:center style=color:#000099>Reporte de Entrada</h1>
								<tr>
										<th>Nombre</th>
                    <th>Apellido</th>
                    <th>Identificación</th>
                    <th>Cargo</th>
                    <th>Empresa</th>
                    <th>Sede</th>
                    <th>País</th>
                    <th>Ingresos</th>
                    <th>Desde</th>
								</tr>
							</thead>
							<tbody>";
								foreach ($reporte as $key => $value) {
				
									$tabla .="<tr>
												  <td>{$value['nombre']}</td>
                            <td>{$value['apellido']}</td>
                            <td>{$value['identification']}</td>
                            <td>{$value['charge']}</td>
                            <td>{$value['empresa']}</td>
                            <td>{$value['sede']}</td>
                            <td>{$value['pais']}</td>
                            <td>{$value['ingresos']}</td>
                            <td>{$value['desde']}</td>
											</tr>";
								}
							$tabla .="</tbody>
						</table>";
						echo $tabla;
						die();
				break;
            }// fin switch $_POST['opcn']        
        break;
		case 'GET':  
			include_once('models/repor_entradas.php');
			$obj = new ReporteEntradas();
		
        break;
	  }