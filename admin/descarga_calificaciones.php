<?php include('src/seguridad.php'); ?>
<?php include('controllers/calificaciones.php');
$location = 'education';
$locData = true;
header("Content-Type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=ListaAsistencia.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<head>
	<style type="text/css">
		td{
			font-family: Arial, Helvetica, sans-serif;
			font-size: 12px;
			color: #000000;
			border: 1px solid black;
		}
		table{
			border: 0;
			border-collapse: collapse;
		}
		.EstiloHeader {
			font-family: Arial, Helvetica, sans-serif;
			font-size: 14px;
			color: #000000;
			font-weight: bold;
		}
		.fondo-tit{
			background-color: #e0e0e0;
			text-align: center;
		}
		.fondo-center{
			text-align: center;
		}
	</style>
</head>
<body>
<?php if( isset($cantidad_datos) ){ ?>
<table width="100%" border="1">
  <tbody>
    <tr><th colspan="10" scope="col" align="center"><h1>LISTADO DE NOTAS</h1></th></tr>
    <tr>
      <!-- <td rowspan="2" align="center" style="background-color: grey; height: 70px; min-height: 70px;"><img src="https://www.gmacademy.co/assets/images/gmacademy.png" style="width: 80px;height: 80px;"  alt="GM Academy Logo"></td> -->
      <!-- <td rowspan="2" align="center" style="background-color: grey;"><b>LISTA DE ASISTENCIA</b></td> -->
      <td colspan="5" align="center" style="background-color: grey;"><h2>CURSO: <strong><?php echo strtoupper(utf8_decode($dato_sesion['course'])); ?></strong></h2></td>
      <!-- <td colspan="3" align="center" style="background-color: grey;">CONCESIONARIO: <strong></strong></td> -->
      <td colspan="5" align="center" style="background-color: grey;"><h2>LUGAR: <strong><?php echo strtoupper(utf8_decode($dato_sesion['living'])); ?></strong></h2></td>
    </tr>
    <tr>
      <td colspan="4" align="center" style="background-color: grey;"><h3>INSTRUCTOR: <strong><?php echo strtoupper(utf8_decode($dato_sesion['first_name'].' '.$dato_sesion['last_name'])); ?></strong></h3></td>
      <td colspan="3" align="center" style="background-color: grey;"><h3>CIUDAD: <strong><?php echo strtoupper(utf8_decode($dato_sesion['area'])); ?></strong></h3></td>
      <!-- <td style="background-color: grey;"><strong><?php echo substr($dato_sesion['start_date'], 0, 4); ?></td> -->
      <!-- <td style="background-color: grey;"><strong><?php echo substr($dato_sesion['start_date'], 5, 2); ?></strong></td> -->
      <!-- <td style="background-color: grey;"><strong><?php echo substr($dato_sesion['start_date'], 8, 2); ?></strong></td> -->
      <td style="background-color: grey;" align="center" colspan="3"><h3>NUMERO DE HOJA: <strong>1</strong></h3></td>
    </tr>
    <tr>
      <td style="background-color: lightgrey;" align="center" whit="50"><h2><strong>No.</strong></h2></td>
      <td style="background-color: lightgrey;" align="center" whit="200"><h2><strong>NOMBRE Y APELLIDO</strong></h2></td>
      <td style="background-color: lightgrey;" align="center" whit="150"><h2><strong>No. IDENTIFICACIÓN</strong></h2></td>
      <!-- <td style="background-color: lightgrey;" align="center"><strong>E-MAIL</strong></td> -->
      <td style="background-color: lightgrey;" align="center" whit="250"><h2><strong>ESPECIALIDAD Y CARGO</strong></h2></td>
      <td style="background-color: lightgrey;" align="center" whit="200"><h2><strong>CONCESIONARIO Y SEDE</strong></h2></td>
      <td style="background-color: lightgrey;" align="center" whit="50"><h2><strong>AÑO</strong></h2></td>
      <td style="background-color: lightgrey;" align="center" whit="50"><h2><strong>MES</strong></h2></td>
      <td style="background-color: lightgrey;" align="center" whit="50"><h2><strong>DIAS</strong></h2></td>
      <td style="background-color: lightgrey;" align="center" WIDTH="60"><h2><strong>NOTA</strong></h2></td>
      <td style="background-color: lightgrey;" align="center" WIDTH="380"><h2><strong>FIRMA</strong></h2></td>
    </tr>
    <?php if($cantidad_datos > 0){ 
		$var_ids = 0;
		foreach ($datosInvitaciones as $iID => $data) { 
			$var_ids++; 
			?>
    <tr>
      <td align="center"><h2><strong><?php echo($var_ids); ?></strong></h2></td>
      <td align="center"><h2><strong><?php echo strtoupper(utf8_decode ($data['first_name'].' '.$data['last_name'])); ?></strong></h2></td>
      <td align="center"><h2><strong><?php echo(utf8_decode($data['identification'])); ?></strong></h2></td>
      <!-- <td align="center"><strong><?php echo(utf8_decode($data['email'])); ?></td> -->
      <td align="center"><h2><strong><?php foreach ($data['Cargos'] as $iID => $data_cargos) { echo strtoupper(utf8_decode($data_cargos['charge'].'<br>')); }?></strong></td>
      <td align="center"><h2><strong><?php echo strtoupper(utf8_decode($data['headquarter'])); ?></strong></h2></td>
      <td align="center"><h2><strong><?php echo substr($dato_sesion['start_date'], 0, 4); ?></strong></h2></td>
      <td align="center"><h2><strong><?php echo substr($dato_sesion['start_date'], 5, 2); ?></strong></h2></td>
      <td align="center"><h2><strong><?php echo substr($dato_sesion['start_date'], 8, 2); ?></strong></h2></td>
      <td height="30" align="center"><h2><strong><?php foreach ($data['Califica_Historico'] as $iNota => $data_notas) { echo($data_notas['score'].'<br>'); } ?></strong> </h2></td>
      <td></td>
    </tr>
    <?php } } ?>
  </tbody>
</table>
<?php }else{ ?>
	No hay Alumnos para esta sesión
<?php } ?>
</body>
</html>