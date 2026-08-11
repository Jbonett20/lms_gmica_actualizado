<?php include('src/seguridad.php'); ?>
<?php include('controllers/asignaciones.php');
$location = 'tutor';
$CalendarData = true;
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


  <?php $rol_id = '';
	foreach ($_SESSION['id_rol'] as $key => $value) {

		if ($value['rol_id'] == 1 or $value['rol_id'] == 2) {
			# code...
			$rol_id = 'admin';
		}
	} ?>
  <div id="rol_id" data-value="<?php print_r($rol_id); ?>"></div>


  <!-- Main Container Fluid -->
  <div class="container-fluid menu-hidden sidebar-hidden-phone fluid menu-left">
    <!-- Sidebar menu & content wrapper -->
    <div id="wrapper">
      <?php include('src/menu.php'); ?>
      <!-- Contenido proyectos -->
      <div id="content">
        <?php include('src/top_nav_bar.php'); ?>
        <!-- <ul class="breadcrumb">
          <li class="lang" key="li_usted">Usted está en: </li>
          <li><a href="../admin/" class="glyphicons train"><i></i> LUDUS LMS</a></li>
          <li class="divider"><i class="fa fa-caret-right"></i></li>
          <li><a href="../admin/foros_tutor.php" class="lang" key="page_foro">Foro - Gmica</a></li>
        </ul> -->
        <!-- inner -->
        <div class="innerLR" style="margin-top: 1rem;">
          <!-- heading -->
          <div class="innerB">
             <h2 class="margin-none pull-left lang" >Foro Gmica</h2>
             <h2></h2>
             <button style="border-radius: 10px;"  class="btn btn-info pull-right" type="button" id="btn_atras" onClick="history.go(-1);">
							<i class="fa fa-undo-alt"></i> <i class="fa fa-reply"></i> Regresar
						</button>
            <div class="clearfix"></div>
          </div>
          <!-- // END heading -->

          <!-- contenido interno -->
          <div class="innerAll spacing-x2">
            <!-- row -->
            <div class="row">
              <div class="col-md-9 col-sm-8">
                <div class="widget" id="listado_post">
                  <!-- Post List -->


                </div>
              </div>
              <div class="col-md-3 col-sm-4">
                <div class="widget ">
                  <div class="innerAll half border-bottom bg-gray">
                    <div class="input-group">
                      <input type="text" class="form-control" placeholder="Search posts ...">
                      <span class="input-group-btn">
                        <button class="btn btn-primary" type="button"><i class="fa fa-search"></i></button>
                      </span>
                    </div>
                  </div>
                </div>
                <?php if ($rol_id == 'admin') { ?>
                <div class="widget">
                  <!-- Heading -->
                  <div class="innerAll half">
                    <a id="btn_crear" href="#modal_crear" data-toggle="modal" class="btn btn-xs btn-primary lang"
                      key="Nuevo Foro"><i class="fa fa-plus fa-fw"></i> Nuevo Foro </a>
                  </div>
                </div>
                <?php }  ?>
              </div>
            </div>
          </div>

          <!--FIN contenido interno -->



   <!-- Modal -->
                    <div class="modal fade" id="modal_crear" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content" style="top: 30px">
                                <div class="modal-header">
                                    <h5 class="modal-title lang" id="exampleModalLongTitle" key="Crear Nuevo Foro">Crear
                                        Nuevo Foro</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="frm_hilo">
                                    <div class="modal-body">
                                        <div class="row">
                                            <label class="col-md-4 lang" key="Titulo del foro">Titulo del foro:</label>
                                            <div class="col-md-7">
                                                <div class="form-group has-feedback">
                                                    <input type="text" id="titulo" name="titulo" pattern=".{0}|.{3,}"
                                                        class="form-control" placeholder="Escriba un Titulo" required=""
                                                        title="5 caracteres mínimo" autocomplete="off">
                                                </div>
                                            </div>
                                            <label class="col-md-4 lang" key="Titulo del foro">Descripcion del
                                                foro:</label>
                                            <div class="col-md-7">
                                                <div class="form-group has-feedback">
                                                    <input type="text" id="descripcion" name="descripcion"
                                                        pattern=".{0}|.{3,}" class="form-control"
                                                        placeholder="Escriba una descripcion del foro" required=""
                                                        title=" 30 caracteres mínimo" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-md-1"></div>
                                        </div>

                                        <div class="row">
                                            <label class="col-md-4 lang" key="Perfil">Perfil</label>
                                            <div class="col-md-7">
                                                <div class="form-group has-feedback">
                                                    <select id="perfil" class="selec" name="perfil" style="width: 100%"
                                                        multiple>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-1"></div>
                                        </div>

                                        <div class="row">
                                            <label class="col-md-4 lang" key="Trayectoria">Trayectoria</label>
                                            <div class="col-md-7">
                                                <div class="form-group has-feedback">
                                                    <select id="trayectoria" class="selec" name="trayectoria"
                                                        style="width: 100%" multiple>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-1"></div>
                                        </div>
                                        <div class="row">
                                            <label class="col-md-4 lang" key="País">País</label>
                                            <div class="col-md-7">
                                                <div class="form-group has-feedback">
                                                    <select id="pais" name="pais" class="form-select" style="width: 100%">
                                                        <option value="0">Seleccione un país</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-1"></div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger lang" key="Close" data-dismiss="modal">Cerrar</button>
                                        <button type="submit" class="btn btn-success savea lang" key="Crear">Crear</button>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>



    <!-- Modal_editar -->
                    <div class="modal fade" id="modal_editar" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content" style="top: 30px">
                                <div class="modal-header">
                                    <h5 class="modal-title lang" id="exampleModalLongTitle" key="Crear Nuevo Foro">
                                        Editar Foro</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="frm_edit_hilo">
                                    <div class="modal-body">
                                        <div class="row">
                                            <label class="col-md-4 lang" key="Titulo del foro">Titulo del foro:</label>
                                            <div class="col-md-7">
                                                <div class="form-group has-feedback">
                                                    <input type="text" id="tituloedit" name="tituloedit"
                                                        pattern=".{0}|.{3,}" class="form-control"
                                                        placeholder="Escriba un Titulo" required=""
                                                        title="5 caracteres mínimo" autocomplete="off">
                                                    <input type="text" name="foro_id" id="foro_id"
                                                        style="display: none">
                                                </div>
                                            </div>
                                            <div class="col-md-1"></div>
                                        </div>

                                        <!-- Agregar campo de descripción -->
                                        <div class="row">
                                            <label class="col-md-4 lang" key="Descripcion">Descripción:</label>
                                            <div class="col-md-7">
                                                <div class="form-group has-feedback">
                                                    <input type="text" id="descripcionedit" name="descripcionedit"
                                                        class="form-control" placeholder="Escriba una descripción"
                                                        required="" title="Descripción del foro">
                                                </div>
                                            </div>
                                            <div class="col-md-1"></div>
                                        </div>

                                        <div class="row">
                                            <label class="col-md-4 lang" key="Perfil">Perfil</label>
                                            <div class="col-md-7">
                                                <div class="form-group has-feedback">
                                                    <select id="perfiledit" class="selec" name="perfiledit"
                                                        style="width: 100%" multiple>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-1"></div>
                                        </div>

                                        <div class="row">
                                            <label class="col-md-4 lang" key="Trayectoria">Trayectoria</label>
                                            <div class="col-md-7">
                                                <div class="form-group has-feedback">
                                                    <select id="trayectoriaedit" class="selec" name="trayectoriaedit"
                                                        style="width: 100%" multiple>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-1"></div>
                                        </div>
                                        <!-- Campo País (insertado después del campo Trayectoria) -->
                                        <div class="row">
                                            <label class="col-md-4 lang" key="País">País</label>
                                            <div class="col-md-7">
                                                <div class="form-group has-feedback">
                                                    <select id="paisedit" class="selec" name="paisedit" style="width: 100%">
                                                        <option value="">Seleccione un país</option>
                                                        <!-- Las opciones se cargarán dinámicamente -->
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-1"></div>
                                        </div>


                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger lang" key="Cerrar"
                                            data-dismiss="modal">Cerrar</button>
                                        <button type="submit" class="btn btn-success save lang"
                                            key="Editar">Editar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
  <!-- // Main Container Fluid END -->
  <?php include('src/global.php'); ?>
  <!-- Agrega la CDN de Toastr -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastr@2.1.4/dist/toastr.min.css" integrity="sha384-Rkb1hQN5V8dFNEyl5DZ8fACtJ9zK+ZTRw+VmR4LbL2egDWC5Y/kBe5FZUdR2/PwF" crossorigin="anonymous">
<!-- Agrega la CDN de Toastr -->
<script src="https://cdn.jsdelivr.net/npm/toastr@2.1.4"></script>
  <script src="js/foros.js" type="module"></script>
</body>

</html>