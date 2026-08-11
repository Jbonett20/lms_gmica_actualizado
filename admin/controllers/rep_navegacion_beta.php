<?php
include_once('models/rep_navegacion_beta.php');
$RepNavegacion_Class = new RepNavegacionClass();
$cantidad_datos = 0;

$concesionarios = $RepNavegacion_Class->consulta_Concesioanrios();
$trayectorias = $RepNavegacion_Class->consulta_Trayectorias();

if(isset($_POST['end_date_day'])&&isset($_POST['start_date_day'])){

if (isset($_POST['dealer']) and $_POST['dealer'] != '') {
									$dealer = $_POST['dealer'];
								}else{
									$dealer = '';
								}
if (isset($_POST['charge']) and $_POST['charge'] != '') {
									$trayectory = $_POST['charge'];
								}else{
									$trayectory = '';
								}								

	$usuarios_iteracion_GM = $RepNavegacion_Class->consulta_GMAcademy_iteracion($_POST['start_date_day'],$_POST['end_date_day'], $dealer, $trayectory);
	$usuarios_iteracion = $RepNavegacion_Class->consulta_Usuarios_iteracion($_POST['start_date_day'],$_POST['end_date_day'], $dealer);
	$SeccionesDatos = $RepNavegacion_Class->consultaNavegacion($_POST['start_date_day'],$_POST['end_date_day'], $dealer);
	$cantidad_datos = count($SeccionesDatos);
	$VisitantesUn = $RepNavegacion_Class->VisitantesUnicos($_POST['start_date_day'],$_POST['end_date_day'], $dealer);
	$cantidad_usuarios = $RepNavegacion_Class->consultaUsuarios($_POST['start_date_day'],$_POST['end_date_day'], $dealer );
	$cant_usuarios = count($cantidad_usuarios);
	$tiempoussuarios = $RepNavegacion_Class->consultatiempoUsuarios($_POST['start_date_day'],$_POST['end_date_day'], $dealer);
}elseif (isset($_GET['end_date_day']) && isset($_GET['start_date_day'])) {

	if (isset($_GET['dealer']) and $_GET['dealer'] != '') {
									$dealer = $_GET['dealer'];
								}else{
									$dealer = '';
								}
if (isset($_GET['charge']) and $_GET['charge'] != '') {
									$trayectory = $_GET['charge'];
								}else{
									$trayectory = '';
								}

	//$usuarios_iteracion = $RepNavegacion_Class->consulta_Usuarios_iteracion($_GET['start_date_day'], $_GET['end_date_day'], $dealer);
	//$usuarios_iteracion_GM = $RepNavegacion_Class->consulta_GMAcademy_iteracion($_GET['start_date_day'],$_GET['end_date_day'], $dealer, $trayectory);
	$DetalleVisitas = $RepNavegacion_Class->DetalleVisitas($_GET['start_date_day'],$_GET['end_date_day']);


}

unset($RepNavegacion_Class);