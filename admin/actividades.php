<?php
//include('src/seguridad.php');
//$location = 'distribucion';
?>
<?php include('src/seguridad.php'); ?>
<?php
if (!isset($_GET['id'])) {
    if (isset($_SESSION['idUsuario'])) {
        $_GET['id'] = $_SESSION['idUsuario'];
    } else {
        header("location: login");
    }
}
$location = 'biblioteca';
$qtip = 'qtip';
$qTip_UI = 'true';
$PuedeCrearB = Fcn_TieneRolValue(14);
?>
<!DOCTYPE html>
<html class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"><!-- <![endif]-->

<head>
    <!--css personalizado-->
    <link rel="stylesheet" href="css/cardPais.css" />
    <!-- css bootraps 5 a-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <?php include('src/tittle.php'); ?>
    <?php include('src/header.php'); ?>
</head>

<body class="document-body ">
    <div class="container-fluid menu-hidden sidebar-hidden-phone fluid menu-left">
        <div id="wrapper">
            <?php include('src/menu.php'); ?>
            <div id="content">
                <?php include('src/top_nav_bar_act.php'); ?>
                <ul class="breadcrumb">
                    <li>Estás aquí: </li>
                    <li><a href="../admin/" class="glyphicons globe"><i></i> LUDUS LMS</a></li>
                    <li class="divider"><i class="fa fa-caret-right"></i></li>
                    <li><a href="../admin/ciudades.php">Configuración de Actividades</a></li>
                </ul>
                <div class="innerLR">
                    <div class="innerB">
                        <h2 class="margin-none pull-left">Configuración de Actividades </h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="widget widget-heading-simple widget-body-gray">
                        <div class="widget-body">
                            <div class="row">
                                <div class="col-md-9">
                                    <h5 style="text-align: justify; ">A continuación encontrará las opciones necesarias para administrar las actividades; tenga en cuenta que una vez creado un elemento, este no podrá ser eliminado. Únicamente podrá inactivarse para que no aparezca en el sistema.</h5>
                                </div>
                                <div class="col-md-1"></div>
                            </div>
                        </div><!--end widget-body-->
                    </div><!--end widget widget-heading-simple widget-body-gray-->
                    <div class="widget widget-heading-simple widget-body-gray">
                        <div class="widget-body">
                            <div class="row">
                                <div class="col-md-9" style="display: flex; align-items: center;">
                                    <div style="display: flex; align-items: center; margin-right: 20px;">
                                        <p style="text-align: justify; margin: 0;">
                                            <strong>TOTAL ACTIVIDADES:</strong>
                                            <span id="totalActividadesValor"></span>
                                        </p>
                                    </div>
                                    <div style="background: #abafb2; display: flex; align-items: center; padding: 5px; margin-right: 10px;">
                                        <p style="text-align: justify; margin: 0;">
                                            <strong style="color: aliceblue;">ACTIVIDADES REALIZADAS:</strong>
                                            <span style="color: #ffffff;" id="actividadesRealizadasValor"></span>
                                        </p>
                                    </div>
                                    <div style="background: #79797a; display: flex; align-items: center; padding: 5px;">
                                        <p style="text-align: justify; margin: 0;">
                                            <strong style="color: aliceblue;">ACTIVIDADES SIN REALIZAR:</strong>
                                            <span style="color: #ffffff;" id="actividadesSinRealizarValor"></span>
                                        </p>
                                    </div>
                                </div>


                                <div class="col-md-1"></div>
                            </div>
                        </div><!--end widget-body-->
                    </div>
                    <div style="margin-top: 30px; margin-left: 30px;">
                        <p style="text-align: justify; display: inline-block; margin-right:20px; font-size: larger;"><strong>CURSO: </strong>
                            <span id="Filtro"></span>
                        </p>
                    </div>

                    <div class="widget widget-heading-simple widget-body-white">
                        <div class="widget-head">
                            <!-- <h4 class="heading glyphicons list"><i></i> Administrar ítems de lista</h4> -->
                        </div>
                        <div class="widget-body">
                            <div class="form-inline separator bottom small">
                                <!-- Total de registros: <?php echo ($cantidad_datos); ?> -->
                                <!-- Total de registros: 50 -->
                            </div>
                            <div class="container">
                                <div class="container-fluid my-4">
                                    <div class="container">
                                        <!--inicio cuerpo-->
                                        <div class="row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                                            <form id="frmBuscarActividades">
                                                <div class="row">
                                                    <div class="col-md-8 col-6">
                                                        <label class="col-md-2 control-label" for="selectCurso" style="margin-right: 3rem; margin-top:1rem">CURSO:</label>
                                                        <select style="width: 500px;" id="selectCurso" name="selectCurso"></select>
                                                    </div>
                                                    <div class="col-md-4 col-4">
                                                        <input class="btn primary" style=" color: white; background-color: #abafb2;" type="submit" value="Buscar Actividades">
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="row" id="acordeon">
                                            <!--fin cuerpo-->
                                        </div>
                                    </div>
                                </div>
                            </div><!--end container-->
                        </div><!--widget-body-->
                        <div class="row row-app"></div>
                        <div class="separator bottom"></div>
                        <div class="separator bottom"></div>
                    </div><!--widget widget-heading-simple widget-body-white-->
                </div><!--end innerLR-->
            </div><!--aqui-->
        </div>
        <div class="clearfix"></div>
        <?php include('src/footer.php'); ?>
    </div>
    <?php include('src/global.php'); ?>
    <!-- Asegúrate de que estos enlaces estén presentes en tu archivo HTML -->


    <!-- <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script> -->
    <script src="js/bootstrap.js"></script>
    <script src="js/poppers.js"></script>
    <script type="module" src="./app/components/actividades/actividades_acordeon.js"></script>

</body>

</html>