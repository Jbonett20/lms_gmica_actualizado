<?php
@session_start();
include_once('models/LMS.php');
$LMSs_Class = new LMSs();
$_varIntento = $_POST['cmicore_Attempt'];
//var_dump($_POST);
	if(isset($_POST['cmicorelessonlocation']) && $_POST['cmicorelessonlocation']!="" ){
		$LMSs_Class->InsertaValue($_POST['iScoID'],'cmicorelessonlocation',$_POST['cmicorelessonlocation'],$_varIntento);
	}
	if(isset($_POST['cmicorelessonstatus']) && $_POST['cmicorelessonstatus']!="" ){
		$LMSs_Class->InsertaValue($_POST['iScoID'],'cmicorelessonstatus',$_POST['cmicorelessonstatus'],$_varIntento);
	}
	if(isset($_POST['cmicoreentry']) && $_POST['cmicoreentry']!="" ){
		$LMSs_Class->InsertaValue($_POST['iScoID'],'cmicoreentry',$_POST['cmicoreentry'],$_varIntento);
	}
	if(isset($_POST['cmicorescoreraw']) && $_POST['cmicorescoreraw']!="" ){
		$LMSs_Class->InsertaValue($_POST['iScoID'],'cmicorescoreraw',$_POST['cmicorescoreraw'],$_varIntento);
	}
	if(isset($_POST['cmicoretotaltime']) && $_POST['cmicoretotaltime']!="0000:00:00.00" ){
		$LMSs_Class->InsertaValue($_POST['iScoID'],'cmicoretotaltime',$_POST['cmicoretotaltime'],$_varIntento);
	}
	if(isset($_POST['cmicoreexit']) && $_POST['cmicoreexit']!="" ){
		$LMSs_Class->InsertaValue($_POST['iScoID'],'cmicoreexit',$_POST['cmicoreexit'],$_varIntento);
	}
	if(isset($_POST['cmicoresessiontime']) && $_POST['cmicoresessiontime']!="" ){
		$LMSs_Class->InsertaValue($_POST['iScoID'],'cmicoresessiontime',$_POST['cmicoresessiontime'],$_varIntento);
	}
	if(isset($_POST['cmisuspenddata']) && $_POST['cmisuspenddata']!="" ){
		$LMSs_Class->InsertaValue($_POST['iScoID'],'cmisuspenddata',$_POST['cmisuspenddata'],$_varIntento);
	}
	if(isset($_POST['cmilaunchdata']) && $_POST['cmilaunchdata']!="" ){
		$LMSs_Class->InsertaValue($_POST['iScoID'],'cmilaunchdata',$_POST['cmilaunchdata'],$_varIntento);
	}
	if(isset($_POST['cmicorescoremax']) && $_POST['cmicorescoremax']!="" ){
		$LMSs_Class->InsertaValue($_POST['iScoID'],'cmicorescoremax',$_POST['cmicorescoremax'],$_varIntento);
	}
	if(isset($_POST['cmicorescoremin']) && $_POST['cmicorescoremin']!="" ){
		$LMSs_Class->InsertaValue($_POST['iScoID'],'cmicorescoremin',$_POST['cmicorescoremin'],$_varIntento);
	}
	if(isset($_POST['cmicomments']) && $_POST['cmicomments']!="" ){
		$LMSs_Class->InsertaValue($_POST['iScoID'],'cmicomments',$_POST['cmicomments'],$_varIntento);
	}
	if(isset($_POST['cmistudentdatamasteryscore']) && $_POST['cmistudentdatamasteryscore']!="" ){
		$LMSs_Class->InsertaValue($_POST['iScoID'],'cmistudentdatamasteryscore',$_POST['cmistudentdatamasteryscore'],$_varIntento);
	}
	if(isset($_POST['cmistudentdatamaxtimeallowed']) && $_POST['cmistudentdatamaxtimeallowed']!="" ){
		$LMSs_Class->InsertaValue($_POST['iScoID'],'cmistudentdatamaxtimeallowed',$_POST['cmistudentdatamaxtimeallowed'],$_varIntento);
	}
	if(isset($_POST['cmistudentpreferenceaudio']) && $_POST['cmistudentpreferenceaudio']!="0" ){
		$LMSs_Class->InsertaValue($_POST['iScoID'],'cmistudentpreferenceaudio',$_POST['cmistudentpreferenceaudio'],$_varIntento);
	}
	if(isset($_POST['cmistudentpreferencespeed']) && $_POST['cmistudentpreferencespeed']!="0" ){
		$LMSs_Class->InsertaValue($_POST['iScoID'],'cmistudentpreferencespeed',$_POST['cmistudentpreferencespeed'],$_varIntento);
	}
	if(isset($_POST['cmistudentpreferencetext']) && $_POST['cmistudentpreferencetext']!="0" ){
		$LMSs_Class->InsertaValue($_POST['iScoID'],'cmistudentpreferencetext',$_POST['cmistudentpreferencetext'],$_varIntento);
	}
unset($LMSs_Class);
?>