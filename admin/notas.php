<?php include('src/seguridad.php'); ?>
<?php include('controllers/notas.php');
$location = 'education';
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
      <!-- Contenido General -->
      <div id="content">
        <?php include('src/top_nav_bar.php'); ?>
        <ul class="breadcrumb">
          <li class="lang" key="li_usted">Estás aquí: </li>
          <li><a href="../admin/" class="glyphicons list"><i></i> LUDUS LMS</a></li>
          <li class="divider"><i class="fa fa-caret-right"></i></li>
          <li><a href="../admin/notas.php" class="lang" key="Configuración Notas">Configuración Notas</a></li>
        </ul>
        <!-- inner -->
        <div class="innerLR">
          <!-- heading -->
          <div class="innerB">
            <h2 class="margin-none pull-left lang" key="Configuración Notas">Configuración Notas </h2>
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
                  <h5 style="text-align: justify;" class="lang"
                    key="A continuación encontrará las opciones necesarias para administrar las Notas de los cursos (El curso debe estar creado previamente y su módulo); tenga en cuenta que una vez creado un elemento de lista, este no podrá ser eliminado. Cada registro de nota queda almacenado en el sistema y no puede ser borrado">
                    A continuación encontrará las opciones necesarias para administrar las Notas de los cursos (El curso
                    debe estar creado previamente y su módulo); tenga en cuenta que una vez creado un elemento de lista,
                    este no podrá ser eliminado. Cada registro de nota queda almacenado en el sistema y no puede ser
                    borrado.</h5>
                </div>
                <div class="col-md-1">
                </div>
                <div class="col-md-2">
                  <?php /*if($_SESSION['max_rol']>=5){ ?><h5><a href="op_nota.php?opcn=nuevo"
                      class="glyphicons no-js circle_plus"><i></i>Agregar Nota</a>
                    <h5><?php } */?>
                </div>
              </div>
            </div>
          </div>
          <div class="widget widget-heading-simple widget-body-white">
            <!-- Widget heading -->
            <div class="widget-head">
              <h4 class="heading glyphicons list lang" key="Administrar ítems de lista"><i></i> Administrar ítems de
                lista</h4>
            </div>
            <!-- // Widget heading END -->
            <div class="widget-body">
              <!-- Total elements-->
              <div class="form-inline separator bottom small">
                Total de registros: <?php echo($cantidad_datos); ?>
              </div>
              <!-- // Total elements END -->
              <!-- Table elements-->
              <table id="TableData"
                class="display table table-striped table-bordered table-condensed table-primary table-vertical-center js-table-sortable">
                <!-- Table heading -->
                <thead>
                  <tr>
                    <th data-hide="phone,tablet" class="lang" key="MODULO">MODULO</th>
                    <th data-hide="phone,tablet" class="lang" key="USUARIO">USUARIO</th>
                    <th data-hide="phone,tablet" class="lang" key="NOTA">NOTA</th>
                    <th data-hide="phone,tablet" class="lang" key="ENCUESTA">ENCUESTA</th>
                    <th data-hide="phone,tablet" class="lang" key="IMPACTO">IMPACTO</th>
                    <th data-hide="phone,tablet" class="lang" key="APROBACIÓN">APROBACIÓN</th>
                    <th data-hide="phone,tablet" class="lang" key=" - "> - </th>
                  </tr>
                </thead>
                <!-- // Table heading END -->
              </table>
              <!-- // Table elements END -->
            </div>
          </div>
          <!-- Nuevo ROW-->
          <div class="row row-app">
            <p class="separator text-center"><i class="icon-filter icon-2x"></i></p>
            <!-- Filters -->
            <form action="notas.php" method="post">
              <input type="hidden" id="opcn" name="opcn" value="filtrar">
              <div class="widget widget-heading-simple widget-body-gray">
                <div class="widget-body">
                  <!-- Row -->
                  <div class="row">
                    <div class="col-md-3">
                      <label class="control-label lang" for="module_id" key="label_module">Modulo:</label>
                      <select style="width: 100%;" id="module_id" name="module_id">
                        <option value="0" class="lang" key="Todos los módulos">Todos los módulos...</option>
                        <?php foreach ($listadosCursos as $key => $Data_Cargos) { ?>
                        <option value="<?php echo($Data_Cargos['module_id']); ?>"><?php echo($Data_Cargos['module']); ?>
                        </option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label class="control-label lang" for="user_id" key="Usuario">Usuario:</label>
                      <select style="width: 100%;" id="user_id" name="user_id">
                        <option value="0" class="lang" key="Todos los usuarios">Todos los usuarios...</option>
                        <?php foreach ($listadosUsuarios as $key => $Data_Roles) { ?>
                        <option value="<?php echo($Data_Roles['user_id']); ?>">
                          <?php echo($Data_Roles['first_name'].' '.$Data_Roles['last_name'].' '.$Data_Roles['identification']); ?>
                        </option>
                        <?php } ?>
                      </select>
                    </div>
                    <div class="col-md-3">
                      <label class="control-label lang" for="score" key="Puntaje">Puntaje:</label>
                      <input class="form-control" id="score" name="score" type="text" value="100" />
                    </div>
                    <div class="col-md-3">
                      <label class="control-label lang" for="approval" key="Aprobación">Aprobación</label>
                      <select style="width: 100%;" id="approval" name="approval">
                        <option value="0" class="lang" key="Todos los estados">Todos los estados...</option>
                        <option value="SI" class="lang" key="SI">SI</option>
                        <option value="NO" class="lang" key="NO">NO</option>
                      </select>
                    </div>
                  </div>
                  <!-- Row END-->
                  <div class="clearfix"><br></div>
                  <!-- Row -->
                  <div class="row">
                    <div class="col-md-12" style="text-align: right;">
                      <button type="submit" class="btn btn-primary lang" key="Buscar">Buscar <i
                          class="icon-search"></i></button>
                    </div>
                  </div>
                  <!-- Row END-->
                </div>
              </div>
            </form>
            <!-- // Filters END -->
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
    <?php include('src/footer.php'); ?>
  </div>
  <!-- // Main Container Fluid END -->
  <?php include('src/global.php'); ?>
  <script src="js/notas.js"></script>
</body>

</html>