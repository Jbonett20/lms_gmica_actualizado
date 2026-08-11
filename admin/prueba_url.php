<?php


//$_SERVER[HTTP_HOST];
$link =  $_SERVER[REQUEST_URI];
$escaped_link = htmlspecialchars($link, ENT_QUOTES, 'UTF-8');
echo '<a href="'.$link.'">'.$link.'</a>';
echo '<a href="'.$escaped_link.'">'.$escaped_link.'</a>';

 ?>