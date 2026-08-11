<?php
if(isset($_POST['opcn'])){
	include_once('../models/security_questions.php');
	$Sequrity_Class = new Securities();
	if($_POST['opcn']=="crear"){
		$i=1;
		while ($i<6) {
			if(isset($_POST['question_id'.$i]) && isset($_POST['answer'.$i]) ){
				$res_Creacion = $Sequrity_Class->CrearQuestion($_POST['question_id'.$i],$_POST['answer'.$i]);
				$i++;
				if ($i==6) {
					echo('{"resultado":"SI"}');
				}
			}
		}
		//Fin crear CrearQuestion
	}elseif($_POST['opcn']=="editar"){
		$i=1;
		while ($i<6) {
			if(isset($_POST['question_id'.$i]) && isset($_POST['answer'.$i]) && isset($_POST['secAnswer'.$i])  ){
				$res_Creacion = $Sequrity_Class->ActualizarQuestion($_POST['question_id'.$i],$_POST['answer'.$i],$_POST['secAnswer'.$i]);
				$i++;
			}
		}
		if ($i==6) {
			echo('{"resultado":"SI"}');
		}else{
			echo('{"resultado":"NO"}');
		}
	}
	unset($Sequrity_Class);
}

if(!isset($_POST['opcn'])){
	include_once('models/security_questions.php');
	$Sequrity_Class = new Securities();
	$Questions_datos1 = $Sequrity_Class->consultaQuestions(1,5);
	$Questions_datos2 = $Sequrity_Class->consultaQuestions(6,10);
	$Questions_datos3 = $Sequrity_Class->consultaQuestions(11,15);
	$Questions_datos4 = $Sequrity_Class->consultaQuestions(16,20);
	$Questions_datos5 = $Sequrity_Class->consultaQuestions(21,25);
	$ActualQuestions = $Sequrity_Class->consultaActualQuestions();
	unset($Sequrity_Class);
}
