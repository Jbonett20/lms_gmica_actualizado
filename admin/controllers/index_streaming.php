<?php
include('../models/usuarios.php');
$usuario_Class = new Usuarios();
if(isset($_POST['opcn']) && $_POST['opcn']=="CantConectados"){
	$cant_conectados = $usuario_Class->consultaConectados();
	echo('{"cantidad":"'.$cant_conectados['cant'].'"}');
}
unset($usuario_Class);