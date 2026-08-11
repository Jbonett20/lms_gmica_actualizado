<!-- Products table -->
<table id="TableData" class="display table table-striped table-bordered table-condensed table-primary table-vertical-center js-table-sortable">
	<thead>
		<tr>
			<th style="width: 1%;" class="center lang" key="C&oacute;digo">C&oacute;digo</th>
			<th class="lang" key="Nombre">Nombre</th>
			<th style="width: 1%;" class="center lang" key="Tipo">Tipo</th>
			<th class="center lang" key="Nivel">Nivel</th>
			<th class="center lang" key="Fecha">Fecha</th>
			<th class="center lang" key="Resultado">Resultado</th>
			<th class="center lang" key="Certificado" style="width: 100px;">Certificado</th>
		</tr>
	</thead>
	<tbody>
		<?php 
		$var_CantNotas = 0;
		$var_SumNotas = 0;
		$var_PromNotas = 0;
		foreach ($registros_tray as $key => $Data_Traysel) { 
			$var_CantNotas++;
			$var_SumNotas = $var_SumNotas + $Data_Traysel['score'];
			?>
		<tr class="selectable">
			<td class="important center"><?php echo $Data_Traysel['newcode']; ?></td>
			<td class=""><strong><?php echo $Data_Traysel['course']; ?></strong></td>
			<td class="center"><?php echo $Data_Traysel['type']; ?></td>
			<td class="center">
				<?php if($Data_Traysel['level_id']=="4"){ ?>
					<img src="../assets/images/distinciones/comun.png" style="width: 30px;" alt="Bronce"><br><span class="text-warning lang" key="Común" style="font-size: 10px;">Común</span>
				<?php }elseif($Data_Traysel['level_id']=="3"){ ?>
					<img src="../assets/images/distinciones/junior.png" style="width: 30px;" alt="Bronce"><br><span class="text-warning lang" key="Junior" style="font-size: 10px;">Junior</span>
				<?php }elseif($Data_Traysel['level_id']=="2"){ ?>
					<img src="../assets/images/distinciones/senior.png" style="width: 30px;" alt="Plata"><br><span class="text-default lang" key="Senior" style="font-size: 10px;">Senior</span>
				<?php }elseif($Data_Traysel['level_id']=="1"){ ?>
					<img src="../assets/images/distinciones/master.png" style="width: 30px;" alt="Oro"><br><span class="text-primary lang" key="Master" style="font-size: 10px;">Master</span>
				<?php } ?>
			</td>
			<td><?php echo($Data_Traysel['date_creation']);//$Data_Traysel['date_creation']; ?></td>
			<td class="center">
				<?php if($Data_Traysel['score'] >= 80){ ?>
					<strong class="text-success" style="font-size: 20px;"><?php echo round($Data_Traysel['score'],0); ?>  </strong><span class="btn-action glyphicons thumbs_up btn-success"><i></i></span>
				<?php }else{ ?>
					<strong class="text-danger" style="font-size: 20px;"><?php echo round($Data_Traysel['score'],0); ?>  </strong><span class="btn-action glyphicons thumbs_down btn-danger"><i></i></span>
				<?php } ?>
			</td>
			<td class="center">
				<?php if($Data_Traysel['score'] >= 80){ ?>
					<a href="certificado.php?course_id=<?php echo $Data_Traysel['course_id']; ?>&date=<?php echo $Data_Traysel['date_creation']; ?>&user_id=<?php echo $_GET['id']; ?>" target="_blank" class="btn-action glyphicons certificate btn-info"><i></i></a>
					<?php } ?>
			</td>
		</tr>
		<?php } 
		if($var_SumNotas>0){
			$var_PromNotas = round($var_SumNotas / $var_CantNotas,0);
		}
		?>
		<input type="hidden" value="<?php echo($var_PromNotas); ?>" name="PromedioNotas<?php echo($idCharge_Tray); ?>" id="PromedioNotas<?php echo($idCharge_Tray); ?>">
	</tbody>
</table>
<!-- // Products table END -->