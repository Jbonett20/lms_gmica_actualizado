<?php
include('../../config/init_db.php');
class Asistencia
{
    public static function UpdateAsistencia($schedule, $users, $status)
    {


        try {
            DB::$encoding = 'utf8';
            $data = [];
            $query = DB::query("UPDATE ludus_invitation SET status_id =$status WHERE schedule_id =$schedule  AND user_id IN($users)");
        
            $data['error'] = false;
            $data['msg'] = "Asistencia asignada correctamente";
            $data['icon'] = "info";

     
        } catch (MeekroDBException $e) {
            $data['error'] = true;
            $data['msg'] = "error al guardar la asistencia";
            $data['icon'] = "error";
        }
        return $data;
    }
}