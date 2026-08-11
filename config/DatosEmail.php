<?php

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();
class DatosEmail
{
  public static $info = [];

  public static function initialize()
  {
    self::$info = [
      "CharSet"       => $_ENV['CHARSET'],
      "Host"          => $_ENV['HOST'],
      "SMTPDebug"     => $_ENV['SMTPDEBUG'],
      "SMTPAuth"      => $_ENV['SMTPAUTH'],
      "Username"      => $_ENV['USERNAME'],
      "Password"      => $_ENV['PASSWORD'],
      "SMTPSecure"    => $_ENV['SMTPSECURE'],
      "Port"          => $_ENV['PORT'],
      "SMTPKeepAlive" => $_ENV['SMTPKEEPALIVE'],
      "Mailer"        => $_ENV['MAILER'],
      "setFrom"       => $_ENV['SETFROM'],
      "setFromName"   => $_ENV['SETFROMNAME'],
    ];
  }
}

DatosEmail::initialize();
