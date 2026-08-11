<?php
$charge_user = "";
@session_start();
if(isset($_SESSION['idUsuario'])&&(isset($_GET['opcn']))&&($_GET['opcn']=='editar')){
	$IdUsuario = $_SESSION['idUsuario'];
	include_once(__DIR__ . '/../models/usuarios.php');
	$usuario_Class = new Usuarios();
	$datosUsuario = $usuario_Class->consultaDatosUsuario($IdUsuario);
	unset($usuario_Class);
}
if(isset($_POST['opcn'])){
	//operaciones con los datos
	if($_POST['opcn']=="editar"){
		include_once(__DIR__ . '/../models/usuarios.php');
		$usuario_Class = new Usuarios();
		$education = isset($_POST['education']) ? $_POST['education'] : 'Profesional';
		$resultado = $usuario_Class->actualizaUsuario_par($_POST['first_name'],$_POST['last_name'],$_POST['date_birthday'],$_POST['user_id'],$_POST['email'],$_POST['phone'],$_POST['date_startgm'],$_POST['gender'],$education,$_POST['pais']);
		if($resultado){
			 echo json_encode(["resultado" => "SI"]);
		 }else{
			 echo json_encode(["resultado" => "NO"]);
		 }
		
		unset($usuario_Class);
	}

}
if(isset($_POST['accion']) && $_POST['accion']=="check_update"){

    include_once(__DIR__ . '/../models/usuarios.php');

    $usuario_Class = new Usuarios();

    $banner_id = $_POST['banner_id'];
    $user_id   = $_POST['user_id'];

    $resultado = $usuario_Class->insertCheckBanner($banner_id, $user_id);

    if($resultado){
        echo json_encode(["response" => "SI"]);
    }else{
        echo json_encode(["response" => "NO"]);
    }

    unset($usuario_Class);
}