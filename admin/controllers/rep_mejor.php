<?php

if(isset($_POST['opcn']) and $_POST['opcn'] == 'consulta'){
include_once('../models/rep_mejor.php');
$reptrayectorias = new Mejor();

	$start_date_day = $_POST['start_date_day'];
	$end_date_day = $_POST['end_date_day'];

	//Mejor Asesor Comercial
	$datos['Asesor_Comercial_mp'] = $reptrayectorias->Asesor_Comercial_mejor_pais($start_date_day, $end_date_day);
	$datos['Asesor_Comercial_mz'] = $reptrayectorias->Asesor_Comercial_mejor_zona($start_date_day, $end_date_day);
	$datos['Asesor_Comercial_mc'] = $reptrayectorias->Asesor_Comercial_mejor_concesionario($start_date_day, $end_date_day);

	// print_r($datos['Asesor_Comercial_mz']);
	
	//Mejor Asesor Técnico
	$datos['Asesor_Tecnico_mp'] = $reptrayectorias->Asesor_Tecnico_mejor_pais($start_date_day, $end_date_day);
	$datos['Asesor_Tecnico_mz'] = $reptrayectorias->Asesor_Tecnico_mejor_zona($start_date_day, $end_date_day);
	$datos['Asesor_Tecnico_mc'] = $reptrayectorias->Asesor_Tecnico_mejor_concesionario($start_date_day, $end_date_day);

	 echo json_encode($datos);

}

unset($reptrayectorias);