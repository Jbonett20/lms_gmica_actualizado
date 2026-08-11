<?php
include('../config/config.php');
//ini_set('session.gc_maxlifetime', 17200);
//ini_set('session.cookie_lifetime', 17200);
if(!isset($_SESSION['NameUsuario'])){
	header("location: login.php");
}else{
    date_default_timezone_set('America/Bogota');
	$NOW_data = date("Y-m-d")." ".(date("H")).":".date("i:s");
	$fechaGuardada = $_SESSION["ultimoAcceso"];
	/*$ahora = date("Y-n-j H:i:s");
	$tiempo_transcurrido = (strtotime($ahora)-strtotime($fechaGuardada));
	if($tiempo_transcurrido >= 900) { 
		//si pasaron 15 minutos o más 
		session_destroy(); // destruyo la sesión 
		header("Location: src/salir.php"); //envío al usuario a la pag. de salida
		//sino, actualizo la fecha de la sesión 
	}else { 
		$_SESSION["ultimoAcceso"] = $ahora; 
	}*/
}
