<?php include('src/seguridad.php'); ?>
<?php 
$_Validator = $_GET['Validator'];
$_Md5Hash = $_GET['Md5Hash'];
$_ScormId = $_GET['ScormId'];
$_ScoId = $_GET['ScoId'];
$_Parent = $_GET['Parent'];
$_identifier = $_GET['identifier'];
$_URLCourse = $_GET['URLCourse'];
if($_Validator != md5($_Md5Hash.$_ScormId.$_ScoId) ){
	header("location: index.php");
}
@session_start();
?>

<!DOCTYPE html>
<!--[if lt IE 7]> <html class="ie lt-ie9 lt-ie8 lt-ie7 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 7]>    <html class="ie lt-ie9 lt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if IE 8]>    <html class="ie lt-ie9 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if gt IE 8]> <html class="animations ie gt-ie8 fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"> <![endif]-->
<!--[if !IE]><!--><html class="animations fluid top-full menuh-top sticky-top sidebar sidebar-full sidebar-collapsible sidebar-width-mini sticky-sidebar sidebar-hat"><!-- <![endif]-->
<head>
	<?php include('src/tittle.php'); ?>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimum-scale=1.0, maximum-scale=1.0">
	<script language="Javascript">
	window.onbeforeunload = function exitSale(){
		console.log("Saliendo");
		parent.opener.location.reload();
	}
	window.onunload = unloadPage;
	function unloadPage(){
		console.log("Saliendo");
		parent.opener.location.reload();
	}
	/*window.onbeforeunload = function exitAlert(){
	var textillo = "Los datos que no se han guardado se perderán, siga adelante si ya vió la retroalimentación a su examen.";
	return textillo;
	}
		var API = null;*/
	</script>
	<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js">
	if (jQuery) {
	     alert("jQuery esta cargado");
	}else{
		alert(" no jQuery esta cargado");
	}
	</script> -->
</head>
	<frameset rows="0,100%,0" name="master" border="0" framespacing="0" frameborder="0" bordercolor="#999999" cz-shortcut-listen="true">
		<frame name="Frame_LMS" src="LMS_Main.php?Validator=<?php echo($_Validator); ?>&Md5Hash=<?php echo($_Md5Hash); ?>&ScormId=<?php echo($_ScormId); ?>&ScoId=<?php echo($_ScoId); ?>&Parent=<?php echo($_Parent); ?>&identifier=<?php echo($_identifier); ?>&URLCourse=<?php echo($_URLCourse); ?>" scrolling="yes" marginwidth="0" marginheight="0" noresize="" frameborder="0" border="0">
		<frame name="Content_Scorm" src="loading_scorm.php" scrolling="yes" marginwidth="0" marginheight="0" noresize="" frameborder="0" border="0">
		<frame name="API_Comunications" src="simple_blank.html" scrolling="yes" marginwidth="0" marginheight="0" noresize="" frameborder="0" border="0">
	</frameset>
</html>