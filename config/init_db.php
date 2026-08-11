<?php

include_once('config.php');
include_once('datos.php');
include_once('meekrodb.2.3.php');

DB::$user = $datos['user'];
DB::$password = $datos['pass'];
DB::$dbName = $datos['db'];
DB::$host = $datos['host'];
DB::$encoding = "utf-8";
//DB::$encoding = 'utf8'; // defaults to latin1 if omitted
