<?php include('src/seguridad.php'); ?>
<?php include('controllers/rep_evaluacion_mia.php');
$location = 'configuracion';
$locData = true;
$Asist = true;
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
          <li class="lang" key="li_usted">Usted está en: </li>
          <li><a href="../admin/" class="glyphicons address_book"><i></i> LUDUS LMS</a></li>
          <li class="divider"><i class="fa fa-caret-right"></i></li>
          <li><a href="../admin/rep_evaluacion_mia.php" class="lang" key="Reporte de Evaluaciones">Reporte de
              Evaluaciones</a></li>
        </ul>
        <!-- inner -->
        <div class="innerLR">
          <!-- heading -->
          <div class="innerB">
            <h2 class="margin-none pull-left lang" key="Reporte de Evaluaciones">Reporte de Evaluaciones</h2>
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
                  <h5 style="text-align: justify;" class="lang"
                    key="En esta sección encontrará la retroalimentación a las evaluaciones que ha presentado en la plataforma, tenga en cuenta que para observar la retroalimentación completa (Que indica la correcta), la evaluación para la red de concesionarios deberá haber sido cursada hace mas de 7 días. Además no se debe encontrar activa en este momento">
                    En esta sección encontrará la retroalimentación a las evaluaciones que ha presentado en la
                    plataforma, tenga en cuenta que para observar la retroalimentación completa (Que indica la
                    correcta), la evaluación para la red de concesionarios deberá haber sido cursada hace mas de 7 días.
                    Además no se debe encontrar activa en este momento.</h5></br>
                </div>
                <div class="col-md-2">

                </div>
              </div>
              <div class="row">
                <form action="rep_evaluacion_mia.php" method="post">
                  <div class="col-md-5">
                    <!-- Group -->
                    <div class="form-group">
                      <label class="col-md-5 control-label lang" for="start_date_day" style="padding-top:8px;"
                        key="label_fecha_ini">Fecha Inicial:</label>
                      <div class="col-md-7 input-group date">
                        <input class="form-control" type="text" id="start_date_day" name="start_date_day"
                          placeholder="Inicia el"
                          <?php if(isset($_POST['start_date_day'])) { ?>value="<?php echo $_POST['start_date_day']; ?>"
                          <?php } ?> />
                        <span class="input-group-addon">
                          <i class="fa fa-th"></i>
                        </span>
                      </div>
                    </div>
                    <!-- // Group END -->
                  </div>
                  <div class="col-md-5">
                    <!-- Group -->
                    <div class="form-group">
                      <label class="col-md-5 control-label lang" for="start_date_day" style="padding-top:8px;"
                        key="label_fecha_fin">Fecha Final:</label>
                      <div class="col-md-7 input-group date">
                        <input class="form-control" type="text" id="end_date_day" name="end_date_day"
                          placeholder="Finaliza el"
                          <?php if(isset($_POST['end_date_day'])) { ?>value="<?php echo $_POST['end_date_day']; ?>"
                          <?php } ?> />
                        <span class="input-group-addon">
                          <i class="fa fa-th"></i>
                        </span>
                      </div>
                    </div>
                    <!-- // Group END -->
                  </div>
                  <div class="col-md-2">
                    <button type="submit" class="btn btn-success lang" id="ConsultaRepEstado" key="Consultar"><i
                        class="fa fa-check-circle"></i> Consultar</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <?php 
				if($cantidad_datos > 0){ 
						foreach ($datosCursos_all as $iID => $data) { ?>
          <div class="well">
            <table class="table table-invoice">
              <tbody>
                <tr>
                  <td style="width: 30%;">
                    <p class="lead">Evaluado</p>
                    <h4>COD: <?php echo($data['code']); ?><br /><?php echo($data['review']); ?></h4>
                    <address class="margin-none">
                      <strong class="lang" key=""><?php echo($data['identification']); ?> |
                        <?php echo($data['first_name'].' '.$data['last_name']); ?></strong><br />
                      <strong class="lang" key="Concesionario">Empresa:
                      </strong><?php echo($data['dealer']); ?><br />
                      <strong class="lang" key="Sede">Sede: </strong><?php echo($data['headquarter']); ?><br />
                      <strong class="lang" key="Fecha">Fecha: </strong><?php echo($data['date_creation']); ?><br />
                      <strong class="lang" key="Tiempo">Tiempo:
                      </strong><?php echo($data['time_response']); ?><br /><br />
                      <strong class="lang" key="Puntos">Puntos: </strong><?php echo($data['score']); ?> de
                      <?php echo($data['available_score']); ?> <br />
                      <strong class="lang" key="Puntaje">Puntaje:
                        <?php echo(number_format(($data['score']/$data['available_score'])*100,0)); ?> de 100</strong>
                    </address>
                  </td>
                  <td class="right">
                    <p class="lead">Respuestas</p>
                    <!-- // Table -->
                    <table class="table table-condensed table-vertical-center table-thead-simple">
                      <thead>
                        <tr>
                          <th class="center lang" key="Pregunta">Pregunta</th>
                          <th class="center lang" key="Respuesta">Respuesta</th>
                          <th class="center lang" key="Resultado">Resultado</th>
                        </tr>
                      </thead>
                      <tbody id="cuerpo_tabla">
                        <?php 
															$var_Ctrl = 0;
															if(isset($data['respuestas'])){
															foreach ($data['respuestas'] as $iID => $dataRespuestas) { 
																$Var_Label = "label-danger";
																$var_TextC = "text-danger";
																if($dataRespuestas['result']=="SI"){
																	$Var_Label = "label-primary";
																	$var_TextC = "text-success";
																}
														?>
                        <!-- Item -->
                        <tr class="selectable">
                          <td style="padding: 2px; font-size: 80%;" align="left"><?php echo($dataRespuestas['code']); ?>
                            <?php echo($dataRespuestas['question']); ?></td>
                          <td class="important <?php echo($var_TextC);?>" style="padding: 2px; font-size: 80%;"
                            align="left">
                            <?php echo($dataRespuestas['answer']); ?><?php if($dataRespuestas['result']=="NO"){?><br><span
                              class="text-success">Correcta:
                              <?php print_r($dataRespuestas['correcta']); ?></span><?php }?></td>
                          <td class="center" style="padding: 2px; font-size: 80%;"><span
                              class="label <?php echo $Var_Label; ?>"><?php echo($dataRespuestas['result']); ?></span>
                          </td>
                        </tr>
                        <!-- // Item END -->
                        <?php 
														$puntaje = 0;
													} }
														?>
                      </tbody>
                    </table>
                    <!-- // Table END -->
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <?php } }?>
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
  <script src="js/rep_evaluacion_mia.js"></script>
</body>

</html>