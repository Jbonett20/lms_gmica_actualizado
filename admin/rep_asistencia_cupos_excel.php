<?php
include('src/seguridad.php');
$location = 'reporting';
$locData = true;
if(isset($_GET['start_date_day'])){
    include('controllers/rep_asistencia_cupos.php');
}
/*echo('<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />');
//echo('<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />');
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Reporte_Asistencia_CuposIns.xls");
header ("Content-Transfer-Encoding: binary");*/
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_Asistencia_CuposIns.csv');
if(isset($_GET['start_date_day'])){
    echo("CODIGO;CURSO;CONCESIONARIO;FECHA;FINAL;LUGAR;PROFESOR;CUPO MAX;CUPO MIN;INSCRITOS;ASISTIERON;NOASISTIERON\n");
    if($cantidad_datos > 0){
        foreach ($datosCursos_all as $iID => $data) {
          $_asis = 0;
          $_noasis = 0;
          if(isset($data['Siconfig'][0]['asistencias'])){
            $_asis = $data['Siconfig'][0]['asistencias'];
          }
          if(isset($data['Noconfig'][0]['noasistencias'])){
            $_noasis = $data['Noconfig'][0]['noasistencias'];
          }
          echo(utf8_decode($data['newcode'].';'.$data['course'].';'.$data['dealer'].';'.$data['start_date'].';'.$data['end_date'].';'.$data['living'].';'.$data['first_name'].' '.$data['last_name'].';'.$data['max_size'].';'.$data['min_size'].';'.$data['inscriptions'].';'.$_asis.';'.$_noasis)."\n");
        }
    }
}
