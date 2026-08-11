<?php

if(isset($_GET['schedule_id'])){
	include_once('models/lista_asistencia.php');
	$Calificaciones_Class = new Calificaciones();

	$dato_sesion = $Calificaciones_Class->consultaSesion($_GET['schedule_id']);
	$datosInvitaciones = $Calificaciones_Class->consultaDatos($_GET['schedule_id']);

	unset($Calificaciones_Class);
}