<?php
include_once('models/rep_cursos_virtuales.php');
$listaConcesionarios = RepCursosVirtuales::consultaConcesionarios();
$listaCursos = RepCursosVirtuales::consultaCursosVirtuales();
$cantidad_datos = 0;
if(isset($_POST['start_date_day'])){
	$p = $_POST;
	//asignacion por $variable = (condicion logica) ? true : false
	$seleccionados = isset($_POST['dealer_id']) ? $_POST['dealer_id'] : [];
	$course_id = $p['course_id'];
	if(isset($_POST['dealer_id'])){
		$p['dealer_id'] = count($_POST['dealer_id']) > 1 ? implode(",",$_POST['dealer_id']) : $_POST['dealer_id'][0] ;
	}else{
		$p['dealer_id'] = '';
	}
	// print_r( $p );
	// die();
	$datosCursos_all = RepCursosVirtuales::consultaDatosAll( $p );
	$cantidad_datos = count($datosCursos_all);
}else if(isset($_GET['start_date_day'])){
	$p = $_GET;
	$datosCursos_all = RepCursosVirtuales::consultaDatosAll( $p );
	$cantidad_datos = count($datosCursos_all);
}
