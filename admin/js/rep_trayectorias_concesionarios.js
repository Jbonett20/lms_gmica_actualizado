$(document).ready(function(){
    // Select Placeholders
    $('#end_date_day').bdatepicker({
        format: "yyyy-mm-dd",
        startDate: "2015-01-01"
    });
    $('#start_date_day').bdatepicker({
        format: "yyyy-mm-dd",
        startDate: "2015-01-01"
    });

$( "#formulario_usuarios" ).submit(function( event ) {
    if(validacion()){
    	console.log('SI entro al si');
    	return true;
    }
    console.log('No entro al si');
    return false;
    //event.preventDefault();
});



 $("#start_date_day").keypress(function(tecla) {
        if(tecla.charCode < 48 || tecla.charCode > 57) return false;
    });

    $("#end_date_day").keypress(function(tecla) {
        if(tecla.charCode < 48 || tecla.charCode > 57) return false;
    });

});



function validacion() {

  	s_date = document.getElementById("start_date_day").value;
  	e_date = document.getElementById("end_date_day").value;

    $('#start_date_day').css( "border-color", "#ffffff" );
    $('#end_date_day').css( "border-color", "#ffffff" );
   
	if( s_date == '' & e_date == '') {
	// alert('Complete la informacion antes de consultarla');
    $('#start_date_day').css( "border-color", "#b94a48" );
    $('#end_date_day').css( "border-color", "#b94a48");
    $( "#start_date_day" ).focus();
    return false;
    } 
     else if($('#start_date_day').val() == ""){
        $('#start_date_day').css( "border-color", "#b94a48" );
        $( "#start_date_day" ).focus();
    return false;
    } else if($('#end_date_day').val() == ""){
        $('#end_date_day').css( "border-color", "#b94a48" );
        $( "#end_date_day" ).focus();
    return false;
    } 
    return true;
    }
