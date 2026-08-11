<?php
include('../config/config.php');
include_once('../config/helpers_security.php');
@session_start();
if (!isset($_SESSION['NameUsuario'])) {
	$link =  $_SERVER['REQUEST_URI'];
	$escaped_link = htmlspecialchars($link, ENT_QUOTES, 'UTF-8');
	$_SESSION['url_solicitada'] = $escaped_link;
	header("location: login");
} elseif (!isset($_SESSION['idUsuario'])) {
	header("location: login");
} else {
	date_default_timezone_set('America/Bogota');
	$NOW_data = date("Y-m-d") . " " . (date("H")) . ":" . date("i:s");
	$fechaGuardada = $_SESSION["ultimoAcceso"];
	$ahora = date("Y-n-j H:i:s");
	$tiempo_transcurrido = (strtotime($ahora) - strtotime($fechaGuardada));
	include_once('models/encuestas_pendientes.php');
	$encuesta = Encuestas_pendientes::getEncuestasPendientes();
	if (is_array($encuesta)) {
		$url = explode('/', $_SERVER['REQUEST_URI']);
		if (end($url) != 'encuesta_pendiente.php') {
			header("location: encuesta_pendiente.php");
		}
	}
	if ($tiempo_transcurrido >= 7200) {
		session_destroy();
		header("Location: src/salir.php");
		exit();
	} else {
		$_SESSION["ultimoAcceso"] = $ahora;
	}
}

function Fcn_TieneRol($level)
{
	$retorna = false;
	if (isset($_SESSION['id_rol'])) {
		$roles = $_SESSION['id_rol'];
		foreach ($roles as $key => $value) {
			if ($value['nivel'] == $level) {
				$retorna = true;
			}
		}
	} else {
		header("location: login");
	}
	return $retorna;
};

function Fcn_TieneCargo($charge_usr, $charge_sel)
{
	$retorna = false;
	foreach ($charge_usr as $key => $value) {
		if ($value['charge_id'] == $charge_sel) {
			$retorna = true;
		}
	}
	return $retorna;
};

function Fcn_TieneRolValue($NecesaryRol)
{
	$retorna = false;
	if (isset($_SESSION['id_rol'])) {
		$roles = $_SESSION['id_rol'];
		foreach ($roles as $key => $value) {
			if ($value['rol_id'] == $NecesaryRol) {
				$retorna = true;
			}
		}
	} else {
		header("location: login");
	}
	return $retorna;
};
$_SentinelColaborador = Fcn_TieneRolValue(8);
$_SentinelAdmin = Fcn_TieneRolValue(9);
$_SentinelGarantias = Fcn_TieneRolValue(10);
$_SentinelCalidad = Fcn_TieneRolValue(11);
$_GteConcesionario = Fcn_TieneRolValue(12);

if ($_SentinelAdmin) {
	$_SESSION['SentinelData'] = 'Admin';
} else if ($_SentinelColaborador) {
	$_SESSION['SentinelData'] = 'Colab';
} else if ($_SentinelGarantias) {
	$_SESSION['SentinelData'] = 'Garantias';
} else if ($_SentinelCalidad) {
	$_SESSION['SentinelData'] = 'Calidad';
}

function GetMes($month)
{
	if ($month == 1) {
		return "Ene";
	} elseif ($month == 2) {
		return "Feb";
	} elseif ($month == 3) {
		return "Mar";
	} elseif ($month == 4) {
		return "Abr";
	} elseif ($month == 5) {
		return "May";
	} elseif ($month == 6) {
		return "Jun";
	} elseif ($month == 7) {
		return "Jul";
	} elseif ($month == 8) {
		return "Ago";
	} elseif ($month == 9) {
		return "Sep";
	} elseif ($month == 10) {
		return "Oct";
	} elseif ($month == 11) {
		return "Nov";
	} elseif ($month == 12) {
		return "Dic";
	}
}
function ContieneVal($comparar, $lista)
{
	$retorna = false;
	$listaValores = explode(',', $lista);
	foreach ($listaValores as $Valor) {
		if ($retorna == false && $comparar == $Valor) {
			$retorna = true;
		}
	}
	return $retorna;
}
