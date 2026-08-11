<?php
class Cursos
{

	public static function Index($Cvct_id)
	{
		include_once('../../config/init_db.php');
		db::$encoding="utf8";
		@session_start();
		$idQuien = $_SESSION['idUsuario'];
		$views = 0;
		$likes = 0;
		$NOW_data 	= date("Y-m-d") . " " . (date("H")) . ":" . date("i:s");

		$insertSQL_EE = "SELECT i.schedule_id, s.start_date, s.end_date, COUNT(i.invitation_id) AS total_invitations
							FROM ludus_schedule s
							INNER JOIN ludus_invitation i ON s.schedule_id = i.schedule_id
							WHERE course_id = $Cvct_id							
							GROUP BY i.schedule_id";
		$Rows_config = DB::query($insertSQL_EE);

		// print_r($Rows_config);
		return $Rows_config;
	}
}//fin class


