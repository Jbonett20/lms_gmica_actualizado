<?php
if(isset($review_id)){
	include_once('models/encuestar_Cargo.php');
	$evaluar_Class = new encuestarlos();
	$registroEncuesta = $evaluar_Class->consultaEncuesta($review_id);
	$registroRespuestas = $evaluar_Class->consultaRespuestas($review_id);
}

if(isset($_POST['opcn'])){
	include_once('../models/encuestar_Cargo.php');
	$evaluar_Class = new encuestarlos();
	if($_POST['opcn']=="GuardaEncuesta"){
		$resultado = $evaluar_Class->CrearRespEncuesta($_POST['Review_Id_Source']);
		if($resultado>0){
			foreach($_POST as $nombre_campo => $valor_campo){
				$pos_Quest = strpos($nombre_campo, "Quest");
				if($pos_Quest == false){
					$NewInd_Resultado = $evaluar_Class->CrearRespuesta($resultado,$nombre_campo,$valor_campo,$valor_campo,'00:00');
				}
			}
				include('../models/usuarios.php');
				$usuario_Class = new Usuarios();
				$cant_user = $usuario_Class->ConsultaEncuestasUsrPorCargo();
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
