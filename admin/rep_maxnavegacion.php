<?php include('src/seguridad.php'); ?>
<?php include('controllers/rep_maxnavegacion.php');
$location = 'reporting';
$locData = true;
$qtip = 'qtip';
?>
<!DOCTYPE html>
<!--[if lt IE 7]> <html class="ie lt-ie9 lt-ie8 lt-ie7 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 7]>    <html class="ie lt-ie9 lt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 8]>    <html class="ie lt-ie9 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if gt IE 8]> <html class="animations ie gt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if !IE]><!-->
<html
  class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat">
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
          <li class="lang" key="Estás aquí">Estás aquí</li>
          <li><a href="../admin/" class="glyphicons link"><i></i> LUDUS LMS</a></li>
          <li class="divider"><i class="fa fa-caret-right"></i></li>
          <li><a href="../admin/rep_maxnavegacion.php" class="lang"
              key="Reporte de la última navegación de un usuario o grupo de usuarios">Reporte de la última navegación de
              un usuario o grupo de usuarios</a></li>
        </ul>
        <!-- inner -->
        <div class="innerLR">
          <!-- heading -->
          <div class="innerB">
            <h2 class="margin-none pull-left lang" key="Reporte de Última Navegación">Reporte de Última Navegación </h2>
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
                <div class="col-md-10">
                  <h5 style="text-align: justify;" class="lang" key="parrafo_rep_maxnavegacion">
                    A continuación encontrará las opciones para buscar y presentar la última fecha de navegación de sus
                    colaboradores en un rango de tiempo.</h5></br>
                </div>
                <div class="col-md-2">
                  <?php if ($cantidad_datos > 0) { ?>
                  <!--<h5><a href="rep_maxnavegacion_excel.php?start_date_day=<?php echo ($_POST['start_date_day']); ?>&end_date_day=<?php echo ($_POST['end_date_day']); ?>" class="glyphicons no-js download_alt" ><i></i>Descargar Reporte</a><h5>-->
                  <?php } ?>
                </div>
              </div>
              <form action="rep_maxnavegacion.php" method="post">
                <div class="row">
                  <div class="col-md-3">
                    <!-- Group -->
                    <div class="form-group">
                      <label class="col-md-3 control-label lang" for="start_date_day" style="padding-top:8px;"
                        key="label_fecha_ini">F Inicial:</label>
                      <div class="col-md-9 input-group date">
                        <input class="form-control" type="text" id="start_date_day" name="start_date_day"
                          placeholder="Inicia el"
                          <?php if (isset($_POST['start_date_day'])) { ?>value="<?php echo $_POST['start_date_day']; ?>"
                          <?php } ?> />
                        <span class="input-group-addon">
                          <i class="fa fa-th"></i>
                        </span>
                      </div>
                    </div>
                    <!-- // Group END -->
                  </div>
                  <div class="col-md-3">
                    <!-- Group -->
                    <div class="form-group">
                      <label class="col-md-3 control-label lang" for="end_date_day" style="padding-top:8px;"
                        key="label_fecha_fin">F Final:</label>
                      <div class="col-md-9 input-group date">
                        <input class="form-control" type="text" id="end_date_day" name="end_date_day"
                          placeholder="Finaliza el"
                          <?php if (isset($_POST['end_date_day'])) { ?>value="<?php echo $_POST['end_date_day']; ?>"
                          <?php } ?> />
                        <span class="input-group-addon">
                          <i class="fa fa-th"></i>
                        </span>
                      </div>
                    </div>
                    <!-- // Group END -->
                  </div>

                  <div class="col-md-4">
                    <!-- Group -->
                    <div class="form-group">
                      <label class="col-md-4 control-label lang" key="label_identificacion" for="identificacion"
                        style="padding-top:8px;">Identificación</label>
                      <div class="col-md-8 input-group">
                        <input class="form-control" type="text" id="identificacion" name="identificacion"
                          <?php if (isset($_POST['identificacion'])) { ?>value="<?php echo $_POST['identificacion']; ?>"
                          <?php } ?>>
                      </div>
                    </div>
                    <!-- // Group END -->
                  </div>

                  <div class="col-md-2">
                    <button type="submit" class="btn btn-success lang" id="ConsultaRepEstado" key="Consultar"><i
                        class="fa fa-check-circle"></i> Consultar</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <div class="widget widget-heading-simple widget-body-white">
            <!-- Widget heading -->
            <div class="widget-head">
              <h4 class="heading glyphicons list lang" key="Información"><i></i> Información: </h4>
            </div>
            <!-- // Widget heading END -->
            <div class="widget-body">
              <!-- Table elements-->
              <table
                class="display table table-striped table-bordered table-condensed table-primary table-vertical-center js-table-sortable"
                id="TablaNavegacion">
                <!-- Table heading -->
                <thead>
                  <tr>
                    <!--<th data-hide="phone,tablet" style="width: 10%;">CÓDIGO</th>-->
                    <th data-hide="phone,tablet" style="width: 5%;" class="lang" key="NOMBRE">NOMBRE</th>
                    <th data-hide="phone,tablet" style="width: 5%;" class="lang" key="APELLIDO">APELLIDO</th>
                    <th data-hide="phone,tablet" style="width: 5%;" class="lang" key="IDENTIFICADION">IDENTIFICADION
                    </th>
                    <th data-hide="phone,tablet" style="width: 10%;" class="lang" key="CONCESIONARIO">CONCESIONARIO</th>
                    <th data-hide="phone,tablet" style="width: 10%;" class="lang" key="SEDE">SEDE</th>
                    <th data-hide="phone,tablet" style="width: 10%;" class="lang" key="ULTIMA CONEXION">ULTIMA CONEXION
                    </th>
                  </tr>
                </thead>
                <!-- // Table heading END -->
                <tbody>
                  <?php
									if ($cantidad_datos > 0) {
										foreach ($datosCursos_all as $iID => $data) {
									?>
                  <tr>
                    <td><?php echo ($data['first_name']); ?></td>
                    <td><?php echo ($data['last_name']); ?></td>
                    <td><?php echo ($data['identification']); ?></td>
                    <td><?php echo ($data['dealer']); ?></td>
                    <td><?php echo ($data['headquarter']); ?></td>
                    <td><?php echo ($data['MAX(n.date_navigation)']); ?></td>

                  </tr>
                  <?php }
									} ?>
                </tbody>
              </table>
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
      <!-- // END Contenido proyectos -->
    </div>
    <div class="clearfix"></div>
    <!-- // Sidebar menu & content wrapper END -->
    <?php include('src/footer.php'); ?>
  </div>
  <!-- // Main Container Fluid END -->
  <?php include('src/global.php'); ?>
  <script src="js/rep_maxnavegacion.js"></script>
</body>

</html>