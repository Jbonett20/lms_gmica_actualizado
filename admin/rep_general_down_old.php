<?php include('src/seguridad.php'); ?>
<?php include('controllers/rep_general.php'); ?>
<?php
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=ReporteGeneral.xls"); 
?> 
<table border="1">
    <thead>
    	<tr>
            <th style="background-color: #08808f" colspan="10">INFORMACION PERSONAL, TRAYECTORIAS</th>
			
            <?php foreach ($TrayectoriasCursos as $key => $Data_TRY) { ?>
            
	            <th style="background-color: #A4A4A4" colspan="15">NIVELES, <?php echo($Data_TRY['charge']); ?></th>
	       	<?php } ?>
        </tr>
        <tr>
            <th style="background-color: #08808f" rowspan="4">EMPRESA</th>
            <th style="background-color: #08808f" rowspan="4">SEDE</th>
            <th style="background-color: #08808f" rowspan="4">CIUDAD</th>
            <th style="background-color: #08808f" rowspan="4">ZONA</th>
            <th style="background-color: #08808f" rowspan="4">APELLIDO</th>
            <th style="background-color: #08808f" rowspan="4">NOMBRE</th>
            <th style="background-color: #08808f" rowspan="4"><?php echo utf8_decode("IDENTIFICACIÓN"); ?></th>
            <th style="background-color: #08808f" rowspan="4">TRAYECTORIA</th>
            <th style="background-color: #08808f" rowspan="4">EMAIL</th>
            <th style="background-color: #08808f" rowspan="4">CELULAR</th>
            <?php $_VarCantCursos = 0; ?>
            <?php $_VarCantCursosT = 0; ?>
            <?php
			
			$td_bronce	= '';
			$td_plata	= '';
			$td_oro		= '';
			$td_transversal	= '';
            $bronce = 0;
			$plata = 0;
			$oro = 0;
			$transversal = 0;
            foreach ($TrayectoriasCursos as $key => $Data_TRY) { ?>
            <?php 
            	// echo "<pre>";;
            	// print_r($Data_TRY);
				// echo "</pre>";
				// die();
				if( !isset($Data_TRY['Cursos']) ){$Data_TRY['Cursos'] = array();}
            	?>
            	<?php foreach ($Data_TRY['Cursos'] as $key => $Data_CUR) { ?>
            		<?php 	if( $Data_CUR['level'] == 'BASICO' ){ $bronce++; $_VarCantCursos++;}
            				if( $Data_CUR['level'] == 'INTERMEDIO' ){ $plata++; $_VarCantCursos++;}
            				if( $Data_CUR['level'] == 'AVANZADO' ){ $oro++; $_VarCantCursos++;}
            				if( $Data_CUR['level'] == 'CURSOS LIBRES' ){ $transversal++; $_VarCantCursosT++;}?>
        			<!-- <th><?php echo($Data_CUR['level']); ?></th> -->		
        		<?php } ?>
				 
	       	<?php } ?>
	       	<th style="background-color: #399dbd; color: white;" colspan="<?php echo $bronce ?>">BASICO</th>
			<th style="background-color: #399dbd; color: white;" rowspan="3" colspan="<?php echo $bronce == 0 ? 1 : 2 ;  ?>">TOTAL BASICO <?php echo $bronce ?></th>
			<th style="background-color: #006488; color: white;" colspan="<?php echo $plata ?>">INTERMEDIO</th>
			<th style="background-color: #006488; color: white;" rowspan="3" colspan="<?php echo $plata == 0 ? 1 : 2 ;  ?>">TOTAL INTERMEDIO <?php echo $plata ?></th>
			<th style="background-color: #092444; color: white;" colspan="<?php echo $oro ?>">AVAVANZADO</th>
			<th style="background-color: #092444; color: white;" rowspan="3" colspan="<?php echo $oro == 0 ? 1 : 2 ;  ?>">TOTAL AVANZADO <?php echo $oro ?></th>
			<th style="background-color: #81F79F;" rowspan="3">TOTAL CURSOS <?php echo utf8_decode($_VarCantCursos); ?></th>
	            	
	       	<!-------------------------------------- TRANSVERSAL------------------------------------------>
	       	<th style="background-color: #c89112" colspan="<?php echo $transversal ?>">CUSOS LIBRES</th>
	       	<th style="background-color: #c89112" rowspan="3" colspan="2" >CUSOS LIBRES <?php echo $transversal ?></th>
	       	<th rowspan="3">TOTAL CURSOS <?php echo utf8_decode($_VarCantCursosT); ?></th>      
        </tr>
        <tr>
	       	<?php foreach ($TrayectoriasCursos as $key => $Data_TRY) { ?>
            	<?php
            		$td_bronce	= '';
            		$td_plata	= '';
            		$td_oro		= '';
					$td_transversal	= '';
					if(!isset($Data_TRY['Cursos'])){$Data_TRY['Cursos'] = array();}
            		foreach ($Data_TRY['Cursos'] as $key4 => $Data_CUR) {
            			if( $Data_CUR['level'] == 'BASICO' ){ $td_bronce .= '<th style="background-color: #399dbd; color: white;">'.utf8_decode( utf8_encode($Data_CUR['course']) ).'</th>';}
            			if( $Data_CUR['level'] == 'INTERMEDIO' ){ $td_plata .= '<th style="background-color: #006488; color: white;">'.utf8_decode( utf8_encode($Data_CUR['course']) ).'</th>';}
            			if( $Data_CUR['level'] == 'AVANZADO' ){ $td_oro .= '<th style="background-color: #092444; color: white;">'.utf8_decode( utf8_encode($Data_CUR['course']) ).'</th>';}
            			if( $Data_CUR['level'] == 'CURSOS LIBRES' ){ $td_transversal .= '<th style="background-color: #c89112">'.utf8_decode( utf8_encode($Data_CUR['course']) ).'</th>';}
            		?>
            	<?php } ?>
	       	<?php }
		       	echo $td_bronce  			== '' ? '<th style="background-color: #399dbd; color: white;"></th>' : $td_bronce;
		       	echo $td_plata  			== '' ? '<th style="background-color: #006488; color: white;"></th>' : $td_plata;
		       	echo $td_oro  				== '' ? '<th style="background-color: #092444; color: white;"></th>' : $td_oro;
		        echo $td_transversal  		== '' ? '<th style="background-color: #c89112"></th>' : $td_transversal;
	       	?>
        </tr>
        <tr>
	       	<?php foreach ($TrayectoriasCursos as $key => $Data_TRY) { ?>
            	<?php
            		$td_bronce	= '';
            		$td_plata	= '';
            		$td_oro		= '';
            		$td_transversal = '';

					if(!isset($Data_TRY['Cursos'])){$Data_TRY['Cursos'] = array();}
            		foreach ($Data_TRY['Cursos'] as $key4 => $Data_CUR) {
            			if( $Data_CUR['level'] == 'BASICO' ){ $td_bronce .= '<th style="background-color: #399dbd; color: white;">'.utf8_decode( utf8_encode($Data_CUR['type'])).'</th>';}
            			if( $Data_CUR['level'] == 'INTERMEDIO' ){ $td_plata .= '<th style="background-color: #006488; color: white;">'.utf8_decode( utf8_encode($Data_CUR['type'])).'</th>';}
            			if( $Data_CUR['level'] == 'AVANZADO' ){ $td_oro .= '<th style="background-color: #092444; color: white;">'.utf8_decode( utf8_encode($Data_CUR['type'])).'</th>';}
            			if( $Data_CUR['level'] == 'CURSOS LIBRES' ){ $td_transversal .= '<th style="background-color: #c89112">'.utf8_decode( utf8_encode($Data_CUR['type'])).'</th>';}
            		?>
            	<?php } ?>
	       	<?php }
		       	echo $td_bronce  			== '' ? '<th style="background-color: #399dbd; color: white;"></th>' : $td_bronce;
		       	echo $td_plata  			== '' ? '<th style="background-color: #006488; color: white;"></th>' : $td_plata;
		       	echo $td_oro  				== '' ? '<th style="background-color: #092444; color: white;"></th>' : $td_oro;
		        echo $td_transversal  		== '' ? '<th style="background-color: #c89112"></th>' : $td_transversal;
	       	?>
        </tr>
        <tr>
            <?php foreach ($TrayectoriasCursos as $key => $Data_TRY) { ?>
            	<?php
            		$td_bronce	= '';
            		$td_plata	= '';
            		$td_oro		= '';
					$td_transversal = '';
				if(!isset($Data_TRY['Cursos'])){$Data_TRY['Cursos'] = array();}
            	foreach ($Data_TRY['Cursos'] as $key5 => $Data_CUR) {
            			if( $Data_CUR['level'] == 'BASICO' ){ $td_bronce .= '<th style="background-color: #399dbd; color: white;">'.utf8_decode( utf8_encode($Data_CUR['newcode'])).' NOTA</th>';}
            			if( $Data_CUR['level'] == 'INTERMEDIO' ){ $td_plata .= '<th style="background-color: #006488; color: white;">'.utf8_decode( utf8_encode($Data_CUR['newcode'])).' NOTA</th>';}
            			if( $Data_CUR['level'] == 'AVANZADO' ){	$td_oro .= '<th style="background-color: #8b8b8b">'.utf8_decode( utf8_encode($Data_CUR['newcode'])).' NOTA</th>';}
            			if( $Data_CUR['level'] == 'CURSOS LIBRES' ){ $td_transversal .= '<th style="background-color: #c89112">'.utf8_decode( utf8_encode($Data_CUR['newcode'])).' NOTA</th>';}
            		?>
            	<?php } ?>
			   <?php }
			   	$td_bronce  		== '' ? '<th style="background-color: #399dbd; color: white;"></th>' : $td_bronce;
			   	$td_plata  			== '' ? '<th style="background-color: #006488; color: white;"></th>' : $td_plata;
			   	$td_oro  			== '' ? '<th style="background-color: #092444; color: white;"></th>' : $td_oro;
				$td_transversal  	== '' ? '<th style="background-color: #c89112"></th>' : $td_transversal;      
		       	echo "$td_bronce <th style='background-color: #399dbd; color: white;'>Curso Aprobado</th><th style='background-color: #399dbd; color: white;'>%</th>";
		       	echo "$td_plata <th style='background-color: #006488; color: white;'>Curso Aprobado</th><th style='background-color: #006488; color: white;'>%</th>";
		       	echo "$td_oro <th style='background-color: #092444; color: white;'>Curso Aprobado</th><th style='background-color: #092444; color: white;'>%</th>";
		       	//echo "$td_transversal <th style='background-color: #c89112'>Tomados4</th><th style='background-color: #8b8b8b'>%</th>";    	
	       	?>
	       	<th>
	       		<table>
		       		<tr>
		       			<td style="background-color: #81F79F;">Cantidad</td>
		       			<td style="background-color: #81F79F;">Avance</td>
		       		</tr> 		
		       	</table>
			</th>
	       		<?php  echo "$td_transversal <th style='background-color: #c89112'>Curso Aprobado</th><th style='background-color: #c89112'>%</th>"; ?> 
	       	<th>
	       		<table>
		       		<tr>
		       			<td style="background-color: #c89112">Cantidad</td>
		       			<td style="background-color: #c89112; text-align: center; vertical-align: middle;">Avance</td>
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
				$cant_transversal_tota = 0;

				$porcent_bronce_total = 0;
				$porcent_plata_total = 0;
				$porcent_oro_total = 0;
				$porcent_transversal_tota = 0;
	    foreach ($UsuariosActivos as $key => $Data_USR) { ?>
	    	<tr>
	            <td style="text-align: center; vertical-align: middle;"> <?php echo utf8_decode($Data_USR['dealer']); ?></td>
	            <td style="text-align: center; vertical-align: middle;"><?php echo utf8_decode($Data_USR['headquarter']); ?></td>
	            <td style="text-align: center; vertical-align: middle;"><?php echo utf8_decode($Data_USR['area']); ?></td>
	            <td style="text-align: center; vertical-align: middle;"><?php echo utf8_decode($Data_USR['zone']); ?></td>
	            <td style="text-align: center; vertical-align: middle;"><?php echo utf8_decode( utf8_encode($Data_USR['last_name'])); ?></td>
	            <td style="text-align: center; vertical-align: middle;"><?php echo utf8_decode( utf8_encode($Data_USR['first_name'])); ?></td>
	            <td style="text-align: center; vertical-align: middle;"><?php echo utf8_decode($Data_USR['identification']); ?></td>
	            <td style="text-align: center; vertical-align: middle;"><?php
	            $_VarCantPass = 0;
	            foreach ($Data_USR['Charges'] as $key => $Data_CHA) {
	            	echo('- '.$Data_CHA['charge'].' ');
	            }?></td>
	            <td style="text-align: center; vertical-align: middle;"><?php echo utf8_decode($Data_USR['email']); ?></td>
	            <td style="text-align: center; vertical-align: middle;"><?php echo utf8_decode($Data_USR['phone']); ?></td>
	            <?php

	            foreach ($TrayectoriasCursos as $key => $Data_TRY) {
	            	$ValTra = false;
	            	foreach ($Data_USR['Charges'] as $key => $Data_CHA) {
	            		if($Data_CHA['charge_id'] == $Data_TRY['charge_id']){
	            			$ValTra = true;
	            		}
	            	}
	            	?>
	            	<?php
		            	$td_bronce	= '';
	            		$td_plata	= '';
	            		$td_oro		= '';
	            		$td_transversal	= '';

	            		$cant_bronce = 0;
						$cant_plata = 0;
						$cant_oro = 0;
						$cant_transversal = 0;

						$echos_bronce = 0;
						$echos_plata = 0;
						$echos_oro = 0;
						$echos_transversal= 0;

		            	foreach ($Data_TRY['Cursos'] as $key3 => $Data_CUR) {
	            			$result_Vlr = '';
	            			if(isset($Data_USR['Notas'])){
	            				if($ValTra){
	            					foreach ($Data_USR['Notas'] as $key => $Data_NOT) {
			            				if($Data_NOT['course_id']==$Data_CUR['course_id']){
			            					$result_Vlr = number_format($Data_NOT['avgscore'],0);
			            				}
			            			}
	            				}
	            			}
		            		if($result_Vlr!="" && $result_Vlr>=80){
		            		 	$_VarCantPass++;
		            		 }
		            		//if( $Data_CUR['level'] == 'BASICO' ){ $cant_bronce++; if( !empty($result_Vlr) and $result_Vlr >= 80 ){ $echos_bronce++;} $td_bronce .= '<th>'.$result_Vlr.'</th>';}
							if ($Data_CUR['level'] == 'BASICO') {
								$cant_bronce++;
							
								if (empty($result_Vlr)) {
									$td_bronce .= '<th>En Proceso</th>';
								} elseif ($result_Vlr >= 80) {
									$echos_bronce++;
									$td_bronce .= '<th>'.$result_Vlr.'</th>';
								} elseif ($result_Vlr === 0 || $result_Vlr < 80 ) {
									$td_bronce .= '<th>'.$result_Vlr.'</th>';
								} 
							}
	            			//if( $Data_CUR['level'] == 'INTERMEDIO' ){ $cant_plata++; if( !empty($result_Vlr) and $result_Vlr >= 80 ){ $echos_plata++;} $td_plata .= '<th>'.$result_Vlr.'</th>';}
							if ($Data_CUR['level'] == 'INTERMEDIO') {
								$cant_plata++;
							
								if (empty($result_Vlr)) {
									$td_plata .= '<th>En Proceso</th>';
								} elseif ($result_Vlr >= 80) {
									$echos_plata++;
									$td_plata .= '<th>'.$result_Vlr.'</th>';
								} elseif ($result_Vlr === 0 || $result_Vlr < 80 ) {
									$td_plata .= '<th>'.$result_Vlr.'</th>';
								} 
							}
	            			//if( $Data_CUR['level'] == 'AVANZADO' ){ $cant_oro++; if( !empty($result_Vlr) and $result_Vlr >= 80 ){ $echos_oro++;} $td_oro .= '<th>'.$result_Vlr.'</th>';}
							if ($Data_CUR['level'] == 'AVANZADO') {
								$cant_oro++;
							
								if (empty($result_Vlr)) {
									$td_oro .= '<th>En Proceso</th>';
								} elseif ($result_Vlr >= 80) {
									$echos_oro++;
									$td_oro .= '<th>'.$result_Vlr.'</th>';
								} elseif ($result_Vlr === 0 || $result_Vlr < 80 ) {
									$td_oro .= '<th>'.$result_Vlr.'</th>';
								} 
							}
	            			//if( $Data_CUR['level'] == 'CURSOS LIBRES' ){ $cant_transversal++; if( !empty($result_Vlr) and $result_Vlr >= 80 ){ $echos_transversal++;} $td_transversal .= '<th>'.$result_Vlr.'</th>';}
							if ($Data_CUR['level'] == 'CURSOS LIBRES') {
								$cant_transversal++;
							
								if (empty($result_Vlr)) {
									$td_transversal .= '<th>En Proceso</th>';
								} elseif ($result_Vlr >= 80) {
									$echos_transversal++;
									$td_transversal .= '<th>'.$result_Vlr.'</th>';
								} elseif ($result_Vlr === 0 || $result_Vlr < 80 ) {
									$td_transversal .= '<th>'.$result_Vlr.'</th>';
								} 
							}
							
	            		}
	            		$cant_bronce_tota = $cant_bronce_tota + $echos_bronce;
						$cant_plata_tota = $cant_plata_tota + $echos_plata;
						$cant_oro_tota = $cant_oro_tota + $echos_oro;
						$cant_transversal_tota = $cant_transversal_tota + $echos_transversal;

						$porcent_bronce_total = 0;
						if($echos_bronce>0){
							$porcent_bronce_total += $echos_bronce*100/$cant_bronce;
						}
						$porcent_plata_total = 0;
						if($echos_plata>0){
							$porcent_plata_total += $echos_plata*100/$cant_plata;
						}
						$porcent_oro_total = 0;
						if($echos_oro>0){
							$porcent_oro_total += $echos_oro*100/$cant_oro;
						}
						$porcent_transversal_total = 0;
						if($echos_transversal>0){
							$porcent_transversal_total += $echos_transversal*100/$cant_transversal;
						}
		            	echo "$td_bronce <th>$echos_bronce</th><th>".round($porcent_bronce_total, 2)."%</th>";
		       			echo "$td_plata <th>$echos_plata</th><th>".round($porcent_plata_total, 2)."%</th>";
		       			echo "$td_oro <th>$echos_oro</th><th>".round($porcent_oro_total, 2)."%</th>";
						if( ($cant_bronce+ $cant_plata+ $cant_oro) > 0 ){ $porcentaje_nivel=( round( number_format( (($echos_bronce + $echos_plata +$echos_oro)/($cant_bronce + $cant_plata + $cant_oro))*100, 2))).' %';}else{ $porcentaje_nivel=0;}
						$suma_nivel = $echos_bronce + $echos_plata +$echos_oro;
		       			echo "<th>
						          <table style='width: 100%;' >
								  <tr style='height: 100%;'>
								     <th style='border:1px solid; width: 50%;'>$suma_nivel</th>
									 <th style='border:1px solid; width: 50%;'>
									 $porcentaje_nivel   
									 </th>
								  </tr>
						          </table>
							   </th>";
		       			echo "$td_transversal <th>$echos_transversal</th><th>".round($porcent_transversal_total, 2)."%</th>";		
	            	 ?>
		       	<?php } ?> 
				   <th>
						<table style='width: 100%;'>
							<tr style='height: 100%;'>
							<th style='border:1px solid; width:50%;'><?php echo utf8_decode($echos_transversal); ?></th>
								<th style='border:1px solid; width:50%;'>
									<?php
									if ($cant_transversal > 0) {
										$porcentaje = round((($echos_transversal / $cant_transversal) * 100), 2);
										echo $porcentaje . " %";
									} 
									?>
								</th>
							</tr>
						</table>
		       	    </th>
		       	<?php
				//$td_transversal = 0; // Tu valor de $td_transversal
				//$echos_transversal = 0; // Tu valor de $echos_transversal

				// Verificar si $echos_transversal es diferente de cero antes de calcular el porcentaje
				//if ($echos_transversal != 0) {
					//$porcent_transversal_total = ($td_transversal / $echos_transversal) * 100;
					//echo "<td>{$td_transversal} <th>{$echos_transversal}</th>" . round($porcent_transversal_total, 2) . "%</td>";
				//} else {
					//echo "<td>{$td_transversal} <th>{$echos_transversal}</th> </td>";
				//}
				?>    	
	        </tr>
		<?php } ?>
		 <tr style="text-align: center;">
			<td colspan="<?php echo ($cant_bronce + 10) ?>"><?php echo count($UsuariosActivos). ' ALUMNOS EN LA '; echo($Data_TRY['charge']);?></td>
			<td style="background-color: #8b8b8b"><?php echo $cant_bronce_tota ?></td>
			<td style="background-color: #8b8b8b"><?php if($porcent_bronce_total>0){ echo round($porcent_bronce_total / count($UsuariosActivos), 2); }else{ echo(""); } ?></td>
			<td colspan="<?php echo ($cant_plata) ?>"></td>
			<td style="background-color: #8b8b8b"><?php echo $cant_plata_tota ?></td>
			<td style="background-color: #8b8b8b"><?php if($porcent_plata_total>0){ echo round($porcent_plata_total / count($UsuariosActivos), 2); }else{ echo(""); } ?></td>
			<td colspan="<?php echo ($cant_oro) ?>"></td>
			<td style="background-color: #8b8b8b"><?php echo $cant_oro_tota ?></td>
			<td style="background-color: #8b8b8b"><?php if($porcent_oro_total>0){ echo round($porcent_oro_total / count($UsuariosActivos), 2); }else{ echo(""); }  ?></td>
            <td colspan="<?php echo ($cant_transversal) ?>"></td>
			<td colspan="<?php echo ($cant_plata) ?>"></td>
		    <td style="background-color: #8b8b8b"><?php echo $cant_transversal_tota ?></td>
			<td style="background-color: #8b8b8b"><?php if($porcent_transversal_total>0){ echo round($porcent_transversal_total / count($UsuariosActivos), 2); }else{ echo(""); }  ?></td> 
		</tr> 	
    <tbody>
</table>