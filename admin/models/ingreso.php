<?php

class Login
{

    public static function mdlIngreso($d){
        // print_r($d);
        // return;
       include('../config/init_db.php');
        @session_start();
        $usuario = Login::mdlValidarUsuario($d["identificacion"]);
        if (!empty($usuario)) {
            $_SESSION["controlTickets"] = $usuario[0];
            return $usuario;
        } else {
            $crear = Login::mdlCrearUsuario($d);
            if ($crear) {
                $usuario = Login::mdlValidarUsuario($d["identificacion"]);
                if (!empty($usuario)) {
                    $_SESSION["controlTickets"] = $usuario[0];
                    return $usuario;
                }else{
                    return false;
                }
            } else {
                return false;
            }
        }
    }

    public static function mdlCrearUsuario($d)
    {
        $crear = DB::query("INSERT INTO usuarios(
                                nombre,
                                identificacion,
                                email,
                                rol_id,
                                imagen_usr,
                                plataforma_id
                            )
                            VALUES(
                                '{$d["nombre"]}',
                                '{$d["identificacion"]}',
                                '{$d["email"]}',
                                '{$d["rol_id"]}',
                                '{$d["img"]}',
                                '{$d["plataforma_id"]}'
                            )");
        return $crear;
    }

    public static function mdlValidarUsuario($identificacion)
    {
        $usuario = DB::query("SELECT * FROM usuarios WHERE identificacion = '{$identificacion}'");
        return $usuario;
    }
}
