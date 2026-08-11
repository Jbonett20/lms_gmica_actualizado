<?php
if (isset($_GET['opcn'])) {
	include_once('models/modulos.php');
	$cargos_Class = new Cargos();
	if (isset($_GET['id'])) {
		//consultas individuales
		$registroConfiguracion = $cargos_Class->consultaRegistro($_GET['id']);
		$curso_modulo = $cargos_Class->consultaModulo($_GET['id']);
		$listadosCursos = $cargos_Class->consultaCursos('');
	} else {
		$registroConfiguracion['nombre_lista'] = "";
		$listadosCursos = $cargos_Class->consultaCursos('');
	}
} else if (isset($_POST['opcn'])) {
	//operaciones con los datos
	include_once('../models/modulos.php');
	$cargos_Class = new Cargos();
	if ($_POST['opcn'] == "crear") {
		$resultado = $cargos_Class->Crearcargos($_POST['module'], '', $_POST['course_id'], $_POST['minimum_obtain'], $_POST['type'], $_POST['duration_time']);
		if ($resultado > 0) {
			echo ('{"resultado":"SI"}');
		} else {
			echo ('{"resultado":"NO"}');
		}
	} elseif ($_POST['opcn'] == "editar") {
		$resultado = $cargos_Class->Actualizarcargos($_POST['idElemento'], $_POST['module'], $_POST['status_id'], '', $_POST['course_id'], $_POST['minimum_obtain'], $_POST['type'], $_POST['duration_time']);
		echo ('{"resultado":"SI"}');
	}
} else if (isset($_GET['action']) && ($_GET['action'] == "getElementsAjax")) {
	//consultas cargos
	// SQL limit
	$sLimit = '';
	if (isset($_GET['iDisplayStart']) && $_GET['iDisplayLength'] != '-1') {
		$sLimit = 'LIMIT ' . (int)$_GET['iDisplayStart'] . ', ' . (int)$_GET['iDisplayLength'];
	}
	$sOrder = ' ORDER BY z.course';
	if (isset($_GET['iSortCol_0'])) {
		if ($_GET['iSortCol_0'] == '0') {
			$sOrder = ' ORDER BY z.newcode, z.course ' . $_GET['sSortDir_0'];
		} elseif ($_GET['iSortCol_0'] == '1') {
			$sOrder = ' ORDER BY c.module ' . $_GET['sSortDir_0'];
		} elseif ($_GET['iSortCol_0'] == '2') {
			$sOrder = ' ORDER BY c.type ' . $_GET['sSortDir_0'];
		}/*elseif($_GET['iSortCol_0']=='3'){
    		$sOrder = ' ORDER BY c.code '.$_GET['sSortDir_0'];
    	}*/ elseif ($_GET['iSortCol_0'] == '4') {
			$sOrder = ' ORDER BY c.duration_time ' . $_GET['sSortDir_0'];
		} elseif ($_GET['iSortCol_0'] == '5') {
			$sOrder = ' ORDER BY c.minimum_obtain ' . $_GET['sSortDir_0'];
		} elseif ($_GET['iSortCol_0'] == '6') {
			$sOrder = ' ORDER BY s.first_name, s.last_name ' . $_GET['sSortDir_0'];
		} elseif ($_GET['iSortCol_0'] == '7') {
			$sOrder = ' ORDER BY c.date_edition ' . $_GET['sSortDir_0'];
		} else {
			$sOrder = ' ORDER BY c.status_id ' . $_GET['sSortDir_0'];
		}
	}
	$sWhere = '';
	if (isset($_GET['sSearch']) && $_GET['sSearch'] != '') {
		$sWhere = $_GET['sSearch'];
	}
	include_once('../models/modulos.php');
	$cargos_Class = new Cargos();
	$datosConfiguracion = $cargos_Class->consultaDatoscargos($sWhere, $sOrder, $sLimit);
	$cantidad_datos = $cargos_Class->consultaCantidadFull($sWhere, $sOrder, $sLimit);

	$output = array(
		'sEcho' => intval($_GET['sEcho']),
		'iTotalRecords' => count($datosConfiguracion),
		'iTotalDisplayRecords' => $cantidad_datos,
		'aaData' => array()
	);
	session_start();
	foreach ($datosConfiguracion as $iID => $aInfo) {
		if ($aInfo['status_id'] == 1) {
			$val_estado = '<div style="text-align: center;"><span style="text-align: center; background-color: #609450;" class="label label-success">Activo</span></div>';
		} elseif ($aInfo['status_id'] == 2) {
			$val_estado = '<div style="text-align: center;"><span style="text-align: center; background-color: #BD272C;" class="label label-danger">Inactivo</span></div>';
		} else {
			$val_estado = '<div style="text-align: center;"><span style="text-align: center; background-color: #BD272C;" class="label label-important">Error</span></div>';
		}
		$val_porcentaje = '<div style="text-align: center;">';

		if (!isset($aInfo['total_porcentaje']) || $aInfo['total_porcentaje'] === null || $aInfo['total_porcentaje'] === '') {
			$val_porcentaje .= '<span style="text-align: center; background-color: #f0ad4e;" class="label label-warning">Sin actividades</span>';
		} else {
			$val_porcentaje .= '<span style="text-align: center; background-color: ' .
				($aInfo['total_porcentaje'] == 100 ? '#609450' : '#BD272C') .
				';" class="label ' .
				($aInfo['total_porcentaje'] == 100 ? 'label-success' : 'label-important') . '">' .
				$aInfo['total_porcentaje'] . '%</span>';
		}

		$val_porcentaje .= '</div>';
		$valOpciones = '';
		if ($_SESSION['max_rol'] >= 5) {
			$valOpciones = '<div style="text-align: center;"><a href="op_modulo.php?opcn=editar&id=' . $aInfo['module_id'] . '" style="text-align: center; background-color: #609450; margin-bottom: 2px;"" class="label label-success"><i class="fa fa-pencil" style="color:white"></i></a></div>';

			if ($aInfo['type'] != 'WBT') {
				$valOpciones .= '<div style="text-align: center;"><a href="ac_modulo.php?opcn=editar&id=' . $aInfo['module_id'] . '" style="text-align: center; background-color: #a09d99;" class="label label-success"><i class="fa fa-files-o" style="color:white"></i></a></div>';
			}
		}
		$aItem = array(
			'<span style="display: block; text-align: center;">' . $aInfo['newcodec'] . ' ' . $aInfo['course'] . '</span>',
			'<span style="display: block; text-align: center;">' . $aInfo['newcode'] . ' ' . $aInfo['module'] . '</span>',
			'<span style="display: block; text-align: center;">' . $aInfo['type'] . '</span>',
			//$aInfo['code'],
			'<span style="display: block; text-align: center;">' . $aInfo['duration_time'] . '</span>',
			'<span style="display: block; text-align: center;">' . $aInfo['minimum_obtain'] . '</span>',
			'<span style="display: block; text-align: center;">' . $aInfo['nom_edita'] . ' ' . $aInfo['ape_edita'] . '</span>',
			'<span style="display: block; text-align: center;">' . $aInfo['date_edition'] . '</span>',
			$val_porcentaje,
			$val_estado,
			$valOpciones,
			'DT_RowId' => $aInfo['module_id']
		);
		$output['aaData'][] = $aItem;
	}
	echo json_encode($output);
} else {
	include_once('models/modulos.php');
	$cargos_Class = new Cargos();
	$cantidad_datos = $cargos_Class->consultaCantidad();
	$listadosCursos = $cargos_Class->consultaCursos('');
}
unset($cargos_Class);
