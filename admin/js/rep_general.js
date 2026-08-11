$(document).ready(function(){
    // Select Placeholders
    $("#cargos").select2({
        placeholder: "Seleccione una trayectoria",
        allowClear: true
    });
    // Select Placeholders
    $('#end_date_day').bdatepicker({
        format: "yyyy-mm-dd",
        startDate: "2015-01-01"
    });
    $("#dealer_id").select2({
        placeholder: "Seleccione las empresas",
        allowClear: true
    });
    $("#countries").select2({
        placeholder: "Seleccione los paises",
        allowClear: true
    });
    $("form").on("submit", function(e) {
        let countriesSelected = $("#countries").val();
        let dealersSelected = $("#dealer_id").val();

        if (!countriesSelected || (Array.isArray(countriesSelected) && countriesSelected.length === 0) || 
            !dealersSelected || (Array.isArray(dealersSelected) && dealersSelected.length === 0)) {
            e.preventDefault(); 
            alert("Por favor, seleccione al menos un país y una empresa.");
        }
    });
});

function listarEmpresaXpais() {
    let countriesSelected = $("#countries").val() || []; 
    let dealersSelect = $("#dealer_id");
    if (countriesSelected.length === 0) {
        dealersSelect.empty(); 
        dealersSelect.append('<option value="">Todas las empresas</option>');
        dealersSelect.prop("disabled", true); 
        return; 
    }
    dealersSelect.prop("disabled", false);
    dealersSelect.empty(); 
    const allCountriesSelected = countriesSelected.includes("");
    if (allCountriesSelected) {
        countriesSelected = [""]; 
        $("#countries").val(countriesSelected); 
    }

    if (!Array.isArray(countriesSelected)) {
        countriesSelected = [];
    }

    $.ajax({
        url: 'controllers/empresasXpais.php',
        type: 'POST',
        data: { countries: countriesSelected },
        dataType: "json",
        success: function(data) {
            dealersSelect.empty(); 
            dealersSelect.append('<option value="">Todas las empresas</option>');
            data.forEach(function(dealer) {
                dealersSelect.append('<option value="' + dealer.dealer_id + '">' + dealer.dealer + '</option>');
            });
        }
    });
}




