<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['schedule_id'])) {
	include_once('models/asignaciones.php');

	$datoSchedule = Asignaciones::consultaAsignacion($_GET['schedule_id'], "");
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
	} else {
		$_POST['dealer_id'] = $_SESSION['dealer_id'];
		$var_dealer_sel = $_POST['dealer_id'];
		 
	}
	$listadoInscritos = Asignaciones::listaUsuariosRegistrados($_GET['schedule_id'], $var_dealer_sel);
   $curso_id=$datoSchedule['course_id'];
	if (!isset($_POST['busqueda_pal']) || $_POST['busqueda_pal'] == "") {
		$datos = Asignaciones::consultaUsuariosAsig($_GET['schedule_id'], $var_dealer_sel,$curso_id);
	} else {
		$datos = Asignaciones::consultaUsuariosNoAsig($_GET['schedule_id'], $var_dealer_sel, $_POST['busqueda_pal'], "");
	
	}

	$datos_Usuarios = array_merge($listadoInscritos, $datos);
	$cantidad_usuarios = count($datos_Usuarios);
	$DatosSchedule_Dealer = Asignaciones::consultaSchedule($_GET['schedule_id'], $var_dealer_sel);

	// unset($Calificaciones_Class);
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
    $p = $_POST;
    $schedule_id = $p['schedule_id']; 
    $cedulas = $p['cedulas'];

    if (empty($cedulas)) {
        echo json_encode(['error' => true, 'message' => 'No se recibieron cédulas']);
        break;
    }

    $user_obj = new Usuarios();

    try {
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
                /* $correos_destino = Asignaciones::traerCorreos($value['user_id'], "../"); */
                $profesorCurso = User::getProfesorScheduleid($schedule_id);
                $profesor = $profesorCurso['profesorc'];
                $alumno = $value['first_name'];
                $correo = $value['email'];

                // Variables para el correo
                $variable_email = [
                    ['nombre' => '%alumno%', 'valor' => $alumno],
                    ['nombre' => '%curso%', 'valor' => $datoSchedule['course']],
                    ['nombre' => '%tipo%', 'valor' => $datoSchedule['type']],
                    ['nombre' => '%fechainicio%', 'valor' => $datoSchedule['start_date']],
                    ['nombre' => '%fechafin%', 'valor' => $datoSchedule['end_date']],
                    ['nombre' => '%profesor%', 'valor' => $profesor]
                ];

                // Enviar el correo
                Email::enviar($correo, "Asignación de curso", $variable_email, "../templates_email/Email_asignacion.php");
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
        Asignaciones::rollBack();
        echo json_encode(['error' => true, "message" => "Error al realizar la carga masiva: " . $e->getMessage()]);
    }

    break;

		case "GuardarSchedule":
			$p = $_POST;
			$user_obj = new Usuarios();
			/*Borra las asignaciones que tenga en schedule el concesionario*/
			if (isset($_SESSION['max_rol']) && $_SESSION['max_rol'] >= 5) {
				if (isset($_POST['dealer_id'])) {
					$var_dealer_sel = $_POST['dealer_id'];
				} else {
					$var_dealer_sel = $_SESSION['dealer_id'];
				}
			} else {
				$var_dealer_sel = $_SESSION['dealer_id'];
			}

			$dealer_schedule = Asignaciones::consultaSchedule($_POST['schedule_id'], $var_dealer_sel, '../');
			// echo "<pre>";
			// print_r($dealer_schedule);
			// echo ($schedule_id . " aqui");
			// print_r($var_dealer_sel);
			// die();

			/*Borra las asignaciones que tenga en schedule el concesionario*/
			/*Invita a los seleccionados*/
			if (!isset($_POST['DataSeleccionados'])) {
				$p["cedulas"] = substr($p["cedulas"], 0, -1);
				$usuarios = Asignaciones::mdlUsuarioBuscarUsuariosCargaMAsiva($p["cedulas"]);
				$_POST['DataSeleccionados'] = $usuarios['usuarios'];
				$p['DataSeleccionados'] = $usuarios['usuarios'];
			}


			$Users_select = explode(',', $_POST['DataSeleccionados']);
			$agregados = intval($dealer_schedule['max_size']) - count($Users_select);


			$cant_user = 0;
			// count( $Users_select ) > 0 || ( isset( $Users_select[0] ) && $Users_select[0] != '' ) &&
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
						/* print_r($datoSchedule);
						return; */
						$correos_destino = Asignaciones::traerCorreos($val_users, "../");
						$profesorCurso = User::getProfesorScheduleid($_POST['schedule_id']);
						$profesor = $profesorCurso['profesorc'];
						$alumno = $correos_destino['alumno'];
						$correo = $correos_destino['email'];
						$variable_email = [];
						$variable_email[] = ['nombre' => '%alumno%', 'valor' => $alumno];
						$variable_email[] = ['nombre' => '%curso%', 'valor' => $datoSchedule['course']];
						$variable_email[] = ['nombre' => '%tipo%', 'valor' => $datoSchedule['type']];
						$variable_email[] = ['nombre' => '%fechainicio%', 'valor' => $datoSchedule['start_date']];
						$variable_email[] = ['nombre' => '%fechafin%', 'valor' => $datoSchedule['end_date']];
						$variable_email[] = ['nombre' => '%profesor%', 'valor' => $profesor];
						Email::enviar($correo, "Asignación de curso", $variable_email, "../templates_email/Email_asignacion.php");
						$lista_correo = $correos_destino['email'];
						 $fecha_actual = strtotime(date("d-m-Y H:i:00",time()));
						 $fecha_entrada = strtotime($datoSchedule['start_date']);
						 include_once('email.php');
						 $correo = new EmailLudus();
						$mensaje = '<table>
											<thead>
												<td><img style="width: 100%;" src="https://www.autotrainacademy.com/assets/images/head_email.png"></td>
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
														<center><a style="color: #bd272c; text-decoration: underline;" text-decoration: underline;" href="https://isuzu.autotrainacademy.com"><strong>Ingresa aqu&iacute;: isuzu.autotrainacademy.com</strong></a></center>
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
													<img style="width: 100%;" src="https://www.autotrainacademy.com/assets/images/footer_email.png" >
													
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
			} else {
				if ($agregados < 0) {
					return;
					$message = "La cantidad de personas seleccionadas superan los cupos asignados";
					$tipo = "error";
				} else {
					$message = "No se han seleccionado asistentes para asignar al curso";
					$tipo = "information";
				}
				$resp = ['error' => true, "message" => $message, "tipo" => $tipo];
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
						<td><?php echo ('<img src="../assets/images/usuarios/' . $data['image'] . '" style="width: 40px;" alt="' . $data['first_name'] . ' ' . $data['last_name'] . '">'); ?></td>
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
							<?php if (isset($data['otras'])) { ?><br><a href="Otr_Asignacion" <?php if ($cant_otras >= 6) { ?>class="text-danger" <?php } ?> onclick="return false;" title="<?php echo $titulo_otr; ?>"><i class="fa fa-calendar"></i> Programado!! Este año: <?php echo ($cant_otras); ?> veces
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
								<a href="Historico" class="<?php echo ($class_result); ?>" onclick="return false;" title="<?php echo $titulo; ?>"><i class="fa <?php echo ($fa_result); ?>"></i> Ya Cursado!!</a><br>
							<?php } ?>
							<?php echo ($data['identification']); ?>
						</td>
						<td><?php echo ($data['headquarter']); ?></td>
						<td <?php if ($datoSchedule['city'] != $data['area']) { ?> style="color: red;" <?php } else { ?>style="color: green;" <?php } ?>><?php echo ($data['area']); ?></td>
						<td><?php
							foreach ($data['cargos'] as $iID => $cargos) {
								echo ("<i class='fa fa-fw icon-identification'></i> <span class='text-danger'>" . $cargos . '</span><br>');
							}
							?></td>
						<td>
							<input type="hidden" name="id" class="id" value="<?php echo $data['user_id']; ?>">
							<div class="nuevos make-switch" id="Sw_ChkAsig<?php echo $data['user_id']; ?>" data-on="danger" data-off="default">
								<input disabled="disabled" id="ChkAsig<?php echo $data['user_id']; ?>" type="checkbox" value="SI" <?php if ($data['YaenInvitacion'] > 0) { ?>checked="checked" <?php } ?> onchange="CheckAsigna('#ChkAsig<?php echo $data['user_id']; ?>',<?php echo $data['user_id']; ?>);">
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
