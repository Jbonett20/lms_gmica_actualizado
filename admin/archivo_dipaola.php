<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<?php
include_once('../config/database.php');
include_once('../config/config.php');
$fecha = date('Y-m-d');
$query = "SELECT w.date_creation AS fecha, w.identification AS codigo, w.redentioncode AS codigo_producto, w.name_product AS Nombre_producto, '1' AS cantidad, w.km_product AS Kilometros_redimidos, w.size AS talla, '' as descripcion
FROM ludus_clubaward w, ludus_clubproducts p
WHERE w.redentioncode = p.redentioncode
AND w.date_creation > '".$fecha." 00:00:00'";
$DataBase_Acciones = new Database();
$Rows_config = $DataBase_Acciones->SQL_SelectMultipleRows($query);
$cantidad_datos = count($Rows_config);
if($cantidad_datos>0){
	$elCSV = utf8_decode('"fecha";"código";"código_producto";"Nombre_producto";"cantidad";"Kilómetros_redimidos";"talla";"descripcion"');
    $elCSV .= "\r\n";
    $csvName_ftp = "RedencionesGM_". date('Ymd') .".csv";
    $csvName = "../assets/filesDipaola/RedencionesGM_". date('Ymd') .".csv";
    $fileHandle = fopen($csvName, 'w') or die('Can\'t create .csv file, try again later.');
    foreach ($Rows_config as $iID => $data) {
    	$elCSV .= '"'.$data['fecha'].'";"'.$data['codigo'].'";"'.$data['codigo_producto'].'";"'.$data['Nombre_producto'].'";"1";"'.$data['Kilometros_redimidos'].'";"'.$data['talla'].'";""'."\r\n";
    }
    fwrite($fileHandle, $elCSV);
    fclose($fileHandle);
    if (file_exists($csvName)) {
    $host			= "ftp.dipaola.com.co";
		$port			= 21;
		$user			= "ftpClubLideres";
		$password	= "Club*2017";
		$ruta			= "";

		$id_ftp = ftp_connect($host,$port);
		ftp_login ($id_ftp, $user, $password);
		ftp_pasv ($id_ftp, false);

		ftp_chdir ($id_ftp, "/Redenciones");
		ftp_put($id_ftp,$csvName_ftp,$csvName,FTP_BINARY);
    }
}
