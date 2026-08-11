<?php include('src/seguridad.php'); ?>
<?php include('controllers/asignaciones.php');
$location = 'education';
$CalendarData = true;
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
          <li key="Estás aquí" class="lang">Usted está en: </li>
          <li><a href="../admin/" class="glyphicons keynote"><i></i> LUDUS LMS</a></li>
          <li class="divider"><i class="fa fa-caret-right"></i></li>
          <li><a href="../admin/asignaciones.php" class="lang" key="asignacion_estudiante">Asignación de
              Estudiantes</a></li>
        </ul>
        <!-- inner -->
        <div class="innerLR">
          <!-- heading -->
          <div class="innerB">
            <h2 class="margin-none pull-left lang" key="asignacion_titulo">Asignación de Estudiantes - Sesiones disponibles:</h2>
            <div class="clearfix"></div>
            <div class="separator bottom"></div>
            <div class="filter-container" style="display: flex; align-items: center;">
            <form id="filtroForm" style="display: flex; align-items: center;">
                  <div>
                      <label for="tipoCurso">Filtrar por modalidad: </label>
                      <select id="tipoCurso" style="width:155px;background-color:transparent;border:1px solid #ccc;height:30px;border-radius:2px;">
                          <option value="">Todas las modalidades</option>
                          <option value="MFR">MFR</option>
                          <option value="ILT">ILT</option>
                          <option value="VCT">VCT</option>
                          <option value="WBT">WBT</option>
                          <option value="OJT">OJT</option>
                      </select>
                  </div>
                  <div class="innerLR"></div>
                  <div>
                      <label for="selColor">Filtrar por estado: </label>
                      <select id="selColor" name="selBackground" style="width:90px;background-color:transparent;border:1px solid #ccc;height:30px;border-radius:2px;">
                          <option value="" style="background-color:#fff;">&nbsp;</option>
                          <option value="red" style="background-color:red;">Vencido</option>
                          <option value="green" style="background-color:green;">Asignado</option>
                          <option value="blue" style="background-color:blue;">En proceso</option>
                          <option value="grey" style="background-color:#808080;">Cerrado</option>
                      </select>
                  </div>
                  <button type="button" id="btnFiltrar" style="margin-left: 10px;height:30px;box-shadow: 1px solid rgba(32,32,32,0.3);">Filtrar</button>
            </form>

          </div>
          <div class="separator bottom"></div>
          <!-- // END heading -->
          <!-- contenido interno -->
          <!-- Nuevo ROW-->
          <div class="row row-app">
            <div class="col-md-12">
              <div class="widget widget-heading-simple widget-body-gray">
                <div data-component>
                  <div id='loading' style='display:none'>Consultando...</div>
                  <div id="calendar_asignaciones"></div>
                </div>
              </div>
            </div>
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
  <script src="js/asignaciones.js"></script>
</body>

</html>