<?php include('src/seguridad.php'); ?>
<?php include('controllers/preguntas.php');
$location = 'education';
?>
<!DOCTYPE html>

<html
    class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat">

<head>
    <?php include('src/tittle.php'); ?>
    <?php include('src/header.php'); ?>
    <style>
        #contenedor {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            /* Fondo semitransparente */
            display: grid;
            place-items: center;
            /* Centra todos los elementos en el contenedor */
            color: #FFF;
            z-index: 9999;
            /* Asegura que quede encima de otros elementos */
            text-align: center;
        }

        /* Estilo de texto "Cargando..." */
        .cargando {
            margin-top: 4%;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        /* Estilo para la rueda de carga */
        .rueda {
            margin-top: 15%;
            border: 10px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-left-color: transparent;
            width: 80px;
            height: 80px;
            animation: giro 1s linear infinite;
        }

        @keyframes giro {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>

</head>

<body class="document-body ">
    <div class="container-fluid menu-hidden sidebar-hidden-phone fluid menu-left">
        <div id="wrapper">
            <?php include('src/menu.php'); ?>
            <div id="content">
                <?php include('src/top_nav_bar.php'); ?>
                <ul class="breadcrumb">
                    <li>Estás aquí: </li>
                    <li><a href="../admin/" class="glyphicons circle_question_mark"><i></i> LUDUS LMS</a></li>
                    <li class="divider"><i class="fa fa-caret-right"></i></li>
                    <li><a href="../admin/preguntas.php">Configuración Banco de Preguntas</a></li>
                </ul>
                <div class="innerLR">
                    <div class="innerB">
                        <h2 class="margin-none pull-left">Banco de Preguntas </h2>
                        <div class="clearfix"></div>
                    </div>

                    <div class="widget widget-heading-simple widget-body-white">
                        <div class="widget-body">
                            <div class="row">
                                <div class="col-md-10">
                                </div>
                                <div class="col-md-2">
                                    <?php if (isset($_GET['back']) && $_GET['back'] == "inicio") { ?>
                                        <h5><a href="../admin/" class="glyphicons no-js unshare"><i></i>Regresar</a>
                                            <h5>
                                            <?php } else { ?>
                                                <h5><a href="preguntas.php"
                                                        class="glyphicons no-js unshare"><i></i>Regresar</a>
                                                    <h5>
                                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="widget widget-heading-simple widget-body-white">
                        <!-- Widget heading -->
                        <div class="widget-head">
                            <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'nuevo')) { ?><h4
                                    class="heading glyphicons list"><i></i> Agregar ítem</h4><?php } ?>
                            <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar')) { ?><h4
                                    class="heading glyphicons list"><i></i> Editar ítem</h4><?php } ?>
                        </div>
                        <!-- // Widget heading END -->
                        <div class="widget-body innerAll inner-2x">

                            <?php if (isset($numero_resp) && $numero_resp > 0): ?>
                                <div class="alert alert-warning">
                                    <strong>Importante!</strong> Esta pregunta ya tiene respuestas vinculadas, no es posible
                                    editarla
                                </div>
                            <?php endif; ?>
                            <br>
                            <!-- precarga -->
                            <div id="contenedor" style="display:none;">
                                <div class="rueda"></div>
                                <div class="cargando">Cargando...</div>
                            </div>
                            <form id="formulario_data" method="POST" enctype="multipart/form-data" autocomplete="off">
                                <!-- Row -->
                                <div class="row innerLR">
                                    <div class="col-md-1"></div>
                                    <!-- Column -->
                                    <!-- <div class="col-md-5">
                                        <div class="form-group">
                                            <label class="col-md-4 control-label" for="code"
                                                style="padding-top:8px;">Código:</label>
                                            <div class="col-md-8"><input class="form-control" id="code" name="code"
                                                    type="text" placeholder="Código de la pregunta"
                                                    <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>value="<?php echo $registroConfiguracion['code']; ?>"
                                                    <?php } ?> /></div>
                                        </div>
                                    </div> -->
                                    <div class="col-md-5">
                                        <!-- Group -->
                                        <div class="form-group" style="display: none;">
                                            <label class="col-md-5 control-label" for="type"
                                                style="padding-top:8px;">Tipo de Pregunta:</label>
                                            <div class="col-md-7">
                                                <select style="width: 100%;" id="type" name="type">
                                                    <option value="1"
                                                        <?php if (isset($registroConfiguracion['type']) && $registroConfiguracion['type'] == "1") { ?>selected="selected"
                                                        <?php } ?>>Evaluación Abierta</option>
                                                    <option value="2"
                                                        <?php if (isset($registroConfiguracion['type']) && $registroConfiguracion['type'] == "2") { ?>selected="selected"
                                                        <?php } ?>>Encuesta Abierta</option>
                                                    <option value="3"
                                                        <?php if (isset($registroConfiguracion['type']) && $registroConfiguracion['type'] == "3") { ?>selected="selected"
                                                        <?php } ?>>Evaluación Curso</option>
                                                    <option value="4"
                                                        <?php if (isset($registroConfiguracion['type']) && $registroConfiguracion['type'] == "4") { ?>selected="selected"
                                                        <?php } ?>>Encuesta Curso</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- // Group END -->
                                    </div>
                                    <div class="col-md-1"></div>
                                </div>
                                <!-- // Row END -->
                                <div class="separator"></div>
                                <div class="row innerLR">
                                    <div class="col-md-5 col-md-offset-1">
                                        <div class="form-group">
                                            <label class="col-md-4 control-label" for="code"
                                                style="padding-top:8px;">Grupo:</label>
                                            <div class="col-md-8">
                                                <select style="width: 100%;" id="grupo" name="grupo" required>
                                                    <option></option>
                                                    <option value="NEW">AGREGAR NUEVO GRUPO</option>
                                                    <?php foreach ($grupos as $key => $value) { ?>
                                                        <option <?php if(isset($registroConfiguracion['grupo']) && $registroConfiguracion['grupo'] == $value["grupo"]){ echo "selected='selected'";} ?> value="<?php echo $value["grupo"]; ?>"><?php echo $value["grupo"]; ?></option>

                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="separator"></div>

                                <!-- Row -->
                                <div class="row innerLR">
                                    <div class="col-md-1"></div>
                                    <!-- Column -->
                                    <div class="col-md-10">
                                        <!-- Group -->
                                        <div class="form-group">
                                            <label class="col-md-2 control-label" for="question"
                                                style="padding-top:8px;">Pregunta:</label>
                                            <div class="col-md-10"><input class="form-control" id="question"
                                name="question" type="text" placeholder="Texto de la pregunta"
                                <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>value="<?php echo htmlspecialchars($registroConfiguracion['question'], ENT_QUOTES, 'UTF-8'); ?>"
                                <?php } ?> /></div>
                                        <!-- // Group END -->
                                    </div>
                                    <!-- // Column END -->
                                    <!-- Column -->
                                    <div class="col-md-1"></div>
                                    <!-- // Column END -->
                                </div>
                                <!-- // Row END -->
                                <div class="separator"></div>
                                <!-- Row -->
                                <div class="row innerLR">
                                    <div class="col-md-1"></div>
                                    <!-- Column -->
                                    <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>
                                        <input type="hidden" id="imgant" name="imgant"
                                            value="<?php echo ($registroConfiguracion['source']); ?>">
                                    <?php } ?>

                                    <div class="col-md-5">
                                        <div class="fileupload fileupload-new margin-none" data-provides="fileupload">
                                            <span class="btn btn-default btn-file">
                                                <span class="fileupload-new">Seleccionar Imagen (JPG
                                                    únicamente)</span>
                                                <span class="fileupload-exists">Cambiar Imagen</span>
                                                <input type="file" class="margin-none" id="image_new"
                                                    data-id="ImgPregunta" name="image_new" />
                                            </span>
                                            <span class="fileupload-preview"></span>
                                            <a href="#" class="close fileupload-exists" data-dismiss="fileupload"
                                                style="float: none">&times;</a>
                                        </div>
                                    </div>
                                    <!-- // Column END -->
                                    <!-- Column -->
                                    <div class="col-md-5" style="display:none">

                                        <div class=" form-group">
                                            <label class="col-md-5 control-label" for="type_response"
                                                style="padding-top:8px;">Tipo de Respuesta:</label>
                                            <div class="col-md-7">
                                                <select style="width: 100%;" id="type_response" name="type_response">
                                                    <option value="1" selected
                                                        <?= isset($registroConfiguracion['type_response']) && $registroConfiguracion['type_response'] == "1" ? "selected" : "" ?>>
                                                        Selección Múltiple</option>
                                                    <option value="2"
                                                        <?= isset($registroConfiguracion['type_response']) && $registroConfiguracion['type_response'] == "2" ? "selected" : "" ?>>
                                                        Respuesta Abierta</option>
                                                </select>
                                            </div>
                                        </div>

                                    </div>
                                    <!-- // Column END -->
                                    <!-- Column -->
                                    <div class="col-md-1" style="text-align: center;">
                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver' || $_GET['opcn'] == 'nuevo')) { ?>
                                            <a href="../assets/gallery/source/<?php if (isset($registroConfiguracion['source']) && $registroConfiguracion['source'] != "") {
                                                                                    echo ($registroConfiguracion['source']);
                                                                                } ?>"
                                                target="_blank">
                                                <img id="ImgPregunta" style="width:100px;"
                                                    src="../assets/gallery/source/<?php if (isset($registroConfiguracion['source']) && $registroConfiguracion['source'] != "") {
                                                                                        echo ($registroConfiguracion['source']);
                                                                                    } ?>"
                                                    alt="" class="img-responsive padding-none border-none" />
                                            </a>
                                        <?php }  ?>
                                    </div>
                                    <!-- // Column END -->
                                </div>
                                <!-- // Row END -->
                                <div class="separator"></div>
                                <!-- Row -->
                                <div class="row innerLR">
                                    <div class="col-md-1"></div>
                                    <!-- Column -->
                                    <div class="col-md-5">
                                    </div>
                                    <!-- // Column END -->
                                    <!-- Column -->
                                    <div class="col-md-5">
                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar')): ?>
                                            <!-- Group -->
                                            <div class="form-group">
                                                <label class="col-md-5 control-label" for="status_id"
                                                    style="padding-top:8px;">Estado:</label>
                                                <div class="col-md-7">
                                                    <select style="width: 100%;" id="status_id" name="status_id">
                                                        <option value="1"
                                                            <?= $registroConfiguracion['status_id'] == "1" ? "selected" : "" ?>>
                                                            Activo</option>
                                                        <option value="2"
                                                            <?= $registroConfiguracion['status_id'] == "2" ? "selected" : "" ?>>
                                                            Inactivo</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <!-- // Group END -->
                                        <?php endif ?>
                                    </div>
                                    <!-- // Column END -->
                                    <!-- Column -->
                                    <div class="col-md-1"></div>
                                    <!-- // Column END -->
                                </div>
                                <!-- // Row END -->
                                <div class="separator"></div>
                                <!-- Row -->
                                <div class="row innerLR">
                                    <!-- Column -->
                                    <div class="col-md-12">
                                        <table
                                            class="display table table-striped table-bordered table-condensed table-primary table-vertical-center js-table-sortable">
                                            <!-- Table heading -->
                                            <thead>
                                                <tr>
                                                    <th class="center" data-hide="phone,tablet" style="width: 60%;">
                                                        RESPUESTA
                                                    </th>
                                                    <th class="center" data-hide="phone,tablet" style="width: 15%;">
                                                        ACTUAL</th>
                                                    <th class="center" data-hide="phone,tablet" style="width: 15%;">
                                                        CAMBIAR IMAGEN</th>
                                                    <th class="center" data-hide="phone,tablet" style="width: 10%;">
                                                        CORRECTA?</th>
                                                </tr>
                                            </thead>
                                            <!-- // Table heading END -->
                                          <tbody>
                                                <tr class="reg_busqueda">
                                                    <td align="center">
                                                        <input class="form-control center" id="answer1" name="answer1"
                                                            type="text"
                                                            placeholder="Texto de la respuesta 1 (Obligatoria)"
                                                            <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>value="<?php echo htmlspecialchars($answer1, ENT_QUOTES, 'UTF-8'); ?>"
                                                            <?php } ?> />
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver' || $_GET['opcn'] == 'nuevo')) { ?>
                                                            <img id="ImgResp1" style="width:100px;"
                                                                src="../assets/gallery/source/<?php if ($img_answer1 != "") {
                                                                                                    echo htmlspecialchars($img_answer1, ENT_QUOTES, 'UTF-8');
                                                                                                } ?>"
                                                                alt="" class="img-responsive padding-none border-none" />
                                                        <?php } ?>
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>
                                                            <input type="hidden" id="img_ant_answer1" name="img_ant_answer1"
                                                                value="<?php echo htmlspecialchars($img_answer1, ENT_QUOTES, 'UTF-8'); ?>">
                                                            <input type="hidden" id="id_answer1" name="id_answer1"
                                                                value="<?php echo htmlspecialchars($id_answer1, ENT_QUOTES, 'UTF-8'); ?>">
                                                        <?php } ?>
                                                        <div class="fileupload fileupload-new margin-none"
                                                            data-provides="fileupload">
                                                            <span class="btn btn-default btn-file">
                                                                <span class="fileupload-new">Seleccionar Imagen (JPG
                                                                    únicamente)</span>
                                                                <span class="fileupload-exists">Cambiar Imagen</span>
                                                                <input type="file" class="margin-none"
                                                                    data-id="ImgResp1" id="img_answer1"
                                                                    name="img_answer1" />
                                                            </span>
                                                            <span class="fileupload-preview"></span>
                                                            <a href="#" class="close fileupload-exists"
                                                                data-dismiss="fileupload"
                                                                style="float: none">&times;</a>
                                                        </div>
                                                    </td>
                                                    <td align="center">
                                                        <input type="radio" name="RespSel" id="RespSel1" value="1"
                                                            <?php if (isset($RespSel) && $RespSel == "1") { ?>checked="checked"
                                                            <?php } ?>>
                                                    </td>
                                                </tr>
                                                <tr class="reg_busqueda">
                                                    <td align="center">
                                                        <input class="form-control center" id="answer2" name="answer2"
                                                            type="text"
                                                            placeholder="Texto de la respuesta 2 (Obligatoria)"
                                                            <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>value="<?php echo htmlspecialchars($answer2, ENT_QUOTES, 'UTF-8'); ?>"
                                                            <?php } ?> />
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver' || $_GET['opcn'] == 'nuevo')) { ?>
                                                            <img id="ImgResp2" style="width:100px;"
                                                                src="../assets/gallery/source/<?php if ($img_answer2 != "") {
                                                                                                    echo htmlspecialchars($img_answer2, ENT_QUOTES, 'UTF-8');
                                                                                                } ?>"
                                                                alt="" class="img-responsive padding-none border-none" />
                                                        <?php } ?>
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>
                                                            <input type="hidden" id="img_ant_answer2" name="img_ant_answer2"
                                                                value="<?php echo htmlspecialchars($img_answer2, ENT_QUOTES, 'UTF-8'); ?>">
                                                            <input type="hidden" id="id_answer2" name="id_answer2"
                                                                value="<?php echo htmlspecialchars($id_answer2, ENT_QUOTES, 'UTF-8'); ?>">
                                                        <?php } ?>
                                                        <div class="fileupload fileupload-new margin-none"
                                                            data-provides="fileupload">
                                                            <span class="btn btn-default btn-file">
                                                                <span class="fileupload-new">Seleccionar Imagen (JPG
                                                                    únicamente)</span>
                                                                <span class="fileupload-exists">Cambiar Imagen</span>
                                                                <input type="file" class="margin-none"
                                                                    data-id="ImgResp2" id="img_answer2"
                                                                    name="img_answer2" />
                                                            </span>
                                                            <span class="fileupload-preview"></span>
                                                            <a href="#" class="close fileupload-exists"
                                                                data-dismiss="fileupload"
                                                                style="float: none">&times;</a>
                                                        </div>
                                                    </td>
                                                    <td align="center">
                                                        <input type="radio" name="RespSel" id="RespSel2" value="2"
                                                            <?php if (isset($RespSel) && $RespSel == "2") { ?>checked="checked"
                                                            <?php } ?>>
                                                    </td>
                                                </tr>
                                                <tr class="reg_busqueda">
                                                    <td align="center">
                                                        <input class="form-control center" id="answer3" name="answer3"
                                                            type="text" placeholder="Texto de la respuesta 3"
                                                            <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>value="<?php echo htmlspecialchars($answer3, ENT_QUOTES, 'UTF-8'); ?>"
                                                            <?php } ?> />
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver' || $_GET['opcn'] == 'nuevo')) { ?>
                                                            <img id="ImgResp3" style="width:100px;"
                                                                src="../assets/gallery/source/<?php if ($img_answer3 != "") {
                                                                                                    echo htmlspecialchars($img_answer3, ENT_QUOTES, 'UTF-8');
                                                                                                } ?>"
                                                                alt="" class="img-responsive padding-none border-none" />
                                                        <?php } ?>
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>
                                                            <input type="hidden" id="img_ant_answer3" name="img_ant_answer3"
                                                                value="<?php echo htmlspecialchars($img_answer3, ENT_QUOTES, 'UTF-8'); ?>">
                                                            <input type="hidden" id="id_answer3" name="id_answer3"
                                                                value="<?php echo htmlspecialchars($id_answer3, ENT_QUOTES, 'UTF-8'); ?>">
                                                        <?php } ?>
                                                        <div class="fileupload fileupload-new margin-none"
                                                            data-provides="fileupload">
                                                            <span class="btn btn-default btn-file">
                                                                <span class="fileupload-new">Seleccionar Imagen (JPG
                                                                    únicamente)</span>
                                                                <span class="fileupload-exists">Cambiar Imagen</span>
                                                                <input type="file" class="margin-none"
                                                                    data-id="ImgResp3" id="img_answer3"
                                                                    name="img_answer3" />
                                                            </span>
                                                            <span class="fileupload-preview"></span>
                                                            <a href="#" class="close fileupload-exists"
                                                                data-dismiss="fileupload"
                                                                style="float: none">&times;</a>
                                                        </div>
                                                    </td>
                                                    <td align="center">
                                                        <input type="radio" name="RespSel" id="RespSel3" value="3"
                                                            <?php if (isset($RespSel) && $RespSel == "3") { ?>checked="checked"
                                                            <?php } ?>>
                                                    </td>
                                                </tr>
                                                <tr class="reg_busqueda">
                                                    <td align="center">
                                                        <input class="form-control center" id="answer4" name="answer4"
                                                            type="text" placeholder="Texto de la respuesta 4"
                                                            <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>value="<?php echo htmlspecialchars($answer4, ENT_QUOTES, 'UTF-8'); ?>"
                                                            <?php } ?> />
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver' || $_GET['opcn'] == 'nuevo')) { ?>
                                                            <img id="ImgResp4" style="width:100px;"
                                                                src="../assets/gallery/source/<?php if ($img_answer4 != "") {
                                                                                                    echo htmlspecialchars($img_answer4, ENT_QUOTES, 'UTF-8');
                                                                                                } ?>"
                                                                alt="" class="img-responsive padding-none border-none" />
                                                        <?php } ?>
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>
                                                            <input type="hidden" id="img_ant_answer4" name="img_ant_answer4"
                                                                value="<?php echo htmlspecialchars($img_answer4, ENT_QUOTES, 'UTF-8'); ?>">
                                                            <input type="hidden" id="id_answer4" name="id_answer4"
                                                                value="<?php echo htmlspecialchars($id_answer4, ENT_QUOTES, 'UTF-8'); ?>">
                                                        <?php } ?>
                                                        <div class="fileupload fileupload-new margin-none"
                                                            data-provides="fileupload">
                                                            <span class="btn btn-default btn-file">
                                                                <span class="fileupload-new">Seleccionar Imagen (JPG
                                                                    únicamente)</span>
                                                                <span class="fileupload-exists">Cambiar Imagen</span>
                                                                <input type="file" class="margin-none"
                                                                    data-id="ImgResp4" id="img_answer4"
                                                                    name="img_answer4" />
                                                            </span>
                                                            <span class="fileupload-preview"></span>
                                                            <a href="#" class="close fileupload-exists"
                                                                data-dismiss="fileupload"
                                                                style="float: none">&times;</a>
                                                        </div>
                                                    </td>
                                                    <td align="center">
                                                        <input type="radio" name="RespSel" id="RespSel4" value="4"
                                                            <?php if (isset($RespSel) && $RespSel == "4") { ?>checked="checked"
                                                            <?php } ?>>
                                                    </td>
                                                </tr>
                                                <tr class="reg_busqueda">
                                                    <td align="center">
                                                        <input class="form-control center" id="answer5" name="answer5"
                                                            type="text" placeholder="Texto de la respuesta 5"
                                                            <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>value="<?php echo htmlspecialchars($answer5, ENT_QUOTES, 'UTF-8'); ?>"
                                                            <?php } ?> />
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver' || $_GET['opcn'] == 'nuevo')) { ?>
                                                            <img id="ImgResp5" style="width:100px;"
                                                                src="../assets/gallery/source/<?php if ($img_answer5 != "") {
                                                                                                    echo htmlspecialchars($img_answer5, ENT_QUOTES, 'UTF-8');
                                                                                                } ?>"
                                                                alt="" class="img-responsive padding-none border-none" />
                                                        <?php } ?>
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>
                                                            <input type="hidden" id="img_ant_answer5" name="img_ant_answer5"
                                                                value="<?php echo htmlspecialchars($img_answer5, ENT_QUOTES, 'UTF-8'); ?>">
                                                            <input type="hidden" id="id_answer5" name="id_answer5"
                                                                value="<?php echo htmlspecialchars($id_answer5, ENT_QUOTES, 'UTF-8'); ?>">
                                                        <?php } ?>
                                                        <div class="fileupload fileupload-new margin-none"
                                                            data-provides="fileupload">
                                                            <span class="btn btn-default btn-file">
                                                                <span class="fileupload-new">Seleccionar Imagen (JPG
                                                                    únicamente)</span>
                                                                <span class="fileupload-exists">Cambiar Imagen</span>
                                                                <input type="file" class="margin-none"
                                                                    data-id="ImgResp5" id="img_answer5"
                                                                    name="img_answer5" />
                                                            </span>
                                                            <span class="fileupload-preview"></span>
                                                            <a href="#" class="close fileupload-exists"
                                                                data-dismiss="fileupload"
                                                                style="float: none">&times;</a>
                                                        </div>
                                                    </td>
                                                    <td align="center">
                                                        <input type="radio" name="RespSel" id="RespSel5" value="5"
                                                            <?php if (isset($RespSel) && $RespSel == "5") { ?>checked="checked"
                                                            <?php } ?>>
                                                    </td>
                                                </tr>
                                                <tr class="reg_busqueda">
                                                    <td align="center">
                                                        <input class="form-control center" id="answer6" name="answer6"
                                                            type="text" placeholder="Texto de la respuesta 6"
                                                            <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>value="<?php echo htmlspecialchars($answer6, ENT_QUOTES, 'UTF-8'); ?>"
                                                            <?php } ?> />
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver' || $_GET['opcn'] == 'nuevo')) { ?>
                                                            <img id="ImgResp6" style="width:100px;"
                                                                src="../assets/gallery/source/<?php if ($img_answer6 != "") {
                                                                                                    echo htmlspecialchars($img_answer6, ENT_QUOTES, 'UTF-8');
                                                                                                } ?>"
                                                                alt="" class="img-responsive padding-none border-none" />
                                                        <?php } ?>
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>
                                                            <input type="hidden" id="img_ant_answer6" name="img_ant_answer6"
                                                                value="<?php echo htmlspecialchars($img_answer6, ENT_QUOTES, 'UTF-8'); ?>">
                                                            <input type="hidden" id="id_answer6" name="id_answer6"
                                                                value="<?php echo htmlspecialchars($id_answer6, ENT_QUOTES, 'UTF-8'); ?>">
                                                        <?php } ?>
                                                        <div class="fileupload fileupload-new margin-none"
                                                            data-provides="fileupload">
                                                            <span class="btn btn-default btn-file">
                                                                <span class="fileupload-new">Seleccionar Imagen (JPG
                                                                    únicamente)</span>
                                                                <span class="fileupload-exists">Cambiar Imagen</span>
                                                                <input type="file" class="margin-none"
                                                                    data-id="ImgResp6" id="img_answer6"
                                                                    name="img_answer6" />
                                                            </span>
                                                            <span class="fileupload-preview"></span>
                                                            <a href="#" class="close fileupload-exists"
                                                                data-dismiss="fileupload"
                                                                style="float: none">&times;</a>
                                                        </div>
                                                    </td>
                                                    <td align="center">
                                                        <input type="radio" name="RespSel" id="RespSel6" value="6"
                                                            <?php if (isset($RespSel) && $RespSel == "6") { ?>checked="checked"
                                                            <?php } ?>>
                                                    </td>
                                                </tr>
                                                <tr class="reg_busqueda">
                                                    <td align="center">
                                                        <input class="form-control center" id="answer7" name="answer7"
                                                            type="text" placeholder="Texto de la respuesta 7"
                                                            <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>value="<?php echo htmlspecialchars($answer7, ENT_QUOTES, 'UTF-8'); ?>"
                                                            <?php } ?> />
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver' || $_GET['opcn'] == 'nuevo')) { ?>
                                                            <img id="ImgResp7" style="width:100px;"
                                                                src="../assets/gallery/source/<?php if ($img_answer7 != "") {
                                                                                                    echo htmlspecialchars($img_answer7, ENT_QUOTES, 'UTF-8');
                                                                                                } ?>"
                                                                alt="" class="img-responsive padding-none border-none" />
                                                        <?php } ?>
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>
                                                            <input type="hidden" id="img_ant_answer7" name="img_ant_answer7"
                                                                value="<?php echo htmlspecialchars($img_answer7, ENT_QUOTES, 'UTF-8'); ?>">
                                                            <input type="hidden" id="id_answer7" name="id_answer7"
                                                                value="<?php echo htmlspecialchars($id_answer7, ENT_QUOTES, 'UTF-8'); ?>">
                                                        <?php } ?>
                                                        <div class="fileupload fileupload-new margin-none"
                                                            data-provides="fileupload">
                                                            <span class="btn btn-default btn-file">
                                                                <span class="fileupload-new">Seleccionar Imagen (JPG
                                                                    únicamente)</span>
                                                                <span class="fileupload-exists">Cambiar Imagen</span>
                                                                <input type="file" class="margin-none"
                                                                    data-id="ImgResp7" id="img_answer7"
                                                                    name="img_answer7" />
                                                            </span>
                                                            <span class="fileupload-preview"></span>
                                                            <a href="#" class="close fileupload-exists"
                                                                data-dismiss="fileupload"
                                                                style="float: none">&times;</a>
                                                        </div>
                                                    </td>
                                                    <td align="center">
                                                        <input type="radio" name="RespSel" id="RespSel7" value="7"
                                                            <?php if (isset($RespSel) && $RespSel == "7") { ?>checked="checked"
                                                            <?php } ?>>
                                                    </td>
                                                </tr>
                                                <tr class="reg_busqueda">
                                                    <td align="center">
                                                        <input class="form-control center" id="answer8" name="answer8"
                                                            type="text" placeholder="Texto de la respuesta 8"
                                                            <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>value="<?php echo htmlspecialchars($answer8, ENT_QUOTES, 'UTF-8'); ?>"
                                                            <?php } ?> />
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver' || $_GET['opcn'] == 'nuevo')) { ?>
                                                            <img id="ImgResp8" style="width:100px;"
                                                                src="../assets/gallery/source/<?php if ($img_answer8 != "") {
                                                                                                    echo htmlspecialchars($img_answer8, ENT_QUOTES, 'UTF-8');
                                                                                                } ?>"
                                                                alt="" class="img-responsive padding-none border-none" />
                                                        <?php } ?>
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>
                                                            <input type="hidden" id="img_ant_answer8" name="img_ant_answer8"
                                                                value="<?php echo htmlspecialchars($img_answer8, ENT_QUOTES, 'UTF-8'); ?>">
                                                            <input type="hidden" id="id_answer8" name="id_answer8"
                                                                value="<?php echo htmlspecialchars($id_answer8, ENT_QUOTES, 'UTF-8'); ?>">
                                                        <?php } ?>
                                                        <div class="fileupload fileupload-new margin-none"
                                                            data-provides="fileupload">
                                                            <span class="btn btn-default btn-file">
                                                                <span class="fileupload-new">Seleccionar Imagen (JPG
                                                                    únicamente)</span>
                                                                <span class="fileupload-exists">Cambiar Imagen</span>
                                                                <input type="file" class="margin-none"
                                                                    data-id="ImgResp8" id="img_answer8"
                                                                    name="img_answer8" />
                                                            </span>
                                                            <span class="fileupload-preview"></span>
                                                            <a href="#" class="close fileupload-exists"
                                                                data-dismiss="fileupload"
                                                                style="float: none">&times;</a>
                                                        </div>
                                                    </td>
                                                    <td align="center">
                                                        <input type="radio" name="RespSel" id="RespSel8" value="8"
                                                            <?php if (isset($RespSel) && $RespSel == "8") { ?>checked="checked"
                                                            <?php } ?>>
                                                    </td>
                                                </tr>
                                                <tr class="reg_busqueda">
                                                    <td align="center">
                                                        <input class="form-control center" id="answer9" name="answer9"
                                                            type="text" placeholder="Texto de la respuesta 9"
                                                            <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>value="<?php echo htmlspecialchars($answer9, ENT_QUOTES, 'UTF-8'); ?>"
                                                            <?php } ?> />
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver' || $_GET['opcn'] == 'nuevo')) { ?>
                                                            <img id="ImgResp9" style="width:100px;"
                                                                src="../assets/gallery/source/<?php if ($img_answer9 != "") {
                                                                                                    echo htmlspecialchars($img_answer9, ENT_QUOTES, 'UTF-8');
                                                                                                } ?>"
                                                                alt="" class="img-responsive padding-none border-none" />
                                                        <?php } ?>
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>
                                                            <input type="hidden" id="img_ant_answer9" name="img_ant_answer9"
                                                                value="<?php echo htmlspecialchars($img_answer9, ENT_QUOTES, 'UTF-8'); ?>">
                                                            <input type="hidden" id="id_answer9" name="id_answer9"
                                                                value="<?php echo htmlspecialchars($id_answer9, ENT_QUOTES, 'UTF-8'); ?>">
                                                        <?php } ?>
                                                        <div class="fileupload fileupload-new margin-none"
                                                            data-provides="fileupload">
                                                            <span class="btn btn-default btn-file">
                                                                <span class="fileupload-new">Seleccionar Imagen (JPG
                                                                    únicamente)</span>
                                                                <span class="fileupload-exists">Cambiar Imagen</span>
                                                                <input type="file" class="margin-none"
                                                                    data-id="ImgResp9" id="img_answer9"
                                                                    name="img_answer9" />
                                                            </span>
                                                            <span class="fileupload-preview"></span>
                                                            <a href="#" class="close fileupload-exists"
                                                                data-dismiss="fileupload"
                                                                style="float: none">&times;</a>
                                                        </div>
                                                    </td>
                                                    <td align="center">
                                                        <input type="radio" name="RespSel" id="RespSel9" value="9"
                                                            <?php if (isset($RespSel) && $RespSel == "9") { ?>checked="checked"
                                                            <?php } ?>>
                                                    </td>
                                                </tr>
                                                <tr class="reg_busqueda">
                                                    <td align="center">
                                                        <input class="form-control center" id="answer10" name="answer10"
                                                            type="text" placeholder="Texto de la respuesta 10"
                                                            <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>value="<?php echo htmlspecialchars($answer10, ENT_QUOTES, 'UTF-8'); ?>"
                                                            <?php } ?> />
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver' || $_GET['opcn'] == 'nuevo')) { ?>
                                                            <img id="ImgResp10" style="width:100px;"
                                                                src="../assets/gallery/source/<?php if ($img_answer10 != "") {
                                                                                                    echo htmlspecialchars($img_answer10, ENT_QUOTES, 'UTF-8');
                                                                                                } ?>"
                                                                alt="" class="img-responsive padding-none border-none" />
                                                        <?php } ?>
                                                    </td>
                                                    <td align="center">
                                                        <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar' || $_GET['opcn'] == 'ver')) { ?>
                                                            <input type="hidden" id="img_ant_answer10"
                                                                name="img_ant_answer10"
                                                                value="<?php echo htmlspecialchars($img_answer10, ENT_QUOTES, 'UTF-8'); ?>">
                                                            <input type="hidden" id="id_answer10" name="id_answer10"
                                                                value="<?php echo htmlspecialchars($id_answer10, ENT_QUOTES, 'UTF-8'); ?>">
                                                        <?php } ?>
                                                        <div class="fileupload fileupload-new margin-none"
                                                            data-provides="fileupload">
                                                            <span class="btn btn-default btn-file">
                                                                <span class="fileupload-new">Seleccionar Imagen (JPG
                                                                    únicamente)</span>
                                                                <span class="fileupload-exists">Cambiar Imagen</span>
                                                                <input type="file" class="margin-none"
                                                                    data-id="ImgResp10" id="img_answer10"
                                                                    name="img_answer10" />
                                                            </span>
                                                            <span class="fileupload-preview"></span>
                                                            <a href="#" class="close fileupload-exists"
                                                                data-dismiss="fileupload"
                                                                style="float: none">&times;</a>
                                                        </div>
                                                    </td>
                                                    <td align="center">
                                                        <input type="radio" name="RespSel" id="RespSel10" value="10"
                                                            <?php if (isset($RespSel) && $RespSel == "10") { ?>checked="checked"
                                                            <?php } ?>>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- // Column END -->
                                </div>
                                <!-- // Row END -->
                                <div class="separator"></div>
                                <!-- Form actions -->
                                <div class="form-actions">
                                    <?php if (isset($_GET['opcn']) && ($_GET['opcn'] == 'nuevo')) { ?>
                                        <button type="submit" class="btn btn-success" id="crearElemento"><i
                                                class="fa fa-check-circle"></i> Crear</button>
                                        <input type="hidden" id="opcn" name="opcn" value="crear">
                                    <?php } elseif (isset($_GET['opcn']) && ($_GET['opcn'] == 'editar')) { ?>

                                        <?php if (isset($numero_resp) && $numero_resp == 0): ?>
                                            <input type="hidden" id="idElemento" name="idElemento"
                                                value="<?php echo $_GET['id']; ?>">
                                            <input type="hidden" id="opcn" name="opcn" value="editar">
                                            <button type="submit" class="btn btn-success" id="editarElemento"><i
                                                    class="fa fa-check-circle"></i> Editar</button>
                                        <?php endif; ?>
                                    <?php } ?>
                                    <button type="button" class="btn btn-default" id="retornaElemento"><i
                                            class="fa fa-times"></i> Cancelar</button>
                                </div>
                                <!-- // Form actions END -->
                            </form>

                        </div>
                    </div>
                    <!-- Nuevo ROW-->
                    <div class="row row-app">
                    </div>
                    <!-- // END Nuevo ROW-->
                    <div class="separator bottom"></div>
                    <div class="separator bottom"></div>
                    <!-- // END contenido interno -->
                </div>
                <!-- // END inner -->
            </div>
            <!-- // END Contenido General -->
        </div>
        <div class="clearfix"></div>
        <!-- // Sidebar menu & content wrapper END -->
        <?php include('src/footer.php'); ?>
    </div>
    <dialog id="nuevoGrupoDialog"
        style="padding: 0; border: none; width: 400px;">
        <div class="modal-content">
            <div class="modal-header"
                style="padding: 10px; border-bottom: 0px;">
                <h3>AGREGAR GRUPO</h3>
            </div>
            <div class="modal-body">
                <form method="dialog" id="formNuevoGrupo">
                    <div class="form-group">
                        <label for="nuevoGrupoInput">Grupo</label>
                        <input class="form-control" type="text" name="nuevoGrupoInput" id="nuevoGrupoInput" placeholder="Agregar nuevo grupo" required>
                    </div>

                </form>
            </div>
            <div class="modal-footer"
                style="padding: 10px; border-top: 0px; margin: 0px;">
                <div style="margin-top: 10px;">
                    <button class="btn btn-success" type="submit" form="formNuevoGrupo"><i class="fa fa-check-circle"></i> Aceptar</button>
                    <button class="btn btn-default" type="button" onclick="cerrarDialogo()"> <i class="fa fa-times"></i> Cancelar</button>
                </div>
            </div>
        </div>
    </dialog>
    <!-- // Main Container Fluid END -->
    <?php include('src/global.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="js/preguntas.js"></script>
    <!-- <script src="js/banco_pregunta.js"></script> -->
</body>

</html>