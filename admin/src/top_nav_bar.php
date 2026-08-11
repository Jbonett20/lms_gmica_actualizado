<?php include("mobileDetect/Mobile_Detect.php"); 
$detect = new Mobile_Detect();
$varShow = true;
if($detect->isMobile() || $detect->isTablet()) {
	$varShow = false;
}
?>
<!-- Top navbar -->
<div class="navbar main hidden-print">
	<!-- Menu Toggle Button -->
	<button type="button" class="btn btn-navbar pull-left visible-xs">
		<span class="icon-bar"></span> <span class="icon-bar"></span> <span class="icon-bar"></span>
	</button>
	<?php if($varShow){?>
	<!-- // Menu Toggle Button END -->
	<?php include('src/menu_top.php'); ?>
	<?php include('src/profile_head.php'); ?>
	<div id="Notificaciones_Div">
		<?php include('src/notifications.php'); ?>
	</div>
	<div class="clearfix"></div>
	<?php } ?>
</div>
<!-- Top navbar END -->
<?php if($_SESSION['max_rol']>5){ ?>
<div id="Maximoroll"></div>
<?php } ?>
<div id="Atencion"></div>