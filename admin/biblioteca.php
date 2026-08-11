<?php include('src/seguridad.php'); ?>
<?php
if (!isset($_GET['id'])) {
  if (isset($_SESSION['idUsuario'])) {
    $_GET['id'] = $_SESSION['idUsuario'];
  } else {
    header("location: login");
  }
}
// comentario
include('controllers/biblioteca.php');
$location = 'biblioteca';
$script_select2v4 = 'select2v4';
$qtip = 'qtip';
$qTip_UI = 'true';
$PuedeCrearB = Fcn_TieneRolValue(14);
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
  <link rel="stylesheet" href="css/biblioteca.css?v=<?php echo md5(time()) ?>" media="screen" title="biblioteca">
</head>

<style type="text/css">

</style>

<body class="document-body ">
  <!-- Main Container Fluid -->
  <div class="container-fluid menu-hidden sidebar-hidden-phone fluid menu-left">
    <!-- Sidebar menu & content wrapper -->
    <div id="wrapper">
      <?php include('src/menu.php'); ?>
      <!-- Content -->
      <div id="content">
        <?php include('src/top_nav_bar.php'); ?>
        <!-- Camino de Hormigas -->
        <ul class="breadcrumb">
          <li class="lang" key="Estás aquí">Estás aquí</li>
          <li><a href="../admin/" class="glyphicons bank"><i></i> LUDUS LMS</a></li>
          <li class="divider"><i class="fa fa-caret-right"></i></li>
          <li><a href="../admin/biblioteca.php" class="lang" key="Biblioteca">Biblioteca</a></li>
        </ul>
        <!-- inner -->
        <div class="innerLR">
          <!-- heading -->
          <!-- // END heading -->
          <center>
            <h2 style="color: #2572a8;letter-spacing: 3px;font-weight: bold;" class="lang" key="BIBLIOTECA">BIBLIOTECA
            </h2>
          </center>
          <hr style="border: 0.8px solid #ffffff;">
          <audio id="audio">
            <source type="audio/mp3" src="../assets/Biblioteca/sonidolike/sound.mp3">
          </audio>
          <!--CONTENIDO BIBLIOTECA DETALLE-->
          <div class="widget widget-heading-simple widget-body-white border-none widget-employees">
            <div class="widget-body padding-none border-none">
              <div class="row">
                <!-- <div class="col-md-1 detailsWrapper"></div> -->
                <div class="col-md-12 detailsWrapper">
                  <div class="innerAll">
                    <div class="body">
                      <div class="row" id="menuPrincipal">
                        <div id="botones_menu">

                        </div>

                        <div class="col-md-3 text-center" style="border-bottom: 1px solid;">
                          <div class="input-group">
                            <div class="input-group-btn"><span><i class="fa fa-search"></i></span></div>
                            <form name="formulario" method="get" action="biblioteca.php">


                              <input id="txtSearch" class="form-control" type="text" name="txtbuscar" value="" placeholder="Escribe tu búsqueda" style="border: none;">
                              <input type="submit" style="display: none" />

                            </form>

                          </div>
                        </div>
                        <div class="col-sm-1 text-center">
                        </div>
                      </div>
                      <div class="clearfix"><br></div>
                      <!-- Inicio cuadro Lo más visto -->
                      <div class="row">
                        <!--Cuadro configurado-->
                        <div class="col-md-12">
                          <div id="contenido">
                            <ul>
                              <?php foreach ($archivos as $key => $value) { ?>

                                <?php 
                                 /*   echo "<pre>";
                                  print_r($archivos);
                                  die();  */
                                  ?>
                                <li>

                                  <div class="contenedor">
                                    <?php
                                    $ruta_img = "../assets/Biblioteca/m/" . $value['image']; //default.png
                                    $src = file_exists($ruta_img) ? $ruta_img : '../assets/Biblioteca/m/default.png';
                                    $cadena_buscada   = 'https://autotrainacademy.com/api_repositorio_lms/app/files/';
                                    // $coincidencia = strpos($value['file'], $cadena_buscada);
                                  //  $href = strpos($value['file'], $cadena_buscada) !== false ? $value['file'] : "../assets/Biblioteca/" . $value['file'];
                                    $href = $value['tipoarchivo'] === "video" ? $value['file'] : "../assets/Biblioteca/" . $value['file'];

                                    ?>
                                    <a onclick="view(<?php echo $value['library_id'] ?>);" href="<?php echo $href ?>" target="_blank">
                                      <img src="<?php echo $src; ?>"></a>
                                    <div class="texto-encima"><?php echo $value['name'] ?></div>
                                  </div>

                                  <div style="text-align: center;border-top: 1px solid lightgray;color: gray;">
                                    <span onclick="like(<?php echo $value['library_id'] ?>);" class="like"><i class="fa fa-thumbs-up" aria-hidden="true"></i> <span id="like_<?php echo $value['library_id'] ?>"><?php echo $value['likes'] ?></span></span>
                                    <span class="views"><i class="fa fa-eye" aria-hidden="true"></i> <span id="views_<?php echo $value['library_id'] ?>"><?php echo $value['views'] ?></span></span>
                                  </div>
                                </li>
                              <?php } ?>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <!-- Fin cuadro lo mas visto -->
                      <!-- Fin cuadro lo mas visto -->
                      <div class="row">
                        <!--Cuadro configurado-->
                        <div class="col-md-12">
                          <div id="contenido2">

                            <!--viene por ajax-->

                          </div>
                        </div>
                      </div>
                      <!-- Fin cuadro lo mas visto -->

                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!--CONTENIDO BIBLIOTECA DETALLE-->

        </div>
      </div>
    </div>
    <div class="clearfix"></div>
    <!-- // Sidebar menu & content wrapper END -->
    <?php include('src/footer.php'); ?>
  </div>
  <!-- // Main Container Fluid END -->
  <?php include('src/global.php'); ?>
  <script src="js/biblioteca.js?v=<?php echo md5(time()) ?>"></script>
</body>

</html>