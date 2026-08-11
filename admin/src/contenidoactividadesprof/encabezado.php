<style>
    .btn-group .btn {
        margin-left: 5px !important;
        border-radius: 5px  !important;
        box-shadow: 1px 2px solid rgba(0, 0, 0, 0.5) !important;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1), 0 2px 10px rgba(0, 0, 0, 0.1) !important;
        border-radius: 4px;
    }

    .btn-group .btn.destacado {
        background-color: #0f91a2; 
        color: white;
        border-color: #0f91a2;
		margin-left: 5px !important;
    }

    .btn-group .btn.destacado:hover {
        background-color: #808080; 
        border-color: #808080; 
    }
</style>

    <div class="btn-group pull-right" id="botones_guias">
        <a href="cursos_prof_estados.php" id="btn-est-curso" class="btn btn-default mr-2">Estados de los Cursos</a>
        <a href="dashboard_ins.php"  class="btn btn-default" id="btn-cal-asi">Calificar Asistencia</a>
        <a href="calificaciones_actividades_prof.php"  id="btn-cal-act" class="btn btn-default mr-2">Calificar Actividades</a>
    </div>


<script>
const link = window.location.href;
 let urlActual=link.split('/'); 
 let datoUrl=urlActual[urlActual.length-1];
 switch(datoUrl){
     case "cursos_prof_estados.php":
        document.getElementById('btn-est-curso').classList.add('destacado');
        break;
    case "calificaciones_actividades_prof.php":
        document.getElementById('btn-cal-act').classList.add('destacado');
        break;
    case "dashboard_ins.php":
        document.getElementById('btn-cal-asi').classList.add('destacado');
        break;
 }
</script>
