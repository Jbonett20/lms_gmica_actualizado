<?php

$method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
		case 'POST':
			include_once('models/Reporte_pwa.php');
			$obj = new ReportePwa();
            //
			
            switch ($_POST['opcn']) {
				case 'getEncuestas':
					$reporte = $obj->getReporte($_POST);
				break;
				case 'descargar':
					$reporte = $obj->getReporte($_POST);

					header('Content-type: application/vnd.ms-excel;charset=utf-8');
					header('Content-Disposition: attachment; filename=Reporte_PMW.xls');
					
					$tabla = "<table border='1'>
							<thead>
							<h1 style='text-align:center; color:#000099;'>Reporte PMW</h1>
								<tr>
									<th>Usuario</th>
									<th>Identificación</th>
									<th>País</th>
									<th>Empresa</th>
									<th>Trayectoria</th>
									<th>Fecha</th>
									<th>Ip conexión</th>
									<th>Origen de conexión</th>
									<th>Dispositivo de conexión</th>
									<th>Mensaje</th>
								</tr>
							</thead>
							<tbody>";
								foreach ($reporte as $key => $value) {
									$tabla .="<tr>
												<td>".$value['nombre_completo']."</td>
												<td>".$value['identification']."</td>
												<td>".$value['pais']."</td>
												<td>".$value['empresa']."</td>
												<td>".$value['trayectoria']."</td>
												<td>".$value['fecha_creacion']."</td>
												<td>".$value['ip_address']."</td>
												<td>".$value['origen']."</td>
												<td>".$value['device_type']."</td>
												<td>".$value['message']."</td>
											</tr>";
								}
							$tabla .="</tbody>
						</table>";
						
						// --- SOLUCIÓN AQUÍ ---
						// Imprimimos el BOM UTF-8 para que Excel reconozca los acentos y la Ñ correctamente
						echo "\xEF\xBB\xBF"; 
						echo $tabla;
						die();
				break;
				case 'consultar':
					// Aquí manejas la consulta por fecha y nombre o número de cédula
					// Puedes acceder a los valores usando $_POST['start_date1'], $_POST['end_date1'], y $_POST['search_query']
					// Asegúrate de validar y limpiar adecuadamente los datos antes de utilizarlos en la consulta SQL
					$start_date = $_POST['start_date1'];
					$end_date = $_POST['end_date1'];
					$search_query = $_POST['search_query'];
			
					// Realiza la consulta en la base de datos
					$reporte = $obj->getReporte($_POST);
					// Puedes hacer algo con los resultados, como imprimirlos en una tabla o devolverlos en formato JSON
					echo json_encode($reporte);
					// ...
			
					// Puedes añadir más código según sea necesario
			
				break;
            }// fin switch $_POST['opcn'] 
			            
        break;
	}