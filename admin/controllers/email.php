<?php
Class EmailLudus {

	// function EnviaEmail($titulo,$para,$mensaje_cuerpo,$destinos){
	// 	//$para      = 'nobody@example.com';
	// 	//$titulo    = 'El título';
	// 	$var_img = "width:600px;background-image: url('https://www.gmacademy.co/assets/templateEmail/baseinvitacion-01.png'); background-position: center top;background-size: contain;background-repeat:repeat-y";
	// 	$mensaje   = '<html>
	// 					<head>
	// 						<meta charset="utf-8">
	// 					</head>
	// 					<body style="margin:5px;">
	// 						<div style="width:600px; margin=0;">
	// 							<a href="http://www.gmacademy.co/" ><img src="https://www.gmacademy.co/assets/templateEmail/baseinvitacion-03.png" width="600px"></a>
	// 						</div>
	// 						<div>
	// 							<div style="'.$var_img.'">
	// 								<div style="width:580px; margin=0;font-family: sans-serif;text-align: center;color: #375FA8;font-size: 20px;font-weight: 800;margin-left: 10px;">
	// 								'.($titulo).'
	// 								</div>
	// 								<div style="width:580px; margin=0;font-family: sans-serif;text-align: left;color: #375FA8;font-size: 12px;font-weight: 800;margin-left: 10px;"><br>
	// 									'.($mensaje_cuerpo).'
	// 								</div>
	// 							</div>
	// 						</div>
	// 						<div style="width:600px; margin=0;">
	// 							<a href="http://www.gmacademy.co/" ><img src="https://www.gmacademy.co/assets/templateEmail/baseinvitacion-04.png" width="600px"></a>
	// 						</div>
	// 					</body>
	// 				</html>';
	// 	// Para enviar un correo HTML, debe establecerse la cabecera Content-type
	// 	$cabeceras  = 'MIME-Version: 1.0' . "\r\n";
	// 	$cabeceras .= 'Content-type: text/html; charset=utf-8' . "\r\n";
	// 	$cabeceras .= 'Reply-To: noreply@gmacademy.co' . "\r\n";
	// 	$cabeceras .= 'X-Mailer: PHP/' . phpversion() . "\r\n";
	// 	// Cabeceras adicionales
	// 	$cabeceras .= 'To: ' . $para . "\r\n";
	// 	$cabeceras .= 'From: Programación Ludus <comunicaciones@gmacademy.co>' . "\r\n";
	// 	/*$cabeceras .= 'Cc: birthdayarchive@example.com' . "\r\n";*/
	// 	$cabeceras .= 'Bcc: ' . $destinos . "\r\n";
	// 	$resultado = mail('comunicaciones@gmacademy.co,'.$para, $titulo, $mensaje, $cabeceras);
	// 	return $resultado;
	// }
	// function EnviaEmailDet($titulo,$para,$mensaje_cuerpo,$destinos){
	// 	//$para      = 'nobody@example.com';
	// 	//$titulo    = 'El título';
	// 	$var_img = "width:600px;background-image: url('https://www.gmacademy.co/assets/templateEmail/baseinvitacion-01.png'); background-position: center top;background-size: contain;background-repeat:repeat-y";
	// 	$mensaje   = '<html>
	// 					<head>
	// 						<meta charset="utf-8">
	// 					</head>
	// 					<body style="margin:5px;">
	// 						<div style="width:600px; margin=0;">
	// 							<a href="http://www.gmacademy.co/" ><img src="https://www.gmacademy.co/assets/templateEmail/baseinvitacion-03.png" width="600px"></a>
	// 						</div>
	// 						<div>
	// 							<div style="'.$var_img.'">
	// 								<div style="width:580px; margin=0;font-family: sans-serif;text-align: center;color: #375FA8;font-size: 20px;font-weight: 800;margin-left: 10px;">
	// 								'.($titulo).'
	// 								</div>
	// 								<div style="width:580px; margin=0;font-family: sans-serif;text-align: left;color: #375FA8;font-size: 12px;font-weight: 800;margin-left: 10px;"><br>
	// 									'.($mensaje_cuerpo).'
	// 								</div>
	// 							</div>
	// 						</div>
	// 						<div style="width:600px; margin=0;">
	// 							<a href="http://www.gmacademy.co/" ><img src="https://www.gmacademy.co/assets/templateEmail/baseinvitacion-04.png" width="600px"></a>
	// 						</div>
	// 					</body>
	// 				</html>';
	// 	// Para enviar un correo HTML, debe establecerse la cabecera Content-type
	// 	$cabeceras  = 'MIME-Version: 1.0' . "\r\n";
	// 	$cabeceras .= 'Content-type: text/html; charset=utf-8' . "\r\n";
	// 	$cabeceras .= 'Reply-To: noreply@gmacademy.co' . "\r\n";
	// 	$cabeceras .= 'X-Mailer: PHP/' . phpversion() . "\r\n";
	// 	// Cabeceras adicionales
	// 	$cabeceras .= 'To: ' . $para . "\r\n";
	// 	$cabeceras .= 'From: Sentinel Dealer <comunicaciones@gmacademy.co>' . "\r\n";
	// 	/*$cabeceras .= 'Cc: birthdayarchive@example.com' . "\r\n";*/
	// 	$cabeceras .= 'Bcc: ' . $destinos . "\r\n";
	// 	$resultado = mail('comunicaciones@gmacademy.co,'.$para, $titulo, $mensaje, $cabeceras);
	// 	return $resultado;
	// }
	// function EnviaEmail_New($titulo,$para,$mensaje_cuerpo,$destinos){
	// 	$mensaje   = '<html>
	// 					<head>
	// 						<title>Email Ludus Colombia - GM Academy</title>
	// 						<style type="text/css">
	// 							@font-face {
	// 								font-family: "LouisRegular";
	// 								src: url("https://www.gmacademy.co/assets/fonts/LouisRegular.ttf");
	// 							}
	// 							body {
	// 								background-color: #E9E7E9;
	// 								font-family: LouisRegular;
	// 							}
	// 							.divPrincipal {
	// 								background-image: url("https://www.gmacademy.co/assets/templateEmail/mailing.jpg");
	// 								width: 770px;
	// 								height:1030px;
	// 							}
	// 							.tituloComunicaciones{
	// 								text-align: center;
	// 								font-size: 30px;
	// 								font-weight: bold;
	// 								color: #013C9E;
	// 								background-color: #E9E7E9;
	// 								width: 482px;
	// 							}
	// 							.Amarillo{
	// 								color: #d65050;
	// 							}
	// 							.Negro{
	// 								color: black;
	// 								font-size: 12px;
	// 								text-align: justify;
	// 								vertical-align: top;
	// 							}
	// 							.NegroPequena{
	// 								color: black;
	// 								font-size: 9px;
	// 								text-align: justify;
	// 								vertical-align: top;
	// 							}
	// 						</style>
	// 						<meta charset="utf-8">
	// 					</head>
	// 					<body style="background-color: #E9E7E9;">
	// 						<div class="divPrincipal" style="background-image: url(https://www.gmacademy.co/assets/templateEmail/mailing.jpg);width: 770px;height:1030px;">
	// 							<table>
	// 								<tr>
	// 									<td>
	// 										<table>
	// 											<tr>
	// 												<td style="width: 620px; height: 125px;"></td>
	// 												<td><img src="https://www.gmacademy.co/assets/images/GmAcademyLogo.png" style="width: 120px;"></td>
	// 											</tr>
	// 										</table>
	// 									</td>
	// 								</tr>
	// 								<tr>
	// 									<td style="height: 43px;"></td>
	// 								</tr>
	// 								<tr>
	// 									<td>
	// 										<table width="103%">
	// 											<tr>
	// 												<td style="height: 50px; width: 142px;"></td>
	// 												<td class="tituloComunicaciones" style="text-align: center;font-size: 30px;font-weight: bold;color: #013C9E;background-color: #E9E7E9;width: 478px;">GM<span class="Amarillo" style="color: #d65050;">Academy </span></td>
	// 												<td style="width: 163px;"></td>
	// 											</tr>
	// 											<tr>
	// 												<td style="height: 45px; width: 142px;"></td>
	// 												<td class="tituloComunicaciones" style="text-align: center;font-size: 30px;font-weight: bold;color: #013C9E;background-color: #E9E7E9;width: 478px;">Comunicaciones Oficiales</td>
	// 												<td style="width: 163px;"></td>
	// 											</tr>
	// 										</table>
	// 									</td>
	// 								</tr>
	// 								<tr>
	// 									<td style="height: 135px;"></td>
	// 								</tr>
	// 								<tr>
	// 									<td>
	// 										<table width="103%">
	// 											<tr>
	// 												<td style="height: 82px; width: 55px;"></td>
	// 												<td class="Amarillo" style="color: #d65050;">'.($titulo).'</td>
	// 												<td style="width: 90px;"></td>
	// 											</tr>
	// 										</table>
	// 									</td>
	// 								</tr>
	// 								<tr>
	// 									<td style="height: 20px;"></td>
	// 								</tr>
	// 								<tr>
	// 									<td>
	// 										<table width="103%">
	// 											<tr>
	// 												<td style="height: 350px; width: 55px;"></td>
	// 												<td class="Negro" style="color: black;font-size: 12px;text-align: justify;vertical-align: top;">'.($mensaje_cuerpo).'</td>
	// 												<td style="width: 90px;"></td>
	// 											</tr>
	// 										</table>
	// 									</td>
	// 								</tr>
	// 								<tr>
	// 									<td style="height: 45px;"></td>
	// 								</tr>
	// 								<tr>
	// 									<td>
	// 										<table width="100%">
	// 											<tr>
	// 												<td style="height: 50px; width: 12px;"></td>
	// 												<td class="NegroPequena" style="color: black;font-size: 9px;text-align: justify;vertical-align: top;"><em>Este correo es de tipo informativo y por lo tanto, le pedimos no responda a este mensaje. <b>Aviso legal:</b> El contenido de este mensaje y los archivos adjuntos son confidenciales y de uso exclusivo de GM Academy. Si lo ha recibido por error, infórmelo y elimínelo de su correo. Las opciones, información, conclusiones y cualquier otro tipo de datos contenido en este correo electrónico, no relacionados con la actividad de GM Academy se entenderán como personales y de ninguna manera son avaladas por la Academia. Se encuentran dirigidos solo al uso del destinatario al cual van enviados. La reproducción, lectura y/o copia se encuentra prohibidas a cualquier persona diferente a éste y puede ser ilegal.</em></td>
	// 												<td style="width: 105px;"></td>
	// 											</tr>
	// 										</table>
	// 									</td>
	// 								</tr>
	// 							</table>
	// 						</div>
	// 					</body>
	// 				</html>';
	// 	// Para enviar un correo HTML, debe establecerse la cabecera Content-type
	// 	$cabeceras  = 'MIME-Version: 1.0' . "\r\n";
	// 	$cabeceras .= 'Content-type: text/html; charset=utf-8' . "\r\n";
	// 	$cabeceras .= 'Reply-To: noreply@gmacademy.co' . "\r\n";
	// 	$cabeceras .= 'X-Mailer: PHP/' . phpversion() . "\r\n";
	// 	// Cabeceras adicionales
	// 	$cabeceras .= 'To: ' . $para . "\r\n";
	// 	$cabeceras .= 'From: Programación Ludus <comunicaciones@gmacademy.co>' . "\r\n";
	// 	/*$cabeceras .= 'Cc: birthdayarchive@example.com' . "\r\n";*/
	// 	$cabeceras .= 'Bcc: ' . $destinos . "\r\n";
	// 	$resultado = mail('comunicaciones@gmacademy.co,'.$para, $titulo, $mensaje, $cabeceras);
	// 	return $resultado;
	// }
	// function EnviaEmailDet_New($titulo,$para,$mensaje_cuerpo,$destinos){
	// 	$mensaje   = '<html>
	// 					<head>
	// 						<title>Email Ludus Colombia - GM Academy</title>
	// 						<style type="text/css">
	// 							@font-face {
	// 								font-family: "LouisRegular";
	// 								src: url("https://www.gmacademy.co/assets/fonts/LouisRegular.ttf");
	// 							}
	// 							body {
	// 								background-color: #E9E7E9;
	// 								font-family: LouisRegular;
	// 							}
	// 							.divPrincipal {
	// 								background-image: url("https://www.gmacademy.co/assets/templateEmail/mailing.jpg");
	// 								width: 770px;
	// 								height:1030px;
	// 							}
	// 							.tituloComunicaciones{
	// 								text-align: center;
	// 								font-size: 30px;
	// 								font-weight: bold;
	// 								color: #013C9E;
	// 								background-color: #E9E7E9;
	// 								width: 482px;
	// 							}
	// 							.Amarillo{
	// 								color: #d65050;
	// 							}
	// 							.Negro{
	// 								color: black;
	// 								font-size: 12px;
	// 								text-align: justify;
	// 								vertical-align: top;
	// 							}
	// 							.NegroPequena{
	// 								color: black;
	// 								font-size: 9px;
	// 								text-align: justify;
	// 								vertical-align: top;
	// 							}
	// 						</style>
	// 						<meta charset="utf-8">
	// 					</head>
	// 					<body style="background-color: #E9E7E9;">
	// 						<div class="divPrincipal" style="background-image: url(https://www.gmacademy.co/assets/templateEmail/mailing.jpg);width: 770px;height:1030px;">
	// 							<table>
	// 								<tr>
	// 									<td>
	// 										<table>
	// 											<tr>
	// 												<td style="width: 620px; height: 125px;"></td>
	// 												<td><img src="https://www.gmacademy.co/assets/images/GmAcademyLogo.png" style="width: 120px;"></td>
	// 											</tr>
	// 										</table>
	// 									</td>
	// 								</tr>
	// 								<tr>
	// 									<td style="height: 43px;"></td>
	// 								</tr>
	// 								<tr>
	// 									<td>
	// 										<table width="103%">
	// 											<tr>
	// 												<td style="height: 50px; width: 142px;"></td>
	// 												<td class="tituloComunicaciones" style="text-align: center;font-size: 30px;font-weight: bold;color: #013C9E;background-color: #E9E7E9;width: 478px;">GM <span class="Amarillo" style="color: #d65050;">Academy </span></td>
	// 												<td style="width: 163px;"></td>
	// 											</tr>
	// 											<tr>
	// 												<td style="height: 45px; width: 142px;"></td>
	// 												<td class="tituloComunicaciones" style="text-align: center;font-size: 30px;font-weight: bold;color: #013C9E;background-color: #E9E7E9;width: 478px;">Comunicaciones Oficiales</td>
	// 												<td style="width: 163px;"></td>
	// 											</tr>
	// 										</table>
	// 									</td>
	// 								</tr>
	// 								<tr>
	// 									<td style="height: 135px;"></td>
	// 								</tr>
	// 								<tr>
	// 									<td>
	// 										<table width="103%">
	// 											<tr>
	// 												<td style="height: 82px; width: 55px;"></td>
	// 												<td class="Amarillo" style="color: #d65050;">'.($titulo).'</td>
	// 												<td style="width: 90px;"></td>
	// 											</tr>
	// 										</table>
	// 									</td>
	// 								</tr>
	// 								<tr>
	// 									<td style="height: 20px;"></td>
	// 								</tr>
	// 								<tr>
	// 									<td>
	// 										<table width="103%">
	// 											<tr>
	// 												<td style="height: 350px; width: 55px;"></td>
	// 												<td class="Negro" style="color: black;font-size: 12px;text-align: justify;vertical-align: top;">'.($mensaje_cuerpo).'</td>
	// 												<td style="width: 90px;"></td>
	// 											</tr>
	// 										</table>
	// 									</td>
	// 								</tr>
	// 								<tr>
	// 									<td style="height: 45px;"></td>
	// 								</tr>
	// 								<tr>
	// 									<td>
	// 										<table width="100%">
	// 											<tr>
	// 												<td style="height: 50px; width: 12px;"></td>
	// 												<td class="NegroPequena" style="color: black;font-size: 9px;text-align: justify;vertical-align: top;"><em>Este correo es de tipo informativo y por lo tanto, le pedimos no responda a este mensaje. <b>Aviso legal:</b> El contenido de este mensaje y los archivos adjuntos son confidenciales y de uso exclusivo de GM Academy. Si lo ha recibido por error, infórmelo y elimínelo de su correo. Las opciones, información, conclusiones y cualquier otro tipo de datos contenido en este correo electrónico, no relacionados con la actividad de GM Academy se entenderán como personales y de ninguna manera son avaladas por la Academia. Se encuentran dirigidos solo al uso del destinatario al cual van enviados. La reproducción, lectura y/o copia se encuentra prohibidas a cualquier persona diferente a éste y puede ser ilegal.</em></td>
	// 												<td style="width: 105px;"></td>
	// 											</tr>
	// 										</table>
	// 									</td>
	// 								</tr>
	// 							</table>
	// 						</div>
	// 					</body>
	// 				</html>';
	// 	// Para enviar un correo HTML, debe establecerse la cabecera Content-type
	// 	$cabeceras  = 'MIME-Version: 1.0' . "\r\n";
	// 	$cabeceras .= 'Content-type: text/html; charset=utf-8' . "\r\n";
	// 	$cabeceras .= 'Reply-To: noreply@gmacademy.co' . "\r\n";
	// 	$cabeceras .= 'X-Mailer: PHP/' . phpversion() . "\r\n";
	// 	// Cabeceras adicionales
	// 	$cabeceras .= 'To: ' . $para . "\r\n";
	// 	$cabeceras .= 'From: Sentinel Dealer <comunicaciones@gmacademy.co>' . "\r\n";
	// 	/*$cabeceras .= 'Cc: birthdayarchive@example.com' . "\r\n";*/
	// 	$cabeceras .= 'Bcc: ' . $destinos . "\r\n";
	// 	$resultado = mail('comunicaciones@gmacademy.co,'.$para, $titulo, $mensaje, $cabeceras);
	// 	return $resultado;
	// }
	// function EnviaEmailNotas_New($titulo,$para,$mensaje_cuerpo,$destinos){
	// 	$mensaje   = '<html>
	// 					<head>
	// 						<title>Email Ludus Colombia - GM Academy</title>
	// 						<style type="text/css">
	// 							@font-face {
	// 								font-family: "LouisRegular";
	// 								src: url("https://www.gmacademy.co/assets/fonts/LouisRegular.ttf");
	// 							}
	// 							body {
	// 								background-color: #E9E7E9;
	// 								font-family: LouisRegular;
	// 							}
	// 							.divPrincipal {
	// 								background-image: url("https://www.gmacademy.co/assets/templateEmail/mailing.jpg");
	// 								width: 770px;
	// 								height:1030px;
	// 							}
	// 							.tituloComunicaciones{
	// 								text-align: center;
	// 								font-size: 30px;
	// 								font-weight: bold;
	// 								color: #013C9E;
	// 								background-color: #E9E7E9;
	// 								width: 482px;
	// 							}
	// 							.Amarillo{
	// 								color: #d65050;
	// 							}
	// 							.Negro{
	// 								color: black;
	// 								font-size: 12px;
	// 								text-align: justify;
	// 								vertical-align: top;
	// 							}
	// 							.NegroPequena{
	// 								color: black;
	// 								font-size: 9px;
	// 								text-align: justify;
	// 								vertical-align: top;
	// 							}
	// 						</style>
	// 						<meta charset="utf-8">
	// 					</head>
	// 					<body style="background-color: #E9E7E9;">
	// 						<div class="divPrincipal" style="background-image: url(https://www.gmacademy.co/assets/templateEmail/mailing.jpg);width: 770px;height:1030px;">
	// 							<table>
	// 								<tr>
	// 									<td>
	// 										<table>
	// 											<tr>
	// 												<td style="width: 620px; height: 125px;"></td>
	// 												<td><img src="https://www.gmacademy.co/assets/images/GmAcademyLogo.png" style="width: 120px;"></td>
	// 											</tr>
	// 										</table>
	// 									</td>
	// 								</tr>
	// 								<tr>
	// 									<td style="height: 43px;"></td>
	// 								</tr>
	// 								<tr>
	// 									<td>
	// 										<table width="103%">
	// 											<tr>
	// 												<td style="height: 50px; width: 142px;"></td>
	// 												<td class="tituloComunicaciones" style="text-align: center;font-size: 30px;font-weight: bold;color: #013C9E;background-color: #E9E7E9;width: 478px;">GM <span class="Amarillo" style="color: #d65050;">Academy </span></td>
	// 												<td style="width: 163px;"></td>
	// 											</tr>
	// 											<tr>
	// 												<td style="height: 45px; width: 142px;"></td>
	// 												<td class="tituloComunicaciones" style="text-align: center;font-size: 30px;font-weight: bold;color: #013C9E;background-color: #E9E7E9;width: 478px;">Comunicaciones Oficiales</td>
	// 												<td style="width: 163px;"></td>
	// 											</tr>
	// 										</table>
	// 									</td>
	// 								</tr>
	// 								<tr>
	// 									<td style="height: 135px;"></td>
	// 								</tr>
	// 								<tr>
	// 									<td>
	// 										<table width="103%">
	// 											<tr>
	// 												<td style="height: 82px; width: 55px;"></td>
	// 												<td class="Amarillo" style="color: #d65050;">'.($titulo).'</td>
	// 												<td style="width: 90px;"></td>
	// 											</tr>
	// 										</table>
	// 									</td>
	// 								</tr>
	// 								<tr>
	// 									<td style="height: 20px;"></td>
	// 								</tr>
	// 								<tr>
	// 									<td>
	// 										<table width="103%">
	// 											<tr>
	// 												<td style="height: 350px; width: 55px;"></td>
	// 												<td class="Negro" style="color: black;font-size: 12px;text-align: justify;vertical-align: top;">'.($mensaje_cuerpo).'</td>
	// 												<td style="width: 90px;"></td>
	// 											</tr>
	// 										</table>
	// 									</td>
	// 								</tr>
	// 								<tr>
	// 									<td style="height: 45px;"></td>
	// 								</tr>
	// 								<tr>
	// 									<td>
	// 										<table width="100%">
	// 											<tr>
	// 												<td style="height: 50px; width: 12px;"></td>
	// 												<td class="NegroPequena" style="color: black;font-size: 9px;text-align: justify;vertical-align: top;"><em>Este correo es de tipo informativo y por lo tanto, le pedimos no responda a este mensaje. <b>Aviso legal:</b> El contenido de este mensaje y los archivos adjuntos son confidenciales y de uso exclusivo de GM Academy. Si lo ha recibido por error, infórmelo y elimínelo de su correo. Las opciones, información, conclusiones y cualquier otro tipo de datos contenido en este correo electrónico, no relacionados con la actividad de GM Academy se entenderán como personales y de ninguna manera son avaladas por la Academia. Se encuentran dirigidos solo al uso del destinatario al cual van enviados. La reproducción, lectura y/o copia se encuentra prohibidas a cualquier persona diferente a éste y puede ser ilegal.</em></td>
	// 												<td style="width: 105px;"></td>
	// 											</tr>
	// 										</table>
	// 									</td>
	// 								</tr>
	// 							</table>
	// 						</div>
	// 					</body>
	// 				</html>';
	// 	// Para enviar un correo HTML, debe establecerse la cabecera Content-type
	// 	$cabeceras  = 'MIME-Version: 1.0' . "\r\n";
	// 	$cabeceras .= 'Content-type: text/html; charset=utf-8' . "\r\n";
	// 	$cabeceras .= 'Reply-To: noreply@gmacademy.co' . "\r\n";
	// 	$cabeceras .= 'X-Mailer: PHP/' . phpversion() . "\r\n";
	// 	// Cabeceras adicionales
	// 	$cabeceras .= 'To: ' . $para . "\r\n";
	// 	$cabeceras .= 'From: Calificaciones Ludus <comunicaciones@gmacademy.co>' . "\r\n";
	// 	/*$cabeceras .= 'Cc: birthdayarchive@example.com' . "\r\n";*/
	// 	$cabeceras .= 'Bcc: ' . $destinos . "\r\n";
	// 	$resultado = mail('comunicaciones@gmacademy.co,'.$para, $titulo, $mensaje, $cabeceras);
	// 	return $resultado;
	// }
	// /*
	// Andres Vega
	// 08/02/2016
	// Funcion que envia un correo para confirmar asistencia en la fecha seleccionada la asistencia a las invitaciones de los cursos
	// */
	// function correoCalendario( $nombre_destino, $email, $fecha_inicio, $evento_nombre, $fecha_fin, $evento_desc, $location, $archivo, $prof="" ) {
	//     $nombre_from = "Asignación Ludus";//nombre para mostrar en el campo DE:
	//     $email_from = "colombia@autotrain.com";//tu@mail.com para el campo DE:
	//     $subject = "Confirmación curso"; //asunto del mail
	//     $evento_descripcion = $evento_desc."\n\n"; //Descripción del evento
	//     $meeting_location = $location ; //Lugar donde se llevará a cabo el evento
	// 	$message = "";

	//     //Convertimos la fecha de formato MYSQL (YYYY-MM-DD HH:MM:SS) a formato UTC (yyyymmddThhmmssZ)
	//     //$meetingstamp = strtotime($fecha_inicio . " UTC");
	//     //$meetingstampb = strtotime($fecha_fin . " UTC");
	//     //$dtstart= gmdate("Ymd\THis",$meetingstamp);
	//     //$dtend= gmdate("Ymd\THis",$meetingstampb);
	//     $todaystamp = gmdate("Ymd\THis");

	//     //Creamos identificador único aleatorio para el mensaje
	//     $cal_uid = date('Ymd').'T'.date('His')."-".rand()."ejemplo.com";

	//     //Establecemos el formato del MIME
	//     $mime_boundary = "----Meeting Booking----";
	//     //Creamos los headers del mail
	//     $headers = "From: ".$nombre_from." <".$email_from.">\n";
	//     $headers .= "Reply-To: ".$nombre_from." <".$email_from.">\n";
	//     $headers .= "MIME-Version: 1.0\n";
	//     $headers .= "Content-Type: multipart/mixed;";
	// 	$headers .= "boundary=Message-Boundary"."\n";
	//     $headers .= "Content-class: urn:content-classes:calendarmessage\n";
	// 	$headers .= "Content-transfer-encoding: 7bit"."\n";
	// 	// $headers .= "X-attachments: meeting.ics";

	//     //Creamos el cuerpo de texto del mail (HTML)
	//     $message .= "--Message-Boundary"."\n";
	//     $message .= "Content-Type: text/html; charset=utf-8\n";
	//     $message .= "Content-Transfer-Encoding: 8bit\n\n";
	//     $message .= "<html>\n";
	//     $message .= "<body>\n";
	//     $message .= '<p>'.$nombre_destino.'</p>';
	//     $message .= "</body>\n";
	//     $message .= "</html>\n";
	//     $message .= "--Message-Boundary"."\n";

	// 	//Leo el fichero
	// 	//$this->ICS($dtstart,$dtend,$evento_nombre,$evento_desc,$meeting_location);
	// 	//$this->save($prof);

	// 	//$oFichero = fopen($prof."../assets/gallery/invitaciones/".$archivo, 'r');
	// 	//$sContenido = fread($oFichero, filesize($prof."../assets/gallery/invitaciones/".$archivo));
	// 	$sContenido = file_get_contents($prof."../assets/gallery/invitaciones/".$archivo);

	// 	$sAdjuntos = chunk_split(base64_encode($sContenido));
	// 	//fclose($oFichero);
	// 	//Adjunto el fichero
	// 	$message .= "--Message-Boundary"."\n";
	//     $message .= "Content-Type: text/calendar;name=$archivo;method=REQUEST"."\n";
	// 	//$message .= "Content-type: Binary; name=invitacion.ics\n";
	// 	$message .= "Content-Transfer-Encoding: BASE64"."\n";
	// 	$message .= "Content-disposition: attachment;filename=$archivo"."\n";
	//     //$message .= "Content-Transfer-Encoding: 8bit\n\n";

	// 	$message .=  $sAdjuntos."\n";
	// 	$message .= "--Message-Boundary--"."\n";

	// 	// echo( $message );
	//     //Enviamos el mail y validamos si se envió o no
	//     $mail_sent = @mail( $email, $subject, $message, $headers );

	//     if($mail_sent){
	//         return true;
	//     }else{
	//         return false;
	//     }
	// }//fin correo calendario
	// /*
	// Andres Vega
	// 09/02/2017
	// Funcion que crea la estructura del archivo .ics para enviar como invitacion
	// */
	function ICS($start,$end,$name,$description,$location) {
		//echo("inicio $start");
		//echo("<br>fin $end<br>");
        $data = "BEGIN:VCALENDAR\nPRODID:-//Ludus LMS// MIMEDIR//EN\nVERSION:2.0\nMETHOD:PUBLISH\nBEGIN:VEVENT\nDTSTART:".$start."\nDTEND:".$end."\nLOCATION:".$location."\nTRANSP: OPAQUE\nSEQUENCE:0\nUID:\nDTSTAMP:".date("Ymd\THisZ")."\nSUMMARY:".$name."\nDESCRIPTION:".$description."\nPRIORITY:1\nCLASS:PUBLIC\nBEGIN:VALARM\nTRIGGER:-PT15M\nACTION:DISPLAY\nDESCRIPTION:Reminder\nEND:VALARM\nEND:VEVENT\nEND:VCALENDAR\n";
		return $data;
    }//fin funcion ICS
	/*
	Andres Vega
	09/02/2017
	Funcion que guarda el archivo .ics creado
	$nombre = Nombre que recibira el archivo .ics
	*/
    function save( $data, $prof=""){
		$ics = "invite_".date("Ymdhis").".ics";
        file_put_contents( $prof."../assets/gallery/invitaciones/".$ics, $data );
		return $ics;
    }//fin funcion save
	// /*
	// Andres Vega
	// 2017-02-09
	// Funcion para mostrar el archivo
	// */
    // function show() {
    //     header("Content-type:text/calendar");
    //     header('Content-Disposition: attachment; filename="'.$this->name.'.ics"');
    //     Header('Content-Length: '.strlen($this->data));
    //     Header('Connection: close');
    //     echo $this->data;
    // }//fin funcion show
	// //=========================================================================
	// //Andres Vega 2017-07-11
	// //Funcion para enviar un correo sin imagen de fonto, se pueden agregar estilos class
	// //=========================================================================
	// function enviaNewEmail($titulo,$para,$mensaje_cuerpo,$destinos,$from,$descripcion=""){
	// 	//$para      = 'nobody@example.com';
	// 	//$titulo    = 'El título';
	// 	$titulo_mensaje = $descripcion == "" ? $titulo : $descripcion ;
	// 	$mensaje   = '<html>
	// 					<head>
	// 						<meta charset="utf-8">
	// 						<style>
	// 							*,*:before,*:after{-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box}html{font-size:62.5%;-webkit-tap-highlight-color:rgba(0,0,0,0)}body{font-family:"Helvetica Neue",Helvetica,Arial,sans-serif;font-size:14px;line-height:1.428571429;color:#333;background-color:#fff}html{font-family:sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%}body{margin:0}table{max-width:100%;background-color:transparent}th{text-align:left}.table{width:100%;margin-bottom:20px}.table>thead>tr>th,.table>tbody>tr>th,.table>tfoot>tr>th,.table>thead>tr>td,.table>tbody>tr>td,.table>tfoot>tr>td{padding:8px;line-height:1.428571429;vertical-align:top;border-top:1px solid #ddd}.table>thead>tr>th{vertical-align:bottom;border-bottom:2px solid #ddd}.table>caption+thead>tr:first-child>th,.table>colgroup+thead>tr:first-child>th,.table>thead:first-child>tr:first-child>th,.table>caption+thead>tr:first-child>td,.table>colgroup+thead>tr:first-child>td,.table>thead:first-child>tr:first-child>td{border-top:0}.table>tbody+tbody{border-top:2px solid #ddd}.table
	// 							.table{background-color:#fff}.table-condensed>thead>tr>th,.table-condensed>tbody>tr>th,.table-condensed>tfoot>tr>th,.table-condensed>thead>tr>td,.table-condensed>tbody>tr>td,.table-condensed>tfoot>tr>td{padding:5px}.table-bordered{border:1px
	// 							solid #ddd}.table-bordered>thead>tr>th,.table-bordered>tbody>tr>th,.table-bordered>tfoot>tr>th,.table-bordered>thead>tr>td,.table-bordered>tbody>tr>td,.table-bordered>tfoot>tr>td{border:1px
	// 							solid #ddd}.table-bordered>thead>tr>th,.table-bordered>thead>tr>td{border-bottom-width:2px}.table-striped>tbody>tr:nth-child(odd)>td,.table-striped>tbody>tr:nth-child(odd)>th{background-color:#f9f9f9}.table-hover>tbody>tr:hover>td,.table-hover>tbody>tr:hover>th{background-color:#f5f5f5}table col[class*="col-"]{position:static;display:table-column;float:none}table td[class*="col-"],
	// 							table th[class*="col-"]{display:table-cell;float:none}.table>thead>tr>.active,.table>tbody>tr>.active,.table>tfoot>tr>.active,.table>thead>.active>td,.table>tbody>.active>td,.table>tfoot>.active>td,.table>thead>.active>th,.table>tbody>.active>th,.table>tfoot>.active>th{background-color:#f5f5f5}.table-hover>tbody>tr>.active:hover,.table-hover>tbody>.active:hover>td,.table-hover>tbody>.active:hover>th{background-color:#e8e8e8}.table>thead>tr>.success,.table>tbody>tr>.success,.table>tfoot>tr>.success,.table>thead>.success>td,.table>tbody>.success>td,.table>tfoot>.success>td,.table>thead>.success>th,.table>tbody>.success>th,.table>tfoot>.success>th{background-color:#dff0d8}.table-hover>tbody>tr>.success:hover,.table-hover>tbody>.success:hover>td,.table-hover>tbody>.success:hover>th{background-color:#d0e9c6}.table>thead>tr>.danger,.table>tbody>tr>.danger,.table>tfoot>tr>.danger,.table>thead>.danger>td,.table>tbody>.danger>td,.table>tfoot>.danger>td,.table>thead>.danger>th,.table>tbody>.danger>th,.table>tfoot>.danger>th{background-color:#f2dede}.table-hover>tbody>tr>.danger:hover,.table-hover>tbody>.danger:hover>td,.table-hover>tbody>.danger:hover>th{background-color:#ebcccc}.table>thead>tr>.warning,.table>tbody>tr>.warning,.table>tfoot>tr>.warning,.table>thead>.warning>td,.table>tbody>.warning>td,.table>tfoot>.warning>td,.table>thead>.warning>th,.table>tbody>.warning>th,.table>tfoot>.warning>th{background-color:#fcf8e3}.table-hover>tbody>tr>.warning:hover,.table-hover>tbody>.warning:hover>td,.table-hover>tbody>.warning:hover>th{background-color:#faf2cc}@media (max-width: 767px){.table-responsive{width:100%;margin-bottom:15px;overflow-x:scroll;overflow-y:hidden;border:1px
	// 							solid #ddd;-ms-overflow-style:-ms-autohiding-scrollbar;-webkit-overflow-scrolling:touch}.table-responsive>.table{margin-bottom:0}.table-responsive>.table>thead>tr>th,.table-responsive>.table>tbody>tr>th,.table-responsive>.table>tfoot>tr>th,.table-responsive>.table>thead>tr>td,.table-responsive>.table>tbody>tr>td,.table-responsive>.table>tfoot>tr>td{white-space:nowrap}.table-responsive>.table-bordered{border:0}.table-responsive>.table-bordered>thead>tr>th:first-child,.table-responsive>.table-bordered>tbody>tr>th:first-child,.table-responsive>.table-bordered>tfoot>tr>th:first-child,.table-responsive>.table-bordered>thead>tr>td:first-child,.table-responsive>.table-bordered>tbody>tr>td:first-child,.table-responsive>.table-bordered>tfoot>tr>td:first-child{border-left:0}.table-responsive>.table-bordered>thead>tr>th:last-child,.table-responsive>.table-bordered>tbody>tr>th:last-child,.table-responsive>.table-bordered>tfoot>tr>th:last-child,.table-responsive>.table-bordered>thead>tr>td:last-child,.table-responsive>.table-bordered>tbody>tr>td:last-child,.table-responsive>.table-bordered>tfoot>tr>td:last-child{border-right:0}.table-responsive>.table-bordered>tbody>tr:last-child>th,.table-responsive>.table-bordered>tfoot>tr:last-child>th,.table-responsive>.table-bordered>tbody>tr:last-child>td,.table-responsive>.table-bordered>tfoot>tr:last-child>td{border-bottom:0}}.well{min-height:20px;padding:19px;margin-bottom:20px;background-color:#f5f5f5;border:1px
	// 							solid #e3e3e3;border-radius:4px;-webkit-box-shadow:inset 0 1px 1px rgba(0, 0, 0, 0.05);box-shadow:inset 0 1px 1px rgba(0, 0, 0, 0.05)}
	// 							.espacio-titulo{
	// 								margin: -5px 0 -25px 0 !important;
	// 							}
	// 						</style>
	// 					</head>
	// 					<body style="margin:5px;">
	// 						<div>
	// 							<div style="width:800px; margin=0; padding: 0;">
	// 								<a href="http://www.gmacademy.co/" ><img src="https://www.gmacademy.co/assets/templateEmail/baseinvitacion-03.png" width="100%"></a>
	// 							</div>
	// 							<div class="well espacio-titulo" style="margin= -5px 0 -25px 0 !important">
	// 								<div style="width:800px; margin=0;font-family: sans-serif;text-align: center;color: #375FA8;font-size: 20px;font-weight: 800;margin-left: 10px;">
	// 									<h2>'.($titulo_mensaje).'</h2>
	// 								</div>
	// 								<div style="width:100%; margin=0;font-family: sans-serif;text-align: left;margin-left: 10px;"><br>
	// 									'.($mensaje_cuerpo).'
	// 								</div>
	// 							</div>
	// 							<div style="width:800px; margin=0; padding: 0;">
	// 								<a href="http://www.gmacademy.co/" ><img src="https://www.gmacademy.co/assets/templateEmail/baseinvitacion-04.png" width="100%"></a>
	// 							</div>
	// 						</div>
	// 					</body>
	// 				</html>';
	// 	// Para enviar un correo HTML, debe establecerse la cabecera Content-type
	// 	$cabeceras  = 'MIME-Version: 1.0' . "\r\n";
	// 	$cabeceras .= 'Content-type: text/html; charset=utf-8' . "\r\n";
	// 	$cabeceras .= 'Reply-To: noreply@gmacademy.co' . "\r\n";
	// 	$cabeceras .= 'X-Mailer: PHP/' . phpversion() . "\r\n";
	// 	// Cabeceras adicionales
	// 	$cabeceras .= 'To: ' . $para . "\r\n";
	// 	$cabeceras .= 'From: ' . $from . "\r\n";
	// 	/*$cabeceras .= 'Cc: birthdayarchive@example.com' . "\r\n";*/
	// 	$cabeceras .= 'Bcc: ' . $destinos . "\r\n";
	// 	$resultado = mail('comunicaciones@gmacademy.co,'.$para, $titulo, $mensaje, $cabeceras);
	// 	return $resultado;
	// }
	// //=========================================================================
	// //Andres Vega 2017-07-11
	// //Funcion para enviar un correo sin imagen de fonto, se pueden agregar estilos class
	// //=========================================================================
	// function enviaNewEmailCursosIncompletos($titulo,$para,$mensaje_cuerpo,$destinos,$from,$descripcion=""){
	// 	//$para      = 'nobody@example.com';
	// 	//$titulo    = 'El título';
	// 	$titulo_mensaje = $descripcion == "" ? $titulo : $descripcion ;
	// 	$mensaje   = '<html>
	// 					<head>
	// 						<meta charset="utf-8">
	// 						<style>
	// 							*,*:before,*:after{-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box}html{font-size:62.5%;-webkit-tap-highlight-color:rgba(0,0,0,0)}body{font-family:"Helvetica Neue",Helvetica,Arial,sans-serif;font-size:14px;line-height:1.428571429;color:#333;background-color:#fff}html{font-family:sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%}body{margin:0}table{max-width:100%;background-color:transparent}th{text-align:left}.table{width:100%;margin-bottom:20px}.table>thead>tr>th,.table>tbody>tr>th,.table>tfoot>tr>th,.table>thead>tr>td,.table>tbody>tr>td,.table>tfoot>tr>td{padding:8px;line-height:1.428571429;vertical-align:top;border-top:1px solid #ddd}.table>thead>tr>th{vertical-align:bottom;border-bottom:2px solid #ddd}.table>caption+thead>tr:first-child>th,.table>colgroup+thead>tr:first-child>th,.table>thead:first-child>tr:first-child>th,.table>caption+thead>tr:first-child>td,.table>colgroup+thead>tr:first-child>td,.table>thead:first-child>tr:first-child>td{border-top:0}.table>tbody+tbody{border-top:2px solid #ddd}.table
	// 							.table{background-color:#fff}.table-condensed>thead>tr>th,.table-condensed>tbody>tr>th,.table-condensed>tfoot>tr>th,.table-condensed>thead>tr>td,.table-condensed>tbody>tr>td,.table-condensed>tfoot>tr>td{padding:5px}.table-bordered{border:1px
	// 							solid #ddd}.table-bordered>thead>tr>th,.table-bordered>tbody>tr>th,.table-bordered>tfoot>tr>th,.table-bordered>thead>tr>td,.table-bordered>tbody>tr>td,.table-bordered>tfoot>tr>td{border:1px
	// 							solid #ddd}.table-bordered>thead>tr>th,.table-bordered>thead>tr>td{border-bottom-width:2px}.table-striped>tbody>tr:nth-child(odd)>td,.table-striped>tbody>tr:nth-child(odd)>th{background-color:#f9f9f9}.table-hover>tbody>tr:hover>td,.table-hover>tbody>tr:hover>th{background-color:#f5f5f5}table col[class*="col-"]{position:static;display:table-column;float:none}table td[class*="col-"],
	// 							table th[class*="col-"]{display:table-cell;float:none}.table>thead>tr>.active,.table>tbody>tr>.active,.table>tfoot>tr>.active,.table>thead>.active>td,.table>tbody>.active>td,.table>tfoot>.active>td,.table>thead>.active>th,.table>tbody>.active>th,.table>tfoot>.active>th{background-color:#f5f5f5}.table-hover>tbody>tr>.active:hover,.table-hover>tbody>.active:hover>td,.table-hover>tbody>.active:hover>th{background-color:#e8e8e8}.table>thead>tr>.success,.table>tbody>tr>.success,.table>tfoot>tr>.success,.table>thead>.success>td,.table>tbody>.success>td,.table>tfoot>.success>td,.table>thead>.success>th,.table>tbody>.success>th,.table>tfoot>.success>th{background-color:#dff0d8}.table-hover>tbody>tr>.success:hover,.table-hover>tbody>.success:hover>td,.table-hover>tbody>.success:hover>th{background-color:#d0e9c6}.table>thead>tr>.danger,.table>tbody>tr>.danger,.table>tfoot>tr>.danger,.table>thead>.danger>td,.table>tbody>.danger>td,.table>tfoot>.danger>td,.table>thead>.danger>th,.table>tbody>.danger>th,.table>tfoot>.danger>th{background-color:#f2dede}.table-hover>tbody>tr>.danger:hover,.table-hover>tbody>.danger:hover>td,.table-hover>tbody>.danger:hover>th{background-color:#ebcccc}.table>thead>tr>.warning,.table>tbody>tr>.warning,.table>tfoot>tr>.warning,.table>thead>.warning>td,.table>tbody>.warning>td,.table>tfoot>.warning>td,.table>thead>.warning>th,.table>tbody>.warning>th,.table>tfoot>.warning>th{background-color:#fcf8e3}.table-hover>tbody>tr>.warning:hover,.table-hover>tbody>.warning:hover>td,.table-hover>tbody>.warning:hover>th{background-color:#faf2cc}@media (max-width: 767px){.table-responsive{width:100%;margin-bottom:15px;overflow-x:scroll;overflow-y:hidden;border:1px
	// 							solid #ddd;-ms-overflow-style:-ms-autohiding-scrollbar;-webkit-overflow-scrolling:touch}.table-responsive>.table{margin-bottom:0}.table-responsive>.table>thead>tr>th,.table-responsive>.table>tbody>tr>th,.table-responsive>.table>tfoot>tr>th,.table-responsive>.table>thead>tr>td,.table-responsive>.table>tbody>tr>td,.table-responsive>.table>tfoot>tr>td{white-space:nowrap}.table-responsive>.table-bordered{border:0}.table-responsive>.table-bordered>thead>tr>th:first-child,.table-responsive>.table-bordered>tbody>tr>th:first-child,.table-responsive>.table-bordered>tfoot>tr>th:first-child,.table-responsive>.table-bordered>thead>tr>td:first-child,.table-responsive>.table-bordered>tbody>tr>td:first-child,.table-responsive>.table-bordered>tfoot>tr>td:first-child{border-left:0}.table-responsive>.table-bordered>thead>tr>th:last-child,.table-responsive>.table-bordered>tbody>tr>th:last-child,.table-responsive>.table-bordered>tfoot>tr>th:last-child,.table-responsive>.table-bordered>thead>tr>td:last-child,.table-responsive>.table-bordered>tbody>tr>td:last-child,.table-responsive>.table-bordered>tfoot>tr>td:last-child{border-right:0}.table-responsive>.table-bordered>tbody>tr:last-child>th,.table-responsive>.table-bordered>tfoot>tr:last-child>th,.table-responsive>.table-bordered>tbody>tr:last-child>td,.table-responsive>.table-bordered>tfoot>tr:last-child>td{border-bottom:0}}.well{min-height:20px;padding:19px;margin-bottom:20px;background-color:#f5f5f5;border:1px
	// 							solid #e3e3e3;border-radius:4px;-webkit-box-shadow:inset 0 1px 1px rgba(0, 0, 0, 0.05);box-shadow:inset 0 1px 1px rgba(0, 0, 0, 0.05)}
	// 							.espacio-titulo{
	// 								margin: -5px 0 -25px 0 !important;
	// 							}
	// 						</style>
	// 					</head>
	// 					<body style="margin:5px;">
	// 						<div>
	// 							<div class="well espacio-titulo" style="margin= -5px 0 -25px 0 !important">
	// 								<div style="width:800px; margin=0;font-family: sans-serif;text-align: center;color: #375FA8;font-size: 20px;font-weight: 800;margin-left: 10px;">
	// 									<h2>'.($titulo_mensaje).'</h2>
	// 									<h4>Estos son los cursos que tienen programación pero que aún no se ha cargado completo el material de apoyo.</h4>
	// 								</div>
	// 								<div style="width:100%; margin=0;font-family: sans-serif;text-align: left;margin-left: 10px;"><br>
	// 									'.($mensaje_cuerpo).'
	// 								</div>
	// 							</div>
	// 						</div>
	// 					</body>
	// 				</html>';
	// 	// Para enviar un correo HTML, debe establecerse la cabecera Content-type
	// 	$cabeceras  = 'MIME-Version: 1.0' . "\r\n";
	// 	$cabeceras .= 'Content-type: text/html; charset=utf-8' . "\r\n";
	// 	$cabeceras .= 'Reply-To: noreply@gmacademy.co' . "\r\n";
	// 	$cabeceras .= 'X-Mailer: PHP/' . phpversion() . "\r\n";
	// 	// Cabeceras adicionales
	// 	$cabeceras .= 'To: ' . $para . "\r\n";
	// 	$cabeceras .= 'From: ' . $from . "\r\n";
	// 	/*$cabeceras .= 'Cc: birthdayarchive@example.com' . "\r\n";*/
	// 	$cabeceras .= 'Bcc: ' . $destinos . "\r\n";
	// 	$resultado = mail('comunicaciones@gmacademy.co,'.$para, $titulo, $mensaje, $cabeceras);
	// 	return $resultado;
	// }
	// //=========================================================================
	// //Andres Vega 2017-09-19
	// //Funcion para enviar un correo con imagen dinamica
	// //=========================================================================
	// function enviaNewCoorEmail($titulo,$para,$mensaje_cuerpo,$destinos,$imagen,$css=""){
	// 	//$para      = 'nobody@example.com';
	// 	//$titulo    = 'El título';
	// 	$mensaje   = '<html>
	// 					<head>
	// 						<meta charset="utf-8">
	// 						<style>
	// 							*,*:before,*:after{-webkit-box-sizing:border-box;-moz-box-sizing:border-box;box-sizing:border-box}html{font-size:62.5%;-webkit-tap-highlight-color:rgba(0,0,0,0)}body{font-family:"Helvetica Neue",Helvetica,Arial,sans-serif;font-size:14px;line-height:1.428571429;color:#333;background-color:#fff}html{font-family:sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%}body{margin:0}table{max-width:100%;background-color:transparent}th{text-align:left}.table{width:100%;margin-bottom:20px}.table>thead>tr>th,.table>tbody>tr>th,.table>tfoot>tr>th,.table>thead>tr>td,.table>tbody>tr>td,.table>tfoot>tr>td{padding:8px;line-height:1.428571429;vertical-align:top;border-top:1px solid #ddd}.table>thead>tr>th{vertical-align:bottom;border-bottom:2px solid #ddd}.table>caption+thead>tr:first-child>th,.table>colgroup+thead>tr:first-child>th,.table>thead:first-child>tr:first-child>th,.table>caption+thead>tr:first-child>td,.table>colgroup+thead>tr:first-child>td,.table>thead:first-child>tr:first-child>td{border-top:0}.table>tbody+tbody{border-top:2px solid #ddd}.table
	// 							.table{background-color:#fff}.table-condensed>thead>tr>th,.table-condensed>tbody>tr>th,.table-condensed>tfoot>tr>th,.table-condensed>thead>tr>td,.table-condensed>tbody>tr>td,.table-condensed>tfoot>tr>td{padding:5px}.table-bordered{border:1px
	// 							solid #ddd}.table-bordered>thead>tr>th,.table-bordered>tbody>tr>th,.table-bordered>tfoot>tr>th,.table-bordered>thead>tr>td,.table-bordered>tbody>tr>td,.table-bordered>tfoot>tr>td{border:1px
	// 							solid #ddd}.table-bordered>thead>tr>th,.table-bordered>thead>tr>td{border-bottom-width:2px}.table-striped>tbody>tr:nth-child(odd)>td,.table-striped>tbody>tr:nth-child(odd)>th{background-color:#f9f9f9}.table-hover>tbody>tr:hover>td,.table-hover>tbody>tr:hover>th{background-color:#f5f5f5}table col[class*="col-"]{position:static;display:table-column;float:none}table td[class*="col-"],
	// 							table th[class*="col-"]{display:table-cell;float:none}.table>thead>tr>.active,.table>tbody>tr>.active,.table>tfoot>tr>.active,.table>thead>.active>td,.table>tbody>.active>td,.table>tfoot>.active>td,.table>thead>.active>th,.table>tbody>.active>th,.table>tfoot>.active>th{background-color:#f5f5f5}.table-hover>tbody>tr>.active:hover,.table-hover>tbody>.active:hover>td,.table-hover>tbody>.active:hover>th{background-color:#e8e8e8}.table>thead>tr>.success,.table>tbody>tr>.success,.table>tfoot>tr>.success,.table>thead>.success>td,.table>tbody>.success>td,.table>tfoot>.success>td,.table>thead>.success>th,.table>tbody>.success>th,.table>tfoot>.success>th{background-color:#dff0d8}.table-hover>tbody>tr>.success:hover,.table-hover>tbody>.success:hover>td,.table-hover>tbody>.success:hover>th{background-color:#d0e9c6}.table>thead>tr>.danger,.table>tbody>tr>.danger,.table>tfoot>tr>.danger,.table>thead>.danger>td,.table>tbody>.danger>td,.table>tfoot>.danger>td,.table>thead>.danger>th,.table>tbody>.danger>th,.table>tfoot>.danger>th{background-color:#f2dede}.table-hover>tbody>tr>.danger:hover,.table-hover>tbody>.danger:hover>td,.table-hover>tbody>.danger:hover>th{background-color:#ebcccc}.table>thead>tr>.warning,.table>tbody>tr>.warning,.table>tfoot>tr>.warning,.table>thead>.warning>td,.table>tbody>.warning>td,.table>tfoot>.warning>td,.table>thead>.warning>th,.table>tbody>.warning>th,.table>tfoot>.warning>th{background-color:#fcf8e3}.table-hover>tbody>tr>.warning:hover,.table-hover>tbody>.warning:hover>td,.table-hover>tbody>.warning:hover>th{background-color:#faf2cc}@media (max-width: 767px){.table-responsive{width:100%;margin-bottom:15px;overflow-x:scroll;overflow-y:hidden;border:1px
	// 							solid #ddd;-ms-overflow-style:-ms-autohiding-scrollbar;-webkit-overflow-scrolling:touch}.table-responsive>.table{margin-bottom:0}.table-responsive>.table>thead>tr>th,.table-responsive>.table>tbody>tr>th,.table-responsive>.table>tfoot>tr>th,.table-responsive>.table>thead>tr>td,.table-responsive>.table>tbody>tr>td,.table-responsive>.table>tfoot>tr>td{white-space:nowrap}.table-responsive>.table-bordered{border:0}.table-responsive>.table-bordered>thead>tr>th:first-child,.table-responsive>.table-bordered>tbody>tr>th:first-child,.table-responsive>.table-bordered>tfoot>tr>th:first-child,.table-responsive>.table-bordered>thead>tr>td:first-child,.table-responsive>.table-bordered>tbody>tr>td:first-child,.table-responsive>.table-bordered>tfoot>tr>td:first-child{border-left:0}.table-responsive>.table-bordered>thead>tr>th:last-child,.table-responsive>.table-bordered>tbody>tr>th:last-child,.table-responsive>.table-bordered>tfoot>tr>th:last-child,.table-responsive>.table-bordered>thead>tr>td:last-child,.table-responsive>.table-bordered>tbody>tr>td:last-child,.table-responsive>.table-bordered>tfoot>tr>td:last-child{border-right:0}.table-responsive>.table-bordered>tbody>tr:last-child>th,.table-responsive>.table-bordered>tfoot>tr:last-child>th,.table-responsive>.table-bordered>tbody>tr:last-child>td,.table-responsive>.table-bordered>tfoot>tr:last-child>td{border-bottom:0}}.well{min-height:20px;padding:19px;margin-bottom:20px;background-color:#f5f5f5;border:1px
	// 							solid #e3e3e3;border-radius:4px;-webkit-box-shadow:inset 0 1px 1px rgba(0, 0, 0, 0.05);box-shadow:inset 0 1px 1px rgba(0, 0, 0, 0.05)}
	// 							.fondo-azul{ background-color: #1e477d !important; }
	// 						</style>
	// 					</head>
	// 					<body style="margin:5px;">
	// 						<div>
	// 							<div class="well fondo-azul">
	// 								<div style="max-width:800px; margin=0;">
	// 									<a href="http://www.gmacademy.co/" ><img src="https://www.gmacademy.co/assets/templateEmail/email_coordinadores/'.$imagen.'.png" width="100%"></a>
	// 								</div>
	// 								<!-- Comentado el titulo -->
	// 								<!-- <div style="width:800px; margin=0;font-family: sans-serif;text-align: center;color: #375FA8;font-size: 20px;font-weight: 800;margin-left: 10px;">
	// 								'.($titulo).'
	// 								</div> -->
	// 								<div style="width:100%; margin=0;font-family: sans-serif;text-align: left;margin-left: 10px; padding: 0;"><br>
	// 									'.($mensaje_cuerpo).'
	// 								</div>
	// 								<div style="max-width:800px; margin=0;">
	// 									<a href="http://www.gmacademy.co/" ><img src="https://www.gmacademy.co/assets/templateEmail/email_coordinadores/footer_img.png" width="100%"></a>
	// 								</div>
	// 							</div>
	// 						</div>
	// 					</body>
	// 				</html>';
	// 	// Para enviar un correo HTML, debe establecerse la cabecera Content-type
	// 	$cabeceras  = 'MIME-Version: 1.0' . "\r\n";
	// 	$cabeceras .= 'Content-type: text/html; charset=utf-8' . "\r\n";
	// 	$cabeceras .= 'Reply-To: noreply@gmacademy.co' . "\r\n";
	// 	$cabeceras .= 'X-Mailer: PHP/' . phpversion() . "\r\n";
	// 	// Cabeceras adicionales
	// 	$cabeceras .= 'To: ' . $para . "\r\n";
	// 	$cabeceras .= 'From: Programación GM Academy <programaciones@gmacademy.co>' . "\r\n";
	// 	/*$cabeceras .= 'Cc: birthdayarchive@example.com' . "\r\n";*/
	// 	$cabeceras .= 'Bcc: ' . $destinos . "\r\n";
	// 	$resultado = mail('comunicaciones@gmacademy.co,'.$para, $titulo, $mensaje, $cabeceras);
	// 	return $resultado;
	// }


	public function emailInvitacion( $texto, $destinatario, $asunto, $de )
	{
		
		// Varios destinatarios
		$para  = $destinatario; // atención a la coma

		// título
		$título = $asunto;

		// mensaje
		$mensaje = '<!DOCTYPE html>
						<html lang="es">
						<head>
							<meta charset="UTF-8">
							<meta name="viewport" content="width=device-width, initial-scale=1.0">
							<title>Document</title>
						</head>
						<style>
							html {
							min-height: 100%;
							position: relative;
							}
							body {
							margin: 0;
							margin-bottom: 40px;
							}
							footer {
							background-color: black;
							position: absolute;
							bottom: 0;
							width: 100%;
							}
							.container{
								width: 50%;
							}
						</style>
						<body style="margin: 0px;"  >
							'.$texto.'
						</body>
						<footer></footer>
						</html>';

		// Para enviar un correo HTML, debe establecerse la cabecera Content-type
		$cabeceras  = 'MIME-Version: 1.0' . "\r\n";
		$cabeceras .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

		// Cabeceras adicionales
		$cabeceras .= 'From: '.$de.' <colombia@autotrain.com>' . "\r\n";
		//$cabeceras .= 'Cc: birthdayarchive@example.com' . "\r\n";
		// $cabeceras .= 'Bcc: juankvillar@gmail.com' . "\r\n";

		// Enviarlo
		return mail($para, $título, $mensaje, $cabeceras);

	}

}//fin clase
