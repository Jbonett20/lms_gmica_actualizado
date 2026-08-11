<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Captura el schedule_id desde la URL si está presente
$schedule_id = isset($_GET['schedule_id']) ? $_GET['schedule_id'] : null;

// ✅ Si se quiere devolver datos por JSON vía GET para un schedule_id
if (isset($_GET['accion']) && $_GET['accion'] == 'obtenerEmpresasUsuarios') {

    header('Content-Type: application/json');

    $schedule_id = $_GET['schedule_id'] ?? null;

    if (!$schedule_id) {
        echo json_encode(['error' => 'schedule_id vacío']);
        exit;
    }

    require_once '../models/asignaciones.php';

    $datos = Asignaciones::obtenerEmpresasYUsuariosPorSchedule($schedule_id);
    $datos = limpiarUTF8($datos);

    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

if (isset($_GET['schedule_id'])) {
	include_once('models/asignaciones.php');
	include_once('./models/listado_estudiantes.php');
	$var_dealer_sel = "";
	$roles_permitidos = [6];
	$userPrerrequisitos = [];
	$cursopre = [];
	$max_rol = isset($_SESSION['max_rol']) ? $_SESSION['max_rol'] : null;
	$datoSchedule 	= Asignaciones::consultaAsignacion($_GET['schedule_id'], "");
	$curso_id = $datoSchedule['course_id'];
	$cargosSchedule = Asignaciones::consultaCargosAsign($_GET['schedule_id']);
	$Prerrequisitos = Asignaciones::consultaPrerrequitos($datoSchedule['course_id']);
  
	if (!empty($Prerrequisitos)) {
		$userPrerrequisitos = []; 
		$cursopre = []; 

		foreach ($Prerrequisitos as $prerequisito) {
			if (isset($prerequisito['cursoPre'])) {
				$userPre = Asignaciones::consultaPrerrequitosUser($prerequisito['cursoPre']);
				if (!empty($userPre)) {
					$userPrerrequisitos[] = $userPre;
				}

				// Consultar la relación de curso prerrequisito
				$cursosAllPre = Asignaciones::relacionCursoPre($prerequisito['cursoPre']);
				if (!empty($cursosAllPre)) {
					$cursopre[] = $cursosAllPre;
				}
			}
		}
	}
	$var_dealer_sel = "";
	if (isset($_SESSION['max_rol']) && $_SESSION['max_rol'] > 4) {
		$listadosConcesionarios = Asignaciones::consultaConcesionarios($_GET['schedule_id']);
		if (isset($_POST['dealer_id'])) {
			$var_dealer_sel = $_POST['dealer_id'];
		
		} else {
			if (isset($listadosConcesionarios[0]['dealer_id'])) {
				$var_dealer_sel = $listadosConcesionarios[0]['dealer_id'];
			}
		}
	}

	if (in_array($max_rol, $roles_permitidos)) {
		$listadosConcesionarios = Asignaciones::consultaConcesionarios($_GET['schedule_id']);
		$var_dealer_sel = $_POST['dealer_id'] ?? ($listadosConcesionarios[0]['dealer_id'] ?? '');
	} else {
		$var_dealer_sel = $_SESSION['dealer_id'];
		$_POST['dealer_id'] = $var_dealer_sel;
	}
	
   $curso_id=$datoSchedule['course_id'];
   $listadoInscritos = Asignaciones::listaUsuariosRegistrados($_GET['schedule_id'], $var_dealer_sel, $curso_id);
    // $UniversoUsuarios = Asignaciones::listaUniversoUsuarios($_GET['schedule_id'], $var_dealer_sel, $curso_id);
	if (!isset($_POST['busqueda_pal']) || $_POST['busqueda_pal'] == "") {
		$datos = Asignaciones::consultaUsuariosAsig($_GET['schedule_id'], $var_dealer_sel, $curso_id);
	} else {
		$datos = Asignaciones::consultaUsuariosNoAsig($_GET['schedule_id'], $var_dealer_sel, $_POST['busqueda_pal'], "");
	}
	$datos_Usuarios = array_merge($listadoInscritos, $datos);
	$cantidad_usuarios = count($datos_Usuarios);
	$DatosSchedule_Dealer = Asignaciones::consultaSchedule($_GET['schedule_id'], $var_dealer_sel);
	$usuariosLista = datosUsurios::buscarListas($schedule_id);
}

if (isset($_POST['opcn'])) {
	$schedule_id = $_POST['schedule_id'];
	include_once('../models/asignaciones.php');
	include_once('../models/usuarios.php');
	include_once('../models/Email.php');
	include_once('../models/user.php');
	@session_start();
	switch ($_POST['opcn']) {
		case "cagaMasivaAsignaciones":
			try {
				$p = $_POST;
				$schedule_id = $p['schedule_id'];
				$cedulas = $p['cedulas'];
				$scheduleReg = Asignaciones::consultarSheduleAsig($schedule_id);
				if (empty($scheduleReg)) {
					throw new Exception("No se encontró programación con ID: " . $schedule_id);
				}

				 $fechaMaxInscription = substr($scheduleReg['max_inscription_date'], 0, 10);
			    if(!empty($_SESSION['max_rol']) && $_SESSION['max_rol'] <= 5 ) {
				if (date('Y-m-d') >= $fechaMaxInscription) {
					throw new Exception("No es posible asignar usuarios a esta programación porque ya ha fecha máxima de inscripción ha vencido.");
				}
			   }

				if (empty($cedulas)) {
					throw new Exception("No se recibieron cédulas");
				}

				$user_obj = new Usuarios();
				// Inicia una transacción para mantener la consistencia de la base de datos
				/* Asignaciones::beginTransaction(); */

				// Consultar datos de los usuarios según las cédulas
				$ListUsersData = Asignaciones::getUsuariosCargaMasiva($cedulas);

				// Obtener los id de los usuarios
				$usuariosAllId = Asignaciones::mdlUsuarioBuscarUsuariosCargaMAsiva($cedulas);

				// Obtener los dealers asociados a los usuarios
				$dealerAll = Asignaciones::getDealerUsuarioSeleccionado($cedulas);

				// Borrar los schedules seleccionados
				foreach ($dealerAll as $var_dealer_sel) {
					$resul = Asignaciones::BorraSchedule($schedule_id, $var_dealer_sel['dealer_id'], $usuariosAllId['usuarios'], "../");
				}

				// Procesar cada usuario

				foreach ($ListUsersData as $value) {
					// Crear la invitación para cada usuario
					$resultado = Asignaciones::CrearInvitation($value['user_id'], $schedule_id, $value['dealer_id'], $value['headquarter_id'], "../");

					// Si la invitación fue creada correctamente, enviar correos
					if ($resultado > 0) {
						$datoSchedule = Asignaciones::consultaAsignacion($schedule_id, "../");
						$ubicacion= $datoSchedule['living'].' - '.$datoSchedule['address'];
							if($datoSchedule['address']=='Virtual'){
								$ubicacion= $datoSchedule['living'];
							}

						/* $correos_destino = Asignaciones::traerCorreos($value['user_id'], "../"); */
						$profesorCurso = User::getProfesorScheduleid($schedule_id);
						$profesor = $profesorCurso['profesorc'];
						$alumno = $value['first_name'];
						$correo = $value['email'];
						$pais= $value['pais'];
						$userId= $value['user_id'];
						$fechasConvertidas = convertirFechasPorZona($datoSchedule['start_date'], $datoSchedule['end_date'], $pais, $userId);

						// Variables para el correo
						$variable_email = [
							['nombre' => '%alumno%', 'valor' => $alumno],
							['nombre' => '%curso%', 'valor' => $datoSchedule['course']],
							['nombre' => '%tipo%', 'valor' => $datoSchedule['type']],
							['nombre' => '%fechainicio%', 'valor' => $fechasConvertidas['fecha_inicio']],
							['nombre' => '%fechafin%', 'valor' => $fechasConvertidas['fecha_fin']],
							['nombre' => '%profesor%', 'valor' => $profesor],
							['nombre' => '%ubicacion%', 'valor' => $ubicacion],
						];
						if (isset($datoSchedule['type']) && $datoSchedule['type'] === 'VCT') {
							Email::enviar($correo, "Asignación de curso", $variable_email, "../templates_email/Email_asignacionVCT.php");
						} else {
							Email::enviar($correo, "Asignación de curso", $variable_email, "../templates_email/Email_asignacion.php");
						}
					}
				}

				// Actualizar datos del schedule después de procesar todo
				Asignaciones::ActualizaSchedule($schedule_id, "../");

				// Confirmar la transacción si todo fue correcto
				/*  Asignaciones::commit(); */

				// Respuesta exitosa
				echo json_encode(['error' => false, "message" => "Se guardaron los ajustes correctamente", "email" => "SI"]);
			} catch (Exception $e) {
				// Si hay algún error, deshacer la transacción
				// Asignaciones::rollBack();
				echo json_encode(['error' => true, "message" => "Error al realizar la carga masiva: " . $e->getMessage()]);
			}

			break;

		case "GuardarSchedule":
			try {

				
				$schedule = Asignaciones::consultarSheduleAsig($_POST['schedule_id']);
				if (empty($schedule)) {
					throw new Exception("No se encontró programación con ID: " . $_POST['schedule_id']);
				}
                  $fechaMaxInscription = substr($schedule['max_inscription_date'], 0, 10);
			    if(!empty($_SESSION['max_rol']) && $_SESSION['max_rol'] <= 5 ) {
				if (date('Y-m-d') >= $fechaMaxInscription) {
					throw new Exception("No es posible asignar usuarios a esta programación porque ya ha fecha máxima de inscripción ha vencido.");
				}
			   }
				
				$resp = [];
				$p = $_POST;
				$user_obj = new Usuarios();
				$var_dealer_sel = $_SESSION['dealer_id'];

				if (!empty($_SESSION['max_rol']) && $_SESSION['max_rol'] >= 5 && !empty($_POST['dealer_id'])) {
					$var_dealer_sel = $_POST['dealer_id'];
				}

				$dealer_schedule = Asignaciones::consultaSchedule($_POST['schedule_id'], $var_dealer_sel, '../');
				


				if (!isset($_POST['DataSeleccionados'])) {
					$usuarios = Asignaciones::mdlUsuarioBuscarUsuariosCargaMAsiva($p["cedulas"]);
					$_POST['DataSeleccionados'] = $usuarios['usuarios'];
					$p['DataSeleccionados'] = $usuarios['usuarios'];
				}

				$Users_select = explode(',', $_POST['DataSeleccionados']);
				$agregados = intval($dealer_schedule['max_size']) - count($Users_select);

				if (count($Users_select) > $dealer_schedule['max_size']) {
					throw new Exception("La cantidad de personas seleccionadas superan los cupos asignados");
				}

				$cant_user = 0;
				if ($agregados >= 0) {
					$resul = Asignaciones::BorraSchedule($schedule_id, $var_dealer_sel, $p['DataSeleccionados'], "../");
					require "./emailContoller.php";
					if (empty($Users_select[0])) {
						$resp = ['error' => true, "message" => "Operación Exitosa", "tipo" => "information"];
						echo json_encode($resp);
						return;
					}

					/* cuando se hace la Asignación por 1 vez entra aqui */
					foreach ($Users_select as $val_users) {
						$usr = $user_obj->consultaDatosUsuario($val_users, '../');
						$resultado = Asignaciones::CrearInvitation($val_users, $schedule_id, $var_dealer_sel, $usr['headquarter_id'], "../");
						// print_r($resultado);
						
						if (@$resultado > 0) {
							$datoSchedule = Asignaciones::consultaAsignacion($schedule_id, "../");
						
							$correos_destino = Asignaciones::traerCorreos($val_users, "../");
							$profesorCurso = User::getProfesorScheduleid($_POST['schedule_id']);
							$profesor = $profesorCurso['profesorc'];
							$alumno = $correos_destino['alumno'];
							$correo = $correos_destino['email'];
							$pais= $correos_destino['pais'];
							$userId= $correos_destino['user_id'];
							$ubicacion= $datoSchedule['living'].' - '.$datoSchedule['address'];
							if($datoSchedule['address']=='Virtual'){
								$ubicacion= $datoSchedule['living'];
							}
							$fechasConvertidas = convertirFechasPorZona($datoSchedule['start_date'], $datoSchedule['end_date'], $pais, $userId);
							$variable_email = [];
							$variable_email[] = ['nombre' => '%alumno%', 'valor' => $alumno];
							$variable_email[] = ['nombre' => '%curso%', 'valor' => $datoSchedule['course']];
							$variable_email[] = ['nombre' => '%tipo%', 'valor' => $datoSchedule['type']];
							$variable_email[] = ['nombre' => '%fechainicio%', 'valor' => $fechasConvertidas['fecha_inicio']];
                            $variable_email[] = ['nombre' => '%fechafin%', 'valor' => $fechasConvertidas['fecha_fin']];
							$variable_email[] = ['nombre' => '%profesor%', 'valor' => $profesor];
							$variable_email[] = ['nombre' => '%ubicacion%', 'valor' => $ubicacion];
							if (isset($datoSchedule['type']) && $datoSchedule['type'] === 'VCT') {
								Email::enviar($correo, "Asignación de curso", $variable_email, "../templates_email/Email_asignacionVCT.php");
							} else {
								Email::enviar($correo, "Asignación de curso", $variable_email, "../templates_email/Email_asignacion.php");
							}
							/* Email::enviar($correo, "Asignación de curso", $variable_email, "../templates_email/Email_asignacionVCT.php"); */
							$lista_correo = $correos_destino['email'];
							$fecha_actual = strtotime(date("d-m-Y H:i:00", time()));
							$fecha_entrada = strtotime($datoSchedule['start_date']);
							include_once('email.php');
							$correo = new EmailLudus();
							$mensaje = '<table>
											<thead>
												<td><img style="width: 100%;" src="https://gmicaintelligence.com/entrenamiento/assets/images/LogoAutoTrain.png"></td>
											</thead>
											<tbody>
												<tr>
													<td style="text-align: center;" >
														<h3>Bienvenido a un mundo de aprendizaje dise&ntilde;ado especialmente para ti:</h3>
														<p><strong>Nombre del curso: </strong>' . $datoSchedule['course'] . '</p>
														<p><strong>Tipo de Curso: </strong>' . $datoSchedule['type'] . '</p>
														<p><strong>Hora Inicio: </strong>' . $datoSchedule['start_date'] . '</p>
														<p><strong>Hora Fin: </strong>' . $datoSchedule['end_date'] . '</p>
														<p><strong>Profesor: </strong>' . $datoSchedule['first_name'] . ' ' . $datoSchedule['last_name'] . '</p>
														<p><strong>Muchas Gracias</strong></p>
														<center><a style="color: #bd272c; text-decoration: underline;" text-decoration: underline;" href="https://gmicaintelligence.com/entrenamiento"><strong>Ingresa aqu&iacute;: isuzu.autotrainacademy.com</strong></a></center>
													</td>
												</tr>
												<tr> 
                                                    <td>
                                                        <hr>
                                                        <p><strong>Usuario: </strong>' . $usr["identification"] . '</p>
                                                        <p><strong>Clave: </strong>' . $usr["identification"] . '</p>
                                                    </td>
                                                </tr>
											</tbody>
											<tfoot>
												<td>
													<img style="width: 100%;" src="https://gmicaintelligence.com/entrenamiento/template/login/images/LogoAutoTrain.png" >
													
												</td>
											</tfoot>
										</table>';
							$mensaje2 = '
						    <p style="line-height: 140%; font-size: 14px"><strong>Nombre del curso: </strong>' . $datoSchedule['course'] . '</p>
                            <p style="line-height: 140%; font-size: 14px"><strong>Tipo de Curso: </strong>' . $datoSchedule['type'] . '</p>
                            <p style="line-height: 140%; font-size: 14px"><strong>Hora Inicio: </strong>' . $datoSchedule['start_date'] . '</p>
                            <p style="line-height: 140%; font-size: 14px"><strong>Hora Fin: </strong>' . $datoSchedule['end_date'] . '</p>
                            <p style="line-height: 140%; font-size: 14px"><strong>Profesor: </strong>' . $datoSchedule['first_name'] . ' ' . $datoSchedule['last_name'] . '</p>

                            <hr>
                            <p style="line-height: 140%; font-size: 14px"><strong>Usuario: </strong>' . $usr["identification"] . '</p>
                            <p style="line-height: 140%; font-size: 14px"><strong>Clave: </strong>' . $usr["identification"] . '</p>
						';
							$destinatario = $correos_destino['email'];
							$asunto = 'Invitación al curso ' . $datoSchedule['course'];
							$de = 'Invitación';
							// $email = $correo->emailInvitacion($mensaje, $destinatario, $asunto, $de);
							// Nuevo envió de correo
							//	EmailIsuzu::mdlEmail($mensaje2, $destinatario, $asunto, $de);
						}
					}

					/*Invita a los seleccionados*/
					/*Actualiza datos en schedule*/
					$resul = Asignaciones::ActualizaSchedule($schedule_id, "../");
					// $email = isset($email) ? $email : 'no';
					$resp = ['error' => false, "message" => "Se guardaron los ajustes correctamente", "email" => "SI"];
				}
			} catch (Exception $e) {
				$resp = ['error' => true, "message" => $e->getMessage(), "tipo" => "error"];
			}
			
			/*Actualiza datos en schedule*/
			echo json_encode($resp);
			break;

		// ========================================================
		//
		// ========================================================
		case 'buscar':
			$cant_usr = 0;
			$datoSchedule = Asignaciones::consultaAsignacion($_POST['schedule_id'], "../");
			$datos_Usuarios = Asignaciones::consultaUsuariosNoAsig($_POST['schedule_id'], $_POST['dealer_id'], $_POST['filtro'], $_POST['usuarios'], "../");
			$cantidad_usuarios = count($datos_Usuarios);
			if ($cantidad_usuarios > 0) {
				foreach ($datos_Usuarios as $iID => $data) {
					$cant_usr++;
?>
					<tr class="reg_busqueda">
						<td><?php echo ($cant_usr); ?></td>
						<td><?php echo ('<img src="../assets/images/usuarios/' . $data['image'] . '" style="width: 40px;" alt="' . $data['first_name'] . ' ' . $data['last_name'] . '">'); ?>
						</td>
						<td><?php echo ($data['first_name'] . ' ' . $data['last_name']); ?>
							<?php
							$titulo_otr = "";
							$cant_otras = 0;
							$ano_curso = date("Y");
							if (isset($data['otras'])) {
								foreach ($data['otras'] as $iID => $otras) {
									$pos = strpos($otras['start_date'], $ano_curso);
									$startDate_val = $otras['start_date'];
									if ($pos !== false) {
										$cant_otras++;
									}
									$titulo_otr .= "<i class='fa fa-calendar'></i> Curso: <strong class='text-danger'>" . $otras['course'] . "</strong> | Fecha: <strong class='text-danger'>" . $otras['start_date'] . "</strong> | Lugar: <strong class='text-danger'>" . $otras['living'] . "</strong> <br>";
								}
							} ?>
							<?php if (isset($data['otras'])) { ?><br><a href="Otr_Asignacion"
									<?php if ($cant_otras >= 6) { ?>class="text-danger" <?php } ?> onclick="return false;"
									title="<?php echo $titulo_otr; ?>"><i class="fa fa-calendar"></i> Programado!! Este año:
									<?php echo ($cant_otras); ?> veces
								</a><br><?php } ?>
						</td>
						<?php if (isset($data['notas'])) {
							$titulo = "";
							$class_result = "text-danger";
							$fa_result = "fa-thumbs-down";
							foreach ($data['notas'] as $iID => $notas) {
								if ($notas['approval'] == "SI") {
									$class_result = "text-success";
									$fa_result = "fa-thumbs-up";
									$titulo .= "<i class='fa fa-tasks'></i> Fecha: <strong class='text-success'>" . $notas['date_creation'] . "</strong> | Aprobó: <strong class='text-success'>" . $notas['approval'] . "</strong> | Puntaje: <strong class='text-success'>" . $notas['score'] . "</strong><br>";
								} else {
									$titulo .= "<i class='fa fa-tasks'></i> Fecha: <strong class='text-danger'>" . $notas['date_creation'] . "</strong> | Aprobó: <strong class='text-danger'>" . $notas['approval'] . "</strong> | Puntaje: <strong class='text-danger'>" . $notas['score'] . "</strong><br>";
								}
							}
						} ?>
						<td align="center"><?php if (isset($data['notas'])) { ?>
								<a href="Historico" class="<?php echo ($class_result); ?>" onclick="return false;"
									title="<?php echo $titulo; ?>"><i class="fa <?php echo ($fa_result); ?>"></i> Ya Cursado!!</a><br>
							<?php } ?>
							<?php echo ($data['identification']); ?>
						</td>
						<td><?php echo ($data['headquarter']); ?></td>
						<td <?php if ($datoSchedule['city'] != $data['area']) { ?> style="color: red;"
							<?php } else { ?>style="color: green;" <?php } ?>><?php echo ($data['area']); ?></td>
						<td><?php
							foreach ($data['cargos'] as $iID => $cargos) {
								echo ("<i class='fa fa-fw icon-identification'></i> <span class='text-danger'>" . $cargos . '</span><br>');
							}
							?></td>
						<td>
							<input type="hidden" name="id" class="id" value="<?php echo $data['user_id']; ?>">
							<div class="nuevos make-switch" id="Sw_ChkAsig<?php echo $data['user_id']; ?>" data-on="danger"
								data-off="default">
								<input disabled="disabled" id="ChkAsig<?php echo $data['user_id']; ?>" type="checkbox" value="SI"
									<?php if ($data['YaenInvitacion'] > 0) { ?>checked="checked" <?php } ?>
									onchange="CheckAsigna('#ChkAsig<?php echo $data['user_id']; ?>',<?php echo $data['user_id']; ?>);">
							</div>
						</td>
					</tr>
<?php }
			}
			break;
		case 'finalizar_curso_MFR':
			$res = Asignaciones::finalizar_curso_MFR($_POST['schedule_id']);
			echo json_encode($res);
			break;
		case 'finalizar_curso_vct':
			$res = Asignaciones::finalizar_curso_vct($_POST['schedule_id']);
			echo json_encode($res);
			break;
	}

	// unset($Calificaciones_Class);
}

function convertirFechasPorZona($fecha_inicio, $fecha_fin, $pais_id, $userId) {
    $zonaColombia = new DateTimeZone('America/Bogota');

    // Crear fechas base en Bogotá
    $fechaInicioDT = new DateTime($fecha_inicio, $zonaColombia);
    $fechaFinDT    = new DateTime($fecha_fin, $zonaColombia);

    // 1. Revisar si el usuario tiene zona personalizada
    $zonaUser = getZonahorariaUser($userId);
    if (!empty($zonaUser) || $zonaUser !=null) {
        $zonaDestino = new DateTimeZone($zonaUser);

        $fechaInicioDT->setTimezone($zonaDestino);
        $fechaFinDT->setTimezone($zonaDestino);

        return [
            'fecha_inicio' => $fechaInicioDT->format('Y-m-d H:i:s'),
            'fecha_fin'    => $fechaFinDT->format('Y-m-d H:i:s'),
        ];
    }

    // 2. Si no tiene zona → usar la del país
    $zonaDestino = new DateTimeZone(getTimezoneByCountry($pais_id));

    // Si es Colombia → no se cambia
    if ($pais_id == 1) {
        return [
            'fecha_inicio' => $fechaInicioDT->format('Y-m-d H:i:s'),
            'fecha_fin'    => $fechaFinDT->format('Y-m-d H:i:s'),
        ];
    }

    // 3. Si es otro país → convertir a zona destino
    $fechaInicioDT->setTimezone($zonaDestino);
    $fechaFinDT->setTimezone($zonaDestino);

    return [
        'fecha_inicio' => $fechaInicioDT->format('Y-m-d H:i:s'),
        'fecha_fin'    => $fechaFinDT->format('Y-m-d H:i:s'),
    ];
}

function getTimezoneByCountry($pais_id) {
   
    $map = [
        1 => 'America/Bogota',    // Colombia
        2 => 'America/Guayaquil', // Ecuador
        7 => 'America/Santiago',  // Chile
        8 => 'America/Lima',      // Perú
        9 => 'America/La_Paz',    // Bolivia
        10 => 'America/Asuncion', // Paraguay
        11 => 'America/Montevideo', // Uruguay
        14 => 'America/Argentina/Buenos_Aires' // Argentina
        
    ];
    
    return $map[$pais_id] ?? 'America/Bogota'; 
}

function getZonahorariaUser($userID){
    include_once('../models/usuarios.php');
    $usuario_Class = new Usuarios();
    $zonaHoraria = $usuario_Class->getZonaHoraria($userID);

    // Si hay registro válido en log, lo retorna
    if (!empty($zonaHoraria)) {
        return $zonaHoraria;
    }

    // Si no hay nada, retorna null (NO Bogotá aquí)
    return null;
}



function limpiarUTF8($data) {
    if (is_array($data)) {
        foreach ($data as $key => $value) {
            $data[$key] = limpiarUTF8($value);
        }
    } else if (is_string($data)) {
        return mb_convert_encoding($data, 'UTF-8', 'UTF-8');
    }
    return $data;
}

if (isset($datos)) {
    $datos = limpiarUTF8($datos);
}