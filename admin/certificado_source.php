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

$tieneTID = 0;
if (isset($TrayectoriaTID)) {
    $tieneTID = $TrayectoriaTID;
}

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

$duration = 0;
if (isset($registroConfiguracionModulosDetail)) {
    foreach (@$registroConfiguracionModulosDetail as $iID => $data_modules) {
        $duration = $data_modules['duration_time'] + $duration;
    }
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
$FechaFinal = empty($FechaFinalConHora) ? '' : date('Y-m-d', strtotime($FechaFinalConHora));

// Ruta base para imágenes: absoluta (TCPDF bloquea ".." en writeHTML)
$imgBase = str_replace('\\', '/', realpath(dirname(__FILE__) . '/../assets/images/'));
$logoChevrolet = $imgBase . '/Logo-1.png';
$logoIsuzu     = $imgBase . '/Isuzu-02.png';
$logoGmica     = $imgBase . '/LogoGmica.png';
$logoFooter    = $imgBase . '/LogoGmica.png';

$baseAssets   = str_replace('\\', '/', realpath(dirname(__FILE__) . '/../assets/'));
$imgFirmaCamilo = $baseAssets . '/images/firmacamilo.png';
$imgFirmaWolff  = $baseAssets . '/images/firmawolff.png';

// Fecha actual de emisión del certificado
$hoy_dia  = date('d');
$hoy_mes  = date('F');
$hoy_ano  = date('Y');
$hoy_mes = str_replace('January', 'Enero', $hoy_mes);
$hoy_mes = str_replace('February', 'Febrero', $hoy_mes);
$hoy_mes = str_replace('March', 'Marzo', $hoy_mes);
$hoy_mes = str_replace('April', 'Abril', $hoy_mes);
$hoy_mes = str_replace('May', 'Mayo', $hoy_mes);
$hoy_mes = str_replace('June', 'Junio', $hoy_mes);
$hoy_mes = str_replace('July', 'Julio', $hoy_mes);
$hoy_mes = str_replace('August', 'Agosto', $hoy_mes);
$hoy_mes = str_replace('September', 'Septiembre', $hoy_mes);
$hoy_mes = str_replace('October', 'Octubre', $hoy_mes);
$hoy_mes = str_replace('November', 'Noviembre', $hoy_mes);
$hoy_mes = str_replace('December', 'Diciembre', $hoy_mes);
?>
<page format="A4-L" backleft="20" backright="20" backtop="15" backbottom="15">

    <style type="text/css">
        th,
        td,
        p,
        div,
        span {
            font-family: Arial, Helvetica, sans-serif;
            color: #2F3235;
        }

        .text-gold {
            color: #DFB147;
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .text-constar {
            color: #7D7D7D;
            font-size: 16px;
            font-weight: normal;
            letter-spacing: 1px;
        }

        .text-name {
            color: #2F3235;
            font-size: 36px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .text-id {
            color: #2F3235;
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .text-participado {
            color: #7D7D7D;
            font-size: 16px;
            font-weight: normal;
            letter-spacing: 0.5px;
        }

        .text-course {
            color: #2F3235;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .text-duration {
            color: #7D7D7D;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .firma-box {
            text-align: right;
            width: 55%;
        }

        .firma-img {
            height: 60px;
            width: auto;
        }

        .firma-name {
            font-size: 14px;
            font-weight: bold;
            color: #2F3235;
            margin-top: 5px;
        }

        .firma-charge {
            font-size: 11px;
            font-weight: normal;
            color: #7D7D7D;
            line-height: 1.3;
        }

        .text-expedido {
            font-size: 13px;
            color: #7D7D7D;
            font-weight: normal;
        }
    </style>

    <!-- TABLA MAESTRA -->
    <table cellpadding="10" cellspacing="0" style="width: 100%;">

        <!-- 1. Logos + Texto Corporativo -->
        <tr>
            <td align="center" style="padding-top: 30px; padding-bottom: 15px;">
                <img src="<?php echo $logoChevrolet; ?>" style="height: 55px; width: auto;">
                <br><br>
                <span class="text-gold">GM ISUZU CAMIONES ANDINOS SAC:</span>
            </td>
        </tr>

        <!-- 2. Bloque Central de Textos -->
        <tr>
            <td align="center" style="padding: 0 70px;">
                <span class="text-constar" style="margin-top: 5px; display: block;">HACE CONSTAR QUE:</span><br><br>

                <!-- Nombre del usuario forzado a Mayúsculas con soporte UTF-8 (Ñ, acentos) -->
                <span class="text-name"><?php echo mb_strtoupper($name_usr, 'UTF-8'); ?></span>
                <br>
                
                <!-- Línea de guiones bajo el nombre -->
                <p style="color: #DFB147; font-size: 20px; margin: -5px auto 15px auto; line-height: 3px; text-align: center; width: 100%;">
                    __________________________________
                </p>
                
                <span class="text-id"><?php echo $identification_usr; ?></span><br><br><br>

                <span class="text-participado">HA PARTICIPADO EN EL CURSO <?php echo strtoupper($tipo); ?></span><br><br>
                <span class="text-course"><?php echo $course; ?></span><br><br>
                <span class="text-duration">DURACIÓN: <?php echo $duracion; ?> HORAS</span>
            </td>
        </tr>

        <!-- 3. Firmas -->
        <tr>
            <td align="center" style="padding-top: 50px;">
                <table cellpadding="0" cellspacing="0" style="width:100%;" align="center">
                    <tr>
                        <td class="firma-box" valign="bottom" align="center">
                            <!-- SE ELIMINÓ EL <BR> AQUÍ Y SE AUMENTÓ EL MARGEN INFERIOR NEGATIVO A -12PX -->
                            <img src="<?php echo $imgFirmaCamilo; ?>" class="firma-img" style="display: block; margin: 0 auto -12px auto;">
                            <p style="color: #DFB147; font-size: 8px; font-weight: bold; margin: 0 0 1px 0; text-align: center; width: 100%;">
                                __________________________________
                            </p>
                            <div class="firma-name">Camilo Montejo</div>
                            <div class="firma-charge">Director General</div>
                            <div class="firma-charge" style="font-weight: bold;">GMICA</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- 4. Pie de página -->
        <tr>
            <td style="padding-top: 35px; padding-left: 20px; padding-right: 40px;">
                <table cellpadding="0" cellspacing="0" style="width: 100%;">
                    <tr>
                        <td style="width: 35%; text-align: left;" valign="middle">
                            <img src="<?php echo $logoFooter; ?>" style="height: 39px; width: auto;">
                        </td>
                        <td style="width: 65%; text-align: center;" valign="middle" class="text-expedido">
                            Expedido a los <?php echo $hoy_dia; ?> días del mes de <?php echo $hoy_mes; ?> del año <?php echo $hoy_ano; ?>.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

    </table>
</page>