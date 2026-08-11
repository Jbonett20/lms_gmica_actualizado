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
	.table th {
		text-align: center;
		/* Centrar el texto en las celdas */
		vertical-align: middle;
		/* Centrar verticalmente */
	}
</style>
<?php
include('src/seguridad.php'); ?>
<?php include('controllers/reporte_curso.php');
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
	<!-- ToasTr --><!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<style>
	
        #contenedor {
    position: fixed; 
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5); /* Fondo semitransparente */
    display: grid;
    place-items: center; /* Centra todos los elementos en el contenedor */
    color: #FFF;
    z-index: 9999; /* Asegura que quede encima de otros elementos */
    text-align: center;
}

/* Estilo de texto "Cargando..." */
.cargando {
    margin-top: 4%;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

/* Estilo para la rueda de carga */
.rueda {
   margin-top: 15%;
    border: 10px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-left-color: transparent;
    width: 80px;
    height: 80px;
    animation: giro 1s linear infinite;
}

@keyframes giro {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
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
					<li><a href="../admin/" class="glyphicons address_book"><i></i> LUDUS LMS</a></li>
					<li class="divider"><i class="fa fa-caret-right"></i></li>
					<li><a href="../admin/reporte_curso.php">Reporte general de un curso</a></li>
				</ul>
				<!-- inner -->
				<div class="innerLR">
					<!-- heading -->
					<div class="innerB">
						<h2 class="margin-none pull-left">Reporte general de un curso</h2>
						<div class="clearfix"></div>
					</div>
					<!-- // END heading -->
					<!-- contenido interno -->
					     <div class="row">
                                <button style="border-radius: 10px; box-shadow: 2px 1px 4px rgba(0, 0, 0, 0.5) !important;" class="btn btn-secondary pull-right" type="button"
                                    id="btn_atras" onClick="history.go(-1);">
                                    <i class="fa fa-undo-alt"></i> <i class="fa fa-reply"></i> Regresar
                                </button>
                            </div>
							<div class="separator bottom"></div>
					<div class="widget widget-heading-simple widget-body-gray">
						<div class="widget-body">
							<div class="row">
								<div class="col-md-12">
									<h5 style="text-align: justify; ">Aquí encuentra las opciones para filtrar de forma estructurada la información de un curso</h5></br>
								</div>
							</div>
							  <div id="contenedor" style="display:none;">
                                <div class="rueda"></div>
                                <div class="cargando">Cargando...</div>
                            </div>
							<div class="separator bottom"></div>
                            <form id="form-reporte" method="post" action="reporte_curso.php" onsubmit="return validar();">
							<div class="row">
								<div class="col-md-4">
									<!-- Group -->
									<div class="form-group">
										<label class="col-md-2 control-label" for="encuesta_id" style="padding-top:8px;">Curso:</label>
										<div class="col-md-10 input-group date">
											<select style="width: 100%;" id="course_id" name="course_id">
												<option value="0">Escoge un curso</option>
												<?php foreach ($cursos as $key => $val) { ?>                                                  
													<option value="<?php echo $val['course_id']; ?>"><?php echo $val['course'] . ' - ' . $val['newcode']; ?></option>
												<?php } ?>
											</select>
										</div>
									</div>
									<!-- // Group END -->
								</div>
								<div class="col-md-3">
									<!-- Group -->
									<div class="form-group">
										<label class="col-md-2 control-label" for="pais_id" style="padding-top:8px;">Pais:</label>
										<div class="col-md-10 input-group date">
											<select style="width: 100%;" id="pais_id" name="pais_id">
												 <option value="0">Escoge un país</option>
												<?php foreach ($paises as $key => $val) { ?>                     
													<option value="<?php echo $val['region_id']; ?>"><?php echo $val['region'] ?></option>
												<?php } ?>
											</select>
										</div>
									</div>
									<!-- // Group END -->
								</div>
									<div class="col-md-3">
									<!-- Group -->
									<div class="form-group">
										<label class="col-md-3 control-label" for="pais_id" style="padding-top:8px;">Estado:</label>
										<div class="col-md-7 input-group date">
											<select style="width: 80%;" id="estado" name="estado">
                                                    <option value="1">Sin asignar</option>
													<option value="2">Asignados</option>
											</select>
										</div>
									</div>
									<!-- // Group END -->
								</div>
								<div class="col-md-1">
									<button type="button" class="btn btn-success btn-sm" style="border-radius: 3px; box-shadow: 2px 1px 4px rgba(0, 0, 0, 0.5) !important;" name="opcn" id="btnBuscar" value="getAll">
										<i class="fa fa-search"></i> Consultar
									</button>
								</div>
								<div class="col-md-1">
									<button type="submit" class="btn btn-primary btn-sm" style="border-radius: 3px; box-shadow: 2px 1px 4px rgba(0, 0, 0, 0.5) !important;background-color:#808080 !important;" name="opcn" value="descargar">
										<i class="fa fa-download"></i> Descargar
									</button>

								</div>
								</form>
							</div>
						</div>
					</div>
					<div class="box-body no-padding">
						<div class="row">
							<div class="col-md-12">
								<div style="height: auto;">
									<div class="form-inline separator bottom small lang">
										<p id="totalRegistro"></p>
									</div>


									<table id="TableCurso"
										class="display table table-striped table-bordered table-condensed  table-vertical-center js-table-sortable"
										style="width:100%; box-shadow: 2px 1px 4px rgba(0, 0, 0, 0.5) !important;">
										<thead>
											<tr>
												<th>CURSO</th>
												<th>TRAYECTORIA CURSO</th>
												<th>ALUMNO</th>
												<th>TRAYECTORIA ALUMNO</th>
												<th>IDENTIFICACION</th>
												<th>EMAIL</th>
												<th>PAIS</th>
												<th>EMPRESA</th>
												<th>SEDE</th>										
												<th>ESTADO</th>
											</tr>
										</thead>
										<tbody class="table-body" id="TableCursoBody">
											<!-- Los datos se cargarán aquí dinámicamente -->
										</tbody>
									</table>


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
		<?php include('src/footer.php'); ?>
	</div>
	<!-- // Main Container Fluid END -->
	<?php include('src/global.php'); ?>
	
	<script src="js/reporte_curso.js?v=<?php echo md5(time()); ?>"></script>
	
</body>

</html>