<?php
if(isset($idUser_Tray)&&isset($idCharge_Tray)){
	include_once('models/trayectoria.php');
	$trayectorias_Class = new Trayectorias();
	$registros_tray = $trayectorias_Class->consultaTrayectorias($idCharge_Tray,$idUser_Tray);
	$registros_cant = $trayectorias_Class->consultaTrayectorias_cant($idCharge_Tray,$idUser_Tray);
	$registros_clas = $trayectorias_Class->consultaTrayectoria_res($idCharge_Tray);
	$registros_auto = $trayectorias_Class->consultaAutodirigidos($idCharges_Auto,$idUser_Tray);
	$registros_sintr = $trayectorias_Class->consultaSinTrayectoria($idCharges_Auto,$idUser_Tray);
	unset($trayectorias_Class);
}