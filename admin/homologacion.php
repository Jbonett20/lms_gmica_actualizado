<?php include('src/seguridad.php'); ?>
<?php include('controllers/homologacion.php');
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
                    <li><a href="../admin/" class="glyphicons briefcase"><i></i> LUDUS LMS</a></li>
                    <li class="divider"><i class="fa fa-caret-right"></i></li>
                    <li><a href="../admin/cursos.php">Homologacion Cursos</a></li>
                </ul>
                <!-- inner -->
                <div class="innerLR">
                    <!-- heading -->
                    <div class="innerB">
                        <h2 class="margin-none pull-left">Homologacion Cursos </h2>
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
                                    <h5 style="text-align: justify;">
                                        En esta sección podrá gestionar la homologación de cursos para los usuarios.
                                        Recuerde que solo deben ser homologados aquellos que no hayan visualizado previamente el curso.
                                        Una vez homologado un curso, este no podrá ser eliminado, únicamente podrá ser marcado como inactivo
                                        y dejará de estar disponible en el sistema, aunque seguirá visible en este listado.
                                    </h5>
                                </div>
                                <div class="col-md-1">
                                </div>
                            </div>
                        </div>
                    </div>

                    <style>
                        /* Contenedor de Select2: asegura que respete el 100% del ancho del contenedor padre */
                        .select2-container {
                            width: 100% !important;
                            box-sizing: border-box !important;
                            display: block !important;
                        }

                        /* Área de selección múltiple (lo que se ve cuando ya se han seleccionado items) */
                        .select2-selection--multiple {
                            border: 1px solid #ccc !important;
                            border-radius: 4px !important;
                            padding: 4px 6px !important;
                            min-height: 38px !important;
                            background-color: #fff !important;
                            box-sizing: border-box !important;
                            display: flex !important;
                            flex-wrap: wrap !important;
                            align-items: center !important;
                        }

                        /* Chips o tags dentro del select */
                        .select2-selection__rendered {
                            display: flex !important;
                            flex-wrap: wrap !important;
                            gap: 4px !important;
                            margin: 0 !important;
                            padding: 0 !important;
                            list-style: none !important;
                            box-sizing: border-box !important;
                            width: 100% !important;
                        }

                        /* Cada tag individual */
                        .select2-selection__choice {
                            background-color: #e6e6e6 !important;
                            border: 1px solid #aaa !important;
                            padding: 2px 8px !important;
                            border-radius: 4px !important;
                            font-size: 14px !important;
                            margin-top: 2px !important;
                            box-sizing: border-box !important;
                        }

                        /* Icono de cierre dentro del tag */
                        .select2-selection__choice__remove {
                            margin-right: 6px !important;
                            color: #888 !important;
                            cursor: pointer !important;
                        }

                        /* Cuando el input se enfoca */
                        .select2-container--default .select2-selection--multiple:focus {
                            border-color: #66afe9 !important;
                            outline: 0 !important;
                            box-shadow: 0 0 5px rgba(102, 175, 233, 0.6) !important;
                        }

                        /* Input de búsqueda cuando haces click en el select */
                        .select2-search__field {
                            flex-grow: 1 !important;
                            border: none !important;
                            height: 30px !important;
                            font-size: 14px !important;
                            box-sizing: border-box !important;
                        }

                        /* Evitar que el menú de opciones se solape */
                        .select2-dropdown {
                            z-index: 9999 !important;
                        }

                        .form-control {
                            padding: 0 !important;
                        }
                    </style>

                    <div class="row">
                        
                            <form id="formFiltroUsuarios">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="selectUsuarios">Usuarios:</label>
                                            <select name="usuarios[]" id="selectUsuarios" class="form-control select2-full" multiple></select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="selectPais">Pais:</label>
                                        <select name="selectPais" id="selectPais" class="form-control select2-full"></select>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-primary" id="btnEnviarUsuarios">Enviar</button>
                            </form>
                        
                    </div>


                    <div class="widget widget-heading-simple widget-body-white">
                        <!-- Widget heading -->
                        <div class="widget-head">
                            <h4 class="heading glyphicons list"><i></i> Administrar ítems de lista</h4>
                        </div>
                        <!-- // Widget heading END -->
                        <div class="widget-body">
                            <!-- Total elements-->
                            <!-- <div class="form-inline separator bottom small">
                                Total de registros: <?php echo ($cantidad_datos); ?>
                            </div> -->
                            <!-- // Total elements END -->
                            <!-- Table elements-->
                            <table id="TableData"
                                class="display table table-striped table-bordered table-condensed table-primary table-vertical-center js-table-sortable">
                                <!-- Table heading -->
                                <thead>
                                    <tr>
                                        <th style="text-align: center;">Nombre</th>
                                        <th style="text-align: center;">Identificación</th>
                                        <th style="text-align: center;">Correo</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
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
    <script src="js/homologacion.js"></script>
</body>

</html>