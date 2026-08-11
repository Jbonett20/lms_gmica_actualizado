<?php
include_once('models/rep_completo.php');
$Completos_Class = new RepCompletosClass();
$cantidad_datos = 0;

include('models/usuarios.php');
$usuario_Class = new Usuarios();
$charge_active = $usuario_Class->consultaAllDatosCargos('','1');
unset($usuario_Class);

if(isset($_POST['end_date_day'])){
	$cargos_id = $_POST['cargos'][0];
	$UsuariosActivos = $Completos_Class->consultaUsuarios($_POST['end_date_day'],$cargos_id);
	$TrayectoriasCursos = $Completos_Class->consultaTrayectorias($cargos_id);
}

unset($Completos_Class);