<?php
if (isset($_POST['opcn'])) {
		include_once('../models/rep_intensidad_horaria.php');
		$obj = new RepIntensidadHoraria();
		if (isset($_POST['zona'])) {
		$concesionarios = $obj->consulta_zona_Ajax($_POST["zona"]);
		echo '<option value=""></option>';
		foreach ($concesionarios as $key => $value) {
		    echo '<option value="'.$value['dealer_id']; echo'">'.$value['dealer'].'</option>';
		}
		unset($obj);
		}else if (isset($_POST['dealer'])) {
		//echo "concesionario = ".$_POST["dealer"];
		$sedes = $obj->consulta_concesionario_Ajax($_POST["dealer"]);
		echo '<option value=""></option>';
		foreach ($sedes as $key => $value) {
		    echo '<option value="'.$value['headquarter_id']; echo'">'.$value['headquarter'].'</option>';
		}
		unset($obj);
		}else if(isset($_POST['end_date_day'])&&isset($_POST['start_date_day'])){
			$datos = $obj->consultaIntensidadHoraria($_POST['start_date_day'], $_POST['end_date_day'], $_POST['Concesionario']);
			echo(json_encode($datos));
		}// FIN post stardate y enddate
	}//Fin POST
else{
	include_once('models/rep_intensidad_horaria.php');
	$RepNavegacion_Class = new RepIntensidadHoraria();
	$cantidad_datos = 0;
	$concesionarios = $RepNavegacion_Class->consulta_Concesioanrios();
	$sedes = $RepNavegacion_Class->consulta_sedes();
	$zona = $RepNavegacion_Class->consulta_zona();
}
unset($RepNavegacion_Class);
