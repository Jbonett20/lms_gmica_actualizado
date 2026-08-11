<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require "../../../config/init_db.php";
DB::$error_handler = false;
DB::$throw_exception_on_error = true;
class Actividades
{
   public static function listar($curso, $scheduleid, $timezone, $ajax = '')
{
    $res = [];
    try {
        @session_start();
        DB::$encoding = 'utf8';
        $user_id = (int)$_SESSION['idUsuario'];

        $finalizado = DB::queryFirstField("SELECT finalizado FROM ludus_schedule WHERE schedule_id = %i", $scheduleid);
        if ($finalizado != 1) {
            return [
                'error' => true,
                'msm' => 'Las actividades no están disponibles.',
                'data' => []
            ];
        }

        $resultado = DB::query("SELECT DISTINCT 
            aces.activity_schedule_id, 
            sch.finalizado, 
            sch.calificacion_curso,
            ins.invitation_id, 
            actus.*, 
            moac.activity, 
            moac.orden, 
            moac.activity_id, 
            moac.tipo, 
            moac.adjunto, 
            moac.archivo_inicio, 
            moac.porcentaje, 
            moac.review_id, 
            aces.*, 
            mo.module, 
            co.course, 
            co.type,
            actus.resultado, 
            actus.intentos AS intentos_user, 
            moac.intentos, 
            actus.archivo, 
            actus.teacher_id, 
            actus.comentarios, 
            actus.coments_teacher,
            sch.teacher_id AS profesor
        FROM 
            ludus_activities_schedule aces
        INNER JOIN ludus_modules_activities moac ON aces.activity_id = moac.activity_id
        INNER JOIN ludus_invitation ins ON aces.schedule_id = ins.schedule_id
        INNER JOIN ludus_schedule sch ON aces.schedule_id = sch.schedule_id
        INNER JOIN ludus_modules mo ON sch.module_id = mo.module_id
        INNER JOIN ludus_courses co ON co.course_id = mo.course_id
        LEFT JOIN ludus_activities_user actus ON actus.activity_schedule_id = aces.activity_schedule_id AND actus.user_id = %i
        WHERE 
            ins.user_id = %i 
            AND co.course_id = %i 
            AND sch.status_id = 1 
            AND aces.schedule_id = %i
        GROUP BY moac.activity_id
        ORDER BY moac.orden ASC", $user_id, $user_id, $curso, $scheduleid);

        // Zona horaria
        $zonaColombia = new DateTimeZone('America/Bogota');
        $zonaDestino = new DateTimeZone($timezone);
        $now = new DateTime('now', $zonaDestino);

        foreach ($resultado as $key => $value) {
            $link = '';
            $color = '#5cb24d'; // default

            $desde = new DateTime($value['desde'], $zonaColombia);
            $hasta = new DateTime($value['hasta'], $zonaColombia);
            $desde->setTimezone($zonaDestino);
            $hasta->setTimezone($zonaDestino);
             $resultado[$key]['desde'] = $desde->format('Y-m-d H:i:s');
             $resultado[$key]['hasta'] = $hasta->format('Y-m-d H:i:s');

            $finalizado = (int) $value['finalizado'];
            $calificacion = isset($value['calificacion_curso']) ? (int)$value['calificacion_curso'] : null;
            $realizado = isset($value['realizado']) ? (int)$value['realizado'] : 0;

            $visto = DB::queryFirstField("SELECT COUNT(*) FROM ludud_activities_users_clicks WHERE userid = %i AND activityscheduleid = %i", $user_id, $value['activity_schedule_id']);

            // Determinar color
            if ($finalizado === 0) {
                $color = '#5cb24d';
            } elseif ($finalizado === 1 && $calificacion === 2) {
                $color = '#9fa5aa';
            } elseif ($finalizado === 1 && ($visto > 0 || $realizado === 1)) {
                $color = '#a2ccf5';
            } elseif ($finalizado === 1 && $desde <= $now && $hasta > $now) {
                $color = '#188afd';
            } elseif ($finalizado === 1 && $hasta < $now && $calificacion !== 2) {
                $color = '#f3445c';
            }

            $resultado[$key]['color'] = $color;

            // Estado de respuesta y link
            if ($now > $hasta) {
                if (is_null($value['resultado'])) {
                    $resultado[$key]['respondio'] = 'NO';
                } else {
                    $resultado[$key]['respondio'] = 'SI';
                    $resultado[$key]['resultado'] = $value['teacher_id'] == 0 ? 'Pendiente' : $value['resultado'];
                }
            } else {
                if ($value['teacher_id'] == 0) {
                    if (in_array($value['tipo'], ['Taller', 'Practica', 'Calificacion'])) {
                        $link = 'op_actividades.php?id=' . $value['activity_schedule_id'];
                    } elseif (in_array($value['tipo'], ['Evaluacion', 'Evaluacion Final'])) {
                        $link = 'evaluar.php?review_id=' . $value['review_id'] . '&activity_schedule_id=' . $value['activity_schedule_id'];
                    }
                    $resultado[$key]['link'] = $link;
                    $resultado[$key]['respondio'] = 'NO';
                } else {
                    $resultado[$key]['respondio'] = 'SI';
                    $resultado[$key]['resultado'] = $value['teacher_id'] == 0 ? 'Pendiente' : $value['resultado'];
                }
            }

            // Validar asistencia
            $asistencia = self::ver($value['type'], $value['activity_schedule_id']);
            $resultado[$key]['asistio'] = ($asistencia == 2) ? 'SI' : 'NO';
        }

        return [
            'error' => false,
            'mensaje' => 'Operación Exitosa',
            'data' => $resultado
        ];
    } catch (MeekroDBException $e) {
        return [
            'error' => true,
            'mensaje' => 'Algo Salió Mal',
            'data' => null
        ];
    }
}

   public static function listarXcurso($curso,$scheduleId, $timezone)
{
    $res = [];
    try {
        @session_start();
        DB::$encoding = 'utf8';
        $user_id = (int)$_SESSION['idUsuario'];

        $resultado = DB::query("SELECT DISTINCT 
            aces.activity_schedule_id, 
            sch.finalizado, 
            sch.calificacion_curso,
            ins.invitation_id, 
            actus.*, 
            CASE 
                WHEN actus.realizado = 1 THEN TRUE 
                ELSE FALSE 
            END AS 'checked', 
            moac.activity, 
            moac.orden, 
            moac.activity_id, 
            moac.tipo, 
            moac.adjunto, 
            moac.archivo_inicio, 
            moac.porcentaje, 
            moac.review_id, 
            aces.*, 
            mo.module, 
            co.course,
            co.type,
            actus.resultado, 
            actus.intentos AS intentos_user, 
            moac.intentos, 
            actus.archivo, 
            actus.teacher_id, 
            actus.comentarios, 
            actus.coments_teacher, 
            sch.teacher_id AS profesor,
            CASE 
                WHEN (SELECT COUNT(*) FROM ludus_activities_users_realizado laua 
                      WHERE activity_schedule_id = aces.activity_schedule_id AND userid = $user_id) > 0 THEN 1
                ELSE 0
            END AS chequeado
        FROM 
            ludus_activities_schedule aces
        INNER JOIN ludus_modules_activities moac ON aces.activity_id = moac.activity_id
        INNER JOIN ludus_invitation ins ON aces.schedule_id = ins.schedule_id
        INNER JOIN ludus_schedule sch ON aces.schedule_id = sch.schedule_id
        INNER JOIN ludus_modules mo ON sch.module_id = mo.module_id
        INNER JOIN ludus_courses co ON co.course_id = mo.course_id
        LEFT JOIN ludus_activities_user actus ON actus.activity_schedule_id = aces.activity_schedule_id AND actus.user_id = $user_id
        WHERE 
            ins.user_id = %i 
            AND co.course_id = %i 
            AND sch.schedule_id  = %i
            AND sch.status_id = 1 
        GROUP BY moac.activity_id
        ORDER BY moac.orden ASC", $user_id, $curso, $scheduleId);

        // Preparar zonas horarias
        $zonaColombia = new DateTimeZone('America/Bogota');
        $zonaDestino = new DateTimeZone($timezone);
        $now = new DateTime('now', $zonaDestino);
        $ahora = $now->format('Y-m-d H:i:s');

        foreach ($resultado as $key => $value) {
            $link = '';

            // Determinación del estado de respuesta y enlace
            if ($ahora > $value['hasta']) {
                if (is_null($value['resultado'])) {
                    $resultado[$key]['boton_responder'] = '';
                    $resultado[$key]['respondio'] = 'NO';
                } else {
                    $resultado[$key]['boton_responder'] = '';
                    $resultado[$key]['respondio'] = 'SI';
                    $resultado[$key]['resultado'] = $value['teacher_id'] == 0 ? 'Pendiente' : $value['resultado'];
                }
            } else {
                if ($value['teacher_id'] == 0) {
                    if (in_array($value['tipo'], ['Taller', 'Practica', 'Calificacion'])) {
                        $link = 'op_actividades.php?id=' . $value['activity_schedule_id'];
                    }
                    if (in_array($value['tipo'], ['Evaluacion', 'Evaluacion Final'])) {
                        $link = 'evaluar.php?review_id=' . $value['review_id'] . '&activity_schedule_id=' . $value['activity_schedule_id'];
                    }
                    $resultado[$key]['link'] = $link;
                    $resultado[$key]['respondio'] = 'NO';
                } else {
                    $resultado[$key]['boton_responder'] = '';
                    $resultado[$key]['respondio'] = 'SI';
                    $resultado[$key]['resultado'] = $value['teacher_id'] == 0 ? 'Pendiente' : $value['resultado'];
                }
            }

            // Conversión de fechas a zona del usuario
            $desde = new DateTime($value['desde'], $zonaColombia);
            $hasta = new DateTime($value['hasta'], $zonaColombia);
            $desde->setTimezone($zonaDestino);
            $hasta->setTimezone($zonaDestino);
            $desdeLocal = $desde->format('Y-m-d H:i:s');
            $hastaLocal = $hasta->format('Y-m-d H:i:s');
            $resultado[$key]['desde'] = $desdeLocal;
            $resultado[$key]['hasta'] = $hastaLocal;

            // Cálculo de colorclick con fechas ya convertidas
            if ($value['finalizado'] == 0) {
                $color = '#5cb24d';
            } elseif ($value['finalizado'] == 1 && $value['calificacion_curso'] == 2) {
                $color = '#9fa5aa';
            } elseif (
                $value['finalizado'] == 1 &&
                (
                    DB::queryFirstField("SELECT COUNT(*) FROM ludud_activities_users_clicks WHERE userid = %i AND activityscheduleid = %i", $user_id, $value['activity_schedule_id']) > 0
                    || $value['realizado'] == 1
                )
            ) {
                $color = '#a2ccf5';
            } elseif ($value['finalizado'] == 1 && $desdeLocal <= $ahora && $hastaLocal > $ahora) {
                $color = '#188afd';
            } elseif ($value['finalizado'] == 1 && $desdeLocal < $ahora && $hastaLocal < $ahora && $value['calificacion_curso'] != 2) {
                $color = '#f3445c';
            } else {
                $color = '#5cb24d';
            }
            $resultado[$key]['color'] = $color;

            $asistencia = self::ver($value['type'], $value['activity_schedule_id']);
            $resultado[$key]['asistio'] = ($asistencia == 2) ? 'SI' : 'NO';
        }

        $res['error'] = false;
        $res['mensaje'] = 'Operación Exitosa';
        $res['data'] = $resultado;
    } catch (MeekroDBException $e) {
        $res['error'] = true;
        $res['mensaje'] = 'Algo Salio Mal';
        $res['data'] = null;
    }
    return $res;
}


    public static function listarall($ajax = '')
    {
        $res = [];
        try {
            @session_start();
            DB::$encoding = 'utf8';
            $user_id = (int)$_SESSION['idUsuario'];

            $resultado = DB::query("SELECT DISTINCT 
                aces.activity_schedule_id, 
                sch.finalizado, 
                ins.invitation_id, 
                actus.*, 
                CASE 
                    WHEN actus.realizado = 1 THEN TRUE 
                    ELSE FALSE 
                END AS 'checked', 
                moac.activity, 
                moac.orden, 
                moac.activity_id, 
                moac.tipo, 
                moac.adjunto, 
                moac.archivo_inicio, 
                moac.porcentaje, 
                moac.review_id, 
                aces.*, 
                mo.module, 
                co.course, 
                co.type,
                actus.resultado, 
                actus.intentos AS intentos_user, 
                moac.intentos, 
                actus.archivo, 
                actus.teacher_id, 
                actus.comentarios, 
                actus.coments_teacher, 
                sch.teacher_id AS profesor,
               CASE
                     WHEN  sch.finalizado = 0 THEN '#5cb24d'
					   -- Si la calificación es 2
                    WHEN sch.finalizado = 1 AND sch.calificacion_curso = 2  THEN '#9fa5aa'  
					-- Si la actividad ya fue vista, predomina esta condición
					 WHEN sch.finalizado = 1 AND (SELECT COUNT(*) FROM ludud_activities_users_clicks lausc 
                     WHERE lausc.userid = $user_id AND aces.activity_schedule_id = lausc.activityscheduleid) > 0 OR (actus.realizado =1) THEN '#a2ccf5'                   
                    -- Si la actividad está disponible
                    WHEN sch.finalizado = 1 AND  aces.desde <= CURRENT_TIMESTAMP AND aces.hasta > CURRENT_TIMESTAMP THEN '#188afd'  
                    -- Si la actividad ya pasó y la calificación no es 2
                    WHEN sch.finalizado = 1 AND aces.desde < CURRENT_TIMESTAMP AND aces.hasta < CURRENT_TIMESTAMP AND sch.calificacion_curso != 2 THEN '#f3445c'                  
                    -- Color por defecto
                    ELSE '#5cb24d'
                END AS colorclick
            FROM 
                ludus_activities_schedule aces
                INNER JOIN ludus_modules_activities moac ON aces.activity_id = moac.activity_id
                INNER JOIN ludus_invitation ins ON aces.schedule_id = ins.schedule_id
                INNER JOIN ludus_schedule sch ON aces.schedule_id = sch.schedule_id
                INNER JOIN ludus_modules mo ON sch.module_id = mo.module_id
                INNER JOIN ludus_courses co ON co.course_id = mo.course_id
                LEFT JOIN ludus_activities_user actus ON actus.activity_schedule_id = aces.activity_schedule_id AND actus.user_id = $user_id
            WHERE 
                ins.user_id = $user_id
            GROUP BY 
                moac.activity_id
            ORDER BY 
                aces.desde DESC, mo.module_id DESC, moac.orden DESC");

            $ahora = date("Y-m-d H:i:s");
            foreach ($resultado as $key => $value) {
                $link = '';
                if ($ahora > $value['hasta']) {
                    if (is_null($value['resultado'])) {
                        $resultado[$key]['boton_responder'] = '';
                        $resultado[$key]['respondio'] = 'NO';
                    } else {
                        $resultado[$key]['boton_responder'] = '';
                        $resultado[$key]['respondio'] = 'SI';
                        $resultado[$key]['resultado'] = $value['teacher_id'] == 0 ? 'Pendiente' : $value['resultado'];
                    }
                } else {
                    if ($value['teacher_id'] == 0) {
                        if ($value['tipo'] == 'Taller' || $value['tipo'] == 'Practica' || $value['tipo'] == 'Calificacion') {
                            $link = 'op_actividades.php?id=' . $value['activity_schedule_id'];
                        }
                        if ($value['tipo'] == 'Evaluacion') {
                            $link = 'evaluar.php?review_id=' . $value['review_id'] . '&activity_schedule_id=' . $value['activity_schedule_id'];
                        }
                        $resultado[$key]['link'] = $link;
                        $resultado[$key]['respondio'] = 'NO';
                    } else {
                        $resultado[$key]['boton_responder'] = '';
                        $resultado[$key]['respondio'] = 'SI';
                        $resultado[$key]['resultado'] = $value['teacher_id'] == 0 ? 'Pendiente' : $value['resultado'];
                    }
                }
                $resultado[$key]['color'] = $value['colorclick'];  // Asignamos el color de la consulta
                $asistencia = self::ver($value['type'], $value['activity_schedule_id']);
                    $resultado[$key]['asistio'] = ($asistencia == 2) ? 'SI' : 'NO';
                
            }

            $res['error'] = false;
            $res['mensaje'] = 'Operación Exitosa';
            $res['data'] = $resultado;
        } catch (MeekroDBException $e) {
            $res['error'] = true;
            $res['mensaje'] = 'Algo Salio Mal';
            $res['data'] = null;
        }
        return $res;
    }


    public static function cursos()
    {
        $res = [];
        try {
            //code...
            @session_start();
            DB::$encoding = 'utf8';
            $user_id = (int)$_SESSION['idUsuario'];
            $resultado = DB::query("SELECT co.course_id, co.course, sch.schedule_id as 'sesion' FROM ludus_activities_schedule aces
            INNER JOIN ludus_modules_activities moac
                    ON aces.activity_id = moac.activity_id
            INNER JOIN ludus_invitation ins
                    on aces.schedule_id = ins.schedule_id
            INNER JOIN ludus_schedule sch
                    on aces.schedule_id = sch.schedule_id
            INNER JOIN ludus_modules mo
                    on sch.module_id = mo.module_id
            INNER JOIN ludus_courses co
                    on co.course_id = mo.course_id
            LEFT JOIN ludus_activities_user actus
                    ON actus.activity_schedule_id = aces.activity_schedule_id
                    and actus.user_id = $user_id
            where ins.user_id = $user_id  AND sch.finalizado = 1
             GROUP BY sch.schedule_id
            order by sch.schedule_id desc");
            // print_r($resultado);
            // die();
            $res['error'] = false;
            $res['mensaje'] = 'Operación Exitosa';
            $res['data'] = $resultado;
        } catch (MeekroDBException $e) {
            //throw $th;
            $res['error'] = true;
            $res['mensaje'] = 'Algo Salio Mal';
            $res['data'] = null;
        }
        return $res;
    }

    public static function editar($data)
    {
        @session_start();
        //  print_r($data['id']);
        // die();
        DB::$encoding = 'utf8';
        $res = [];
        try {
            if ($data['id'] === 'null') {
                // print_r('ingresando');
                // die();
                // consultar 
                $data['inv'] = (int)$data['inv'];
                $info = DB::queryFirstRow("SELECT module_result_usr_id FROM ludus_modules_results_usr WHERE invitation_id = %i", $data['inv']);

                $userId     = (int)$_SESSION['idUsuario'];
                $actId      = (int)$data['act'];
                $modResultId = (int)$info['module_result_usr_id'];
                $valor      = addslashes($data['valor']);
                $resultado = DB::query("INSERT INTO ludus_activities_user(
                    user_id,
                    activity_schedule_id,
                    module_result_usr_id,
                    resultado,
                    intentos,
                    comentarios,
                    archivo,
                    date_edition,
                    coments_teacher,
                    date_teacher,
                    realizado,
                    teacher_id
                )
                VALUES(
                    %i,
                    %i,
                    %i,
                    0,
                    0,
                    '',
                    '',
                    now(),
                    '',
                    now(),
                    '%s',
                    0)", $userId, $actId, $modResultId, $valor);
            } else {
                $data['id']    = addslashes($data['id']);
                $data['valor'] = addslashes($data['valor']);
                $resultado = DB::query("UPDATE
                                            ludus_activities_user
                                        SET
                                            realizado = '%s'
                                        WHERE
                                        activities_user_id = '%s'", $data['valor'], $data['id']);
            }
            $res['error'] = false;
            $res['mensaje'] = 'Operación Exitosa';
            $res['data'] = $resultado;
        } catch (MeekroDBException $e) {
            //throw $th;
            $res['error'] = true;
            $res['mensaje'] = 'Algo Salio Mal';
            $res['data'] = null;
        }
        return $res;
    }
    //@ jorge bonett
    public static function ActividadCheck($idAct, $estado)
    {
        @session_start();
        DB::$encoding = 'utf8';
        $user_id = (int)$_SESSION['idUsuario'];

        $result = ($estado == 1) ? self::insertEstado($idAct, $user_id) : self::eliminarEstado($idAct, $user_id);


        if ($result['error']) {

            return $result;
        }

        return $result;
    }
    public static function insertEstado($idAct, $user_id)
    {
        DB::$encoding = 'utf8';
        try {
            $idAct    = (int)$idAct;
            $user_id  = (int)$user_id;
            $response  =  db::query("INSERT INTO ludus_activities_users_realizado (activity_schedule_id,userid) values ($idAct,$user_id)");
            if ($response) {
                $res['error'] = false;
                $res['mensaje'] = 'Operación Exitosa';
                $res['data'] = $response;
            }
        } catch (MeekroDBException $e) {
            //throw $th;
            $res['error'] = true;
            $res['mensaje'] = 'Algo Salio Mal';
            $res['data'] = null;
        }
        return $res;
    }
    public static function eliminarEstado($idAct, $user_id)
    {
        DB::$encoding = 'utf8';
        try {
            $idAct    = (int)$idAct;
            $user_id  = (int)$user_id;
            $response =  db::query(" DELETE FROM ludus_activities_users_realizado  WHERE activity_schedule_id =$idAct AND userid=$user_id");
            if ($response) {
                $res['error'] = false;
                $res['mensaje'] = 'Operación Exitosa';
                $res['data'] = $response;
            }
        } catch (MeekroDBException $e) {
            //throw $th;
            $res['error'] = true;
            $res['mensaje'] = 'Algo Salio Mal';
            $res['data'] = null;
        }
        return $res;
    }
    public static function ver($tipo, $activity_schedule_id)
    {
        DB::$encoding = 'utf8';
        $userid = (int)$_SESSION['idUsuario'];

        if ($tipo == "VCT") {
            $actividad = DB::queryFirstRow("SELECT schedule_id FROM ludus_activities_schedule WHERE activity_schedule_id = %i", $activity_schedule_id);
            
            if ($actividad) {
                $scheduleId = $actividad['schedule_id'];

                $datos = DB::query("SELECT status_id FROM ludus_invitation WHERE schedule_id = %s AND user_id = %i", $scheduleId, $userid);

                if (!empty($datos)) {
                    $statusId = $datos[0]['status_id']; 
                    return ($statusId == 2) ? 2 : 0; 
                }
            }

            return 0; 
        } else {
            return 2; 
        }
    }
}
