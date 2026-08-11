<?php include('src/seguridad_in.php'); ?>
<!-- Products table -->
<table id="TableData" class="display table table-striped table-bordered table-condensed table-primary table-vertical-center js-table-sortable">
	<thead>
		<tr>
			<th style="width: 1%;" class="center lang" key="C&oacute;digo">C&oacute;digo</th>
			<th class="center lang" key="NOMBRE">Nombre</th>
			<th class="center lang" key="Puntaje">Puntaje</th>
			<th style="width: 1%;" class="center lang" key="Tipo">Tipo</th>
			<th class="center lang" key="Fecha">Fecha</th>
			<th class="center lang" key="Resultado">Resultado</th>
			<th class="center lang" key="CERTIFICADO" style="width: 100px;">Certificado</th>
		</tr>
	</thead>
	<tbody>
		<?php if(isset($registros_sintr)){
			foreach ($registros_sintr as $key => $Data_Sintra) { ?>
		<tr class="selectable">
			<td class="important center" style="color: #848080"><?php echo $Data_Sintra['newcode']; ?></td>
			<td class="center"><strong><?php echo $Data_Sintra['course']; ?></td><td class="center"></strong><?php echo round($Data_Sintra['score'],0); ?></td>
			<td style="width: 10%;" class="center"><?php echo($Data_Sintra['type']);//$Data_Traysel['date_creation']; ?></td>
			<td class="center"><?php echo($Data_Sintra['date_creation']);//$Data_Traysel['date_creation']; ?></td>
			<td class="center">
				<?php if($Data_Sintra['score'] >= 75){ ?>
					<span class="btn-action glyphicons thumbs_up btn-success"><i></i></span>
				<?php }else{ ?>
					<span class="btn-action glyphicons thumbs_down btn-danger"><i></i></span>
				<?php } ?>
			</td>
			<td class="center">
				<?php if($Data_Sintra['score'] >= 80){ ?>
					<a href="certificado.php?course_id=<?php echo $Data_Sintra['course_id']; ?>&user_id=<?php echo $_GET['id']; ?>&date=<?php echo $Data_Sintra['date_creation']; ?>" class="btn-action glyphicons certificate btn-info" target="_blank"><i></i></a>
					<?php } ?>
			</td>
		</tr>
		<?php } } ?>
	</tbody>
</table>

