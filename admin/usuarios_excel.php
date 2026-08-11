<?php
include('src/seguridad.php');
include_once('models/usuarios.php');
$usuario_Class_d = new Usuarios();
$datosUsuarios_Down = $usuario_Class_d->consultaDatosUsuarios_Down();

// Headers correctos para CSV en UTF-8
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Usuarios_AutoTrain.csv');

// IMPORTANTE: Esto le dice a Excel que el archivo viene en UTF-8 real
echo "\xEF\xBB\xBF"; 

echo("user_id;ID;APELLIDOS;NOMBRES;PERFIL;PAIS;EMPRESA;ZONA;SEDE;TRAYECTORIA;CATEGORIA;EMAIL;TELEFONO;NACIMIENTO;EDAD;GENERO;ESTADO;ACTUALIZADO;INGRESO LUDUS\n");

foreach ($datosUsuarios_Down as $iID => $aInfo_Data) {
    if($aInfo_Data['status_id']==1){
        $val_estado = 'Activo';
    }else{
        $val_estado = 'Inactivo';
    }
    
    $gender = 'No Definido';
    if($aInfo_Data['gender']=='1'){
        $gender = 'Masculino';
    }else if($aInfo_Data['gender']=='2'){
        $gender = 'Femenino';
    }

    $cargos_det = "";
    foreach ($aInfo_Data['cargos'] as $iID => $aCarg) {
        $cargos_det .= $aCarg['charge']." - ";
    }
    $cargos_det = substr($cargos_det, 0, -3);

    // SOLUCIÓN AL PROBLEMA DE LA IMAGEN:
    // utf8_decode arregla el "RegiÃ³n" convirtiéndolo de vuelta a "Región" de manera limpia
    $zona_limpia = utf8_decode($aInfo_Data['zone']); 
    
    // Si quedan caracteres extraños muy específicos como el de O'Higgins (Oâ€™Higgins), los normalizamos manualmente:
    $zona_limpia = str_replace('â€™', "'", $zona_limpia);

    $zona = '"' . str_replace('"', '""', $zona_limpia) . '"';
    $identification = '"' . str_replace('"', '""', $aInfo_Data['identification']) . '"';
    $categoria = isset($aInfo_Data['cargos'][0]['category']) ? $aInfo_Data['cargos'][0]['category'] : "" ;
    
    echo($aInfo_Data['user_id'].";".$identification.";".trim($aInfo_Data['last_name']).";".trim($aInfo_Data['first_name'])." ;".trim($aInfo_Data['rol']).";".$aInfo_Data['regions']."; " . $aInfo_Data['dealer'].";".$zona.";".$aInfo_Data['headquarter'].";".$cargos_det.";".$categoria.";".str_replace(';', ',', $aInfo_Data['email']).";".$aInfo_Data['phone'].";".$aInfo_Data['date_birthday'].";".$aInfo_Data['edad'].";".$gender.";".$val_estado.";".$aInfo_Data['date_edition'].";".$aInfo_Data['date_creation']."\n");
}
?>