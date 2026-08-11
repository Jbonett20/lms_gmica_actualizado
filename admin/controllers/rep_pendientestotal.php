<?php
include_once('models/rep_pendientestotal.php');
$PendientesCursos_Class = new RepPendientesCursos();
$datosCursos_all = $PendientesCursos_Class->consultaDatosAll();
$cantidad_datos = count($datosCursos_all);
unset($PendientesCursos_Class);