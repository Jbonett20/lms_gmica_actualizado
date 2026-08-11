<?php
	/*Parametros de configuracion POST */
		if(isset($_POST['ano_id_end'])){
			$year_end = $_POST['ano_id_end'];
		}else{
			$year_end = date("Y");
		}
		if(isset($_POST['mes_id_end'])){
			$month_end = $_POST['mes_id_end'];
		}else{
			$month_end = date("m");
		}
		if($month_end==1){
			$month_act = '07';
			$year_act_calc = $year_end-1;
		}elseif($month_end==2){
			$year_act_calc = $year_end-1;
			$month_act = '08';
		}elseif($month_end==3){
			$year_act_calc = $year_end-1;
			$month_act = '09';
		}elseif($month_end==4){
			$year_act_calc = $year_end-1;
			$month_act = 10;
		}elseif($month_end==5){
			$year_act_calc = $year_end-1;
			$month_act = 11;
		}elseif($month_end==6){
			$year_act_calc = $year_end-1;
			$month_act = 12;
		}elseif($month_end==7){
			$year_act_calc = $year_end;
			$month_act = '01';
		}elseif($month_end==8){
			$year_act_calc = $year_end;
			$month_act = '02';
		}elseif($month_end==9){
			$year_act_calc = $year_end;
			$month_act = '03';
		}elseif($month_end==10){
			$year_act_calc = $year_end;
			$month_act = '04';
		}elseif($month_end==11){
			$year_act_calc = $year_end;
			$month_act = '05';
		}elseif($month_end==12){
			$year_act_calc = $year_end;
			$month_act = '06';
		}

		$year_act = $year_end-1;

		$fec_inicialQ = $year_act.'-01-01';
		$fec_inicialQF = $year_act.'-12-31';

		$fec_finalQI = $year_end.'-01-01';
		$fec_finalQ = $year_end.'-12-31';
	/*Parametros de configuracion POST */
if(isset($_POST['opcn']) && $_POST['opcn']=='proc' ){
	include('models/sentinel_calidad.php');
	$calidad_Class = new Calidad();
	$calidad_Class->ProcesarDatos();
}

	@session_start();
	if(isset($_POST['start_date']) || isset($_SESSION['start_date_IC'])){
		if(!isset($calidad_Class)){
			include('models/sentinel_calidad.php');
			$calidad_Class = new Calidad();
		}
		if(isset($_POST['start_date'])){
			$fec_inicial = $_POST['start_date'];
			$_SESSION['start_date_IC'] = $_POST['start_date'];
			$fec_final = $_POST['end_date'];
			$_SESSION['end_date_IC'] = $_POST['end_date'];
			$model_id = $_POST['sentinel_model_id'];
			$_SESSION['sentinel_model_id_IC'] = $_POST['sentinel_model_id'];
		}else{
			$fec_inicial = $_SESSION['start_date_IC'];
			$_POST['start_date'] = $_SESSION['start_date_IC'];
			$fec_final = $_SESSION['end_date_IC'];
			$_POST['end_date'] = $_SESSION['end_date_IC'];
			$model_id = $_SESSION['sentinel_model_id_IC'];
			$_POST['sentinel_model_id'] = $_SESSION['sentinel_model_id_IC'];
		}
		$total_Ger = 0;
		$totalServicio = $calidad_Class->DevServicio($fec_inicial,$fec_final,$model_id);
		$DatosSentinel_Generalidad = $calidad_Class->Generalidad($fec_inicial,$fec_final,$model_id);
		foreach ($DatosSentinel_Generalidad as $key => $value) {
			$total_Ger = $total_Ger + $value['cantidad'];
		}
		$total_GerT = 0;
		$DatosSentinel_GeneralidadT = $calidad_Class->GeneralidadT($fec_inicial,$fec_final,$model_id);
		foreach ($DatosSentinel_GeneralidadT as $key => $value) {
			$total_GerT = $total_GerT + $value['cantidad'];
		}
	}

unset($calidad_Class);