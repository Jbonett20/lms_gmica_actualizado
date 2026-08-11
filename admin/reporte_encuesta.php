<style>
	/* Centrando la tabla */
	.table-container {
		display: flex;
		justify-content: center;
		align-items: center;
		margin-top: 20px;
		/* Espaciado opcional */
	}

	/* Estilo para el thead */
	.table thead {
		background-color: #808080;
		/* Color de fondo del encabezado */
		color: white;
		/* Color del texto en el encabezado */
	}

	/* Opcional: Ajustar ancho de columnas */
	.table th,
	.table td {
		text-align: center;
		/* Centrar el texto en las celdas */
		vertical-align: middle;
		/* Centrar verticalmente */
	}
</style>
<?php include 'src/seguridad.php'; ?>
<?php include 'controllers/reporte_encuesta.php';
$location = 'reporting';
$locData  = true;
$Asist    = true;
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
	<?php include 'src/tittle.php'; ?>
	<?php include 'src/header.php'; ?>
	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
</head>

<body class="document-body ">
	<!-- Main Container Fluid -->
	<div class="container-fluid menu-hidden sidebar-hidden-phone fluid menu-left">
		<!-- Sidebar menu & content wrapper -->
		<div id="wrapper">
			<?php include 'src/menu.php'; ?>
			<!-- Contenido proyectos -->
			<div id="content">
				<?php include 'src/top_nav_bar.php'; ?>
				<ul class="breadcrumb">
					<li>Usted está en: </li>
					<li><a href="../admin/" class="glyphicons address_book"><i></i> LUDUS LMS</a></li>
					<li class="divider"><i class="fa fa-caret-right"></i></li>
					<li><a href="../admin/rep_encuesta.php">Reporte de Encuestas</a></li>
				</ul>
				<!-- inner -->
				<div class="innerLR">
					<!-- heading -->
					<div class="innerB">
						<h2 class="margin-none pull-left">Reporte de Encuestas</h2>

						<div class="clearfix"></div>
					</div>
					<!-- // END heading -->
					<!-- contenido interno -->
					<div class="widget widget-heading-simple widget-body-gray">
						<div class="widget-body">
							<div class="row">
								<div class="col-md-12">
									<h5 style="text-align: justify; ">Aquí encuentra las opciones para filtrar de forma estructurada la información de las encuestas.</h5></br>
								</div>
							</div>
							<div class="separator bottom"></div>
							<div class="row">
								<form action="reporte_encuesta.php" method="post" onsubmit="return validate()">

									<div class="row">

										<div class="col-md-4 col-12">
											<div class="form-group">
												<label class="control-label" for="encuesta_id" style="padding-top:8px;">
													Encuesta:
												</label>

												<div class="input-group date">
													<select style="width: 100%;" id="encuesta_id" name="encuesta_id">
														<option value="">Seleccionar encuesta</option>

														<?php foreach ($encuesta as $key => $val) { ?>
															<option value="<?php echo $val['encuesta_id']; ?>"
																<?php if (isset($_POST['encuesta_id']) && ($_POST['encuesta_id'] == $val['encuesta_id'])) { ?>
																selected="selected"
																<?php } ?>>

																<?php echo $val['encuesta']; ?>
															</option>
														<?php } ?>

													</select>
												</div>
											</div>
										</div>

										<div class="col-md-4 col-12">
											<div class="form-group">
												<label class="control-label" for="courseSel" style="padding-top:8px;">
													Curso:
												</label>

												<div class="input-group">
													<select style="width: 100%;" id="courseSel" name="courseSel" disabled>
													</select>
												</div>
											</div>
										</div>

										<div class="col-md-4 col-12">
											<div class="form-group">
												<label class="control-label" for="Selpais" style="padding-top:8px;">
													País:
												</label>

												<div class="input-group">
													<select style="width: 100%;" id="Selpais" name="Selpais" disabled>
													</select>
												</div>
											</div>
										</div>

									</div>

									<div class="row mt-3">

										<div class="col-md-10"></div>

										<div class="col-md-2 text-end">
											<button type="button" class="btn btn-sm btn-success" id="btn_consultar" style="border-radius: 5px;">
												<i class="fa fa-search"></i> Consultar
											</button>

											<button type="submit" class="btn btn-sm btn-primary" name="opcn" value="descargar" style="border-radius: 5px; backgound-color:#808080 !important">
												<i class="fa fa-download"></i> Descargar
											</button>
										</div>

									</div>

								</form>
							</div>
						</div>
					</div>

					<div class="box-body no-padding">
						<div class="row">
							<div class="col-md-12">
								<div style="height: auto;">
									<div class="table-container responsive">
										<table class="table table-striped table-hover" id="tablaReporte">
											<thead>
												<tr>
													<th>IDENTIFICACIÓN</th>
													<th>NOMBRE</th>
													<th>PAIS</th>
													<th>SEDE</th>
													<th>EMPRESA</th>
													<th>TRAYECTORIA</th>
													<th>CURSO</th>
													<!-- <th>PROFESOR</th> -->
													<th>ENCUESTA</th>
													<th>PREGUNTA</th>
													<th>RESPUESTA</th>
													<th>FECHA DE RESPUESTA</th>
												</tr>
											</thead>
											<tbody>
											</tbody>
										</table>
									</div>
								</div>
							</div>
							<!-- /.col -->
						</div>
						<!-- /.row -->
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
		<?php include 'src/footer.php'; ?>
	</div>
	<!-- // Main Container Fluid END -->
	<?php include 'src/global.php'; ?>

	<!-- DataTables -->
	<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
	<script src="js/reporte_encuesta.js"></script>
</body>

</html>