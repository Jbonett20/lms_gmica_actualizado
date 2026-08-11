<?php

class outside_user{
	

 public static function consultar_outside_user(){
	include_once('../../config/init_db.php');
	@session_start();
	DB::$encoding = 'utf8';	
	$query_anterior = "SELECT ch.*, us.first_name,us.last_name,us.identification, c.charge,cu.course_id,group_concat(co.course) as courser FROM ludus_charges_users ch
							INNER JOIN ludus_users us on us.user_id   = ch.user_id
							INNER JOIN ludus_charges c on c.charge_id = ch.charge_id
							LEFT JOIN ludus_courses_users cu on cu.user_id = us.user_id
							LEFT JOIN ludus_courses co on co.course_id = cu.course_id
							WHERE ch.charge_id = 1
							-- WHERE ch.charge_id = 1
						    group by us.user_id";

				$query = "SELECT
							ch.*,
							us.first_name,
							us.last_name,
							us.identification,
							c.charge,
							cu.course_id,
							GROUP_CONCAT(DISTINCT co.course) AS courser
							FROM
							ludus_charges_users ch
							INNER JOIN ludus_users us ON
							us.user_id = ch.user_id
							INNER JOIN ludus_charges c ON
							c.charge_id = ch.charge_id
							LEFT JOIN ludus_courses_users cu ON
							cu.user_id = us.user_id
							LEFT JOIN ludus_courses co ON
							co.course_id = cu.course_id
							-- WHERE ch.charge_id = 1
							-- WHERE ch.charge_id = 1
							GROUP BY
							us.user_id";
			    	$resultado = DB::query($query);
			    
			if (!empty($resultado)) {
					
				foreach ($resultado as $key => $value) {
					 
					 if (!empty($resultado[$key]['courser'])){
					 	$resultado[$key]['courser']= explode(',',$resultado[$key]['courser']);
					 }
				}
			}

				 return $resultado;
	}

	 public static function consultarCurso_id($user_id){
			include_once('../../config/init_db.php');
			@session_start();
			DB::$encoding = 'utf8';

		    $query1 = "SELECT * FROM ludus_courses_users cu 
		 				INNER JOIN ludus_courses c on c.course_id = cu.course_id 
		 				where user_id = $user_id ";

	        $courses_adq  = DB::query($query1);
	      
		    return $courses_adq;

	    }


	    public static function consultar_allCursos(){

		include_once('../../config/init_db.php');
					@session_start();
					DB::$encoding = 'utf8';

				    $query = "SELECT course_id, course FROM ludus_courses WHERE type = 'wbt' ";

				    $courses_adq  = DB::query($query);

				    return $courses_adq;


	    }

	    public static function editar_asignacion($p){

		include_once('../../config/init_db.php');
					@session_start();
			DB::$encoding = 'utf8';
			
			$idUsuario = (int)$_SESSION['idUsuario'];

			    $Eliminar = DB::query("DELETE FROM ludus_courses_users WHERE user_id = %s", $p['id']);

			    if ($Eliminar) {

			    		foreach ($p['info'] as $key => $v) {
			    			
			    		$query = "INSERT INTO ludus_courses_users
                            (user_id, 
                            course_id, 
                            date_creation, 
                            creator, 
                            editor, 
                            date_edition, 
                            status_id)
                            VALUES
                            (
                            %s,
                            %s,
                             NOW(),
                            $idUsuario,
                            $idUsuario,
                            NOW(),
                            1)";
                            $resultSet = DB::query($query, $p['id'], $p['info'][$key]['value']);

			    		}

      
			    }
			   if ($resultSet) {
			        $respuesta['error'] = false;
			        $respuesta['msj'] = "Actualizado con éxito.";
			   }else {
			        $respuesta['error'] = true;
			        $respuesta['msj'] = "La asignacion no ha sido guardado con éxito.";
			    }
			        return $respuesta;


	    }

}//fin class


// $consultar = new Asistentesbroad();
// $consultar -> consultabrod();