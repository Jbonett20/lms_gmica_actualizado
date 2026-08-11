<?php include('src/seguridad.php'); ?>
<?php include('controllers/reporte_asistencia_general.php');
$location = 'reporting';
$locData = true;
$Asist = true;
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
					<li><a href="../admin/" class="glyphicons address_book"><i></i> LUDUS LMS</a></li>
					<li class="divider"><i class="fa fa-caret-right"></i></li>
					<li><a href="../admin/reporte_asistencia.php">Reporte de Asistencia</a></li>
				</ul>
				<!-- inner -->
				<div class="innerLR">
					<!-- heading -->
					<div class="innerB">
						<h2 class="margin-none pull-left">Reporte de Asistencia</h2>
						<!--<div class="btn-group pull-right">
							<a href="dashboard_analytics.html?lang=en" class="btn btn-default"><i class="fa fa-fw fa-bar-chart-o"></i> Analytics</a>
							<a href="dashboard_users.html?lang=en" class="btn btn-default"><i class="fa fa-fw fa-user"></i> Users</a>
							<a href="dashboard_overview.html?lang=en" class="btn btn-primary"><i class="fa fa-fw fa-dashboard"></i> Overview</a>
						</div>-->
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
								<form action="reporte_asistencia_general.php" method="post" onsubmit="return validar();">

									<div class="col-md-5">
										<!-- Group -->
										<div class="form-group">
											<label class="col-md-2 control-label" for="encuesta_id" style="padding-top:8px;">Fecha Inicial:</label>
											<div class="col-md-10 input-group date">
												<input class="form-control" type="text" id="start_date" name="start_date" placeholder="Inicia el" <?php if (isset($_POST['start_date'])) { ?>value="<?php echo $_POST['start_date']; ?>" <?php } ?> autocomplete="off" required />
												<span class="input-group-addon">
													<i class="fa fa-th"></i>
												</span>
											</div>
										</div>
										<!-- // Group END -->
									</div>
									<div class="col-md-5">
										<!-- Group -->
										<div class="form-group">
											<label class="col-md-2 control-label" for="encuesta_id" style="padding-top:8px;">Fecha Final:</label>
											<div class="col-md-10 input-group date">
												<input class="form-control" type="text" id="end_date" name="end_date" placeholder="Finaliza el" <?php if (isset($_POST['end_date'])) { ?>value="<?php echo $_POST['end_date']; ?>" <?php } ?> autocomplete="off" required />
												<span class="input-group-addon">
													<i class="fa fa-th"></i>
												</span>
											</div>
										</div>
										<!-- // Group END -->
									</div>
									<div class="col-md-2"></div>
							</div>

							<div class="row">
								<div class="col-md-10">
									<!-- Group -->
									<div class="form-group">
										<label class="col-md-2 control-label" for="encuesta_id" style="padding-top:8px;">Curso:</label>
										<div class="col-md-10 input-group date">
											<select style="width: 100%;" id="course_id" name="course_id">
												<option value="">Todos los cursos</option>
												<?php foreach ($cursos as $key => $val) { ?>
													<option value="<?php echo $val['course_id']; ?>" <?php if (isset($_POST['course_id']) && ($_POST['course_id'] == $val['course_id'])) { ?> selected="selected" <?php } ?>><?php echo $val['course'] . ' - ' . $val['newcode']; ?></option>
												<?php } ?>
											</select>
										</div>
									</div>
									<!-- // Group END -->
								</div>
								<div class="col-md-1">
									<button type="submit" class="btn btn-success" name="opcn" value="getEncuestas"><i class="fa fa-search"></i> Consultar</button>
								</div>
								<div class="col-md-1">
									<button type="submit" class="btn btn-info" name="opcn" value="descargar"><i class="fa fa-download"></i> Descargar</button>
								</div>
								</form>
							</div>
						</div>
					</div>
					<?php if (isset($reporte)) { ?>
						<div class="box-body no-padding">
							<div class="row">
								<div class="col-md-12">
									<div style="height: auto;">
										<table class="table table-striped table-hover">
											<thead>
												<tr>
													<th>Sesión</th>
													<th>Curso</th>
													<th>Ubicación Alumno</th>
													<th>Alumno</th>
													<th>Puntaje</th>
													<th>Invitacion</th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ($reporte as $key => $value) { ?>
													<tr>
														<td><?php echo 'Sesión ' . $value['schedule_id'] . '<br> Inscritos ' . $value['inscriptions'] . '<br> Inicio: ' . $value['start_date'] . '<br> Fin: ' . $value['end_date'] ?></td>
														<td><?php echo $value['newcode'] . ' ' . $value['course'] . '<br> Tipo: ' . $value['type'] . '<br> Lugar: ' . $value['living'] . '<br> profesor: ' . $value['nom_instructor'] . ' ' . $value['ape_instructor'] ?></td>
														<td> <?php echo 'Sede ' . $value['headquarter'] . '<br> Ciudad ' . $value['area'] . '<br> Zona ' . $value['zone'] ?> </td>
														<td><?php echo $value['first_name'] . ' ' . $value['last_name'] . '<br> C.C. ' . $value['identification'] . '<br>' . $value['headquarter'] . ' - ' . $value['dealer'] ?></td>
														<td><?php echo $value['score'] ?></td>
														<td>
															<?php if ($value['status_id'] == 1) {
																echo 'Invitado';
															} elseif ($value['status_id'] == 2) {
																echo 'Asistió';
															} elseif ($value['status_id'] == 3) {
																echo 'No asistió';
															}
															?>
														</td>
													</tr>
												<?php } ?>
											</tbody>
										</table>
									</div>
								</div>
								<!-- /.col -->
							</div>
							<!-- /.row -->
						</div>
					<?php } ?>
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
	<script src="js/reporte_asistencia_general.js?v=<?php echo md5(time()); ?>"></script>
</body>

</html>