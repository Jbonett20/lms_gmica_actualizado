<?php
class Cargos
{

	function RegistrarNota($Nota, $Modulo_id)
	{
		session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$DataBase_Log = new Database();
		$approval = 'NO';
		if ($Nota >= 80) {
			$approval = 'SI';
		} else {
			$approval = 'NO';
		}
		$insertSQL_EE = "INSERT INTO ludus_modules_results_usr (score,user_id,module_id,approval,file,date_creation,status_id,creator,invitation_id)
		VALUES ('$Nota','$idQuien','$Modulo_id','$approval','','$NOW_data','1','$idQuien',0)";
		$resultado = $DataBase_Log->SQL_Insert($insertSQL_EE);
		unset($DataBase_Log);
		return $resultado;
	}

	function crearCurso($course, $description, $prerequisites, $type, $specialty_id, $target, $pais_id, $certificado, $cursosCertificados, $homologar_curso)
	{
		session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$DataBase_Log = new Database();
		$resId = 217;
		if (is_array($pais_id)) {
			$pais_id = implode(",", $pais_id);
		}

		$homologar_curso_sql = "NULL";
		if (!empty($homologar_curso)) {
			$homologar_curso = (int)$homologar_curso;
			$SqlCheckHom = "SELECT course_id FROM ludus_courses WHERE course_id = $homologar_curso";
			$homologarExiste = $DataBase_Log->SQL_SelectRows($SqlCheckHom);
			if (!empty($homologarExiste)) {
				$homologar_curso_sql = "$homologar_curso";
			}
		}

		$insertSQL_EE = "INSERT INTO ludus_courses (course,status_id,creator,editor,date_creation,date_edition,description,prerequisites,type,image,specialty_id,target,pais_id, certificado, cursoscertificados,homologar_curso_id)
									VALUES
									('$course','2','$idQuien','$idQuien','$NOW_data','$NOW_data','$description','$prerequisites','$type','default.png','$specialty_id','$target', '$pais_id' ,$certificado, '$cursosCertificados', $homologar_curso_sql)";
		$resultado = $DataBase_Log->SQL_Insert($insertSQL_EE);
		$newcode = $type . $resultado;
		$listaCursoscertificados = empty($cursosCertificados) ? $resultado : $this->unirStrings($resultado, $cursosCertificados);
		if ($resultado) {
			$updateSQL_ER = "UPDATE ludus_courses SET newcode='$newcode', cursosCertificados = '$listaCursoscertificados' WHERE course_id='$resultado' ";
			$DataBase_Log->SQL_Update($updateSQL_ER);
		}

		return $resultado;
	}

	function unirStrings($string1, $string2)
	{
		$array1 = explode(',', $string1);
		$array2 = explode(',', $string2);
		$resultadoArray = array_unique(array_merge($array1, $array2));
		return implode(',', $resultadoArray);
	}

	public static function progress_bar($course_id)
	{
		include_once('../../config/init_db.php');
		DB::$encoding = "utf8";
		$sql_progress_bar = "SELECT max(course_id), 'Una trayectoria asociada' as caso, CASE
									WHEN course_id IS NULL THEN 'NO'
									ELSE 'SI'
									END AS tiene FROM ludus_charges_courses where course_id = $course_id
									union
								SELECT  max(course_id), 'Un módulo creado' as caso, CASE
									WHEN course_id IS NULL THEN 'NO'
									ELSE 'SI'
									END AS tiene  FROM ludus_modules where course_id = $course_id;";
		// 	union
		// SELECT max(course_id), 'Preguntas de profundización' as caso, CASE
		// 	WHEN course_id IS NULL THEN 'NO'
		// 	ELSE 'SI'
		// 	END AS tiene FROM ludus_reviews_r where course_id = $course_id
		// 	union
		// SELECT max(course_id), 'Una evaluación' as caso, CASE
		// 	WHEN course_id IS NULL THEN 'NO'
		// 	ELSE 'SI'
		// 	END AS tiene  FROM ludus_reviews_courses where course_id = $course_id
		// 	union
		// SELECT max(course_id), 'Material de apoyo' as caso, CASE
		// 	WHEN course_id IS NULL THEN 'NO'
		// 	ELSE 'SI'
		// 	END AS tiene FROM ludus_course_files where course_id = $course_id
		$Rows_progress_bar = DB::query($sql_progress_bar);
		// print_r( $Rows_progress_bar );
		// die();
		$progreso = 0;
		$no_tiene = [];
		foreach ($Rows_progress_bar as $key => $value) {
			if ($value['tiene'] == 'SI') {
				$progreso += 1;
			} else {
				$no_tiene[] = $value['caso'];
			}
		}

		// *! se modifica de 5 a 3 como número top de validaciones
		if ($progreso == 2) {
			$datos_listos = ['progreso' => $progreso];
		} else {
			$datos_listos = ['progreso' => $progreso, 'datos' => $no_tiene];
		}

		return $datos_listos;
	}

	function Actualizarcargos($id, $course, $status_id, $description, $prerequisites, $type, $specialty_id, $target, $pais_id, $certificado, $cursosCertificados)
	{


		session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$DataBase_Log = new Database();

		if (is_array($pais_id)) {
			$pais_id = implode(",", $pais_id);
		}
		// Verificar programación activa
		$SqlVerifySchedule = "SELECT schedule_id FROM `ludus_schedule`  
        WHERE status_id = 1 AND course_id = $id";
		$resVerifySchedule = $DataBase_Log->SQL_SelectRows($SqlVerifySchedule);

		if (!empty($resVerifySchedule)) {
			// Bloquear si status_id intenta pasar a 2
			if ($status_id == 2) {
				return 'No permitido';
			}

			// Verificar cambio en lista de países
			$sqlPaisActual = "SELECT pais_id FROM ludus_courses WHERE course_id = $id";
			$paisActualRow = $DataBase_Log->SQL_SelectRows($sqlPaisActual);
			$paisActual = $paisActualRow['pais_id'] ?? '';

			// Convertir a arrays y ordenarlos para comparar
			$arrNuevo = array_filter(array_map('trim', explode(',', $pais_id)));
			$arrActual = array_filter(array_map('trim', explode(',', $paisActual)));
			sort($arrNuevo);
			sort($arrActual);

			// Aquí permitimos agregar países pero no quitar
			// Verificamos que todos los países actuales sigan en el nuevo arreglo
			$faltantes = array_diff($arrActual, $arrNuevo);
			if (!empty($faltantes)) {
				// Significa que se quitaron países, bloqueamos
				return 'No permitido';
			}
		}
		$listaCursoscertificados = empty($cursosCertificados) ? $id : $this->unirStrings($id, $cursosCertificados);

		$updateSQL_ER = "UPDATE ludus_courses SET course = '$course', status_id = '$status_id', editor = '$idQuien', date_edition = NOW(), description = '$description', prerequisites = '$prerequisites', type = '$type', specialty_id = '$specialty_id', target = '$target', pais_id='$pais_id', certificado = '$certificado', cursoscertificados= '$listaCursoscertificados' WHERE course_id = '$id'";
		$resultado = $DataBase_Log->SQL_Update($updateSQL_ER);
		$DataBase_Log = new Database();
		$sql = "SELECT newcode FROM ludus_courses where course_id = $id;";
		$course_id = $DataBase_Log->SQL_SelectRows($sql);
		// Si el curso fue inactivado (status_id == 2), verificamos si tiene módulos antes de inactivarlos
		if ($resultado) {
			// Verificamos si existen módulos para ese curso
			$sqlVerificarModulos = "SELECT module_id FROM ludus_modules WHERE course_id = $id";
			$modulos = $DataBase_Log->SQL_SelectRows($sqlVerificarModulos);

			// Si hay módulos, los inactivamos
			if (!empty($modulos)) {
				$sqlInactivarModulos = "UPDATE ludus_modules SET status_id = '$status_id', date_edition = NOW(), editor = '$idQuien' WHERE course_id = $id";
				$DataBase_Log->SQL_Update($sqlInactivarModulos);
			}
		}

		$res = array();
		if ($resultado) {
			$res['resultado'] = 'SI';
			$res['id'] = $course_id['newcode'];
			$res['opc'] = "editar";
		} else {
			$res['resultado'] = 'NO';
			$res['id'] = '';
			$res['opc'] = "editar";
		}

		return $res;
	}
	//eliminar prerrequisitos del curso
	function eliminar_prerrequisitos_cursoid($course_id)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$DataBase_Log = new Database();
		$sql = "DELETE FROM ludus_course_prerequisites WHERE course_id = '$course_id'";
		$DataBase_Log->SQL_Update($sql);
	}

	//Traer cursos disponibles para homologar deben ser VCT o ILT
	public  function listadoCursosHom(){
		@session_start();
		try {
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$DataBase_Log = new Database();
		$response = array();
		$sql = "SELECT DISTINCT course_id, course, type FROM ludus_courses where status_id=1 AND type IN('VCT','ILT')
		 AND course_id not IN(SELECT DISTINCT homologar_curso_id FROM ludus_courses WHERE homologar_curso_id IS NOT NULL AND status_id=1 )";
		 $datos = $DataBase_Log->SQL_SelectMultipleRows($sql);
		 $response['data'] = $datos;
		return $response;
		} catch (\Throwable $th) {
			$response['error'] = $th->getMessage();
		}
		
       
		 
	}
	// INSERT EN LA TABLA ludus_course_prerrequities
	function Prerrequisitos($idcourse, $id_prerrequisitos)
	{
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$DataBase_Log = new Database();
		$sql = "SELECT status_id FROM ludus_courses WHERE course_id = '$idcourse'";
		$estado = $DataBase_Log->SQL_SelectRows($sql);
		$estadoid = $estado['status_id'];

		if ($estadoid == 1) {
			$exists_query = "SELECT * FROM ludus_course_prerequisites WHERE course_id = '$idcourse' AND prerequisite_id ='$id_prerrequisitos'";
			$exists_result = $DataBase_Log->SQL_SelectRows($exists_query);
			if (empty($exists_result) && !empty($id_prerrequisitos) && $id_prerrequisitos != 0) {
				$insert_query = "INSERT INTO ludus_course_prerequisites (course_id, prerequisite_id)
							 VALUES ('$idcourse', '$id_prerrequisitos')";
				$resultado = $DataBase_Log->SQL_Insert($insert_query);
			} else {
				if (empty($id_prerrequisitos) || $id_prerrequisitos == 0) {
					$delete_query = "DELETE FROM ludus_course_prerequisites WHERE course_id = '$idcourse' AND prerequisite_id ='$id_prerrequisitos'";
					$resultado = $DataBase_Log->SQL_Update($delete_query);
				} else {
					$update_query = "UPDATE ludus_course_prerequisites SET prerequisite_id = '$id_prerrequisitos'
			WHERE course_id = '$idcourse'";
					$resultado = $DataBase_Log->SQL_Update($update_query);
				}
			}
			$res = array();
			if ($resultado) {
				$res['resultado'] = 'SI';
			} else {
				$res['resultado'] = 'NO';
			}
			return $res;
		} else {
			return array('resultado' => 'Curso inactivo');
		}
	}
	//Elimina todos los archvos asociados a un curso
	function eliminar_archivos_vct($course_id)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$DataBase_Log = new Database();
		$sql = "DELETE FROM ludus_courses_files WHERE course_id = '$course_id' and archivo <> '.preg';";
		$resultado = $DataBase_Log->SQL_Update($sql);
		return $resultado;
	}

	//Elimina un archivo de un curso
	function eliminar_archivo_vct($coursefile_id)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$DataBase_Log = new Database();
		$sql = "DELETE FROM ludus_courses_files WHERE coursefile_id = $coursefile_id;";
		$resultado = $DataBase_Log->SQL_Update($sql);
		return $resultado;
	}

	function eliminar_respuesta_pregunta_vct($coursefile_id)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$DataBase_Log = new Database();

		$sql = "SELECT question_id from ludus_courses_files WHERE coursefile_id = $coursefile_id";
		$res = $DataBase_Log->SQL_SelectRows($sql);
		$question_id = $res['question_id'];

		$sql = "DELETE from ludus_respuestas_preguntas_cursos WHERE question_id = $question_id";
		$resultado = $DataBase_Log->SQL_Update($sql);
		return $resultado;
	}

	function consultar_imagen_vct($coursefile_id)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$DataBase_Log = new Database();
		$sql = "SELECT CASE
						WHEN image = archivo THEN 'iguales'
						ELSE 'diferentes'
						END
						AS valida
					FROM ludus_courses_files
					where coursefile_id = $coursefile_id;";
		$resultado = $DataBase_Log->SQL_SelectRows($sql);

		return $resultado;
	}

	function Crear_archivos_vct($file, $name, $course_id, $name_file, $question_id = 0)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		if (!isset($_SESSION['idUsuario'])) {
			return false;
		} else {
			$idQuien = $_SESSION['idUsuario'];
		}
		$DataBase_Log = new Database();
		if (strpos($name, '.mp4') || strpos($name, '.mov') || strpos($name, '.avi') || strpos($name, '.mkv') || strpos($name, '.flv')) {
			$image = 'default_video.png';
			$archivo = $name;
		} else if (strpos($name, '.pdf')) {
			$image = 'default_pdf.png';
			$archivo = $name;
		} else if (strpos($name, '.preg')) {
			$image = 'default_pregunta.png';
			$archivo = substr($name, -5); // extraemos la extención .preg
			$question_id = $name_file;
			$name_file = substr($name, 0, -5); // quitamos la extención .preg
			//$archivo = $name;
		} else {
			$image = $name;
			$archivo = $name;
		}

		if ($name_file == '') {
			$name_file = substr($name, 19); // quitamos la fecha y dejamos solamente el nombre de la diapositiva
		}
		$updateSQL_ER = "INSERT INTO ludus_courses_files
								(
								file,
								name,
								image,
								archivo,
								date_creation,
								course_id,
								creador_id,
								status_id,
								question_id)
								VALUES
								(
								'$file',
								'$name_file',
								'$image',
								'$archivo',
								NOW(),
								$course_id,
								$idQuien,
								2,
								$question_id);";
		$resultado = $DataBase_Log->SQL_Insert($updateSQL_ER);
		unset($DataBase_Log);
		return $resultado;
	}

	function actualizar_archivos_vct($file, $name, $image, $archivo, $course_id, $coursefile_id)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$idQuien 		= $_SESSION['idUsuario'];
		$DataBase_Log 	= new Database();
		$idQuien 		= $_SESSION['idUsuario'];
		$image 		= $image == '' ? '' : " image 	= '$image', ";
		$archivo 		= $archivo == '' ? '' : " archivo 	= '$archivo', ";
		$updateSQL_ER 	= "UPDATE ludus_courses_files
									SET
									file 			= '$file',
									name 			= '$name',
									$image
									$archivo
									date_creation 	=  concat(CURDATE(),' ' ,CURTIME()),
									course_id 		= '$course_id',
									creador_id 		= '$idQuien'
									WHERE coursefile_id = '$coursefile_id';";
		$resultado = $DataBase_Log->SQL_Update($updateSQL_ER);
		unset($DataBase_Log);
		return $resultado;
	}

	function get_archivos_vct($course_id)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$DataBase_Log = new Database();
		$sql_select_archivos = "SELECT * FROM ludus_courses_files where course_id = $course_id order by file asc;";
		$datos_archivos = $DataBase_Log->SQL_SelectMultipleRows($sql_select_archivos);
		$sql_select_preguntas = "SELECT id, question_id, course_id, answer, result FROM ludus_respuestas_preguntas_cursos where course_id = $course_id;";
		$datos_preguntas = $DataBase_Log->SQL_SelectMultipleRows($sql_select_preguntas);
		foreach ($datos_archivos as $key => $value) {
			$value['question_id'];
			foreach ($datos_preguntas as $key2 => $value2) {
				if ($value['question_id'] == $value2['question_id']) {
					$datos_archivos[$key]['respuestas'][] = $value2;
				}
			}
		}
		// print_r($datos_archivos);
		// return;
		unset($DataBase_Log);
		return $datos_archivos;
	}

	function get_max_id_question($course_id)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		if (!isset($_SESSION['idUsuario'])) {
			return false;
		} else {
			$idQuien = $_SESSION['idUsuario'];
		}
		$DataBase_Log = new Database();
		$sql_select = "SELECT max(question_id) as question_id from ludus_courses_files;";
		$datos = $DataBase_Log->SQL_SelectRows($sql_select);
		unset($DataBase_Log);
		return $datos;
	}

	function crear_pregunta($course_id, $question)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		if (!isset($_SESSION['idUsuario'])) {
			return false;
		} else {
			$idQuien = $_SESSION['idUsuario'];
		}
		$DataBase_Log = new Database();
		$sql_select = "INSERT INTO ludus_preguntas_cursos
							(
							course_id,
							question,
							date_creation,
							creator,
							status_id)
							VALUES
							(
							$course_id,
							'$question',
							NOW(),
							$idQuien,
							1);";
		$datos = $DataBase_Log->SQL_Insert($sql_select);
		unset($DataBase_Log);
		return $datos;
	}

	function crear_respuestas($course_id, $question_id, $answer, $result)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		if (!isset($_SESSION['idUsuario'])) {
			return false;
		} else {
			$idQuien = $_SESSION['idUsuario'];
		}
		$DataBase_Log = new Database();
		$sql_select = "INSERT INTO ludus_respuestas_preguntas_cursos
										(
										question_id,
										course_id,
										answer,
										result,
										date_creation,
										creator,
										status_id)
										VALUES
										(
										$question_id,
										$course_id,
										'$answer',
										'$result',
										NOW(),
										$idQuien,
										1);";
		$datos = $DataBase_Log->SQL_Insert($sql_select);
		unset($DataBase_Log);
		return $datos;
	}

	// ELiminar las las respuestas
	function eliminar_respuestas($question_id)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		if (!isset($_SESSION['idUsuario'])) {
			return false;
		} else {
			$idQuien = $_SESSION['idUsuario'];
		}
		$DataBase_Log = new Database();
		$sql_delete = "DELETE FROM ludus_respuestas_preguntas_cursos WHERE question_id = $question_id;";
		$datos = $DataBase_Log->SQL_Update($sql_delete);
		unset($DataBase_Log);
		return $datos;
	}

	// Actualiza preguntas y respuetsas
	function update_pregunta($question_id, $name)
	{
		@session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$DataBase_Log = new Database();
		$sql_delete = "UPDATE ludus_courses_files set name = '$name'  where question_id = $question_id;";
		$datos = $DataBase_Log->SQL_Update($sql_delete);
		unset($DataBase_Log);
		return $datos;
	}

	function consultaRegistro($idRegistro)
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT *
			FROM ludus_courses c
			WHERE c.course_id = '$idRegistro' "; //LIMIT 0,20
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectRows($query_sql);
		
		// Verificar si hay un curso homologado y obtener su información
		if (isset($Rows_config['homologar_curso_id']) && !empty($Rows_config['homologar_curso_id'])) {
			$Rows_config['curso_homologado'] = $this->consultaCursoHomologado($Rows_config['homologar_curso_id']);
		}
		
		unset($DataBase_Acciones);
		return $Rows_config;
	}
	function consultaCursoHomologado($idRegistro)
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
		$query_sql = "SELECT c.course
			FROM ludus_courses c
			WHERE c.course_id = '$idRegistro' "; //LIMIT 0,20
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectRows($query_sql);
		unset($DataBase_Acciones);
		return $Rows_config;
	}


	function actualizaImagen($course_id, $imagen)
	{
		session_start();
		include_once('../../config/database.php');
		include_once('../../config/config.php');
		$idQuien = $_SESSION['idUsuario'];
		$DataBase_Log = new Database();
		$updateSQL_ER = "UPDATE ludus_courses SET image = '$imagen', editor = '$idQuien', date_edition = '$NOW_data' WHERE course_id = '$course_id'";
		$resultado = $DataBase_Log->SQL_Update($updateSQL_ER);
		return $resultado;
		unset($DataBase_Log);
	}
	function consultaEspecialidades($prof)
	{

		include_once('../config/database.php');
		include_once('../config/config.php');

		$query_sql = "SELECT c.*
						FROM ludus_specialties c
						WHERE c.status_id = 1
						ORDER BY c.specialty";
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Class);
		return $Rows_config;
	}
	function consultaChargesCurso($cursoId)
	{

		include_once('../config/database.php');
		include_once('../config/config.php');
		$DataBase_Class = new Database();
		$query_sql_charges = "SELECT c.charge_id, ch.charge
			FROM ludus_charges_courses AS c 
			INNER JOIN ludus_charges AS ch ON c.charge_id = ch.charge_id
			WHERE c.course_id = '$cursoId'";
		$Rows_charges = $DataBase_Class->SQL_SelectRows($query_sql_charges);
		unset($DataBase_Class);
		return $Rows_charges;
	}
	function consultar_level_curso($idcurso)
	{
		include_once('../config/database.php');
		include_once('../config/config.php');

		$query_sql = "SELECT c.*, lcc.level_id FROM ludus_courses AS c 
		INNER JOIN ludus_charges_courses AS lcc ON lcc.course_id = c.course_id
		WHERE c.course_id='$idcurso' GROUP BY c.course_id";

		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Class);
		if (empty($Rows_config)) {
			return '';
		}

		return $Rows_config;
	}
	//CONSULTA EL PRERREQUISITO DEL CURSO
	function curso_prerrequisito($idcurso)
	{
		include_once('../config/database.php');
		include_once('../config/config.php');

		$query_sql = "SELECT pre.prerequisite_id FROM ludus_course_prerequisites pre
		WHERE pre.course_id='$idcurso'";

		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Class);
		if (empty($Rows_config)) {
			return '';
		}

		return $Rows_config;
	}
	function trayectoria_curso($idcurso, $level)
	{
		include_once('../config/database.php');
		include_once('../config/config.php');

		$DataBase_Class = new Database();

		// Consulta para obtener los charge_id relacionados con el curso
		$query_sql_charges = "SELECT c.charge_id, ch.charge
			FROM ludus_charges_courses AS c 
			INNER JOIN ludus_charges AS ch ON c.charge_id = ch.charge_id
			WHERE c.course_id = '$idcurso'";
		$Rows_charges = $DataBase_Class->SQL_SelectMultipleRows($query_sql_charges);
		$charge_id_list = array();
		foreach ($Rows_charges as $row) {
			$charge_id_list[] = $row['charge_id'];
		}
		$charge_id_list_sql = implode(',', $charge_id_list);

		$condicion = "";
		switch ($level) {
			case 1:
				$condicion = "AND lcc.level_id = 1";
				break;
			case 2:
				$condicion = "AND lcc.level_id IN (1, 2)";
				break;
			case 3:
				$condicion = "AND lcc.level_id IN (1, 2, 3)";
				break;
			case 4:
				$condicion = "AND lcc.level_id IN (1, 2, 3, 4)";
				break;
			case 5:
				$condicion = "AND lcc.level_id IN (1, 2, 3, 4, 5)";
				break;
			default:
				$condicion = "";
				break;
		}

		$query_sql_courses = "SELECT c.*, ch.charge, lcc.level_id AS nivel,
			CASE
				WHEN lcc.level_id = 1 THEN 'NIVEL 4'
				WHEN lcc.level_id = 2 THEN 'NIVEL 3'
				WHEN lcc.level_id = 3 THEN 'NIVEL 2'
				WHEN lcc.level_id = 4 THEN 'NIVEL 1'
				ELSE 'Desconocido'
			END AS nivel_text
			FROM ludus_courses AS c
			INNER JOIN ludus_charges_courses AS lcc ON c.course_id = lcc.course_id
			INNER JOIN ludus_charges AS ch ON lcc.charge_id = ch.charge_id
			WHERE lcc.charge_id IN ($charge_id_list_sql) AND c.course_id != '$idcurso' $condicion AND c.status_id = 1
			GROUP BY c.course_id";
		$Rows_courses = $DataBase_Class->SQL_SelectMultipleRows($query_sql_courses);
		unset($DataBase_Class);

		return $Rows_courses;
	}

	public static function listadoCursos($prof)
	{
		if ($prof == "js") {
			include_once('../../config/database.php');
			include_once('../../config/config.php');
		} else {
			include_once('../config/database.php');
			include_once('../config/config.php');
		}
		$query_sql = "SELECT c.course_id, c.course, c.newcode
						FROM ludus_courses c
						ORDER BY c.course";
		$DataBase_Class = new Database();
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
		unset($DataBase_Class);
		return $Rows_config;
	}
	public function getPaises()
	{
		include_once('../config/database.php');
		include_once('../config/config.php');
		$DataBase_Class = new Database();
		$query = "SELECT * FROM ludus_region where status_id=1";
		$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query);
		unset($DataBase_Class);
		return $Rows_config;

		return $Rows_config;
	}

	// function consultaRegistroDetailModulos($idRegistro){
	// 	include_once('../config/database.php');
	// 	include_once('../config/config.php');
	// 	$query_sql = "SELECT m.*
	// 		FROM ludus_modules m
	// 		WHERE m.course_id = '$idRegistro' AND m.status_id = 1 ";//LIMIT 0,20
	// 	$DataBase_Class = new Database();
	// 	$Rows_config = $DataBase_Class->SQL_SelectMultipleRows($query_sql);
	// 	unset($DataBase_Acciones);
	// 	return $Rows_config;
	// }
	// function consultaPasoCurso($idCourse,$idUsuario){
	// 	@session_start();
	// 	if($idUsuario!=0){
	// 		$idQuien = $idUsuario;
	// 	}else{
	// 		$idQuien = $_SESSION['idUsuario'];
	// 	}
	// 	include_once('../config/database.php');
	// 	include_once('../config/config.php');
	// 	$query_sql = "SELECT r.*
	// 				FROM ludus_modules_results_usr r, ludus_modules m
	// 				WHERE m.course_id = '$idCourse' AND m.module_id = r.module_id AND
	// 				r.score > 79 AND r.user_id = $idQuien";//LIMIT 0,20
	// 	$DataBase_Acciones = new Database();
	// 	$Rows_config = $DataBase_Acciones->SQL_SelectCantidad($query_sql);
	// 	unset($DataBase_Acciones);
	// 	return $Rows_config;
	// }



}
