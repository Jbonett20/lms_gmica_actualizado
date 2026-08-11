<?php
if(isset($review_enc_id) && isset($type_CourseEnc)){
	include_once('models/encuestar.php');
	$evaluar_Class = new encuestarlos();
	$idReview = 180;//antes 0
	/*if($type_CourseEnc=="WBT"){
		$idReview = 64;
	}elseif($type_CourseEnc=="IBT"||$type_CourseEnc=="OJT"){
		$idReview = 62;
	}elseif($type_CourseEnc=="VCT"){
		$idReview = 63;
	}*/
	$registroEncuesta = $evaluar_Class->consultaEncuesta($idReview);
	$registroRespuestas = $evaluar_Class->consultaRespuestas($idReview);
}

if(isset($_POST['opcn'])){
	include_once('../models/encuestar.php');
	$evaluar_Class = new encuestarlos();
	if($_POST['opcn']=="GuardaEncuesta"){
		$var_FechaDebio = $_POST['FechaDebio'];
		$var_FechaDebio = substr($var_FechaDebio, 0, 10);
		$var_FechaDebio = str_replace('-', '', $var_FechaDebio);
		$var_FechaDebio = $var_FechaDebio+2;
		$varAhora_fec = date("Ymd");
		$var_score = "0";
		if($var_FechaDebio>$varAhora_fec){
			$var_score = "5";
		}else{
			$var_score = "0";
		}
		$resultado = $evaluar_Class->CrearRespEncuesta($_POST['Review_Id_Source'],5,$var_score);
		if($resultado>0){
			foreach($_POST as $nombre_campo => $valor_campo){
				$pos_Quest = strpos($nombre_campo, "Quest");
				if($pos_Quest == false){
					$NewInd_Resultado = $evaluar_Class->CrearRespuesta($resultado,$nombre_campo,$valor_campo,$valor_campo,'00:00');
				}
			}
				include('../models/usuarios.php');
				$usuario_Class = new Usuarios();
				unset($_SESSION['_EncSat_ResultId']);
				unset($_SESSION['_EncSat_Name']);
				unset($_SESSION['_EncSat_Date']);
				unset($_SESSION['_EncSat_Score']);
				unset($_SESSION['_EncSat_Teach']);
				unset($_SESSION['_EncSat_FecSt']);
				unset($_SESSION['_EncSat_Type']);
				$cant_user = $usuario_Class->ConsultaEncuestasSatIBTVCT();
				$cant_user = $usuario_Class->ConsultaEncuestasSatWBT();
				unset($usuario_Class);
			echo('{"resultado":"SI","reviews_answer_id":"'.$resultado.'"}');
		}else{
			echo('{"resultado":"NO"}');
		}
	}
	if($_POST['opcn']=="RegistrarRespuesta"){
		
		if($resultado>0){
			echo('{"resultado":"SI"}');
		}else{
			echo('{"resultado":"NO"}');
		}
	}
}


unset($evaluar_Class);
