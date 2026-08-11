<?php
$respuesta = '';
if (isset($_POST['correo'])) {

    $nombre = utf8_decode( ucwords( strtolower($_POST['first_name'])));
    $apellidos = utf8_decode( ucwords( strtolower($_POST['last_name'])));
    $identificacion = utf8_decode( ucwords( strtolower($_POST['identification'])));
    $email = utf8_decode( ucwords( strtolower($_POST['email'])));

    $destinatario = $email;
    $asunto = "Nuevo usuario registrado";
    $cuerpo = '<table style="width: 100%;">
								<thead>
									<td><img style="width: 100%;" src="https://www.autotrainacademy.com/assets/images/head_email.png"></td>
								</thead>
								<tbody>
									<tr style="text-align: center;">
										<td>
											<p style="margin: 0px;">' . $nombre . ' ' . $apellidos . '</p>
											<p style="margin: 0px;">Bienvenido a un mundo de aprendizaje dise&ntilde;ado especialmente para ti: </p>
											<p style="margin: 0px;">Tu registro est&aacute; activado </p>
											<p style="margin: 0px;">Puedes ingresar con el siguiente usuario y contrase&ntilde;a</p>
											<br>
											<h3 style="margin: 0px; color: #bd272c;">Usuario: ' . $identificacion . '</h3>
											<h3 style="margin: 0px; color: #bd272c;">Contrase&ntilde;a: ' . $identificacion . '</h3>
											<br>
											<p style="margin: 0px;">Te recomendamos hacer cambio de contrase&ntilde;a al momento de ingresar</p>
											<p style="margin: 0px;">Estamos construyendo nuevos contenidos, pr&oacute;ximamente podr&aacute;s descubrirlos</p>
											<p style="margin: 0px;">Muchas gracias</p>
											<p style="margin: 0px;">Para m&aacute;s informaci&oacute;n: contactanos colombia@autotrain.com / 31313812821</p>
										</td>
									</tr>
								</tbody>
								<tfoot>
									<td><img style="width: 100%;" src="https://www.autotrainacademy.com/assets/images/footer_email.png"></td>
								</tfoot>
							</table>';

    //para el envío en formato HTML 
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=iso-8859-1\r\n";

    //dirección del remitente 
    $headers .= "From: Autotrain LMS <colombia@autotrain.com>\r\n";

    //dirección de respuesta, si queremos que sea distinta que la del remitente 
    $headers .= "Reply-To: colombia@autotrain.com\r\n";

    //ruta del mensaje desde origen a destino 
    //$headers .= "Return-path: colombia@autotrain.com\r\n";

    //direcciones que recibián copia 
    //$headers .= "Cc: colombia@autotrain.com\r\n";

    //direcciones que recibirán copia oculta 
    //$headers .= "Bcc: pepe@pepe.com,juan@juan.com\r\n"; 

    if (mail($destinatario, $asunto, $cuerpo, $headers)) {
        $respuesta = 'Email enviado correntamente';
    } else {
        $respuesta = 'Email no enviado';
    }
} // if isset post correo

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="POST">
        Nombre
        <input type="text" name="first_name" required> <br>
        Apellidos
        <input type="text" name="last_name" required> <br>
        identificacion
        <input type="text" name="identification" required> <br>
        Email
        <input type="text" name="email" required> <br>
        <input type="submit" name="correo">
    </form>
    <?php echo $respuesta; ?>
</body>

</html>