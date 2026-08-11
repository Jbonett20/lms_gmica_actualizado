<?php
include_once('models/rep_asistencia_total.php');
$cantidad_datos = 0;
$listaCursos = AsistenciaTotal::consultaCursos();
$estado = [
	"1" => "Invitado",
	"2" => "Asistió",
	"3" => "No Asistió",
];
// $Asistencias_Class = new RepAsistenciasTotales();

if(isset($_POST['start_date'])){

	$p = $_POST;
	$p['filtro'] = "CHEVROLET";
	$datosCursos_all = AsistenciaTotal::sabanaDatos( $p, '' );
	$cantidad_datos = count($datosCursos_all);
	// echo json_encode( $datosCursos_all );
	// die();

}else if(isset($_GET['start_date'])){

	$p = $_GET;
	$p['filtro'] = "CHEVROLET";
	$mes = [
		"1" => "ENERO", "2" => "FEBRERO", "3" => "MARZO", "4" => "ABRIL", "5" => "MAYO", "6" => "JUNIO",
		"7" => "JULIO", "8" => "AGOSTO", "9" => "SEPTIEMBRE", "10" => "OCTUBRE", "11" => "NOVIEMBRE", "12" => "DICIEMBRE"
	];
	$datosCursos_all = AsistenciaTotal::sabanaDatos( $p, '' );
	// echo json_encode( $datosCursos_all );
	// die();
	// $headquarters = AsistenciaTotal::detalleSedes( $p, '' );
	$cantidad_datos = count($datosCursos_all);

}
