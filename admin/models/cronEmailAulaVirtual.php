<?php

class Job
{

    public static function mdlConsultarProgramaciones()
    {

        require("../../config/init_db.php");
        DB::$error_handler = false;
        DB::$throw_exception_on_error = true;
        $data = [];
        $fecha = date("Y-m-d");
        try {

            $query = "SELECT
                            DATE_FORMAT(ls.start_date, '%Y-%m-%d %l:%i %p') fecha_inicio,
                            DATE_FORMAT(ls.end_date, '%Y-%m-%d %l:%i %p') fecha_fin,
                            lc.course,
                            lc.type tipo,
                            CONCAT(lu.first_name, ' ', lu.last_name) profesor,
                            CONCAT(le.first_name, ' ', le.last_name) estudiante,
                            le.identification,
                            le.email
                        FROM
                            ludus_schedule ls
                        INNER JOIN ludus_courses lc ON
                            lc.course_id = ls.course_id
                        INNER JOIN ludus_users lu ON
                            lu.user_id = ls.teacher_id
                        INNER JOIN ludus_invitation li ON
                            li.schedule_id = ls.schedule_id
                        INNER JOIN ludus_users le ON
                            le.user_id = li.user_id
                        WHERE
                            DATE_FORMAT(ls.start_date, '%Y-%m-%d') = '$fecha'";

            $data["info"] = DB::query($query);
            $data["error"] = false;
            $data["mensaje_query"] = "";
            $data["mensaje_error"] = "";
        } catch (MeekroDBException $e) {
            $data["info"] = [];
            $data["error"] = true;
            $data["mensaje_query"] = $e->getQuery();
            $data["mensaje_error"] = $e->getMessage();
        }

        return $data;
    }
}
