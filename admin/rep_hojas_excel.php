<?php
include('src/seguridad.php');
$location = 'reporting';
$locData = true;
if(isset($_GET['start_date_day'])){
    include('controllers/rep_hojas.php');
}
/*echo('<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />');
//echo('<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />');
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Reporte_Asistencia_CuposIns.xls");
header ("Content-Transfer-Encoding: binary");*/
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_Hojas_de_ruta.csv');
if(isset($_GET['start_date_day'])){
    echo("CONCESIONARIO;DIRECCION;FECHA CREACION;DESCRIPCION;NOTA;FEEDBACK;FECHA CUMPLIMIENTO;OBJETIVO;ACCION;NOMBRE;DOCUMENTO;CODIGO;CURSO;PROFESOR;FECHA INICIAL;FECHA FINAL;SALA;NOTA FINAL;FECHA CALIFICACIoN;CURSO;DIAS CALIFICACION\n");
    if($cantidad_datos > 0){
        foreach ($datosHojas_all as $iID => $data) {
        	if(isset($data['curso'])){ $curso = $data['curso'];}else{$curso = ""; }
            echo(utf8_decode(strip_tags(str_replace('&nbsp;',' ',$data['dealer'].';'.$data['headquarter'].';'.$data['date_creation'].';'.$data['description'].';'.$data['score'].';'.$data['feedback'].';'.$data['fec_fulfillment'].';'.$data['target'].';'.$data['action'].';'.$data['first_name'].' '.$data['last_name'].';'.$data['identification'].';'.$data['newcode'].';'.$curso.';'.$data['first_prof'].' '.$data['last_prof'].';'.$data['start_date'].';'.$data['end_date'].';'.$data['living'].';'.$data['notaTotal'].';'.$data['fec_calificacion'].';'.$data['course'].';'.$data['difCalfDias']))."\n"));
        }
    }
}
?>
