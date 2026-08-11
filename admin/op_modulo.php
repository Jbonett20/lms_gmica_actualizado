<?php include('src/seguridad.php'); ?>
<?php include('controllers/modulos.php');
$location = 'education';
?>
<!DOCTYPE html>
<!--[if lt IE 7]> <html class="ie lt-ie9 lt-ie8 lt-ie7 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 7]>    <html class="ie lt-ie9 lt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 8]>    <html class="ie lt-ie9 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if gt IE 8]> <html class="animations ie gt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if !IE]><!--><html class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"><!-- <![endif]-->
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
			<!-- Contenido General -->
			<div id="content">
				<?php include('src/top_nav_bar.php'); ?>
				<ul class="breadcrumb">
					<li>Estás aquí: </li>
					<li><a href="../admin/" class="glyphicons suitcase"><i></i> LUDUS LMS</a></li>
					<li class="divider"><i class="fa fa-caret-right"></i></li>
					<li><a href="../admin/modulos.php">Configuración Módulos</a></li>
				</ul>
				<!-- inner -->
				<div class="innerLR">
					<!-- heading -->
					<div class="innerB">
						<h2 class="margin-none pull-left">Configuración Módulos </h2>
						<!--<div class="btn-group pull-right">
							<a href="dashboard_analytics.html?lang=en" class="btn btn-default"><i class="fa fa-fw fa-bar-chart-o"></i> Analytics</a>
							<a href="dashboard_users.html?lang=en" class="btn btn-default"><i class="fa fa-fw fa-user"></i> Users</a>
							<a href="dashboard_overview.html?lang=en" class="btn btn-primary"><i class="fa fa-fw fa-dashboard"></i> Overview</a>
						</div>-->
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
				<?php if(isset($_GET['back'])&&$_GET['back']=="inicio"){ ?>
					<h5><a href="../admin/" class="glyphicons no-js unshare" ><i></i>Regresar</a><h5>
				<?php }else{ ?>
					<h5><a href="modulos.php" class="glyphicons no-js unshare" ><i></i>Regresar</a><h5>
				<?php } ?>
			</div>
		</div>	
	</div>
</div>
<div class="widget widget-heading-simple widget-body-white">
	<!-- Widget heading -->
	<div class="widget-head">
		<?php if(isset($_GET['opcn'])&&($_GET['opcn']=='nuevo')) { ?><h4 class="heading glyphicons list"><i></i> Agregar ítem</h4><?php } ?>
		<?php if(isset($_GET['opcn'])&&($_GET['opcn']=='editar')) { ?><h4 class="heading glyphicons list"><i></i> Editar ítem</h4><?php } ?>
	</div>
	<!-- // Widget heading END -->
	<div class="widget-body innerAll inner-2x">
		<form id="formulario_data" method="post" autocomplete="off">
			<!-- Row -->
				<div class="row innerLR">
					<!-- Column -->
					<div class="col-md-5">
						<!-- Group -->
						<div class="form-group">
							<label class="col-md-5 control-label" for="module" style="padding-top:8px;">Módulo:</label>
							<div class="col-md-7"><input class="form-control" id="module" name="module" type="text" placeholder="Nombre del módulo" <?php if(isset($_GET['opcn'])&&($_GET['opcn']=='editar' || $_GET['opcn']=='ver')) { ?>value="<?php echo $registroConfiguracion['module']; ?>"<?php } ?> /></div>
						</div>
						<!-- // Group END -->
					</div>
					<!-- // Column END -->
					<!-- Column -->
					<div class="col-md-5">
						<!-- Group -->
						<!--<div class="form-group">
							<label class="col-md-5 control-label" for="code" style="padding-top:8px;">Código:</label>
							<div class="col-md-7"><input class="form-control" id="code" name="code" type="text" placeholder="Código del módulo" <?php if(isset($_GET['opcn'])&&($_GET['opcn']=='editar' || $_GET['opcn']=='ver')) { ?>value="<?php echo $registroConfiguracion['code']; ?>"<?php } ?> /></div>
						</div>-->
						<!-- // Group END -->
					</div>
					<!-- // Column END -->
					<!-- Column -->
					<div class="col-md-2">
					</div>
					<!-- // Column END -->
				</div>
				<br>
			<!-- // Row END -->
			<!-- Row -->
				<div class="row innerLR">
					<!-- Column -->
					<div class="col-md-5">
						<!-- Group -->
						<div class="form-group">
							<label class="col-md-5 control-label" for="course_id" style="padding-top:8px;">Curso:</label>
							<div id="ejemplo" class="col-md-7">
								<select style="width: 100%;" id="course_id" name="course_id" >
								<option value="">Selecciona el curso</option>
								<?php 
								if(isset($_GET['opcn'])&&($_GET['opcn']=='editar')){ ?>
									<option value="<?php echo($curso_modulo['course_id']); ?>" <?php { ?>selected="selected"<?php } ?>><?php echo($curso_modulo['newcode'].' | '.$curso_modulo['course']); ?></option>
								<?php } else{
								foreach ($listadosCursos as $key => $Data_listados) { ?>
									<option value="<?php echo($Data_listados['course_id']); ?>" <?php if(isset($registroConfiguracion['course_id']) &&$registroConfiguracion['course_id']==$Data_listados['course_id']){ ?>selected="selected"<?php } ?>><?php echo($Data_listados['newcode'].' | '.$Data_listados['course']); ?></option>
								<?php }} ?>
								</select>
							</div>
						</div>
						<!-- // Group END -->
					</div>
					<!-- // Column END -->
					<!-- Column -->
					<div class="col-md-5">
						<!-- Group -->
						<div class="form-group">
							<label class="col-md-5 control-label" for="minimum_obtain" style="padding-top:8px;">Puntaje mínimo:</label>
							<div class="col-md-7"><input class="form-control" id="minimum_obtain" name="minimum_obtain" type="text" placeholder="Puntaje mínimo para aprobar" <?php if(isset($_GET['opcn'])&&($_GET['opcn']=='editar' || $_GET['opcn']=='ver')) { ?>value="<?php echo $registroConfiguracion['minimum_obtain']; ?>"<?php } ?> /></div>
						</div>
						<!-- // Group END -->
					</div>
					<!-- // Column END -->
					<!-- Column -->
					<div class="col-md-2">
					</div>
					<!-- // Column END -->
				</div>
				<br>
			<!-- // Row END -->
			<!-- Row -->
				<div class="row innerLR">
					<!-- Column -->
					<div class="col-md-5">
						<!-- Group -->
						<div class="form-group">
							<label class="col-md-5 control-label" for="type" style="padding-top:8px;">Tipo de Módulo:</label>
							<div class="col-md-7">
								<select style="width: 100%;" id="type" name="type" disabled>
								 
								   <option>Elige el curso para auto-seleccionarme</option>
									<option value="WBT" <?php if(isset($registroConfiguracion['type'])&&$registroConfiguracion['type']=="WBT"){ ?>selected="selected"<?php } ?>>WBT</option>
									<option value="ILT" <?php if(isset($registroConfiguracion['type'])&&$registroConfiguracion['type']=="ILT"){ ?>selected="selected"<?php } ?>>ILT</option>
									<option value="VCT" <?php if(isset($registroConfiguracion['type'])&&$registroConfiguracion['type']=="VCT"){ ?>selected="selected"<?php } ?>>VCT</option>
									<option value="OJT" <?php if(isset($registroConfiguracion['type'])&&$registroConfiguracion['type']=="OJT"){ ?>selected="selected"<?php } ?>>OJT</option>
									<option value="VRT" <?php if(isset($registroConfiguracion['type'])&&$registroConfiguracion['type']=="VRT"){ ?>selected="selected"<?php } ?>>VRT</option>
									<option value="MFR" <?php if(isset($registroConfiguracion['type'])&&$registroConfiguracion['type']=="MFR"){ ?>selected="selected"<?php } ?>>MFR</option>
								</select>
							</div>
						</div>
						<!-- // Group END -->
					</div>
					<!-- // Column END -->
					<!-- Column -->
					<div class="col-md-5">
						<!-- Group -->
						<div class="form-group">
							<label class="col-md-5 control-label" for="duration_time" style="padding-top:8px;">Duración (horas):</label>
							<div class="col-md-7"><input class="form-control" id="duration_time" name="duration_time" type="text" placeholder="Duración del módulo (horas)" <?php if(isset($_GET['opcn'])&&($_GET['opcn']=='editar' || $_GET['opcn']=='ver')) { ?>value="<?php echo $registroConfiguracion['duration_time']; ?>"<?php } ?> /></div>
						</div>
						<!-- // Group END -->
					</div>
					<!-- // Column END -->
					<!-- Column -->
					<div class="col-md-2">
					</div>
					<!-- // Column END -->
				</div>
			<!-- // Row END -->
			<!-- Row -->
				<div class="row innerLR">
					<!-- Column -->
					<div class="col-md-5">
					</div>
					<!-- // Column END -->
					<!-- Column -->
					<div class="col-md-5">
						<?php if(isset($_GET['opcn'])&&($_GET['opcn']=='editar')){ ?>
						<!-- Group -->
						<div class="form-group">
							<label class="col-md-5 control-label" for="status_id" style="padding-top:8px;">Estado:</label>
							<div class="col-md-7">
								<select style="width: 100%;" id="status_id" name="status_id">
									<option value="1" <?php if($registroConfiguracion['status_id']=="1"){ ?>selected="selected"<?php } ?>>Activo</option>
									<option value="2" <?php if($registroConfiguracion['status_id']=="2"){ ?>selected="selected"<?php } ?>>Inactivo</option>
								</select>
							</div>
						</div>
						<!-- // Group END -->
						<?php } ?>
					</div>
					<!-- // Column END -->
					<!-- Column -->
					<div class="col-md-2">
					</div>
					<!-- // Column END -->
				</div>
			<!-- // Row END -->
			<div class="separator"></div>
					<!-- Form actions -->
					<div class="form-actions">
						<?php if(isset($_GET['opcn'])&&($_GET['opcn']=='nuevo')) { ?>
							<button type="submit" class="btn btn-success" id="crearElemento"><i class="fa fa-check-circle"></i> Crear</button>
							<input type="hidden" id="opcn" name="opcn" value="crear">
						<?php }elseif(isset($_GET['opcn'])&&($_GET['opcn']=='editar')){ ?>
							<input type="hidden" id="idElemento" name="idElemento" value="<?php echo $_GET['id']; ?>">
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
		<!-- // Sidebar menu & content wrapper END -->
		
	</div>
	<!-- // Main Container Fluid END -->
	<?php include('src/global.php'); ?>
	<script src="js/modulos.js"></script>
</body>
</html>