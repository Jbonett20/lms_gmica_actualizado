<?php

include_once('../../config/init_db.php');

class Schedule
{

    public  static function getSchedule($scheduleid)
    {  DB::$encoding = 'utf8';
        $query = DB::queryFirstRow("SELECT * FROM ludus_schedule WHERE schedule_id = $scheduleid;");
        return $query;
    }
    public  static function getScheduleEstado($scheduleid)
    {  DB::$encoding = 'utf8';
        $query = DB::queryFirstRow("SELECT calificado FROM ludus_schedule WHERE schedule_id = $scheduleid;");
        return $query['calificado'];
    }
}
