<?php
include('src/seguridad.php');
$location = 'reporting';
$locData = true;
if(isset($_GET['start_date_day'])){
    include('controllers/rep_trayectorias.php');
}
//echo('<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />');
/*header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Reporte_Navegacion.xls");
header ("Content-Transfer-Encoding: binary");*/
  
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Reporte_trayectorias.csv');

if(isset($_GET['start_date_day'])){
    


   // if($cantidad_datos > 0){ 

        foreach ($trayectorias_all as $key => $DatosListos) {
            if (isset($DatosListos['Details'])) {
            /*$fin = (count($DatosListos['Details'])*0.10);
            $i=0;*/$contador=1;

           echo("Trayectoria;Cantidad;No;Identificacion;Nombre;Concesionario;Sede;Catn Cursos;Promedio de notas\n");
          $cantidad = round(count($DatosListos['Details'])*0.10);
        foreach ($DatosListos['Details'] as $key => $DatosDetalle) {
                if ($DatosDetalle['promedio']<75) {
                    continue;
                }
                
            echo(utf8_decode($DatosListos['charge'].";".$cantidad.";".$contador.";".$DatosDetalle['identification'].";".$DatosDetalle['first_name']." ".$DatosDetalle['last_name'].";".$DatosDetalle['dealer'].";".$DatosDetalle['headquarter'].";".$DatosDetalle['cantidad_curso'].";".round($DatosDetalle['promedio'],1)."\n"));                               
            // echo(utf8_decode($data['dealer'].";".$data['headquarter'].";".$data['first_name'].";".$data['last_name'].";".$data['identification'].";".$charge.";".$telefonos.";".$emai_p.";".$Section.";".$data['date_navigation'].";".$timeNavigation."\n"));
            $contador++;
            }
            unset($DatosDetalle);
            echo "\n\n\n\n";
        }
        
    }
 } 

//}?>

