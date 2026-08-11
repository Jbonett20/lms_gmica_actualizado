<?php

include('src/seguridad.php');
$location = 'education';
include('controllers/administrador_general.php');
include('controllers/datos_usuarios.php');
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
    <link rel="stylesheet" href="css/lista_estudiantes.css">
</head>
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
                    <li><a href="../admin/listado_estudiantes.php" class="lang">Listas de estudiantes</a></li>
                </ul>
                <!-- inner -->
                <div class="innerLR">


                    <!-- contenido interno -->
                    <div class="widget widget-heading-simple widget-body-gray">
                        <div class="widget-body">
                            <div class="row">
                                <div class="col-md-9">
                                    <h5 style="text-align: justify; ">Aqui puede crear y personalizar listas por la trayectoria y el nivel del estudiante</h5>
                                </div>
                                <div class="col-md-1">
                                </div>
                                <button style="background-color: #808080; color:#fff;border-radius: 8px;" class="btn btn-secondary pull-right" type="button"
                                    id="btn_atras" onClick="history.go(-1);">
                                    <i class="fa fa-undo-alt"></i> <i class="fa fa-reply"></i> Regresar
                                </button>
                            </div>
                            <div class="row">
                                <h4 class="margin-none pull-left" style="background-color: #fff;border-radius:5px;padding:8px;">
                                    <a href="#Modalprogress_bar" data-toggle="modal"
                                        style="color: black;" id="agregar">
                                        <!-- Contenedor de la nube con la flecha hacia la derecha dentro -->
                                        <span
                                            style="position: relative; display: inline-block; font-size: 30px;">
                                            <!-- Nube -->
                                            <i class="fa fa-upload"
                                                style="font-size: 24px; color: black;"></i>

                                        </span>
                                        Crear lista de estudiantes
                                    </a>
                                </h4>
                            </div>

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
                            class="display table table-striped table-bordered table-condensed  table-vertical-center js-table-sortable"
                            style="width:100%">
                            <thead>
                                <tr>
                                    <th style="width: 30%;">LISTA</th>
                                    <th style="width: 20%;">FECHA CREACION</th>
                                    <th>ESTADO</th>
                                    <th>OPCIONES</th>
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
    <!-- Inicio Modal carga de archivos con progressBar  -->
    <form id="form_lista">
        <div class="modal fade" id="Modalprogress_bar" role="dialog"
            aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog" style="width: 50%">
                <div class="modal-content" style="margin-top: 53px;">
                    <div class="modal-header">
                        <button type="button" class="close"
                            data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title">Crear lista de estudiantes</h4>
                    </div>
                    <div class="modal-body">
                        <div class="widget widget-heading-simple widget-body-gray">
                            <div class="widget-body">
                                <!-- Row Nombre -->
                                <div class="row">
                                    <label class="col-md-3 control-label" for="name">Nombre:</label>
                                    <div class="col-md-9">
                                        <input type="text" id="name" name="name" class="form-control" />
                                    </div>
                                </div>
                                <br>

                                <!-- Row Trayectoria -->
                                <div class="row">
                                    <label class="col-md-3 control-label lang" for="cargos" style="padding-top:3px;">Trayectorias:</label>
                                    <div class="col-md-9">
                                        <select style="width: 100%;" id="cargos" name="cargos" class="form-control">
                                        <option value="" selected="selected">Seleccione una trayectoria</option>;
                                            <?php foreach ($charge_active as $key => $Data_ActiveCharge) { ?>
                                                <option value="<?php echo $Data_ActiveCharge['charge_id']; ?>"
                                                    ><?php echo $Data_ActiveCharge['charge']; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <br>
                                
                                <!-- Row Estudiantes -->
                                <div class="row">
                                    <label class="col-md-3 control-label" for="sel_estudiantes">Estudiantes:</label>
                                    <div class="col-md-9">
                                        <select id="sel_estudiantes" name="sel_estudiantes[]" class="form-control" multiple>
                                        </select>
                                    </div>
                                </div>
                                <br>

                                <!-- Row Nivel -->
                                <div class="row">
                                    <label class="col-md-3 control-label lang" for="level" style="padding-top:3px;">Nivel:</label>
                                    <div class="col-md-9">
                                        <select style="width: 100%;" id="level" name="level" class="form-control">
                                            <?php foreach ($listadosNiveles as $key => $Data_listados) { ?>
                                                <option value="<?php echo ($Data_listados['level_id']); ?>"
                                                    <?php if (isset($registroConfiguracion['level_id']) && $registroConfiguracion['level_id'] == $Data_listados['level_id']) { ?>
                                                    selected="selected" <?php } ?>>
                                                    <?php echo ($Data_listados['level']); ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <br>

                                <!-- Row Estado -->
                                <div class="row">
                                    <label class="col-md-3 control-label" for="status_id" style="padding-top:3px;">Estado:</label>
                                    <div class="col-md-9">
                                        <select name="status_id" id="status_id" class="form-control">
                                            <option value="1">Activa</option>
                                            <option value="2">Inactiva</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="clearfix"><br></div>
                        <div class="modal-footer">
                            <div class="progress progress-mini" style="margin-bottom: 5px;">
                                <div class="progress-bar progress-bar-primary" id="progressBar" style="width: 0%;"></div>
                            </div>
                            <div class="row">
                                <div class="col-md-10" style="text-align: left">
                                    <label id="status" class="control-label"></label>
                                </div>
                                <div class="col-md-2">
                                    <button id="crearLista" type="button" style="background-color: #bd272c; color:#fff;border-radius: 8px;" class="btn">
                                        Guardar <i class="fa fa-cloud-upload"></i>
                                    </button>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <!-- Fin Modal carga de archivos con progressBar  -->
    <!-- Modal de edición -->
    <div class="modal fade" id="ModalEditLista" role="dialog" aria-labelledby="ModalEditLabel" aria-hidden="true">
        <div class="modal-dialog" style="width: 50%">
            <div class="modal-content" style="margin-top: 53px;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Editar Lista de Estudiantes</h4>
                </div>
                <div class="modal-body">
                    <form id="form_lista_edit">
                        <!-- Nombre -->
                        <input type="hidden" name="lista_id" id="lista_id">
                        <div class="row">
                            <label class="col-md-3 control-label" for="name_edit">Nombre:</label>
                            <div class="col-md-9">
                                <input type="text" id="name_edit" name="name_edit" class="form-control" />
                            </div>
                        </div>
                        <br>

                        <!-- Trayectorias -->
                        <div class="row">
                            <label class="col-md-3 control-label" for="cargos_edit">Trayectorias:</label>
                            <div class="col-md-9">
                                <select id="cargos_edit" name="cargos" class="form-control">
                                 
                                </select>
                            </div>
                        </div>
                        <br>
                        <!-- Estudiantes -->
                        <div class="row">
                            <label class="col-md-3 control-label" for="sel_estudiantes_edit">Estudiantes:</label>
                            <div class="col-md-9">
                                <select id="sel_estudiantes_edit" name="estudiantes[]" class="form-control" multiple>
                                  
                                </select>
                            </div>
                        </div>
                        <br>

                        <!-- Niveles -->
                        <div class="row">
                            <label class="col-md-3 control-label" for="level_edit">Nivel:</label>
                            <div class="col-md-9">
                                <select id="level_edit" name="level" class="form-control">
                                    <!-- Opciones de niveles se llenarán dinámicamente -->
                                </select>
                            </div>
                        </div>
                        <br>

                        <!-- Estado -->
                        <div class="row">
                            <label class="col-md-3 control-label" for="status_id_edit">Estado:</label>
                            <div class="col-md-9">
                                <select id="status_id_edit" name="status_id_edit" class="form-control">
                                    <option value="1">Activa</option>
                                    <option value="2">Inactiva</option>
                                </select>
                            </div>
                        </div>
                        <br>

                        <!-- Botón de Guardar -->
                        <div class="modal-footer">
                            <button id="guardarLista_edit" type="button" class="btn btn-primary" style="background-color: #bd272c; color:#fff;border-radius: 8px;">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para mostrar los usuarios -->
    <div class="modal fade" id="usuariosModal" aria-labelledby="usuariosModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg"> <!-- Modal más grande -->
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" id="usuariosModalLabel">Lista de usuarios</h4>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <!-- Tabla de usuarios -->
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Identificación</th>
                                    <th>Email</th>
                                    <th>Teléfono</th>
                                    <th>Sede</th>
                                    <th>Empresa</th>
                                </tr>
                            </thead>
                            <tbody class="table-body">
                                <!-- Aquí se llenarán los usuarios dinámicamente -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include('src/global.php'); ?>
    <script src="js/listado_estudiantes.js" type="module"></script>

</body>

</html>