<?php

if(isset($_GET['ScoId'])){
	if( isset($_GET['ScoId']) ){
		include_once('models/LMS.php');
		$LMSs_Class = new LMSs();
		$LMS_datos = $LMSs_Class->consultaDatosLMS($_GET['ScoId']);
		$_Var_CtrlAttempt = $LMSs_Class->consultaMaxIntLMS($_GET['ScoId']);
		unset($LMSs_Class);
	}
}