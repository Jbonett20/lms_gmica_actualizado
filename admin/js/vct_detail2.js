var CameraMov;
var SAMPLE_SERVER_BASE_URL = 'https://www.gmacademy.co/assets/vct/'

//var apiKey    = '46064822',
//
// var apiKey    = '46054852',
//sessionId = '1_MX40NjA2NDgyMn5-MTUxOTIyMDcwODE4NH5Ld0dSc213akJMOXNuTk9MUFBLY3F1MDN-fg';//'1_MX40NTY5NjgzMn5-MTQ4NzI2MzkzMzA2M35NZ3FoNzVsMVVnSTVPUitHRlVUbFcxTjF-fg',
//token     = 'T1==cGFydG5lcl9pZD00NjA2NDgyMiZzaWc9YWQyOTU3YjY2NTg1MjVkMTI2OWRiMTRkMGEwOTMyYjMyNDhlN2RmNzpzZXNzaW9uX2lkPTFfTVg0ME5qQTJORGd5TW41LU1UVXhPVEl5TURjd09ERTROSDVMZDBkU2MyMTNha0pNT1hOdVRrOU1VRkJMWTNGMU1ETi1mZyZjcmVhdGVfdGltZT0xNTE5MjIwNzM1Jm5vbmNlPTAuNTI0MDU2NjI0NTgzNiZyb2xlPXB1Ymxpc2hlciZleHBpcmVfdGltZT0xNTE5ODI1NTM0JmluaXRpYWxfbGF5b3V0X2NsYXNzX2xpc3Q9'; //$('#token').val();//'T1==cGFydG5lcl9pZD00NTY5NjgzMiZzaWc9ZWQxMDVmOTA1YmFlOGJmNjNiMTJmYTk2OTk3ZDk1NDlhMWZhNmIzZDpzZXNzaW9uX2lkPTFfTVg0ME5UWTVOamd6TW41LU1UUTROekkyTXprek16QTJNMzVOWjNGb056VnNNVlZuU1RWUFVpdEhSbFZVYkZjeFRqRi1mZyZjcmVhdGVfdGltZT0xNDg3MjYzOTUzJm5vbmNlPTAuMzQ0NTc4MTczMTgyNTgwNTUmcm9sZT1wdWJsaXNoZXImZXhwaXJlX3RpbWU9MTQ4NzI4NTU1Mg==';

//
var apiKey    = '46054122', // identificador tokbox
sessionId = '2_MX40NjA1NDEyMn5-MTU4NzQ3OTg2OTE4OX5MTTNvUWNTOWJwcVI5SEhDK0pialJzRTh-fg';
token     = 'T1==cGFydG5lcl9pZD00NjA1NDEyMiZzaWc9MmViYWNmZGUyZWExM2FjNTE5NjAxNWY4YTEyOGJlN2ZhMmRkMmQ3ZDpzZXNzaW9uX2lkPTJfTVg0ME5qQTFOREV5TW41LU1UVTROelEzT1RnMk9URTRPWDVNVFROdlVXTlRPV0p3Y1ZJNVNFaERLMHBpYWxKelJUaC1mZyZjcmVhdGVfdGltZT0xNTg3NDc5ODk3Jm5vbmNlPTAuMzk0NTU3MjE0ODg0ODg5NSZyb2xlPXB1Ymxpc2hlciZleHBpcmVfdGltZT0xNTkwMDcxODk2JmluaXRpYWxfbGF5b3V0X2NsYXNzX2xpc3Q9'; // T1==cGFydG5lcl9pZD00NjA1NDEyMiZzaWc9NjE1ZTQ3MDVjMWU3YjJjN2MwZDcwNjhjMmI4YmMyODE5ZjFjNjlmMjpzZXNzaW9uX2lkPTJfTVg0ME5qQTFOREV5TW41LU1UVXlNek0yTmpVeE5UTXpNbjVhVVZaa1pETTBRMVUwVlhReGRHdGFSSE5tVDAxcGFHVi1mZyZjcmVhdGVfdGltZT0xNTIzMzY2NTMyJm5vbmNlPTAuODM5MjEzNDgyOTA2NzY4NiZyb2xlPXB1Ymxpc2hlciZleHBpcmVfdGltZT0xNTI1OTU4NTMyJmluaXRpYWxfbGF5b3V0X2NsYXNzX2xpc3Q9

// Replace this with the ID for your Chrome screen-sharing extension, which you can
// get at chrome://extensions/:
var extensionId = 'ijgfggkmnahehfeimghpomadjmmkiphd';
// If you register your domain with the the Firefox screen-sharing whitelist, instead of using
// a Firefox screen-sharing extension, set this to the Firefox version number, such as 36, in which
// your domain was added to the whitelist:
var ffWhitelistVersion; // = '36';
var session = OT.initSession(apiKey, sessionId);
session.connect(token, function(error) {
  if (error) {
    console.log('Error connecting to session: ' + error.message);
    return;
  }
  if($('#teacher_id').length){
    // publish a stream using the camera and microphone:
    var publisher = OT.initPublisher('camera-publisher',{
      insertMode: "append",
      name: 'Transmisión VCT',
      width: '180px',
      height: '135px'
    });
    session.publish(publisher);
    // document.getElementById('shareBtn').disabled = false;
    CameraMov = setInterval(CambiaDrag,10000);
  }
});
session.on('streamCreated', function(event) {
  if (event.stream.videoType === 'screen') {
    // This is a screen-sharing stream published by another client
    var subOptions = {
      insertMode: "append",
      width: '900px',
      height: '600px'
    };
    session.subscribe(event.stream, 'screen-subscriber', subOptions);
    $('#camera-subscriber').css('top','-230px');
    $('#camera-subscriber').css('left','-27px');
    CameraMov = setInterval(CambiaDrag,10000);
  } else {
    // This is a stream published by another client using the camera and microphone
    session.subscribe(event.stream, 'camera-subscriber', {
      insertMode: "append",
      name: 'Transmisión VCT',
      width: '180px',
      height: '135px'
    });
    CameraMov = setInterval(CambiaDrag,10000);
  }
});
// For Google Chrome only, register your extension by ID,
// You can find it at chrome://extensions once the extension is installed
OT.registerScreenSharingExtension('chrome', extensionId, 2);
function screenshare() {
  OT.checkScreenSharingCapability(function(response) {
    console.info(response);
    if (!response.supported || response.extensionRegistered === false) {
      alert('This browser does not support screen sharing.');
    } else if (response.extensionInstalled === false
        && (response.extensionRequired || !ffWhitelistVersion)) {
      alert('Please install the screen-sharing extension and load this page over HTTPS.');
    } else if (ffWhitelistVersion && navigator.userAgent.match(/Firefox/)
      && navigator.userAgent.match(/Firefox\/(\d+)/)[1] < ffWhitelistVersion) {
        alert('For screen sharing, please update your version of Firefox to '
          + ffWhitelistVersion + '.');
    } else {
      // Screen sharing is available. Publish the screen.
      // Create an element, but do not display it in the HTML DOM:
      var screenContainerElement = document.createElement('div');
      var screenSharingPublisher = OT.initPublisher(
        screenContainerElement,
        { videoSource : 'screen' },
        function(error) {
          if (error) {
            alert('Something went wrong: ' + error.message);
          } else {
            session.publish(
              screenSharingPublisher,
              function(error) {
                if (error) {
                  alert('Something went wrong: ' + error.message);
                }
              });
          }
        });
      }
    });
  CameraMov = setInterval(CambiaDrag,2000);
}

function startArchive(){
$.post(SAMPLE_SERVER_BASE_URL + '/start/' + sessionId);
$('#StartBTN').hide();
$('#StopBTN').show();
}
function stopArchive(){
$.post(SAMPLE_SERVER_BASE_URL + '/stop/' + archiveID);
$('#StopBTN').hide();
$('#StartBTN').show();
}
function CambiaDrag(){
clearInterval(CameraMov);
if($('#camera-publisher').length){
$('#camera-publisher').draggable();
//$('#camera-publisher').css('width','180px');
//$('#camera-publisher').css('height','135px');
}
if($('#camera-subscriber').length){
$('#camera-subscriber').draggable();
//$('#camera-subscriber').css('width','180px');
//$('#camera-subscriber').css('height','135px');
}
console.log("camera draggablle");
}

$(document).ready(function(){
// Select Placeholders
$("#contenido_interno").css("visibility","visible");
$.ajaxSetup({"cache":false});

});

function DatosVideo(var_src, var_title){
var TiempoVideo = setTimeout(function(){ Carga_DatosVideo(var_src, var_title); }, 2000);
}

function Carga_DatosVideo(var_src, var_title){
$("#TituloVideo").html(var_title);
$("#cartoonVideo").attr('src', var_src);
var video = document.getElementById("cartoonVideo");
video.play();
console.log(var_src);
}




/*
Realiza la peticion ajax y recarga el div seleccionado

function cargarDatosAjax(divs,opcion,ids,datosajax,schedule_id){
$("#"+divs).load('vct_detail_ajax2.php',{opcn:opcion, idvcts:ids, datos:datosajax, schedule:schedule_id},function(response, status, xhr){
if ( status == "error" ) {
    var msg = "Sorry but there was an error: ";
    console.log( msg + xhr.status + " " + xhr.statusText );
}
});
}//fin funcion cargarDatosAjax
/*
Carga el o los ultimos mensajes agregados a un chat
*/

/*
Carga el o los inscritos al curso
function cargarInscritos(){
var id = $("#asistentes li").last().attr("id");//id del ultimo inscrito al curso
var vct = $("#idvct").val();
$.post('vct_detail_ajax2.php',{opcn:'inscripcion',idvcts:vct,last_id:id},function(datos,status,xhr){
if(status== 'success' && datos != ''){
  $("#asistentes").append(datos);
}
});
}//fin cargarComentarios
/*
*Carga informacion en una modal
*/


$("#btn_terminar_curso").click(function(){
    $(this).prop( "disabled", true );
    var datos = {};
    datos.schedule_id = $.getURL("schedule") || 0 ;
    datos.module_id = $.getURL("id") || 0 ;
    datos.opcn = "finalizar_curso";
    $.ajax({
        url     : "controllers/vct_detail2.php",
        data    : datos,
        type    : "post",
        dataType: "json"
    })
    .done( function( data ){
        if( data.error ){
          notyfy({
              text: data.message,
              type: 'error' // alert|error|success|information|warning|primary|confirm
          });
        }else{
          notyfy({
              text: data.message,
              type: 'success' // alert|error|success|information|warning|primary|confirm
          });
          setTimeout( function(){
              window.location = "index.php";
          }, 5000 );
        }
    } )
    .always( function(){
        $('#btn_terminar_curso').prop( "disabled", false );
    } );
});
