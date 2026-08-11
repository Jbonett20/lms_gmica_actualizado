var viendo = 0;
$(document).ready(function(){
    $("#transmision1").hide();
    $("#transmision2").hide();
});

function OpcnVideo(IdVideo){
	if(viendo==0){
		viendo = 1;
		$("#transmision"+IdVideo).show();
		$('#BtnVer'+IdVideo).html('Ocultar ');
	}else{
		viendo = 0;
		$("#transmision"+IdVideo).hide();
		$('#BtnVer'+IdVideo).html('Ver ');
	}
}