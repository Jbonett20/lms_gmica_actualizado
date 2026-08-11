<?php 
include('src/seguridad.php');
include('controllers/lista_asistencia.php');
?>
<page class="back">
    <style type="text/css">

    	table.tableizer-table {
    		font-size: 11px;
    		border: 1px solid #CCC;
    		font-family: Arial, Helvetica, sans-serif;
    	}
    	.tableizer-table td {
    		border: 1px solid #CCC;
    	}
    	.tableizer-table th {
    		background-color: #FFFFFF;
    		color: #000000;
    		font-weight: bold;
    		border: 1px solid #CCC;
    	}
    </style>
    <table class="tableizer-table" >
        <thead border = "1">
              <tr><th colspan="10" scope="col" align="center"><h1>LISTADO DE NOTAS</h1></th></tr>
            <tr> 
                <!--<th colspan="" scope="col"><img src="https://www.isuzu.autotrainacademy.com/assets/images/distinciones/default.png" style="width: 200px;  float: left;"></th>-->
                <th colspan="5" scope="col" align="center"><h2>CURSO: <?php echo strtoupper($dato_sesion['course']); ?></h2></th>
                <!-- <th colspan="3" scope="col" align="left">Empresa: <?php echo($dato_sesion['dealer']); ?></th> -->
                <th colspan="5" scope="col" align="center"><h2>LUGAR: <?php echo strtoupper($dato_sesion['living']); ?></h2></th>
            </tr>
            <tr>
                <!-- <th colspan="" scope="col" align="left"></th> -->
                <th colspan="4" scope="col" align="center"><h3>INSTRUCTOR: <?php echo strtoupper($dato_sesion['first_name'].' '.$dato_sesion['last_name']); ?></h3></th>
                <th colspan="3" align="center"><h3>CIUDAD: <?php echo strtoupper($dato_sesion['area']); ?></h3></th>
                <!--<th scope="col" align="left"><?php echo(substr($dato_sesion['start_date'], 0, 4)); ?></th>-->
                <!--<th scope="col" align="left"><?php echo(substr($dato_sesion['start_date'], 5, 2)); ?></th>-->
                <!--<th scope="col" align="left"><?php echo(substr($dato_sesion['start_date'], 8, 2)); ?></th>-->
                <th colspan="3" scope="col" align="center"><h3>NUMERO DE HOJA: 1</h3></th>
            </tr>
            <tr bgcolor="#b0b0b0" >
                <td align="center" WIDTH="30"><h4>No.</h4></td>
                <td align="center" WIDTH="150"><h4>NOMBRE Y APELLIDO</h4></td>
                <td align="center" WIDTH="140"><h4>#IDENTIFICACIÓN</h4></td>
                <td align="center" WIDTH="260"><h4>ESPECIALIDAD Y CARGO</h4></td>
                <td align="center" WIDTH="180"><h4>SEDE</h4></td>
                <td align="center" WIDTH="50"><h4>AÑO</h4></td>
                <td align="center" WIDTH="50" ><h4>MES</h4></td>
                <td align="center" WIDTH="50"><h4> DIA</h4></td>
                <td align="center" WIDTH="40"><h4>NOTA</h4></td>
                <td align="center" WIDTH="130" ><h4>FIRMA</h4></td>
            </tr>
        </thead>
        <tbody>
            <?php if(count($datosInvitaciones) > 0){
                   
                    $var_ids = 0;
                    foreach ($datosInvitaciones as $iID => $data) {
                          
                    $var_ids++; ?>
            <tr>
                <td height="30" align="center"><h4><?php echo($var_ids); ?></h4></td>
                <td height="30" align="center"><h4><?php echo strtoupper($data['first_name'].' '.$data['last_name']); ?></h4></td>
                <td height="30" align="center"><h4><?php echo($data['identification']); ?></h4></td>
                <td height="30" align="center"><h4><?php foreach ($data['Cargos'] as $iID => $data_cargos) { echo strtoupper($data_cargos['charge'].'<br>'); } ?> </h4></td>
                <td height="30" align="center"><h4><?php echo strtoupper($data['headquarter']); ?></h4></td>
                <td height="30" align="center"><h4><?php echo(substr($dato_sesion['start_date'], 0, 4)); ?></h4></td>
                <td height="30" align="center"><h4><?php echo(substr($dato_sesion['start_date'], 5, 2)); ?></h4></td>
                <td height="30" align="center"><h4><?php echo(substr($dato_sesion['start_date'], 8, 2)); ?></h4></td>
                <td height="30" align="center"><h4><?php foreach ($data['Califica_Historico'] as $iNota => $data_notas) { echo($data_notas['score'].'<br>'); } ?> </h4></td>
                <td></td>
            </tr>
            <?php }
                    }else{ ?>
                        <tr>
                            <td height="30" colspan="10">No hay Alumnos inscrtos para esta sesión</td>
                        </tr>
                    <?php } ?>
        </tbody>
    </table>
</page>