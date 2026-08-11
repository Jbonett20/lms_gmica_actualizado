<?php include('src/seguridad.php'); ?>
<?php
if (!isset($_GET['id'])) {
    if (isset($_SESSION['idUsuario'])) {
        $_GET['id'] = $_SESSION['idUsuario'];
    } else {
        header("location: login");
    }
}
include('controllers/ac_modulo.php');
$location = 'biblioteca';
$qtip = 'qtip';
$qTip_UI = 'true';
$PuedeCrearB = Fcn_TieneRolValue(14);
?>
<!DOCTYPE html>
<html
    class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat">
<!-- <![endif]-->

<head>
    <meta charset="gb18030">
    <?php include('src/tittle.php'); ?>
    <?php include('src/header.php'); ?>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>

<body class="document-body ">

    <!-- Main Container Fluid -->
    <div class="container-fluid menu-hidden sidebar-hidden-phone fluid menu-left">
        <!-- Sidebar menu & content wrapper -->
        <div id="wrapper">
            <?php include('src/menu.php'); ?>
            <!-- Content -->
            <div id="content">
                <?php include('src/top_nav_bar.php'); ?>
                <!-- Camino de Hormigas -->
                <ul class="breadcrumb">
                    <li>Estás aquí</li>
                    <li><a href="../admin/" class="glyphicons bank"><i></i> LUDUS LMS</a></li>
                    <li class="divider"><i class="fa fa-caret-right"></i></li>
                    <li><a href="../admin/biblioteca.php">Biblioteca</a></li>
                </ul>
                <!-- inner -->
                <div class="innerLR">
                    <input type="hidden" id="hiddenInput" value="">
                    <!-- heading -->
                    <!-- // END heading -->
                    <!-- Sección biblioteca -->
                    <div class="widget widget-heading-simple widget-body-white border-none widget-employees">
                        <div class="widget-body padding-none border-none">
                            <div class="row">

                                <div class="col-md-12 detailsWrapper">
                                    <div class="innerAll" style="padding: 0px;">
                                        <div class="body">
                                            <div class="btn-group pull-right">
                                                <?php if (isset($_GET['id'])) { ?>
                                                    <button style="border-radius: 10px;" class="btn btn-secondary" type="button" id="btn_atras" onClick="history.go(-1);">
                                                        <i class="fa fa-reply"></i> Regresar
                                                    </button>
                                                <?php } ?>
                                            </div>
                                            <div class="row padding">
                                                <div class="col-md-12"><br>



                                                    <?php $tipo = $datos['mod']['type']; ?>
                                                    <?php if ($tipo == "MFR") { ?>

                                                        <!--  Inicio cuerpo de la pagina -->
                                                        <form id="frm" autocomplete="off">
                                                            <div class="limiter">
                                                                <!-- precarga -->
                                                                <div id="contenedor" style="display:none;">
                                                                    <div class="rueda"></div>
                                                                    <div class="cargando">Cargando...</div>
                                                                </div>
                                                                <!-- Row -->
                                                                <input type="hidden" id="tipoCurso" name="tipoCurso"
                                                                    value="<?php echo $tipo ?>" />
                                                                <div class="row innerLR">
                                                                    <!-- Column estetipo-->
                                                                    <div class="col-md-4">
                                                                        <!-- Group -->
                                                                        <div class="form-group">
                                                                            <label class="col-md-5 control-label" for="tipo"
                                                                                style="padding-top:8px;">Tipo:</label>
                                                                            <div class="col-md-7">
                                                                                <select style="width: 100%;" id="tipo"
                                                                                    name="tipo"
                                                                                    onchange="actualizarResultado()">
                                                                                    <option value="Taller">Taller</option>
                                                                                    <option value="Practica">Práctica</option>
                                                                                    <option value="Evaluacion">Evaluación</option>
                                                                                    <option value="Calificacion">Calificación</option>
                                                                                    <option value="Actividad WBT">Actividad Scorm</option>
                                                                                    <option value="Evaluacion WBT">Evaluacion Scorm</option>
                                                                                    <?php
                                                                                    $evaluacionFinal = true;
                                                                                    foreach ($datos["act"] as $key => $dato) {
                                                                                        if ($dato["eval"] == 1) {
                                                                                            $evaluacionFinal = false;
                                                                                            break;
                                                                                        }
                                                                                    }
                                                                                    ?>
                                                                                    <?php if ($evaluacionFinal) { ?>
                                                                                        <option value="Evaluacion Final">Evaluación
                                                                                            Final</option>
                                                                                    <?php } ?>

                                                                                </select>
                                                                            </div>
                                                                        </div>

                                                                        <!-- // Group END -->
                                                                    </div>
                                                                    <!-- // Column END estetipo-->
                                                                    <!-- Column -->
                                                                    <div class="col-md-4">
                                                                        <!-- Group -->
                                                                        <div class="form-group">
                                                                            <label class="col-md-5 control-label" for="orden"
                                                                                style="padding-top:8px;">Orden:</label>
                                                                            <div class="col-md-7"><input class="form-control"
                                                                                    id="orden" name="orden" type="number"
                                                                                    min="1" /></div>
                                                                        </div>
                                                                        <!-- // Group END -->
                                                                    </div>
                                                                    <!-- // Column END -->
                                                                    <!-- Column estaactividad-->
                                                                    <div class="col-md-4">
                                                                        <!-- Group -->
                                                                        <div class="form-group">
                                                                            <label class="col-md-5 control-label" for="activity"
                                                                                style="padding-top:8px;">Actividad:</label>
                                                                            <div class="col-md-7"><input class="form-control"
                                                                                    id="activity" name="activity" type="text" />
                                                                            </div>
                                                                        </div>
                                                                        <!-- // Group END -->
                                                                    </div>
                                                                    <!-- // Column END estaactividad-->
                                                                </div>
                                                                <br>
                                                                <div class="row innerLR">
                                                                    <!-- Column -->
                                                                    <div class="col-md-4">
                                                                        <!-- Group -->
                                                                        <div class="form-group">
                                                                            <label class="col-md-5 control-label"
                                                                                for="resultado"
                                                                                style="padding-top:8px;">Resultado:</label>
                                                                            <div class="col-md-7">
                                                                                <select style="width: 100%;" id="resultado"
                                                                                    name="resultado"
                                                                                    onchange="bloquearPorcentaje()">
                                                                                    <option value="Cuantitativo">Cuantitativo
                                                                                    </option>
                                                                                    <option value="Cualitativo">Cualitativo
                                                                                    </option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <!-- // Group END -->
                                                                    </div>
                                                                    <!-- // Column END -->
                                                                    <!-- Column -->
                                                                    <div class="col-md-4">
                                                                        <!-- Group -->
                                                                        <div class="form-group">
                                                                            <label class="col-md-5 control-label"
                                                                                for="porcentaje"
                                                                                style="padding-top:8px;">Porcentaje:</label>
                                                                            <div class="col-md-7"><input class="form-control"
                                                                                    id="porcentaje" name="porcentaje"
                                                                                    type="text" /></div>
                                                                        </div>
                                                                        <!-- // Group END -->
                                                                    </div>
                                                                    <!-- // Column END -->
                                                                    <!-- Column -->
                                                                    <div class="col-md-4">
                                                                        <!-- Group -->
                                                                        <div class="form-group">
                                                                            <label class="col-md-5 control-label" for="adjuntos"
                                                                                style="padding-top:8px;">Adjunta
                                                                                archivo:</label>
                                                                            <div class="col-md-7">
                                                                                <select style="width: 100%;" id="adjuntos"
                                                                                    name="adjuntos">
                                                                                    <option value="0">NO</option>
                                                                                    <option value="1">SI</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <!-- // Group END -->
                                                                    </div>
                                                                    <!-- // Column END -->
                                                                </div>
                                                                <br>
                                                                <div class="row innerLR">
                                                                    <!-- Column -->
                                                                    <!-- // Column END -->
                                                                    <!-- Column -->
                                                                    <div class="col-md-4">
                                                                        <!-- Group -->
                                                                        <div class="form-group" id="div_evaluacion">
                                                                            <label class="col-md-5 control-label"
                                                                                for="review_id"
                                                                                style="padding-top:8px;">Evaluación:</label>
                                                                            <div class="col-md-7">
                                                                                <select style="width: 100%;" id="review_id"
                                                                                    name="review_id">
                                                                                    <?php
                                                                                    foreach ($datos['evaluaciones'] as $key => $value) { ?>
                                                                                        <option
                                                                                            value="<?php echo $datos['evaluaciones'][$key]["review_id"] ?>">
                                                                                            <?php echo $datos['evaluaciones'][$key]["review"] ?>
                                                                                        </option>
                                                                                    <?php } ?>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                        <!-- // Group END -->
                                                                    </div>
                                                                    <!-- // Column END -->
                                                                    <!-- <div class="col-md-4">
																<div class="form-group" id="tipo_video_con">
																	<label class="col-md-5 control-label" for="tipovideo" style="padding-top:8px;">Tipo de video:</label>
																	<label style="padding-top:8px;" class="col-md-3 control-label">
																		<input type="radio" name="opcion" value="0" onclick="seleccionarOpcion(0)" checked>YouTube
																	</label>
																	<label style="padding-top:8px;" class="col-md-3 control-label">
																		<input type="radio" name="opcion" value="1" onclick="seleccionarOpcion(1)"> Repositorio
																	</label>
																	<input type="hidden" id="tipovideo" name="tipovideo" value="0">
																</div>
															</div>  -->

                                                                    <div class="col-md-8">
                                                                        <!-- Group -->
                                                                        <div class="form-group" id="div_video">
                                                                            <label class="col-md-2 control-label"
                                                                                for="review_id" style="padding-top:8px;">Link
                                                                                Video:</label>
                                                                            <label style="padding-top:8px;"
                                                                                class="col-md-1 control-label">
                                                                                <input type="radio" name="opcion" value="0"
                                                                                    onclick="seleccionarOpcion(0)"
                                                                                    checked>YouTube
                                                                            </label>
                                                                            <label style="padding-top:8px;"
                                                                                class="col-md-2 control-label">
                                                                                <input type="radio" name="opcion" value="1"
                                                                                    onclick="seleccionarOpcion(1)"> Repositorio
                                                                            </label>
                                                                            <label style="padding-top:8px;"
                                                                                class="col-md-1 control-label">
                                                                                <input type="radio" name="opcion" value="2"
                                                                                    onclick="seleccionarOpcion(2)"> Otros
                                                                            </label>
                                                                            <input type="hidden" id="tipovideo" name="tipovideo"
                                                                                value="0">
                                                                            <div class="col-md-6" id="youtube_input_mfr">
                                                                                <input class="form-control" type="url"
                                                                                    name="video" id="video"
                                                                                    placeholder="Link video YouTube">
                                                                            </div>
                                                                            <div class="col-md-6" id="repositorio_selects_mfr" style="display:none;">
                                                                                <div style="position: relative; margin-bottom: 10px;">
                                                                                    <input type="text" class="form-control search-curso-mfr" placeholder="Buscar curso (mín. 3 caracteres)...">
                                                                                    <div class="resultados-cursos-mfr" style="display: none;"></div>
                                                                                </div>
                                                                                <div style="position: relative;">
                                                                                    <input type="text" class="form-control select-archivo-mfr" placeholder="Primero seleccione un curso" readonly style="background-color: #f5f5f5; cursor: not-allowed;">
                                                                                    <div class="resultados-archivos-mfr" style="display: none;"></div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <!-- // Group END -->
                                                                    </div>
                                                                </div>
                                                                <br>
                                                                <div class="row innerLR">
                                                                    <div class="col-md-4">
                                                                        <!-- Group -->
                                                                        <div class="form-group" id="adjunto_div">
                                                                            <label class="col-md-5 control-label" for="adjunto"
                                                                                style="padding-top:8px;">Adjunto:</label>
                                                                            <label style="padding-top:8px;"
                                                                                class="col-md-3 control-label">
                                                                                <input type="radio" name="opcion_adjunto_mfr" value="0"
                                                                                    onclick="seleccionarOpcionAdjunto(0)"
                                                                                    checked> Local
                                                                            </label>
                                                                            <label style="padding-top:8px;"
                                                                                class="col-md-3 control-label">
                                                                                <input type="radio" name="opcion_adjunto_mfr" value="1"
                                                                                    onclick="seleccionarOpcionAdjunto(1)"> Repositorio
                                                                            </label>
                                                                            <input type="hidden" id="tipo_archivo" name="tipo_archivo"
                                                                                value="0">
                                                                            <div class="col-md-7" id="adjunto_local_mfr">
                                                                                <input type="file"
                                                                                    accept="application/pdf"
                                                                                    class="form-control" id="adjunto"
                                                                                    name="adjunto" type="text" />
                                                                            </div>
                                                                            <div class="col-md-7" id="adjunto_repositorio_mfr" style="display:none;">
                                                                                <div style="position: relative; margin-bottom: 10px;">
                                                                                    <input type="text" class="form-control search-curso-adjunto-mfr" placeholder="Buscar curso (mín. 3 caracteres)...">
                                                                                    <div class="resultados-cursos-adjunto-mfr" style="display: none;"></div>
                                                                                </div>
                                                                                <div style="position: relative;">
                                                                                    <input type="text" class="form-control select-archivo-adjunto-mfr" placeholder="Primero seleccione un curso" readonly style="background-color: #f5f5f5; cursor: not-allowed;">
                                                                                    <div class="resultados-archivos-adjunto-mfr" style="display: none;"></div>
                                                                                </div>
                                                                                <input type="hidden" id="adjunto_url" name="adjunto_url">
                                                                            </div>
                                                                        </div>
                                                                        <!-- // Group END -->
                                                                    </div>
                                                                </div>
                                                                <br>
                                                                <div class="row innerLR">
                                                                    <!-- Column -->
                                                                    <div class="col-md-12">
                                                                        <!-- Group -->
                                                                        <div class="form-group">
                                                                            <label class="col-md-1 control-label"
                                                                                for="instrucciones"
                                                                                style="padding-top:8px;">Instrucciones:</label>
                                                                            <div class="col-md-11">
                                                                                <textarea id="instrucciones"
                                                                                    name="instrucciones"
                                                                                    class="wysihtml5 col-md-12 form-control"
                                                                                    rows="3"></textarea>
                                                                            </div>
                                                                        </div>
                                                                        <!-- // Group END -->
                                                                    </div>
                                                                    <!-- // Column END -->
                                                                </div>
                                                                <br>
                                                                <div class="row">
                                                                    <div class="col-md-11"></div>
                                                                    <div class="col-md-1">
                                                                        <input class="btn btn-success form-control"
                                                                            type="submit" value="Crear">
                                                                    </div>
                                                                </div>
                                                        </form>

                                                        <div clas="separator"></div>
                                                        <div class="widget widget-heading-simple widget-body-white">
                                                            <!-- Widget heading -->
                                                            <div class="widget-head">
                                                            </div>
                                                            <div class="widget-head">
                                                                <h4 class="heading glyphicons "><i>Nombres del
                                                                        módulo:</i><strong class="text-primary">
                                                                        <?php echo $datos['mod']['module']; ?> </strong>
                                                                </h4>

                                                            </div>

                                                            <center>
                                                                <h4 class="heading glyphicons" style="display: inline-block; margin-top: 5px; color: #bd272c;">
                                                                    Para el buen funcionamiento, el porcentaje de las actividades debe sumar 100%
                                                                </h4>
                                                            </center>
                                                            <!-- // Widget heading END -->
                                                            <style type="text/css" media="screen">
                                                                .table-responsive {
                                                                    overflow-x: auto;
                                                                    -webkit-overflow-scrolling: touch;
                                                                    /* Para una experiencia de desplazamiento suave en dispositivos móviles */
                                                                }

                                                                #tabla {
                                                                    width: 100%;
                                                                    border-collapse: collapse;
                                                                    margin: 20px 0;
                                                                    font-size: 14px;
                                                                    text-align: left;
                                                                }

                                                                #tabla thead {
                                                                    background-color: #808080;
                                                                    color: white;
                                                                    text-align: center;
                                                                    text-transform: uppercase;
                                                                }

                                                                #tabla thead th {
                                                                    padding: 12px;
                                                                    border: 1px solid #ddd;
                                                                    text-align: center;
                                                                    position: sticky;
                                                                    /* Cabecera fija */
                                                                    top: 0;
                                                                    z-index: 2;
                                                                    background-color: #BD272C;
                                                                    /* Fondo persistente para sticky */
                                                                }

                                                                #tabla tbody tr:nth-child(odd) {
                                                                    background-color: #f9f9f9;
                                                                }

                                                                #tabla tbody tr:nth-child(even) {
                                                                    background-color: #ffffff;
                                                                }

                                                                #tabla tbody tr:hover {
                                                                    background-color: #f1f1f1;
                                                                }

                                                                #tabla tbody td {
                                                                    padding: 10px;
                                                                    border: 1px solid #ddd;
                                                                    text-align: center;
                                                                    vertical-align: middle;
                                                                }

                                                                .btn-icon {
                                                                    display: inline-flex;
                                                                    align-items: center;
                                                                    justify-content: center;
                                                                    width: 30px;
                                                                    height: 30px;
                                                                    border-radius: 50%;
                                                                    text-decoration: none;
                                                                    color: white;
                                                                    font-size: 16px;
                                                                    cursor: pointer;
                                                                }


                                                                .btn-icon:hover {
                                                                    opacity: 0.8;
                                                                }

                                                                .btn-icon i {
                                                                    margin: 0;
                                                                }

                                                                @media (max-width: 768px) {
                                                                    #tabla thead {
                                                                        display: none;
                                                                        /* Oculta cabecera como fila separada */
                                                                    }

                                                                    #tabla tbody tr {
                                                                        display: flex;
                                                                        flex-direction: column;
                                                                        margin-bottom: 15px;
                                                                        border: 1px solid #ddd;
                                                                        border-radius: 5px;
                                                                    }

                                                                    #tabla tbody td {
                                                                        display: flex;
                                                                        justify-content: space-between;
                                                                        padding: 10px;
                                                                        text-align: left;
                                                                    }

                                                                    #tabla tbody td:before {
                                                                        content: attr(data-label);
                                                                        /* Usa el atributo data-label como cabecera */
                                                                        font-weight: bold;
                                                                        text-transform: uppercase;
                                                                        color: #343a40;
                                                                    }
                                                                }

                                                                input[type=text],
                                                                input[type=password],
                                                                select,
                                                                textarea {
                                                                    border-color: #efefef !important;
                                                                    color: #a7a7a7;
                                                                }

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


                                                            <div class="table-responsive">
                                                                <!-- Table elements-->
                                                                <table id="tabla">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Actividad</th>
                                                                            <th>Orden</th>
                                                                            <th>Tipo</th>
                                                                            <th>Resultado</th>
                                                                            <th>Porcentaje</th>
                                                                            <th>Adjuntos</th>
                                                                            <th>Adjunto</th>
                                                                            <th>Previsualizar</th>
                                                                            <th>Acciones</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php
                                                                        $porcentaje = 0;
                                                                        foreach ($datos['act'] as $key => $value) {
                                                                            $porcentaje += $value['porcentaje'];
                                                                        ?>
                                                                            <tr>
                                                                                <td data-label="Actividad">
                                                                                    <?php echo $value['activity']; ?></td>
                                                                                <td data-label="Orden">
                                                                                    <?php echo $value['orden']; ?></td>
                                                                                <td data-label="Tipo">
                                                                                    <?php echo $value['tipo']; ?></td>
                                                                                <td data-label="Resultado">
                                                                                    <?php echo $value['resultado']; ?></td>
                                                                                <td data-label="Porcentaje">
                                                                                    <?php echo $value['porcentaje']; ?></td>
                                                                                <td data-label="Adjuntos">
                                                                                    <?php echo $value['adjuntos'] == 0 ? 'Adjuntos no obligatorios' : 'Adjuntos obligatorios'; ?>
                                                                                </td>
                                                                                <td data-label="Adjunto">
                                                                                    <?php
                                                                                    if ($value['adjunto'] == '') {
                                                                                        echo '';
                                                                                    } else {
                                                                                        // Detectar si es una actividad SCORM (WBT)
                                                                                        $esActividadSCORM = ($value['tipo'] == 'Actividad WBT' || $value['tipo'] == 'Evaluacion WBT');

                                                                                        if ($esActividadSCORM) {
                                                                                            // Para SCORM: abrir en nueva ventana con visor especial
                                                                                            $urlScorm = "../assets/actividades/" . $value['adjunto'] . "/" . $value['archivo_inicio'];
                                                                                            $tituloScorm = htmlspecialchars($value['activity'], ENT_QUOTES);
                                                                                            $urlVisor = 'visor_scorm_preview.php?url=' . urlencode($urlScorm) . '&titulo=' . urlencode($tituloScorm);
                                                                                            echo '<a href="' . $urlVisor . '" target="_blank" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; background: linear-gradient(135deg, #f1f5fa 0%, #f1ebeb 100%);color: white; border-radius: 6px; text-decoration: none; font-size: 13px; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.1);" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 4px 8px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 2px 4px rgba(0,0,0,0.1)\';" title="Abrir contenido SCORM en nueva ventana"><i class="fas fa-external-link-alt"></i> Ver SCORM</a>';
                                                                                        } else {
                                                                                            // Para archivos normales: modal de visualización
                                                                                            if (strpos($value['adjunto'], 'http') === 0 || strpos($value['adjunto'], 'repositorio') !== false) {
                                                                                                $urlAdjunto = $value['adjunto'];
                                                                                            } else {
                                                                                                $urlAdjunto = '../assets/actividades/' . $value['adjunto'];
                                                                                            }
                                                                                            echo '<a href="javascript:void(0);" onclick="abrirModalVisualizacion(\'' . htmlspecialchars($urlAdjunto, ENT_QUOTES) . '\', \'' . htmlspecialchars($value['activity'], ENT_QUOTES) . ' - Adjunto\')" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; background: linear-gradient(135deg, #f1f5fa 0%, #f1ebeb 100%); color: white; border-radius: 6px; text-decoration: none; font-size: 13px; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.1);" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 4px 8px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 2px 4px rgba(0,0,0,0.1)\';"><i class="fas fa-eye"></i> Ver adjunto</a>';
                                                                                        }
                                                                                    }
                                                                                    ?>
                                                                                </td>
                                                                                <td data-label="Previsualizar">
                                                                                    <?php
                                                                                    if ($value['tipoArchivo'] == '0') {
                                                                                        echo '';
                                                                                    } else if ($value['tipo'] == 'Evaluacion' || $value['tipo'] == 'Evaluacion Final' || $value['tipo'] == 'Evaluacion Diagnostico') {
                                                                                        echo $value['visualizar'];
                                                                                    } else {
                                                                                        echo '<a href="javascript:void(0);" onclick="abrirModalVisualizacion(\'' . htmlspecialchars($value['visualizar'], ENT_QUOTES) . '\', \'' . htmlspecialchars($value['activity'], ENT_QUOTES) . '\')" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; background: linear-gradient((135deg, #f1f5fa 0%, #f1ebeb 100%); color: white; border-radius: 6px; text-decoration: none; font-size: 13px; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.1);" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 4px 8px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 2px 4px rgba(0,0,0,0.1)\';"><i class="fas fa-eye"></i> Visualizar</a>';
                                                                                    }
                                                                                    ?>
                                                                                </td>
                                                                                <td data-label="Acciones">
                                                                                    <a class="btn-icon borrar"
                                                                                        data-activity_id="<?php echo $value['activity_id']; ?>"
                                                                                        title="Borrar">
                                                                                        <i class="fas fa-trash-alt"></i>
                                                                                    </a>
                                                                                    <a class="btn-icon editar"
                                                                                        data-activity_id="<?php echo $value['activity_id']; ?>"
                                                                                        title="Editar">
                                                                                        <i class="fas fa-edit"></i>
                                                                                    </a>
                                                                                </td>
                                                                            </tr>
                                                                        <?php } ?>
                                                                    </tbody>
                                                                </table>
                                                                <a href="http://"></a>
                                                                <!-- // Table elements END -->
                                                                <!-- Total elements-->
                                                                <span class="form-inline separator bottom small">
                                                                    <?php if (isset($datos['act'])) {
                                                                        echo "Total de registros:";
                                                                    } ?><strong class='text-primary'>
                                                                        <?php if (isset($datos['act'])) {
                                                                            echo count($datos['act']);
                                                                        } ?> </strong>
                                                                </span>
                                                                <!-- // Total elements END -->
                                                                <!-- Total elements-->
                                                                <input id="total_nota" type="hidden"
                                                                    value="<?php echo $porcentaje; ?>">
                                                                <!-- // Total elements END -->
                                                            </div>
                                                        </div>
                                                        <!--   Fin cuerpo de la pagina -->
                                                    <?php } else { ?>
                                                        <!--  Inicio cuerpo de la pagina -->
                                                        <form id="frm" autocomplete="off">
                                                            <!-- Row -->
                                                            <input type="hidden" id="tipoCurso" name="tipoCurso"
                                                                value="<?php echo $tipo ?>" />
                                                            <div class="row innerLR">
                                                                <!-- Column estetipo-->
                                                                <div class="col-md-4">
                                                                    <!-- Group -->
                                                                    <div class="form-group">
                                                                        <label class="col-md-5 control-label" for="tipo"
                                                                            style="padding-top:8px;">Tipo:</label>
                                                                        <div class="col-md-7">
                                                                            <select style="width: 100%;" id="tipo"
                                                                                name="tipo"
                                                                                onchange="actualizarResultado()">
                                                                                <option value="Taller">Taller</option>
                                                                                <option value="Practica">Práctica</option>
                                                                                <option value="Evaluacion">Evaluación</option>
                                                                                <option value="Evaluacion Diagnostico">Evaluación de Diagnóstico</option>
                                                                                <option value="Calificacion">Calificación</option>
                                                                                <option value="Actividad WBT">Actividad Scorm</option>
                                                                                <option value="Evaluacion WBT">Evaluacion Scorm</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <!-- // Group END -->
                                                                </div>
                                                                <!-- // Column END este tipo-->

                                                                <!-- Column -->
                                                                <div class="col-md-4">
                                                                    <!-- Group -->
                                                                    <div class="form-group">
                                                                        <label class="col-md-5 control-label" for="orden"
                                                                            style="padding-top:8px;">Orden:</label>
                                                                        <div class="col-md-7"><input class="form-control"
                                                                                id="orden" name="orden" type="number"
                                                                                min="1" /></div>
                                                                    </div>
                                                                    <!-- // Group END -->
                                                                </div>
                                                                <!-- // Column END -->
                                                                <!-- Column esta actividad-->
                                                                <div class="col-md-4">
                                                                    <!-- Group -->
                                                                    <div class="form-group">
                                                                        <label class="col-md-5 control-label" for="activity"
                                                                            style="padding-top:8px;">Actividad:</label>
                                                                        <div class="col-md-7"><input class="form-control"
                                                                                id="activity" name="activity" type="text" />
                                                                        </div>
                                                                    </div>
                                                                    <!-- // Group END -->
                                                                </div>
                                                                <!-- // Column END esta actividad-->
                                                            </div>
                                                            <br>
                                                            <div class="row innerLR">
                                                                <!-- Column -->
                                                                <div class="col-md-4">
                                                                    <!-- Group -->
                                                                    <div class="form-group">
                                                                        <label class="col-md-5 control-label"
                                                                            for="resultado"
                                                                            style="padding-top:8px;">Resultado:</label>
                                                                        <div class="col-md-7">
                                                                            <select style="width: 100%;" id="resultado"
                                                                                name="resultado"
                                                                                onchange="bloquearPorcentaje()">
                                                                                <option value="Cuantitativo">Cuantitativo
                                                                                </option>
                                                                                <option value="Cualitativo">Cualitativo
                                                                                </option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <!-- // Group END -->
                                                                </div>
                                                                <!-- // Column END -->
                                                                <!-- Column -->
                                                                <div class="col-md-4">
                                                                    <!-- Group -->
                                                                    <div class="form-group">
                                                                        <label class="col-md-5 control-label"
                                                                            for="porcentaje"
                                                                            style="padding-top:8px;">Porcentaje:</label>
                                                                        <div class="col-md-7"><input class="form-control"
                                                                                id="porcentaje" name="porcentaje"
                                                                                type="text" /></div>
                                                                    </div>
                                                                    <!-- // Group END -->
                                                                </div>
                                                                <!-- // Column END -->
                                                                <!-- Column -->
                                                                <div class="col-md-4">
                                                                    <!-- Group -->
                                                                    <div class="form-group">
                                                                        <label class="col-md-5 control-label" for="adjuntos"
                                                                            style="padding-top:8px;">Adjunta
                                                                            archivo:</label>
                                                                        <div class="col-md-7">
                                                                            <select style="width: 100%;" id="adjuntos"
                                                                                name="adjuntos">
                                                                                <option value="0">NO</option>
                                                                                <option value="1">SI</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <!-- // Group END -->
                                                                </div>
                                                                <!-- // Column END -->
                                                            </div>
                                                            <br>
                                                            <div class="row innerLR">
                                                                <!-- Column -->
                                                                <!-- // Column END -->
                                                                <!-- Column -->
                                                                <div class="col-md-4">
                                                                    <!-- Group -->
                                                                    <div class="form-group" id="div_evaluacion">
                                                                        <label class="col-md-5 control-label"
                                                                            for="review_id"
                                                                            style="padding-top:8px;">Evaluación:</label>
                                                                        <div class="col-md-7">
                                                                            <select style="width: 100%;" id="review_id"
                                                                                name="review_id">
                                                                                <?php
                                                                                foreach ($datos['evaluaciones'] as $key => $value) { ?>
                                                                                    <option
                                                                                        value="<?php echo $datos['evaluaciones'][$key]["review_id"] ?>">
                                                                                        <?php echo $datos['evaluaciones'][$key]["review"] ?>
                                                                                    </option>
                                                                                <?php } ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <!-- // Group END -->
                                                                </div>
                                                                <!-- // Column END -->
                                                                <!-- <div class="col-md-4">
																<div class="form-group" id="tipo_video_con">
																	<label class="col-md-5 control-label" for="tipovideo" style="padding-top:8px;">Tipo de video:</label>
																	<label style="padding-top:8px;" class="col-md-3 control-label">
																		<input type="radio" name="opcion" value="0" onclick="seleccionarOpcion(0)" checked>YouTube
																	</label>
																	<label style="padding-top:8px;" class="col-md-3 control-label">
																		<input type="radio" name="opcion" value="1" onclick="seleccionarOpcion(1)"> Repositorio
																	</label>
																	<input type="hidden" id="tipovideo" name="tipovideo" value="0">
																</div>
															</div>  -->

                                                                <div class="col-md-8">
                                                                    <!-- Group -->
                                                                    <div class="form-group" id="div_video">
                                                                        <label class="col-md-2 control-label"
                                                                            for="review_id" style="padding-top:8px;">Link
                                                                            Video:</label>
                                                                        <label style="padding-top:8px;"
                                                                            class="col-md-1 control-label">
                                                                            <input type="radio" name="opcion" value="0"
                                                                                onclick="seleccionarOpcion(0)"
                                                                                checked>YouTube
                                                                        </label>
                                                                        <label style="padding-top:8px;"
                                                                            class="col-md-2 control-label">
                                                                            <input type="radio" name="opcion" value="1"
                                                                                onclick="seleccionarOpcion(1)"> Repositorio
                                                                        </label>
                                                                        <label style="padding-top:8px;"
                                                                            class="col-md-1 control-label">
                                                                            <input type="radio" name="opcion" value="2"
                                                                                onclick="seleccionarOpcion(2)"> Otros
                                                                        </label>
                                                                        <input type="hidden" id="tipovideo" name="tipovideo"
                                                                            value="0">
                                                                        <div class="col-md-6" id="youtube_input">
                                                                            <input class="form-control" type="url"
                                                                                name="video" id="video"
                                                                                placeholder="Link video YouTube">
                                                                        </div>
                                                                        <div class="col-md-6" id="repositorio_selects" style="display:none;">
                                                                            <div style="position: relative; margin-bottom: 10px;">
                                                                                <input type="text" class="form-control" id="search_curso" placeholder="Buscar curso (mín. 3 caracteres)...">
                                                                                <div id="resultados_cursos" style="display: none;"></div>
                                                                            </div>
                                                                            <div style="position: relative;">
                                                                                <input type="text" class="form-control" id="select_archivo" placeholder="Primero seleccione un curso" readonly style="background-color: #f5f5f5; cursor: not-allowed;">
                                                                                <div id="resultados_archivos" style="display: none;"></div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!-- // Group END -->
                                                                </div>
                                                            </div>
                                                            <br>
                                                            <div class="row innerLR">
                                                                <div class="col-md-4">
                                                                    <!-- Group -->
                                                                    <div class="form-group" id="adjunto_div">
                                                                        <label class="col-md-5 control-label" for="adjunto"
                                                                            style="padding-top:8px;">Adjunto:</label>
                                                                        <label style="padding-top:8px;"
                                                                            class="col-md-3 control-label">
                                                                            <input type="radio" name="opcion_adjunto" value="0"
                                                                                onclick="seleccionarOpcionAdjunto(0)"
                                                                                checked> Local
                                                                        </label>
                                                                        <label style="padding-top:8px;"
                                                                            class="col-md-3 control-label">
                                                                            <input type="radio" name="opcion_adjunto" value="1"
                                                                                onclick="seleccionarOpcionAdjunto(1)"> Repositorio
                                                                        </label>
                                                                        <input type="hidden" id="tipo_archivo" name="tipo_archivo"
                                                                            value="0">
                                                                        <div class="col-md-7" id="adjunto_local">
                                                                            <input type="file"
                                                                                accept="application/pdf"
                                                                                class="form-control" id="adjunto"
                                                                                name="adjunto" type="text" />
                                                                        </div>
                                                                        <div class="col-md-7" id="adjunto_repositorio" style="display:none;">
                                                                            <div style="position: relative; margin-bottom: 10px;">
                                                                                <input type="text" class="form-control" id="search_curso_adjunto" placeholder="Buscar curso (mín. 3 caracteres)...">
                                                                                <div id="resultados_cursos_adjunto" style="display: none;"></div>
                                                                            </div>
                                                                            <div style="position: relative;">
                                                                                <input type="text" class="form-control" id="select_archivo_adjunto" placeholder="Primero seleccione un curso" readonly style="background-color: #f5f5f5; cursor: not-allowed;">
                                                                                <div id="resultados_archivos_adjunto" style="display: none;"></div>
                                                                            </div>
                                                                            <input type="hidden" id="adjunto_url" name="adjunto_url">
                                                                        </div>
                                                                    </div>
                                                                    <!-- // Group END -->
                                                                </div>
                                                            </div>
                                                            <br>
                                                            <div class="row innerLR">
                                                                <!-- Column -->
                                                                <div class="col-md-12">
                                                                    <!-- Group -->
                                                                    <div class="form-group">
                                                                        <label class="col-md-1 control-label"
                                                                            for="instrucciones"
                                                                            style="padding-top:8px;">Instrucciones:</label>
                                                                        <div class="col-md-11"></div>
                                                                        <div>

                                                                            <textarea id="instrucciones"
                                                                                name="instrucciones"
                                                                                class="wysihtml5 col-md-12 form-control"
                                                                                rows="3"></textarea>
                                                                        </div>
                                                                    </div>
                                                                    <!-- // Group END -->
                                                                </div>
                                                                <!-- // Column END -->
                                                            </div>
                                                            <br>
                                                            <div class="row">
                                                                <div class="col-md-11"></div>
                                                                <div class="col-md-1">
                                                                    <input class="btn btn-success form-control"
                                                                        type="submit" value="Crear">
                                                                </div>
                                                            </div>
                                                        </form>

                                                        <div clas="separator"></div>

                                                        <div class="widget widget-heading-simple widget-body-white">
                                                            <!-- Widget heading -->
                                                            <div class="widget-head">
                                                            </div>
                                                            <div class="widget-head">
                                                                <h4 class="heading glyphicons "><i>Nombre del
                                                                        módulo:</i><strong class="text-primary">
                                                                        <?php echo $datos['mod']['module']; ?> </strong>

                                                                </h4>

                                                            </div>
                                                            <center>
                                                                <h4 class="heading glyphicons" style="display: inline-block; margin-top: 5px; color: #bd272c;">
                                                                    Para el buen funcionamiento, el porcentaje de las actividades debe sumar 100%
                                                                </h4>
                                                            </center>

                                                            <!-- // Widget heading END -->
                                                            <style type="text/css" media="screen">
                                                                .table-responsive {
                                                                    overflow-x: auto;
                                                                    -webkit-overflow-scrolling: touch;
                                                                    /* Para una experiencia de desplazamiento suave en dispositivos móviles */
                                                                }

                                                                #tabla {
                                                                    width: 100%;
                                                                    border-collapse: collapse;
                                                                    margin: 20px 0;
                                                                    font-size: 14px;
                                                                    text-align: left;
                                                                }

                                                                #tabla thead {
                                                                    background-color: #808080;
                                                                    color: white;
                                                                    text-align: center;
                                                                    text-transform: uppercase;
                                                                }

                                                                #tabla thead th {
                                                                    padding: 12px;
                                                                    border: 1px solid #ddd;
                                                                    text-align: center;
                                                                    position: sticky;
                                                                    /* Cabecera fija */
                                                                    top: 0;
                                                                    z-index: 2;
                                                                    background-color: #BD272C;
                                                                    /* Fondo persistente para sticky */
                                                                }

                                                                #tabla tbody tr:nth-child(odd) {
                                                                    background-color: #f9f9f9;
                                                                }

                                                                #tabla tbody tr:nth-child(even) {
                                                                    background-color: #ffffff;
                                                                }

                                                                #tabla tbody tr:hover {
                                                                    background-color: #f1f1f1;
                                                                }

                                                                #tabla tbody td {
                                                                    padding: 10px;
                                                                    border: 1px solid #ddd;
                                                                    text-align: center;
                                                                    vertical-align: middle;
                                                                }

                                                                .btn-icon {
                                                                    display: inline-flex;
                                                                    align-items: center;
                                                                    justify-content: center;
                                                                    width: 30px;
                                                                    height: 30px;
                                                                    border-radius: 50%;
                                                                    text-decoration: none;
                                                                    color: white;
                                                                    font-size: 16px;
                                                                    cursor: pointer;
                                                                }

                                                               

                                                                .btn-icon:hover {
                                                                    opacity: 0.8;
                                                                }

                                                                .btn-icon i {
                                                                    margin: 0;
                                                                }

                                                                @media (max-width: 768px) {
                                                                    #tabla thead {
                                                                        display: none;
                                                                        /* Oculta cabecera como fila separada */
                                                                    }

                                                                    #tabla tbody tr {
                                                                        display: flex;
                                                                        flex-direction: column;
                                                                        margin-bottom: 15px;
                                                                        border: 1px solid #ddd;
                                                                        border-radius: 5px;
                                                                    }

                                                                    #tabla tbody td {
                                                                        display: flex;
                                                                        justify-content: space-between;
                                                                        padding: 10px;
                                                                        text-align: left;
                                                                    }

                                                                    #tabla tbody td:before {
                                                                        content: attr(data-label);
                                                                        /* Usa el atributo data-label como cabecera */
                                                                        font-weight: bold;
                                                                        text-transform: uppercase;
                                                                        color: #343a40;
                                                                    }
                                                                }

                                                                input[type=text],
                                                                input[type=password],
                                                                select,
                                                                textarea {
                                                                    border-color: #efefef !important;
                                                                    color: #a7a7a7;
                                                                }
                                                            </style>


                                                            <div class="table-responsive">
                                                                <!-- Table elements-->
                                                                <table id="tabla">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Actividad</th>
                                                                            <th>Orden</th>
                                                                            <th>Tipo</th>
                                                                            <th>Resultado</th>
                                                                            <th>Porcentaje</th>
                                                                            <th>Adjuntos</th>
                                                                            <th>Adjunto</th>
                                                                            <th>Previsualizar</th>
                                                                            <th>Acciones</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php
                                                                        $porcentaje = 0;
                                                                        foreach ($datos['act'] as $key => $value) {
                                                                            $porcentaje += $value['porcentaje'];
                                                                        ?>
                                                                            <tr>
                                                                                <td data-label="Actividad">
                                                                                    <?php echo $value['activity']; ?></td>
                                                                                <td data-label="Orden">
                                                                                    <?php echo $value['orden']; ?></td>
                                                                                <td data-label="Tipo">
                                                                                    <?php echo $value['tipo']; ?></td>
                                                                                <td data-label="Resultado">
                                                                                    <?php echo $value['resultado']; ?></td>
                                                                                <td data-label="Porcentaje">
                                                                                    <?php echo $value['porcentaje']; ?></td>
                                                                                <td data-label="Adjuntos">
                                                                                    <?php echo $value['adjuntos'] == 0 ? 'Adjuntos no obligatorios' : 'Adjuntos obligatorios'; ?>
                                                                                </td>
                                                                                <td data-label="Adjunto">
                                                                                    <?php
                                                                                    if ($value['adjunto'] == '') {
                                                                                        echo '';
                                                                                    } else {
                                                                                        // Detectar si es una actividad SCORM (WBT)
                                                                                        $esActividadSCORM = ($value['tipo'] == 'Actividad WBT' || $value['tipo'] == 'Evaluacion WBT');

                                                                                        if ($esActividadSCORM) {
                                                                                            // Para SCORM: abrir en nueva ventana con visor especial
                                                                                            $urlScorm = "../assets/actividades/" . $value['adjunto'] . "/" . $value['archivo_inicio'];
                                                                                            $tituloScorm = htmlspecialchars($value['activity'], ENT_QUOTES);
                                                                                            $urlVisor = 'visor_scorm_preview.php?url=' . urlencode($urlScorm) . '&titulo=' . urlencode($tituloScorm);
                                                                                            echo '<a href="' . $urlVisor . '" target="_blank" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; bbackground: linear-gradient(135deg, #f1f5fa 0%, #f1ebeb 100%); color: white; border-radius: 6px; text-decoration: none; font-size: 13px; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.1);" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 4px 8px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 2px 4px rgba(0,0,0,0.1)\';" title="Abrir contenido SCORM en nueva ventana"><i class="fas fa-external-link-alt"></i> Ver SCORM</a>';
                                                                                        } else {
                                                                                            // Para archivos normales: modal de visualización
                                                                                            if (strpos($value['adjunto'], 'http') === 0 || strpos($value['adjunto'], 'repositorio') !== false) {
                                                                                                $urlAdjunto = $value['adjunto'];
                                                                                            } else {
                                                                                                $urlAdjunto = '../assets/actividades/' . $value['adjunto'];
                                                                                            }
                                                                                            echo '<a href="javascript:void(0);" onclick="abrirModalVisualizacion(\'' . htmlspecialchars($urlAdjunto, ENT_QUOTES) . '\', \'' . htmlspecialchars($value['activity'], ENT_QUOTES) . ' - Adjunto\')" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; background: linear-gradient(135deg, #f1f5fa 0%, #f1ebeb 100%); color: white; border-radius: 6px; text-decoration: none; font-size: 13px; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.1);" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 4px 8px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 2px 4px rgba(0,0,0,0.1)\';"><i class="fas fa-eye"></i> Ver adjunto</a>';
                                                                                        }
                                                                                    }
                                                                                    ?>
                                                                                </td>
                                                                                <td data-label="Previsualizar">
                                                                                    <?php
                                                                                    if ($value['tipoArchivo'] == '0') {
                                                                                        echo '';
                                                                                    } else if ($value['tipo'] == 'Evaluacion' || $value['tipo'] == 'Evaluacion Final' || $value['tipo'] == 'Evaluacion Diagnostico') {
                                                                                        echo $value['visualizar'];
                                                                                    } else {
                                                                                        echo '<a href="javascript:void(0);" onclick="abrirModalVisualizacion(\'' . htmlspecialchars($value['visualizar'], ENT_QUOTES) . '\', \'' . htmlspecialchars($value['activity'], ENT_QUOTES) . '\')" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; background: linear-gradient(135deg, #f1f5fa 0%, #f1ebeb 100%);color: white; border-radius: 6px; text-decoration: none; font-size: 13px; transition: all 0.3s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.1);" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 4px 8px rgba(0,0,0,0.15)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 2px 4px rgba(0,0,0,0.1)\';"><i class="fas fa-eye"></i> Visualizar</a>';
                                                                                    }
                                                                                    ?>
                                                                                </td>
                                                                                <td data-label="Acciones">
                                                                                    <a class="btn-icon borrar"
                                                                                        data-activity_id="<?php echo $value['activity_id']; ?>"
                                                                                        title="Borrar">
                                                                                        <i class="fas fa-trash-alt"></i>
                                                                                    </a>
                                                                                    <a class="btn-icon editar"
                                                                                        data-activity_id="<?php echo $value['activity_id']; ?>"
                                                                                        title="Editar">
                                                                                        <i class="fas fa-edit"></i>
                                                                                    </a>
                                                                                </td>
                                                                            </tr>
                                                                        <?php } ?>
                                                                    </tbody>
                                                                </table>
                                                                <a href="http://"></a>
                                                                <!-- // Table elements END -->
                                                                <!-- Total elements-->
                                                                <span class="form-inline separator bottom small">
                                                                    <?php if (isset($datos['act'])) {
                                                                        echo "Total de registros:";
                                                                    } ?><strong class='text-primary'>
                                                                        <?php if (isset($datos['act'])) {
                                                                            echo count($datos['act']);
                                                                        } ?> </strong>
                                                                </span>
                                                                <!-- // Total elements END -->
                                                                <!-- Total elements-->
                                                                <input id="total_nota" type="hidden"
                                                                    value="<?php echo $porcentaje; ?>">
                                                                <!-- // Total elements END -->
                                                            </div>
                                                        </div>
                                                        <!--   Fin cuerpo de la pagina -->
                                                    <?php } ?>

                                                    <div class="modal-xl fade" id="Visto_por" tabindex="-1"
                                                        role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-xl">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <button type="button" class="close"
                                                                        data-dismiss="modal"
                                                                        aria-hidden="true">&times;</button>
                                                                    <h4 id="nombre_archivo_visto" class="modal-title">
                                                                    </h4>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div
                                                                        class="widget widget-heading-simple widget-body-gray">
                                                                        <div class="widget-body">
                                                                            <br>
                                                                            <br>
                                                                            <!-- Row -->
                                                                            <div class="row">

                                                                                <div class="block block-inline">
                                                                                    <div class="caret"></div>
                                                                                    <div class="box-generic">
                                                                                        <div
                                                                                            class="timeline-top-info content-filled border-bottom">
                                                                                            <i class="fa fa-user"></i>
                                                                                            Subido por: <a href="#"><img
                                                                                                    src="../assets/images/usuarios/GM_LUDUS_20160905095329.jpg"
                                                                                                    id="imagen"
                                                                                                    alt="photo"
                                                                                                    width="20"></a> <a
                                                                                                href="#"><label
                                                                                                    id="nombre_usuario"
                                                                                                    class="control-label">
                                                                                                </label></a>
                                                                                            <i
                                                                                                class="fa fa-clock-o"></i>
                                                                                            <label id="fecha"
                                                                                                class="control-label">
                                                                                            </label>
                                                                                        </div>

                                                                                        <!-- <section id="miTablaaa"></section> -->

                                                                                        <div id="vistos"></div>


                                                                                    </div>

                                                                                </div>

                                                                            </div>

                                                                            <!-- Row END-->
                                                                            <div class="clearfix"><br></div>

                                                                            <div class="clearfix"><br></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="modal fade" id="editar_codigo" tabindex="-1"
                                                        role="dialog" aria-labelledby="exampleModalXLLabel"
                                                        aria-hidden="true" style="margin-top: 100px;">
                                                        <div class="modal-dialog modal-xl" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="exampleModalXLLabel">
                                                                        Editar Actividad</h5>
                                                                    <button type="button" class="close"
                                                                        data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <form id="frm1" autocomplete="off">
                                                                        <!-- Row -->
                                                                        <div class="row innerLR">
                                                                            <!-- Column -->
                                                                            <div class="col-md-6">
                                                                                <!-- Group -->
                                                                                <div class="form-group">
                                                                                    <label
                                                                                        class="col-md-5 control-label"
                                                                                        for="activity1"
                                                                                        style="padding-top:8px;">Actividad:</label>
                                                                                    <div class="col-md-7"><input
                                                                                            class="form-control"
                                                                                            id="activity1"
                                                                                            name="activity1"
                                                                                            type="text" /></div>
                                                                                    <input type="hidden"
                                                                                        id="activity_id"
                                                                                        name="activity_id" />
                                                                                    <input type="hidden" id="module_id"
                                                                                        name="module_id" />

                                                                                </div>
                                                                                <!-- // Group END -->
                                                                            </div>
                                                                            <!-- // Column END -->
                                                                            <!-- Column -->
                                                                            <div class="col-md-6">
                                                                                <!-- Group -->
                                                                                <div class="form-group">
                                                                                    <label
                                                                                        class="col-md-5 control-label"
                                                                                        for="orden1"
                                                                                        style="padding-top:8px;">Orden:</label>
                                                                                    <div class="col-md-7"><input
                                                                                            class="form-control"
                                                                                            id="orden1" name="orden1"
                                                                                            type="number" min="1" />
                                                                                    </div>
                                                                                </div>
                                                                                <!-- // Group END -->
                                                                            </div>
                                                                            <!-- // Column END -->
                                                                        </div>
                                                                        <br>
                                                                        <div class="row innerLR">
                                                                            <div class="col-md-6">
                                                                                <!-- Group -->
                                                                                <div class="form-group">
                                                                                    <label
                                                                                        class="col-md-5 control-label"
                                                                                        for="tipo1"
                                                                                        style="padding-top:8px;">Tipo:</label>
                                                                                    <div class="col-md-7">
                                                                                        <select style="width: 100%;"
                                                                                            id="tipo1" name="tipo1"
                                                                                            onchange="actualizarResultado1()">
                                                                                            <option value="Evaluacion">
                                                                                                Evaluación</option>
                                                                                            <option value="Taller">
                                                                                                Taller</option>
                                                                                            <option value="Practica">
                                                                                                Práctica</option>
                                                                                            <option
                                                                                                value="Calificacion">
                                                                                                Calificación</option>
                                                                                            <option
                                                                                                value="Evaluacion Final">
                                                                                                Evaluacion Final
                                                                                            </option>
                                                                                            <option value="Actividad WBT">Actividad Scorm</option>
                                                                                            <option value="Evaluacion WBT">Evaluacion Scorm</option>

                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <!-- Group -->
                                                                                <div class="form-group">
                                                                                    <label
                                                                                        class="col-md-5 control-label"
                                                                                        for="resultado1"
                                                                                        style="padding-top:8px;">Resultado:</label>
                                                                                    <div class="col-md-7">
                                                                                        <select style="width: 100%;"
                                                                                            id="resultado1"
                                                                                            name="resultado1"
                                                                                            onchange="bloquearPorcentaje1()">
                                                                                            <option
                                                                                                value="Cuantitativo">
                                                                                                Cuantitativo</option>
                                                                                            <option value="Cualitativo">
                                                                                                Cualitativo</option>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <!-- // Group END -->
                                                                            </div>
                                                                        </div>
                                                                        <br>
                                                                        <div class="row innerLR">
                                                                            <!-- Column -->

                                                                            <!-- // Column END -->
                                                                            <!-- Column -->
                                                                            <div class="col-md-6">
                                                                                <!-- Group -->
                                                                                <div class="form-group">
                                                                                    <label
                                                                                        class="col-md-5 control-label"
                                                                                        for="porcentaje1"
                                                                                        style="padding-top:8px;">Porcentaje:</label>
                                                                                    <div class="col-md-7"><input
                                                                                            class="form-control"
                                                                                            id="porcentaje1"
                                                                                            name="porcentaje1"
                                                                                            type="text" /></div>
                                                                                </div>
                                                                                <!-- // Group END -->
                                                                            </div>
                                                                            <!-- // Column END -->
                                                                            <!-- Column -->
                                                                            <div class="col-md-6">
                                                                                <!-- Group -->
                                                                                <div class="form-group">
                                                                                    <label
                                                                                        class="col-md-5 control-label"
                                                                                        for="adjuntos1"
                                                                                        style="padding-top:8px;">Adjunta
                                                                                        archivo:</label>
                                                                                    <div class="col-md-7">
                                                                                        <select style="width: 100%;"
                                                                                            id="adjuntos1"
                                                                                            name="adjuntos1">
                                                                                            <option value="0">NO
                                                                                            </option>
                                                                                            <option value="1">SI
                                                                                            </option>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <!-- // Group END -->
                                                                            </div>
                                                                            <!-- // Column END -->
                                                                        </div>
                                                                        <br>
                                                                        <div class="row innerLR">
                                                                            <!-- Column -->
                                                                            <div class="col-md-6">
                                                                                <!-- Group -->
                                                                                <div class="form-group">
                                                                                    <label
                                                                                        class="col-md-5 control-label"
                                                                                        for="adjunto1"
                                                                                        style="padding-top:8px;">Adjunto:</label>
                                                                                    <div class="col-md-7"><input
                                                                                            type="file"
                                                                                            accept="application/pdf"
                                                                                            class="form-control"
                                                                                            id="adjunto1"
                                                                                            name="adjunto1"
                                                                                            type="text"
                                                                                            style="padding-right: 2px; padding-left: 2px;" /></div>
                                                                                </div>
                                                                                <!-- // Group END -->
                                                                            </div>
                                                                            <!-- // Column END -->
                                                                            <!-- Column -->
                                                                            <div class="col-md-6">
                                                                                <!-- Group -->
                                                                                <div class="form-group"
                                                                                    id="div_evaluacion1">
                                                                                    <label
                                                                                        class="col-md-5 control-label"
                                                                                        for="review_id1"
                                                                                        style="padding-top:8px;">Evaluación:</label>
                                                                                    <div class="col-md-7">
                                                                                        <select style="width: 100%;"
                                                                                            id="review_id1"
                                                                                            name="review_id1">
                                                                                            <?php
                                                                                            foreach ($datos['evaluaciones'] as $key => $value) { ?>
                                                                                                <option
                                                                                                    value="<?php echo $datos['evaluaciones'][$key]["review_id"] ?>">
                                                                                                    <?php echo $datos['evaluaciones'][$key]["review"] ?>
                                                                                                </option>
                                                                                            <?php } ?>
                                                                                        </select>
                                                                                    </div>
                                                                                </div>
                                                                                <!-- // Group END -->
                                                                            </div>
                                                                            <!-- // Column END -->


                                                                        </div>
                                                                        <br>
                                                                        <div class="row innerLR">
                                                                            <div class="col-md-12">
                                                                                <div class="form-group"
                                                                                    id="tipo_video_con1">
                                                                                    <label
                                                                                        class="col-md-5 control-label"
                                                                                        for="tipovideo1"
                                                                                        style="padding-top:8px;">Tipo de
                                                                                        video:</label>
                                                                                    <label style="padding-top:8px;"
                                                                                        class="col-md-2 control-label">
                                                                                        <input type="radio"
                                                                                            name="opcion1" value="0"
                                                                                            onclick="seleccionarOpcion1(0)">YouTube
                                                                                    </label>
                                                                                    <label style="padding-top:8px;"
                                                                                        class="col-md-3 control-label">
                                                                                        <input type="radio"
                                                                                            name="opcion1" value="1"
                                                                                            onclick="seleccionarOpcion1(1)">
                                                                                        Repositorio
                                                                                    </label>
                                                                                    <label style="padding-top:8px;"
                                                                                        class="col-md-2 control-label">
                                                                                        <input type="radio"
                                                                                            name="opcion1" value="2"
                                                                                            onclick="seleccionarOpcion1(2)">
                                                                                        Otros
                                                                                    </label>
                                                                                    <input type="hidden" id="tipovideo1"
                                                                                        name="tipovideo1" value="0">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-12">
                                                                                <!-- Group -->
                                                                                <div class="form-group"
                                                                                    id="div_evaluacion">
                                                                                    <label
                                                                                        class="col-md-3 control-label"
                                                                                        for="video1"
                                                                                        style="padding-top:8px;">Link
                                                                                        video:</label>
                                                                                    <div class="col-md-9">
                                                                                        <input class="form-control"
                                                                                            type="url" name="video1"
                                                                                            id="video1"
                                                                                            placeholder="Link video YouTube">
                                                                                    </div>
                                                                                </div>
                                                                                <!-- // Group END -->
                                                                            </div>
                                                                        </div>
                                                                        <br>
                                                                        <div class="row innerLR">
                                                                            <!-- Column -->
                                                                            <div class="col-md-12">
                                                                                <!-- Group -->
                                                                                <div class="form-group">
                                                                                    <label
                                                                                        class="col-md-3 control-label"
                                                                                        for="instrucciones1"
                                                                                        style="padding-top:8px;">Instrucciones:</label>
                                                                                    <div class="col-md-9">

                                                                                        <textarea id="instrucciones1"
                                                                                            name="instrucciones1"
                                                                                            rows="3"></textarea>
                                                                                    </div>
                                                                                </div>
                                                                                <!-- // Group END -->
                                                                            </div>
                                                                            <!-- // Column END -->
                                                                        </div>
                                                                        <br>
                                                                        <div class="row">
                                                                            <div class="col-md-9"></div>
                                                                            <div class="col-md-3">
                                                                                <input
                                                                                    class="btn btn-success form-control"
                                                                                    type="submit" value="Editar">
                                                                            </div>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-danger"
                                                                        data-dismiss="modal">Cerrar</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <!-- // Fin cuerpo de la pagina -->
                                                    <!-- // Inicio pie de pagina -->
                                                    <div class="separator bottom"></div>
                                                    <div class="row">
                                                        <div class="col-md-3 center"></div>
                                                        <div class="col-md-6 center">
                                                        </div>
                                                        <div class="col-md-3 center">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- // Fin class widget-heading  -->
                    </div>
                </div>
            </div>
        </div>
        <div class="clearfix"></div>
        <!-- // Sidebar menu & content wrapper END -->
        <?php include('src/footer.php'); ?>
    </div>
    <!-- // Main Container Fluid END -->
    <?php include('src/global.php'); ?>
    <?php include('./ac_module_visualizacion.php'); ?>
    <script src="js/ac_modulo.js?v=<?php echo md5(time()); ?>"></script>
</body>

</html>