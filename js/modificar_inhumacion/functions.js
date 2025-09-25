$(document).ready(function() {
    unableMod(true);
    // -> CARGAR INHUMADO POR DNI
    $("#numDniInh").on("blur", function (e) {
        var dni = $("#numDniInh").val();

        if (dni.length == 8) {
            $.ajax({
                method: "POST",
                url: "../../js/form_inhumacion/cargarContribuyente.php",
                data: {dni: dni}
            })
            // -> Proceso correcto
            .done(function(respuesta) {
                switch (respuesta.trim()) {
                    case "DATOS NO CARGADOS-0-0-":
                        styleText("#txtInhumado", "#numDniInh", false);
                        break;
                    default:
                        styleText("#txtInhumado", "#numDniInh", true);
                }
                let array = respuesta.split("-");
                $("#txtInhumado").html(array[0]);
                $("#lblApeYNomInh").html(array[0]);
                $("#numIdInhumado").val(array[1]);
                $("#numIdInhumado").html(array[1]);
            })
            // -> Proceso con error
            .fail(function(jqXHR, textStatus, errorThrown) {
                ajaxErrors(jqXHR, textStatus, errorThrown)
            });
        } else {
            $("#numDniInh").css("border-color", "red");
            alerta("El DNI debe contener 8 caracteres.");
            $("#txtInhumado").html("");
        }
    });

    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - 

    // -> CARGAR RESPONSABLE
    $("#numDniRes").on("blur", function (e) {
        var dni = $("#numDniRes").val();

        if (dni.length == 8) {
            $.ajax({
                method: "POST",
                url: "../../js/form_inhumacion/cargarContribuyente.php",
                data: {dni: dni}
            })
            // -> Proceso correcto
            .done(function(respuesta) {
                switch (respuesta.trim()) {
                    case "DATOS NO CARGADOS-0-0-":
                        styleText("#txtResponsable", "#numDniRes", false);
                        break;
                    default:
                        styleText("#txtResponsable", "#numDniRes", true);
                }
                let array = respuesta.split("-");
                $("#txtResponsable").val(array[0]);
                $("#numIdResponsable").val(array[1]);
                $("#numIdResponsable").html(array[1]);
                $("#numCelular").val(array[2]);
                $("#txtDomicilio").val(array[3]);
            })
            // -> Proceso con error
            .fail(function(jqXHR, textStatus, errorThrown) {
                ajaxErrors(jqXHR, textStatus, errorThrown)
            });
        } else {
            $("#numDniRes").css("border-color", "red");
            alerta("El DNI debe contener 8 caracteres.");
            $("#txtResponsable").val("");
        }
    });
});

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - 

// -> CARGAR EXPEDIENTE PARA MODIFICAR
function cargarExpedienteMod(idExpediente){
    // unableRes(false);

    $.ajax({
        method: "POST",
        url: "../../js/form_inhumacion/cargarExpediente.php",
        data: {idExpediente: idExpediente},
        dataType: "json"
    })
    // -> Proceso correcto
    .done(function(respuesta) {
        // Inhumado
        $("#numDniInh").val(respuesta.Contribuyente[0].NroDni);
        $("#txtFechaF").val(respuesta.Expediente[0].FecFallecido);

        // Localizacion
        $("#idLocInhumado").val(respuesta.LocalizacionInhumado[0].IdLocInhumado);
        $("#cboCementerio").val(respuesta.Cementerio[0].IdCementerio);
        $("#txtCiudad").val(respuesta.LocalizacionInhumado[0].Ciudad);
        $("#txtProvincia").val(respuesta.LocalizacionInhumado[0].Provincia);

        determinarLocalizacionMod(respuesta.LocalizacionInhumado[0]);

        // Responsable / Titular
        $("#cboTipoContribuyente").val(respuesta.ContribuyenteExpForm[1].IdTipoCon);
        $("#numIdResponsable").val(respuesta.Contribuyente[1].IdContribuyente);
        $("#numDniRes").val(respuesta.Contribuyente[1].NroDni);
        $("#txtResponsable").val(respuesta.Contribuyente[1].Contribuyente);
        $("#numCelular").val(respuesta.Contribuyente[1].Telefono);
        $("#txtDomicilio").val(respuesta.Contribuyente[1].Domicilio);
    })
    // -> Proceso con error
    .fail(function(jqXHR, textStatus, errorThrown) {
        ajaxErrors(jqXHR, textStatus, errorThrown)
    });
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - 

// -> DETERMINAR DATOS DE LOCALIZACION
function determinarLocalizacionMod(Localizacion) {
    for (var attr in Localizacion) {
        if (Localizacion.hasOwnProperty(attr)) { // Evita propiedades heredadas
            if (Localizacion[attr] != "") {
                $("#txt"+attr).html(Localizacion[attr]);
                // controlo tipos de localizaciones (no se realizó normalizacion de tabla)
                if (attr == "Sector" || attr == "Solar") {
                    $("#cboAreaSepultura").val(attr.toUpperCase());
                    $("#txtAreaSepultura").val(Localizacion[attr]);
                }
                if (attr == "Lado" || attr == "Fila") {
                    $("#cboDisSepultura").val(attr.toUpperCase());
                    $("#txtDisSepultura").val(Localizacion[attr]);
                }
                if (attr == "Tumba" || attr == "Nicho" || attr == "Parcela" || attr == "Nichera" || attr == "Panteon") {
                    $("#cboTipoSepultura").val(attr.toUpperCase());
                    $("#txtTipoSepultura").val(Localizacion[attr]);
                }
            }
        }
    }
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - °-

// -> DESHABILITAR O HABILITAR FORMULARIO
function unableMod(bool) {
    $("#numDniRes").prop("readonly", bool);
    styleDisabled("#numDniRes", bool);
    $("#txtResponsable").prop("readonly", bool);
    styleDisabled("#txtResponsable", bool);
    $("#numCelular").prop("readonly", bool);
    styleDisabled("#numCelular", bool);
    $("#txtDomicilio").prop("readonly", bool);
    styleDisabled("#txtDomicilio", bool);
    $("#numDniInh").prop("readonly", bool);
    styleDisabled("#numDniInh", bool);
    $("#txtFechaF").prop("readonly", bool);
    styleDisabled("#txtFechaF", bool);
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - °-

// -> ESTILIZAR COMO DESHABILITADO
function styleDisabled(elemento, bool) {
    if (bool === true) {
        $(elemento).addClass('readonly-style');
    } else {
        $(elemento).removeClass('readonly-style');
    }
}


