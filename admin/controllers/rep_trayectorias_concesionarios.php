<?php
include_once('models/rep_trayectorias_concesionarios.php');
$reptrayectorias = new Trayectorias();


if(isset($_POST['start_date_day']) and isset($_POST['end_date_day'])){
	$start_date_day = $_POST['start_date_day'];
	$end_date_day = $_POST['end_date_day'];
	$trayectorias_all = $reptrayectorias->trayectorias_usuarios($start_date_day,$end_date_day);
}


if(isset($_GET['start_date_day']) and isset($_GET['end_date_day'])){
	$start_date_day = $_GET['start_date_day'];
	$end_date_day = $_GET['end_date_day'];
	$trayectorias_all = $reptrayectorias->trayectorias_usuarios($start_date_day,$end_date_day);
}
	// print_r($reptrayectorias);
	/*foreach ($trayectorias_all as $key => $value) {

		if($value['trayectoria']=='CID CONSULTOR INTEGRAL DIESEL') {
			$cid[]=$value;
			 $cidkey[$key] = $value['cantidad_curso'];

		}

		if($value['trayectoria']=='ASESOR DE VEHICULOS NUEVOS') {
			$avn[]=$value;
			 $avnkey[$key] = $value['cantidad_curso'];

		}


			
		}

		array_multisort($cidkey, SORT_DESC, $cid); // Ordenando por cantidad de cursos

		// for ($i=0; $i < round(count($cid)*0.10); $i++) { 
			
			
		// }

		array_multisort($avnkey, SORT_DESC, $avn); // Ordenando por cantidad de cursos

		// for ($i=0; $i < round(count($avn)*0.10); $i++) { 
			
			
		// }



	}*/
	



unset($reptrayectorias);