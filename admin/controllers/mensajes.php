<?php
$cantidadTotal = 0;
$cantidadRemitentes = 0;
$cantidadDestinatarios = 0;
$idPer_sel = 0;
if(isset($_POST['opcn'])&&$_POST['opcn']=="NewMsg"){
	include('../models/mensajes.php');
	$mensaje_Class = new Mensajes();
	if($_POST['opcn']=="NewMsg"){
		$result_crear = $mensaje_Class->crearMensaje('js',$_POST['user_newMsg'],$_POST['MensajeTxt']);
		if($result_crear>0){
			echo('{"resultado":"SI"}');
		}else{
			echo('{"resultado":"NO"}');
		}
	}
}else{
	$js = '';
	if(isset($Var_Not)){
		include('../models/mensajes.php');
		$js = 'js';
	}else{
		include('models/mensajes.php');
		$js = '';
	}
	$mensaje_Class = new Mensajes();
	$cantidad_mensajes = $mensaje_Class->consultaCantidadMensajes($js,1);
	//$cantidad_notificaciones = $mensaje_Class->consultaCantidadMensajes($js,2);
	//$Data_Notificaciones = $mensaje_Class->consultaMensajes($js,2);
	$Data_Mensajes = $mensaje_Class->consultaMensajes($js,1);
	if(isset($detail_msg)&&$detail_msg=="SI"){
		$cantidadTotal = $mensaje_Class->consultaCantidadTotal($js);
		$cantidadRemitentes = $mensaje_Class->consultaCantidadRemitentes($js);
		$cantidadDestinatarios = $mensaje_Class->consultaCantidadDestinatarios($js);
		$listadoPersonas = $mensaje_Class->consultaPersonas($js);
		$listadosUsuarios = $mensaje_Class->consultaUsrAct($js);
		if(isset($idPersona)&&$idPersona>0){
			$idPer_sel = $idPersona;
			$name_per = $nomPersona;
		}else{
			if(isset($listadoPersonas[0])){
				$idPer_sel = $listadoPersonas[0]['user_id'];
				$name_per = $listadoPersonas[0]['first_name'].' '.$listadoPersonas[0]['last_name'];
			}
		}
		$mensajes_Persona = $mensaje_Class->ConsultaMensajesDetail($js,$idPer_sel);
		$lectura_Mensajes = $mensaje_Class->LecturaMensajes($js,$idPer_sel);
	}
}

$cantidad_notificaciones = 0;
//$Data_Mensajes = array();

/*include_once('models/asignaciones.php');
$CalificacionesNot_Class = new Calificaciones();*/
if(!isset($_POST['opcn'])){
	include_once('models/usuarios.php');
	if(!isset($usuario_Class)){
		$usuario_Class = new Usuarios();
	}
	if(isset($_SESSION['idUsuario'])){
		$Cargo_user = $usuario_Class->consultaDatosCargos($_SESSION['idUsuario']);
	}else{
		$Cargo_user = $usuario_Class->consultaDatosCargos(0);
	}
	
	$cargos_id = "0";
	foreach ($Cargo_user as $key => $Data_Cargos) {
		$cargos_id .= ",".$Data_Cargos['charge_id'];
	}
	unset($usuario_Class);
	$Data_Notificaciones = $mensaje_Class->ConsultaCircularesJSL($cargos_id);
	$cantidad_notificaciones = count($Data_Notificaciones);
}
//
/*
$data_user = $usuario_Class->consultaDatosUsuario($_SESSION['idUsuario']);
$charge_user = $usuario_Class->consultaDatosCargos($_SESSION['idUsuario']);
$rol_user = $usuario_Class->consultaDatosRoles($_SESSION['idUsuario']);


$datosUsuarios = $usuario_Class->consultaDatosUsuariosIndex();

$Cant_CursosTomados = $usuario_Class->consultaCantidadTomados();
$Datos_CursosTomados = $usuario_Class->consultaTomados();


$Datos_CA_Inscrito = $usuario_Class->consulta_CA_Inscrito();
$CantDatos_CA_Inscrito = $usuario_Class->consulta_CA_Inscrito_Cant();
$Datos_CA_Disponible = $usuario_Class->consulta_CA_Disponible();
$CantDatos_CA_Disponible = $usuario_Class->consulta_CA_Disponible_Cant();
$Datos_CT_Inscrito = $usuario_Class->consulta_CT_Inscrito();
$CantDatos_CT_Inscrito = $usuario_Class->consulta_CT_Inscrito_Cant();
$Datos_CT_Disponible = $usuario_Class->consulta_CT_Disponible();
$CantDatos_CT_Disponible = $usuario_Class->consulta_CT_Disponible_Cant();*/
unset($mensaje_Class);