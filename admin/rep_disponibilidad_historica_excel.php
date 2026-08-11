<?php
include('src/seguridad.php');
$location = 'reporting';
$locData = true;
if(isset($_GET['start_date_day'])){
    include('controllers/rep_disponibilidad_historica.php');
}
/*echo('<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />');
//echo('<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />');
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Reporte_Asistencia_CuposIns.xls");
header ("Content-Transfer-Encoding: binary");*/
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename='.$nombre_file);
if(isset($_GET['start_date_day'])){

    switch ( $_GET['rep'] ) {
        
        case 'detalle':
            echo("CODIGO;CURSO;ZONA;CONCESIONARIO;FECHA;FINAL;MAX;MIN;PROFESOR;LUGAR;USUARIO;CARGO;ESTADO\n");
            if( $cantidad_datos > 0 ){
                foreach ( $datosCursos_all as $iID => $data ) {
                    foreach ( $data['disponibilidad'] as $key => $value ) {
                        if( $value['dealer_id'] == $data['dealer_id'] ){
                            $asistencia = "";
                            foreach ($asistencia_all as $key => $asis ) {
                                if( $asis['user_id'] == $value['user_id'] && $asis['schedule_id'] == $data['schedule_id'] ){
                                    if( $asis['status_id'] == 2 ){
                                        $asistencia = "Asitió";
                                        break;
                                    }else{
                                        $asistencia = "No Asistió";
                                        break;
                                    }
                                }else{
                                    $asistencia = "Disponible";
                                }
                            }
                            $row = $data['newcode'].';'.$data['course'].';'.$data['zone'].';'.$data['dealer'].';'.$data['start_date'].';'.$data['end_date'].';'.$data['max_size'].';'.$data['min_size'].';';
                            $row .= $data['first_name'].' '.$data['last_name'].';'.$data['living'].';'.$value['first_name'].' '.$value['last_name'].';'.$value['charge'].';'.$asistencia;
                            echo(utf8_decode( $row )."\n");
                        }
                    }
                }
            }// fin if $cantidad_datos    
        break;

        case 'agrupado':
            echo("CODIGO;CURSO;ZONA;CONCESIONARIO;FECHA;FINAL;MAX;MIN;PROFESOR;LUGAR;INSCRITOS;ASISTENCIA;DISPONIBLES\n");
            if( $cantidad_datos > 0 ){
                foreach ( $datosCursos_all as $iID => $data ) {
                    $row = $data['newcode'].';'.$data['course'].';'.$data['zone'].';'.$data['dealer'].';'.$data['start_date'].';'.$data['end_date'].';'.$data['max_size'].';'.$data['min_size'].';';
                    $row .= $data['first_name'].' '.$data['last_name'].';'.$data['living'].';'.$data['inscriptions'].';'.$data['asistance'].';'.count($data['disponibilidad']);
                    echo(utf8_decode( $row )."\n");
                }
            }
        break;
        
    }//fin switch
}
