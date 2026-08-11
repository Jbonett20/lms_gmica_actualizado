<?php include('src/seguridad.php'); ?>
<?php include('controllers/preguntas.php');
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
                    <li>Estás aquí: </li>
                    <li><a href="../admin/" class="glyphicons circle_question_mark"><i></i> LUDUS LMS</a></li>
                    <li class="divider"><i class="fa fa-caret-right"></i></li>
                    <li><a href="../admin/preguntas.php">Configuración Banco de Preguntas</a></li>
                </ul>
                <!-- inner -->
                <div class="innerLR">
                    <!-- heading -->
                    <div class="innerB">
                        <h2 class="margin-none pull-left">Banco de Preguntas </h2>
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
                                    <h5 style="text-align: justify; ">A continuación encontrará las opciones necesarias
                                        para administrar el banco de preguntas disponibles en Ludus, las preguntas
                                        pueden ser utilizadas para encuestas o evaluaciones, es decir preguntas con
                                        respuestas tabuladas o preguntas con respuestas que dan puntaje basado en una
                                        respuesta correcta.</h5>
                                </div>
                                <div class="col-md-1">
                                </div>
                                <div class="col-md-2">
                                    <?php if ($_SESSION['max_rol'] >= 5) { ?>
                                        <h5>
                                            <a href="op_pregunta.php?opcn=nuevo" class="glyphicons no-js circle_plus"
                                                style="display: inline-flex; align-items: center; padding: 0; margin: 0;">
                                                <i style="margin: 7px; padding: 7px;"></i>Agregar Pregunta
                                            </a>
                                        </h5>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <style>
                            .button {
                                background-color: #f2f2f2;
                                border: 1px solid #ccc;
                                padding: 5px 10px;
                                margin: 0 5px;
                                border-radius: 5px;
                                margin-top: 15px;
                                display: inline-block;
                                /* Asegura que el botón mantenga su forma */
                                position: relative;
                                /* Necesario para posicionar la línea roja */
                                overflow: hidden;
                                /* Evita que la línea roja se desborde */
                            }

                            .button a {
                                color: black;
                                font-weight: bold;
                                text-decoration: none;
                                display: block;
                                /* Hace que el enlace llene todo el botón */
                                width: 100%;
                                /* Asegura que el enlace ocupe el ancho del botón */
                                text-align: center;
                                position: relative;
                            }

                            .button a:hover::after {
                                content: '';
                                position: absolute;
                                bottom: 0;
                                left: 0;
                                width: 100%;
                                height: 1px;
                                background-color: #BD272C;
                                /* Color de la línea roja */
                            }
                        </style>
                        <div style="font-size: larger; text-align: right;">

                            <span class="button"><a href="evaluaciones.php">Evaluaciones</a></span>
                        </div>
                    </div>
                    <div class="widget widget-heading-simple widget-body-white">
                        <!-- Widget heading -->
                        <div class="widget-head">
                            <h4 class="heading glyphicons list"><i></i> Administrar ítems de lista</h4>
                        </div>
                        <!-- // Widget heading END -->
                        <div class="widget-body">
                            <!-- Total elements-->
                            <div class="form-inline separator bottom small">
                                Total de registros: <?php echo ($cantidad_datos); ?>
                            </div>
                            <!-- // Total elements END -->
                            <!-- Table elements-->
                            <table id="TableData"
                                class="display table table-striped table-bordered table-condensed table-primary table-vertical-center js-table-sortable">
                                <!-- Table heading -->
                                <thead>
                                    <tr>
                                        <th class="center" data-hide="phone,tablet" style="width: 10%;">CÓDIGO</th>
                                        <th class="center" data-hide="phone,tablet" style="width: 40%;">PREGUNTA</th>
                                        <th class="center" data-hide="phone,tablet" style="width: 10%;">TIPO</th>
                                        <th class="center" data-hide="phone,tablet" style="width: 15%;">EDITOR</th>
                                        <th class="center" data-hide="phone,tablet" style="width: 10%;">FECHA EDICIÓN
                                        </th>
                                        <th class="center" data-hide="phone,tablet" style="width: 5%;">ESTADO</th>
                                        <th class="center" data-hide="phone,tablet" style="width: 5%;"> - </th>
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
    <script src="js/preguntas.js"></script>
</body>

</html>