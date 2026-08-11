<style>
    th {
        text-align: center;
    }

    td {
        text-align: center;
    }
</style>

<div class="alert alert-danger" role="alert" style="background: #808080cc; border-color: #898686;">
    <strong>Alumnos aprobados</strong>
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
            <th data-hide="phone,tablet" style="width: 10%;">ESTADO</th>
        </tr>
    </thead>
    <tbody id="tablaUsuarios">
        <?php
        $cant_usr = 0;
        if (isset($cantidad_usuarios) && $cantidad_usuarios > 0) {
            foreach ($usuariosAprobados as $iID => $data) {
                $claseTexto = "";
                $contar = 0;

                // Validar existencia de 'cargos' y 'cargosSchedule'
                if (isset($data['cargos']) && isset($cargosSchedule)) {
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
                }

                $claseTexto = $contar > 0 ? "si" : "no";
                $cant_usr++;
        ?>
                <tr class="reg_busqueda">
                    <td><?php echo ($cant_usr); ?></td>
                    <td><?php echo ('<img src="../assets/images/usuarios/' . (isset($data['image']) ? $data['image'] : 'default.png') . '" style="width: 40px;" alt="' . (isset($data['first_name']) ? $data['first_name'] : '') . ' ' . (isset($data['last_name']) ? $data['last_name'] : '') . '">'); ?>
                    </td>
                    <td>
                        <?php
                        echo (isset($data['first_name']) ? $data['first_name'] : '') . ' ' . (isset($data['last_name']) ? $data['last_name'] : '');
                        $titulo_otr = "";
                        $cant_otras = 0;
                        $ano_curso = date("Y");

                        // Validar 'otras'
                        if (isset($data['otras']) && is_array($data['otras'])) {
                            foreach ($data['otras'] as $otras) {
                                $pos = isset($otras['start_date']) && strpos($otras['start_date'], $ano_curso);
                                if ($pos !== false && $_GET["schedule_id"] != $otras['schedule_id']) {
                                    $cant_otras++;
                                }
                                $titulo_otr .= "<i class='fa fa-calendar'></i> Curso: <strong class='text-danger'>" . (isset($otras['course']) ? $otras['course'] : 'N/A') . "</strong> | ";
                                $titulo_otr .= "Fecha: <strong class='text-danger'>" . (isset($otras['start_date']) ? $otras['start_date'] : 'N/A') . "</strong> | ";
                                $titulo_otr .= "Lugar: <strong class='text-danger'>" . (isset($otras['living']) ? $otras['living'] : 'N/A') . "</strong><br>";
                            }
                        }
                        ?>
                        <?php if (isset($data['otras']) && $cant_otras > 0) { ?>
                            <br><a href="Otr_Asignacion" <?php if ($cant_otras >= 6) { ?>class="text-danger" <?php } ?>
                                onclick="return false;" title="<?php echo $titulo_otr; ?>">
                                
                                <i class="fa fa-calendar"></i> Programado!! Este año: <?php echo $cant_otras . " " . ($cant_otras > 1 ? "veces" : "vez"); ?> 
                            </a><br>
                        <?php } ?>
                    </td>
                    <?php
                    // Validar 'notas'
                    $titulo = "";
                    $class_result = "text-danger";
                    $fa_result = "fa-thumbs-down";

                    if (isset($data['notas']) && is_array($data['notas'])) {
                        $date_creation = isset($data['notas']['date_creation']) ? $data['notas']['date_creation'] : 'N/A';
                        $approval = isset($data['notas']['approval']) ? $data['notas']['approval'] : 'N/A';
                        $score = isset($data['notas']['score']) ? $data['notas']['score'] : 'N/A';

                        $class_result = "text-success";
                        $fa_result = "fa-thumbs-up";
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
                    } ?>
                    <td align="center">
                        <?php if (isset($data['notas'])) { ?>
                            <a href="Historico" class="<?php echo ($class_result); ?>" onclick="return false;"
                                title="<?php echo $titulo; ?>" style="color: green;">
                                <i class="fa <?php echo ($fa_result); ?>"></i> Ya Cursado!!
                            </a><br>
                        <?php } ?>
                        <?php echo (isset($data['identification']) ? $data['identification'] : 'N/A'); ?>
                    </td>
                    <td><?php echo (isset($data['headquarter']) ? $data['headquarter'] : 'N/A'); ?></td>
                    <td <?php if (isset($datoSchedule['area']) && $datoSchedule['area'] != $data['area']) { ?>
                        style="color: red;" <?php } else { ?>style="color: green;" <?php } ?>>
                        <?php echo (isset($data['area']) ? $data['area'] : 'N/A'); ?>
                    </td>
                    <td>
                        <?php
                        if (isset($data['cargos']) && is_array($data['cargos'])) {
                            foreach ($data['cargos'] as $cargos) {
                                $claseSpan = $claseTexto == "si" ? "" : "text-danger";
                                echo ("<i class='fa fa-fw icon-identification'></i> <span class='" . $claseSpan . "'>" . $cargos . '</span><br>');
                            }
                        }
                        ?>
                    </td>
                    <td>
                        <input type="hidden" name="id" class="id" value="<?php echo $data['user_id']; ?>">
                        <a href="Historico" class="<?php echo ($class_result); ?>" onclick="return false;"
                            title="No se puede asignar porque ya aprobó el curso" style="color: red;"><i
                                class="fa fa-check"></i>
                            Aprobado</a>
                    </td>
                </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='7'>No hay usuarios aprobados.</td></tr>";
        }
        ?>
    </tbody>
</table>