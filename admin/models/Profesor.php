<?php 
include_once('../config/init_db.php');
class Profesor{
    public static function profesorCurso($schedule_id){
        
        DB::$encoding = 'utf8';
        $query = DB::queryFirstRow("SELECT
                                        CONCAT(UPPER(lu.first_name), ' ', UPPER(lu.last_name)) AS profesor,
                                        lu.firma,
                                        lu.first_name

                                    FROM
                                        ludus_schedule ls
                                    INNER JOIN ludus_users lu ON
                                        lu.user_id = ls.teacher_id
                                    WHERE
                                        schedule_id = $schedule_id");
                                    
            return $query;
    }
}