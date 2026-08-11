<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require '../../vendor/autoload.php';

class EmailIsuzu
{
    public static function mdlEmail($texto, $destinatario, $asunto, $de)
    {
        $mail = new PHPMailer(true);
        $html = '<!DOCTYPE html>
                    <html lang="es">
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <title>Document</title>
                    </head>
                    <style>
                        html {
                        min-height: 100%;
                        position: relative;
                        }
                        body {
                        margin: 0;
                        margin-bottom: 40px;
                        }
                        footer {
                        background-color: black;
                        position: absolute;
                        bottom: 0;
                        width: 100%;
                        }
                        .container{
                            width: 50%;
                        }
                    </style>
                    <body style="margin: 0px;"  >
                        ' . $texto . '
                    </body>
                    <footer></footer>
                    </html>';
        $html2 = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional //EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
                    <html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
                    
                    <head>
                      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
                      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                      <meta name="x-apple-disable-message-reformatting" />
                      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
                      <title>Isuzu</title>
                    
                      <style type="text/css">
                        @media only screen and (min-width: 620px) {
                          .u-row {
                            width: 600px !important;
                          }
                    
                          .u-row .u-col {
                            vertical-align: top;
                          }
                    
                          .u-row .u-col-100 {
                            width: 600px !important;
                          }
                        }
                    
                        @media (max-width: 620px) {
                          .u-row-container {
                            max-width: 100% !important;
                            padding-left: 0px !important;
                            padding-right: 0px !important;
                          }
                    
                          .u-row .u-col {
                            min-width: 320px !important;
                            max-width: 100% !important;
                            display: block !important;
                          }
                    
                          .u-row {
                            width: 100% !important;
                          }
                    
                          .u-col {
                            width: 100% !important;
                          }
                    
                          .u-col>div {
                            margin: 0 auto;
                          }
                        }
                    
                        body {
                          margin: 0;
                          padding: 0;
                        }
                    
                        table,
                        tr,
                        td {
                          vertical-align: top;
                          border-collapse: collapse;
                        }
                    
                        p {
                          margin: 0;
                        }
                    
                        .ie-container table,
                        .mso-container table {
                          table-layout: fixed;
                        }
                    
                        * {
                          line-height: inherit;
                        }
                    
                        a[x-apple-data-detectors="true"] {
                          color: inherit !important;
                          text-decoration: none !important;
                        }
                    
                        table,
                        td {
                          color: #000000;
                        }
                    
                        #u_body a {
                          color: #0000ee;
                          text-decoration: underline;
                        }
                    
                        @media (max-width: 480px) {
                          #u_content_image_3 .v-container-padding-padding {
                            padding: 40px 0px 0px !important;
                          }
                    
                          #u_content_image_3 .v-src-width {
                            width: auto !important;
                          }
                    
                          #u_content_image_3 .v-src-max-width {
                            max-width: 100% !important;
                          }
                    
                          #u_content_heading_6 .v-container-padding-padding {
                            padding: 20px 10px 40px !important;
                          }
                    
                          #u_content_heading_6 .v-font-size {
                            font-size: 20px !important;
                          }
                    
                          #u_content_text_deprecated_7 .v-container-padding-padding {
                            padding: 30px 10px 10px !important;
                          }
                    
                          #u_content_text_deprecated_8 .v-container-padding-padding {
                            padding: 10px 10px 30px !important;
                          }
                    
                          #u_content_social_4 .v-container-padding-padding {
                            padding: 30px 10px 10px !important;
                          }
                    
                          #u_content_text_deprecated_9 .v-container-padding-padding {
                            padding: 10px 10px 20px !important;
                          }
                    
                          #u_content_image_5 .v-container-padding-padding {
                            padding: 20px 10px 30px !important;
                          }
                        }
                      </style>
                    
                      <!--[if !mso]><!-->
                      <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700&display=swap" rel="stylesheet" type="text/css" />
                      <!--<![endif]-->
                    </head>
                    
                    <body class="clean-body u_body" style="
                          margin: 0;
                          padding: 0;
                          -webkit-text-size-adjust: 100%;
                          background-color: #f8f8fc;
                          color: #000000;
                        ">
                      <!--[if IE]><div class="ie-container"><![endif]-->
                      <!--[if mso]><div class="mso-container"><![endif]-->
                      <table id="u_body" style="
                            border-collapse: collapse;
                            table-layout: fixed;
                            border-spacing: 0;
                            mso-table-lspace: 0pt;
                            mso-table-rspace: 0pt;
                            vertical-align: top;
                            min-width: 320px;
                            margin: 0 auto;
                            background-color: #f8f8fc;
                            width: 100%;
                          " cellpadding="0" cellspacing="0">
                        <tbody>
                          <tr style="vertical-align: top">
                            <td style="
                                  word-break: break-word;
                                  border-collapse: collapse !important;
                                  vertical-align: top;
                                ">
                              <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td align="center" style="background-color: #f8f8fc;"><![endif]-->
                    
                              <div class="u-row-container" style="padding: 0px; background-color: transparent">
                                <div class="u-row" style="
                                      margin: 0 auto;
                                      min-width: 320px;
                                      max-width: 600px;
                                      overflow-wrap: break-word;
                                      word-wrap: break-word;
                                      word-break: break-word;
                                      background-color: transparent;
                                    ">
                                  <div style="
                                        border-collapse: collapse;
                                        display: table;
                                        width: 100%;
                                        height: 100%;
                                        background-color: transparent;
                                      ">
                                    <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding: 0px;background-color: transparent;" align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:600px;"><tr style="background-color: transparent;"><![endif]-->
                    
                                    <!--[if (mso)|(IE)]><td align="center" width="600" style="background-color: #dde7fe;width: 600px;padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;" valign="top"><![endif]-->
                                    <div class="u-col u-col-100" style="
                                          max-width: 320px;
                                          min-width: 600px;
                                          display: table-cell;
                                          vertical-align: top;
                                        ">
                                      <div style="
                                            background-color: #dde7fe;
                                            height: 100%;
                                            width: 100% !important;
                                            border-radius: 0px;
                                            -webkit-border-radius: 0px;
                                            -moz-border-radius: 0px;
                                          ">
                                        <!--[if (!mso)&(!IE)]><!-->
                                        <div style="
                                              box-sizing: border-box;
                                              height: 100%;
                                              padding: 0px;
                                              border-top: 0px solid transparent;
                                              border-left: 0px solid transparent;
                                              border-right: 0px solid transparent;
                                              border-bottom: 0px solid transparent;
                                              border-radius: 0px;
                                              -webkit-border-radius: 0px;
                                              -moz-border-radius: 0px;
                                            "><!--<![endif]-->
                                          <table id="u_content_image_3" style="font-family: Open Sans, sans-serif" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                            <tbody>
                                              <tr>
                                                <td class="v-container-padding-padding" style="
                                                      overflow-wrap: break-word;
                                                      word-break: break-word;
                                                      padding: 25px 0px 0px;
                                                      font-family: Open Sans, sans-serif;
                                                    " align="left">
                                                  <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                                    <tr>
                                                      <td style="
                                                            padding-right: 0px;
                                                            padding-left: 0px;
                                                          " align="center">
                                                        <img align="center" border="0" src="https://www.autotrainacademy.com/assets/images/head_email.png" alt="LMS Isuzu" title="LMS Isuzu" style="
                                                              outline: none;
                                                              text-decoration: none;
                                                              -ms-interpolation-mode: bicubic;
                                                              clear: both;
                                                              display: inline-block !important;
                                                              border: none;
                                                              height: auto;
                                                              float: none;
                                                              width: 100%;
                                                              max-width: 600px;
                                                            " width="600" class="v-src-width v-src-max-width" />
                                                      </td>
                                                    </tr>
                                                  </table>
                                                </td>
                                              </tr>
                                            </tbody>
                                          </table>
                    
                                          <!--[if (!mso)&(!IE)]><!-->
                                        </div>
                                        <!--<![endif]-->
                                      </div>
                                    </div>
                                    <!--[if (mso)|(IE)]></td><![endif]-->
                                    <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->
                                  </div>
                                </div>
                              </div>
                    
                              <div class="u-row-container" style="padding: 0px; background-color: transparent">
                                <div class="u-row" style="
                                      margin: 0 auto;
                                      min-width: 320px;
                                      max-width: 600px;
                                      overflow-wrap: break-word;
                                      word-wrap: break-word;
                                      word-break: break-word;
                                      background-color: transparent;
                                    ">
                                  <div style="
                                        border-collapse: collapse;
                                        display: table;
                                        width: 100%;
                                        height: 100%;
                                        background-color: transparent;
                                      ">
                                    <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding: 0px;background-color: transparent;" align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:600px;"><tr style="background-color: transparent;"><![endif]-->
                    
                                    <!--[if (mso)|(IE)]><td align="center" width="600" style="background-color: #bdd1f9;width: 600px;padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;" valign="top"><![endif]-->
                                    <div class="u-col u-col-100" style="
                                          max-width: 320px;
                                          min-width: 600px;
                                          display: table-cell;
                                          vertical-align: top;
                                        ">
                                      <div style="
                                            background-color: #bdd1f9;
                                            height: 100%;
                                            width: 100% !important;
                                            border-radius: 0px;
                                            -webkit-border-radius: 0px;
                                            -moz-border-radius: 0px;
                                          ">
                                        <!--[if (!mso)&(!IE)]><!-->
                                        <div style="
                                              box-sizing: border-box;
                                              height: 100%;
                                              padding: 0px;
                                              border-top: 0px solid transparent;
                                              border-left: 0px solid transparent;
                                              border-right: 0px solid transparent;
                                              border-bottom: 0px solid transparent;
                                              border-radius: 0px;
                                              -webkit-border-radius: 0px;
                                              -moz-border-radius: 0px;
                                            "><!--<![endif]-->
                                          <table id="u_content_heading_6" style="font-family: Open Sans, sans-serif" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                            <tbody>
                                              <tr>
                                                <td class="v-container-padding-padding" style="
                                                      overflow-wrap: break-word;
                                                      word-break: break-word;
                                                      padding: 25px 10px 50px;
                                                      font-family: Open Sans, sans-serif;
                                                    " align="left">
                                                  <h1 class="v-font-size" style="
                                                        margin: 0px;
                                                        line-height: 140%;
                                                        text-align: center;
                                                        word-wrap: break-word;
                                                        font-size: 22px;
                                                      ">
                                                    <strong>Bienvenido a un mundo de aprendizaje
                                                      diseñado especialmente para ti</strong>
                                                  </h1>
                                                </td>
                                              </tr>
                                            </tbody>
                                          </table>
                    
                                          <!--[if (!mso)&(!IE)]><!-->
                                        </div>
                                        <!--<![endif]-->
                                      </div>
                                    </div>
                                    <!--[if (mso)|(IE)]></td><![endif]-->
                                    <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->
                                  </div>
                                </div>
                              </div>
                    
                              <div class="u-row-container" style="padding: 0px; background-color: transparent">
                                <div class="u-row" style="
                                      margin: 0 auto;
                                      min-width: 320px;
                                      max-width: 600px;
                                      overflow-wrap: break-word;
                                      word-wrap: break-word;
                                      word-break: break-word;
                                      background-color: transparent;
                                    ">
                                  <div style="
                                        border-collapse: collapse;
                                        display: table;
                                        width: 100%;
                                        height: 100%;
                                        background-color: transparent;
                                      ">
                                    <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding: 0px;background-color: transparent;" align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:600px;"><tr style="background-color: transparent;"><![endif]-->
                    
                                    <!--[if (mso)|(IE)]><td align="center" width="600" style="background-color: #ffffff;width: 600px;padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;" valign="top"><![endif]-->
                                    <div class="u-col u-col-100" style="
                                          max-width: 320px;
                                          min-width: 600px;
                                          display: table-cell;
                                          vertical-align: top;
                                        ">
                                      <div style="
                                            background-color: #ffffff;
                                            height: 100%;
                                            width: 100% !important;
                                            border-radius: 0px;
                                            -webkit-border-radius: 0px;
                                            -moz-border-radius: 0px;
                                          ">
                                        <!--[if (!mso)&(!IE)]><!-->
                                        <div style="
                                              box-sizing: border-box;
                                              height: 100%;
                                              padding: 0px;
                                              border-top: 0px solid transparent;
                                              border-left: 0px solid transparent;
                                              border-right: 0px solid transparent;
                                              border-bottom: 0px solid transparent;
                                              border-radius: 0px;
                                              -webkit-border-radius: 0px;
                                              -moz-border-radius: 0px;
                                            "><!--<![endif]-->
                                          <table id="u_content_text_deprecated_7" style="font-family: Open Sans, sans-serif" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                            <tbody>
                                              <tr>
                                                <td class="v-container-padding-padding" style="
                                                      overflow-wrap: break-word;
                                                      word-break: break-word;
                                                      padding: 50px 50px 0px;
                                                      font-family: Open Sans, sans-serif;
                                                    " align="left">
                                                  <div class="v-font-size" style="
                                                        line-height: 140%;
                                                        text-align: justify;
                                                        word-wrap: break-word;
                                                      ">
                    
                                                        ' . $texto . '
                                                  </div>
                                                </td>
                                              </tr>
                                            </tbody>
                                          </table>
                    
                                          <table id="u_content_text_deprecated_8" style="font-family: Open Sans, sans-serif" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                            <tbody>
                                              <tr>
                                                <td class="v-container-padding-padding" style="
                                                      overflow-wrap: break-word;
                                                      word-break: break-word;
                                                      padding: 25px 10px 50px 50px;
                                                      font-family: Open Sans, sans-serif;
                                                    " align="left">
                                                  <div class="v-font-size" style="
                                                        line-height: 160%;
                                                        text-align: left;
                                                        word-wrap: break-word;
                                                      ">
                                                    <p style="font-size: 14px; line-height: 160%">
                                                      <strong><a style="color: #000000; text-decoration: none;" href="https://isuzu.autotrainacademy.com">Ingresa aqu&iacute;: <strong style="color: #bd272c;">isuzu.autotrainacademy.com</strong></a>
                                                      </strong>
                                                    </p>
                                                    <p style="line-height: 140%; font-size: 14px"><strong>Muchas Gracias.</strong></p>
                    
                                                  </div>
                                                </td>
                                              </tr>
                                            </tbody>
                                          </table>
                    
                                          <!--[if (!mso)&(!IE)]><!-->
                                        </div>
                                        <!--<![endif]-->
                                      </div>
                                    </div>
                                    <!--[if (mso)|(IE)]></td><![endif]-->
                                    <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->
                                  </div>
                                </div>
                              </div>
                    
                              <div class="u-row-container" style="padding: 0px; background-color: transparent">
                                <div class="u-row" style="
                                      margin: 0 auto;
                                      min-width: 320px;
                                      max-width: 600px;
                                      overflow-wrap: break-word;
                                      word-wrap: break-word;
                                      word-break: break-word;
                                      background-color: transparent;
                                    ">
                                  <div style="
                                        border-collapse: collapse;
                                        display: table;
                                        width: 100%;
                                        height: 100%;
                                        background-color: transparent;
                                      ">
                                    <div class="u-col u-col-100" style="
                                          max-width: 320px;
                                          min-width: 600px;
                                          display: table-cell;
                                          vertical-align: top;
                                        ">
                                      <div style="
                                            height: 100%;
                                            width: 100% !important;
                                            border-radius: 0px;
                                            -webkit-border-radius: 0px;
                                            -moz-border-radius: 0px;
                                          ">
                                        <!--[if (!mso)&(!IE)]><!-->
                                        <div style="
                                              box-sizing: border-box;
                                              height: 100%;
                                              padding: 0px;
                                              border-top: 0px solid transparent;
                                              border-left: 0px solid transparent;
                                              border-right: 0px solid transparent;
                                              border-bottom: 0px solid transparent;
                                              border-radius: 0px;
                                              -webkit-border-radius: 0px;
                                              -moz-border-radius: 0px;
                                            "><!--<![endif]-->
                    
                                          <table style="font-family: Open Sans, sans-serif" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                            <tbody>
                                              <tr>
                                                <td class="v-container-padding-padding" style="
                                                      overflow-wrap: break-word;
                                                      word-break: break-word;
                                                      padding: 0px;
                                                      font-family: Open Sans, sans-serif;
                                                    " align="left">
                                                  <table height="0px" align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="
                                                        border-collapse: collapse;
                                                        table-layout: fixed;
                                                        border-spacing: 0;
                                                        mso-table-lspace: 0pt;
                                                        mso-table-rspace: 0pt;
                                                        vertical-align: top;
                                                        border-top: 1px solid #bbbbbb;
                                                        -ms-text-size-adjust: 100%;
                                                        -webkit-text-size-adjust: 100%;
                                                      ">
                                                    <tbody>
                                                      <tr style="vertical-align: top">
                                                        <td style="
                                                              word-break: break-word;
                                                              border-collapse: collapse !important;
                                                              vertical-align: top;
                                                              font-size: 0px;
                                                              line-height: 0px;
                                                              mso-line-height-rule: exactly;
                                                              -ms-text-size-adjust: 100%;
                                                              -webkit-text-size-adjust: 100%;
                                                            ">
                                                          <span>&#160;</span>
                                                        </td>
                                                      </tr>
                                                    </tbody>
                                                  </table>
                                                </td>
                                              </tr>
                                            </tbody>
                                          </table>
                    
                                          <table id="u_content_image_5" style="font-family: Open Sans, sans-serif" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                            <tbody>
                                              <tr>
                                                <td class="v-container-padding-padding" style="
                                                      overflow-wrap: break-word;
                                                      word-break: break-word;
                                                      /* padding: 20px 10px 50px; */
                                                      font-family: Open Sans, sans-serif;
                                                    " align="left">
                                                  <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                                    <tr>
                                                      <td style="
                                                            padding-right: 0px;
                                                            padding-left: 0px;
                                                          " align="center">
                                                        <img style="width: 100%" align="center" border="0" src="https://www.autotrainacademy.com/assets/images/footer_email.png" alt="Footer" title="Footer" style="
                                                              outline: none;
                                                              text-decoration: none;
                                                              -ms-interpolation-mode: bicubic;
                                                              clear: both;
                                                              display: inline-block !important;
                                                              border: none;
                                                              height: auto;
                                                              float: none;
                                                              width: 100%;
                                                              max-width: 149px;
                                                            " width="149" class="v-src-width v-src-max-width" />
                                                      </td>
                                                    </tr>
                                                  </table>
                                                </td>
                                              </tr>
                                            </tbody>
                                          </table>
                    
                                          <!--[if (!mso)&(!IE)]><!-->
                                        </div>
                                        <!--<![endif]-->
                                      </div>
                                    </div>
                                    <!--[if (mso)|(IE)]></td><![endif]-->
                                    <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->
                                  </div>
                                </div>
                              </div>
                    
                              <!--[if (mso)|(IE)]></td></tr></table><![endif]-->
                            </td>
                          </tr>
                        </tbody>
                      </table>
                      <!--[if mso]></div><![endif]-->
                      <!--[if IE]></div><![endif]-->
                    </body>
                    
                    </html>';
        try {
            //Server settings
            $mail->SMTPDebug = 0;                      //Enable verbose debug output
            $mail->isSMTP();                                            //Send using SMTP
            $mail->Host       = 'autotrainacademy.com';                     //Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
            $mail->Username   = 'isuzu@autotrainacademy.com';                     //SMTP username
            $mail->Password   = 'ezMlFfb_PIYT';                               //SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
            $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

            //Recipients
            $mail->setFrom("isuzu@autotrainacademy.com", 'LMS');
            $mail->addAddress($destinatario);     //Add a recipient
            // $mail->addReplyTo('info@example.com', 'Information');

            //Content
            $mail->CharSet = 'UTF-8';
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = $asunto;
            $mail->Body    = $html2;


            $mail->send();
            //echo 'Message has been sent';
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }

    public static function mdlEmailProgramaciones($texto, $destinatario, $asunto, $de)
    {
        $mail = new PHPMailer(true);
        $html = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional //EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
        <html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
        
        <head>
          <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
          <meta name="viewport" content="width=device-width, initial-scale=1.0" />
          <meta name="x-apple-disable-message-reformatting" />
          <meta http-equiv="X-UA-Compatible" content="IE=edge" />
          <title>Isuzu</title>
        
          <style type="text/css">
            @media only screen and (min-width: 620px) {
              .u-row {
                width: 600px !important;
              }
        
              .u-row .u-col {
                vertical-align: top;
              }
        
              .u-row .u-col-100 {
                width: 600px !important;
              }
            }
        
            @media (max-width: 620px) {
              .u-row-container {
                max-width: 100% !important;
                padding-left: 0px !important;
                padding-right: 0px !important;
              }
        
              .u-row .u-col {
                min-width: 320px !important;
                max-width: 100% !important;
                display: block !important;
              }
        
              .u-row {
                width: 100% !important;
              }
        
              .u-col {
                width: 100% !important;
              }
        
              .u-col>div {
                margin: 0 auto;
              }
            }
        
            body {
              margin: 0;
              padding: 0;
            }
        
            table,
            tr,
            td {
              vertical-align: top;
              border-collapse: collapse;
            }
        
            p {
              margin: 0;
            }
        
            .ie-container table,
            .mso-container table {
              table-layout: fixed;
            }
        
            * {
              line-height: inherit;
            }
        
            a[x-apple-data-detectors="true"] {
              color: inherit !important;
              text-decoration: none !important;
            }
        
            table,
            td {
              color: #000000;
            }
        
            #u_body a {
              color: #0000ee;
              text-decoration: underline;
            }
        
            @media (max-width: 480px) {
              #u_content_image_3 .v-container-padding-padding {
                padding: 40px 0px 0px !important;
              }
        
              #u_content_image_3 .v-src-width {
                width: auto !important;
              }
        
              #u_content_image_3 .v-src-max-width {
                max-width: 100% !important;
              }
        
              #u_content_heading_6 .v-container-padding-padding {
                padding: 20px 10px 40px !important;
              }
        
              #u_content_heading_6 .v-font-size {
                font-size: 20px !important;
              }
        
              #u_content_text_deprecated_7 .v-container-padding-padding {
                padding: 30px 10px 10px !important;
              }
        
              #u_content_text_deprecated_8 .v-container-padding-padding {
                padding: 10px 10px 30px !important;
              }
        
              #u_content_social_4 .v-container-padding-padding {
                padding: 30px 10px 10px !important;
              }
        
              #u_content_text_deprecated_9 .v-container-padding-padding {
                padding: 10px 10px 20px !important;
              }
        
              #u_content_image_5 .v-container-padding-padding {
                padding: 20px 10px 30px !important;
              }
            }
          </style>
        
          <!--[if !mso]><!-->
          <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700&display=swap" rel="stylesheet" type="text/css" />
          <!--<![endif]-->
        </head>
        
        <body class="clean-body u_body" style="
              margin: 0;
              padding: 0;
              -webkit-text-size-adjust: 100%;
              background-color: #f8f8fc;
              color: #000000;
            ">
          <!--[if IE]><div class="ie-container"><![endif]-->
          <!--[if mso]><div class="mso-container"><![endif]-->
          <table id="u_body" style="
                border-collapse: collapse;
                table-layout: fixed;
                border-spacing: 0;
                mso-table-lspace: 0pt;
                mso-table-rspace: 0pt;
                vertical-align: top;
                min-width: 320px;
                margin: 0 auto;
                background-color: #f8f8fc;
                width: 100%;
              " cellpadding="0" cellspacing="0">
            <tbody>
              <tr style="vertical-align: top">
                <td style="
                      word-break: break-word;
                      border-collapse: collapse !important;
                      vertical-align: top;
                    ">
                  <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td align="center" style="background-color: #f8f8fc;"><![endif]-->
        
                  <div class="u-row-container" style="padding: 0px; background-color: transparent">
                    <div class="u-row" style="
                          margin: 0 auto;
                          min-width: 320px;
                          max-width: 600px;
                          overflow-wrap: break-word;
                          word-wrap: break-word;
                          word-break: break-word;
                          background-color: transparent;
                        ">
                      <div style="
                            border-collapse: collapse;
                            display: table;
                            width: 100%;
                            height: 100%;
                            background-color: transparent;
                          ">
                        <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding: 0px;background-color: transparent;" align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:600px;"><tr style="background-color: transparent;"><![endif]-->
        
                        <!--[if (mso)|(IE)]><td align="center" width="600" style="background-color: #dde7fe;width: 600px;padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;" valign="top"><![endif]-->
                        <div class="u-col u-col-100" style="
                              max-width: 320px;
                              min-width: 600px;
                              display: table-cell;
                              vertical-align: top;
                            ">
                          <div style="
                                background-color: #000000;
                                height: 100%;
                                width: 100% !important;
                                border-radius: 0px;
                                -webkit-border-radius: 0px;
                                -moz-border-radius: 0px;
                              ">
                            <!--[if (!mso)&(!IE)]><!-->
                            <div style="
                                  box-sizing: border-box;
                                  height: 100%;
                                  padding: 0px;
                                  border-top: 0px solid transparent;
                                  border-left: 0px solid transparent;
                                  border-right: 0px solid transparent;
                                  border-bottom: 0px solid transparent;
                                  border-radius: 0px;
                                  -webkit-border-radius: 0px;
                                  -moz-border-radius: 0px;
                                "><!--<![endif]-->
                              <table id="u_content_image_3" style="font-family: Open Sans, sans-serif" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                <tbody>
                                  <tr>
                                    <td class="v-container-padding-padding" style="
                                          overflow-wrap: break-word;
                                          word-break: break-word;
                                          padding: 25px 0px 0px;
                                          font-family: Open Sans, sans-serif;
                                        " align="left">
                                      <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                        <tr>
                                          <td style="
                                                padding-right: 0px;
                                                padding-left: 0px;
                                              " align="center">
                                            <img align="center" border="0" src="https://isuzu.autotrainacademy.com/template/login/images/bg-01.jpg" alt="LMS Isuzu" title="LMS Isuzu" style="
                                                  outline: none;
                                                  text-decoration: none;
                                                  -ms-interpolation-mode: bicubic;
                                                  clear: both;
                                                  display: inline-block !important;
                                                  border: none;
                                                  height: auto;
                                                  float: none;
                                                  width: 100%;
                                                  max-width: 600px;
                                                " width="600" class="v-src-width v-src-max-width" />
                                          </td>
                                        </tr>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
        
                              <!--[if (!mso)&(!IE)]><!-->
                            </div>
                            <!--<![endif]-->
                          </div>
                        </div>
                        <!--[if (mso)|(IE)]></td><![endif]-->
                        <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->
                      </div>
                    </div>
                  </div>
        
                  <div class="u-row-container" style="padding: 0px; background-color: transparent">
                    <div class="u-row" style="
                          margin: 0 auto;
                          min-width: 320px;
                          max-width: 600px;
                          overflow-wrap: break-word;
                          word-wrap: break-word;
                          word-break: break-word;
                          background-color: transparent;
                        ">
                      <div style="
                            border-collapse: collapse;
                            display: table;
                            width: 100%;
                            height: 100%;
                            background-color: transparent;
                          ">
                        <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding: 0px;background-color: transparent;" align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:600px;"><tr style="background-color: transparent;"><![endif]-->
        
                        <!--[if (mso)|(IE)]><td align="center" width="600" style="background-color: #bdd1f9;width: 600px;padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;" valign="top"><![endif]-->
                        <div class="u-col u-col-100" style="
                              max-width: 320px;
                              min-width: 600px;
                              display: table-cell;
                              vertical-align: top;
                            ">
                          <div style="
                                background-color: #bdd1f9;
                                height: 100%;
                                width: 100% !important;
                                border-radius: 0px;
                                -webkit-border-radius: 0px;
                                -moz-border-radius: 0px;
                              ">
                            <!--[if (!mso)&(!IE)]><!-->
                            <div style="
                                  box-sizing: border-box;
                                  height: 100%;
                                  padding: 0px;
                                  border-top: 0px solid transparent;
                                  border-left: 0px solid transparent;
                                  border-right: 0px solid transparent;
                                  border-bottom: 0px solid transparent;
                                  border-radius: 0px;
                                  -webkit-border-radius: 0px;
                                  -moz-border-radius: 0px;
                                "><!--<![endif]-->
                              <table id="u_content_heading_6" style="font-family: Open Sans, sans-serif" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                <tbody>
                                  <tr>
                                    <td class="v-container-padding-padding" style="
                                          overflow-wrap: break-word;
                                          word-break: break-word;
                                          padding: 25px 10px 50px;
                                          font-family: Open Sans, sans-serif;
                                        " align="left">
                                      <h1 class="v-font-size" style="
                                            margin: 0px;
                                            line-height: 140%;
                                            text-align: center;
                                            word-wrap: break-word;
                                            font-size: 22px;
                                          ">
                                          <strong>TIENES UN CURSO PROGRAMADO TE DEJAMOS TODOS LOS DETALLES</strong>
                                      </h1>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
        
                              <!--[if (!mso)&(!IE)]><!-->
                            </div>
                            <!--<![endif]-->
                          </div>
                        </div>
                        <!--[if (mso)|(IE)]></td><![endif]-->
                        <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->
                      </div>
                    </div>
                  </div>
        
                  <div class="u-row-container" style="padding: 0px; background-color: transparent">
                    <div class="u-row" style="
                          margin: 0 auto;
                          min-width: 320px;
                          max-width: 600px;
                          overflow-wrap: break-word;
                          word-wrap: break-word;
                          word-break: break-word;
                          background-color: transparent;
                        ">
                      <div style="
                            border-collapse: collapse;
                            display: table;
                            width: 100%;
                            height: 100%;
                            background-color: transparent;
                          ">
                        <!--[if (mso)|(IE)]><table width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td style="padding: 0px;background-color: transparent;" align="center"><table cellpadding="0" cellspacing="0" border="0" style="width:600px;"><tr style="background-color: transparent;"><![endif]-->
        
                        <!--[if (mso)|(IE)]><td align="center" width="600" style="background-color: #ffffff;width: 600px;padding: 0px;border-top: 0px solid transparent;border-left: 0px solid transparent;border-right: 0px solid transparent;border-bottom: 0px solid transparent;border-radius: 0px;-webkit-border-radius: 0px; -moz-border-radius: 0px;" valign="top"><![endif]-->
                        <div class="u-col u-col-100" style="
                              max-width: 320px;
                              min-width: 600px;
                              display: table-cell;
                              vertical-align: top;
                            ">
                          <div style="
                                background-color: #ffffff;
                                height: 100%;
                                width: 100% !important;
                                border-radius: 0px;
                                -webkit-border-radius: 0px;
                                -moz-border-radius: 0px;
                              ">
                            <!--[if (!mso)&(!IE)]><!-->
                            <div style="
                                  box-sizing: border-box;
                                  height: 100%;
                                  padding: 0px;
                                  border-top: 0px solid transparent;
                                  border-left: 0px solid transparent;
                                  border-right: 0px solid transparent;
                                  border-bottom: 0px solid transparent;
                                  border-radius: 0px;
                                  -webkit-border-radius: 0px;
                                  -moz-border-radius: 0px;
                                "><!--<![endif]-->
                              <table id="u_content_text_deprecated_7" style="font-family: Open Sans, sans-serif" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                <tbody>
                                  <tr>
                                    <td class="v-container-padding-padding" style="
                                          overflow-wrap: break-word;
                                          word-break: break-word;
                                          padding: 50px 50px 0px;
                                          font-family: Open Sans, sans-serif;
                                        " align="left">
                                      <div class="v-font-size" style="
                                            line-height: 140%;
                                            text-align: justify;
                                            word-wrap: break-word;
                                          ">
                                          <p style="line-height: 140%; font-size: 24px; margin-bottom: 20px;">
                                          <strong>Bienvenido a un mundo de aprendizaje
                                          diseñado especialmente para ti</strong></p>
        
                                            ' . $texto . '
                                      </div>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
        
                              <table id="u_content_text_deprecated_8" style="font-family: Open Sans, sans-serif" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                <tbody>
                                  <tr>
                                    <td class="v-container-padding-padding" style="
                                          overflow-wrap: break-word;
                                          word-break: break-word;
                                          padding: 25px 10px 50px 50px;
                                          font-family: Open Sans, sans-serif;
                                        " align="left">
                                      <div class="v-font-size" style="
                                            line-height: 160%;
                                            text-align: left;
                                            word-wrap: break-word;
                                          ">
                                        <p style="font-size: 14px; line-height: 160%">
                                          <strong><a style="color: #000000; text-decoration: none;" href="https://isuzu.autotrainacademy.com">Ingresa aqu&iacute;: <strong style="color: #bd272c;">isuzu.autotrainacademy.com</strong></a>
                                          </strong>
                                        </p>
                                        <p style="line-height: 140%; font-size: 14px"><strong>Muchas Gracias.</strong></p>
        
                                      </div>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
        
                              <!--[if (!mso)&(!IE)]><!-->
                            </div>
                            <!--<![endif]-->
                          </div>
                        </div>
                        <!--[if (mso)|(IE)]></td><![endif]-->
                        <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->
                      </div>
                    </div>
                  </div>
        
                  <div class="u-row-container" style="padding: 0px; background-color: transparent">
                    <div class="u-row" style="
                          margin: 0 auto;
                          min-width: 320px;
                          max-width: 600px;
                          overflow-wrap: break-word;
                          word-wrap: break-word;
                          word-break: break-word;
                          background-color: transparent;
                        ">
                      <div style="
                            border-collapse: collapse;
                            display: table;
                            width: 100%;
                            height: 100%;
                            background-color: transparent;
                          ">
                        <div class="u-col u-col-100" style="
                              max-width: 320px;
                              min-width: 600px;
                              display: table-cell;
                              vertical-align: top;
                            ">
                          <div style="
                                height: 100%;
                                width: 100% !important;
                                border-radius: 0px;
                                -webkit-border-radius: 0px;
                                -moz-border-radius: 0px;
                              ">
                            <!--[if (!mso)&(!IE)]><!-->
                            <div style="
                                  box-sizing: border-box;
                                  height: 100%;
                                  padding: 0px;
                                  border-top: 0px solid transparent;
                                  border-left: 0px solid transparent;
                                  border-right: 0px solid transparent;
                                  border-bottom: 0px solid transparent;
                                  border-radius: 0px;
                                  -webkit-border-radius: 0px;
                                  -moz-border-radius: 0px;
                                "><!--<![endif]-->
        
                              <table style="font-family: Open Sans, sans-serif" role="presentation" cellpadding="0" cellspacing="0" width="100%" border="0">
                                <tbody>
                                  <tr>
                                    <td class="v-container-padding-padding" style="
                                          overflow-wrap: break-word;
                                          word-break: break-word;
                                          padding: 0px;
                                          font-family: Open Sans, sans-serif;
                                        " align="left">
                                      <table height="0px" align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="
                                            border-collapse: collapse;
                                            table-layout: fixed;
                                            border-spacing: 0;
                                            mso-table-lspace: 0pt;
                                            mso-table-rspace: 0pt;
                                            vertical-align: top;
                                            border-top: 1px solid #bbbbbb;
                                            -ms-text-size-adjust: 100%;
                                            -webkit-text-size-adjust: 100%;
                                          ">
                                        <tbody>
                                          <tr style="vertical-align: top">
                                            <td style="
                                                  word-break: break-word;
                                                  border-collapse: collapse !important;
                                                  vertical-align: top;
                                                  font-size: 0px;
                                                  line-height: 0px;
                                                  mso-line-height-rule: exactly;
                                                  -ms-text-size-adjust: 100%;
                                                  -webkit-text-size-adjust: 100%;
                                                ">
                                              <span>&#160;</span>
                                            </td>
                                          </tr>
                                        </tbody>
                                      </table>
                                    </td>
                                  </tr>
                                </tbody>
                              </table>
        
                              <!--[if (!mso)&(!IE)]><!-->
                            </div>
                            <!--<![endif]-->
                          </div>
                        </div>
                        <!--[if (mso)|(IE)]></td><![endif]-->
                        <!--[if (mso)|(IE)]></tr></table></td></tr></table><![endif]-->
                      </div>
                    </div>
                  </div>
        
                  <!--[if (mso)|(IE)]></td></tr></table><![endif]-->
                </td>
              </tr>
            </tbody>
          </table>
          <!--[if mso]></div><![endif]-->
          <!--[if IE]></div><![endif]-->
        </body>
        
        </html>';
        try {
            //Server settings
            $mail->SMTPDebug = 0;                      //Enable verbose debug output
            $mail->isSMTP();                                            //Send using SMTP
            $mail->Host       = 'autotrainacademy.com';                     //Set the SMTP server to send through
            $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
            $mail->Username   = 'isuzu@autotrainacademy.com';                     //SMTP username
            $mail->Password   = 'ezMlFfb_PIYT';                               //SMTP password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
            $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

            //Recipients
            $mail->setFrom("isuzu@autotrainacademy.com", 'LMS');
            $mail->addAddress($destinatario);     //Add a recipient
            // $mail->addReplyTo('info@example.com', 'Information');

            //Content
            $mail->CharSet = 'UTF-8';
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = $asunto;
            $mail->Body    = $html;


            $mail->send();
            //echo 'Message has been sent';
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }
}
