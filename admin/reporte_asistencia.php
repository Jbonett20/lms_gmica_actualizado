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
</style>
<?php
include('src/seguridad.php'); ?>
<?php include('controllers/reporte_asistencia.php');
$location = 'reporting';
$locData = true;
$Asist = true;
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
                    <li><a href="../admin/reporte_asistencia.php">Reporte de Asistencia</a></li>
                </ul>
                <!-- inner -->
                <div class="innerLR">
                    <!-- heading -->
                    <div class="innerB">
                        <h2 class="margin-none pull-left">Reporte de Asistencia</h2>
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
                                    <h5 style="text-align: justify; ">Aquí encuentra las opciones para filtrar de forma estructurada la información de asistencias.</h5></br>
                                </div>
                            </div>
                            <div id="contenedor" style="display:none;">
                                <div class="rueda"></div>
                                <div class="cargando">Cargando...</div>
                            </div>
                            <div class="separator bottom"></div>

                            <div class="row">
                               <form id="form-reporte" method="post" action="reporte_asistencia.php" onsubmit="return validate()">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <!-- Group -->
                                            <div class="form-group">
                                                <label class="col-md-2 control-label" for="pais_id" style="padding-top:8px;">Pais:</label>
                                                <div class="col-md-10 input-group">
                                                    <select style="width: 100%;" id="pais_id" name="pais_id">
                                                        <option value="">Seleccione un país</option>
                                                        <option value="todos">Todos los paises</option>
                                                        <?php foreach ($paises as $key => $val) { ?>
                                                            <option value="<?php echo $val['region_id']; ?>"><?php echo $val['region'] ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- // Group END -->
                                        </div>
                                        <div class="col-md-3">
                                            <!-- Group -->
                                            <div class="form-group">
                                                <label class="col-md-3 control-label" for="course_id" style="padding-top:8px;">Curso:</label>
                                                <div class="col-md-8 input-group">
                                                    <select style="width: 100%;" id="course_id" name="course_id" disabled>
                                                        <option value="">Todos los cursos</option>

                                                    </select>
                                                </div>
                                            </div>
                                            <!-- // Group END -->
                                        </div>
                                        <div class="col-md-3">
                                            <!-- Group -->
                                            <div class="form-group">
                                                <label class="col-md-2 control-label" for="datatime_curso" style="padding-top:8px;">Años</label>
                                                <div class="col-md-10 input-group">
                                                    <select style="width: 100%;" id="datatime_curso" name="datatime_curso" disabled>
                                                        <option value="">Seleccione el año</option>

                                                    </select>
                                                </div>
                                            </div>
                                            <!-- // Group END -->
                                        </div>

                                    </div><br>
                                    <div class="row d-flex">
                                        <div class="justify-content-end align-items-center text-end">
                                            <div class="col-md-7">
                                                <div class="col-md-6">
                                                    <!-- Group -->
                                                    <div class="form-group">
                                                        <label class="col-md-4 control-label" for="mes_inicio" style="padding-top:8px;">Mes inicial</label>
                                                        <div class="col-md-7 input-group">
                                                            <select style="width: 100%;" id="mes_inicio" name="mes_inicio" disabled>
                                                                <option value="">Seleccione mes inicio</option>
                                                                <option value="1">ENERO</option>
                                                                <option value="2">FEBRERO</option>
                                                                <option value="3">MARZO</option>
                                                                <option value="4">ABRIL</option>
                                                                <option value="5">MAYO</option>
                                                                <option value="6">JUNIO</option>
                                                                <option value="7">JULIO</option>
                                                                <option value="8">AGOSTO</option>
                                                                <option value="9">SEPTIEMBRE</option>
                                                                <option value="10">OCTUBRE</option>
                                                                <option value="11">NOVIEMBRE</option>
                                                                <option value="12">DICIEMBRE</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <!-- // Group END -->
                                                </div>
                                                <div class="col-md-6">
                                                    <!-- Group -->
                                                    <div class="form-group">
                                                        <label class="col-md-3 control-label" for="mes_final" style="padding-top:8px;">Mes final</label>
                                                        <div class="col-md-7 input-group">
                                                            <select style="width: 100%;" id="mes_final" name="mes_final" disabled>
                                                                <option value="">Seleccione el mes final</option>
                                                                <option value="1">ENERO</option>
                                                                <option value="2">FEBRERO</option>
                                                                <option value="3">MARZO</option>
                                                                <option value="4">ABRIL</option>
                                                                <option value="5">MAYO</option>
                                                                <option value="6">JUNIO</option>
                                                                <option value="7">JULIO</option>
                                                                <option value="8">AGOSTO</option>
                                                                <option value="9">SEPTIEMBRE</option>
                                                                <option value="10">OCTUBRE</option>
                                                                <option value="11">NOVIEMBRE</option>
                                                                <option value="12">DICIEMBRE</option>

                                                            </select>
                                                        </div>
                                                    </div>
                                                    <!-- // Group END -->
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" class="btn btn-success" style="border-radius: 3px; box-shadow: 2px 1px 4px rgba(0, 0, 0, 0.5) !important;" name="opcn" id="btnBuscar" value="getAsistencia">
                                                    <i class="fa fa-search"></i> Consultar
                                                </button>
                                            </div>
                                            <div class="col-md-1">
                                                <button type="submit" class="btn btn-primary" style="border-radius: 3px; box-shadow: 2px 1px 4px rgba(0, 0, 0, 0.5) !important; background-color:#808080 !important;" name="opcn" value="descargar">
                                                    <i class="fa fa-download"></i> Descargar
                                                </button>

                                            </div>
                                            <div class="col-md-2">
                                                <form id="form-reporte" method="post" action="reporte_asistencia.php">


                                                    <?php if (isset($_SESSION['max_rol']) && $_SESSION['max_rol'] >=1) {  ?>
                                                        <div class="col-md-1">
                                                            <!-- Group -->
                                                            <div class="form-group">
                                                                <div>
                                                                    <a href="reporte_curso.php" class="btn btn-primary btn-sm" style="border-radius: 2px; box-shadow: 2px 1px 4px rgba(0, 0, 0, 0.5) !important;height:34px;font-size:15px;">
                                                                        <i class="fa fa-file-excel-o"></i> Reporte de usuarios por curso
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <!-- // Group END -->
                                                        </div>
                                                    <?php } ?>

                                            </div>

                                </form>
                            </div>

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


                            <table id="TableCurso"
                                class="display table table-striped table-bordered table-condensed  table-vertical-center js-table-sortable"
                                style="width:100%; box-shadow: 2px 1px 4px rgba(0, 0, 0, 0.5) !important;">
                                <thead>
                                    <tr>
                                        <th>SESIÓN</th>
                                        <th>CURSO</th>
                                        <th>UBICACIÓN ALUMNO</th>
                                        <th>ALUMNO</th>
                                        <th>PUNTAJE</th>
                                        <th>INVITACIÓN</th>
                                        <th>DIAGNÓSTICO</th>
                                        <th>EVALUACIÓN</th>
                                        <th> OBSERVACIÓN</th>
                                    </tr>
                                </thead>
                                <tbody class="table-body" id="TableCursoBody">
                                    <!-- Los datos se cargarán aquí dinámicamente -->
                                </tbody>
                            </table>


                        </div>
                    </div>
                    <!-- /.col -->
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

    <script src="js/reporte_asistencia.js?v=<?php echo md5(time()); ?>"></script>

</body>

</html>