<?php
include_once('models/listado_estudiantes.php');
$datosUsurios = new datosUsurios();
$charge_active = $datosUsurios->consultaAllDatosCargos('','1');
$listadosNiveles = $datosUsurios->consultaNiveles('');
unset($datosUsurios); 