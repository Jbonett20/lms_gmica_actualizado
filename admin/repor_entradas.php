<?php include('src/seguridad.php'); ?>
<?php include('controllers/repor_entradas.php');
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
					<li><a href="../admin/repor_entradas.php">Reporte de Entradas</a></li>
				</ul>
				<!-- inner -->
				<div class="innerLR">
					<!-- heading -->
					<div class="innerB">
						<h2 class="margin-none pull-left">Reporte de Entradas</h2>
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
									<h5 style="text-align: justify; ">Aquí puede solicitar de forma estructurada la información de las entradas de los usuarios al sistema.</h5></br>
								</div>
							</div>
							<div class="separator bottom"></div>
								<div class="row">
									<form action="repor_entradas.php" method="post" onsubmit="return validar();">
											<div class="col-md-5">
													<div class="form-group">
															<label class="col-md-2 control-label" style="padding-top:8px;">Fecha Inicial:</label>
															<div class="col-md-10 input-group date">
																	<input class="form-control" type="text" id="start_date" name="start_date" placeholder="Inicia el" 
																			<?php if (isset($_POST['start_date'])) { ?> value="<?php echo $_POST['start_date']; ?>" <?php } ?> autocomplete="off" />
																	<span class="input-group-addon">
																			<i class="fa fa-th"></i>
																	</span>
															</div>
													</div>
											</div>

											<div class="col-md-5">
													<div class="form-group">
															<label class="col-md-2 control-label" style="padding-top:8px;">Fecha Final:</label>
															<div class="col-md-10 input-group date">
																	<input class="form-control" type="text" id="end_date" name="end_date" placeholder="Finaliza el" 
																			<?php if (isset($_POST['end_date'])) { ?> value="<?php echo $_POST['end_date']; ?>" <?php } ?> autocomplete="off" />
																	<span class="input-group-addon">
																			<i class="fa fa-th"></i>
																	</span>
															</div>
													</div>
											</div>

											<div class="col-md-2">
													<button type="submit" class="btn btn-success" name="opcn" value="getEncuestas"><i class="fa fa-search"></i> Consultar</button>
											</div>
											<br>
											<div class="col-md-6">
																<button type="submit" class="btn btn-info" name="opcn" value="descargar"><i class="fa fa-download"></i> Descargar</button>
											</div>
									</form>
								</div>


	

	<?php if (isset($reporte)) { 
		$cantReg = count($reporte);
		?><br>
	 <p>Cantidad de registros: <?php echo $cantReg ?></p>
    <div id="tabla-contenedor">
       
    </div>

    <!-- Navegación de Paginación -->
    <div id="paginacion-contenedor" style="margin-top: 20px; text-align: center;">
        <button id="anterior" disabled>Anterior</button>
        <button type="button"><span id="pagina-actual">1</span></button>
        <button id="siguiente">Siguiente</button>
    </div>

    <!-- Incluye los datos del reporte como JSON -->
    <script>
        const reporte = <?php echo json_encode($reporte); ?>
        // Configuración inicial
        const registrosPorPagina = 50;
        let paginaActual = 1;

        // Función para mostrar una página de datos
        function mostrarPagina(pagina) {
            const indiceInicial = (pagina - 1) * registrosPorPagina;
            const indiceFinal = indiceInicial + registrosPorPagina;
            const datosPagina = reporte.slice(indiceInicial, indiceFinal);

            // Genera la tabla
            const tabla = `
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Identificación</th>
                            <th>Cargo</th>
                            <th>Empresa</th>
                            <th>Sede</th>
                            <th>País</th>
                            <th>Ingresos</th>
                            <th>Desde</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${datosPagina.map(row => `
                            <tr>
                                <td>${row.nombre}</td>
                                <td>${row.apellido}</td>
                                <td>${row.identification}</td>
                                <td>${row.charge}</td>
                                <td>${row.empresa}</td>
                                <td>${row.sede}</td>
                                <td>${row.pais}</td>
                                <td>${row.ingresos}</td>
                                <td>${row.desde}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            `;

            // Actualiza el contenido de la tabla
            document.getElementById('tabla-contenedor').innerHTML = tabla;

            // Actualiza el estado de los botones
            document.getElementById('anterior').disabled = pagina === 1;
            document.getElementById('siguiente').disabled = indiceFinal >= reporte.length;

            // Actualiza el número de la página
            document.getElementById('pagina-actual').textContent = pagina;
        }

        // Configuración de botones de navegación
        document.getElementById('anterior').addEventListener('click', () => {
            if (paginaActual > 1) {
                paginaActual--;
                mostrarPagina(paginaActual);
            }
        });

        document.getElementById('siguiente').addEventListener('click', () => {
            const maxPagina = Math.ceil(reporte.length / registrosPorPagina);
            if (paginaActual < maxPagina) {
                paginaActual++;
                mostrarPagina(paginaActual);
            }
        });

        // Mostrar la primera página al cargar
        mostrarPagina(paginaActual);
    </script>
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
	<script src="js/repor_entradas.js?v=<?php echo md5(time()); ?>"></script>
</body>

</html>