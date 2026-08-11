<style>

	.navbar.main {
		display: flex;
		justify-content: space-between; /* Separa los elementos del menú inicial y el div derecho */
		align-items: center; /* Alinea los elementos verticalmente */
		width: 100%; /* Asegura que el contenedor ocupe todo el ancho */
		box-sizing: border-box; /* Incluye paddings y bordes en el ancho total */
		padding: 0;
	}

	#Notificaciones_Div {
		display: flex;
		justify-content: flex-end; /* Alinea el contenido dentro del div hacia la derecha */
		flex-grow: 1; /* Permite que se expanda para ocupar el espacio disponible */
		max-width: 100vw; /* Restringe el ancho al tamaño de la ventana */
		overflow: hidden; /* Oculta cualquier contenido desbordado */
		box-sizing: border-box; /* Asegura que paddings y bordes estén incluidos en el ancho */
		text-align: right; /* Alinea el texto a la derecha */
		padding-right: 16px; /* Agrega un pequeño margen interno para separar el contenido del borde */
		position: relative; /* Mantiene el contenido relacionado dentro del div */
		overflow: visible; /* Permite que los elementos emergentes sean visibles */
	}



</style>
<?php include("mobileDetect/Mobile_Detect.php"); 
$detect = new Mobile_Detect();
$varShow = true;
if($detect->isMobile() || $detect->isTablet()) {
	$varShow = false;
}
?>
<!-- Top navbar -->
<div class="navbar main hidden-print" style="padding-top: 0px;
    padding-bottom: 0px;">
	<!-- Menu Toggle Button -->
	<button type="button" class="btn btn-navbar pull-left visible-xs">
		<span class="icon-bar"></span> <span class="icon-bar"></span> <span class="icon-bar"></span>
	</button>
	<?php if($varShow){?>
	<!-- // Menu Toggle Button END -->
	<?php include('src/menu_top.php'); ?>
	
	<div id="Notificaciones_Div">
		<?php include('src/notifications.php'); ?>
		<?php include('src/profile_head.php'); ?>
	</div>
	
	<?php } ?>
</div>
<!-- Top navbar END -->
<?php if($_SESSION['max_rol']>5){ ?>
<div id="Maximoroll"></div>
<?php } ?>
<div id="Atencion"></div>
