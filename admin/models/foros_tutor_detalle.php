<?php

class foro
{

	public static function consultar_perfiles()
	{
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';
		$query = "SELECT rol_id perfil_id, rol perfil FROM ludus_roles WHERE status_id = 1 ORDER BY rol_id DESC";
		$result = DB::query($query);

		return $result;
	}

	public static function consultar_trayectorias()
	{
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';
		$query = "SELECT charge_id, charge FROM ludus_charges WHERE status_id = 1 ORDER BY charge_id DESC";
		$result = DB::query($query);


		// foreach ($result as $key => $value) {

		// 		if ( $value['charge_id'] == 1) {
		// 			unset ($result[$key]);

		// 		}if ($value['charge_id'] == 5) {
		// 			unset ($result[$key]);
		// 		}

		//   }

		// $result = array_values($result);

		// print_r($result);
		return $result;
	}


	public static function crear_hilo($p)
{
    include_once('../../config/init_db.php');
    DB::$encoding = 'utf8';
    session_start();
    $user_id = $_SESSION['idUsuario'];
    
    $p['id_perfiles'] = explode(',', $p['id_perfiles']);
    $p['id_trayectorias'] = explode(',', $p['id_trayectorias']);

    $query = "INSERT INTO ludus_foro
                      (foro_name, 
                      descripcion,
					  pais_id,
                      creador_id, 
                      date_creation 
                      )
                      VALUES
                      (
                      '{$p['titulo']}',
                      '{$p['descripcion']}',
					   '{$p['pais']}',
                      $user_id,
                      NOW()
                      )";
    $resultSet = DB::query($query);

    if ($resultSet) {
        $id_foro = DB::insertId();

        for ($i = 0; $i < count($p['id_perfiles']); $i++) {
            DB::query("INSERT INTO ludus_foro_perfil 
                      (
                      foro_id,
                      perfil_id
                      )
                      VALUES(
                      $id_foro,
                      '{$p['id_perfiles'][$i]}'
                      )");
        }

        for ($i = 0; $i < count($p['id_trayectorias']); $i++) {
            DB::query("INSERT INTO ludus_foro_trayectoria 
                      (
                      foro_id,
                      trayectoria_id
                      )
                      VALUES
                      (
                      $id_foro,
                      '{$p['id_trayectorias'][$i]}'
                      )");
        }
    }
    return $resultSet;
}


	public function consultarCargos()
	{
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';
		@session_start();
		$usuario_id = $_SESSION['idUsuario'];

		$query = "SELECT charge_id FROM ludus_charges_users WHERE user_id = $usuario_id";
		$Rows = DB::query($query);
		return $Rows;
	}


public static function consultar_hilo($trayectoria) {
    include_once('../../config/init_db.php');
    DB::$encoding = 'utf8';
    @session_start();

    $num_rol = [];
    $num_chargues = [];

    foreach ($_SESSION['id_rol'] as $value) {
        $num_rol[] = $value['rol_id'];
    }

    foreach ($trayectoria as $value2) {
        foreach ($value2 as $value) {
            $num_chargues[] = $value;
        }
    }

    $rolAdmin = in_array(1, $num_rol); // Verifica si es admin
    $userPais = $_SESSION['countrie_id'];

    // Condición extra de país si NO es admin
    $filtroPais = $rolAdmin ? "1" : "(lf.pais_id = 0 OR lf.pais_id = {$userPais})";

    // Si es admin, no se filtra por perfil ni trayectoria
    if ($rolAdmin) {
        $query = "SELECT lf.*, fp.perfil_id, ft.trayectoria_id, lu.first_name, lu.last_name, lu.image
                  FROM ludus_foro lf
                  INNER JOIN ludus_foro_perfil fp ON fp.foro_id = lf.foro_id
                  INNER JOIN ludus_foro_trayectoria ft ON ft.foro_id = lf.foro_id
                  LEFT JOIN ludus_users lu ON lu.user_id = lf.creador_id
                  WHERE ($filtroPais)
                  GROUP BY lf.foro_id
                  ORDER BY lf.foro_id DESC";
    } else {
        $id_roles = implode(",", $num_rol);
        $id_chargues = implode(",", $num_chargues);

        $query = "SELECT lf.*, fp.perfil_id, ft.trayectoria_id, lu.first_name, lu.last_name, lu.image
                  FROM ludus_foro lf
                  INNER JOIN ludus_foro_perfil fp ON fp.foro_id = lf.foro_id
                  INNER JOIN ludus_foro_trayectoria ft ON ft.foro_id = lf.foro_id
                  LEFT JOIN ludus_users lu ON lu.user_id = lf.creador_id
                  WHERE (fp.perfil_id IN ($id_roles) AND ft.trayectoria_id IN ($id_chargues))
                  AND ($filtroPais)
                  GROUP BY lf.foro_id
                  ORDER BY lf.foro_id DESC";
    }

    return DB::query($query);
}



	//--------------- Chat del foro  ---------------------

	public static function consultar_chatforo($foro_id)
	{
		DB::$encoding = 'utf8';
		if (file_exists('../config/init_db.php')) {
			include_once('../config/init_db.php');
		} 
		else  {
			include_once('../../config/init_db.php');
		} 

		// print_r(trim($foro_id));
		// return;

		$query = "SELECT fc.*, concat(lu.first_name,' ',lu.last_name) name_user, lf.foro_name, lu.image 
						FROM ludus_foro_chat fc
							INNER JOIN ludus_users lu ON lu.user_id = fc.user_id
									INNER JOIN ludus_foro lf ON lf.foro_id = fc.foro_id
											WHERE fc.foro_id = $foro_id";
		$result = DB::query($query);

		return $result;
	}

	public static function enviar_message($p)
	{
		extract($p);
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';
		@session_start();
		$idUsuario = $_SESSION['idUsuario'];
		$query = "INSERT INTO ludus_foro_chat 
								    (
								        foro_id,
										mensaje,
										user_id,
										date_cration
								        )
								         VALUES(
								        $id_foro,
								        '$message',
								        $idUsuario,
								        NOW()
								     )";
		$result = DB::query($query);

		$id_forochat = DB::insertId();

		if ($result) {
			$id_forochat = DB::insertId();

			$query2 = "SELECT fc.*, concat(lu.first_name,' ',lu.last_name) name_user, lf.foro_name, lu.image, lf.foro_name  
									FROM ludus_foro_chat fc
										INNER JOIN ludus_users lu ON lu.user_id = fc.user_id
												INNER JOIN ludus_foro lf ON lf.foro_id = fc.foro_id
														WHERE fc.forochat_id = $id_forochat";
		}

		$result2 = DB::query($query2);
		return $result2;
	}
	public static function consultar_mensajes($foro_id)
	{
		if (file_exists('../../config/init_db.php')) {
			include_once('../../config/init_db.php');
		} 
		else  {
			include_once('../config/init_db.php');
		} 
		DB::$encoding = 'utf8';
	
		$query = "SELECT fc.*, CONCAT(lu.first_name, ' ', lu.last_name) AS name_user, lf.foro_name, lu.image,
		COUNT(lfco.forochat_id) AS count_comentarios
 FROM ludus_foro_chat fc
 INNER JOIN ludus_users lu ON lu.user_id = fc.user_id
 INNER JOIN ludus_foro lf ON lf.foro_id = fc.foro_id
 LEFT JOIN ludus_foro_comentarios lfco ON fc.forochat_id = lfco.forochat_id
 WHERE fc.foro_id = $foro_id
 GROUP BY fc.forochat_id
 ORDER BY fc.forochat_id ASC";
	
		$result = DB::query($query);
		
		
	
		return $result;
	}
	public static function comentarmensajes($forochat_id, $comentario)
	{
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';
		@session_start();
		$user_id = $_SESSION['idUsuario'];
		$fecha_creacion = date('Y-m-d H:i:s');
		$query = "INSERT INTO ludus_foro_comentarios (forochat_id, user_id, comentario, fecha_creacion) VALUES ('$forochat_id', '$user_id', '$comentario', '$fecha_creacion')";
		$result = DB::query($query);
		if ($result) {
			return array('success' => true);
		} else {
			return array('error' => 'Error al insertar el comentario');
		}
	}
	

	public static function obtenerComentarios($forochat_id)
	{
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';
		
		$query = "
			SELECT 
				fc.*, 
				CONCAT(lu.first_name, ' ', lu.last_name) AS name_user
			FROM 
				ludus_foro_comentarios fc
			LEFT JOIN 
				ludus_users lu ON fc.user_id = lu.user_id
			WHERE 
				fc.forochat_id = %d
		";
		$result = DB::query($query, $forochat_id);
	
		if (!empty($result)) {
			return array('comentarios' => $result);
		} else {
			return array('comentarios' => 'Sin comentarios');
		}
	}
	

	
	public static function consult_hilo_forid($foro_id)
	{
		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';

		$query = "SELECT  lf.*, fp.perfil_id,lf.descripcion, ft.trayectoria_id, lu.first_name, lu.last_name, lu.image,lf.pais_id  FROM ludus_foro lf
								INNER JOIN ludus_foro_perfil fp on fp.foro_id = lf.foro_id
								INNER JOIN ludus_foro_trayectoria ft on ft.foro_id = lf.foro_id
								LEFT JOIN ludus_users lu on lu.user_id = lf.creador_id
                                WHERE lf.foro_id = $foro_id";
		$result = DB::query($query);
		return $result;
	}

	public static function editar_Hilo($p)
	{
		extract($p);

		include_once('../../config/init_db.php');
		DB::$encoding = 'utf8';
		@session_start();
		$user_id = $_SESSION['idUsuario'];

		$p['id_perfiles'] = explode(',', $perfiledit);
		$p['id_trayectorias'] = explode(',', $trayectoriaedit);
		$descripcionedit = $p['descripcionedit'];
		
		$query = "UPDATE ludus_foro 
          SET foro_name = '$tituloedit', 
              descripcion = '$descripcionedit', 
              editor = $user_id, 
              date_creation = NOW(), 
              pais_id = '$paisedit'
          WHERE foro_id = $foro_id";

		$resultSet = DB::query($query);

		$Dele_perfil = "DELETE FROM ludus_foro_perfil WHERE foro_id = $foro_id";
		$resultSet = DB::query($Dele_perfil);

		$Dele_trayectoria = "DELETE FROM ludus_foro_trayectoria WHERE foro_id =  $foro_id";
		$resultSet = DB::query($Dele_trayectoria);


		if ($resultSet) {

			for ($i = 0; $i < count($p['id_perfiles']); $i++) {


				DB::query("INSERT INTO ludus_foro_perfil 
								            					  (
								            					  foro_id,
								            					   perfil_id
								            					  )
								            					  VALUES(
								            					  '$foro_id',
								            					  '{$p['id_perfiles'][$i]}'
								            					   );");
			}

			for ($i = 0; $i < count($p['id_trayectorias']); $i++) {


				DB::query("INSERT INTO ludus_foro_trayectoria 
            					  (
            					   foro_id,
            					   trayectoria_id
            					  )
            					  VALUES
            					  (
            					   '$foro_id',
            					   '{$p['id_trayectorias'][$i]}'
            					   );");
			}
		}


		return $resultSet;
	}

	// public static function consultar_Usuarios(){
	// 	include_once('../../config/init_db.php');

	// 	$query = "SELECT COUNT( DISTINCT(user_id)) user_id FROM ludus_foro_chat";
	// 	$result = DB::query($query);
	// 	return $result;
	// }

}//Fin class

// $obj= new foro();
// $result = $obj->enviar_message();
// print_r($result);