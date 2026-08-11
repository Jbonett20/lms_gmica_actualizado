<?php
include('src/seguridad.php');
$location = 'reporting';
$locData = true;
if(isset($_GET['dealer_id'])){
    include('controllers/inf_salidas.php');
}
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=InformeSalidas.csv');
if(isset($_GET['dealer_id'])){
    echo("CONCESIONARIO;SEDE;ESPECIALIDAD;HORAS;SALIDAS\n");
    foreach ($datosCursos_all as $iID => $data) {
        echo(utf8_decode($data['dealer'].";".$data['headquarter'].";".$data['specialty'].";".$data['suma'].";".$data['salidas']."\n"));
    }
    ?>
<?php } ?>