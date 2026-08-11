<?php  

include_once('models/videos_vct.php');

$class_vct_Videos = new vct_Videos();
$idUsr = 0;

if(isset($_SESSION['idUsuario'])){
	$idUsr = $_SESSION['idUsuario'];
}

$Datos_vct_Videos = $class_vct_Videos->consulta_vct_Videos();
$charge_user = $class_vct_Videos->consultaDatosCargos($idUsr);
unset ($class_vct_Videos);
 //print_r($charge_user);

