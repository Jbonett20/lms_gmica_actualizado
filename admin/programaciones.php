<?php include('src/seguridad.php'); ?>
<?php include('controllers/programaciones.php');
$location = 'education';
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
<style>
  td {
			text-align: center !important;
		}
  .modal-lg {
    width: 80% !important;
  }
  .switch {
    position: relative;
    display: inline-block;
    width: 40px; /* Ancho del interruptor */
    height: 20px; /* Alto del interruptor */
}

.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    -webkit-transition: .4s;
    transition: .4s;
    border-radius: 20px; /* Redondear los bordes para que sea más pequeño */
}

.slider:before {
    position: absolute;
    content: "";
    height: 16px; 
    width: 16px; 
    left: 2px;
    bottom: 2px; 
    background-color: white;
    -webkit-transition: .4s;
    transition: .4s;
    border-radius: 50%;
}

input:checked + .slider {
    background-color: #2196F3;
}

input:focus + .slider {
    box-shadow: 0 0 1px #2196F3;
}

input:checked + .slider:before {
    -webkit-transform: translateX(20px); 
    -ms-transform: translateX(20px);
    transform: translateX(20px);
}
  /* .modal{
		z-index: 10000;
	} */
</style>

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
          <li key="Estás aquí" class="lang">Estás aquí: </li>
          <li><a href="../admin/" class="glyphicons calendar"><i></i> LUDUS LMS</a></li>
          <li class="divider"><i class="fa fa-caret-right"></i></li>
          <li><a href="../admin/programaciones.php" class="lang" key="configuracion_programacion">Configuración
              Programación</a></li>
        </ul>
        <!-- inner -->
        <div class="innerLR">
          <!-- heading -->
          <div class="innerB">
            <h2 class="margin-none pull-left lang" key="configuracion_programacion">Configuración Programación </h2>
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
                <div class="col-md-9">
                  <h5 style="text-align: justify;" class="lang" key="A continuación encontrará las opciones necesarias para administrar el calendario de cursos de la plataforma; tenga en cuenta que una vez creado un elemento de lista, este no podrá ser eliminado. Únicamente podrá inactivarse para que no aparezca en el sistema, pero en este listado aparecerá como inactivo. La programación tiene diferentes estados que deben tenerse en cuenta">
                    A continuación encontrará las opciones necesarias para administrar el calendario de cursos de la
                    plataforma; tenga en cuenta que una vez creado un elemento de lista, este no podrá ser eliminado.
                    Únicamente podrá inactivarse para que no aparezca en el sistema, pero en este listado aparecerá como
                    inactivo. La programación tiene diferentes estados que deben tenerse en cuenta.</h5>
                  <h5><a href="programaciones_excel.php" target="_blank" class="glyphicons no-js download_alt lang" key="btn_descargar"><i></i>Descargar</a>
                    <h5>
                </div>
                <div class="col-md-1">
                </div>
                <div class="col-md-2">
                  <?php if ($_SESSION['max_rol'] >= 5) { ?><h5><a href="op_programacion.php?opcn=nuevo" class="glyphicons no-js circle_plus lang" key="programar"><i></i>Programar</a>
                      <h5><?php } ?>
                </div>
              </div>
            </div>
          </div>
          <div class="widget widget-heading-simple widget-body-white">
            <!-- Widget heading -->
            <div class="widget-head">
              <h4 class="heading glyphicons list lang" key="Sesiones programadas"><i></i> Sesiones programadas</h4>
            </div><div class="row row-app">
            <p class="separator text-center"><i class="icon-filter icon-2x"></i></p>
            <!-- Filters -->
            <form action="programaciones.php" method="post">
              <input type="hidden" id="opcn" name="opcn" value="filtrar">
              <div class="widget widget-heading-simple widget-body-gray">
                <div class="widget-body">
                  <!-- Row -->
                  <div class="row">
                    <div class="col-md-3">
                      <label class="control-label lang" for="course_id_search" key="label_curso">Curso:</label>
                      <select style="width: 100%;" id="course_id_search" name="course_id_search">
                        <option value="0" class="lang" key="Todos los cursos">Todos los cursos...</option>
                        <?php foreach ($listadosCursos as $key => $Data_Cursos) { ?>
                          <option value="<?php echo ($Data_Cursos['course_id']); ?>" <?php if (isset($_SESSION['course_id_search_prfl']) && ($_SESSION['course_id_search_prfl'] == $Data_Cursos['course_id'])) { ?>selected="selected" <?php } ?>><?php echo ($Data_Cursos['course']); ?></option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label class="control-label lang" for="teacher_id_search" key="Instructor">Instructor:</label>
                      <select style="width: 100%;" id="teacher_id_search" name="teacher_id_search">
                        <option value="0" class="lang" key="Todos los instructores">Todos los instructores...</option>
                        <?php foreach ($listadosProfesores as $key => $Data_Intructores) { ?>
                          <option value="<?php echo ($Data_Intructores['user_id']); ?>" <?php if (isset($_SESSION['teacher_id_search_prfl']) && ($_SESSION['teacher_id_search_prfl'] == $Data_Intructores['user_id'])) { ?>selected="selected" <?php } ?>>
                            <?php echo ($Data_Intructores['first_name'] . ' ' . $Data_Intructores['last_name']); ?>
                          </option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label class="control-label lang" for="status_id_search" key="label_estado">Estado:</label>
                      <select style="width: 100%;" id="status_id_search" name="status_id_search">
                        <option value="0" <?php if (isset($_SESSION['status_id_search_prfl']) && ($_SESSION['status_id_search_prfl'] == "0")) { ?>selected="selected" <?php } ?>>Todos...</option>
                        <option value="1" <?php if (isset($_SESSION['status_id_search_prfl']) && ($_SESSION['status_id_search_prfl'] == "1")) { ?>selected="selected" <?php } ?>>Activos</option>
                        <option value="2" <?php if (isset($_SESSION['status_id_search_prfl']) && ($_SESSION['status_id_search_prfl'] == "2")) { ?>selected="selected" <?php } ?>>Inactivos</option>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label class="control-label lang" for="living_id_search" key="label_salon">Salón:</label>
                      <select style="width: 100%;" id="living_id_search" name="living_id_search">
                        <option value="0">Todos los salones...</option>
                        <?php foreach ($listadosSalones as $key => $Data_Salones) { ?>
                          <option value="<?php echo ($Data_Salones['living_id']); ?>" <?php if (isset($_SESSION['living_id_search_prfl']) && ($_SESSION['living_id_search_prfl'] == $Data_Salones['living_id'])) { ?>selected="selected" <?php } ?>><?php echo ($Data_Salones['living']); ?></option>
                        <?php } ?>
                      </select>
                    </div>
                  </div>
                  <!-- Row END-->
                  <div class="clearfix"><br></div>
                  <!-- Row -->
                  <div class="row">
                    <div class="col-md-3">
                      <label class="col-md-5 control-label lang" for="start_date_search" style="padding-top:8px;" key="label_desde">Desde:</label>
                      <div class="col-md-7 input-group date">
                        <input class="form-control" type="text" id="start_date_search" name="start_date_search" placeholder="Desde el" <?php if (isset($_SESSION['start_date_search_prfl'])) { ?>value="<?php echo $_SESSION['start_date_search_prfl']; ?>" <?php } ?> />
                        <span class="input-group-addon">
                          <i class="fa fa-th"></i>
                        </span>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <label class="col-md-5 control-label lang" for="end_date_search" style="padding-top:8px;" key="label_hasta">Hasta:</label>
                      <div class="col-md-7 input-group date">
                        <input class="form-control" type="text" id="end_date_search" name="end_date_search" placeholder="Hasta el" <?php if (isset($_SESSION['end_date_search_prfl'])) { ?>value="<?php echo $_SESSION['end_date_search_prfl']; ?>" <?php } ?> />
                        <span class="input-group-addon">
                          <i class="fa fa-th"></i>
                        </span>
                      </div>
                    </div>
                    <div class="col-md-6" style="text-align: right;">
                      <button type="submit" class="btn btn-primary lang" key="Buscar">Buscar <i class="icon-search"></i></button>
                    </div>
                  </div>
                  <!-- Row END-->
                </div>
              </div>
            </form>
            <!-- // Filters END -->
          </div>
            <!-- // Widget heading END -->
            <div class="widget-body">
              <!-- Total elements-->
              <div class="form-inline separator bottom small lang" key="Total de sesiones">
                Total de sesiones: <?php echo ($cantidad_datos); ?>
              </div>
              <!-- // Total elements END -->
              <!-- Table elements-->
              <table id="TableData" class="display table table-striped table-condensed table-primary table-vertical-center js-table-sortable">
                <!-- Table heading -->
                <thead>
                  <tr>
                    <th data-hide="phone,tablet" class="text-center" style="white-space: nowrap; width: 30%; ">
                      <span class="lang" key="Curs">NOMBRE DEL CURSO</span>
                    </th>
                    <th data-hide="phone,tablet" class="text-center" style="white-space: nowrap; width: 5%;">
                      <span class="lang" key="Instructor" style="text-transform: uppercase;">INSTRUCTOR</span>
                    </th>
                    <th data-class="expand" class="text-center" style="white-space: nowrap; width: 5%;">
                      <span class="lang" key="Inicio" style="text-transform: uppercase;">INICIO DEL CURSO</span>
                    </th>
                    <th data-hide="phone,tablet" class="text-center" style="white-space: nowrap; width: 5%;">
                      <span class="lang" key="inscripcio" style="white-space: nowrap;">INSCRIPCIÓN</span>
                    </th>
                    <th data-hide="phone,tablet" class="text-center" style="white-space: nowrap; width: 5%;">
                      <span class="lang" key="evaluacio" style="white-space: nowrap;">EVALUACIÓN</span>
                    </th>
                    <th data-hide="phone,tablet" class="text-center" style="white-space: nowrap; width: 5%;">
                      <span class="lang" key="Lugar">LUGAR</span>
                    </th>
                    <th data-hide="phone,tablet" class="text-center" style="white-space: nowrap; width: 5%;">
                      <span class="lang" key="Min">MIN</span>
                    </th>
                    <th data-hide="phone,tablet" class="text-center" style="white-space: nowrap; width: 5%;">
                      <span class="lang" key="Max">MAX</span>
                    </th>
                    <th data-hide="phone,tablet" class="text-center" style="white-space: nowrap; width: 5%;">
                      <span class="lang" key="Ins">INS</span>
                    </th>
                    <th data-hide="phone,tablet" class="text-center" style="white-space: nowrap; width: 5%;">
                      <span class="lang" key="Tiempo">TIEMPO</span>
                    </th>
                    <th data-hide="phone,tablet" class="text-center" style="white-space: nowrap; width: 5%;">
                      <span class="lang" key="Estado">ESTADO</span>
                    </th>
                    <th data-hide="phone,tablet" class="text-center" style="white-space: nowrap; width: 5%;">
                      <span class="lang" key=" - "> - </span>
                    </th>
                  </tr>
                </thead>
                <!-- // Table heading END -->
              </table>
              <!-- // Table elements END -->
            </div>
          </div>
          <!-- Nuevo ROW-->
          
          <!-- // END Nuevo ROW-->
          <div class="separator bottom"></div>
          <!-- Modal -->
          <!-- Modal -->
          <div id="myModal" class="modal fade" role="dialog">
            <div class="modal-dialog modal-lg">

              <!-- Modal content-->
              <div class="modal-content">
                <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                  <h4 class="modal-title lang" key="Modal Header">Programación de actividades</h4>
                </div>
                <div class="modal-body">
                  <table class="table table-bordered" id="tabla_actividades">
                    <thead>
                      <tr>
                        <th class="lang" key="Actividad">Actividad</th>
                        <th class="lang" key="Seleccionar">Seleccionar</th>
                        <th class="lang" key="incAct">Acciones</th>
                        <th class="lang" key="Fecha inicio">Fecha inicio</th>
                        <th class="lang" key="Fecha fin">Fecha fin</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
                <div class="modal-footer">
                  <button id="btn_fech_act" type="button" class="btn btn-success lang" key="Programar">Programar</button>
                </div>
              </div>

            </div>
          </div>
          <!--/modal  -->
          <!-- // END contenido interno -->
        </div>
        <!-- // END inner -->
      </div>
      <!-- // END Contenido General -->
    </div>
    <div class="clearfix"></div>
    <!-- // Sidebar menu & content wrapper END -->
    <?php include('src/footer.php'); ?>
  </div>
  <!-- // Main Container Fluid END -->
  <?php include('src/global.php'); ?>
  <script src="js/programaciones.js?var=<?php echo rand(0, 999); ?>"></script>
</body>

</html>