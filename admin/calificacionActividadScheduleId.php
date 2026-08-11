<?php include('src/seguridad.php');

error_reporting(E_ALL);
ini_set('error_reporting', E_ALL);
ini_set('display_errors', TRUE);


if (!isset($_SESSION['idUsuario'])) {
	header("location: login");
}
?>
<?php 
$location = 'education';
$locData = true;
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
      <!-- Contenido proyectos -->
      <div id="content">
        <?php include('src/top_nav_bar.php'); ?>
        <ul class="breadcrumb">
          <li class="lang" key="Estás aquí">Estás aquí: </li>
          <li><a href="../admin/" class="glyphicons podium"><i></i> LUDUS LMS</a></li>
          <li class="divider"><i class="fa fa-caret-right"></i></li>
          <li><a href="../admin/calificaciones.php" class="lang" key="Calificación de Estudiantes">Calificación de
              Estudiantes</a></li>
        </ul>
        <!-- inner -->
        <div class="innerLR">
          <!-- heading -->
          <div class="innerB">
            <h2 class="margin-none pull-left lang" key="Calificación de Estudiantes">Calificación de Estudiantes </h2>
            <!--<div class="btn-group pull-right">
							<a href="dashboard_analytics.html?lang=en" class="btn btn-default"><i class="fa fa-fw fa-bar-chart-o"></i> Analytics</a>
							<a href="dashboard_users.html?lang=en" class="btn btn-default"><i class="fa fa-fw fa-user"></i> Users</a>
							<a href="dashboard_overview.html?lang=en" class="btn btn-primary"><i class="fa fa-fw fa-dashboard"></i> Overview</a>
						</div>-->
            <?php include('../admin/src/contenidoactividadesprof/encabezado.php')  ?>
            <div class="clearfix"></div>
          </div>
          <!-- // END heading -->
          <!-- contenido interno -->
          <div class="widget widget-heading-simple widget-body-gray">
            <div class="widget-body">
    
              <br>
              <form method="post" id="frm_actividades">
              <div class="row">
                      <div class="col-md-6">
                          <!-- Group -->
                          <div class="form-group">
                              <!-- <label class="col-md-1 control-label lang" for="schedule_id" style="padding-top:8px;" key="Sesión a Calificar">Sesión a Calificar:</label> -->
                              <!-- <div class="col-md-8"> -->
                                  <label class="control-label lang" for="schedule_id" style="padding-top:8px;" key="Sesión a Calificar">Sesión a Calificar:</label>
                                  <select style="width: 100%;" id="schedule_id" name="schedule_id">
                                      <?php
                                          // Obtener los valores de $_GET
                                          $schedule_id = isset($_GET['schedule_id']) ? $_GET['schedule_id'] : '';
                                          $curso = isset($_GET['curso']) ? $_GET['curso'] : '';
                                          echo '<option value="' . htmlspecialchars($schedule_id) . '">';
                                          echo 'Sesión: ' . htmlspecialchars($schedule_id) . ' - ' . htmlspecialchars(urldecode($curso));
                                          echo '</option>';
                                      ?>
                                  </select>
                              <!-- </div> -->
                          </div>
                          <!-- // Group END -->
                      </div>
                      <div class="col-md-4">
                          <!-- Group -->
                          <div class="form-group">
                              <!-- <div class="col-md-10">  -->
                                  <label class="control-label lang" for="user_id" style="padding-top:8px;" key="Estudiante a Calificar">Estudiante a Calificar</label>
                                  <select style="width: 100%;" id="user_id" name="user_id">
                                    <option value=""></option>
                                  </select>
                              <!-- </div> -->
                          </div>
                          <!-- // Group END -->
                      </div>
                      <div class="col-md-2 center" style="margin-top: 30px">
                            <button id="btn_consultar_actividades" type="submit" class="btn btn-success lang" key="Consultar actividades">
                                <i class="fa fa-check-circle"></i> Consultar actividades
                            </button>
                      </div>
                  </div>
              </form>
              <input type="hidden" id="hidden-type" name="type">
              <input type="hidden" id="hidden-start_date" name="start_date">
              <input type="hidden" id="hidden-end_date" name="end_date">
            </div>
          </div>

          <div class="widget widget-heading-simple widget-body-white" id="ResultadosSesiones">
            <!-- Widget heading -->
            <div class="widget-head">
              <!-- <h4 class="heading glyphicons list"><i></i> <strong>Información:</strong> 8787</h4> -->
            </div>
            <table id="tabla"
                            class="display table table-striped table-bordered table-condensed table-primary table-vertical-center js-table-sortable">
                            <!-- Table heading -->
                            <thead>
                                <tr>
                                    <th style="vertical-align: middle;" data-hide="phone,tablet" style="width: 15%;"
                                        class="center lang" key="ACTIVIDAD">ACTIVIDAD</th>
                                    <th style="vertical-align: middle;" data-hide="phone,tablet" style="width: 10%;"
                                        class="center lang" key="FECHA ENTREGA">FECHA ENTREGA</th>
                                    <th style="vertical-align: middle;" data-hide="phone,tablet" style="width: 5%;"
                                        class="center lang" key="TIPO">TIPO</th>
                                    <th style="vertical-align: middle;" data-hide="phone,tablet" style="width: 5%;"
                                        class="center lang" key="PORCENTAJE">PORCENTAJE</th>
                                    <th style="vertical-align: middle;" data-hide="phone,tablet" style="width: 10%;"
                                        class="center lang" key="IDENTIFICACIÓN">IDENTIFICACIÓN</th>
                                    <th style="vertical-align: middle;" data-hide="phone,tablet" style="width: 15%;"
                                        class="center lang" key="ALUMNO">ALUMNO</th>
                                    <th style="vertical-align: middle;" data-hide="phone,tablet" class="center lang"
                                        key="ADJUNTO">ADJUNTO</th>
                                    <th style="vertical-align: middle;" data-hide="phone,tablet" style="width: 7%;"
                                        class="center lang" key="ESTADO">ESTADO</th>
                                    <th style="vertical-align: middle;" data-hide="phone,tablet" style="width: 5%;"
                                        class="center lang" key="th_resultado">RESULTADO</th>
                                </tr>
                            </thead>
                            <!-- // Table heading END -->
                            <tbody>
                            </tbody>
                        </table>
            <button class="btn btn-success lang" id="btn-calificar" key="Calificar" style="display: none;"><i class="fa fa-check-circle" ></i>
              Calificar</button>
              <button class="btn btn-success lang" id="btn-terminar" key="terminar" style="display: none;"><i class="fa fa-check-circle"></i>
              Finalizar Curso</button>
              <button class="btn btn-success lang" id="btn-ircalificar" style="display: none;" key="trasladar" onclick="IrCalificar()"><i class="fa fa-check-circle"></i>
              Ir a Calificar asistencia</button>
          </div>
        
          <!-- Nuevo ROW-->
          <!-- Modal -->
          <div class="modal fade" id="myModal" role="dialog">
            <div class="modal-dialog">

              <!-- Modal content-->
              <div class="modal-content">
                <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                  <h4 class="modal-title lang" key="Comentario">Comentario</h4>
                </div>
                <div class="modal-body">
                  <textarea style="width: 100%;" id="comemtario_modal" rows="10"></textarea>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-danger lang" data-dismiss="modal" key="Guardar">Guardar</button>
                </div>
              </div>

            </div>
          </div>
          <!-- // END Nuevo ROW-->
          <div class="separator bottom"></div>
          <!-- // END contenido interno -->
        </div>
        <!-- // END inner -->
      </div>
      <!-- // END Contenido proyectos -->
    </div>
    <div class="clearfix"></div>
    <!-- // Sidebar menu & content wrapper END -->
    <?php //include('src/footer.php'); ?>
  </div>
  <!-- // Main Container Fluid END -->
  <?php include('src/global.php'); ?>
  <script src="js/calificaciones_actividades.js?version=<?php echo md5(time()); ?> "></script>
</body>

</html>