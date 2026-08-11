<?php
    include_once('../../config/init_db.php');
class Cources {

    public static function getByid($id) {
        DB::$encoding = 'utf8';
        $nombreCusos = DB::queryFirstRow("SELECT course_id,course as curso, type as tipo FROM ludus_courses where course_id = '$id'");
        return $nombreCusos;
    }

}


