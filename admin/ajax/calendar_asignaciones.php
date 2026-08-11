<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include_once('../models/asignaciones.php');
$fecha_INI = "2014-01-01";
$fecha_FIN = "2014-01-30";
// Revisar si hay valores en los parámetros
if (isset($_GET['start'])) {
	if (is_numeric($_GET['start'])) {
		$fecha_INI = date("Y-m-d", intval($_GET['start']));
	} else {
		$fecha_INI = date("Y-m-d", strtotime($_GET['start']));
	}
}

if (isset($_GET['end'])) {
	if (is_numeric($_GET['end'])) {
		$fecha_FIN = date("Y-m-d", intval($_GET['end']));
	} else {
		$fecha_FIN = date("Y-m-d", strtotime($_GET['end']));
	}
}
if (isset($_GET['opcn'])) {
	switch ($_GET['opcn']) {

		// ========================================================
		//
		// ========================================================
		case 'asig':
			/* print_r($_GET);
				die();  */
			$colorSeleccionado = $_GET['colorSeleccionado'] ?? '';
			$datosInvitaciones = Asignaciones::consultaAsignaciones($fecha_INI, $fecha_FIN);
			$tipoSeleccionado = $_GET['tipoCurso'] ?? '';

			$output = array();
			foreach ($datosInvitaciones as $data) {
				$description = "<strong>Inscripción hasta: " . $data['max_inscription_date'] . "</strong><br><strong>Ciudad: " . $data['area'] . "</strong><br><strong>Lugar:</strong> " . $data['living'] . "<br><strong>Cupos: " . ($data['max_size'] - $data['inscriptions']) . "</strong><br><strong>Curso:</strong> " . $data['course'] . "<br><strong>Módulo:</strong> " . $data['module'] . "<br><strong>Inicia:    </strong> " . substr($data['start_date'], 0, 10) . " " . substr($data['start_date'], 11, 8) . "<br><strong>Finaliza: </strong> " . substr($data['end_date'], 0, 10) . " " . substr($data['end_date'], 11, 8) . "<br><strong>Profesor:</strong> " . $data['first_name'] . " " . $data['last_name'] . "<br><strong class='text-danger'>Responsable: " . $data['fn_editor'] . " " . $data['ln_editor'] . "<br>Email: " . $data['email'] . "</strong>";

				$color = $data['color'];
				$aItem = array(
					'id' => $data['schedule_id'],
					'tipo' => $data['type'],
					'title' => $data['course'] . '|' . $data['area'] . ":" . $data['newcode'],
					'start' => substr($data['start_date'], 0, 10) . "T" . substr($data['start_date'], 11, 8),
					'end' => substr($data['end_date'], 0, 10) . "T" . substr($data['end_date'], 11, 8),
					'url' => "op_asignaciones.php?schedule_id=" . $data['schedule_id'],
					'description' => $description,
					'color' => $color,
					'allDay' => false
				);
				// Filtrado
				$tipoCoincide = ($tipoSeleccionado === '' || $aItem['tipo'] === $tipoSeleccionado);
				$colorCoincide = ($colorSeleccionado === '' || $aItem['color'] === $colorSeleccionado);

				// Solo añadir si coincide con la modalidad y/o el color
				if ($tipoCoincide && $colorCoincide) {
					$output[] = $aItem;
				}
			}

			break;

		// ========================================================
		//
		// ========================================================
		case 'ins':
			$datosInvitaciones = Asignaciones::consultaAsignacionesIns($fecha_INI, $fecha_FIN);
			$output = array();
			/* $color = 'blue'; */
			/* 	echo '<pre>';
			print_r($datosInvitaciones);
			echo '</pre>';
		   die();  */
			//finalizado = 0 y calificacion_curso = 0 se coloree de amarillo
			//finalizado = 1 y calificacion_curso = 1 se coloree de verde 
			//calificacion_curso = 2 se coloree de gris
			foreach ($datosInvitaciones as $iID => $data) {
				$color = $data['color'];
				$statusText = "";
				// Determina el color y el texto de estado
				/* 	if ($data['calificacion_curso'] == 2) {
					$color = 'grey';
					$statusText = 'Curso cerrado';
				} elseif ($data['finalizado'] == 1) {
					$color = 'green';
					$statusText = 'Curso calificado';
				} else {
					$color = 'rgb(299, 190, 1)';
					$statusText = 'Sin calificar';
				} */
				$url = '';
				$typeCurso = $data['type'];


				if ($typeCurso == 'MFR') {
					$url = "calificacionActividadScheduleId.php?schedule_id=" . $data['schedule_id'] . "&curso=" . $data['course'];
				} else {
					$url = "calificaciones.php?schedule_id=" . $data['schedule_id'] . "&fecha_inicial=" . $data['start_date'] . "&fecha_final=" . $data['start_date'] . "&typeC=" . $data['type'];
				}
				$color = $data['color'];
				$statusText = $data['estado'];
				// Formateo de la fecha para comparar
				$fecha_lista = substr($data['start_date'], 0, 4) . substr($data['start_date'], 5, 2) . substr($data['start_date'], 8, 2);
				// Construye la descripción del curso con el estado centrado y de primeras
				$description = "<div style='text-align: center; font-weight: bold; font-size: 1.2em;'>" . $statusText . "</div>" .
					"<strong>Inscripción hasta: </strong>" . $data['max_inscription_date'] . "<br>" .
					"<strong>Ciudad: </strong>" . $data['area'] . "<br>" .
					"<strong>Lugar: </strong>" . $data['living'] . "<br>" .
					"<strong>Curso: </strong>" . $data['course'] . "<br>" .
					"<strong>Módulo: </strong>" . $data['module'] . "<br>" .
					"<strong>Inicia: </strong>" . substr($data['start_date'], 0, 10) . " " . substr($data['start_date'], 11, 8) . "<br>" .
					"<strong>Finaliza: </strong>" . substr($data['end_date'], 0, 10) . " " . substr($data['end_date'], 11, 8) . "<br>" .
					"<strong>Profesor: </strong>" . $data['first_name'] . " " . $data['last_name'];
				// Construye el item a agregar a la salida
				if ($fecha_lista <= date("Ymd")) {
					$aItem = array(
						'id' => $data['schedule_id'],
						'title' => $data['area'] . ":" . $data['newcode'] . '|' . $data['course'],
						'start' => $data['start_date'],
						'end' => $data['end_date'],
						'url' => $url,
						'description' => $description,
						'color' => $color,
						'allDay' => false
					);
				} else {
					$aItem = array(
						'id' => $data['schedule_id'],
						'title' => $data['area'] . ":" . $data['course'],
						'start' => $data['start_date'],
						'end' => $data['end_date'],
						'url' => $url,
						'description' => $description,
						'color' => $color,
						'allDay' => false
					);
				}

				// Agrega el item a la salida
				$output[] = $aItem;
			}
			break;

		// ========================================================
		//
		// ========================================================
		case 'usr':
			$timezone = $_GET['timezone'];
			$datosInvitaciones = Asignaciones::consultaMisAsignaciones($fecha_INI, $fecha_FIN, $timezone);
			$datosUsuario_sched = Asignaciones::consultaDatosUsuario_sche($_SESSION['idUsuario']);
			$output = array();

			foreach ($datosInvitaciones as $iID => $data) {
				$link_aula = $data["link_aula_virtual"] ? $data["link_aula_virtual"] : '';
				$tipo = "curso";
				$nom_course = $data['course'];
				if (strlen($data['course']) > 60) {
					$nom_course = substr($data['course'], 0, 60) . '<br/>' . substr($data['course'], 60, 140);
				}
				$color = $data['color'];
				if ($data['type'] == 'VCT') {
					//Para cursos VCT
					$description = "<img src='../assets/images/webcam.png' width='20px'><br><br><strong>Lugar: </strong> Virtual Classroom<br><strong>Curso: </strong>" . $nom_course . "<br><strong>Módulo: </strong>" . $data['module'] . "<br><strong>Inicia: </strong> " . substr($data['start_date'], 0, 10) . " " . substr($data['start_date'], 11, 8) . "<br><strong>Finaliza: </strong> " . substr($data['end_date'], 0, 10) . " " . substr($data['end_date'], 11, 8) . "<br><strong>Profesor:</strong> " . $data['first_name'] . " " . $data['last_name'] . "";
					$color = $color;
					$urlIr = "";
					$urlEvent = $link_aula;
					//$urlIr = "virtualclass.php?token=" . md5('GMAcademy') . "&_valSco=" . md5('GMColmotores') . "&opcn=ver&id=" . $data['course_id'] . "&schedule=" . $data['schedule_id'];
				} else if ($data['type'] == 'OJT') {
					//Para cursos OJT
					$description = "<img src='../assets/images/ojt.png' width='20px'><br><br><strong>Ciudad: " . $data['area'] . "</strong><br><strong>Lugar: </strong> " . substr($data['living'], 0, 60) . "<br><strong>Curso: </strong>" . $nom_course . "<br><strong>Módulo: </strong>" . $data['module'] . "<br><strong>Disponibilidad: </strong> " . substr($data['start_date'], 0, 10) . " " . substr($data['start_date'], 11, 8) . "<br><strong>Finaliza: </strong> " . substr($data['end_date'], 0, 10) . " " . substr($data['end_date'], 11, 8) . "<br><strong>Profesor:</strong> " . $data['first_name'] . " " . $data['last_name'];
					$urlIr = "course_detail.php?token=" . md5('GMAcademy') . "&_valSco=" . md5('GMColmotores') . "&opcn=ver&id=" . $data['course_id'];
				} else if ($data['type'] == 'MFR') {
					//Para cursos MFR
					$description = "<strong>Programación: </strong> " . $data['schedule_id'] . "<br><strong>Curso: </strong>" . $nom_course . "<br><strong>Módulo: </strong>" . $data['module'] . "<br><strong>Inicia: </strong> " . substr($data['start_date'], 0, 10) . " " . substr($data['start_date'], 11, 8) . "<br><strong>Finaliza: </strong> " . substr($data['end_date'], 0, 10) . " " . substr($data['end_date'], 11, 8) . "<br><strong>Profesor:</strong> " . $data['first_name'] . " " . $data['last_name'];
					$color = $color;
					$urlIr = "actividadesCurso.php";
					$courseId = $data['course_id'];
					$scheduleId = $data['schedule_id'];
					// Concatena 'course_id' a la URL
					$urlIr .= '?course_id=' . urlencode($courseId) . '&schedule_id=' . urlencode($scheduleId);
					$tipo = "Actividad";
				} else {
					//Para cursos ILT
					$urlIr = "";
					$description = "<img src='../assets/images/classroom.png' width='20px'><br><br><strong>Inscripción hasta: " . $data['max_inscription_date'] . "</strong><br><strong>Ciudad: " . $data['area'] . "</strong><br><strong>Lugar: </strong> " . substr($data['living'], 0, 60) . "<br><strong>Curso: </strong>" . $nom_course . "<br><strong>Módulo: </strong>" . $data['module'] . "<br><strong>Inicia: </strong> " . substr($data['start_date'], 0, 10) . " " . substr($data['start_date'], 11, 8) . "<br><strong>Finaliza: </strong> " . substr($data['end_date'], 0, 10) . " " . substr($data['end_date'], 11, 8) . "<br><strong>Profesor:</strong> " . $data['first_name'] . " " . $data['last_name'];
					$data['finalizado'] == 0 ? $urlIr = "course_detail.php?token=" . md5('GMAcademy') . "&_valSco=" . md5('GMColmotores') . "&opcn=ver&id=" . $data['course_id'] . "&sched=" . $data['schedule_id'] : "";
				}
				/* se agrega texto que diga */
				$dia_inicio = "Dia Inicio";
				$aItem = array(
					'id' => $data['schedule_id'],
					'title' => $dia_inicio . " " . $data['area'] . ": " . $data['newcode'] . " | " . substr($data['course'], 0, 55),
					'start' => substr($data['start_date'], 0, 10) . "T" . substr($data['start_date'], 11, 8),
					'end' => substr($data['start_date'], 0, 10) . "T" . substr($data['start_date'], 11, 8),
					'url' => isset($urlIr) ? $urlIr : "",
					'course_id' => $data['course_id'],
					'description' => $description,
					'color' => $color,
					'tipo' => $tipo,
					'urlEvento' => isset($urlEvent) ? $urlEvent : "",
					'allDay' => false,
					'finalizado' => $data['finalizado'],
					'type' => $data['type'],
				);
				$output[] = $aItem;
			}
			/*Consulta las circulares que no ha visto el usuario*/
			include_once('../models/usuarios.php');
			if (!isset($usuario_Class)) {
				$usuario_Class = new Usuarios();
			}
			$charge_user = $usuario_Class->consultaDatosCargosJS($_SESSION['idUsuario']);
			$cargos_id = "0";
			foreach ($charge_user as $key => $Data_Charges) {
				$cargos_id .= "," . $Data_Charges['charge_id'];
			}

			/*Consulta las circulares que no ha visto el usuario*/

			// Consulta las actividades del usuario
			include_once('../models/actividades.php');
			$obj = new Actividades();
			$actividades = $obj->getActivitiesAsig($timezone, '../');
			$mfrActivities = [];
			foreach ($actividades as $key => $val) {
				$type = $val['type'];
				if ($val['type'] === 'MFR') {
					/* $courseId  = $val['schedule_id'];
					if (!isset($mfrActivities[$courseId])) {
						// Si aún no existe una entrada para el curso, creamos una nueva
						$mfrActivities[$courseId] = array(
							'id' => $val['activity_schedule_id'],
							'title' => "Fin " . $val['course'] . " Módulo: " . $val['module'],
							'start' => $val['desde'],
							'end' => $val['hasta'],
							'url' => "actividadesCurso.php?course_id=" . $val['course_id'] . "&schedule_id=" . $val['schedule_id'],
							'description' => substr($val['course'], 0, 300),
							'color' => $val['color'],
							'tipo' => 'Actividad',
							'type' =>$type,
							'respondio' => $val['respondio'],
							'allDay' => true
						);
					} */
				} else {
					
					// Obtener la fecha actual
					$currentDate = new DateTime();

					// Convertir la fecha de inicio de la actividad a un objeto DateTime
					$actividadStartDate = new DateTime($val['desde']);

					// Determinar si la actividad está disponible
					$isAvailable = $actividadStartDate <= $currentDate;

					// Construir el título
					$title = $val['activity'] . " Módulo: " . $val['module'];

					// Crear el array con los detalles de la actividad
					$aItem = array(
						'id' => $val['activity_schedule_id'],
						'title' => $title,
						'start' => $val['desde'],
						'end' => $val['hasta'],
						'description' => substr($val['course'], 0, 300),
						'color' => $val['color'],
						'tipo' => 'Actividad',
						'tipo_actividad' => $val['tipo'],
						'urlScorm' => "../assets/actividades/".$val['adjunto']."/".$val['archivo_inicio'],
						'type' => $type,
						'diagnostico' => 'NO',
						'cursofinalizado' => $val['cursoFinalizado'],
						'respondio' => $val['respondio'],
						'allDay' => true
					);
					include_once('../models/validateAsistencia.php');
					$conf_asistencia = validateAsistencia::ver($type, $val['activity_schedule_id']);
					// Incluir el enlace solo si la actividad está disponible
					if ($isAvailable && $conf_asistencia == 2) {
						$aItem['url'] = isset($val['link']) ? $val['link'] : '';
					}


					// Si la asistencia es 2 (no asistió), agregar el campo "asistio"
					if ($conf_asistencia != 2) {
						$aItem['asistio'] = 'No';
					}

					if ($val["tipo"] === "Evaluacion Diagnostico") {
						$aItem['asistio'] = 'Si';
						$aItem['diagnostico'] = 'SI';
						$aItem['fechaInicialCurso'] = substr($val['start_date'], 0, 10) . "T" . substr($val['start_date'], 11, 8);
						$aItem['fechaIFinalCurso'] = substr($val['start_date'], 0, 10) . "T" . substr($val['start_date'], 11, 8);

						if ($isAvailable) {
							$aItem['url'] = isset($val['link']) ? $val['link'] : '';
						}
					}
					// Si la actividad no está disponible, el enlace no se incluye

					$output[] = $aItem;
				}
			}

			foreach ($mfrActivities as $courseId => $mfrActivity) {
				$output[] = $mfrActivity;
			}

			//Fin actividadesdes de usuario
			break;
	} // fin switch

} // fin if GET[opcn]
//print_r($output);
echo json_encode($output);
