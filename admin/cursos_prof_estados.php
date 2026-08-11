<?php

include('src/seguridad.php');
$location = 'education';
?>
<!DOCTYPE html>
<html
    class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"
    lang="en">
<!-- <![endif]-->

<head>
    <?php include('src/tittle.php'); ?>
    <?php include('src/header.php'); ?>

    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap4.min.js"></script>
</head>
<style>
td {
    text-align: center !important;

}

#TableCurso_filter label {
    text-align: center;
}

.sorting {
    text-align: center !important;
}

input[type="search"] {
    margin-bottom: 10px !important;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1), 0 2px 10px rgba(0, 0, 0, 0.1) !important;
    border-radius: 4px;
}

#TableCurso_wrapper {
    padding: 5px !important;
    box-shadow: 0 2px 2px rgba(0, 0, 0, 0.1), 0 2px 10px rgba(0, 0, 0, 0.1) !important;
    border-radius: 4px;
}
footer {
    position: fixed;
    bottom: 0;
    width: 100%;
    background-color: #343a40;
    color: white;
    text-align: center;
    padding: 15px;
}
body {
    display: grid;
    grid-template-rows: 1fr auto;
    min-height: 100vh;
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
                    <li class="lang" key="Estás aquí">Estás aquí: </li>
                    <li><a href="../admin/" class="glyphicons briefcase"><i></i> LUDUS LMS</a></li>
                    <li class="divider"><i class="fa fa-caret-right"></i></li>
                    <li><a href="../admin/cursos_estados.php" class="lang" key="Estados de los cursos">Estados de los
                            cursos</a></li>
                </ul>
                <!-- inner -->
                <div class="innerLR">

                    <!-- // END heading -->
                    <!-- contenido interno -->
                    <div class="widget widget-heading-simple widget-body-gray">
                        <div>
                            <div class="row">
                                <h2 class="margin-none pull-left lang" key="Estados de los cursos">Estados de los
                                    cursos:</h2>
                                <?php include('../admin/src/contenidoactividadesprof/encabezado.php')  ?>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                        <div class="innerB">
                        <div class="clearfix"></div>
                    </div>
                              <!-- contenido interno -->
                    <div class="widget widget-heading-simple widget-body-gray">
                        <div class="widget-body">
                            <div class="row">
                                <div class="col-md-9">
                                    <h5 style="text-align: justify; ">Aqui se reflejan todas las programaciones de los cursos.</h5>
                                </div>
                                <div class="col-md-1">
                                </div>
                                <button style="border-radius: 10px;" class="btn btn-secondary pull-right" type="button"
                                    id="btn_atras" onClick="history.go(-1);">
                                    <i class="fa fa-undo-alt"></i> <i class="fa fa-reply"></i> Regresar
                                </button>
                            </div>
                        </div>
                    </div>
                        <div class="widget widget-heading-simple widget-body-white">
                            <!-- Widget heading -->
                            <div class="widget-head">
                                <h4 class="heading glyphicons list lang" key="Administrar ítems de lista"><i></i>
                                    Administrar ítems de lista</h4>
                            </div>
                            <!-- // Widget heading END -->
                            <div class="widget-body">
                                <!-- Total elements-->
                                <div class="form-inline separator bottom small lang">
                                    <p id="totalRegistro"></p>
                                </div>
                                <!-- // Total elements END -->
                                <!-- Table elements-->

                                <table id="TableCurso"
                                    class="display table table-striped table-bordered table-condensed table-primary table-vertical-center js-table-sortable"
                                    style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>SESIÓN</th>
                                            <th>NOMBRE DEL CURSO</th>
                                            <th>FECHA CREACIÓN</th>
                                            <th>TIPO</th>
                                            <th>ESTADO</th>
                                            <th>ENTRAR</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Los datos se cargarán aquí dinámicamente -->
                                    </tbody>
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
            <?php //include('src/footer.php'); ?>
        </div>
        <!-- // Main Container Fluid END -->
        <?php include('src/global.php'); ?>
        <script src="js/cursos_prof_estados.js"></script>
</body>

</html>