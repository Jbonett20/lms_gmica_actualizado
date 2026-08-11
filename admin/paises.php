<?php 
   include('src/seguridad.php');
   $location = 'distribucion';
?>
<!-- vista países -->
<!DOCTYPE html>
<html class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"><!-- <![endif]-->
    <head>
        <!--css personalizado-->
        <link rel="stylesheet" href="css/cardPais.css"/>
        <?php include('src/tittle.php'); ?>
        <?php include('src/header.php'); ?>
    </head>
    <body class="document-body ">
        <div class="container-fluid menu-hidden sidebar-hidden-phone fluid menu-left">
            <div id="wrapper">
                  <?php include('src/menu.php'); ?> 
                <div id="content">
                  <?php include('src/top_nav_bar.php'); ?>
                    <ul class="breadcrumb">
                        <li>Estás aquí: </li>
                        <li><a href="../admin/" class="glyphicons globe"><i></i> LUDUS LMS</a></li>
                        <li class="divider"><i class="fa fa-caret-right"></i></li>
                        <li><a href="../admin/ciudades.php">Configuración de Países</a></li>
                    </ul>
                    <div class="innerLR">
                        <div class="innerB">
                            <h2 class="margin-none pull-left">Configuración de Países </h2>
                            <div class="clearfix"></div>
                        </div>
                        <div class="widget widget-heading-simple widget-body-gray">
                            <div class="widget-body">
                                <div class="row">
                                    <div class="col-md-9">
                                        <h5 style="text-align: justify; ">A continuación encontrará las opciones necesarias para administrar los países, departamentos y ciudades; tenga en cuenta que una vez creado un elemento, este no podrá ser eliminado. Únicamente podrá inactivarse para que no aparezca en el sistema.</h5>
                                    </div>
                                    <div class="col-md-1"></div>
                                    <div class="col-md-2">
                                        <?php if($_SESSION['max_rol']>=5){ ?>
                                            <h5><a href="#" id="btnAgregarPais" class="glyphicons no-js circle_plus" ><i></i>Agregar País</a><h5><?php } ?>
                                    </div>	
                                </div>     
                            </div><!--end widget-body-->
                        </div><!--end widget widget-heading-simple widget-body-gray-->
                        <div class="widget widget-heading-simple widget-body-white">
                            <div class="widget-head">
                                <!-- <h4 class="heading glyphicons list"><i></i> Administrar ítems de lista</h4> -->
                            </div>
                            <div class="widget-body">
                                   <div class="form-inline separator bottom small">
                                        <!-- Total de registros: <?php echo($cantidad_datos); ?> -->
                                        <!-- Total de registros: 50 -->
                                    </div>
                                    <div class="container">
                                        <div class="container-fluid my-4">
                                            <div class="container">
                                                <div class="row" id="card">
                                                <!--inicio cuerpo-->
                                                 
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
            <?php include_once("app/components/pais/modales/modalDeptCiudad.php") ?>
            <?php include_once("app/components/pais/modales/modalCiudad.php") ?>
            <?php include_once("app/components/pais/modales/modalDepar.php") ?>
            <?php include_once("app/components/pais/modales/modalDetalles.php") ?>
            <?php include_once("app/components/pais/modales/modalPais.php") ?>
            <?php include('src/footer.php'); ?>
        </div>
        <?php include('src/global.php'); ?>
        <script type="module" src="./app/components/pais/pais.js"></script>
        <script type="module" src="./app/components/departamento/departamento.js"></script>
    </body>
</html>
	