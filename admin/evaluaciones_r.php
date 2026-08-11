<?php include('src/seguridad.php'); ?>
<?php include('controllers/evaluaciones_r.php');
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
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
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
          <li class="lang" key="Estás aquí">Estás aquí: </li>
          <li><a href="../admin/" class="glyphicons check"><i></i> LUDUS LMS</a></li>
          <li class="divider"><i class="fa fa-caret-right"></i></li>
          <li><a href="../admin/evaluaciones_r.php" class="lang" key="Configurar Evaluaciones Profundización">Configurar
              Evaluaciones Profundización</a></li>
        </ul>
        <!-- inner -->
        <div class="innerLR">
          <!-- heading -->
          <div class="innerB">
            <h2 class="margin-none pull-left lang" key="Evaluaciones Profundización">Evaluaciones Profundización</h2>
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
                  <h5 style="text-align: justify; " class="lang"
                    key="En este módulo podrá configurar las diferentes evaluaciones necesarias en el control académico de Ludus, podrá crear evaluaciones para determinado curso o evaluaciones abiertas para medir conocimientos generales en la población de usuarios dentro de la plataforma">
                    En este módulo podrá configurar las diferentes evaluaciones necesarias en el control académico de
                    Ludus, podrá crear evaluaciones para determinado curso o evaluaciones abiertas para medir
                    conocimientos generales en la población de usuarios dentro de la plataforma</h5>
                </div>
                <div class="col-md-1">
                </div>
                <div class="col-md-2">
                  <?php if($_SESSION['max_rol']>=5){ ?><h5><a href="op_evaluacion_r.php?opcn=nuevo"
                      class="glyphicons no-js circle_plus lang" key="Agregar Evaluación"><i></i>Agregar Evaluación</a>
                    <h5><?php } ?>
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
              <div class="form-inline separator bottom small lang" key="Total de registros">
                Total de registros: <?php echo($cantidad_datos); ?>
              </div>
              <!-- // Total elements END -->
              <!-- Table elements-->
              <table id="TableData"
                class="display table table-striped table-bordered table-condensed table-primary table-vertical-center js-table-sortable">
                <!-- Table heading -->
                <thead>
                  <tr>
                    <th key="th_codigo" class="lang" data-hide="phone,tablet" style="width: 10%;">CÓDIGO</th>
                    <th key="th_evaluacion" class="lang" data-hide="phone,tablet" style="width: 40%;">EVALUACIÓN</th>
                    <th key="th_tipo" class="lang" data-hide="phone,tablet" style="width: 10%;">TIPO</th>
                    <th data-hide="phone,tablet" style="width: 10%;">#?</th>
                    <th key="th_editor" class="lang" data-hide="phone,tablet" style="width: 15%;">EDITOR</th>
                    <th key="th_edicion" class="lang" data-hide="phone,tablet" style="width: 10%;">EDICIÓN</th>
                    <th key="th_estado" class="lang" data-hide="phone,tablet" style="width: 5%;">ESTADO</th>
                    <th data-hide="phone,tablet" style="width: 5%;"> - </th>
                  </tr>
                </thead>
                <!-- // Table heading END -->
              </table>
              <!-- // Table elements END -->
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
    <?php include('src/footer.php'); ?>
  </div>
  <!-- // Main Container Fluid END -->
  <?php include('src/global.php'); ?>
  <script src="js/evaluaciones_r.js"></script>
</body>

</html>