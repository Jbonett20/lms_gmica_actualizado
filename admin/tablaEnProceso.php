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
    <strong>Alumnos en proceso</strong> 
    <p>Estos alumnos ya están participando en el curso actual, por lo tanto no es necesario volver a asignarlos.</p>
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
    <!-- // Table heading END -->
    <tbody id="tablaUsuarios">
        <?php
        $cant_usr = 0;
        if ($cantidad_usuarios > 0) {
            foreach ($usuariosEnProceso as $iID => $data) {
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
                    <td style="vertical-align: middle;"><?php echo ($cant_usr); ?></td>
                    <td style="vertical-align: middle;"><?php echo ('<img src="../assets/images/usuarios/' . $data['image'] . '" style="width: 40px;" alt="' . $data['first_name'] . ' ' . $data['last_name'] . '">'); ?>
                    </td>
                    <td style="vertical-align: middle;"><?php echo ($data['first_name'] . ' ' . $data['last_name']); ?>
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
                    <?php if (isset($data['notas'])) {
                        $titulo = "";
                        $class_result = "text-danger";
                        $fa_result = "fa-thumbs-down";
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
                    <td style="vertical-align: middle;"><?php if (isset($data['notas'])) { ?>
                            <a href="Historico" class="<?php echo ($class_result); ?>" onclick="return false;"
                                title="<?php echo "Sesión: " . $_GET['schedule_id'] . "\n" . $titulo; ?>" style="color: orange;"><i
                                    class="fa <?php echo ($fa_result); ?>"></i>
                                En Proceso!!</a><br>
                        <?php } ?>
                        <?php echo ($data['identification']); ?>
                    </td>
                    <td style="vertical-align: middle;"><?php echo ($data['headquarter']); ?></td>
                    <td <?php if ($datoSchedule['area'] != $data['area']) { ?> style="color: red; vertical-align: middle;"
                        <?php } else { ?>style="color: green; vertical-align: middle;" <?php } ?>><?php echo ($data['area']); ?></td>
                    <td style="vertical-align: middle;">
                        <div style="display: flex;
                                    flex-direction: column;
                                    align-items: start;
                                    justify-content: center;"><?php
                                                                foreach ($data['cargos'] as $iID => $cargos) {
                                                                    $claseSpan = $claseTexto == "si" ? "" : "text-danger";
                                                                    echo (" <span class='" . $claseSpan . "'><i class='fa fa-fw icon-identification'></i> " . $cargos . '</span>');
                                                                }
                                                                ?>
                        </div>
                    </td>
                    <td style="vertical-align: middle;">
                        <input type="hidden" name="id" class="id" value="<?php echo $data['user_id']; ?>">
                        <a href="Historico" class="<?php echo ($class_result); ?>" onclick="return false;"
                            title="No se puede asignar esta en proceso" style="color: red;"><i class="fa fa-check"></i>
                            En Proceso</a>
                    </td>
                </tr>
        <?php }
        } ?>
    </tbody>
</table>