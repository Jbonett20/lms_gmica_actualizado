<?php
// @session_start();
// echo '<pre>';
// print_r($_SERVER);
// print_r($_SESSION);
// echo '</pre>';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


$method = $_SERVER['REQUEST_METHOD'];
    switch ($method) {
        case 'POST':
            include_once('../models/virtualclass.php');
            $obj = new CursosVCT();
            switch ($_POST['opcn']) {
                case 'cambiardiapositiva':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $schedule = $vars['schedule'];
                    $diapositiva = $_POST['diapositiva'];
                    $res = $obj->cambiardiapositiva($diapositiva, $schedule);
                    echo json_encode($res);
                break;
                case 'nuevomsj':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $schedule = $vars['schedule'];
                    $msj = $_POST['msj'];
                    $idmsj = $_POST['idmsj'];
                    $res = $obj->nuevomsj($schedule, $msj, $idmsj );
                    echo json_encode($res);
                break;
                case 'msjNuevos':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $schedule = $vars['schedule'];
                    $msj_id = $_POST['msj_id'];
                    $res = $obj->msjNuevos($schedule, $msj_id );
                    echo json_encode($res);
                break;
                case 'diapositivaActual':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $schedule = $vars['schedule'];
                    $res = $obj->diapositivaActual($schedule);
                    echo json_encode($res);
                break;
                case 'levantarMano':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $_POST['schedule_id'] = $vars['schedule'];
                    $res = $obj->levantarMano($_POST);
                    echo json_encode($res);
                break;
                case 'quienLevanto':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $schedule_id = $vars['schedule'];
                    $res = $obj->quienLevanto($schedule_id);
                    echo json_encode($res);
                break;
                case 'autorizarAlumno':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $_POST['schedule_id'] = $vars['schedule'];
                    $res = $obj->autorizarAlumno($_POST);
                    echo json_encode($res);
                break;
                case 'quitarNotificaciones':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $schedule_id = $vars['schedule'];
                    $res = $obj->quitarNotificaciones($schedule_id);
                    echo json_encode($res);
                break;
                case 'validarAutorizacion':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $schedule_id = $vars['schedule'];
                    $res = $obj->validarAutorizacion($schedule_id);
                    echo json_encode($res);
                break;
                case 'finAlumnoTransmisor':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $schedule_id = $vars['schedule'];
                    $res = $obj->finAlumnoTransmisor($schedule_id);
                    echo json_encode($res);
                    break;
                case 'cargarPregunta':
                    // $partes = parse_url($_SERVER['HTTP_REFERER']);
                    // parse_str($partes['query'], $vars);
                    // $_POST = $vars['schedule'];
                    $res = $obj->cargarPregunta($_POST['question_id']);
                    echo $res;
                break;
                case 'responderPreguntas':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $_POST['schedule_id'] = $vars['schedule'];
                    $res = $obj->responderPreguntas($_POST);
                    echo json_encode($res);
                break;
                case 'conectados':
                    $partes = parse_url($_SERVER['HTTP_REFERER']);
                    parse_str($partes['query'], $vars);
                    $schedule_id = $vars['schedule'];
                    $res = $obj->conectados($schedule_id);
                    echo json_encode($res);
                break;
                // case inscripcion, se trae del controlador vct_details, tal cual como está allá
                case 'inscripcion':
                    $database_class = new CursosVCT();
                    @session_start();
                    $usuarioid= $_SESSION['idUsuario'];
                    $yaRegistrado = $database_class->yaInscrito( $_SESSION['idUsuario'], $_POST['schedule'], "../" );
                    $DetallesProgramacion = $database_class->DetProgramacion($_POST['schedule'], '../');
                    $updateAsis= $database_class->updateAsistencia($_POST['schedule'], $usuarioid,'../');
                    //permite el acceso al instructor
                    //o super administradores
                    if( isset( $_SESSION['idUsuario']) && $_SESSION['idUsuario'] == $DetallesProgramacion['teacher_id'] ){
                        $validacion = array( "resultado" => "si", "mensaje" => "Ingreso del instructor" );
                    }else{
                        // si no esta registrado -> $yaRegistrado = 0
                        if( ( isset( $yaRegistrado ) && $yaRegistrado == 0 ) ){
                            // si no han pasado 10 min de la capacitacion
                            //if( $_POST['tiempo'] < 900000 ){
                                $registro = $database_class->inscribirseCurso( $DetallesProgramacion['module_id'], $_POST['id'], $_POST['schedule'], "../" );
                                //valida si se pudo realizar la inscripcion
                                if( isset( $registro ) && $registro > 0 ){
                                    $validacion = array( "resultado" => "si", "mensaje" => "registro OK" );
                                }else{
                                    $validacion = array( "resultado" => "no", "mensaje" => "No se pudo realizar la inscripcion" );
                                }
                            // }else{ // si ya pasaron 10 min
                            // 	$validacion = array( "resultado" => "no", "mensaje" => "Ya han transcurrido 10 minutos de la capacitación, permitidos para la inscripcion" );
                            // }
                        }elseif( isset( $yaRegistrado ) && $yaRegistrado == 1 ){ // si el registro es = 1 es decir ya registrado
                            $validacion = array( "resultado" => "si", "mensaje" => "ya registro OK" );
                            //agregar un filtro para no ingresar si ya se termino el curso
                        }else{
                            $validacion = array( "resultado" => "No", "mensaje" => "Multiples registros" );
                        }
                    }
                    echo( json_encode( $validacion ) );
                break;
                case 'finalizar_curso':

                    
                    $module_result_usr = 0;
                    $waybills = 0;
                    $p = $_POST;
                    try {
                        //actualizo el estado de los que NO ingresaron al curso
                        $p['status_id'] = 3;
                        $no_asistio = CursosVCT::actualizarAsistencia( $p );
                       /*  print_r($no_asistio);
                        return; */
                        //actualizo el estado de los que SI ingresaron al curso
                        $p['status_id'] = 2;
                        $asistio = CursosVCT::actualizarAsistencia( $p );
                        //genero los registros a insertar en el ludus_modules_results_usr
                        $listado = CursosVCT::listadoParticipantes( $p );
                        //$refuerzos = CursosVCT::listadoParticipantesRefuerzo( $p );
                        if( $no_asistio >= 0 && $asistio >= 0 ){
                            foreach ( $listado as $key => $l ) {
                                $resultado_insert = CursosVCT::insertarNotaDefecto( $l );
                                if( $resultado_insert > 0 ) $module_result_usr ++;
                            }//fin foreach => inserta notas module_result_usr_id
        
                        // foreach ( $refuerzos as $key => $r ) {
                        //     $resultado_insert_r = CursosVCT::insertarNotaRefuerzo( $r );
                        //     if( $resultado_insert_r > 0 ) $waybills ++;
                        // }//fin foreach => inserta ev refuerzo
        
                        }// fin if

                        CursosVCT::finalizarCurso( $p ); // cambia el estado del curso a 2
                       
                        if( $asistio >= 0 && $no_asistio >= 0 ){
                            $datos_res = [
                                "error" => false,
                                "message" => "El curso a finalizado con éxito, las actividades ya se encuentran disponibles",
                                "asistieron" => $asistio,
                                "no_asistieron" => $no_asistio,
                                "evaluaciones" => $module_result_usr,
                                "refuerzo" => $waybills
                            ];
                        }else{
                            $datos_res = [
                                "error" => false,
                                "message" => "Ya se ha realizado el cierre de este curso"
                            ];
                        }
        
                    } catch (\Exception $e) {
                        $datos_res = [ "error" => true, "message" => $e ];
                    }
                    //var_dump($datos_res);
                    echo json_encode($datos_res);
                break;
            }// fin switch $_POST['opcn']        
        break;
        case 'GET':
            if (!isset($_GET['schedule']) or !isset($_GET['schedule']) ) {
                header("Location: index.php");
            }elseif(isset($_GET['id'])){
                include_once('models/virtualclass.php');
                $cursos_Class = new CursosVCT();
                $course_id = $_GET['id'];
                $schedule_id = $_GET['schedule'];
                $ahora = date("Y-m-d")." ".(date("H")).":".date("i:s");
                $DetallesProgramacion = $cursos_Class->DetProgramacion($schedule_id);
                if($DetallesProgramacion['curso_cerrado'] == 'si'){ echo "Curso finalizado"; die();}
                $invitado = $cursos_Class->invitado( $_SESSION['idUsuario'], $schedule_id );
                
                //Si el usuarios está invitado, 1 = invitado, 0 no invitado
                if( $invitado == 1 ){
                    // validamos si está inscrito
                    $yaRegistrado = $cursos_Class->yaInscrito( $_SESSION['idUsuario'], $schedule_id, "" );

                    if( $yaRegistrado == 0 ){
                        $registro = $cursos_Class->inscribirseCurso( $DetallesProgramacion['module_id'], $DetallesProgramacion['course_id'], $schedule_id, "" );
                    }
                }
                $inscritoCourse = $cursos_Class->consultaInscripcion( $course_id, $schedule_id );
                $registroConfiguracionDetail = $cursos_Class->consultaRegistroDetail($course_id);
                $comentarios = $cursos_Class->consultaComentarios($schedule_id);
                $auxiliares = !empty($DetallesProgramacion['auxiliar']) ? explode(',', $DetallesProgramacion['auxiliar']) : [];
                //print_r($auxiliares);
                // die();
                if( ( $invitado == 1 && $inscritoCourse ) || $DetallesProgramacion['teacher_id'] == $_SESSION['idUsuario'] || $_SESSION['max_rol'] >= 5 || (!empty($auxiliares) && in_array($_SESSION['idUsuario'], $auxiliares)) ){
                    $registrados = $cursos_Class->consultaRegistros($course_id,$schedule_id);
                    $registroConfiguracionDetail = $cursos_Class->consultaRegistroDetail($course_id);
                    $comentarios = $cursos_Class->consultaComentarios($schedule_id);
                    $diapositivas = $cursos_Class->get_diapositivas($schedule_id);
                    // $programaciones = $cursos_Class->consultarProgramaciones($course_id);
                    // $cantidadRegistrados= count($registrados);
                    // $horarioCurso = $cursos_Class->horarios($schedule_id);
                    // $archivosVCT = $cursos_Class->consultaVCTFiles( $schedule_id );
                }else{
                    header("Location: index.php");
                }
            }

            include_once('models/virtualclass.php');
            $cursos_Class = new CursosVCT();
            $schedule_id = $_GET['schedule'];
            $id = $_GET['id'];

            if(isset($_GET['alumnoTransmisor'])){
                $valida = $cursos_Class->alumnoTransmisor($schedule_id);
                //echo 'SI intenta transmitir';
                if (count($valida) == 0 ){
                    // echo 'No autorizADO';
                    // die();
                    header('Location: virtualclass.php?token=f9a324946c883db2f221d80c457b1144&_valSco=50203f8bc0ac1121b683a40f1c55d7fd&opcn=ver&id='.$id.'&schedule='.$schedule_id);
                }
            }
            else{
                $valida = $cursos_Class->alumnoTransmisor($schedule_id);
                //echo 'No intenta transmitir';
                if (count($valida) > 0 ){
                    // echo 'Autorizado';
                    // die();
                    header('Location: virtualclass.php?token=f9a324946c883db2f221d80c457b1144&_valSco=50203f8bc0ac1121b683a40f1c55d7fd&opcn=ver&id='.$id.'&schedule='.$schedule_id.'&alumnoTransmisor=1');
                }
            }
        break;
      }
