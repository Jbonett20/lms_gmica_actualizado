<?php include('src/seguridad.php'); ?>
<?php include('controllers/cursos_op_vct.php');
$location = 'education';
/* echo '<pre>';
print_r($registroConfiguracion);
die(); */
?>
<!DOCTYPE html>
<!--[if lt IE 7]> <html class="ie lt-ie9 lt-ie8 lt-ie7 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 7]>    <html class="ie lt-ie9 lt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 8]>    <html class="ie lt-ie9 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if gt IE 8]> <html class="animations ie gt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if !IE]><!-->
<html class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat">
<!-- <![endif]-->

<head>
	<?php include('src/tittle.php'); ?>
	<?php include('src/header.php'); ?>
	<style>
		.select-required {
			border: 1px solid rgb(186, 8, 8);
		}

		#description,
		#target,
		#prerequisites {
			max-width: 100%;
		}
	</style>
</head>

<body class="document-body ">
	<!-- Main Container Fluid -->
	<div class="container-fluid menu-hidden sidebar-hidden-phone fluid menu-left">
		<!-- Sidebar menu & content wrapper -->
		<div id="wrapper">
			<?php include('src/menu.php'); ?>
			<!-- Contenido General -->
			<div id="content">
				<?php include('src/top_nav_bar.php'); ?>
				<ul class="breadcrumb">
					<li>Estás aquí: </li>
					<li><a href="../admin/" class="glyphicons briefcase"><i></i> LUDUS LMS</a></li>
					<li class="divider"><i class="fa fa-caret-right"></i></li>
					<li><a href="../admin/cursos.php">Configuración Cursos</a></li>
				</ul>
				<!-- inner -->
				<div class="innerLR">
					<!-- heading -->
					<div class="innerB">
						<h2 class="margin-none pull-left">Configuración Cursos </h2>
						<div class="clearfix"></div>
					</div>
					<!-- // END heading -->
					<!-- contenido interno -->
					<div class="widget widget-heading-simple widget-body-white">
						<div class="widget-body">
							<div class="row">
								<div class="col-md-10">
								</div>
								<div class="col-md-2">
									<?php
									if (isset($_GET['back']) && $_GET['back'] == "inicio") {
										echo '<h5><a href="../admin/" class="glyphicons no-js unshare"><i></i>Regresar</a><h5>';
									} else {
										echo '<h5><a href="cursos.php" class="glyphicons no-js unshare"><i></i>Regresar</a><h5>';
									} ?>
								</div>
							</div>
						</div>
					</div>
					<div class="widget widget-heading-simple widget-body-white">
						<div class="widget-head">
							<?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'nuevo')) { ?><h4 class="heading glyphicons list"><i></i> Agregar ítem</h4><?php } ?>
							<?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar')) { ?><h4 class="heading glyphicons list"><i></i> Editar ítem</h4><?php } ?>
						</div>
						<div class="widget-body innerAll inner-2x">
							<form id="formulario_data" method="post" enctype="multipart/form-data" autocomplete="off">
								<input type="hidden" name="course_id" id="course_id" value="<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>">
								<div class="row innerLR">
									<div class="col-md-6">
										<div class="form-group">
											<label for="course">Nombre del Curso:</label>
											<input class="form-control" id="course" name="course" type="text" placeholder="Digite el nombre del curso" <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>value="<?php echo $registroConfiguracion['course']; ?>" <?php } ?> required />
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label for="specialty_id">Especialidad:</label>
											<select style="width: 100%;" id="specialty_id" name="specialty_id">
												<?php foreach ($listadosEspecialidades as $key => $Data_listados) { ?>
													<option value="<?php echo ($Data_listados['specialty_id']); ?>" <?php if (isset($registroConfiguracion['specialty_id']) && $registroConfiguracion['specialty_id'] == $Data_listados['specialty_id']) { ?>selected="selected" <?php } ?>><?php echo ($Data_listados['specialty']); ?></option>
												<?php } ?>
											</select>
										</div>
									</div>

								</div>

								<div class="row innerLR">
									<div class="col-md-6">
										<div class="form-group">
											<label for="description">Objetivo general:</label>
											<textarea id="description" name="description" class="form-control contador" rows="3" required>
												<?php
												if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) {
													echo $registroConfiguracion['description'];
												}
												?>
											</textarea>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label for="target">Objetivos específicos:</label>
											<textarea id="target" name="target" class="form-control contador" rows="3">
													<?php
													if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) {
														echo $registroConfiguracion['target'];
													}
													?>
												</textarea>
										</div>
									</div>

								</div>
								<?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar')) { ?>
									<div class="row innerLR">
										<div class="col-md-6">
											<label for="image">Imagen Actual:</label>
											<img class="form-control" id="ImgCurso" src="../assets/images/distinciones/<?php echo $registroConfiguracion['image']; ?>" style="width: 50px; height: 45px;" alt="<?php echo $registroConfiguracion['course']; ?>">
										</div>
										<div class="col-md-6">
											<div class="form-group">
												<label for="image_new">Imagen:</label>
												<div class="form-group" style="display: flex; gap: 30px">
													<div class="fileupload fileupload-new margin-none" data-provides="fileupload">
														<span class="btn btn-default btn-file" style="height: 100%; display: flex; align-items: center;">
															<span class="fileupload-new">Seleccionar</span>
															<span class="fileupload-exists">Cambiar Imagen</span>
															<!-- Aceptar JPG, JPEG y PNG -->
															<input type="file" class="margin-none" id="image_new" name="image_new" accept=".jpg,.jpeg,.png" />
														</span>
														<span class="fileupload-preview"></span>
														<a href="#" class="close fileupload-exists" data-dismiss="fileupload" style="float: none">&times;</a>
													</div>
													<button type="button" class="btn btn-primary" onclick="cargaImagen();">
														<i class="fa fa-check-circle"></i> Cambiar Imagen
													</button>
												</div>

											</div>
										</div>
										<div class="col-md-2">
											<div class="ajax-loading hide" id="loading_imagen">
												<i class="fa fa-spinner fa fa-spin fa fa-4x"></i>
											</div>
										</div>
									</div>
								<?php } ?>

								<div class="row innerLR">
									<div class="col-md-3">
										<div class="form-group">
											<label for="type">Tipo de curso:</label>
											<select style="width: 100%;" class="select-type" id="type" name="type">
												<option value=""></option>
												<option value="WBT" <?php if (isset($registroConfiguracion['type']) && $registroConfiguracion['type'] == "WBT") { ?>selected="selected" <?php } ?>>WBT</option>
												<option value="ILT" <?php if (isset($registroConfiguracion['type']) && $registroConfiguracion['type'] == "ILT") { ?>selected="selected" <?php } ?>>ILT</option>
												<option value="VCT" <?php if (isset($registroConfiguracion['type']) && $registroConfiguracion['type'] == "VCT") { ?>selected="selected" <?php } ?>>VCT</option>
												<option value="OJT" <?php if (isset($registroConfiguracion['type']) && $registroConfiguracion['type'] == "OJT") { ?>selected="selected" <?php } ?>>OJT</option>
												<option value="MFR" <?php if (isset($registroConfiguracion['type']) && $registroConfiguracion['type'] == "MFR") { ?>selected="selected" <?php } ?>>MFR</option>
											</select>
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<label for="pais_id">País:</label>
											<select style="width: 100%;" id="pais_id" name="pais_id[]" multiple>
												<?php
												$esEditarVer = isset($_GET['opcn']) && ($_GET['opcn'] === 'editar' || $_GET['opcn'] === 'ver');

												// Obtenemos seleccionados si estamos editando o viendo
												$paisesSeleccionados = [];
												if ($esEditarVer && isset($registroConfiguracion['pais_id'])) {
													$paisesSeleccionados = explode(',', (string)$registroConfiguracion['pais_id']);
												}

												// --- Opción "Todos los países" ---
												if ($esEditarVer) {
													// Marcamos si '0' está en la lista o es el único valor
													$selectedTodos = (in_array("0", $paisesSeleccionados) || $registroConfiguracion['pais_id'] === "0") ? 'selected' : '';
												} else {
													// En crear, por defecto seleccionado
													$selectedTodos = 'selected';
												}
												echo '<option value="0" ' . $selectedTodos . '>Todos los países</option>';

												// --- Pintar el resto de países ---
												foreach ($paises as $val) {
													if ($esEditarVer) {
														// Si "Todos los países" está seleccionado, no marcamos otros
														if (in_array("0", $paisesSeleccionados) || $registroConfiguracion['pais_id'] === "0") {
															$selected = '';
														} else {
															$selected = in_array($val['region_id'], $paisesSeleccionados) ? 'selected' : '';
														}
													} else {
														$selected = ''; // En crear, no seleccionamos otros
													}
													echo '<option value="' . $val['region_id'] . '" ' . $selected . '>' . $val['region'] . '</option>';
												}
												?>
											</select>
										</div>
									</div>



									<!-- Prerrequisitos -->
									<?php

									if (isset($_GET['opcn']) && $_GET['opcn'] == 'editar') {
										if (isset($_GET['id'])) {
											if (!empty($trayectorias_curso) && $trayectorias_curso != '' && $trayectorias_curso != 0) { ?>
												<div class="col-md-6">
													<div class="form-group">
														<label for="curso_prerrequisito">Prerrequisitos:</label>
														<?php
														// Extraemos los IDs de prerrequisitos en un array
														$cursoPrerrequisitoIDs = [];
														if (!empty($curso_prerrequisito) && is_array($curso_prerrequisito)) {
															foreach ($curso_prerrequisito as $prerrequisito) {
																if (isset($prerrequisito['prerequisite_id'])) {
																	$cursoPrerrequisitoIDs[] = $prerrequisito['prerequisite_id'];
																}
															}
														}
														?>
														<select style="width: 100%;" id="curso_prerrequisito" name="curso_prerrequisito[]" multiple>
															<?php foreach ($trayectorias_curso as $value) {
																// Asignar estrellas según el nivel
																$stars = '';
																switch ($value['nivel']) {
																	case 1:
																		$stars = '★★';
																		break;
																	case 2:
																		$stars = '★';
																		break;
																	case 3:
																		$stars = '☆';
																		break;
																	case 4:
																		$stars = '';
																		break;
																	case 5:
																		$stars = '★★★';
																		break;
																	default:
																		$stars = '';
																		break;
																}
															?>
																<option value="<?php echo $value['course_id']; ?>" <?php if (in_array($value['course_id'], $cursoPrerrequisitoIDs)) echo 'selected'; ?>>
																	<?php echo $stars . $value['course'] . "-" . $value['charge']; ?>
																</option>
															<?php } ?>
														</select>
													</div>
												</div>

									<?php }
										}
									} ?>
									<!-- fin prerrequisitos-->

									<div class="col-md-3">
										<div class="form-group">
											<label for="certificado">Genera certificado</label>
											<select class="selectCertificado" name="certificado" id="certificado" style="width: 100%;">
												<option value=""></option>
												<option value="1" <?php if (isset($registroConfiguracion['certificado']) && $registroConfiguracion['certificado'] == "1") { ?>selected="selected" <?php } ?>>SI</option>
												<option value="0" <?php if (isset($registroConfiguracion['certificado']) && $registroConfiguracion['certificado'] == "0") { ?>selected="selected" <?php } ?>>NO</option>
											</select>
										</div>
									</div>
								<div class="col-md-3">
									<div class="form-group">
										<label for="homologar_curso">Homologar con el Curso</label>
										<select class="selectCertificado" name="homologar_curso" id="homologar_curso" style="width: 100%;" disabled>
											<option value="">Seleccione un curso</option>
											<?php
											// Si hay un curso homologado seleccionado, mostrarlo
											if (isset($registroConfiguracion['homologar_curso_id']) && !empty($registroConfiguracion['homologar_curso_id'])) {
												$cursoHomologado = isset($registroConfiguracion['curso_homologado']['course']) ? $registroConfiguracion['curso_homologado']['course'] : '';
												if (!empty($cursoHomologado)) {
											?>
												<option value="<?php echo $registroConfiguracion['homologar_curso_id']; ?>" selected="selected">
													<?php echo $cursoHomologado; ?>
												</option>
											<?php
												}
											}
											?>
										</select>
									</div>
								</div>									<div class="col-md-6" style="<?php echo isset($registroConfiguracion['certificado']) && $registroConfiguracion['certificado'] == 1 ? 'display: block;' : 'display: none;' ?>" id="contentCursosCertificados">
										<div class="form-group">
											<label for="cursosCertificados">Cursos certificado</label>
											<select name="cursosCertificados" id="cursosCertificados" style="width: 100%;" multiple>
												<option value=""></option>
												<?php
												$valoresSeleccionadosArray = isset($registroConfiguracion['cursoscertificados']) ? explode(',', $registroConfiguracion["cursoscertificados"]) : [];

												foreach (@$listadoCursos as $value) {
													if (isset($_GET["id"]) && $value["course_id"] != $_GET["id"]) { ?>
														<option value="<?php echo @$value["course_id"]; ?>"
															<?php
															if (in_array($value['course_id'], $valoresSeleccionadosArray)) {
																echo 'selected="selected"';
															} ?>><?php echo @$value["newcode"] . " - " . @$value["course"]; ?></option>
													<?php } else { ?>
														<option value="<?php echo @$value["course_id"]; ?>">
															<?php echo @$value["newcode"] . " - " . @$value["course"]; ?>
														</option>
												<?php  }
												} ?>
											</select>
										</div>
									</div>


									<div class="col-md-12">
										<div class="form-group">
											<label for="prerequisites">Metodología:</label>
											<textarea id="prerequisites" name="prerequisites" class="form-control contador" rows="3">
													<?php
													if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) {
														echo $registroConfiguracion['prerequisites'];
													}
													?>
											</textarea>
										</div>
									</div>
								</div>

								<div class="row innerLR">
									<div class="col-md-6">
										<?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar')) { ?>
											<div class="form-group">
												<label for="target">Archivo para el curso:</label>
												<div class="fileupload fileupload-new margin-none" data-provides="fileupload">
													<span class="btn btn-default btn-file">
														<span class="fileupload-new">Seleccionar archivos .zip</span>
														<input type="file" class="margin-none" id="archivos" name="archivos" accept="application/zip" />
													</span>
													<span class="fileupload-preview"></span>
													<a href="#" class="close fileupload-exists" data-dismiss="fileupload" style="float: none">&times;</a></p>
												</div>
											<?php } ?>

											<?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'nuevo')) { ?>
												<div class="form-group" style="display: none;">
													<label for="target">Archivo para el curso:</label>
													<div class="fileupload fileupload-new margin-none" data-provides="fileupload">
														<span class="btn btn-default btn-file">
															<span class="fileupload-new">Seleccionar archivos .zip</span>
															<input type="file" class="margin-none" id="archivos" name="archivos" accept="application/zip" />
														</span>
														<span class="fileupload-preview"></span>
														<a href="#" class="close fileupload-exists" data-dismiss="fileupload" style="float: none">&times;</a></p>
													</div>
												<?php } ?>
												</div>
											</div>
											<div class="col-md-6">
												<?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar')) { ?>
													<div class="form-group">
														<label for="status_id">Estado:</label>
														<select style="width: 100%;" id="status_id" name="status_id">
															<?php if (!empty($charges_cursos)) { ?>
																<option value="1" <?php if ($registroConfiguracion['status_id'] == "1") { ?>selected="selected" <?php } ?>>Activo</option>
																<option value="2" <?php if ($registroConfiguracion['status_id'] == "2") { ?>selected="selected" <?php } ?>>Inactivo</option>
															<?php } else { ?>
																<option value="2" <?php if ($registroConfiguracion['status_id'] == "2") { ?>selected="selected" <?php } ?>>Inactivo</option>
															<?php } ?>
														</select>
														<?php if (empty($charges_cursos)) { ?>
															<h6 style="color: red;">NOTA: Solo se podrá activar el curso cuando tenga un módulo, una evaluación, preguntas de profundización, material de apoyo y esté atado al menos a una trayectoria.</h6>
														<?php } ?>
													</div>
												<?php } ?>
											</div>
									</div>
									<div class="row innerLR">
										<?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar')) { ?>
											<div class="col-md-6">
												<div class="form-group">
													<label for="target">Administrador de archivos:</label>
													<div id="tabla_archivos_vct" style="overflow: auto;">
													</div>
												</div>
											</div>
										<?php } ?>
									</div>
									<div class="separator"></div>
									<div class="form-actions">
										<?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'nuevo')) { ?>
											<button type="submit" class="btn btn-success" id="crearElemento"><i class="fa fa-check-circle"></i> Crear</button>
											<input type="hidden" id="opcn" name="opcn" value="crear">
										<?php } elseif (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar')) { ?>
											<input type="hidden" id="idElemento" name="idElemento" value="<?php echo $_GET['id']; ?>">
											<input type="hidden" id="imgant" name="imgant" value="<?php echo $registroConfiguracion['image']; ?>">
											<input type="hidden" id="opcn" name="opcn" value="editar">
											<button type="submit" class="btn btn-success" id="editarElemento"><i class="fa fa-check-circle"></i> Editar</button>
										<?php } ?>
										<button type="button" class="btn btn-default" id="retornaElemento"><i class="fa fa-times"></i> Cancelar</button>
									</div>
									<!-- // Form actions END -->
							</form>
						</div>
					</div>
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
			<!-- // END Contenido General -->
		</div>
		<div class="clearfix"></div>

		<!-- Modal editar archivos -->
		<form enctype="multipart/form-data" method="post" id="form_Editar_archivos"><br><br>
			<div class="modal fade" id="ModalEditar" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
				<div class="modal-dialog">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title">Editar archivo del curso</h4>
						</div>
						<div class="modal-body">
							<div class="widget widget-heading-simple widget-body-gray">
								<div class="widget-body">
									<!-- Row -->
									<div class="row">
										<div class="col-md-1">
										</div>
										<div class="col-md-5">
											<label class="control-label">Numero: </label>
											<input type="number" id="numero_archivo" name="numero_nuevo" class="form-control col-md-8" placeholder="Orden en que aparecera el archivo" required />
										</div>
										<div class="col-md-5">
											<label class="control-label">Nombre: </label>
											<input type="text" id="nombre_archivo" name="nombre_nuevo" class="form-control col-md-8" placeholder="Nombre del archivo" required />
										</div>
										<div class="col-md-1">
										</div>
									</div>
									<!-- Row END-->
									<div class="clearfix"><br></div>
									<!-- Row -->
									<div class="row">
										<div class="col-md-1">
										</div>
										<div class="col-md-4">
											<div class="fileupload fileupload-new margin-none" data-provides="fileupload">
												<span class="btn btn-default btn-file">
													<span class="fileupload-new">Imágen</span>
													<span class="fileupload-exists">Cambiar Imagen</span>
													<input type="file" class="margin-none" id="image" name="image" accept="image/*" />
												</span>
												<span class="fileupload-preview"></span>
												<a href="#" class="close fileupload-exists" data-dismiss="fileupload" style="float: none">&times;</a></p>
											</div>
										</div>
										<div class="col-md-1">
										</div>
										<div class="col-md-4">
											<div class="fileupload fileupload-new margin-none" data-provides="fileupload">
												<span class="btn btn-default btn-file">
													<span class="fileupload-new">Archivo</span>
													<span class="fileupload-exists">Cambiar Archivo</span>
													<input type="file" class="margin-none" id="archivo" name="archivo" accept="image/*, application/pdf, video/mp4" />
												</span>
												<span class="fileupload-preview"></span>
												<a href="#" class="close fileupload-exists" data-dismiss="fileupload" style="float: none">&times;</a></p>
											</div>
										</div>
										<div class="col-md-1">
										</div>
									</div>
									<!-- Row END-->
									<div class="clearfix"><br></div>
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<button type="submit" id="BtnEdicion" class="btn btn-primary">Editar</button>
						</div>
					</div>
				</div>
			</div>
		</form>
		<!-- Fin modal -->

		<!-- Modal crear archivo -->
		<form enctype="multipart/form-data" method="post" id="form_crear_archivo"><br><br>
			<div class="modal fade" id="Modal_crear_archivo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
				<div class="modal-dialog">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title">Crear archivo para el curso</h4>
						</div>
						<div class="modal-body">
							<div class="widget widget-heading-simple widget-body-gray">
								<div class="widget-body">
									<!-- Row -->
									<div class="row">
										<div class="col-md-1">
										</div>
										<div class="col-md-5">
											<label class="control-label">Numero: </label>
											<input type="number" id="crear_numero_archivo" name="crear_numero_nuevo" class="form-control col-md-8" placeholder="Oren en que aparecera el archivo" required />
										</div>
										<div class="col-md-5">
											<label class="control-label">Nombre: </label>
											<input type="text" id="crear_nombre_archivo" name="crear_nombre_nuevo" class="form-control col-md-8" placeholder="Nombre del archivo" required />
										</div>
										<div class="col-md-1">
										</div>
									</div>
									<!-- Row END-->
									<div class="clearfix"><br></div>
									<!-- Row -->
									<div class="row">
										<div class="col-md-1">
										</div>
										<div class="col-md-4">
											<div class="fileupload fileupload-new margin-none" data-provides="fileupload">
												<span class="btn btn-default btn-file">
													<span class="fileupload-new">Imágen</span>
													<span class="fileupload-exists">Cambiar Imagen</span>
													<input type="file" class="margin-none" id="crear_image_archivo" name="crear_image_archivo" accept="image/*" />
												</span>
												<span class="fileupload-preview"></span>
												<a href="#" class="close fileupload-exists" data-dismiss="fileupload" style="float: none">&times;</a></p>
											</div>
										</div>
										<div class="col-md-1">
										</div>
										<div class="col-md-4">
											<div class="fileupload fileupload-new margin-none" data-provides="fileupload">
												<span class="btn btn-default btn-file">
													<span class="fileupload-new">Archivo</span>
													<span class="fileupload-exists">Cargar Archivo</span>
													<input type="file" class="margin-none" id="crear_file" name="crear_file" accept="image/*, application/pdf, video/mp4" />
												</span>
												<span class="fileupload-preview"></span>
												<a href="#" class="close fileupload-exists" data-dismiss="fileupload" style="float: none">&times;</a></p>
											</div>
										</div>
										<div class="col-md-1">
										</div>
									</div>
									<!-- Row END-->
									<div class="clearfix"><br></div>
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<button type="submit" class="btn btn-primary">Crear</button>
						</div>
					</div>
				</div>
			</div>
		</form>
		<!-- Fin modal -->


		<!-- Modal crear pregunta-->
		<form enctype="multipart/form-data" method="post" id="form_crear_pregunta"><br><br>
			<div class="modal fade" id="Modal_Crear_pregunta" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
				<div class="modal-dialog">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title">Agregar una pregunta al curso</h4>
						</div>
						<div class="modal-body">
							<div class="widget widget-heading-simple widget-body-gray">
								<div class="widget-body">
									<!-- Row -->
									<div class="row">
										<div class="col-md-2">
											<label class="control-label">Numero: </label>
											<input type="number" id="numero_archivo" name="agregar_numero_nuevo_pregunta" class="form-control col-md-8" placeholder="No." required />
										</div>
										<div class="col-md-10">
											<label class="control-label">Pregunta: </label>
											<input type="text" id="nombre_archivo" name="agregar_nombre_nuevo_pregunta" class="form-control col-md-8" placeholder="Nombre del archivo" required />
										</div>
									</div>
									<!-- Row END-->
									<div class="clearfix"><br></div>

									<!-- Row -->
									<div class="row" id="row-respuestas">
										<div class="col-md-2">
											<label class="control-label">Correcta: </label>
											<select style="width: 100%;" id="select_respuesta_correcta1" name="respuesta1[]">
												<option value="si"> SI</option>
												<option value="no"> NO</option>
											</select>
										</div>
										<div class="col-md-10">
											<label class="control-label">Respuesta: </label>
											<textarea rows="2" class="form-control col-md-8" name="respuesta1[]" placeholder="Escribe la respuesta"></textarea>
										</div>
										<div class="clearfix"><br></div>
										<div class="clearfix"><br></div>
										<!--  -->
										<div class="col-md-2">
											<label class="control-label">Correcta: </label>
											<select style="width: 100%;" id="select_respuesta_correcta2" name="respuesta2[]">
												<option value="no"> NO</option>
												<option value="si"> SI</option>
											</select>
										</div>
										<div class="col-md-10">
											<label class="control-label">Respuesta: </label>
											<textarea rows="2" class="form-control col-md-8" name="respuesta2[]" placeholder="Escribe la respuesta"></textarea>
										</div>
										<div class="clearfix"><br></div>
										<div class="clearfix"><br></div>
										<!--  -->
										<div class="col-md-2">
											<label class="control-label">Correcta: </label>
											<select style="width: 100%;" id="select_respuesta_correcta3" name="respuesta3[]">
												<option value="no"> NO</option>
												<option value="si"> SI</option>
											</select>
										</div>
										<div class="col-md-10">
											<label class="control-label">Respuesta: </label>
											<textarea rows="2" class="form-control col-md-8" name="respuesta3[]" placeholder="Escribe la respuesta"></textarea>
										</div>
										<div class="clearfix"><br></div>
										<div class="clearfix"><br></div>
										<!--  -->
									</div>
									<!-- Row END-->
									<div class="clearfix"><br></div>

									<div class="row">
										<div class="col-md-11"></div>
										<div class="col-md-1">
											<a id="agregar_repuesta" href="" class="glyphicons circle_plus primary"><i></i></a>
										</div>
									</div>

									<!-- Row -->
									<!-- <div class="row">
					<div class="col-md-4">
						<div class="fileupload fileupload-new margin-none" data-provides="fileupload">
						  	<span class="btn btn-default btn-file">
						  		<span class="fileupload-new">Imágen</span>
						  		<span class="fileupload-exists">Cambiar Imagen</span>
							  	<input type="file" class="margin-none" id="agregar_image_pregunta" name="agregar_image_pregunta" accept="image/*"/>
							</span>
						  	<span class="fileupload-preview"></span>
						  	<a href="#" class="close fileupload-exists" data-dismiss="fileupload" style="float: none">&times;</a></p>
						</div>
					</div>
					<div class="col-md-7">
					</div>
					<div class="col-md-1">
                        <a id="agregar_repuesta" href="" class="col-md-3 glyphicons circle_plus primary"><i></i></a>
					</div>
				</div> -->
									<!-- Row END-->
									<div class="clearfix"><br></div>
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<button type="submit" class="btn btn-primary">Crear</button>
						</div>
					</div>
				</div>
			</div>
		</form>
		<!-- Fin modal crear prpegunta-->

		<!-- Modal crear pregunta-->
		<form enctype="multipart/form-data" method="post" id="form_editar_pregunta"><br><br>
			<div class="modal fade" id="Modal_editar_pregunta" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
				<div class="modal-dialog">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title">Agregar una pregunta al curso</h4>
						</div>
						<div class="modal-body">
							<div class="widget widget-heading-simple widget-body-gray">
								<div class="widget-body">
									<!-- Row -->
									<div class="row">
										<div class="col-md-2">
											<label class="control-label">Numero: </label>
											<input type="number" id="editar_numero_archivo" name="agregar_numero_nuevo_pregunta" class="form-control col-md-8" placeholder="No." required />
										</div>
										<div class="col-md-10">
											<label class="control-label">Pregunta: </label>
											<input type="text" id="editar_nombre_archivo" name="agregar_nombre_nuevo_pregunta" class="form-control col-md-8" placeholder="Nombre del archivo" required />
										</div>
									</div>
									<!-- Row END-->
									<div class="clearfix"><br></div>

									<!-- Row -->
									<div class="row" id="row-editar-respuestas">
									</div>

									<!-- Row END-->
									<div class="clearfix"><br></div>

									<!-- Row -->
									<!-- <div class="row">
					<div class="col-md-4">
						<div class="fileupload fileupload-new margin-none" data-provides="fileupload">
						  	<span class="btn btn-default btn-file">
						  		<span class="fileupload-new">Imágen</span>
						  		<span class="fileupload-exists">Cambiar Imagen</span>
							  	<input type="file" class="margin-none" id="agregar_image_pregunta" name="agregar_image_pregunta" accept="image/*"/>
							</span>
						  	<span class="fileupload-preview"></span>
						  	<a href="#" class="close fileupload-exists" data-dismiss="fileupload" style="float: none">&times;</a></p>
						</div>
					</div>
					<div class="col-md-7">
					</div>
					<div class="col-md-1">
                        <a id="agregar_repuesta" href="" class="col-md-3 glyphicons circle_plus primary"><i></i></a>
					</div>
				</div> -->
									<!-- Row END-->
									<div class="clearfix"><br></div>
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<button type="submit" class="btn btn-primary">Editar</button>
						</div>
					</div>
				</div>
			</div>
		</form>
		<!-- Fin modal crear prpegunta-->

		<!-- // Sidebar menu & content wrapper END -->

	</div>
	<!-- // Main Container Fluid END -->
	<?php include('src/global.php'); ?>
	<script src="js/cursos_op_vct.js?version=<?php echo md5(time()); ?> "></script>
</body>

</html>