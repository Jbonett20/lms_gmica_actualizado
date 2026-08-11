<?php

include_once('../../config/init_db.php');

class CerrarActividad
{

    public  static function getModuleActivityes($module)
    {
        DB::$encoding = 'utf8';
        $query = DB::queryFirstRow("SELECT
                                            COUNT(*) total,
                                            lm.type as tipo
                                        FROM
                                            ludus_modules_activities lma
                                        INNER JOIN ludus_modules lm ON
                                            lm.module_id = lma.module_id
                                        WHERE
                                            lma.module_id =$module;");
        return $query;
    }
}

