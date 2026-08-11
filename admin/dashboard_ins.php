<?php include('src/seguridad.php'); ?>
<?php include('controllers/asignaciones.php');
$location = 'instructor';
$CalendarData = true;
?>
<!DOCTYPE html>
<!--[if lt IE 7]> <html class="ie lt-ie9 lt-ie8 lt-ie7 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 7]>    <html class="ie lt-ie9 lt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 8]>    <html class="ie lt-ie9 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if gt IE 8]> <html class="animations ie gt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if !IE]><!-->
<html class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"><!-- <![endif]-->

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
					<li class="lang" key="Estás aquí">Usted está en: </li>
					<li><a href="../admin/" class="glyphicons dashboard"><i></i> LUDUS LMS</a></li>
					<li class="divider"><i class="fa fa-caret-right"></i></li>
					<li><a href="../admin/dashboard_ins.php" class="lang" key="">Dashboard Instructor</a></li>
				</ul>
				<!-- inner -->
				<div class="innerLR">
					<!-- heading -->
					 
<div class="innerB">
    <h2 class="margin-none pull-left lang" key="Mis clases:">Mis clases:</h2>
  	<?php include('../admin/src/contenidoactividadesprof/encabezado.php')  ?> 
	  <div class="clearfix"></div>
</div>
				
					<!-- // END heading -->
					<!-- contenido interno -->
					<!-- <div class="widget widget-heading-simple widget-body-gray">
							<div data-component>
								<div id='loading' style='display:none'>Consultando...</div>
								<div id="calendar_dash_ins"></div>
							</div>
						</div> -->
					<!-- Nuevo ROW-->
					<div class="row row-app">
						<div class="col-md-12">
							<div class="widget widget-heading-simple widget-body-gray">
								<div data-component>
									<div id='loading' style='display:none'>Consultando...</div>
									<div id="calendar_dash_ins"></div>
								</div>
							</div>
						</div>
						<!-- <div class="col-md-6" align="right">
						<div id="fb-root"></div>
						<img src="../assets/images/wall/Isuzu-02.png" alt="">
							<script async defer crossorigin="anonymous" src="https://connect.facebook.net/es_LA/sdk.js#xfbml=1&version=v6.0"></script>
							<div class="fb-page" data-href="https://www.facebook.com/autotraincolombia" data-tabs="timeline" data-width="400" data-height="700" data-small-header="true" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true"><blockquote cite="https://www.facebook.com/autotraincolombia" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/autotraincolombia">AutoTrain Colombia</a></blockquote></div> 
						</div>-->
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
	<script src="js/asignaciones.js"></script>
</body>

</html>