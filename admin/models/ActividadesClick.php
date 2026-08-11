<?php
include_once("../../config/init_db.php");
@session_start();
class ActividadesClick
{
    public static function update($p)
    {
        extract($p);
        DB::$encoding = 'utf8';
        $userid = $_SESSION['idUsuario'];
            DB::query("INSERT INTO ludud_activities_users_clicks(activityscheduleid, userid)
            VALUES($activityscheduleid,
            $userid
            )");

        
    }
}
