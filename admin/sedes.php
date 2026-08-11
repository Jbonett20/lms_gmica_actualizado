<?php include('src/seguridad.php'); ?>
<?php include('controllers/sedes.php');
$location = 'distribucion';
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
  <style>
		td {
			text-align: center !important;
		}
	</style>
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
          <li class="lang" key="li_usted">Estás aquí</li>
          <li><a href="../admin/" class="glyphicons building"><i></i> LUDUS LMS</a></li>
          <li class="divider"><i class="fa fa-caret-right"></i></li>
          <li><a href="../admin/sedes.php" class="lang" key="Configuración Sedes">Configuración Sedes</a></li>
        </ul>
        <!-- inner -->
        <div class="innerLR">
          <!-- heading -->
          <div class="innerB">
            <h2 class="margin-none pull-left lang" key="Configuración Sedes">Configuración Sedes </h2>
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
                    key="A continuación encontrará las opciones necesarias para administrar las sedes de las empresas; tenga en cuenta que una vez creado un elemento de lista, este no podrá ser eliminado. Únicamente podrá inactivarse para que no aparezca en el sistema, pero en este listado aparecerá como inactivo">
                    A continuación encontrará las opciones necesarias para administrar las sedes de las empresas; tenga
                    en cuenta que una vez creado un elemento de lista, este no podrá ser eliminado. Únicamente podrá
                    inactivarse para que no aparezca en el sistema, pero en este listado aparecerá como inactivo.</h5>
                </div>
                <div class="col-md-1">
                </div>
                <div class="col-md-2">
                  <?php if ($_SESSION['max_rol'] >= 4) { ?><h5><a href="op_sede.php?opcn=nuevo"
                      class="glyphicons no-js circle_plus lang" key="btn_add_sede"><i></i>Agregar Sede</a>
                    <h5><?php } ?>
                </div>
              </div>
            </div>
          </div>
          <div class=" widget widget-heading-simple widget-body-white">
            <!-- Widget heading -->
            <div class="widget-head">
              <h4 class="heading glyphicons list lang" key="Administrar ítems de lista"><i></i> Administrar
                ítems de
                lista</h4>
            </div>
            <!-- // Widget heading END -->
            <div class="widget-body">
              <!-- Total elements-->
              <div class="form-inline separator bottom small lang" key="Total de registros">
                Total de registros: <?php echo ($cantidad_datos); ?>
              </div>
              <!-- // Total elements END -->
              <!-- Table elements-->
              <div class="dataTables_processing lang" key="Processing">Processing...</div>
              <table id="TableData"
                class="display table table-striped table-bordered table-condensed table-primary table-vertical-center js-table-sortable">
                <!-- Table heading -->
                <thead>
                  <tr>
                    <th data-class="expand" class="lang center" key="SEDE">SEDE</th>
                    <th data-hide="phone,tablet" class="lang center" key="EMPRESA">EMPRESA</th>
                    <th data-hide="phone,tablet" class="lang center" key="TIPO">TIPO</th>
                    <th data-hide="phone,tablet" class="lang center" key="DIRECCIÓN">DIRECCIÓN</th>
                    <th data-hide="phone,tablet" class="lang center" key="TELÉFONO">TELÉFONO</th>
                    <th data-hide="phone,tablet" class="lang center" key="CIUDAD">CIUDAD</th>
                    <th data-hide="phone,tablet" class="lang center" key="ESTADO">ESTADO</th>
                    <th data-hide="phone,tablet" class="lang center" key=" - "> - </th>
                  </tr>
                </thead>
                <!-- // Table heading END -->
                <!-- Table Footer -->
                <tfoot>
                  <tr>
                    <th data-class="expand" class="lang" key="SEDE">SEDE</th>
                    <th data-hide="phone,tablet" class="lang" key="EMPRESA">EMPRESA</th>
                    <th data-hide="phone,tablet" class="lang" key="TIPO">TIPO</th>
                    <th data-hide="phone,tablet" class="lang" key="DIRECCIÓN">DIRECCIÓN</th>
                    <th data-hide="phone,tablet" class="lang" key="TELÉFONO">TELÉFONO</th>
                    <th data-hide="phone,tablet" class="lang" key="CIUDAD">CIUDAD</th>
                    <th data-hide="phone,tablet" class="lang" key="ESTADO">ESTADO</th>
                    <th data-hide="phone,tablet"> - </th>
                  </tr>
                </tfoot>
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
  <script src="js/sedes.js"></script>
</body>

</html>