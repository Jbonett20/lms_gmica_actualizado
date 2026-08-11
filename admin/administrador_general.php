<?php

include('src/seguridad.php');
$location = 'education';
include('controllers/administrador_general.php');
include('controllers/rep_general.php');
include('controllers/estructuras.php');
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
    <link rel="" href="https://cdn.datatables.net/fixedheader/3.1.6/css/fixedHeader.dataTables.min.css">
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
     #TableCurso{
        background-color: #808080 !important;
     }
     #TableCurso thead th {
                                                                    padding: 12px;
                                                                    border: 1px solid #ddd;
                                                                    text-align: center;
                                                                    position: sticky;
                                                                    /* Cabecera fija */
                                                                    top: 0;
                                                                    z-index: 2;
                                                                    background-color: #808080;
                                                                    /* Fondo persistente para sticky */
                                                                }
     #TableCurso th{
       
        color: #ffffff;
     }
   #searchinput{
    text-align: center;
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
        min-height: 100vh;
    }
    #searchinput{
        border-radius: 5px;
        font-size: small;
        color: #808080;
       
    }
    /* Ajustar el tamaño de los campos de búsqueda en función del tamaño de la pantalla */
        @media (max-width: 768px) {
            #TableCurso thead input {
                width: 100%; /* Los input ocupan todo el ancho en pantallas pequeñas */
            }
        }

        @media (min-width: 769px) {
            #TableCurso thead input {
                width: 100%; /* Los input ocupan el 80% del ancho en pantallas grandes */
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
            <!-- Contenido General -->
            <div id="content">
                <?php include('src/top_nav_bar.php'); ?>
                <ul class="breadcrumb">
                    <li class="lang" key="Estás aquí">Estás aquí: </li>
                    <li><a href="../admin/" class="glyphicons briefcase"><i></i> LUDUS LMS</a></li>
                    <li class="divider"><i class="fa fa-caret-right"></i></li>
                    <li><a href="../admin/administrador_general.php" class="lang">Información general
                            de los cursos</a></li>
                </ul>
                <!-- inner -->
                <div class="innerLR">


                    <!-- contenido interno -->
                    <div class="widget widget-heading-simple widget-body-gray">
                        <div class="widget-body">
                            <div class="row">
                                <div class="col-md-9">
                                    <h5 style="text-align: justify; ">Aqui se refleja la información general
                                        de los cursos, filtrados por la trayectoria y el nivel</h5>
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
                    <div class="widget widget-heading-simple widget-body-gray">
                        <div class="widget-body">
                            <div class="row">
                                <div class="col-md-9">
                                    <form action="" method="post">
                                        <div class="col-md-5">
                                            <!-- Group -->
                                            <div >
                                                <label class="col-md-1 control-label lang" for="cargos" style="padding-top:3px;margin-right:60px;"
                                                    key="Trayectorias">Trayectorias:</label>
                                                <div class="col-md-8 input-group date">
                                                    <select style="width: 100%;" id="cargos" name="cargos">
                                                        <?php foreach ($charge_active as $key => $Data_ActiveCharge) {
                                                        ?>
                                                            <option value="<?php echo $Data_ActiveCharge['charge_id']; ?>"
                                                                selected="selected" ><?php echo $Data_ActiveCharge['charge']; ?></option>
                                                                  <?php } ?>
                                                    </select>
                                                  
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div>
                                                <label class="col-md-1 control-label lang" for="level" style="padding-top:3px;margin-right:10px;">Nivel:</label>
                                                <div class="col-md-8 input-group date">
                                                <select style="width: 100%;" id="level" name="level">
                                                <?php foreach ($listadosNiveles as $key => $Data_listados) { ?>
                                                    <option value="<?php echo($Data_listados['level_id']); ?>" <?php if(isset($registroConfiguracion['level_id']) &&$registroConfiguracion['level_id']==$Data_listados['level_id']){ ?>selected="selected"<?php } ?>><?php echo($Data_listados['level']); ?></option>
                                                <?php } ?>
                                                </select>
                                                 </div>
                                            </div>
                                        </div>
                                        </div>
                                        <button type="submit"  style="background-color: #808080; color:#fff;border-radius: 8px;" class="btn" id="Consultar" key="Consultar" ><i
                                                class="fa fa-check-circle"></i> Consultar</button>
                                    </div>
                                    </form>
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
                                class="display table table-striped table-bordered table-condensed  table-vertical-center js-table-sortable"
                                style="width:100%">
                                <thead>
                                    <tr>
                                        <th>NOMBRE DEL CURSO</th>
                                        <th>TIPO</th>
                                        <th>PROGRAMACIÓN</th>
                                        <th>ACTIVIDADES</th>
                                        <th>ASIGNACIÓN</th>
                                        <th>BOTÓN ROJO</th>
                                        <th>CALIFICADO</th>
                                        <th>CERRADO</th>
                                        <th>VIDEO CARGADO</th>
                                        <th>CERTIFICADO</th>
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
        <?php //include('src/footer.php'); 
        ?>
    </div>
    <!-- // Main Container Fluid END -->
    <?php include('src/global.php'); ?>
    <script src="https://cdn.datatables.net/fixedheader/3.1.6/js/dataTables.fixedHeader.min.js"></script> 
    <script src="js/administrador_general.js"></script>
</body>

</html>