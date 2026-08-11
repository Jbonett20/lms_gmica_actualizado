<?php include('src/seguridad.php'); ?>
<?php
if (!isset($_GET['id'])) {
	if (isset($_SESSION['idUsuario'])) {
		$_GET['id'] = $_SESSION['idUsuario'];
	} else {
		header("location: login");
	}
}
include('controllers/actividades.php');

$location = 'biblioteca';
$qtip = 'qtip';
$qTip_UI = 'true';
$PuedeCrearB = Fcn_TieneRolValue(14);
?>
<!DOCTYPE html>
<html class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat">
<!-- <![endif]-->

<head>
	<meta charset="gb18030">
	<?php include('src/tittle.php'); ?>
	<?php include('src/header.php'); ?>
</head>

<body class="document-body ">
	<!-- Main Container Fluid -->
	<div class="container-fluid menu-hidden sidebar-hidden-phone fluid menu-left">
		<!-- Sidebar menu & content wrapper -->
		<div id="wrapper">
			<?php include('src/menu.php'); ?>
			<!-- Content -->
			<div id="content">
				<?php include('src/top_nav_bar.php'); ?>
				<!-- Camino de Hormigas -->
				<!-- <ul class="breadcrumb">
					<li class="lang" key="Estás aquí">Estás aquí</li>
					<li><a href="../admin/" class="glyphicons bank"><i></i> LUDUS LMS</a></li>
					<li class="divider"><i class="fa fa-caret-right"></i></li>
					<li><a href="../admin/biblioteca.php" class="lang" key="Biblioteca">Biblioteca</a></li>
				</ul> -->
				<!-- inner -->
				<div class="innerLR">
					<!-- heading -->
					<!-- // END heading -->
					<!-- Sección biblioteca -->
					<div class="widget widget-heading-simple widget-body-white border-none widget-employees">
						<div class="widget-body padding-none border-none">
							<div class="row">

								<div class="col-md-12 detailsWrapper">
									<div class="innerAll" style="padding: 0px;">
										<div class="body">
											<div class="row padding">
												<div class="col-md-12">
													<!-- // Inicio cuerpo de la pagina -->

													<div class="widget widget-heading-simple widget-body-white">
														<!-- Widget heading -->
														<!-- <div class="widget-head">
														</div> -->
														<div class="widget-head" style="margin-top: 2rem;">
															<div style="display: flex;">
																<h4 class="heading glyphicons list lang" key="Total actividades"><i></i> Total actividades : </h4>
																<h5 style="margin: 5px 0px 0px 1rem;"> : </h5>
																<h4 id="total_actividades" style="margin: 5px 0px 0px 1rem;"> 0 </h4>
															</div>

														</div>
														<!-- // Widget heading END -->
														<style type="text/css" media="screen">
															#tabla>tbody>tr>td {
																color: black !important;
																text-align: center;
																border: 1px solid lightgray !important;
																height: 100px;
																font-size: 10px;
															}

															p.red {
																color: red;
															}

															p.green {
																color: green;
															}

															#tabla>tbody>tr>tr:nth-child(odd) {
																background-color: red !important;
															}

															#tabla>tbody>tr>tr:nth-child(even) {
																background-color: green !important;
															}

															#tabla>tbody>tr>tr:hover {
																background-color: yellow;
															}

															#mitabla>tbody>tr>td {
																background: white !important;
																color: black !important;
																text-align: center;
																border: 1px solid lightgray !important;
																height: auto !important;
																;
																font-size: 10px;
															}

															.eliminar_pregunta,
															.agregar_pregunta {
																cursor: pointer;
															}
															.regresar-button {
																background-color: #2572a8;
																color: white; 
																border: none;
																padding: 10px 20px;
																cursor: pointer;
															}
														</style>
														<div class="widget-body" style="border: none;">
															
															<!-- Table elements-->
															<div class="row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
																<form id="frmBuscarActividades">
																	<input type="hidden" name="opc" value="ctrActividades">
																	<div class="row">
																		<div class="col-md-8 col-12">
																			<div class="form-group">
																				<label class="col-md-2 control-label" for="tipo" style="margin-right: 3rem;">Curso:</label>
																				<div class="col-md-6">
																					<select  id="selectCurso" name="curso">
																					</select>
																				</div>
																			</div>
																		</div>
																		<!-- <div class="col-md-4 col-12">
																			<div class="form-group">
																				<label class="col-md-3 control-label" for="modulo">Módulo:</label>
																				<div class="col-md-9">
																					<select style="width: 100%;" id="modulo" name="modulo" require>
																					</select>
																				</div>
																			</div>
																		</div> -->
																		<div class="col-md-4 col-12">
																			<div class="form-group">
																				<div class="col-md-4">
																					<input class="btn primary" style=" color: white; background-color: #2572a8;" type="submit" value="Buscar Actividades">
																				</div>
																			</div>
																		</div>
																	</div>
																</form>
															</div>
															<table id="tabla" style="width: 100%;">
																<thead>
																	<tr>
																		<th style="width: 15%;"class="lang" key="Información">INFORMACIÓN</th>
																		<th style="width: 20%;"class="lang" key="Curso">CURSO</th>
																		<th style="width: 20%;"class="lang" key="Comentarios Instructor">COMENTARIOS INSTRUCTOR</th>
																		<th style="width: 20%;"class="lang" key="Mis Comentarios">MIS COMENTARIOS</th>
																		<th style="width: 5%;"class="lang" key="Resultado">RESULTADO</th>
																		<th style="width: 7%;"class="lang" key="Guía">GUÍA</th>
																		<th style="width: 7%;"class="lang" key="Entregado">ENTREGADO</th>
																		<th style="width: 100%;"class="lang" key="Responder">RESPONDER</th>
																	</tr>
																</thead>

																<tbody id="tablaBody">

																	<?php

																	if (isset($actividades)) {

																		foreach (@$actividades as $key => $value) { ?>
																			<tr>
																				<td>
																					<p class="<? echo $value['color'] ?>"> <?php echo 'Actividad: ' . $value['activity'] . '<br> Porcentaje: ' . $value['porcentaje'] . '<br> Sesión: ' . $value['schedule_id'] ?> </p>
																				</td>
																				<td> <strong style=" font-size: 12px"> Curso: <?php echo $value['course'] ?> </strong> <br> <span style=" font-size: 10px"> <?php echo $value['module'] ?> </span> <br> <?php echo 'Desde: ' . substr($value['desde'], 0, 10) . '<br> Hasta: ' . substr($value['hasta'], 0, 10); ?></td>
																				<td><?php echo $value['coments_teacher']; ?></td>
																				<td><?php echo $value['comentarios']; ?></td>
																				<td><?php echo $value['resultado']; ?></td>
																				<td>
																					<?php if ($value['adjunto'] != '') { ?>
																						<a class="archivo" data-toggle="modal" href="#myModal" data-archivo="../assets/actividades/<?php echo $value['adjunto']; ?>">Archivo</a>
																					<?php } ?>
																				</td>
																				<td>
																					<?php if ($value['archivo'] != '') { ?>
																						<a href="../assets/actividades_usuarios/<?php echo $value['archivo']; ?>" target="_blank">Adjunto</a>
																					<?php } ?>
																				</td>
																				<td align="center">
																					<?php if (isset($value['link']) && $value['link'] != '') { ?>
																						<a style="color: black; text-decoration: underline; font-size: 12px;" href="<?php echo $value['link'];  ?>"><span class="btn btn-success"><i class="fa fa-pencil"> Responder</i></span></a>
																					<?php } ?>
																				</td>
																			</tr>
																	<?php }
																	} ?>
															</table>
															<!-- // Table elements END -->
															<!-- Total elements-->
															<div class="form-inline separator bottom small">
																<?php if (isset($encuestas)) {
																	echo "Total de registros:";
																} ?><strong class='text-primary'>
																	<?php if (isset($encuestas)) {
																		echo count($encuestas);
																	} ?> </strong>
															</div>
															<!-- // Total elements END -->
														</div>
													</div>
													<style>
														.bloqueo {
															position: relative;
															background-color: rgba(255, 255, 255, 0.00);
															width: 830px;
															height: 850px;
														}
													</style>
													<!-- // Fin cuerpo de la pagina -->
													<!-- // Inicio pie de pagina -->
													<div class="separator bottom"></div>
													<!-- Modal -->
													<div class="modal fade" id="myModal" role="dialog">
														<div class="modal-dialog" style="width: 90%;">

															<!-- Modal content-->
															<div class="modal-content">
																<div class="modal-header">
																	<button type="button" class="close" data-dismiss="modal">&times;</button>
																	<h4 class="modal-title lang" key="Guía PDF">Guía PDF</h4>
																</div>
																<div class="modal-body" id="bodymodal" style="height: 500px;">
																</div>
																<div class="modal-footer">
																	<button type="button" class="btn btn-default lang" data-dismiss="modal" key="Close">Close</button>
																</div>
															</div>

														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<!-- // Fin class widget-heading  -->
					</div>
				</div>
			</div>
		</div>
		<div class="clearfix"></div>
		<!-- // Sidebar menu & content wrapper END -->
		<?php include('src/footer.php'); ?>
	</div>
	<!-- // Main Container Fluid END -->
	<script>
		/**
		 * @author Rafael Arrieta Salcedo 
		 * @Descripción Cursos asociados a un usuario
		 */
		(function() {
			$.ajax({
				type: "POST",
				url: "controllers/actividades.php",
				data: {
					opcn: "ctrCursos",
				},
				dataType: "JSON",
				success: function(data) {
					if (data.length <= 0) {
						return;
					}
					let cur = '<option value="">Seleccione un curso</option>'
					cur += data.map(m => {
						return `<option value="${m.course_id}">${m.course}</option>`
					}).join(" ");

					document.getElementById("selectCurso").innerHTML = cur
				},
			});
		})()


		$('body').on("click", ".archivo", function(e) {
			e.preventDefault();
			let url = $(this).data('archivo')
			console.log(url)
			let bodymodal = `<embed src="` + url + `#toolbar=0" width="100%" height="500">`;
			$('#bodymodal').html(bodymodal);
		});

		document.getElementById("frmBuscarActividades").addEventListener("submit", (e) => {
			e.preventDefault()
			let curso_id = document.getElementById("selectCurso").value
			if (!curso_id) {
				// Display a warning toast, with no title
				Command: toastr["error"]("Debe seleccionar un curso y un modulo...!")
				toastr.options = {
					"closeButton": false,
					"debug": false,
					"newestOnTop": false,
					"progressBar": true,
					"positionClass": "toast-top-right",
					"preventDuplicates": false,
					"onclick": null,
					"showDuration": "300",
					"hideDuration": "1000",
					"timeOut": "5000",
					"extendedTimeOut": "1000",
					"showEasing": "swing",
					"hideEasing": "linear",
					"showMethod": "fadeIn",
					"hideMethod": "fadeOut"
				}
				/*  alert("Debe seleccionar un curso y un modulo...")  */
				return
			}

			let data = {}
			data["opcn"] = "ctrActividades"
			data["curso"] = curso_id

			$.ajax({
				type: "POST",
				url: "controllers/actividades.php",
				data,
				dataType: "json",
				success: function(data) {
					// console.log(data)
					console.log(data.length);
					let total_actividades_modules = data.length > 0 ? data.length : 0
					if (data.length <= 0) {
						return;
					}

					let tr = data.map((e) => {
						let adjunto = (e.adjunto) ? `<a class="archivo" data-toggle="modal" href="#myModal" data-archivo="../assets/actividades/${e.adjunto}">Archivo</a>` : '';
						let archivo = (e.archivo) ? `<a href="../assets/actividades_usuarios/${e.archivo}" target="_blank">Adjunto</a>` : ''
						let link = (e.link) ? `<a style="color: black; text-decoration: underline; font-size: 12px;" href="${e.link}"><span class="btn btn-success"><i class="fa fa-pencil"> Responder</i></span></a>` : ''
						return `	<tr>
												<td>
													<p>Actividad: ${e.activity}<br> Porcentaje: ${e.porcentaje} <br> Sesión: ${e.schedule_id} </p>
												</td>
												<td>Curso: ${e.course}  <br> <span style=" font-size: 10px"> ${e.module} </span> <br> Desde: ${e.desde.substr(0,10)} <br> Hasta: ${e.hasta.substr(0,10)}</td>
												<td>${(e.coments_teacher) ? e.coments_teacher : ''}</td>
												<td>${(e.comentarios) ? e.comentarios : ''}</td>
												<td>${(e.resultado) ? e.resultado : ''}</td>
												<td>
													${adjunto}
												</td>
												<td>
													${archivo}
												</td>
												<td align="center">
													${link}
												</td>
											</tr>`
					}).join(" ");

					document.getElementById("tablaBody").innerHTML = tr
					document.querySelector("#total_actividades").innerHTML = total_actividades_modules;
				}
			});

		})
	</script>
	<?php include('src/global.php'); ?>
	<script src="js/actividades.js?v=<?php echo md5(time()); ?>"></script>
</body>

</html>