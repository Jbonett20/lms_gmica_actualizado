<?php
include_once('models/rep_maxnavegacion.php');
$RepMaxNavegacion_Class = new RepMaxNavegacion();
//$datosCursos = $RepMaxNavegacion_Class->consultaDatos();
$cantidad_datos = 0;
//Juan Carlos Villar - Consulta de la ultima seccion de todos los usuarios de ludus
if(isset($_POST['start_date_day'])){
	$start_date_day = '';
	$end_date_day = '';
	$identificacion = '';
	if(isset($_POST['start_date_day'])) $start_date_day = $_POST['start_date_day'];
	if(isset($_POST['end_date_day'])) $end_date_day = $_POST['end_date_day'];
	if(isset($_POST['identificacion'])) $identificacion = $_POST['identificacion'];
	$datosCursos_all = $RepMaxNavegacion_Class->consultaDatosAll($start_date_day,$end_date_day,$identificacion);
	$cantidad_datos = count($datosCursos_all);
}
unset($RepMaxNavegacion_Class);