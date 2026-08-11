<?php

class outside_user{
	

		public static function consultar_outside_user(){
	include_once('../../config/init_db.php');
			@session_start();
		@session_start();
		$dealer_id = $_SESSION['dealer_id'];
	
		$cargo_id = $cargo[0]['charge_id'];

		print_r($_SESSION);
		print_r('ffffff');
		
		return;
	}

	 public static function consultarCurso_id($user_id){
			include_once('../../config/init_db.php');
			@session_start();

			$user_id = (int)$user_id;
		    $query1 = "SELECT * FROM ludus_courses_users cu 
		 				INNER JOIN ludus_courses c on c.course_id = cu.course_id 
		 				where user_id = $user_id ";

	        $courses_adq  = DB::query($query1);
	      
		    return $courses_adq;

	    }


	    public static function consultar_allCursos(){

		include_once('../../config/init_db.php');
					@session_start();
					//DB::$encoding = 'utf8';

				    $query = "SELECT course_id, course FROM ludus_courses WHERE type = 'wbt' ";

				    $courses_adq  = DB::query($query);

				    return $courses_adq;


	    }

	    public static function editar_asignacion($p){

		include_once('../../config/init_db.php');
					@session_start();
			//DB::$encoding = 'utf8';
			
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