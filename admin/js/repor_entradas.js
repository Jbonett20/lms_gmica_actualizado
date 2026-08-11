$(document).ready(function(){
    $('#start_date, #end_date').bdatepicker({
        format: "yyyy-mm-dd",
        startDate: "2015-01-01"
    });
});

function validar() {
    let start_date = new Date($('#start_date').val());
    let end_date = new Date($('#end_date').val());
    let diasdif = end_date.getTime() - start_date.getTime();
    let contdias = Math.round(diasdif / (1000 * 60 * 60 * 24));

    if (contdias > 90) {
        alert('Seleccione una fecha no mayor a 90 días');
        return false;
    }
    return true;
}

