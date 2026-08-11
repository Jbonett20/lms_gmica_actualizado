<?php
include_once(file_exists('controllers/calificaciones.php') ? 'controllers/calificaciones.php' : '../controllers/calificaciones.php');

if (!isset($_GET['schedule_id'])) {
    echo "<tr><td colspan='7'>Sin resultado</td></tr>";
    exit;
}

$schedule_id = $_GET['schedule_id'];

$Calificaciones_Class = new Calificaciones();
$datosInvitaciones = $Calificaciones_Class->consultaDatos($schedule_id);
$dato_sesion = $Calificaciones_Class->consultaSesion($schedule_id);


if (count($datosInvitaciones) === 0) {
    echo "<tr><td colspan='7'>No hay registros</td></tr>";
    exit;
}

$var_ids = "";
foreach ($datosInvitaciones as $iID => $data) {
    $var_ids .= $data['user_id'] . ",";
    $calif = "0";
    $asis = "NO";
    $apro = "";
    if (count($data['Califica_Historico']) === 0 && $data["status_id"] == "2") {
        $asis = "SI";
    }
    foreach ($data['Califica_Historico'] as $iID => $historico) {
        $calif = $historico['score'];
        if ($historico['status_id'] == "2") {
            $asis = "SI";
        }
        $apro = $historico['approval'];
    }
?>
    <tr>
        <td class="center"><?php echo ($data['first_name'] . ' ' . $data['last_name']); ?></td>
        <td class="center"><?php echo ($data['headquarter']); ?></td>
        <td class="center"><?php echo ($data['identification']); ?></td>
        <td class="center">
            <?php if (($dato_sesion['type'] === "ILT" || $dato_sesion['type'] === "VCT") && $dato_sesion['activity_count'] > 0) { ?>
                <input class="form-control center"
                    id="Calif<?php echo $data['user_id']; ?>"
                    name="Calif<?php echo $data['user_id']; ?>" type="number"
                    placeholder="Puntaje obtenido" value="<?php echo ($calif); ?>"
                    <?php if ($asis == "NO") { ?>disabled="disabled"
                    <?php } else { ?>readonly="readonly" <?php } ?> />
                <input type="hidden" name="Inv<?php echo $data['user_id']; ?>"
                    id="Inv<?php echo $data['user_id']; ?>"
                    value="<?php echo ($data['invitation_id']); ?>" />
            <?php } else { ?>
                <input class="form-control center"
                    id="Calif<?php echo $data['user_id']; ?>"
                    name="Calif<?php echo $data['user_id']; ?>" type="number"
                    placeholder="Puntaje obtenido" value="<?php echo ($calif); ?>"
                    <?php if ($asis == "NO") { ?>disabled="disabled" <?php } ?>
                    onkeypress="return justNumbersCal(event,this);" min="0" max="100"
                    maxlength="3"
                    onkeyup="if(this.value>100){this.value='100';}else if(this.value<0){ this.value='0'; }" />
                <input type="hidden" name="Inv<?php echo $data['user_id']; ?>"
                    id="Inv<?php echo $data['user_id']; ?>"
                    value="<?php echo ($data['invitation_id']); ?>" />
            <?php } ?>
        </td>
        <td class="center coments">
            <textarea
                name="text_coment_<?php echo $data['user_id']; ?>"
                id="text_coment_<?php echo $data['user_id']; ?>"
                data-inv="<?php echo $data["invitation_id"]; ?>"
                class="comentario-autoajuste"
                readonly
                style="display: block; overflow: hidden;resize: none; text-align: left;">
<?php
    if (isset($data['ComentariosUser']) && !empty($data['ComentariosUser']))
        echo trim($data['ComentariosUser']['comentario']);
?> 
  </textarea>
        </td>

        <td class="center">
            <?php if (($dato_sesion['type'] === "ILT" || $dato_sesion['type'] === "VCT") && $dato_sesion['activity_count'] > 0) { ?>
                <?php if ($calif >= 80) { ?>
                    <span class=" glyphicons thumbs_up "
                        style="width: 25px;
                            height: 25px;
                            padding: 0;
                            vertical-align: middle;">
                        <i></i></span>
                <?php } else { ?>
                    <span class=" glyphicons thumbs_down"
                        style="width: 25px;
                            height: 25px;
                            padding: 0;
                            vertical-align: middle;">
                        <i></i></span>
                <?php } ?>
            <?php } else { ?>
                <?php if ($apro == "SI") { ?>
                    <span class=" glyphicons thumbs_up "
                        style="width: 25px;
                            height: 25px;
                            padding: 0;
                            vertical-align: middle;">
                        <i></i></span>
                <?php } else if ($apro == "NO") { ?>
                    <span class=" glyphicons thumbs_down"
                        style="width: 25px;
                            height: 25px;
                            padding: 0;
                            vertical-align: middle;">
                        <i></i></span>
                <?php } ?>
            <?php } ?>
        </td>
        <td>
            <div class="make-switch" data-on="success" data-off="default">
                <input
                    class="chk-cali"
                    data-inv="<?php echo $data["invitation_id"]; ?>"
                    data-act="<?php echo $dato_sesion['activity_count']; ?>"
                    id="ChkCali<?php echo $data['user_id']; ?>"
                    name="ChkCali<?php echo $data['user_id']; ?>" type="checkbox"
                    value="SI" <?php if ($asis != "NO") { ?>checked="checked" <?php } ?>
                    onchange="CheckAsigna('#ChkCali<?php echo $data['user_id']; ?>',<?php echo $data['user_id']; ?>,<?php echo $data['status_id']; ?>,<?php echo $dato_sesion['activity_count']; ?>)" />
            </div>
        </td>
    </tr>
<?php
}
?>
<input type="hidden" name="ArrIds" id="ArrIds" value="<?php echo rtrim($var_ids, ','); ?>">