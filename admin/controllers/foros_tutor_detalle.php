<?php

if (isset($_POST['opcn'])) {
	include_once('../models/foros_tutor_detalle.php');
	$foro_class = new foro();
	if ($_POST['opcn'] == 'consultar_trayectorias') {
		$resultado = $foro_class->consultar_trayectorias();
		echo  json_encode($resultado);
	}
	if ($_POST['opcn'] == 'consultar_paises') {
		include_once('../models/reporte_asistencia.php');
		$obj = new ReporteAsistencia();
		$paises = $obj->getPaises(); 
		echo json_encode($paises);
	}

	if ($_POST['opcn'] == 'consultar_perfiles') {
		$resultado = $foro_class->consultar_perfiles();
		echo json_encode($resultado);
	}
	if ($_POST['opcn'] == 'crear_hilo') {
		$resultado = $foro_class->crear_hilo($_POST);
		echo json_encode($resultado);
	}
	if ($_POST['opcn'] == 'consultar_hilo') {
		$id_trayectorias = $foro_class->consultarCargos();
		$resultado = $foro_class->consultar_hilo($id_trayectorias);
		echo json_encode($resultado);
	}
	if ($_POST['opcn'] == 'consultar_chatforo') {
		$partes = parse_url($_SERVER['HTTP_REFERER']);
		parse_str($partes['query'], $vars);
		$foro_id = $vars['foro_id'];
		// print_r($foro_id);
		// return;
		$resultado = $foro_class->consultar_chatforo($foro_id);
		echo json_encode($resultado);
	}
	if ($_POST['opcn'] == 'enviar_message') {
		$partes = parse_url($_SERVER['HTTP_REFERER']);
		parse_str($partes['query'], $vars);
		$_POST['id_foro'] = $vars['foro_id'];
		$resultado = $foro_class->enviar_message($_POST);
		echo json_encode($resultado);
	}
	if ($_POST['opcn'] == 'consultar_mensajes') {
		$partes = parse_url($_SERVER['HTTP_REFERER']);
		parse_str($partes['query'], $vars);
		$foro_id = $vars['foro_id'];
		$resultado = $foro_class->consultar_mensajes($foro_id);
		echo json_encode($resultado);
	}
	if ($_POST['opcn'] == 'comentarMensaje') {
		$partes = parse_url($_SERVER['HTTP_REFERER']);
		parse_str($partes['query'], $vars);
		$forochat_id = $_POST['forochat_id'];
		$comentario = $_POST['comentario'];
		$resultado = $foro_class->comentarmensajes($forochat_id, $comentario);
		echo json_encode($resultado);
	}
	if ($_POST['opcn'] == 'obtenerComentarios') {
		$partes = parse_url($_SERVER['HTTP_REFERER']);
		parse_str($partes['query'], $vars);
		$forochat_id = $_POST['forochatId'];
		$resultado = $foro_class->obtenerComentarios($forochat_id);
		echo json_encode($resultado);
	}
	if ($_POST['opcn'] == 'consult_hilo_forid') {
		//print_r($_POST['foro_id']);
		$resultado = $foro_class->consult_hilo_forid($_POST['foro_id']);
		/* 	echo '<pre>';
					print_r($resultado);
					echo '<pre>'; */
		echo json_encode($resultado);
	}
	if ($_POST['opcn'] == 'editar_hilo') {
		$respuesta = $foro_class->editar_Hilo($_POST);
		echo json_encode($respuesta);
	}
}
