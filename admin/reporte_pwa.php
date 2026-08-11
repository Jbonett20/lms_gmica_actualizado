<?php include('src/seguridad.php'); ?>
<?php
// Cargar datos para los selects (país, empresa, trayectoria)
include_once('models/usuarios.php');
$usuario_Class = new Usuarios();
$listadoPaises = $usuario_Class->consultaPais();
$listadoEmpresas = $usuario_Class->consultaAllEmpresas('', '1');
$listadoTrayectorias = $usuario_Class->consultaAllDatosCargos('', '1');
unset($usuario_Class);
$script_select2v4 = 'select2v4';
?>
<?php include('controllers/reporte_pwa.php');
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
<!--  -->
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
					<li><a href="../admin/reporte_pwa.php">Reporte PMW</a></li>
				</ul>
				<!-- inner -->
				<div class="innerLR">
					<!-- heading -->
					<div class="innerB">
						<h2 class="margin-none pull-left">Reporte PMW</h2>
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
									<h5 style="text-align: justify; ">Aquí encuentra las opciones para filtrar de forma estructurada la información de la PMW.</h5></br>
								</div>
							</div>
							<div class="separator bottom"></div>
							<div class="row">
								<form id="consultaForm" action="reporte_pwa.php" method="post" onsubmit="return validar();">
								    <input type="hidden" name="opcn" id="opcn" value="consultar">
								    <div class="col-md-5">
										<!-- Group -->
										<div class="form-group">
											<label class="col-md-2 control-label" for="start_date1" style="padding-top:8px; white-space: nowrap;"">Fecha Inicial:</label>
											<div class="col-md-10 input-group date">
												<input class="form-control" type="text" id="start_date1" name="start_date1" placeholder="Inicia el" <?php if (isset($_POST['start_date1'])) { ?>value="<?php echo $_POST['start_date1']; ?>" <?php } ?> autocomplete="off" />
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
											<label class="col-md-2 control-label" for="end_date1" style="padding-top:8px; white-space: nowrap;"">Fecha Final:</label>
											<div class="col-md-10 input-group date">
												<input class="form-control" type="text" id="end_date1" name="end_date1" placeholder="Finaliza el" <?php if (isset($_POST['end_date1'])) { ?>value="<?php echo $_POST['end_date1']; ?>" <?php } ?> autocomplete="off" />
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
											<label class="col-md-2 control-label" for="search_query" style="padding-top:8px;">Buscar:</label>
											<div class="col-md-10 input-group">
												<input class="form-control" type="text" id="search_query" name="search_query" placeholder="Nombre o C.C." <?php if (isset($_POST['search_query'])) { ?>value="<?php echo $_POST['search_query']; ?>" <?php } ?> autocomplete="off" />
											</div>
										</div>
										<!-- Group END -->
									 </div>
                                    <!-- Filtro País -->
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label class="col-md-2 control-label" for="pais_id" style="padding-top:8px; white-space: nowrap;">País:</label>
                                            <div class="col-md-10 input-group">
                                                <select class="form-control" id="pais_id" name="pais_id">
                                                    <option value="">Todos los países</option>
                                                    <?php foreach ($listadoPaises as $pais) { ?>
                                                        <option value="<?php echo $pais['region_id']; ?>" <?php if (isset($_POST['pais_id']) && $_POST['pais_id'] == $pais['region_id']) { echo 'selected'; } ?>><?php echo $pais['region']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Filtro Empresa -->
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label class="col-md-2 control-label" for="empresa_id" style="padding-top:8px; white-space: nowrap;">Empresa:</label>
                                            <div class="col-md-10 input-group">
                                                <select class="form-control" id="empresa_id" name="empresa_id">
                                                    <option value="">Todas las empresas</option>
                                                    <?php foreach ($listadoEmpresas as $empresa) { ?>
                                                        <option value="<?php echo $empresa['dealer_id']; ?>" <?php if (isset($_POST['empresa_id']) && $_POST['empresa_id'] == $empresa['dealer_id']) { echo 'selected'; } ?>><?php echo $empresa['dealer']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Filtro Trayectoria -->
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label class="col-md-2 control-label" for="trayectoria_id" style="padding-top:8px; white-space: nowrap;">Trayectoria:</label>
                                            <div class="col-md-10 input-group">
                                                <select class="form-control" id="trayectoria_id" name="trayectoria_id">
                                                    <option value="">Todas las trayectorias</option>
                                                    <?php foreach ($listadoTrayectorias as $trayectoria) { ?>
                                                        <option value="<?php echo $trayectoria['charge_id']; ?>" <?php if (isset($_POST['trayectoria_id']) && $_POST['trayectoria_id'] == $trayectoria['charge_id']) { echo 'selected'; } ?>><?php echo $trayectoria['charge']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2"></div>
                                    <div class="col-md-1">
                                        <button id="consultar_btn" type="submit" class="btn btn-success"><i class="fa fa-search"></i> Consultar</button>
                                    </div>
                                    <div class="col-md-1">
                                        <button id="descargar_btn" type="submit" class="btn btn-info"><i class="fa fa-download"></i> Descargar</button>
                                    </div>
                                    </div>
								</form>
							</div>
						</div>
					</div>
					<?php if (isset($reporte)) { ?>
						<div class="box-body no-padding">
							<div class="row">
								<div class="col-md-12">
									<div class="table-responsive" style="height: auto;">
										<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.css">
										<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.js"></script>
										<style>
											#miTabla1 thead th {
												background-color: #808080;
												color: #ffffff;
												font-weight: 600;
												text-align: center;
												vertical-align: middle;
												padding: 10px 8px;
											}
											#miTabla1 tbody td {
												vertical-align: middle;
												padding: 8px;
											}
											#miTabla1 tbody tr:hover td {
												background-color: #eef5fb;
											}
											#miTabla1 td:nth-child(1),
											#miTabla1 td:nth-child(2),
											#miTabla1 td:nth-child(6),
											#miTabla1 td:nth-child(7),
											#miTabla1 td:nth-child(8),
											#miTabla1 td:nth-child(9) {
												white-space: nowrap;
											}
											/* Estilo Select2 igual que form-control */
											.select2-container--default .select2-selection--single .select2-selection__rendered {
												color: #555555 !important;
											}
											.select2-container--default .select2-selection--single {
												border-color: #cccccc;
												height: 34px;
											}
											.select2-container--default .select2-selection--single .select2-selection__arrow {
												height: 32px;
											}
										</style>
										<table id="miTabla1" class="table table-striped table-hover table-bordered">
											<thead>
												<tr>
													<th class="text-center">Usuario</th>
													<th class="text-center">Identificación</th>
													<th class="text-center">País</th>
													<th class="text-center">Empresa</th>
													<th class="text-center">Trayectoria</th>
													<th class="text-center">Fecha</th>
													<th class="text-center">Ip de la conexión</th>
													<th class="text-center">Origen de Conexión</th>
													<th class="text-center">Dispositivo de conexión</th>
													<th class="text-center">Mensaje</th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ($reporte as $key => $value) { ?>
													<tr>
														<td class="text-center"><?php echo $value['nombre_completo'] ?></td>
														<td class="text-center"><?php echo $value['identification'] ?></td>
														<td class="text-center"><?php echo $value['pais'] ?></td>
														<td class="text-center"><?php echo $value['empresa'] ?></td>
														<td class="text-center"><?php echo $value['trayectoria'] ?></td>
														<td class="text-center"><?php echo $value['fecha_creacion'] ?></td>
														<td class="text-center"><?php echo $value['ip_address'] ?></td>
														<td class="text-center"><?php echo $value['origen'] ?></td>
														<td class="text-center"><?php echo $value['device_type'] ?></td>
														<td class="text-center"><?php echo $value['message'] ?></td>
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
	<script src="js/reporte_pwa.js?v=<?php echo md5(time()); ?>"></script>
</body>

</html>