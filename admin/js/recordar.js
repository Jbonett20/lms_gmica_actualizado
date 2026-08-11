$(document).ready(function(){
	$('#Error_gral').css( "border-color", "#b94a48" );
	$('#Error_gral').hide();
	$('#Success_gral').css( "border-color", "#b94a48" );
	$('#Success_gral').hide();
});
function validateForm(){
	$('#Error_gral').hide();
	$('#Success_gral').hide();
	$('#email').css( "border-color", "#efefef" );
	var valid = 0;
	if($('#email').val() == ""){
		$('#email').css( "border-color", "#b94a48" );
		valid = 1;
	}
	if(valid == 0){
		return true;
	}
	else{
		return false;
	}
}