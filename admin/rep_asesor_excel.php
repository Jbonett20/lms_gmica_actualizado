<?php
include('src/seguridad.php');
$location = 'reporting';
$locData = true;
if(isset($_GET['start_date_day'])){
    include('controllers/rep_asesor.php');
}
/*echo('<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />');
//echo('<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />');
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Reporte_Asistencia_CuposIns.xls");
header ("Content-Transfer-Encoding: binary");*/
if( isset($_GET['opcn']) ){
    switch ( $_GET['opcn'] ) {
        case 'rep':
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=Reporte_asesor_estrategico.csv');
            if(isset($_GET['start_date_day'])){
                echo("ZONA;CONCESIONARIO;SEDE;NOMBRE;IDENTIFICACION;TRAYECTORIA;SECCION;FECHA NAVEGACION;ELEMENTO;CATEGORIA;TIEMPO\n");
                if($cantidad_datos > 0){
                    foreach ($SeccionesDatosCcs as $iID => $data) {
                        echo(utf8_decode($data['zone'].';'.$data['dealer'].';'.$data['headquarter'].';'.$data['first_name'].' '.$data['last_name'].';'.$data['identification'].';'.$data['charge'].';'.$secc_list[ $data['section'] ].';'.$data['date_navigation'].';'.$data['argument'].';'.$data['argument_cat'].';'.number_format($data['time_navigation']/60,2))."\n");
                    }
                }
            }
        break;

        case 'audio':
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=Reporte_audio_libros.csv');
            if(isset($_GET['start_date_day'])){
                echo("ZONA;CONCESIONARIO;SEDE;NOMBRE;IDENTIFICACION;TRAYECTORIA;AUDIO;FECHA NAVEGACION\n");
                if( count($datosAudios) > 0){
                    foreach ($datosAudios as $iID => $data) {
                        echo(utf8_decode($data['zone'].';'.$data['dealer'].';'.$data['headquarter'].';'.$data['first_name'].' '.$data['last_name'].';'.$data['identification'].';'.$data['charge'].';'.$data['name'].';'.$data['date_edition'])."\n");
                    }
                }
            }
        break;

    }
}
