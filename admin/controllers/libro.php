<?php
if(isset($_GET['id'])){
  include_once('models/libro.php');
	$Libros_Class = new Libros();
  $datoLibro = $Libros_Class->consultaLibro($_GET['id'],"");
  unset($Libros_Class);
}
