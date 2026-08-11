<?php
  //-----------------------------//
 // Creado por: Fredy Mendoza   //
//-----------------------------//

class Asistentesbroad{
	

		public static function consultar_Broad(){
	        
			include_once('../../config/init_db.php');
			@session_start();
			// $rol_id    = $_SESSION['id_rol'][0]['rol_id'];
			// $dealer_id = $_SESSION['dealer_id'];
			 //$id_usuario = $_SESSION['charge_id'];
			// print_r($id_usuario);
			// return;
			$query     = "SELECT conference_id, conference FROM ludus_conferences order by conference_id desc";
			$resultado = DB::query($query);
			     
			   return $resultado;
		}

		public static function consultar_asistentes($conference_id){
			include_once('../../config/init_db.php');
			@session_start();
			DB::$encoding = 'utf8';
			$rol_id    = $_SESSION['id_rol'][0]['rol_id']; //rol super usuario
			$charge_id = $_SESSION['charge_id'];  //cargo
			$dealer_id = $_SESSION['dealer_id']; //empresa o concesionario
			//si es super usuario, reporta todas las empresas
			if ($rol_id == 6) {
				$query = "SELECT u.identification, u.last_name nombres, u.first_name apellidos, u.local_charge, h.headquarter sede, d.dealer concesionario, GROUP_CONCAT( distinct c.charge separator ', ') trayectorias
						FROM ludus_users u
						inner JOIN ludus_headquarters h
						on u.headquarter_id = h.headquarter_id
						INNER JOIN ludus_dealers d
						on h.dealer_id = d.dealer_id 
						INNER JOIN ludus_areas a
						on a.area_id = h.area_id
						INNER JOIN ludus_charges_users cu
						on u.user_id = cu.user_id
						INNER join ludus_conference_assitants ca
						on ca.user_id = u.user_id and ca.conference_id = $conference_id
						INNER JOIN ludus_charges c
						on c.charge_id = cu.charge_id
						    group by u.user_id";
			    $resultado = DB::query($query);
			    //si es lider gm, crea un reporte de acuerdo a su empresa perteneciente
			}elseif ($charge_id == 128) { 
					 $query = "SELECT u.identification, u.last_name nombres, u.first_name apellidos, u.local_charge, h.headquarter sede, d.dealer concesionario, GROUP_CONCAT( distinct c.charge separator ', ') trayectorias
						FROM ludus_users u
						inner JOIN ludus_headquarters h
						on u.headquarter_id = h.headquarter_id
						INNER JOIN ludus_dealers d
						on h.dealer_id = d.dealer_id in ($dealer_id)
						INNER JOIN ludus_areas a
						on a.area_id = h.area_id
						INNER JOIN ludus_charges_users cu
						on u.user_id = cu.user_id
						INNER join ludus_conference_assitants ca
						on ca.user_id = u.user_id and ca.conference_id = $conference_id
						INNER JOIN ludus_charges c
						on c.charge_id = cu.charge_id
						    group by u.user_id";
			    $resultado = DB::query($query);
			}
			
			return $resultado;
	     }

}

// $consultar = new Asistentesbroad();
// $consultar -> consultabrod();