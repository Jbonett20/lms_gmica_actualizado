//var Timer_Not = setTimeout('Init_Not()', 10000);

/*$(document).ready(function(){
    Timer_Not.set({ time : 5000, autostart : true });
});*/

var antes = (new Date()).getTime();
var URLactual = jQuery(location).attr('href');
var URLsearch = window.location.search;

function RegistraNav(){
    var despues = (new Date()).getTime();
    tiempo = (antes-despues) / 1000;
    tiempo = tiempo * (-1);
    var data = new FormData();
    data.append('section',URLactual);
    data.append('element_id',URLsearch);
    data.append('table_ref','');
    data.append('time_navigation',tiempo);
    data.append('opcn','RegNav');
    var url = "controllers/usuarios_all.php";
    $.ajax({
        url:url,
        type:'post',
        contentType:false,
        data:data,
        processData:false,
        dataType: "json",
        cache:false,
        success: function(data) {
            /*if(data.resultado=="SI"){
                notyfy({
                    text: 'Muchas gracias, hemos recibido tu like! ',
                    type: 'success' // alert|error|success|information|warning|primary|confirm
                });
                var Cantlikes = parseInt($('#CantLikes'+news_id).text());
                $('#CantLikes'+news_id).text(Cantlikes+1);
            }else{
                notyfy({
                    text: 'Ya votaste por esta multimedia anteriormente, muchas gracias',
                    type: 'warning' // alert|error|success|information|warning|primary|confirm
                });
            }*/
        }
    });
}

window.onbeforeunload = function() {
    RegistraNav();
};

function Init_Not(){
	var CantMsg = $('#CantNR_Mensajes').html();
	var CantNot = $('#CantNR_Notificaciones').html();
	$('#Notificaciones_Div').load('src/notifications_delay.php', function(response, status, xhr){
	});
	//console.log('msg:'+CantMsg+' not:'+CantNot);
	Timer_Not = setTimeout('Init_Not()', 10000);
}

/*function justNumbers(e) {
    var keynum = window.event ? window.event.keyCode : e.which;
    if ( keynum == 8 ) return true;
    return /\d/.test(String.fromCharCode(keynum));
}*/

function justNumbers(e){
    var keynum = window.event ? window.event.keyCode : e.which;
    if (keynum == 8)
    return true;
    return /\d/.test(String.fromCharCode(keynum));
}

function justNumbersP(e){
    var keynum = window.event ? window.event.keyCode : e.which;
    if ((keynum == 8) || (keynum == 46))
    return true;
    return /\d/.test(String.fromCharCode(keynum));
}

function justNumbersCal(e,t){
    console.log($(t).val());
    console.log(e.key);
    var keynum = window.event ? window.event.keyCode : e.which;
    if (keynum == 8)
    return true;
    return /\d/.test(String.fromCharCode(keynum));
}

//Funcion para capturar las variables de la URL, se utiliza así var id_url = $.get("id");
(function($) {
    $.getURL = function(key)   {
        key = key.replace(/[\[]/, '\\[');
        key = key.replace(/[\]]/, '\\]');
        var pattern = "[\\?&]" + key + "=([^&#]*)";
        var regex = new RegExp(pattern);
        var url = unescape(window.location.href);
        var results = regex.exec(url);
        if (results === null) {
            return null;
        } else {
            return results[1];
        }
    }
})(jQuery);

//Funcion para previsualizar imagenes
( function( $ ){
    $.fn.extend({
        setImagen:function( parametro ){
            return this.each( function(){
                $(this).change( function( event ){
                    var file = event.target.files[0];
                    if ( file ) {
                        var reader = new FileReader();
                        reader.onload = function( e ) {
                            var img = $('#'+parametro);
                            img.attr('src', e.target.result);
                            // console.log( img );
                        }
                        reader.readAsDataURL(file);
                    }
                } );
            } );
        }
    });
} )(jQuery);
