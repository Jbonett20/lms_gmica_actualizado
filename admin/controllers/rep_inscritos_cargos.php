<?php
include_once('models/rep_inscritos_cargos.php');
$Calificaciones_Class = new Calificaciones();
$datosCursos = $Calificaciones_Class->consultaDatos();
$cantidad_datos = 0;

if(isset($_POST['course_id'])){
	$datosCursos_all = $Calificaciones_Class->consultaDatosAll($_POST['course_id']);
	//$cantidad_datos = $Calificaciones_Class->consultaCantidad($_POST['course_id']);
	$cantidad_datos = count($datosCursos_all);
}else if(isset($_GET['course_id'])){
	$_POST['course_id'] = $_GET['course_id'];
	$datosCursos_all = $Calificaciones_Class->consultaDatosAll($_POST['course_id']);
	//$cantidad_datos = $Calificaciones_Class->consultaCantidad($_POST['course_id']);
	$cantidad_datos = count($datosCursos_all);
}

unset($Calificaciones_Class);