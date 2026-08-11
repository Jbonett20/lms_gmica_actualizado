<?php
include_once('../../config/init_db.php');
class User
{

    public static function profesor($userid)
    {
        DB::$encoding = 'utf8';
        $profesor = DB::queryFirstRow("SELECT
                                                CONCAT(
                                                    UPPER(first_name),
                                                    ' ',
                                                    UPPER(last_name)
                                                ) AS nombre,
                                                email,
                                                user_id
                                            FROM
                                                ludus_users
                                            WHERE
                                                user_id = '$userid'");
        return $profesor;
    }


    public static function userAdmin($areaid)
    {
        DB::$encoding = 'utf8';
        $administrador = DB::queryFirstRow("SELECT
                                                    lu.email,
                                                    la.area,
                                                    lh.headquarter,
                                                    lu.first_name,
                                                    lu.last_name,
                                                    lru.rol_id
                                                FROM
                                                    ludus_areas la
                                                INNER JOIN ludus_headquarters lh ON
                                                    lh.area_id = la.area_id
                                                INNER JOIN ludus_users lu ON
                                                    lu.headquarter_id = lh.headquarter_id
                                                INNER JOIN ludus_roles_users lru ON
                                                    lru.user_id = lu.user_id
                                                WHERE
                                                    la.area_id = $areaid AND lru.rol_id IN('2');");
        return $administrador;
    }

    public static function profesorAsignado($idprofesor)
    {
        DB::$encoding = 'utf8';
        $profesorCurso = DB::queryFirstRow("SELECT
                                                ls.teacher_id,
                                                lu.email,
                                                lu.user_id,
                                                CONCAT(lu.first_name,' ',lu.last_name) as profesor
                                            FROM
                                                ludus_schedule ls
                                            INNER JOIN ludus_users lu ON
                                                lu.user_id = ls.teacher_id
                                            WHERE
                                                ls.schedule_id = $idprofesor;");
        return $profesorCurso;
    }

    public static function getProfesorScheduleid($scheduleId)
    {
        DB::$encoding = 'utf8';

        $profesorCurso = DB::queryFirstRow("SELECT
                                                        CONCAT(
                                                            lu.first_name,
                                                            ' ',
                                                            lu.last_name
                                                        ) AS profesorc
                                                    FROM
                                                        ludus_schedule ls
                                                    INNER JOIN ludus_users lu ON
                                                        lu.user_id = ls.teacher_id
                                                    WHERE
                                                        schedule_id = $scheduleId;");
        return $profesorCurso;
    }
    public static function getCoordinador($scheduleId)
    {
                            DB::$encoding = 'utf8';

                            $coordinadorCurso = DB::query("SELECT
                    lsch.dealer_id,
                    lsch.max_size,
                    CONCAT(
                        u.first_name,
                        ' ',
                        u.last_name
                    ) AS coordinador,
                    u.email
                    FROM
                    `ludus_dealer_schedule` lsch
                    INNER JOIN ludus_headquarters lq ON
                    lsch.dealer_id = lq.dealer_id
                    INNER JOIN ludus_users u ON
                    lq.headquarter_id = u.headquarter_id
                    INNER JOIN ludus_roles_users ru
                    ON u.user_id = ru.user_id
                    WHERE
                    lsch.max_size > 0 AND lsch.schedule_id = $scheduleId
                    AND ru.rol_id=9 AND u.status_id=1
                    GROUP BY
                    lsch.dealer_id");
        return $coordinadorCurso;
    }
}
