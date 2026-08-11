<?php
include('src/seguridad.php');
$location = 'reporting';
$locData = true;
if(isset($_GET['start_date_day'])){
    include('controllers/rep_prestamos.php');
}
//echo('<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />');
/*header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Reporte_Prestamos.xls");
header ("Content-Transfer-Encoding: binary");*/
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_Asistencia_CuposIns.csv');

if(isset($_GET['start_date_day'])){
    echo("CONCESIONARIO;SEDE;SALON;DIRECCION;CIUDAD;PRESTAMOS;CODIGO;CURSO;PROFESOR;INICIO;FIN;CUPOS;INSCRIPCIONES;\n");
    if($cantidad_datos > 0){ 
        foreach ($datosCursos_all as $iID => $data) { 
            if(isset($data['detail'])){
                foreach ($data['detail'] as $iID => $dataDetail) {
                    echo(utf8_decode($data['dealer'].';'.$data['headquarter'].';'.$data['living'].';'.$data['address'].';'.$data['city'].';'.$data['cantidad'].';'.$dataDetail['newcode'].';'.$dataDetail['course'].';'.$dataDetail['first_name'].' '.$dataDetail['last_name'].';'.$dataDetail['start_date'].';'.$dataDetail['end_date'].';'.$dataDetail['min_size'].';'.$dataDetail['inscriptions']."\n"));
                }
            }
        }
    }
}