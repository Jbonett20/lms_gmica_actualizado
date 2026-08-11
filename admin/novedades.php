<?php include('src/seguridad.php'); ?>
<?php 
$source = "vid";
include('controllers/novedades.php');
$location = 'tutor';
$qtip = 'qtip';
$locData = true;
$qTip_UI = 'true';
?>
<!DOCTYPE html>
<!--[if lt IE 7]> <html class="ie lt-ie9 lt-ie8 lt-ie7 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 7]>    <html class="ie lt-ie9 lt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 8]>    <html class="ie lt-ie9 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if gt IE 8]> <html class="animations ie gt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if !IE]><!--><html class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"><!-- <![endif]-->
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
			<!-- Contenido proyectos -->
			<div id="content">
				<?php include('src/top_nav_bar.php'); ?>
				<ul class="breadcrumb">
					<li>Usted está en: </li>
					<li><a href="../admin/" class="glyphicons cars"><i></i> LUDUS LMS</a></li>
					<li class="divider"><i class="fa fa-caret-right"></i></li>
					<li><a href="../admin/novedades.php">Novedades</a></li>
				</ul>
				<!-- inner -->
				<div class="innerLR">
					<!-- heading -->
					<div class="innerB">
						<h2 class="margin-none pull-left">Novedades:</h2>
						<div class="btn-group pull-right">
							<h5>
								<?php if(isset($_GET['id'])){ ?>
									<a href="novedades.php" class="glyphicons no-js unshare" ><i></i>Regresar</a>
								<?php }else{?>
									<?php if($_SESSION['max_rol']>=6){ ?>
										<a href="#ModalCrearNueva" data-toggle="modal" class="glyphicons no-js circle_plus" ><i></i>Agregar Novedad</a>
									<?php } ?>
								<?php } ?>
							<h5>
						</div>
						<div class="clearfix"></div>
					</div>
					<!-- // END heading -->
					<!-- contenido interno -->

			<?php if(!isset($_GET['id'])){ ?>
				<div class="widget border-none " id="Carrousel Noticia">
					<?php 
					$_ctrlVar = 0;
					foreach ($Noticias_datos as $key => $Data_Nots) { 
						$_ctrlVar++;
						?>
						<div class="item col-md-4">
							<div class="box-generic padding-none margin-none overflow-hidden" style="border: 2px solid gold;">
								<div class="innerAll inner-2x border-bottom">
									<h4><a href="novedades.php?id=<?php echo($Data_Nots['news_id']); ?>"><?php echo(substr($Data_Nots['news'],0,30)); ?>...</a></h4>
									<?php $var_descripcion_D = $Data_Nots['description'];
									$var_descripcion_D = str_replace('<br>', '', $var_descripcion_D);
									$var_descripcion_D = str_replace('<p>', '', $var_descripcion_D);
									$var_descripcion_D = str_replace('<span>', '', $var_descripcion_D);
									$var_descripcion_D = str_replace('</span>', '', $var_descripcion_D);
									$var_descripcion_D = str_replace('</p>', '', $var_descripcion_D);
									$var_descripcion_D = str_replace('<b>', '', $var_descripcion_D);
									$var_descripcion_D = str_replace('</b>', '', $var_descripcion_D);
									$var_descripcion_D = str_replace('<ul>', '', $var_descripcion_D);
									$var_descripcion_D = str_replace('</ul>', '', $var_descripcion_D);
									$var_descripcion_D = str_replace('<li>', '', $var_descripcion_D);
									$var_descripcion_D = str_replace('</li>', '', $var_descripcion_D);
									$var_descripcion_D = substr($var_descripcion_D,0,80);
									?>
									<p class="margin-none"><?php echo($var_descripcion_D); ?>...</p>
								</div>
								<div class="relativeWrap overflow-hidden" style="height:175px">
									<a href="novedades.php?id=<?php echo($Data_Nots['news_id']); ?>">
										<img src="../assets/gallery/source/<?php echo($Data_Nots['image']); ?>" alt="<?php echo($Data_Nots['news']); ?>" class="img-responsive padding-none border-none" />
									</a>
									<div class="fixed-bottom bg-inverse-faded">
										<div class="media margin-none innerAll">
											<div class="row">
												<div class="col-md-2">
													<img src="../assets/images/usuarios/<?php echo($Data_Nots['image_usr']); ?>" style="width:35px" alt="<?php echo($Data_Nots['first_name'].' '.$Data_Nots['last_name']); ?>" />
												</div>
												<div class="col-md-10">
													<div class="media-body text-white">
														por <strong><?php echo substr($Data_Nots['first_name'].' '.$Data_Nots['last_name'],0,23); ?></strong>
														<p class="text-small margin-none"><i class="fa fa-fw fa-clock-o"></i> <?php echo($Data_Nots['date_edition']); ?></p>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								
								<div class="row row-merge">
									<div class="col-md-6">
										<a href="novedades.php?id=<?php echo($Data_Nots['news_id']); ?>" class="innerAll text-center display-block text-muted"><i class="fa fa-fw icon-comment-fill-1"></i> <?php echo($Data_Nots['comments']); ?></a>
									</div>
									<?php 
									$titulo_otr = "";
									if(isset($Data_Nots['likes_data'])){
										foreach ($Data_Nots['likes_data'] as $iID => $otras) { 
											$titulo_otr .= "<i class='fa fa-group'></i> Usuario: <strong class='text-danger'>".$otras['first_name'].' '.$otras['last_name']."</strong> | Fecha: <strong class='text-danger'>".$otras['date_edition']."</strong><br>";
										}
									} 
									?>
									<div class="col-md-6">
										<a href="novedades.php?id=<?php echo($Data_Nots['news_id']); ?>" class="innerAll text-center display-block text-muted" title="<?php echo $titulo_otr; ?>"><i class="fa fa-fw fa-thumbs-o-up"></i> <?php echo($Data_Nots['likes']); ?></a>
									</div>
								</div>
							</div>
						</div>
						<?php if($_ctrlVar==3){ echo('<br/><br/><br/>'); $_ctrlVar = 0; }?>
					<?php } ?>
				</div>
			<?php } ?>

			<?php if(isset($_GET['id'])){ ?>
				<div class="widget innerAll" id="DetailNoticia">
					<div class="row row-merge border-none">
						<div class="col-md-4 border-none" style="padding-right:5px">
							<img src="../assets/gallery/source/<?php echo($Noticia_datos['image']); ?>" alt="<?php echo $Noticia_datos['news']; ?>" width="100%">
							A <span style="font-family:FontAwesome;font-weight:normal;font-style:normal;color:#4d4d4d !important" id="CantLikes<?php echo($Noticia_datos['news_id']); ?>"><?php echo(number_format($Noticia_datos['likes'],0)); ?></span> Usuarios les gusta este artículo <br>
							<a href="#" onclick="LikeGalery(<?php echo($Noticia_datos['news_id']); ?>); return false;"><i class="fa fa-fw fa-thumbs-o-up"></i> Me gusta</a><br><br>
							<?php if($_SESSION['max_rol']>=6){ ?>
								<p class="text-small margin-none">
									<a href="#ModalEditar" data-toggle="modal"><i class="fa fa-fw fa-pencil"></i> Editar </a>
								</p>
							<?php } ?>
						</div>
						<div class="col-md-8 border-none">
							<div class="media margin-none" style="padding-left:5px">
								<div class="media-body innerTB" style="padding:0px">
									<h4 style="color:#d65050"><?php echo $Noticia_datos['news']; ?></h4>
									<p class="text-muted"><?php echo $Noticia_datos['date_edition']; ?></p>
									<p class="margin-none" style="text-align: justify;"><?php echo $Noticia_datos['description']; ?></p>
								</div>
							</div><br>

							<!-- Blueimp Gallery -->
							<div id="blueimp-gallery" class="blueimp-gallery blueimp-gallery-controls">
							    <div class="slides"></div>
							    <h3 class="title">Titulo de la fografía</h3>
							    <a class="prev no-ajaxify">‹</a>
							    <a class="next no-ajaxify">›</a>
							    <a class="close no-ajaxify">×</a>
							    <a class="play-pause no-ajaxify"></a>
							    <ol class="indicator"></ol>
							</div>
							<!-- // Blueimp Gallery END -->
							<!-- About -->
							<div class="widget widget-heading-simple widget-body-white margin-none">
								<div class="widget-head"><h4 class="heading glyphicons picture" style="color:#d65050 !important;margin-left: 5px;"><i></i>Galería de Imágenes</h4></div>
								<div class="widget-body">
									<div class="widget-gallery" data-toggle="collapse-widget">
										<!-- Gallery Layout -->
										<div class="gallery gallery-2">
											<ul class="row">
												<?php foreach ($Galeria_datos as $key => $Data_Gal) { ?>
													<li class="col-md-2">
														<a class="thumb no-ajaxify" data-description="<?php echo($Data_Gal['media_detail'].' - '.$Data_Gal['description']); ?>" data-title="<?php echo($Data_Gal['media_detail'].' - '.$Data_Gal['description']); ?>" data-gallery="gallery-2" href="../assets/gallery/source/<?php echo($Data_Gal['source']); ?>">
															<img src="../assets/gallery/source/<?php echo($Data_Gal['source']); ?>" title="<?php echo($Data_Gal['media_detail'].' - '.$Data_Gal['description']); ?>" alt="<?php echo($Data_Gal['media_detail'].' - '.$Data_Gal['description']); ?>" class="img-responsive" />
														</a>
													</li>
												<?php } ?>
											</ul>
										</div>
										<!-- // Gallery Layout END -->
									</div>
								</div>
							</div>
							<!-- // About END -->

						</div>
					</div>
				</div>
			<?php } ?>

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
			<!-- // END Contenido proyectos -->
		</div>


<!-- Modal -->
<form action="novedades.php" enctype="multipart/form-data" method="post" id="form_CrearGaleria"><br><br>
	<div class="modal fade" id="ModalCrearNueva" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					<h4 class="modal-title">Crear Nueva Novedad GM</h4>
				</div>
				<div class="modal-body">
					<div class="widget widget-heading-simple widget-body-gray">
			<div class="widget-body">
				<!-- Row -->
				<div class="row">
					<div class="col-md-1">
					</div>
					<div class="col-md-10">
						<label class="control-label">Titulo: </label>
						<input type="text" id="news" name="news" class="form-control col-md-8" placeholder="Título de la noticia" />
					</div>
					<div class="col-md-1">
						<input type="hidden" id="opcn" value="crear" name="opcn">
					</div>
				</div>
				<!-- Row END-->
				<div class="clearfix"><br></div>
				<!-- Row -->
				<div class="row">
					<div class="col-md-1">
					</div>
					<div class="col-md-10">
						<label class="control-label">Descripción: </label>
						<textarea id="description" name="description" class="wysihtml5 col-md-12 form-control" rows="5"></textarea>
					</div>
					<div class="col-md-1">
					</div>
				</div>
				<!-- Row END-->
				<div class="clearfix"><br></div>
				<!-- Row -->
				<div class="row">
					<div class="col-md-1">
					</div>
					<div class="col-md-10">
						<label class="control-label">Galería Asociada: </label>
						<select style="width: 100%;" id="media_id" name="media_id" >
							<option value="56">Sin Galería</option>
							<?php foreach ($Argumentarios_Meddatos as $key => $Data_Med) { ?>
								<option value="<?php echo($Data_Med['media_id']); ?>" ><?php echo($Data_Med['media']); ?></option>
							<?php } ?>
						</select>
					</div>
					<div class="col-md-1">
					</div>
				</div>
				<!-- Row END-->
				<div class="clearfix"><br></div>
				<!-- Row -->
				<div class="row">
					<div class="col-md-1">
					</div>
					<div class="col-md-10">
						<div class="fileupload fileupload-new margin-none" data-provides="fileupload">
						  	<span class="btn btn-default btn-file">
						  		<span class="fileupload-new">Seleccionar Imágen (1024X678)</span>
						  		<span class="fileupload-exists">Cambiar Imagen</span>
							  	<input type="file" class="margin-none" id="image_new" name="image_new" />
							</span>
						  	<span class="fileupload-preview"></span>
						  	<a href="#" class="close fileupload-exists" data-dismiss="fileupload" style="float: none">&times;</a></p>
						</div>
					</div>
					<div class="col-md-1">
					</div>
				</div>
				<!-- Row END-->
				<div class="clearfix"><br></div>
			</div>
		</div>
				</div>
				<div class="modal-footer">
					<button type="submit" id="BtnCreacion" class="btn btn-primary">Crear</button>
				</div>
			</div>
		</div>
	</div>
</form>
<!-- /.modal -->

<!-- Modal -->
<?php if(isset($_GET['id'])){ ?>
<form action="novedades.php?id=<?php echo $_GET['id']; ?>" enctype="multipart/form-data" method="post" id="form_EditarGaleria"><br><br>
	<div class="modal fade" id="ModalEditar" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					<h4 class="modal-title">Editar la Noticia</h4>
				</div>
				<div class="modal-body">
					<div class="widget widget-heading-simple widget-body-gray">
			<div class="widget-body">
				<!-- Row -->
				<div class="row">
					<div class="col-md-1">
					</div>
					<div class="col-md-10">
						<label class="control-label">Titulo: </label>
						<input type="text" id="news_ed" name="news_ed" class="form-control col-md-8" placeholder="Título de la noticia" value="<?php echo $Noticia_datos['news']; ?>" />
					</div>
					<div class="col-md-1">
						<input type="hidden" id="news_id" value="<?php echo $_GET['id']; ?>" name="news_id">
						<input type="hidden" id="opcn" value="editar" name="opcn">
						<?php if(isset($Noticia_datos['image'])){ ?>
						<input type="hidden" id="imgant" value="<?php echo $Noticia_datos['image']; ?>" name="imgant">
						<?php } ?>
					</div>
				</div>
				<!-- Row END-->
				<div class="clearfix"><br></div>
				<!-- Row -->
				<div class="row">
					<div class="col-md-1">
					</div>
					<div class="col-md-10">
						<label class="control-label">Descripción: </label>
						<textarea id="description_ed" name="description_ed" class="wysihtml5 col-md-12 form-control" rows="5"><?php if(isset($Noticia_datos['description'])){ echo $Noticia_datos['description']; } ?></textarea>
					</div>
					<div class="col-md-1">
					</div>
				</div>
				<!-- Row END-->
				<div class="clearfix"><br></div>
				<!-- Row -->
				<div class="row">
					<div class="col-md-1">
					</div>
					<div class="col-md-10">
						<label class="control-label">Galería: </label>
						<select style="width: 100%;" id="media_id_ed" name="media_id_ed" >
							<option value="56">Sin Galería</option>
						<?php foreach ($Argumentarios_Meddatos as $key => $Data_Med) { 
							$cruzar_Media = 0;
							if(isset($Noticia_datos['media_id'])){
								$cruzar_Media = $Noticia_datos['media_id'];
							}
							?>
							<option value="<?php echo($Data_Med['media_id']); ?>" <?php if($cruzar_Media==$Data_Med['media_id']){ ?>selected="selected"<?php } ?>><?php echo($Data_Med['media']); ?></option>
						<?php } ?>
						</select>
					</div>
					<div class="col-md-1">
						
					</div>
				</div>
				<!-- Row END-->
				<div class="clearfix"><br></div>
				<!-- Row -->
				<div class="row">
					<div class="col-md-1">
					</div>
					<div class="col-md-5">
						<div class="fileupload fileupload-new margin-none" data-provides="fileupload">
						  	<span class="btn btn-default btn-file">
						  		<span class="fileupload-new">Seleccionar Imágen (1024X678)</span>
						  		<span class="fileupload-exists">Cambiar Imagen</span>
							  	<input type="file" class="margin-none" id="image_new_ed" name="image_new_ed" />
							</span>
						  	<span class="fileupload-preview"></span>
						  	<a href="#" class="close fileupload-exists" data-dismiss="fileupload" style="float: none">&times;</a></p>
						</div>
					</div>
					<div class="col-md-1">
					</div>
					<div class="col-md-4">
						<label class="control-label">Estado: </label>
						<select style="width: 100%;" id="estado" name="estado">
							<option value="1">Activo</option>
							<option value="2">Inactivo</option>
						</select>
					</div>
					<div class="col-md-1">
					</div>
				</div>
				<!-- Row END-->
				<div class="clearfix"><br></div>
			</div>
		</div>
				</div>
				<div class="modal-footer">
					<button type="submit" id="BtnEdicion" class="btn btn-primary">Editar</button>
				</div>
			</div>
		</div>
	</div>
</form>
<?php } ?>
<!-- /.modal -->




		<div class="clearfix"></div>
		<!-- // Sidebar menu & content wrapper END -->
		<?php include('src/footer.php'); ?>
	</div>
	<!-- // Main Container Fluid END -->
	<?php include('src/global.php'); ?>
	<script src="js/novedades.js"></script>
</body>
</html>