<?php
include_once('models/rep_sincalificar.php');
$cantidad_datos = 0;
$datosCursos_all = RepSinCalificar::consultaDatosAll();
$cantidad_datos = count($datosCursos_all);
