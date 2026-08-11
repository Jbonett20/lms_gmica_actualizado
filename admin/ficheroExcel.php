<?php

//print_r($_POST);

$imprimir = '';

if(isset($_POST['datos_tabla'])){

	$imprimir = $_POST['datos_tabla'];
	//$nombre_tabla = 'Tabla_sentinel';
	$nombre_tabla = $_POST['nombre_archivo'];
}

header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=".$nombre_tabla.".xls");
header("Pragma: no-cache");
header("Expires: 0");


//Remplazar los puntos por comas , en la variable imprimir que trae la tabla
$tabla = str_replace ( '.' , ',' , $imprimir);


// str_replace ( ',' , '' , $tabla2);

//Descargamos la tabla
echo utf8_decode($tabla);
//echo ($tabla);

?>