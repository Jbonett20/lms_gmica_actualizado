<?php
	include_once('models/rep_encuesta.php');
	$Encuestas_Class = new RepEncuestas();
		$cantidad_datos = 0;

	if(isset($_POST['start_date_day'])){

		$type = $Encuestas_Class->getEncuesta( $_POST['review_id'] );
		$datosCursos_all = $Encuestas_Class->consultaDatosAll($_POST['review_id'], $type['type'], $_POST['start_date_day'],$_POST['end_date_day']);
		$cantidad_datos = count($datosCursos_all);
		$PreguntasOpcionesEncuestas = $Encuestas_Class->ConsultaPreguntas($_POST['review_id'],$_POST['start_date_day'],$_POST['end_date_day']);
		}else if(isset($_GET['start_date_day'])){

			$type = $Encuestas_Class->getEncuesta( $_POST['review_id'] );
			$_POST['start_date_day'] = $_GET['start_date_day'];
			$_POST['end_date_day'] = $_GET['end_date_day'];
			$datosCursos_all = $Encuestas_Class->consultaDatosAll($_POST['review_id'],$type['type'],$_POST['start_date_day'],$_POST['end_date_day']);
			$cantidad_datos = count($datosCursos_all);
		}


	$reviews_active = $Encuestas_Class->EvaluacionesEncuestas('2,4');
	unset($Encuestas_Class);