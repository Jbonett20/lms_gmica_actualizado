<?php include('src/seguridad.php'); ?>
<?php include('controllers/asignaciones.php');
$location = 'education';
$qtip = 'qtip';
$locData = true;

?>
<!DOCTYPE html>
<html
    class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat">

<head>
    <?php include('src/tittle.php'); ?>
    <?php include('src/header.php'); ?>
    <style>
    .curso_texto {
        color: #609450;
    }

    .has-switch span.switch-danger {
        background-color: #609450;
        border: none !important;
    }

    .has-switch[data-on*="danger"] {
        border-color: #609450;
    }

    .btn-primary {
        background: #808080;
        color: #fff;
        border-color: #808080;
    }

    footer {
        position: fixed;
        bottom: 0;
        width: 100%;
        background-color: #343a40;
        color: white;
        text-align: center;
        padding: 15px;
    }

    body {
        display: grid;
        grid-template-rows: 1fr auto;
        min-height: 100vh;
    }

    .listaUser {
        background-color: purple !important;
        border-color: purple !important;
    }
    </style>
</head>

<body class="document-body ">
    <!-- Main Container Fluid -->
    <div class="container-fluid menu-hidden sidebar-hidden-phone fluid menu-left">
        <!-- Sidebar menu & content wrapper -->
        <div id="wrapper">
            <?php include('src/menu.php'); ?>
            <!-- Contenido proyectos -->
            <div id="content">
                <?php include('src/top_nav_bar.php'); ?>
                <ul class="breadcrumb">
                    <li>Usted está en: </li>
                    <li><a href="../admin/" class="glyphicons keynote"><i></i> LUDUS LMS</a></li>
                    <li class="divider"><i class="fa fa-caret-right"></i></li>
                    <li><a href="../admin/asignaciones.php">Asignación de Estudiantes</a></li>
                </ul>
                <div class="innerLR">
                    <div class="innerB">
                        <h2 class="margin-none pull-left">Asignación de Estudiantes, Empresa: <strong
                                class="text-primary"><?php echo $_SESSION['dealer']; ?></strong></h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="widget widget-heading-simple widget-body-gray">
                        <div class="widget-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 style="text-align: justify; ">Aquí encuentra las opciones para asignar un
                                        estudiante o varios a las sesiones de educación presencial disponibles.<br></h5>
                                    <button type="button" data-toggle="print"
                                        class="btn btn-default print hidden-print"><i class="fa fa-fw fa-print"></i>
                                        Imprimir Listado</button>
                                    <?php if (($_SESSION['id_rol'][0]['rol_id']) == 1) { ?>
                                    <?php if (
											($datoSchedule['type'] == 'MFR')
											&& $datoSchedule['finalizado'] === '0'
										) { ?>
                                    <button id="Cerrar_MFR" type="button" class="btn btn-danger"><i
                                            class="fa fa-fw fa-check"></i>Activar actividades o terminar curso</button>
                                    <?php } elseif (
											($datoSchedule['type'] == 'MFR')
											&& $datoSchedule['finalizado'] === '1'
										) { ?>
                                    <button type="button" class="btn btn-danger" disabled><i
                                            class="fa fa-fw fa-check"></i>Activar actividades o terminar curso</button>
                                    <?php }
									} ?>
                                </div>
                            </div>
                            <div class="separator bottom"></div>
                            <div class="row">
                                <div class="col-md-8">
                                    <?php echo ("<strong class='text-primary'>CURSO: " . $datoSchedule['newcode'] . '</strong> - ' . $datoSchedule['course'] . "<br><strong class='text-primary'>MÓDULO: </strong> " . $datoSchedule['module'] . "<br><strong class='text-primary'>FECHA: </strong> " . $datoSchedule['start_date'] . " - " . $datoSchedule['end_date'] . "<br><strong class='text-primary'>UBICACIÓN:</strong> " . $datoSchedule['living'] . "<br><strong class='text-primary center'>CIUDAD: </strong><strong>" . $datoSchedule['area'] . "</strong>"); ?>
                                    <?php
									@session_start();
									if (isset($_SESSION['max_rol']) && $_SESSION['max_rol'] > 5) { ?>
                                    </br>
                                    </br>
                                    <div class="col-md-10">
                                        <form method="post"
                                            action="op_asignaciones.php?schedule_id=<?php echo $_GET['schedule_id']; ?>">
                                            <label class="control-label text-primary" for="dealer_id">EMPRESA:</label>
                                            <select style="width: 100%;" id="dealer_id" name="dealer_id"
                                                onchange="this.form.submit();">
                                                <?php foreach ($listadosConcesionarios as $key => $Data_listados) { ?>
                                                <option value="<?php echo ($Data_listados['dealer_id']); ?>"
                                                    <?php if (isset($_POST['dealer_id']) && $_POST['dealer_id'] == $Data_listados['dealer_id']) { ?>selected="selected"
                                                    <?php } ?>><?php echo ($Data_listados['dealer']); ?></option>
                                                <?php } ?>
                                            </select>
                                        </form>
                                    </div>

                                    <!-- modal de ver asignados -->
                                    <div class="modal fade" id="modalAsignados" tabindex="-1"
                                        aria-labelledby="modalAsignadosLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-xl modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg"
                                                style="top: 12px; font-size: 1.50rem;">
                                                <div class="modal-header">
                                                    <h4 class="modal-title" id="modalAsignadosLabel">Concesionarios con
                                                        asignaciones</h4>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Cerrar"><span
                                                            aria-hidden="true">&times;</span></button>
                                                </div>

                                                <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                                                    <div id="contenidoAsignados" class="px-2 py-2">
                                                        <!-- Aquí se carga dinámicamente el contenido -->
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger"
                                                        data-dismiss="modal">Cerrar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- // Group END -->
                                    <?php } else { ?>
                                    <div class="col-md-12">
                                        <label class="control-label text-primary" for="dealer_id">EMPRESA:</label>
                                        <select style="width: 100%;" id="dealer_id" name="dealer_id" disabled>
                                            <option selected value="<?php echo $_SESSION['dealer_id']; ?>">
                                                <?php echo $_SESSION['dealer']; ?></option>
                                        </select>
                                        <input type="hidden" name="dealer_id"
                                            value="<?php echo $_SESSION['dealer_id']; ?>">
                                    </div>
                                    <?php } ?>
                                </div>
                                <div class="col-md-4">
                                    <strong class="text-primary">Trayectorias para asignación: </strong><br>
                                    <?php foreach ($cargosSchedule as $iID => $dataCargos) { ?>
                                    <?php echo ("<i class='fa fa-fw icon-identification'></i>" . $dataCargos['charge'] . "<br>"); ?>
                                    <?php } ?>
                                    <br>
                                    <br>
                                    <?php $fecha_max = substr($datoSchedule['max_inscription_date'], 0, 4) . "" . substr($datoSchedule['max_inscription_date'], 5, 2) . "" . substr($datoSchedule['max_inscription_date'], 8, 2); ?>
                                    <?php if ($cantidad_usuarios > 0) { ?>
                                    <div class="ajax-loading hide" id="loading_asignacion">
                                        <i class="fa fa-spinner fa fa-spin fa fa-4x"></i>
                                    </div>
                                    <?php if ($fecha_max >= date("Ymd") || $_SESSION['max_rol'] >= 6) { ?>
                                    <button type="button" class="btn btn-success hidden-print" style="background-color:#808080 !important;" id="EnvResults" <?php if ($datoSchedule['finalizado'] === '1') {
																															echo 'disabled';
																														} ?>><i class="fa fa-check-circle"></i> Guardar Asignación</button>
                                    <?php } ?>
                                    <!-- // Table elements END -->
                                    <?php } ?>
                                </div>
                                <?php
								if (isset($_SESSION['max_rol']) && $_SESSION['max_rol'] > 5) { ?>
                                <div class="col-md-2">
                                    <br>
                                   <button class="btn btn-success" data-toggle="modal" data-target="#modalAsignados"
                                        data-schedule="<?= $schedule_id ?>" style="border-radius:2px; background-color:808080!important;">
                                        Listado de usuarios asignados por empresa
                                    </button>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <?php if ($datoSchedule['type'] == "OJT") { ?>
                    <div class="widget widget-heading-simple widget-body-white" id="ResultadosSesiones">
                        <!-- Widget heading -->
                        <div class="widget-head">
                            <h4 class="heading glyphicons list"><i></i> Curso OJT, no requiere inscripciones </h4>
                        </div>
                    </div>
                    <?php } else { ?>
                    <?php if (isset($cantidad_usuarios)) { ?>
                    <div class="widget widget-heading-simple widget-body-white" id="ResultadosSesiones">
                        <!-- Widget heading -->
                        <div class="widget-head">
                            <h4 class="heading glyphicons list"><i></i> Alumnos disponibles: </h4>
                        </div>
                        <!-- // Widget heading END -->
                        <div class="widget-body widget-employees">
                            <!-- Total elements-->
                            <ul class="team">
                                <li style="border: solid 1px rgba( 0, 0, 0, 0.1 );">
                                    <span class="crt" style="color: black"><?php echo ($cantidad_usuarios); ?></span>
                                    <span class="strong text-primary">Total Registros</span>
                                    <span class="muted"> &nbsp;</span>
                                </li>
                                <li style="border: solid 1px rgba( 0, 0, 0, 0.1 );">
                                    <span class="crt" style="color: black" id="Cant_sel">
                                        <?php echo count($listadoInscritos); ?> </span>
                                    <span class="strong text-success">Seleccionados</span>
                                    <span class="muted"> &nbsp;</span>
                                </li>
                                <li style="border: solid 1px rgba( 0, 0, 0, 0.1 );">
                                    <span class="crt" style="color: black"
                                        id="Cant_cap"><?php echo ($DatosSchedule_Dealer['max_size'] - count($listadoInscritos)); ?></span>
                                    <span class="strong text-primary">Cupos</span>
                                    <span class="muted">Disponibles</span>
                                </li>
                            </ul>
                            <div class="form-inline separator bottom small" style="margin-left: 5px">
                                <input type="hidden" name="Cant_capOriginal" id="Cant_capOriginal"
                                    value="<?php echo ($DatosSchedule_Dealer['max_size']); ?>">
                                <!-- <span class="text-success">Total de registros: </span> | <span class="text-danger">Seleccionados: <span id="Cant_sel"><?php echo count($listadoInscritos); //$datoSchedule['inscriptions']; 
																																									?></span></span> | <span class="text-primary">Capacidad: <span id="Cant_cap"><?php echo ($DatosSchedule_Dealer['max_size'] - count($listadoInscritos)); ?></span> (Cupos)</span>  -->
                                <span class="text-inverse"> <i class="icon-user-2 innerR text-primary"></i> Inscripción
                                    hasta:
                                    <strong><?php echo substr($datoSchedule['max_inscription_date'], 0, 10); ?></strong></span><?php if ($fecha_max < date("Ymd")) { ?><span
                                    class="text-danger"> <strong> VENCIDA !</strong></span><?php } ?>
                                <?php
										$var_ctrl = $DatosSchedule_Dealer['max_size'];
										?>
                                <div class="row">
                                    <div class="col-md-10">
                                        <div class="input-group">
                                            <input class="form-control" id="busqueda_pal" name="busqueda_pal"
                                                type="text" placeholder="Busqueda" value="" />
                                            <span class="input-group-addon">
                                                <i class="fa fa-search"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" id="boton_filtro"
                                            class="btn btn-primary pull-rigth">Buscar <i
                                                class="fa fa-search"></i></button>
                                        <input type="hidden" id="dealer_id" name="dealer_id"
                                            value="<?php echo isset($_POST['dealer_id']) ? $_POST['dealer_id'] : ''; ?>">
                                        <input type="hidden" id="schedule_id" name="schedule_id"
                                            value="<?php echo $_GET['schedule_id']; ?>">
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-md-10">
                                        <div class="input-group">
                                            <input class="form-control" id="txt_asignacion" name="txt_asignacion"
                                                type="text" value="" />
                                            <span class="input-group-addon">
                                                <i class="fa fa-list"></i>
                                            </span>
                                        </div>
                                        <p>Ingrese los números de documentos separados por comas (1052,1053) </p>
                                    </div>
                                    <div class="col-md-2">
                                        <?php $disabled = ($datoSchedule['finalizado'] === '1') ? 'disabled' : ''; ?>
                                        <button type="button" id="btn_asignacion" <?php echo $disabled; ?>
                                            class="btn btn-primary pull-rigth">Asignación Masiva</button>
                                    </div>
                                </div>
                            </div>
                            <!-- // Total elements END -->
                            <!-- Table elements-->
                            <?php if ($var_ctrl > 0 || $DatosSchedule_Dealer['inscriptions'] > 0) {
										$usuariosAprobados = [];
										$usuariosReprobados = [];
										$usuariosEnProceso = [];
										$usuariosInvitados = [];

										// Verifica si hay prerrequisitos
										if (!empty($Prerrequisitos)) {
											include_once('info_prerrequisitos.php');
											$prerequisite_user_ids = [];

											// Obtener los IDs de los cursos prerequisitos
											foreach ($Prerrequisitos as $prerrequisito) {
												if (isset($prerrequisito['cursoPre'])) {
													// Obtener los IDs de usuario asociados a cada 'cursoPre'
													$userPre = Asignaciones::consultaPrerrequitosUser($prerrequisito['cursoPre']);
													// Acumular los user_ids
													if (!empty($userPre)) {
														$prerequisite_user_ids = array_merge($prerequisite_user_ids, array_column($userPre, 'user_id'));
													}
												}
											}

											// Contar la cantidad de cursos prerequisitos
											$total_prerequisites = count($Prerrequisitos);

											// Filtrar usuarios que han aprobado la misma cantidad de cursos prerequisitos
											$usuarios_filtrados = array_filter($datos_Usuarios, function ($usuario) use ($prerequisite_user_ids, $total_prerequisites) {
												$count = array_count_values($prerequisite_user_ids)[$usuario['user_id']] ?? 0;
												return $count === $total_prerequisites;
											});
											if (count($usuarios_filtrados) > 0) {
												foreach ($usuarios_filtrados as $usuario) {
													// Verifica si 'statusCurso' está definido, si no, asigna un valor predeterminado
													$statusCurso = isset($usuario['statusCurso']) ? $usuario['statusCurso'] : "SIN ASIGNAR";

												switch ($statusCurso) {
													case 'APROBADO':
														$usuariosAprobados[] = $usuario;
														break;
													case 'REPROBADO':
														$usuariosReprobados[] = $usuario;
														break;
													case 'EN PROCESO':
														$usuariosEnProceso[] = $usuario;
														break;
													case "SIN ASIGNAR":
														$usuariosInvitados[] = $usuario;
														break;
													case "ASIGNADO":
														$usuariosInvitados[] = $usuario;
														break;
												}
												}
											} else {
												include_once('tablaSinPrerrequisitos.php');
											}
										} else {
											// Si no hay prerrequisitos, procesar todos los usuarios
											foreach ($datos_Usuarios as $usuario) {
												$statusCurso = isset($usuario['statusCurso']) ? $usuario['statusCurso'] : "SIN ASIGNAR";

												switch ($statusCurso) {
													case 'APROBADO':
														$usuariosAprobados[] = $usuario;
														break;
													case 'REPROBADO':
														$usuariosReprobados[] = $usuario;
														break;
													case 'EN PROCESO':
														$usuariosEnProceso[] = $usuario;
														break;
													case "SIN ASIGNAR":
														$usuariosInvitados[] = $usuario;
														break;
													case "ASIGNADO":
														$usuariosInvitados[] = $usuario;
														break;
												}
											}
										}
									?>
                            <?php if (!empty($usuariosInvitados)) : ?>
                            <?php include_once('tablainvitados.php'); ?>
                            <?php endif; ?>
                            <?php if (!empty($usuariosEnProceso)) : ?>
                            <?php include_once('tablaEnProceso.php'); ?>
                            <?php endif; ?>
                            <?php if (!empty($usuariosReprobados)) : ?>
                            <?php include_once('tablaReprobados.php'); ?>
                            <?php endif; ?>
                            <?php if (!empty($usuariosAprobados)) : ?>
                            <?php include_once('tablaAprobados.php'); ?>
                            <?php endif; ?>
                            <?php } ?>
                        </div>
                    </div>
                    <?php } else { ?>
                    <div class="widget widget-heading-simple widget-body-white" id="ResultadosSesiones">
                        <!-- Widget heading -->
                        <div class="widget-head">
                            <h4 class="heading glyphicons list"><i></i> Alumnos disponibles:</h4>
                        </div>
                        <!-- // Widget heading END -->
                        <div class="widget-body">
                            <!-- Total elements-->

                            <div class="form-inline separator bottom small">
                                Total de registros: 0 - No hay alumnos para asignar
                            </div>
                            <!-- // Total elements END -->
                        </div>
                    </div>
                    <?php } ?>
                    <?php } ?>
                    <!-- Nuevo ROW-->
                    <div class="row row-app">

                    </div>
                    <!-- // END Nuevo ROW-->
                    <div class="separator bottom"></div>
                    <div class="separator bottom"></div>
                    <!-- // END contenido interno -->
                </div>
                <!-- // END inner -->
            </div>
            <!-- // END Contenido proyectos -->
        </div>
        <div class="clearfix"></div>
        <!-- // Sidebar menu & content wrapper END -->
        <?php include('src/footer.php'); ?>
    </div>
    <!-- // Main Container Fluid END -->
    <?php include('src/global.php'); ?>
    <script src="js/asignaciones.js?varRand=<?php echo (rand(10, 999999)); ?>"></script>
</body>

</html>