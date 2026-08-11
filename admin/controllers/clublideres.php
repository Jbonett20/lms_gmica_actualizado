<?php
include_once('models/clublideres.php');
$Clubes_Class = new Clubes();
if(isset($_POST['opcn'])){
	if($_POST['opcn']=="redimir"){
		$resultado_REDENCION = $Clubes_Class->RedimirPremio($_POST['clubproduct_id'],$_POST['talla']);
	}
}
$ClubMisDatos = $Clubes_Class->consultaDatos();
$consultaProductos = $Clubes_Class->consultaProductos();
$listadoProductos = $Clubes_Class->consultaProductosDet();
$ProductosRedimidos = $Clubes_Class->consultaMisProductos();

// $grupo = "GRUPO A";
$grupo = isset( $ClubMisDatos['group_file'] ) ? $ClubMisDatos['group_file'] : 'NO REGISTRADO';
$mes = 4;//intval(date('m'));
unset($Clubes_Class);
