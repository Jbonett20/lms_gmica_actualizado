<?php

 include('../../../src/seguridad.php');
 include('../../../controllers/calificaciones.php');

      if($cantidad_datos > 0){ 
		$var_ids = 0;
		foreach ($datosInvitaciones as $iID => $data) { 
			$var_ids++; 
			
			  $tabla = ' <table>
			  <tbody>
			  			<tr>
					      <td>'.$var_ids.'</td>
					      <td>'. $data['first_name'].' '.$data['last_name']. '</td>
					      <td>'. $data['identification']. '</td>
					      <td>'. $data['email']. '</td>
					      <td>'; foreach ($data['Cargos'] as $iID => $data_cargos) { echo(utf8_decode($data_cargos['charge'].'<br>')); } $tabla .= '</td>
					      <td>'. $data['headquarter']. '</td>
					      <td></td>
					      <td></td>
					      <td></td>
					      <td></td>
					      <td></td>
			    </tr> 
			  </tbody>
			</table>';
			}
 }else{ 
	echo 'No hay Alumnos para esta sesión';
 } 

$html = '
<head>

</head>
<body>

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
<table rotate="-90" class="tableizer-table">
<thead border = "1">
<tr class="tableizer-firstrow">
	<tr>
	<th colspan="1" scope="col"></th>
	<th colspan="1" scope="col"><img src="../../../../assets/images/GmAcademyLogo.png" style="width: 100px; height: 50px; float: left;">​</th>
	<th colspan="2" scope="col" align="left">Curso:</th>
      <th colspan="3" scope="col" align="left">Concecionario:</th>
      <th colspan="3" scope="col" align="left">Lugar:</th>
    </tr>
    <tr>
    <th scope="col"></th>
	    <th scope="col">Lista de asistencia</th>
	    <th scope="col" align="left">Intructor: </th>
	    <th scope="col"></th>
      <th scope="col" align="left">Ciudad: </th>
      <th scope="col" align="left">Año: </th>
      <th scope="col" align="left">Mes: </th>
      <th scope="col" align="left">Dia: </th>
      <th scope="col" align="left">Numero de hoja: </th>
      <th scope="col"></th>
    </tr>
   
</tr>
<tr bgcolor="#b0b0b0" ><td>No.</td><td align="center" WIDTH="200">NOMBRE Y APELLIDO</td><td align="center" WIDTH="100">No. IDENTIFICACIÓN</td><td align="center" WIDTH="200">ESPECIALIDAD Y CARGO</td><td align="center" WIDTH="200">SEDE</td><td align="center" WIDTH="50">E.I.</td><td align="center" WIDTH="50" >E.F.</td><td align="center"> DESEMPEÑO</td><td align="center">NOTA FINAL</td><td align="center" WIDTH="300" >FIRMA</td></tr>
</thead>
	<tbody>
		 <tr>
			 <td height="200">1</td>
			 <td>FERNANDO AUGUSTO TORRES LOZANO</td>
			 <td>16261779</td>
			 <td></td>
			 <td>ASESOR DE VEHICULOS NUEVOS</td>
			 <td>100</td>
			 <td></td>
			 <td></td>
			 <td></td>
			 <td></td>
		 </tr>

	</tbody>
</table>
</body>
';

//==============================================================
//==============================================================
//==============================================================
include("../mpdf.php");

// $mpdf=new mPDF('c','A4','','',32,25,27,25,16,13); 
$mpdf=new mPDF(); 

$mpdf->SetDisplayMode('fullpage');

$mpdf->list_indent_first_level = 0;	// 1 or 0 - whether to indent the first level of a list

// LOAD a stylesheet
$stylesheet = file_get_contents('mpdfstyletables.css');
$mpdf->WriteHTML($stylesheet,1);	// The parameter 1 tells that this is css/style only and no body/html/text

$mpdf->WriteHTML($tabla);

$mpdf->Output();
exit;


?>