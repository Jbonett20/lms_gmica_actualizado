<?php
include_once('models/rep_encuesta_ife_s.php');
$Evaluaciones_Class = new RepEncuestas();
$cantidad_datos = 0;
$datosZonas = $Evaluaciones_Class->consultaZonas();
$datosEspecialidades = $Evaluaciones_Class->consultaEspecialidades();
$datosProveedores = $Evaluaciones_Class->consultaProveedores();
$datosEncuestas = $Evaluaciones_Class->consultaEncuenstas();
$datosConcesionarios = $Evaluaciones_Class->consultaConcesionarios();

if(isset($_POST['start_date_day'])){

	$datosCursos_all = $Evaluaciones_Class->consultaDatosAll($_POST['specialty_id'],$_POST['supplier_id'],$_POST['zone_id'],$_POST['dealer_id'],$_POST['start_date_day'],$_POST['end_date_day'],$_POST['review_id']);
	$cantidad_datos = count($datosCursos_all);
}else if(isset($_GET['start_date_day'])){
	$_POST['start_date_day'] = $_GET['start_date_day'];
	$_POST['end_date_day'] = $_GET['end_date_day'];
	$datosCursos_all = $Evaluaciones_Class->consultaDatosAll($_POST['specialty_id'],$_POST['supplier_id'],$_POST['zone_id'],$_POST['dealer_id'],$_POST['start_date_day'],$_POST['end_date_day'],$_POST['review_id']);
	$cantidad_datos = count($datosCursos_all);
}

unset($Evaluaciones_Class);






