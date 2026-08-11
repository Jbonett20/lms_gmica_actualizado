<?php
if(isset($_GET['charge'])){
	$contador = 0;
	include_once('models/trayectoria_list.php');
	$trayectoria = new Trayectoria();
	$cargo = $trayectoria->consultaCargo($_GET['charge']);
	$lista_trayectorias = $trayectoria->consultaTrayectorias($_GET['charge']);
	$cursos_aprobados = $trayectoria->consultaCursosAprobados($_GET['charge']);
	unset($trayectoria);
}
if(isset($menu)){
	include_once('models/trayectoria_list.php');
	$trayectoria = new Trayectoria();
	$lista_trayectoriasAct = $trayectoria->consultaTrayectorias_Act();
	$mis_trayectorias = $trayectoria->consultaTrayectoriasUrs();
	//print_r($mis_trayectorias);
	unset($trayectoria);
}
?>
