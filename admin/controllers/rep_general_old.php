<?php
include_once('models/rep_general.php');
$Generales_Class = new RepGeneralesClass();
$cantidad_datos = 0;

include('models/usuarios.php');
$usuario_Class = new Usuarios();
$charge_active = $usuario_Class->consultaAllDatosCargos('','1');
unset($usuario_Class);

if(isset($_POST['end_date_day'])){
	$cargos_id = "0";
	foreach ($_POST['cargos'] as $key => $Data_Charges) {
		$cargos_id .= ",".$Data_Charges;
	}
	$UsuariosActivos = $Generales_Class->consultaUsuarios($_POST['end_date_day'],$cargos_id);
	$TrayectoriasCursos = $Generales_Class->consultaTrayectorias($cargos_id);
}

unset($Generales_Class);