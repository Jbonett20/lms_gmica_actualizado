<?php
require "../models/Email.php";
$variable_email[] = ['nombre' => '%Titulo%', 'valor' => "Prueba email"];
$variable_email[] = ['nombre' => '%nombre%', 'valor' => "Rafael Arrieta Salcedo"];
Email::enviar("rasralh10@gmail.com", "Asunto", $variable_email, "../templates_email/base.php");