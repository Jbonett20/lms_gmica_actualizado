<?php

if(isset($_POST['opcn']) and $_POST['opcn'] == 'consulta'){
include_once('../models/rep_metricas_lideres.php');
$reptrayectorias = new Mejor();

	$start_date_day = $_POST['start_date_day'];
	$end_date_day = $_POST['end_date_day'];

	//interacciones por sección
	$datos['interacciones_por_seccion'] = $reptrayectorias->interacciones_por_sección($start_date_day, $end_date_day);

	//usuarios únicos por sección
	$datos['usuarios_unicos_por_seccion'] = $reptrayectorias->usuarios_únicos_por_sección($start_date_day, $end_date_day);

	// echo "<pre>";
	// print_r($datos['usuarios_únicos_por_sección']);
	// echo "</pre>";

	echo json_encode($datos);

}

unset($reptrayectorias);