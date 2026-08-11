<?php
require("../models/cronEmailAulaVirtual.php");
require("./emailContoller.php");
class Cron
{

    public static function ctrEnvioEmailProgramaciones()
    {
        $invitaciones = Job::mdlConsultarProgramaciones();
        if (!empty($invitaciones["info"])) {
            foreach ($invitaciones["info"] as $key => $value) {
                $mensaje = '
                                    <p style="line-height: 140%; font-size: 14px"><strong>Nombre del curso: </strong>' . $value['course'] . '</p>
                                    <p style="line-height: 140%; font-size: 14px"><strong>Tipo de Curso: </strong>' . $value['tipo'] . '</p>
                                    <p style="line-height: 140%; font-size: 14px"><strong>Hora Inicio: </strong>' . $value['fecha_inicio'] . ' - <b style="color: red;">HORA MIAMI</b></p>
                                    <p style="line-height: 140%; font-size: 14px"><strong>Hora Fin: </strong>' . $value['fecha_fin'] . ' - <b style="color: red;">HORA MIAMI</b></p>
                                    <p style="line-height: 140%; font-size: 14px"><strong>Profesor: </strong>' . $value['profesor'] . '</p>
        
                                    <hr>
                                    <p style="line-height: 140%; font-size: 14px"><strong>Usuario: </strong>'.$value["identification"].'</p>
                                    <p style="line-height: 140%; font-size: 14px"><strong>Clave: </strong>'.$value["identification"].'</p>
                                ';
                EmailIsuzu::mdlEmailProgramaciones($mensaje, $value["email"], "Notificación de hora inicio de curso Isuzu", "Notificación");
            }
        }
    }
}


Cron::ctrEnvioEmailProgramaciones();