<style>
    th {
        text-align: center;
    }

    td {
        text-align: center;
    }
</style>
<!-- tabla invitados -->
<div class="alert alert-danger" role="alert" style="background: #808080cc; border-color: #898686;">
    <strong>Alumnos reprobados</strong>
</div>
<table
    class="display table table-striped table-bordered table-condensed table-primary table-vertical-center js-table-sortable">
    <!-- Table heading -->
    <thead>
        <tr>
            <th data-hide="phone,tablet">#</th>
            <th data-hide="phone,tablet">USUARIO</th>
            <th data-hide="phone,tablet">USUARIO</th>
            <th data-hide="phone,tablet">IDENTIFICACIÓN</th>
            <th data-hide="phone,tablet">EMPRESA</th>
            <th data-hide="phone,tablet">CIUDAD</th>
            <th data-hide="phone,tablet">TRAYECTORIA</th>
            <th data-hide="phone,tablet" style="width: 10%;">INVITAR</th>
        </tr>
    </thead>
    <!-- // Table heading END -->
    <tbody id="tablaUsuarios">
        <?php
        $cant_usr = 0;
        if ($cantidad_usuarios > 0) {
            foreach ($usuariosReprobados as $iID => $data) {
                $user_id = $data['user_id'];
                $enLista = in_array($user_id, $usuariosLista);

                $checkList = $enLista ? 'checked="checked"' : '';
                $switchClass = $enLista ? 'listaUser' : 'make-switch';
                $claseTexto = "";
                $contar = 0;
                foreach ($data['cargos'] as $key => $value) {
                    foreach ($cargosSchedule as $cargosKey => $chargesK) {
                        if ($value == $chargesK['charge']) {
                            $contar++;
                            break;
                        }
                    }
                    if ($contar > 0) {
                        break;
                    }
                }
                $claseTexto = $contar > 0 ? "si" : "no";
                $cant_usr++;
        ?>
                <tr class="reg_busqueda">
                    <td><?php echo ($cant_usr); ?></td>
                    <td><?php echo ('<img src="../assets/images/usuarios/' . $data['image'] . '" style="width: 40px;" alt="' . $data['first_name'] . ' ' . $data['last_name'] . '">'); ?>
                    </td>
                    <td><?php echo ($data['first_name'] . ' ' . $data['last_name']); ?>
                        <?php
                        $titulo_otr = "";
                        $cant_otras = 0;
                        $ano_curso = date("Y");
                        if (isset($data['otras'])) {
                            foreach ($data['otras'] as $iID => $otras) {
                                $pos = strpos($otras['start_date'], $ano_curso);
                                $startDate_val = $otras['start_date'];
                                if ($pos !== false && $_GET["schedule_id"] != $otras['schedule_id']) {
                                    $cant_otras++;
                                }
                                $titulo_otr .= "<i class='fa fa-calendar'></i> Curso: <strong class='text-danger'>" . $otras['course'] . "</strong> | Fecha: <strong class='text-danger'>" . $otras['start_date'] . "</strong> | Lugar: <strong class='text-danger'>" . $otras['living'] . "</strong> <br>";
                            }
                        } ?>
                        <?php if (isset($data['otras']) && $cant_otras > 0) { ?><br><a href="Otr_Asignacion"
                                <?php if ($cant_otras >= 6) { ?>class="text-danger" <?php } ?> onclick="return false;"
                                title="<?php echo $titulo_otr; ?>"><i class="fa fa-calendar"></i> Programado!! Este año:
                                 <?php echo $cant_otras . " " . ($cant_otras > 1 ? "veces" : "vez"); ?> 
                            </a><br><?php } ?>
                    </td>
                    <?php
                    $titulo = "";
                    $class_result = "text-danger";
                    $fa_result = "fa-thumbs-down";

                    if (isset($data['notas']) && is_array($data['notas'])) {
                        foreach ($data['notas'] as $iID => $notas) {
                            if ($notas['score'] >= 80) {
                                $class_result = "text-success";
                                $fa_result = "fa-thumbs-up";
                                $aprobado = "<strong class='text-success'>Sí</strong>";
                                $score_class = "text-success";
                            } else {
                                $aprobado = "<strong class='text-danger'>No</strong>";
                                $score_class = "text-danger";
                            }

                            $titulo .= "<i class='fa fa-tasks'></i> Fecha: <strong class='{$score_class}'>" . $notas['date_creation'] . "</strong> | Aprobó: {$aprobado} | Puntaje: <strong class='{$score_class}'>" . $notas['score'] . "</strong><br>";
                        }
                    } else {
                        // Sin datos disponibles
                        $titulo = "No hay datos de notas disponibles.";
                    }
                    ?>

                    <td align="center"><?php if (isset($data['notas'])) { ?>
                            <a href="Historico" class="<?php echo ($class_result); ?>" onclick="return false;"
                                title="<?php echo $titulo; ?>"><i class="fa <?php echo ($fa_result); ?>"></i> Ya Cursado!!</a><br>
                        <?php } ?>
                        <?php echo ($data['identification']); ?>
                    </td>
                    <td><?php echo ($data['headquarter']); ?></td>
                    <td <?php if ($datoSchedule['area'] != $data['area']) { ?> style="color: red;"
                        <?php } else { ?>style="color: green;" <?php } ?>><?php echo ($data['area']); ?></td>
                    <td><?php
                        foreach ($data['cargos'] as $iID => $cargos) {
                            $claseSpan = $claseTexto == "si" ? "" : "text-danger";
                            echo ("<i class='fa fa-fw icon-identification'></i> <span class='" . $claseSpan . "'>" . $cargos . '</span><br>');
                        }
                        ?></td>
                    <td>
                        <input type="hidden" name="id" class="id" value="<?php echo $data['user_id']; ?>">
                        <div class="make-switch " id="Sw_ChkAsig<?php echo $data['user_id']; ?>"
                            data-on="<?php
                                        if ($checkList) { ?>
                    secondary
                  <?php } else {
                                            if ($datoSchedule['area'] == $data['area'] && $claseTexto == "si") { ?>danger<?php } else { ?>danger<?php }
                                                                                                                    } ?>"
                            data-off="default">
                            <input id="ChkAsig<?php echo $data['user_id']; ?>" type="checkbox" value="SI"
                                <?php if ($data['YaenInvitacion'] > 0 || $checkList) { ?>checked="checked" <?php } ?>
                                onchange="CheckAsigna('#ChkAsig<?php echo $data['user_id']; ?>',<?php echo $data['user_id']; ?>);">
                        </div>
                    </td>
                </tr>
        <?php }
        } ?>
    </tbody>
</table>