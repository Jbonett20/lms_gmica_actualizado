<?php
include('src/seguridad.php');
$location = 'reporting';
$locData = true;
if(isset($_GET['start_date_day'])){
    //$_POST['review_id'] = $_GET['review_id'];
    $_POST['start_date_day'] = $_GET['start_date_day'];
    $_POST['end_date_day'] = $_GET['end_date_day'];
    include('controllers/rep_encuesta_ife.php');
}
//echo('<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />');
//header("Content-Type: application/vnd.ms-excel; charset=utf-8");
//header("Content-Disposition: attachment; filename=Reporte_Encuesta.xls");
//header ("Content-Transfer-Encoding: binary");
if(isset($_GET['start_date_day'])){
    ?>
    <table>
        <!-- Table heading -->
        <thead>
            <tr>
                <th data-hide="phone,tablet">PREGUNTA</th>
                <th data-hide="phone,tablet">MES</th>
                <th data-hide="phone,tablet">AÑO</th>
                <th data-hide="phone,tablet">CALIFICACIÓN</th>
                <th data-hide="phone,tablet">CANTIDAD</th>
            </tr>
        </thead>
        <!-- // Table heading END -->
        <tbody>
            <?php 
                    if($cantidad_datos > 0){ 
                        foreach ($datosCursos_all as $iID => $data) { ?>
                    <tr>
                        <td><?php echo($data['question']); ?></td>
                        <td><?php echo($data['MES']); ?></td>
                        <td><?php echo($data['ANO']); ?></td>
                        <td><?php echo($data['answer']); ?></td>
                        <td><?php echo($data['cantidad']); ?></td>
                    </tr>
                <?php } } ?>
        </tbody>
    </table>
<?php } ?>