<?php
include_once('models/rep_general.php');
$Generales_Class = new RepGeneralesClass();
$cantidad_datos = 0;

include('models/usuarios.php');
$usuario_Class = new Usuarios();
$charge_active = $usuario_Class->consultaAllDatosCargos('','1');
$empresas_active =$usuario_Class->consultaAllEmpresas('','1');
$charges_coordi =$usuario_Class->consultaCargosCoo('','1');
$users = $usuario_Class->users('','1');
$countries =$usuario_Class->consultaCountries('','1');
unset($usuario_Class); 
 //$_POST['end_date_day'] = "2024-04-01"; 
// $_POST['cargos'] = [2];

if(isset($_POST['end_date_day'])){

//nuevo 
$dealer_ids = isset($_POST['dealer_id']) ? $_POST['dealer_id'] : [];
$countries = isset($_POST['countries']) ? $_POST['countries'] : [];
$allDealersSelected = in_array("", $dealer_ids);
$allCountriesSelected = in_array("", $countries);
if ($allDealersSelected) {
    if (count($dealer_ids) > 1) {
        $dealer_ids = array_filter($dealer_ids, function($id) {
            return $id !== "";
        });
    }
}

if ($allCountriesSelected) {

    if (count($countries) > 1) {
        $countries = array_filter($countries, function($id) {
            return $id !== "";
        });
    }
}

// Convierte a string o usa 0 si está vacío
$dealer_ids = !empty($dealer_ids) ? implode(",", $dealer_ids) : 0;
$countries = !empty($countries) ? implode(",", $countries) : 0;

    
	$cargos_id = isset($_POST['cargos']) ?  $_POST['cargos'][0] : 0;
    $UsuariosActivos = $Generales_Class->consultaUsuariosRepGeneral($_POST['end_date_day'], $cargos_id, $dealer_ids,$countries);
    $TrayectoriasCursos = $Generales_Class->consultaTrayectorias($cargos_id);
    $canCursos = $Generales_Class->consultaCursosNivelesRepGeneral($cargos_id);
	
}
unset($Generales_Class);