<style>
    /* Centrando la tabla */
    .table-container {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 20px;
        /* Espaciado opcional */
    }

    /* Estilo para el thead */
    .table thead {
        background-color: #808080;
        /* Color de fondo del encabezado */
        color: white;
        /* Color del texto en el encabezado */
    }

    /* Opcional: Ajustar ancho de columnas */
    .table th {
        text-align: center;
        /* Centrar el texto en las celdas */
        vertical-align: middle;
        /* Centrar verticalmente */
    }
    .dt-button.buttons-excel {
    background: #808080 !important;
    border: 1px solid #808080 !important;
    color: #fff !important;
    border-radius: 4px !important;
    padding: 6px 12px !important;
}

.dt-button.buttons-excel:hover {
    background: #3d3d3d !important;
    border-color: #3d3d3d !important;
    color: #fff !important;
}
</style>
<?php
include('src/seguridad.php'); 
$location = 'reporting';
$locData = true;
?>
<?php 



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
    <!-- ToasTr --><!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <style>
        #contenedor {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            /* Fondo semitransparente */
            display: grid;
            place-items: center;
            /* Centra todos los elementos en el contenedor */
            color: #FFF;
            z-index: 9999;
            /* Asegura que quede encima de otros elementos */
            text-align: center;
        }

        /* Estilo de texto "Cargando..." */
        .cargando {
            margin-top: 4%;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        /* Estilo para la rueda de carga */
        .rueda {
            margin-top: 15%;
            border: 10px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-left-color: transparent;
            width: 80px;
            height: 80px;
            animation: giro 1s linear infinite;
        }

        @keyframes giro {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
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
                    <li>Usted está en: </li>
                    <li><a href="../admin/" class="glyphicons address_book"><i></i> LUDUS LMS</a></li>
                    <li class="divider"><i class="fa fa-caret-right"></i></li>
                    <li><a href="../admin/rep_actu_datos_user.php">Reporte de actualizacion de datos</a></li>
                </ul>
                <!-- inner -->
                <div class="innerLR">
                    <!-- heading -->
                    <div class="innerB">
                        <h2 class="margin-none pull-left">Reporte de Actualización de Datos</h2>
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
                                <div class="col-md-12">
                                    <h5 style="text-align: justify; ">Aquí informacion sobre los usuarios que aceptaron la legitimidad y calidad de la información proporcionada.</h5></br>
                                </div>
                            </div>
                            <div id="contenedor" style="display:block;">
                                <div class="rueda"></div>
                                <div class="cargando">Cargando...</div>
                            </div>
                        </div>
                    </div>

                </div>
         
            <div class="box-body no-padding">
                <div class="row">
                    <div class="col-md-12">
                        <div style="height: auto;">
                            <div class="form-inline separator bottom small lang">
                                <p id="totalRegistro"></p>
                            </div>


                            <table id="TableDatos"
                                class="display table table-striped table-bordered table-condensed  table-vertical-center js-table-sortable"
                                style="width:100%; box-shadow: 2px 1px 4px rgba(0, 0, 0, 0.5) !important;">
                                <thead>
                                    <tr>
                                        <th>NOMBRES</th>
                                        <th>APELLIDOS</th>
                                        <th>IDENTIFICACION</th>
                                        <th>PAIS</th>
                                        <th>EMPRESA</th>
                                        <th>SEDE</th>
                                        <th>FECHA DE ACEPTACION</th>
                                        <th>OPCIONES</th>
                                    </tr>
                                </thead>
                                <tbody class="table-body" id="TableDatosBody">
                                    <!-- Los datos se cargarán aquí dinámicamente -->
                                </tbody>
                            </table>


                        </div>
                    </div>
                    <!-- /.col -->
                </div>
             </div>
                <!-- /.row -->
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

    <script src="js/rep_actu_datos_user.js?v=<?php echo md5(time()); ?>"></script>

</body>

</html>