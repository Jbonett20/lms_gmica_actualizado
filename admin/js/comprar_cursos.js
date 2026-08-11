



function atras(){
	$('.atras').click(function(){

	$('.img_pricipales').css('display','block');
	$('.img_virtuales').css('display','none');
	$('.img_precenciales').css('display','none');

   })
}


$('.img1_princ').click(function(){
	window.open('http://ejemplo.com', '_blank');
	atras()
})

$('.img2_princ').click(function(){
	alert('Estamos Creando Cursos Para Ti, Por Favor Continuar Con Cursos Virtuales');
})



$(".img1_princ").hover(function(){
 	$(".img1_princ").css({'width': '450px','transition-duration': '0.5s'});
 	
  }, function(){
		$(".img1_princ").css({'width': '532px','transition-duration': '0.5s'});
 
	});

$(".img2_princ").hover(function(){
 	$(".img2_princ").css({'width': '450px','transition-duration': '0.5s'});
 	
  }, function(){
 $(".img2_princ").css({'width': '532px','transition-duration': '0.5s'});
 
});