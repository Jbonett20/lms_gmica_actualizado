<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
/* header('location: ./admin'); */
@session_start();
//log de salida
include('../models/usuarios.php');
$usuario_Class = new Usuarios();
// Verificar si existe idUsuario antes de registrar log
	if (!empty($_SESSION['idUsuario'])) {
		$cant_user = $usuario_Class->registraLogSalida($_SESSION['idUsuario'], 'Salió del sistema');
	}
//log de salida
unset($_SESSION['NameUsuario']);
unset($_SESSION['idUsuario']);
unset($_SESSION['id_rol']);
unset($_SESSION['rol']);
unset($_SESSION['imagen']);
unset($_SESSION['eMailUsuario']);
unset($_SESSION['id_evaluacion']);
unset($_SESSION['name_evaluacion']);
unset($_SESSION['dealer_id']);
unset($_SESSION['dealer']);

unset($_SESSION['_EncSat_ResultId']);
unset($_SESSION['_EncSat_Name']);
unset($_SESSION['_EncSat_Date']);
unset($_SESSION['_EncSat_Score']);
unset($_SESSION['_EncSat_Teach']);
unset($_SESSION['_EncSat_FecSt']);
unset($_SESSION['_EncSat_Type']);

unset($_SESSION['_EvalCour_id_evaluacion']);
unset($_SESSION['_EvalCour_ResultId']);
unset($_SESSION['_EvalCour_Name']);
unset($_SESSION['_EvalCour_Date']);
unset($_SESSION['_EvalCour_Score']);

unset($_SESSION['_EnCarg_ReviewId']);
unset($_SESSION['_EnCarg_Name']);
unset($_SESSION['_EnCarg_Date']);
unset($_SESSION['_EnCarg_Desc']);
session_unset();
session_destroy();
$_SESSION = [];

//se egrega para redireccionar si nohay sesion activa
if (!isset($_SESSION['idUsuario'])) {
    header("Location: ../login");
    exit();
}
/* header("location: ../login"); */
