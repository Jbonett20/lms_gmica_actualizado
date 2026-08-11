<?php
error_reporting(E_ALL);
date_default_timezone_set('America/Bogota');
set_time_limit(0);
//@ini_set('max_execution_time','300') ;
$title      = 'GMICA LMS | Management';
$desc       = 'GMICA';
$com_var	= 'ADMIN';
$url_base   = 'https://gmicaintelligence.com/entrenamiento/';
$var_key_bd	= $_ENV['VAR_KEY_BD'] ?? 'LdLmsDoorGM_2015*';
$NOW_data 	= date("Y-m-d")." ".date("H").":".date("i:s");