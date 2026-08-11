<?php include('src/seguridad.php'); ?>
<?php include('controllers/rep_general.php'); ?>
<?php
header('Content-type: application/vnd.ms-excel;charset=utf-8');
header('Content-Disposition: attachment; filename=ReporteGeneral.xls');
$total = intval($canCursos[0]["total"]) + intval($canCursos[1]["total"]) + intval($canCursos[2]["total"]) + intval($canCursos[3]["total"]);
?>

<table border="1">
	<thead>
		<tr>
			<th colspan="10">TRAYECTORIA</th>
			<th colspan="<?php echo $total + 13; ?>"><?php echo strtoupper($TrayectoriasCursos[0]["charge"]); ?></th>
		<tr>
			<th rowspan="2">#</th>
			<th rowspan="2">IDENTIFICACION</th>
			<th rowspan="2">NOMBRES</th>
			<th rowspan="2">APELLIDOS</th>
			<th rowspan="2">CONCESIONARIO</th>
			<th rowspan="2">SEDE</th>
			<th rowspan="2">PAIS</th>
			<th rowspan="2">CIUDAD</th>
			<th rowspan="2">ZONA</th>
			<th rowspan="2">CARGO</th>
			<th rowspan="2">EMAIL</th>
			<th rowspan="2">CELULAR</th>
			<?php
			foreach ($canCursos as $key => $value) { ?>
				<th colspan="<?php echo count($value["courses"]) ?>"> <?php echo $value["nombre"]; ?></th>
				<th> % </th>
				<th>CANTIDAD CURSOS</th>
				<th>ASIGNADOS</th>
				<th>TOMADOS</th>
				<th>APROBADOS </th>
			<?php } ?>
			<th>TOTAL TOMADOS</th>
			<th>TOTAL ASIGNADOS</th>
			<th>TOTAL CURSOS</th>
			<th>AVANCE</th>
		<tr>
			<?php
			foreach ($canCursos as $key => $value) {
				if (count($value["courses"]) > 0) {
					foreach ($value["courses"] as $key2 => $value2) { ?>
						<th><?php echo $value2["tipo"]; ?><br>
							 <?php echo $value2["course"] ?> </th>
					<?php } ?>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
				<?php } else { ?>
					<th>0</th>
					<th>0</th>
					<th>0</th>
					<th>0</th>
					<th>0</th>
					<th>0</th>
					
					
			<?php }
			} ?>
			<td></td>
			<td></td>
			<td></td>
		</tr>
		</tr>
		</tr>
	</thead>

	<tbody>
		<?php
		foreach ($UsuariosActivos as $key => $value) { ?>
			<tr>
				<td><?php echo $key + 1; ?></td>
				<td><?php echo strtoupper($value["identification"]); ?></td>
				<td><?php echo strtoupper($value["first_name"]); ?></td>
				<td><?php echo strtoupper($value["last_name"]); ?></td>
				<td><?php echo strtoupper($value["dealer"]); ?></td>
				<td><?php echo strtoupper($value["headquarter"]); ?></td>
				<td><?php echo strtoupper($value["pais"]); ?></td>
				<td><?php echo strtoupper($value["area"]); ?></td>
				<td><?php echo strtoupper($value["zone"]); ?></td>

				<td><?php
					$totalCharges = count($value['Charges']);
					$index = 0;

					foreach ($value['Charges'] as $key => $Data_CHA) {
						echo strtoupper(' ' . $Data_CHA['charge']);
						if (++$index < $totalCharges) {
							echo ' -';
						}
					}
					?></td>
				<td><?php echo strtoupper($value["email"]); ?></td>
				<td><?php echo strtoupper($value["phone"]); ?></td>
				<?php
				$avance = 0;
				$totalTrayectoria = 0;
				$totalAsig = 0;
				$asignadosCount=0;
				$tomados =0;
				$totalTomados=0;
				foreach ($canCursos as $key2 => $value2) {
					$asignadosCount =0;
					$tomados = 0;
					foreach ($value2['courses'] as $course) {
						if(!empty($value['asignados'])){
							if (in_array($course['course_id'], $value['asignados'])) {
								$asignadosCount++; 
							}
						}
					}
					
					$totalAsig +=$asignadosCount;

					foreach ($value2['courses'] as $course) {
						$verificarCourseIds = array_column($value['verificar'], 'course_id');
						if (in_array($course['course_id'], $verificarCourseIds)) {
							foreach ($value['verificar'] as $verificacion) {
								if ($verificacion['course_id'] == $course['course_id']) {
									if ($verificacion['avgscore'] > 0 || $verificacion['asistio'] == 2) {
										$tomados++; 
									}
								}
							}
						}
					}
					
					$totalTomados += $tomados;

					if (count($value2["courses"]) > 0) {
						$totalPorcentaje = 0;
						$aprobados=0;
						$allCursos=0;

					foreach ($value2["courses"] as $key3 => $value3) {
				$aplica = ($value3['pais_id'] == '0' || strpos(',' . $value3['pais_id'] . ',', ',' . $value['paisid'] . ',') !== false);
				
				if (!$aplica) {
					echo "<td>NO APLICA</td>";
					continue; // Si no aplica, saltas este curso sin contar en promedios ni totales
				}

    $totalCursoPorcentaje = 0;
    $nota = 0;

    if (count($value["Notas"]) > 0) {
        $course_id_buscado = $value3["course_id"];
        $resultado = array_filter($value["Notas"], function ($nota) use ($course_id_buscado) {
            return $nota['course_id'] == $course_id_buscado;
        });

        $avgscore = !empty($resultado) ? round(reset($resultado)['avgscore']) : 0;
        $totalPorcentaje += $avgscore;
        $aprobados += $avgscore >= 80 ? 1 : 0;
        $totalCursoPorcentaje = $avgscore;
    }

			echo "<td>$totalCursoPorcentaje</td>";
			$allCursos++; // MOVER AQUÍ: SOLO SI APLICA
		}


						$procentaje = $allCursos > 0 ? doubleval(($aprobados*100)/$allCursos) : 0;
						$avance += $aprobados;
						$totalTrayectoria += $allCursos;
						echo "<th>" . number_format($procentaje, 2) . "%</th>";
						echo "<td>$allCursos</td>";
						echo "<td>$asignadosCount</td>";
						echo "<td>$tomados</td>";
						echo "<td>$aprobados</td>";
					} else { ?>
						<th>0</th>
						<th>0</th>
						<th>0</th>
						<th>0</th>
						<th>0</th>
						<th>0</th>
				<?php }
				} ?>
				<td><?php echo $totalTomados ?></td>
				<td><?php echo $totalAsig ?></td>
				<td><?php echo $totalTrayectoria ?></td>

				<th><?php
					$totalAvance = $totalTrayectoria == 0 ? 0 : doubleval(($avance / $totalTrayectoria) * 100);
                    echo number_format($totalAvance,2) . "%"
					?></th>
			</tr>
		<?php }
		?>
	</tbody>
</table>
<?php die(); ?>


<table border="1">
	<thead>
		<tr>
			<th colspan="10">TRAYECTORIAS</th>
			<?php foreach ($TrayectoriasCursos as $key => $Data_TRY) { ?>
				<th colspan="9"><?php echo ($Data_TRY['charge']); ?></th>
			<?php } ?>
		</tr>
		<tr>
			<th rowspan="4">CONCESIONARIO</th>
			<th rowspan="4">SEDE</th>
			<th rowspan="4">CIUDAD</th>
			<th rowspan="4">ZONA</th>
			<th rowspan="4">APELLIDO</th>
			<th rowspan="4">NOMBRE</th>
			<th rowspan="4"><?php echo utf8_decode("IDENTIFICACIÓN"); ?></th>
			<th rowspan="4">CARGO</th>
			<th rowspan="4">EMAIL</th>
			<th rowspan="4">CELULAR</th>
			<?php $_VarCantCursos = 0; ?>
			<?php
			$td_bronce	= '';
			$td_plata	= '';
			$td_oro		= '';
			$bronce = 0;
			$plata = 0;
			$oro = 0;
			?>
			<th style="background-color: red" rowspan="3" colspan="2">Total Junior <?php echo $canCursos['JUNIOR']; ?></th>
			<th style="background-color: blue" rowspan="3" colspan="2">Total Senior <?php echo $canCursos['SENIOR']; ?></th>
			<th style="background-color: gray" rowspan="3" colspan="2">Total Master <?php echo $canCursos['MASTER']; ?></th>
			<th style="background-color: green" rowspan="3" colspan="2">Total Comun <?php echo $canCursos['COMUN']; ?></th>
			<th rowspan="3">TOTAL CURSOS <?php echo $canCursos['JUNIOR'] + $canCursos['SENIOR'] + $canCursos['MASTER'] + $canCursos['COMUN'] ?></th>
		</tr>
		<tr>

		</tr>
		<tr>

		</tr>
		<tr>
			<?php
			echo "$td_bronce <th style='background-color: red'>Tomados</th><th style='background-color: red'>%</th>";
			echo "$td_plata <th style='background-color: blue'>Tomados</th><th style='background-color: blue'>%</th>";
			echo "$td_oro <th style='background-color: gray'>Tomados</th><th style='background-color: gray'>%</th>";
			echo "$td_oro <th style='background-color: green'>Tomados</th><th style='background-color: green'>%</th>";
			?>
			<th>
				<table>
					<tr>
						<td>Cantidad</td>
						<td>Avance</td>
					</tr>
				</table>
			</th>
		</tr>
	</thead>
	<tbody>
		<?php
		$cant_bronce_tota = 0;
		$cant_plata_tota = 0;
		$cant_oro_tota = 0;

		$porcent_bronce_total = 0;
		$porcent_plata_total = 0;
		$porcent_oro_total = 0;
		foreach ($UsuariosActivos as $key => $Data_USR) { ?>
			<tr>
				<td><?php echo utf8_decode($Data_USR['dealer']); ?></td>
				<td><?php echo utf8_decode($Data_USR['headquarter']); ?></td>
				<td><?php echo utf8_decode($Data_USR['area']); ?></td>
				<td><?php echo utf8_decode($Data_USR['zone']); ?></td>
				<td><?php echo utf8_decode($Data_USR['last_name']); ?></td>
				<td><?php echo utf8_decode($Data_USR['first_name']); ?></td>
				<td><?php echo utf8_decode($Data_USR['identification']); ?></td>
				<td><?php
					$_VarCantPass = 0;
					foreach ($Data_USR['Charges'] as $key => $Data_CHA) {
						echo ('- ' . $Data_CHA['charge'] . ' ');
					} ?></td>
				<td><?php echo utf8_decode($Data_USR['email']); ?></td>
				<td><?php echo utf8_decode($Data_USR['phone']); ?></td>
				<?php

				foreach ($TrayectoriasCursos as $key => $Data_TRY) {
					$ValTra = false;
					foreach ($Data_USR['Charges'] as $key => $Data_CHA) {
						if ($Data_CHA['charge_id'] == $Data_TRY['charge_id']) {
							$ValTra = true;
						}
					}
				?>
					<?php
					$td_bronce	= '';
					$td_plata	= '';
					$td_oro		= '';
					$cant_bronce = 0;
					$cant_plata = 0;
					$cant_oro = 0;
					$echos_bronce = 0;
					$echos_plata = 0;
					$echos_oro = 0;

					echo "$td_bronce <th>$echos_bronce</th><th>" . round(0, 2) . "%</th>";
					echo "$td_plata <th>$echos_plata</th><th>" . round(0, 2) . "%</th>";
					echo "$td_oro <th>$echos_oro</th><th>" . round(0, 2) . "%</th>";
					echo "$td_oro <th>$echos_oro</th><th>" . round(0, 2) . "%</th>";
					?>
				<?php } ?>
				<td>
					<table border="1">
						<tr>
							<td><?php echo utf8_decode($echos_bronce + $echos_plata + $echos_oro); ?></td>
							<td><?php if ($echos_bronce > 0 || $echos_plata > 0 || $echos_oro > 0) {
									echo (round(number_format((($echos_bronce + $echos_plata + $echos_oro) / ($cant_bronce + $cant_plata + $cant_oro)) * 100, 2)));
								} else {
									echo '0';
								}  ?> %</td>
						</tr>
					</table>
				</td>
			</tr>
		<?php } ?>
		<tr style="text-align: center;">
			<td colspan="<?php echo ($cant_bronce + 10) ?>"><?php echo count($UsuariosActivos); ?></td>
			<td style="background-color: yellow"><?php echo $cant_bronce_tota ?></td>
			<td style="background-color: yellow"><?php if ($porcent_bronce_total > 0) {
														echo round($porcent_bronce_total / count($UsuariosActivos), 2);
													} else {
														echo ("0");
													} ?>%</td>
			<td colspan="<?php echo ($cant_plata) ?>"></td>
			<td style="background-color: yellow"><?php echo $cant_plata_tota ?></td>
			<td style="background-color: yellow"><?php if ($porcent_plata_total > 0) {
														echo round($porcent_plata_total / count($UsuariosActivos), 2);
													} else {
														echo ("0");
													} ?>%</td>
			<td colspan="<?php echo ($cant_oro) ?>"></td>
			<td style="background-color: yellow"><?php echo $cant_oro_tota ?></td>
			<td style="background-color: yellow"><?php if ($porcent_oro_total > 0) {
														echo round($porcent_oro_total / count($UsuariosActivos), 2);
													} else {
														echo ("0");
													}  ?>%</td>
		</tr>
	<tbody>
</table>