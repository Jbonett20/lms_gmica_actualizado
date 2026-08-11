<?php
if (isset($_GET['opcn'])) {
    include_once('models/preguntas.php');
    $Preguntas_Class = new Preguntas();
    $numero_resp = 0;
    if (isset($_GET['id'])) {
        $numero_resp = Preguntas::respuestasPregunta($_GET['id'], '');
        //consultas individuales
        $id_answer1 = "";
        $id_answer2 = "";
        $id_answer3 = "";
        $id_answer4 = "";
        $id_answer5 = "";
        $id_answer6 = "";
        $id_answer7 = "";
        $id_answer8 = "";
        $id_answer9 = "";
        $id_answer10 = "";
        $answer1 = "";
        $answer2 = "";
        $answer3 = "";
        $answer4 = "";
        $answer5 = "";
        $answer6 = "";
        $answer7 = "";
        $answer8 = "";
        $answer9 = "";
        $answer10 = "";
        $RespSel = "0";
        $img_answer1 = "";
        $img_answer2 = "";
        $img_answer3 = "";
        $img_answer4 = "";
        $img_answer5 = "";
        $img_answer6 = "";
        $img_answer7 = "";
        $img_answer8 = "";
        $img_answer9 = "";
        $img_answer10 = "";

        $registroConfiguracion = $Preguntas_Class->consultaRegistro($_GET['id']);
        $RespuestasEvaluacion = $Preguntas_Class->consultaRespuestas($_GET['id']);
        $ctrl = 1;
        $RespSel = "0";
        foreach ($RespuestasEvaluacion as $iID => $aInfo) {
            if ($ctrl == 1) {
                $id_answer1 = $aInfo['answer_id'];
                $answer1 = $aInfo['answer'];
                $img_answer1 = $aInfo['source'];
                if ($aInfo['result'] == "SI") {
                    $RespSel = "1";
                }
            } elseif ($ctrl == 2) {
                $id_answer2 = $aInfo['answer_id'];
                $answer2 = $aInfo['answer'];
                $img_answer2 = $aInfo['source'];
                if ($aInfo['result'] == "SI") {
                    $RespSel = "2";
                }
            } elseif ($ctrl == 3) {
                $id_answer3 = $aInfo['answer_id'];
                $answer3 = $aInfo['answer'];
                $img_answer3 = $aInfo['source'];
                if ($aInfo['result'] == "SI") {
                    $RespSel = "3";
                }
            } elseif ($ctrl == 4) {
                $id_answer4 = $aInfo['answer_id'];
                $answer4 = $aInfo['answer'];
                $img_answer4 = $aInfo['source'];
                if ($aInfo['result'] == "SI") {
                    $RespSel = "4";
                }
            } elseif ($ctrl == 5) {
                $id_answer5 = $aInfo['answer_id'];
                $answer5 = $aInfo['answer'];
                $img_answer5 = $aInfo['source'];
                if ($aInfo['result'] == "SI") {
                    $RespSel = "5";
                }
            } elseif ($ctrl == 6) {
                $id_answer6 = $aInfo['answer_id'];
                $answer6 = $aInfo['answer'];
                $img_answer6 = $aInfo['source'];
                if ($aInfo['result'] == "SI") {
                    $RespSel = "6";
                }
            } elseif ($ctrl == 7) {
                $id_answer7 = $aInfo['answer_id'];
                $answer7 = $aInfo['answer'];
                $img_answer7 = $aInfo['source'];
                if ($aInfo['result'] == "SI") {
                    $RespSel = "7";
                }
            } elseif ($ctrl == 8) {
                $id_answer8 = $aInfo['answer_id'];
                $answer8 = $aInfo['answer'];
                $img_answer8 = $aInfo['source'];
                if ($aInfo['result'] == "SI") {
                    $RespSel = "8";
                }
            } elseif ($ctrl == 9) {
                $id_answer9 = $aInfo['answer_id'];
                $answer9 = $aInfo['answer'];
                $img_answer9 = $aInfo['source'];
                if ($aInfo['result'] == "SI") {
                    $RespSel = "9";
                }
            } elseif ($ctrl == 10) {
                $id_answer10 = $aInfo['answer_id'];
                $answer10 = $aInfo['answer'];
                $img_answer10 = $aInfo['source'];
                if ($aInfo['result'] == "SI") {
                    $RespSel = "10";
                }
            }
            $ctrl++;
        }
        //$listadosCursos = $Preguntas_Class->consultaCursos('');
    } else {
        $registroConfiguracion['nombre_lista'] = "";
        //$listadosCursos = $Preguntas_Class->consultaCursos('');
    }
    $grupos = $Preguntas_Class->consultarGrupos();
} else if (isset($_POST['opcn'])) {
    //operaciones con los datos
    
    include_once('../models/preguntas.php');
    $Preguntas_Class = new Preguntas();
    $imagen_pregunta = "";
    $imagen_respuesta = "";
    $cant_pregunta = 0;
    if (isset($_FILES['image_new']) && $_FILES['image_new']['tmp_name'] != "") {
        if (isset($_FILES['image_new']['tmp_name'])) {
            $new_name1 = "GM_LUDUS_PR";
            $new_name1 .= date("Ymdhis");
            $extencionImg = explode('/', $_FILES['image_new']['type']);
            $new_extension1 = '.' . $extencionImg['1'];
            $new_name1 .= $new_extension1;
            $resultArchivo1 = copy($_FILES["image_new"]["tmp_name"], "../../assets/gallery/source/" . $new_name1);
            $imagen_pregunta = $resultArchivo1 == 1 ? $new_name1 : "";
            if ($_POST['opcn'] == "crear") {
                $resultado = $Preguntas_Class->CrearPreguntasNew($_POST['question'], $_POST['grupo'], $_POST['type'], 1, $imagen_pregunta);
            } else if ($_POST['opcn'] == "editar") {
                $resultado = $Preguntas_Class->ActualizarPreguntasNew($_POST['idElemento'], $_POST['question'], $_POST['status_id'], $_POST['grupo'], $_POST['type'], $_POST['type_response'], $imagen_pregunta);
            }
        }
    } else {
        if ($_POST['opcn'] == "crear") {
            $resultado = $Preguntas_Class->CrearPreguntasNew($_POST['question'], $_POST['grupo'], $_POST['type'], 1, $imagen_pregunta);
        } else if ($_POST['opcn'] == "editar") {
            $imagen_pregunta = $_POST['imgant'];
            $resultado = $Preguntas_Class->ActualizarPreguntasNew($_POST['idElemento'], $_POST['question'], $_POST['status_id'], $_POST['grupo'], $_POST['type'], $_POST['type_response'], $imagen_pregunta);
        }
    }
    foreach ($_POST as $key => $value) {
        $array = ['answer1', 'answer2', 'answer3', 'answer4', 'answer5', 'answer6', 'answer7', 'answer8', 'answer9', 'answer10'];
        if (!in_array($key, $array)) {
            continue;
        }
        if (empty($value)) {
            continue;
        }
        $buena = $_POST['answer' . $_POST['RespSel']] == $value ? 'SI' : 'NO';
        $cant_pregunta += 1;
        $imagen_respuesta = "";
        if (isset($_FILES['img_' . $key]) && $_FILES['img_' . $key]['tmp_name'] != "") {
            if (isset($_FILES['img_' . $key]['tmp_name'])) {
                $new_name1 = "GM_LUDUS_" . strtoupper($key);
                $new_name1 .= date("Ymdhis");
                $extencionImg = explode('/', $_FILES['img_' . $key]['type']);
                $new_extension1 = '.' . $extencionImg['1'];
                $new_name1 .= $new_extension1;
                $resultArchivo1 = copy($_FILES['img_' . $key]["tmp_name"], "../../assets/gallery/source/" . $new_name1);
                $imagen_respuesta = $resultArchivo1 == 1 ? $new_name1 : "";
                if ($_POST['opcn'] == "crear") {
                    $Preguntas_Class->CrearRepuestas($resultado, $value, $imagen_respuesta, $buena);
                } else if ($_POST['opcn'] == "editar") {
                    $Preguntas_Class->ActualizarRepuestas($_POST['id_' . $key], $value, $imagen_respuesta, $buena);
                }
            }
        } else {
            if ($_POST['opcn'] == "crear") {
                $Preguntas_Class->CrearRepuestas($resultado, $value, $imagen_respuesta, $buena);
            } else if ($_POST['opcn'] == "editar") {
                $imagen_respuesta = $_POST['img_ant_' . $key];
                $Preguntas_Class->ActualizarRepuestas($_POST['id_' . $key], $value, $imagen_respuesta, $buena);
            }
        }
    }
    if ($cant_pregunta > 0) {
        echo ('{"resultado":"SI"}');
    } else {
        echo ('{"resultado":"NO"}');
    }
} else if (isset($_GET['action']) && ($_GET['action'] == "getElementsAjax")) {
    //consultas Preguntas
    // SQL limit
    $sLimit = '';
    if (isset($_GET['iDisplayStart']) && $_GET['iDisplayLength'] != '-1') {
        $sLimit = 'LIMIT ' . (int)$_GET['iDisplayStart'] . ', ' . (int)$_GET['iDisplayLength'];
    }
    $sOrder = ' ORDER BY c.code';
    if (isset($_GET['iSortCol_0'])) {
        if ($_GET['iSortCol_0'] == '0') {
            $sOrder = ' ORDER BY c.code ' . $_GET['sSortDir_0'];
        } elseif ($_GET['iSortCol_0'] == '1') {
            $sOrder = ' ORDER BY c.question ' . $_GET['sSortDir_0'];
        } elseif ($_GET['iSortCol_0'] == '2') {
            $sOrder = ' ORDER BY c.type ' . $_GET['sSortDir_0'];
        } elseif ($_GET['iSortCol_0'] == '3') {
            $sOrder = ' ORDER BY s.first_name, s.last_name ' . $_GET['sSortDir_0'];
        } elseif ($_GET['iSortCol_0'] == '4') {
            $sOrder = ' ORDER BY c.date_edition ' . $_GET['sSortDir_0'];
        } else {
            $sOrder = ' ORDER BY c.status_id ' . $_GET['sSortDir_0'];
        }
    }
    $sWhere = '';
    if (isset($_GET['sSearch']) && $_GET['sSearch'] != '') {
        $sWhere = $_GET['sSearch'];
    }
    include_once('../models/preguntas.php');
    $Preguntas_Class = new Preguntas();
    $datosConfiguracion = $Preguntas_Class->consultaDatosPreguntas($sWhere, $sOrder, $sLimit);
    $cantidad_datos = $Preguntas_Class->consultaCantidadFull($sWhere, $sOrder, $sLimit);

    $output = array(
        'sEcho' => intval($_GET['sEcho']),
        'iTotalRecords' => count($datosConfiguracion),
        'iTotalDisplayRecords' => $cantidad_datos,
        'aaData' => array()
    );
    session_start();
    foreach ($datosConfiguracion as $iID => $aInfo) {
        if ($aInfo['status_id'] == 1) {
            $val_estado = '<div style="text-align: center;"><span style="text-align: center; background-color: #609450;" class="label label-success">Activo</span></div>';
        } elseif ($aInfo['status_id'] == 2) {
            $val_estado = '<div style="text-align: center;"><span style="text-align: center; background-color: #BD272C;" class="label label-success">Inactivo</span></div>';
        } else {
            $val_estado = '<div style="text-align: center;"><span style="text-align: center; background-color: #BD272C;" class="label label-success">Error</span></div>';
        }

        if ($aInfo['type'] == 1) {
            $val_tipo = '<div style="text-align: center;"><span style="text-align: center;" class="label label-success">Evaluación Abierta</span></div>';
        } elseif ($aInfo['type'] == 2) {
            $val_tipo = '<div style="text-align: center;"><span style="text-align: center;" class="label label-inverse">Encuesta Abierta</span></div>';
        } elseif ($aInfo['type'] == 3) {
            $val_tipo = '<div style="text-align: center;"><span style="text-align: center;" class="label label-important">Evaluación Curso</span></div>';
        } else {
            $val_tipo = '<div style="text-align: center;"><span style="text-align: center;" class="label label-danger">Encuesta Curso</span></div>';
        }

        $valOpciones = '';
        if ($_SESSION['max_rol'] >= 5) {
            $valOpciones = '<div style="display: flex; gap: 4px; justify-content: center; align-items: center;">
                                <a href="op_pregunta.php?opcn=editar&id=' . $aInfo['question_id'] . '" style="text-align: center; background-color: #609450;  margin-bottom: 2px;"" class="label label-success">
                                    <i class="fa fa-pencil" style="color:white"></i>
                                </a>
                                <span data-id=' . $aInfo['question_id'] . ' class="btn-eliminar btn label label-danger" style="border-radius: 3px;">
                                    <i class="fa fa-trash-o" 
                                        style="color:white" >
                                    </i>
                                </span>
                                
                            </div>';
        }
        $aItem = array(
            '<span style="display: block; text-align: center;">' . $aInfo['code'] . '</span>',
            '<span style="display: block; text-align: center;">' . $aInfo['question'] . '</span>',
            $val_tipo,
            '<span style="display: block; text-align: center;">' . $aInfo['nom_edita'] . ' ' . $aInfo['ape_edita'] . '</span>',
            '<span style="display: block; text-align: center;">' . $aInfo['date_edition'] . '</span>',
            $val_estado,
            $valOpciones,
            'DT_RowId' => $aInfo['question_id']
        );
        $output['aaData'][] = $aItem;
    }
    echo json_encode($output);
} elseif (isset($_POST['opc']) && $_POST['opc'] === 'eliminar') {

    header('Content-Type: application/json');
    include_once('../models/preguntas.php');
    include_once('../../config/init_db.php');

    $resultado = [];
    DB::$error_handler = false;
    DB::$throw_exception_on_error = true;

    try {
        DB::startTransaction();
        $rep = Preguntas::preguntaIsReviews($_POST["id"]);
        
        if ($rep["error"]) {
            throw new Exception($rep["msj"]);
        }
        $rep2 = Preguntas::preguntaEliminar($_POST["id"]);
        if ($rep2["error"]) {
            throw new Exception($rep2["msj"]);
        }
        DB::commit();
        http_response_code(200);
        $resultado["message"] = "Pregunta eliminada con éxito";
    } catch (Exception $e) {
        DB::rollback();
        http_response_code(400);
        $resultado["message"] = $e->getMessage();
        $resultado["error_type"] = get_class($e);
    }
    DB::$error_handler = 'meekrodb_error_handler';
    DB::$throw_exception_on_error = false;
    DB::disconnect();
    echo json_encode($resultado);
    exit;
} else {
    include_once('models/preguntas.php');
    $Preguntas_Class = new Preguntas();
    $cantidad_datos = $Preguntas_Class->consultaCantidad();
    $grupos = $Preguntas_Class->consultarGrupos();
}
unset($Preguntas_Class);
