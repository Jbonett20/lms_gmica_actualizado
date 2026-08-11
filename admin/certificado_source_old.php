<?php include('src/seguridad.php'); ?>
<?php
$_GET['opcn'] = 'ver';
$_GET['id'] = $_GET['course_id'];
$id_usuario = 0;
if (isset($_GET['user_id'])) {
	$id_usuario = $_GET['user_id'];
	include_once('models/usuarios.php');
	$usuario_Class_CS = new Usuarios();
	$datos_Usr = $usuario_Class_CS->consultaDatosUsuario($id_usuario);
	$name_usr = $datos_Usr['first_name'] . ' ' . $datos_Usr['last_name'];
	$identification_usr = $datos_Usr['identification'];
	$paisid = $datos_Usr['pais'];
	$LogoPais =  $paisid == 8  ?  "logo_peru.png" :  "Logo_colombia.png";
	unset($usuario_Class_CS);
} else {
	include_once('models/usuarios.php');
	$name_usr = $_SESSION['NameUsuario'];
	$identification_usr = $_SESSION['identification'];
	$iduario = $_SESSION['idUsuario'];

	$usuario_Class_CS = new Usuarios();
	$datos_Usr = $usuario_Class_CS->consultaDatosUsuario($iduario);
	$paisid = $datos_Usr['pais'];

	$LogoPais =  $paisid == 8  ?  "logo_peru.png" :  "Logo_colombia.png";
}
include('controllers/cursos.php');

/* ruta de los logo */


$logoColombia = "../assets/images/Logo_colombia.png";
$logoperu = "../assets/images/logo_peru.png";

/*Confirma que haya pasado el curso*/

// if($confirmaResultado == 0){

// 	header("location: login.php");
// }
$tieneTID = 0;
if (isset($TrayectoriaTID)) {
	$tieneTID = $TrayectoriaTID;
}
/*Confirma que haya pasado el curso*/
// 137 - CID CONSULTOR INTEGRAL DIESEL
// 31 - ASESOR TECNICO DIESEL
/*funciones
--Al español fechas.
*/
$date = $_GET['date'];
$mes = date('F', strtotime(str_replace('-', '/', $date)));
$ano = date('Y', strtotime(str_replace('-', '/', $date)));
$dia_m = date('D', strtotime(str_replace('-', '/', $date)));
$dia_m = str_replace('Sun', 'Domingo', $dia_m);
$dia_m = str_replace('Mon', 'Lunes', $dia_m);
$dia_m = str_replace('Tue', 'Martes', $dia_m);
$dia_m = str_replace('Wed', 'Mi&eacute;rcoles', $dia_m);
$dia_m = str_replace('Thu', 'Jueves', $dia_m);
$dia_m = str_replace('Fri', 'Viernes', $dia_m);
$dia_m = str_replace('Sat', 'S&aacute;bado', $dia_m);

$mes = str_replace('January', 'Enero', $mes);
$mes = str_replace('February', 'Febrero', $mes);
$mes = str_replace('March', 'Marzo', $mes);
$mes = str_replace('April', 'Abril', $mes);
$mes = str_replace('May', 'Mayo', $mes);
$mes = str_replace('June', 'Junio', $mes);
$mes = str_replace('July', 'Julio', $mes);
$mes = str_replace('August', 'Agosto', $mes);
$mes = str_replace('September', 'Septiembre', $mes);
$mes = str_replace('October', 'Octubre', $mes);
$mes = str_replace('November', 'Noviembre', $mes);
$mes = str_replace('December', 'Diciembre', $mes);

$dia = date('d', strtotime(str_replace('-', '/', $date)));
$miFecha = $dia_m . ' ' . $dia . ' de ' . $mes . ' de ' . $ano;
//echo $miFecha;
/*funciones
--Al español fechas.
*/

$duration = 0;
if (isset($registroConfiguracionModulosDetail)) {
	// print_r($registroConfiguracionModulosDetail);return;
	foreach (@$registroConfiguracionModulosDetail as $iID => $data_modules) {
		$duration = $data_modules['duration_time'] + $duration;
	}
	// print_r($registroConfiguracionDetail);return;
	if (@$registroConfiguracionDetail['type'] == "WBT") {
		$tipo = "virtual ";
	} else {
		$tipo = "presencial ";
	}
} else {
	header("location: login.php");
}
$course = (@$registroConfiguracionDetail['course']);
$tipo = (@$registroConfiguracionDetail['type']);
$duracion = (@$registroConfiguracionDetail['duration_time']);
$FechaFinalConHora = @$registroConfiguracionDetail['FechaCurso'];
$FechaFinal = empty($FechaFinalConHora) ? '' : date('Y-m-d', strtotime($FechaFinalConHora)); // Esto eliminará la hora y dejará solo la fecha

/* $course = str_replace(
        array('á'),
        array('Á'),
        $course
    );
 
    $course = str_replace(
        array('é'),
        array('É'),
        $course
    );
 
    $course = str_replace(
        array('í'),
        array('Í'),
        $course
    );
 
    $course = str_replace(
        array('ó'),
        array('Ó'),
        $course
    );
 
    $course = str_replace(
        array('ú'),
        array('Ú'),
        $course
    );
  */
//$course = str_replace(
//    array('ñ', 'Ñ', 'ç', 'Ç'),
//    array('n', 'N', 'c', 'C',),
//    $course
//);



//print_r($course);return;

?>

<page class="back">
	<style type="text/css">
		/* @font-face {
			font-family: LouisRegular;
			src: url('../assets/fonts/LouisRegular.ttf') format('truetype');
		}
		@font-face {
			font-family: LouisItalici;
			src: url('../assets/fonts/LouisItalic.ttf') format('truetype');
		}
		@font-face {
			font-family: DurantItalici;
			src: url('../assets/fonts/DurantItalic.ttf') format('truetype');
		} */
		/* .back {
			background-color: #013C9E;
		} */

		.cont_principal {
			padding: 40px;
			width: 70%;
			height: 80vh;
			background-color: #FFFFFF;
			background-image: url(../assets/images/CertificadoFondo.jpg); 
			 background-size: cover;
			background-position: center center;
			background:  0% 100% ;  
			background-repeat: no-repeat; 
		}
		/* body {
			background-image: url(../assets/images/CertificadoFondo.jpg) !important;
			background-size: cover !important; 
			background-position: center center;
			background:  0% 100% ;  
			background-repeat: no-repeat;

		} */


		.cont_inter {
			width: 90%;
			height: 90%;
			/*border: 10px solid #f4bc00;*/
			/*border-bottom: 1px solid rgb(101, 106, 109);
			border-top: 1px solid rgb(101, 106, 109);
			border-right: 1px solid rgb(101, 106, 109);
			border-left: 1px solid rgb(101, 106, 109);*/
		}

		table {
			border-collapse: collapse;
		}

		.imgLogo {
			width: 160px;
		}

		.imgCert {
			width: 260px;
		}

		.certificado {
			text-align: center;
			/* font-family: LouisRegular; */
			font-size: 30px;
			color: #f4bc00;
		}

		.borde {
			border: 10px solid #f4bc00;
		}

		.gmaca {
			text-align: center;
			font-size: 15px;
			/* font-family: DurantItalici; */
			color: rgb(101, 106, 109);
			height: 25px;
		}

		.persona {
			text-align: center;
			/* font-family: LouisRegular; */
			font-size: 45px;
			font-weight: bold;
			color: #013C9E;
			width: 90%;
			margin-left: 5%;
			margin-right: 5%;
			border-bottom: 1px solid rgb(101, 106, 109);
		}

		.cedula {
			text-align: center;
			font-size: 17px;
			/* font-family: DurantItalici; */
			color: rgb(101, 106, 109);
			height: 50px;
		}

		.leyenda {
			text-align: center;
			font-size: 15px;
			/* font-family: DurantItalici; */
			color: rgb(101, 106, 109);
			width: 90%;
			margin-left: 5%;
			margin-right: 5%;
		}

		.imgVamos {
			width: 180px;
		}

		.cargo {
			text-align: center;
			font-size: 10px;
			/* font-family: DurantItalici; */
			color: rgb(101, 106, 109);
		}

		.linea_sep {
			border-bottom: 1px solid #000000;
			width: 85%;
			margin-left: 10px;
		}

		.TextFirma {
			text-align: center;
			/* font-family: LouisItalici; */
			vertical-align: auto;
			
		}

		.imgFirma {
			width: 90px;
		}
	</style>
	<table align="center" width="100%" class="cont_principal">
		<tr>
			<td class="">
				<table align="center" width="100%" class="cont_inter">
					<tr>
						<td align="center" colspan="5">
							<img src="../assets/images/<?php echo $LogoPais ?>" class="" style="width: 300px">
						</td>
					</tr>
					<tr>
						<td align="center" colspan="5" style="height: 0px;">
						</td>
					</tr>
					<tr>
						<td align="center" colspan="5">
							<!-- <img src="../assets/images/certificado_top.png" class="imgCert"> -->
							<p class="" style="text-transform: uppercase; font-size: 20px; color: #000000; font-weight: bold;">GM-ISUZU CAMIONES ANDINOS SAC:</p>
						</td>
					</tr> 
					<br><br>
					<tr>
						<td align="center" colspan="5">
							<!-- <img src="../assets/images/certificado_top.png" class="imgCert"> -->
							<p class="" style="text-transform: uppercase; font-size: 18px; color: #666666">HACE CONSTAR QUE:</p>
						</td>
					</tr>
					<tr>
						<td align="center" colspan="5" style="height: 25px;">
						</td>
					</tr>
					<tr>
						<td align="center" class="cedula" colspan="5" style="color: #000000; white-space: nowrap">
							<strong style="font-size: 30px;font-weight: bold;"><?php

																				echo strtoupper(strtolower($name_usr)); ?></strong>
						</td>
					</tr>
					
					<tr>
						<td align="center" class="" colspan="5" style="text-transform: uppercase; font-size: 13px; color: #666666;text-align: center;">
							HA PARTICIPADO EN EL CURSO  <?php echo ($tipo); ?> <strong>
								<h2 style="color: #666666"><?php echo ($course); ?></h2>
							</strong> DURACI&Oacute;N DE <?php echo ($duracion); ?> HORAS 

							<?php 

							if (!empty($FechaFinal)) {
								echo "<h6>FECHA DE APROBACI&Oacute;N  " . $FechaFinal . "</h6>";
							}
							

							?>
							

						</td>
					</tr>

					<?php if ($tieneTID > 0) { ?>
						<tr>
							<td width="25%" align="center" class="TextFirma">
								
								<img src="../assets/images/Firmas-04.png" class="imgFirma"><br> 
								<span class="linea_sep"></span><br>
								Camilo Motejo
								<span class="cargo" style="color:#04a9bf">Director General</span>
							</td>
							<!-- <td width="25%" align="center" class="TextFirma">
							<img src="../assets/images/CamiloM.png" class="imgFirma"><br>
							<span class="linea_sep"></span><br>
							Camilo Montejo.<br>
							<span class="cargo">Director Comercial Buses y Camiones<br>GM Colmotores</span>
						   </td> -->
							<!-- 	<td width="25%" align="center" class="TextFirma">
							<img src="../assets/images/CarlosG.png" class="imgFirma"><br>
							<span class="linea_sep"></span><br>
							Carlos Galarza.<br>
							<span class="cargo">Gerente de Servicios Buses y Camiones<br>GM Colmotores</span>
						   </td> -->
							<td width="25%" align="center" class="TextFirma">
								<img src="../assets/images/Firmas-05.png" class="imgFirma">

								<span class="linea_sep"></span>
								Alexander Wolff.<br>
								<span class="cargo" style="color: #04a9bf">Gerente Regional Posventa</span>
							</td>
						</tr>
					<?php } else { ?>
						<tr align="center">
							<td  width="20%" align="center" class="TextFirma" colspan="3">
								<!-- <img src="../assets/images/certificado_top.png" class="imgCert"> -->
								<!-- <p class="" style="text-transform: uppercase; font-size: 12px; color: #666666; margin-left: 120px;">
									<img src="../assets/images/Firmas-004.png" class="imgFirma">
									<br><strong> Camilo Montejo</strong><br>Director General<br>GMICA
								</p> -->
							</td>
							<td  width="30%" align="center" class="TextFirma" colspan="3">
								<!-- <img src="../assets/images/certificado_top.png" class="imgCert"> -->
								<p  style="font-size: 12px; color: #666666; border-bottom: 1px;">
									<img src="../assets/images/Firmas-004.png" class="imgFirma" style="width: 50px;">
									<strong>--------------------------</strong>
									<br><strong> Camilo Montejo</strong><br>Director General<br>GMICA
									
								</p>
							</td>
							<td width="30%" align="center" class="TextFirma" colspan="3">
								<!-- <img src="../assets/images/certificado_top.png" class="imgCert"> -->
								
								<p class="" style="font-size: 12px; color: #666666;">
									<img src="../assets/images/Firmas-005.png" class="imgFirma" style="width: 70px;">
									<strong>--------------------------</strong>
									<br><strong> Alexander Wolff</strong><br>Gerente Regional Posventa<br> GMICA
								</p>
							</td>
							<td width="20%" align="center" class="TextFirma" colspan="3">
								<!-- <img src="../assets/images/certificado_top.png" class="imgCert"> -->
								<!-- <p class="" style="text-transform: uppercase; font-size: 12px; color: #666666; margin-right: 30%;">
									<img src="../assets/images/Firmas-005.png" class="imgFirma">
									<br><strong> Alexander Wolff</strong><br>GERENTE REGIONAL POSVENTA<br> GMICA
								</p> -->
							</td>
						</tr>
					<?php } ?>
					<tr>
						 <td align="right" colspan="3" style="height: 50px;">
							&nbsp;
						</td> 
					</tr>
				</table>
			</td>
		</tr>
	</table>

</page>