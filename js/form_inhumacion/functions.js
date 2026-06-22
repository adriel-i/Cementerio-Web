// .numDniInh

$(document).ready(function() {

    // -> LIMITAR CARACTERES
    limitarCaracteres("#txtLetra",1);
    limitarCaracteres("#txtAnio",4);
    unableForm(true);
    deshabilitarBoton("#btnGuardar", true);

    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -    

    // HABILITAR DIV EXPEDIENTE Y ALMACENAR TRAMITES
    $(".listTramites").on("input", function () {
        var selectedItems = [];
        // Obtener todos los checkboxes seleccionados
        $('input[name="itemsTramites[]"]:checked').each(function() {
            selectedItems.push($(this).val());
        });
        // Habilitar div si selecciona x
        if (selectedItems.length > 0) {
            if (selectedItems.includes('5')) {
                $("#divNroExp").prop('hidden', false);
                limpiarControlesForm()
                unableForm(true);
            } else {
                $("#divNroExp").prop('hidden', true);
                $("#divCard").prop('hidden', true);
                limpiarControlesForm()
                unableForm(false);
            }
        } else {
            unableForm(true);
        }
    });

    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

    // -> CARGA EL EXPEDIENTE SI EXISTE
    $("#txtAnio").on("input", function() {
        var valor = $(this).val();
        if (valor.length === 4) {
            validarExpediente()
        }
    });
    // -> CARGA EL EXPEDIENTE SI 
    $("#txtNumero").on("blur", function() {
        var valor = $("#txtAnio").val();
        if (valor.length > 0) {
            validarExpediente()
        }
    });
     // -> CARGA EL EXPEDIENTE SI 
    $("#txtLetra").on("blur", function() {
        var valor = $("#txtAnio").val();
        if (valor.length > 0) {
            validarExpediente()
        }
    });

    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

    // -> CARGAR INHUMADO POR DNI
    $("#numDniInh").on("blur", function (e) {
        var dni = $("#numDniInh").val();
        if (dni.length == 8) {
            carInh(dni)
        } else {
            styleText(
                texto="#txtInhumado", 
                txtbox="#numDniInh", 
                bool=false
            );
            alerta("El DNI debe contener 8 caracteres.");
            $("#txtInhumado").html("");
        }
    });

    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

    // -> CARGAR RESPONSABLE
    $("#numDniRes").on("blur", function (e) {
        var dni = $("#numDniRes").val();
        if (dni.length == 8) {
            cargarCon(dni);
        } else {
            styleText(
                texto="#spanResponsable", 
                txtbox="#numDniRes", 
                bool=false
            );
            alerta("El DNI debe contener 8 caracteres.");
            $("#txtResponsable").html("");
        }
    });

    // HABILITAR DIV EXPEDIENTE Y ALMACENAR TRAMITES
    $("#comprobante").on("click", function () {
        window.location.href = 'generar_comprobante.php?idExpediente='+5;
    });


    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

    // -> VERIFIAR ID POST
    let idExpForm = $("#idExpForm").val();

    if (idExpForm > 0) {
        cargarDatosExpediente(idExpForm);
        styleExitoExp();

        $("#idExpediente").val(respuesta.trim());
        $("#idExpediente").html(respuesta.trim());
        unableForm(true);
        
    }

    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

    // ->CLICK BOTON CARGA INHUMADO
    $("#btnPopUpInh").on("click", function () {
        mostrarCargaContInh();
    });

    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

    // -> CLICK BOTON CARGA RESPONSABLE
    $("#btnPopUpRes").on("click", function () {
        mostrarCargaCont();
    });

    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

    // -> CLICK BOTON CARGA DOMICILIO
    $("#btnPopUpDom").on("click", function () {
        mostrarCargaDom();
    });

    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

    // -> CLICK BOTON CARGA DOMICILIO
    $("#btnPopUpCel").on("click", function () {
        mostrarCargaCel();
    });


    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

    // -> ESCRIBIR CUANDO CAMBIA A NICHERA O PANTEON
    $("#cboTipoSepultura").on("change", function () {
        if ($(this).val() == "NICHERA" || $(this).val() == "PANTEON") {
            $("#txtTipoSepultura").val("Titular: ");
        } else {
            $("#txtTipoSepultura").val("");
            $("#txtTipoSepultura").placeholder("X");

        }
    });
});


// |||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||
// ---------------------------------------------------------------------------------------------------
// |||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||||


// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> ESTILO ERROR
function styleErrorExp() {
    styleText("#numExpediente", "#txtLetra", false);
    styleText("#numExpediente", "#txtNumero", false);
    styleText("#numExpediente", "#txtAnio", false);
    $("#numExpediente").html("EXPEDIENTE INEXISTENTE");
    $("#divCard").prop('hidden', true);

    $("#numDniInh").val("");
    $("#txtInhumado").html("");
    $("#txtFechaF").val("");

    unableForm(true)
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> ESTILO CORRECTO
function styleExitoExp() {
    styleText("#numExpediente", "#txtLetra", true);
    styleText("#numExpediente", "#txtNumero", true);
    styleText("#numExpediente", "#txtAnio", true);
    $("#numExpediente").html("");
    $("#divCard").prop('hidden', false);

    unableForm(false)

    $("#numDniInh").prop('readonly', true);
    styleDisabled("#numDniInh", true);
    $("#numDniInh").attr('tabindex', '-1')
    
    $("#txtFechaF").prop('readonly', true);
    styleDisabled("#txtFechaF", true);
    $("#txtFechaF").attr('tabindex', '-1')
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> LIMPIAR CONTROLES DE FORMULARIO
function limpiarControlesForm() {
    $(".col-md-6 input").val("");
    $(".col-md-6 select").index(0);
    $(".mb-3 select").index(0);
    $(".col-12 button").val("");
    $("#divNroExp input").val("");
    $("#txtInhumado").html("");
    $("#idExpediente").val("0");
    $("#idExpediente").html("0");
    styleText("#numExpediente", "#txtLetra", true);
    styleText("#numExpediente", "#txtNumero", true);
    styleText("#numExpediente", "#txtAnio", true);
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> VALIDAR EXPEDIENTE
function validarExpediente() {
    var letra = $("#txtLetra").val();
    var numero = $("#txtNumero").val();
    var anio = $("#txtAnio").val();

    var nroExpediente = letra + "-" + numero + "-" + anio;

    $.ajax({
        method: "POST",
        url: "../../js/form_inhumacion/cargarExpedienteId.php",
        data: {nroExpediente: nroExpediente}
    })
    // -> Proceso correcto
    .done(function(respuesta) {
        switch (respuesta.trim()) {
            case "0":
                styleErrorExp();
                break;
            default:
                cargarDatosExpediente(respuesta.trim());
                styleExitoExp();
        }
        $("#idExpediente").val(respuesta.trim());
        $("#idExpediente").html(respuesta.trim());
    })
    // -> Proceso con error
    .fail(function(jqXHR, textStatus, errorThrown) {
        ajaxErrors(jqXHR, textStatus, errorThrown)
    });
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> CARGAR DATOS DEL EXPEDIENTE
function cargarDatosExpediente(idExpediente){
    $.ajax({
        method: "POST",
        url: "../../js/form_inhumacion/cargarExpediente.php",
        data: {idExpediente: idExpediente},
        dataType: "json"
    })
    // -> Proceso correcto
    .done(function(respuesta) {

        // Inhumado
        $("#lblDniInh").html(respuesta.Contribuyente[0].NroDni);
        $("#lblFechaFal").html(respuesta.Expediente[0].FecFallecido);

        // Localizacion
        $("#lblCementerio").html(respuesta.Cementerio[0].Nombre);
        determinarLocalizacionNew(respuesta.LocalizacionInhumado[0]);

        // Responsable / Titular
        $("#lblDniEnc").html(respuesta.Contribuyente[1].NroDni);
        $("#lblApeYNomEnc").html(respuesta.Contribuyente[1].Contribuyente);
        $("#lblCelular").html(respuesta.Contribuyente[1].Telefono);

        $("#lblDomicilio").html(
            " B.° " + respuesta.Domicilio[0].Barrio +
            " ,C/ " + respuesta.Domicilio[0].Calle + 
            " ,N° " + respuesta.Domicilio[0].Altura + 
            " ,Det. " + respuesta.Domicilio[0].Domicilio
        );

        // DOMICILIO
        $("#lblConEnc").html(respuesta.TipoContribuyente[1].Descripcion);

        // FORMULARIO
        $("#numDniInh").val(respuesta.Contribuyente[0].NroDni);
        setTimeout(function() { 
            $("#numDniInh").blur();
        }, 10);

        $("#txtFechaF").val(respuesta.Expediente[0].FecFallecido);
        $("#hUbicacion").html("Datos de Traslado");

    })
    // -> Proceso con error
    .fail(function(jqXHR, textStatus, errorThrown) {
        ajaxErrors(jqXHR, textStatus, errorThrown)
    });
}


// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> DETERMINAR DATOS DE LOCALIZACION
function determinarLocalizacionNew(Localizacion) {
    for (var attr in Localizacion) {
        if (Localizacion.hasOwnProperty(attr)) { // Evita propiedades heredadas
            if (Localizacion[attr] != "") {
                $("#lbl"+attr).html(Localizacion[attr]);
                // controlo tipos de localizaciones (no se realizó normalizacion de tabla)
                if (attr == "Sector" || attr == "Solar") {
                    $("#lblAreaSep").html(attr.toUpperCase() + " — " + Localizacion[attr]);
                }
                if (attr == "Lado" || attr == "Fila") {
                    $("#lblDisSep").html(attr.toUpperCase() + " — " + Localizacion[attr]);
                }
                if (attr == "Tumba" || attr == "Nicho" || attr == "Parcela" || attr == "Nichera" || attr == "Panteon") {
                    $("#lblTipoSep").html(attr.toUpperCase() + " — " + Localizacion[attr]);
                }
            }
        }
    }
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> DESHABILITAR O HABILITAR FORMULARIO
function unableForm(bool) {
    $(".col-md-6 input").prop("readonly", bool);
    styleDisabled(".col-md-6 input", bool);
    $(".col-md-6 select").prop("readonly", bool);
    styleDisabled(".col-md-6 select", bool);
    $(".mb-3 select").prop("readonly", bool);
    styleDisabled(".mb-3 select", bool);
}

// -> DESHABILITAR O HABILITAR BOTON
function deshabilitarBoton(btn, bool) {
    $(btn).prop("readonly", bool);
    styleDisabled(btn, bool);
    $(btn).prop("hidden", bool);
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> ESTILIZAR COMO DESHABILITADO
function styleDisabled(elemento, bool) {
    if (bool === true) {
        $(elemento).addClass('readonly-style');
    } else {
        $(elemento).removeClass('readonly-style');
    }
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// HACER POR AJAX
// -> ABRIR CARGAR CONTRIBUYENTE INHUMADO
function mostrarCargaContInh() {
    Swal.fire({
        html: `
            <div class="item" id="main" style="text-align: left;  font-size: 14px;">
                <form class="row g-2" id="formContribu" method="POST" onsubmit="return false;" action="../contribuyente/procesar_carga.php?proceso=INH">
                    <hr>
                    <div class="mb-0 translucido">
                        <label for="numCuitInh" class="form-label">CUIT</label>
                        <input  type="text" style="font-size: 14px;" class="onlyNum form-control cuit" id="numCuitInh" name="numCuitInh" placeholder="SIN PUNTOS">
                    </div>

                    <div class="mb-0 translucido">
                        <label for="txtAyNInh" class="form-label">Apellido y Nombre</label>
                        <input  type="text" style="font-size: 14px;" class="form-control" id="txtAyNInh" name="txtAyNInh">
                        <input type="number" style="font-size: 14px;" name="numIdResponsable" id="numIdResponsable" hidden>
                    </div>

                    <div class="mb-0 translucido">
                        <label for="txtFechaNacINH" class="form-label fecha">Fecha Nacimiento</label>
                        <input  type="text" style="font-size: 14px;" class="form-control fecha" id="txtFechaNacINH" name="txtFechaNacINH" onblur="validarFecha(this.value)" placeholder="DD/MM/AAAA" required>
                        <span class="errorFecha" hidden style="color:red"></span>
                    </div>

                    <div class="mb-0 translucido">
                        <label for="cboSexoInh" class="form-label">Sexo</label>
                        <select id="cboSexoInh" style="font-size: 14px;" class="form-select" name="cboSexoInh" required>
                            <option selected>Seleccionar</option>
                            <option value="M">Masculino</option>
                            <option value="F">Femenino</option>
                        </select>
                    </div>

                    <div class="mb-0">
                        <label for="cboEstCivInh" class="form-label">Estado Civil</label>
                        <select id="cboEstCivInh" style="font-size: 14px;" class="form-select" name="cboEstCivInh" required>
                            <option selected>Seleccionar</option>
                            ${opcEstadoCivilHTML}
                        </select>
                    </div>

                    <div class="col-12 no-print margin-bottom">
                        <button type="submit" class="btn btn-primary rounded-btn" id="btnGuardar" hidden>
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        `,
        showCloseButton: true,
        focusConfirm: false,
        showConfirmButton: true,
        confirmButtonText: "Guardar",
        customClass: {
            confirmButton: 'btn rounded-btn btn-primary',
            cancelButton: 'rounded-btn'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // window.location.href = 'modules/contribuyente/procesar_carga.php';
            $.ajax({
                method: "POST",
                url: "../../modules/contribuyente/procesar_carga.php",
                data: {
                    proceso: "INH",
                    numCuitInh: $('#numCuitInh').val(),
                    txtAyNInh: $('#txtAyNInh').val(),
                    txtFechaNacINH: $('#txtFechaNacINH').val(),
                    cboSexoInh: $('#cboSexoInh').val(),
                    cboEstCivInh: $('#cboEstCivInh').val(),
                }
            })
            // -> Proceso correcto
            .done(function(respuesta) {
                // ALERTA EXITO
                alertaExito("Datos cargados con exito!");

                $('#numDniInh').val(respuesta.INH[0].dni);

                // DESHABILITAR Y HABILITAR BOTONES
                deshabilitarBoton("#btnPopUpRes", true);
                deshabilitarBoton("#btnGuardar", false);

                // VOLVER A CARGAR DATOS DE INHUMADO
                carInh($("#numDniInh").val());
                styleText("", "#numDniInh", true);
            })
            // -> Proceso con error
            .fail(function(jqXHR, textStatus, errorThrown) {
                ajaxErrors(jqXHR, textStatus, errorThrown)
            });
        }
    });
}



// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> VALIDAR FECHA
function validarFecha(fecha) {
    let fechaSpl = fecha.split('/');
    let dia = fechaSpl[0];
    let mes = fechaSpl[1];
    let anio = fechaSpl[2];

    const fechaActual = new Date();
    const anioActual = fechaActual.getFullYear();

    if (dia < 1 | dia > 31) {
        $(".errorFecha").html('el día no es válido');
        $(".errorFecha").prop('hidden', false);
    }
    else if (mes < 1 | mes > 12) {
        $(".errorFecha").html('el mes no es válido');
        $(".errorFecha").prop('hidden', false);
    }
    else if (anio > anioActual) {
        $(".errorFecha").html('el año no es válido');
        $(".errorFecha").prop('hidden', false);
    }
    else {
        $(".errorFecha").html('');
        $(".errorFecha").prop('hidden', true);
    }
}





// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> ABRIR CARGAR CONTRIBUYENTE INHUMADO
function mostrarCargaCont() {
    showSwalConSelect2({
        html: `
            <div class="item form-min" id="main" style="text-align: left;  font-size: 14px;">
                <form class="row g-2 swalert-cont" id="formContribu" method="POST" action="../contribuyente/procesar_carga.php?proceso=RES">
                    <h4 style="font-size: 16px" id="hUbicacion" class="">Datos Personales</h4>
                    <hr>
                    <div class="col-md-6">
                        <label for="numCuitRes" class="form-label">CUIT</label>
                        <input  type="text" style="font-size: 14px;" class="onlyNum form-control cuit" id="numCuitRes" name="numCuitRes" placeholder="SIN PUNTOS" required>
                    </div>

                    <div class="col-md-6">
                        <label for="txtAyNRes" class="form-label">Apellido y Nombre</label>
                        <input  type="text" style="font-size: 14px;" class="form-control" id="txtAyNRes" name="txtAyNRes" required>
                        <input type="number" style="font-size: 14px;" name="numIdResponsable" id="numIdResponsable" hidden>
                    </div>

                    <div class="col-md-6">
                        <label for="txtFechaNacRes" class="form-label fecha">Fecha Nacimiento</label>
                        <input  type="text" style="font-size: 14px;" class="form-control fecha" id="txtFechaNacRes" name="txtFechaNacRes" placeholder="DD/MM/AAAA" required>
                        <span class="errorFecha" style="color: red;" hidden></span>
                    </div>

                   <div class="col-md-6">
                        <label for="cboSexoRes" class="form-label">Sexo</label>
                        <select id="cboSexoRes" style="font-size: 14px;" class="form-select" name="cboSexoRes" required>
                            <option selected>Seleccionar</option>
                            <option value="M">Masculino</option>
                            <option value="F">Femenino</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="cboEstCiv" class="form-label">Estado Civil</label>
                        <select id="cboEstCiv" style="font-size: 14px;" class="form-select" name="cboEstCiv" required>
                            <option selected>Seleccionar</option>
                            ${opcEstadoCivilHTML}
                        </select>
                    </div>

                    <!-- CONTACTO -->

                    <h4 style="font-size: 16px" id="hUbicacion" class="">Datos de Contacto</h4>
                    <hr>

                    <div class="col-md-6">
                        <label for="txtEmail" class="form-label">Correo Electrónico</label>
                        <input  type="text" style="font-size: 14px;" class="form-control" id="txtEmail" name="txtEmail">
                    </div>

                    <div class="col-md-6">
                        <label for="numTel" class="form-label">Telefono</label>
                        <input  type="text" style="font-size: 14px;" class="form-control onlyNum" id="numTel" name="numTel" required>
                    </div>

                    <!-- DOMICILIO -->

                    <h4 style="font-size: 16px" id="hUbicacion" class="">Datos de Domicilio</h4>
                    <hr>
                    <div class="col-md-6 ">
                        <label for="cboBarrio" class="form-label">Barrio</label>
                        <select style="font-size: 14px;"  class="form-select select2" id="cboBarrio" name="cboBarrio" data-live-search="true" >
                            <option value="NULL" selected>Seleccionar</option>
                            ${opcBarriosHTML}
                        </select>
                    </div>

                    <div class="col-md-6 ">
                        <label for="cboCalle" class="form-label">Calle</label>
                        <select style="font-size: 14px;"  class="form-select select2" id="cboCalle" name="cboCalle" data-live-search="true" >
                            <option value="NULL" selected>Seleccionar</option>
                            ${opcCallesHTML}
                        </select>
                    </div>

                    <div class="col-md-6 ">
                        <label for="txtAltura" class="form-label">Altura</label>
                        <input style="font-size: 14px;"   type="text" class="form-control onlyNum" id="txtAltura" name="txtAltura" placeholder="0000" >
                    </div>

                    <div class="col-md-6 ">
                        <label for="txtDomicilio" class="form-label">Observaciones</label>
                        <input style="font-size: 14px;"   type="text" class="form-control" id="txtDomicilio" name="txtDomicilio" placeholder="Datos adicionales de domicilio" >
                    </div>
                </form>
            </div>
        `,
        showCloseButton: false,
        focusConfirm: true,
        showConfirmButton: true,
        confirmButtonText: "Guardar",
        customClass: {
            confirmButton: 'btn rounded-btn btn-primary',
            cancelButton: 'rounded-btn'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // window.location.href = 'modules/contribuyentes/procesar_carga.php';
            $.ajax({
                method: "POST",
                url: "../../modules/contribuyente/procesar_carga.php",
                data: {
                    proceso: "RES",
                    numCuitRes: $('#numCuitRes').val(),
                    txtAyNRes: $('#txtAyNRes').val(),
                    txtFechaNacRes: $('#txtFechaNacRes').val(),
                    cboSexoRes: $('#cboSexoRes').val(),
                    cboEstCiv: $('#cboEstCiv').val(),
                    txtEmail: $('#txtEmail').val(),
                    numTel: $('#numTel').val(),
                    cboBarrio: $('#cboBarrio').val(),
                    cboCalle: $('#cboCalle').val(),
                    txtAltura: $('#txtAltura').val(),
                    txtDomicilio: $('#txtDomicilio').val(),
                }
            })
            // -> Proceso correcto
            .done(function(respuesta) {
                // ALERTA EXITO
                alertaExito("Datos cargados con exito!");

                $('#numDniRes').val(respuesta.RES[0].dni);

                // DESHABILITAR Y HABILITAR BOTONES
                deshabilitarBoton("#btnPopUpRes", true);
                deshabilitarBoton("#btnGuardar", false);

                // VOLVER A CARGAR DATOS DE CONTRIBUYENTE
                cargarCon($("#numDniRes").val());
                styleText("", "#numDniRes", true);
            })
            // -> Proceso con error
            .fail(function(jqXHR, textStatus, errorThrown) {
                ajaxErrors(jqXHR, textStatus, errorThrown)
            });
        }
    });
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> ABRIR CARGAR CONTRIBUYENTE INHUMADO
function mostrarCargaCel() {
    let idCon = $('#numIdResponsable').val();

    Swal.fire({
        html: `
            <div class="item form-min" id="main" style="text-align: left;  font-size: 14px;">
                <form class="row g-2" id="formContribu" method="POST" action="../contribuyente/procesar_carga_cel.php?">
                    <!-- COMUNICACION -->

                    <h4 style="font-size: 16px" id="hUbicacion" class="">Datos de Comunicacion</h4>
                    <input  type="number" id="idCon" name="idCon" value="${idCon}" hidden>
                    <hr>

                    <div class="col-md-6">
                        <label for="txtEmail" class="form-label">Correo Electrónico</label>
                        <input  type="text" style="font-size: 14px;" class="form-control" id="txtEmail" name="txtEmail">
                    </div>

                    <div class="col-md-6">
                        <label for="numTel" class="form-label">Telefono</label>
                        <input  type="text" style="font-size: 14px;" class="form-control onlyNum" id="numTel" name="numTel" required>
                    </div>
                </form>
            </div>
        `,
        showCloseButton: false,
        focusConfirm: true,
        showConfirmButton: true,
        confirmButtonText: "Guardar",
        customClass: {
            confirmButton: 'btn rounded-btn btn-primary',
            cancelButton: 'rounded-btn'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                method: "POST",
                url: "../../modules/contribuyente/procesar_carga_cel.php",
                data: {
                    idCon: $('#idCon').val(),
                    conTel: $('#numTel').val(),
                    conEmail: $('#txtEmail').val()
                }
            })
            // -> Proceso correcto
            .done(function(respuesta) {
                // ALERTA EXITO
                alertaExito("Contacto cargado con exito!");

                // DESHABILITAR Y HABILITAR BOTONES
                // deshabilitarBoton("#btnPopUpCel", true);
                // deshabilitarBoton("#btnGuardar", false);

                // VOLVER A CARGAR DATOS DE CONTRIBUYENTE
                cargarCon($("#numDniRes").val());
                styleText("", "#numCelular", true);
            })
            // -> Proceso con error
            .fail(function(jqXHR, textStatus, errorThrown) {
                ajaxErrors(jqXHR, textStatus, errorThrown)
            });
        }
    });
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> ABRIR CARGAR CONTRIBUYENTE INHUMADO
function mostrarCargaDom() {
    let idCon = $('#numIdResponsable').val();

    showSwalConSelect2({
        html: `
            <div class="item form-min" id="main" style="text-align: left;  font-size: 14px;">
                <form class="row g-2 swalert-cont" id="formContribu" method="POST" action="../contribuyente/procesar_carga_dom.php?proceso=RES">
                    <!-- DOMICILIO -->

                    <h4 style="font-size: 16px" id="hUbicacion" class="">Datos de Domicilio</h4>
                    <input  type="number" id="idCon" name="idCon" value="${idCon}" hidden>

                    <hr>
                    <div class="col-md-6 ">
                        <label for="cboBarrio" class="form-label">Barrio</label>
                        <select style="font-size: 14px;"  class="form-select select2" id="cboBarrio" name="cboBarrio" data-live-search="true" >
                            <option value="NULL" selected>Seleccionar</option>
                            ${opcBarriosHTML}
                        </select>
                    </div>

                    <div class="col-md-6 ">
                        <label for="cboCalle" class="form-label">Calle</label>
                        <select style="font-size: 14px;"  class="form-select select2" id="cboCalle" name="cboCalle" data-live-search="true" >
                            <option value="NULL" selected>Seleccionar</option>
                            ${opcCallesHTML}
                        </select>
                    </div>

                    <div class="col-md-6 ">
                        <label for="txtAltura" class="form-label">Altura</label>
                        <input style="font-size: 14px;"   type="text" class="form-control onlyNum" id="txtAltura" name="txtAltura" placeholder="0000" >
                    </div>

                    <div class="col-md-6 ">
                        <label for="txtDomicilio" class="form-label">Observaciones</label>
                        <input style="font-size: 14px;"   type="text" class="form-control" id="txtDomicilio" name="txtDomicilio" placeholder="Datos adicionales de domicilio" >
                    </div>
                </form>
            </div>
        `,
        showCloseButton: false,
        focusConfirm: true,
        showConfirmButton: true,
        confirmButtonText: "Guardar Dom",
        customClass: {
            confirmButton: 'btn rounded-btn btn-primary',
            cancelButton: 'rounded-btn'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // window.location.href = 'modules/contribuyentes/procesar_carga_dom.php';
             $.ajax({
                method: "POST",
                url: "../../modules/contribuyente/procesar_carga_dom.php",
                data: {
                    idCon: $('#idCon').val(),
                    idBar: $('#cboBarrio').val(),
                    idCal: $('#cboCalle').val(),
                    altura: $('#txtAltura').val(),
                    domicilio: $('#txtDomicilio').val()
                }
            })
            // -> Proceso correcto
            .done(function(respuesta) {
                // ALERTA EXITO
                alertaExito("Domicilio cargado con exito!");

                // OCULTAR Y MOSTRAR BOTONES
                // deshabilitarBoton("#btnPopUpDom", true);
                // deshabilitarBoton("#btnGuardar", false);

                // VOLVER A CARGAR DATOS DE CONTRIBUYENTE
                cargarCon($("#numDniRes").val());
                styleText("", "#txtDomicilio", true);
            });
        }
    });
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> CARGAR DATOS DEL EXPEDIENTE
function cargarCon(dni){
    $.ajax({
        method: "POST",
        url: "../../js/form_inhumacion/cargarCon.php",
        data: {dni: dni},
        dataType: "json"
    })
    // -> Proceso correcto
    .done(function(respuesta) {
        // console.log(respuesta);

        if (Object.keys(respuesta.Contribuyente[0]).length > 1) {
            $("#txtResponsable").val(respuesta.Contribuyente[0].Contribuyente);
            $("#numIdResponsable").val(respuesta.Contribuyente[0].IdContribuyente);

           
            // DESHABILITAR OPCION DE CARGAR CONTRIBUYENTE
            styleText("#spanResponsable", "#numDniRes", true);
            $("#spanResponsable").html('');
            $("#btnPopUpRes").prop('hidden', true);
            deshabilitarBoton("#btnGuardar", false);

        } else {
            alerta(respuesta.Contribuyente[0].MENSAJE);

            // HABILITAR OPCION DE CARGAR CONTRIBUYENTE
            styleText("#spanResponsable", "#numDniRes", false);
            $("#spanResponsable").html('DATOS NO CARGADOS');
            $("#txtResponsable").val('');
            $("#btnPopUpRes").prop('hidden', false);
            deshabilitarBoton("#btnGuardar", true);

            // DESHABILITAR OPCION DE CARGAR CELULAR
            styleText("", "#numCelular", true);
            $("#btnPopUpCel").prop('hidden', true);
            deshabilitarBoton("#btnGuardar", false);

            return;
        }

        if (Object.keys(respuesta.Contribuyente[0].Telefono).length > 1) {
            $("#numCelular").val(respuesta.Contribuyente[0].Telefono);
           
            // DESHABILITAR OPCION DE CARGAR CELULAR
            styleText("", "#numCelular", true);
            $("#btnPopUpCel").prop('hidden', true);
            deshabilitarBoton("#btnGuardar", false);

        } else {
            alerta("Los datos de contacto no se encuentra cargados");

            // HABILITAR OPCION DE CARGAR CONTRIBUYENTE
            styleText("#spanResponsable", "#numCelular", false);
            $("#btnPopUpCel").prop('hidden', false);
            deshabilitarBoton("#btnGuardar", true);
            return;
        }

        if (Object.keys(respuesta.Domicilio[0]).length > 1) {
                let domi = (
                    " B.° " + respuesta.Domicilio[0].Barrio +
                    " ,C/ " + respuesta.Domicilio[0].Calle + 
                    " ,N° " + respuesta.Domicilio[0].Altura + 
                    " ,Det. " + respuesta.Domicilio[0].Domicilio
                );

                $("#txtDomicilio").val(domi);

                // DESHABILITAR OPCION DE CARGAR DOMICILIO
                styleText("", "#txtDomicilio", true);
                $("#btnPopUpDom").prop('hidden', true);
                deshabilitarBoton("#btnGuardar", false);
            } else {
                alerta(respuesta.Domicilio[0].MENSAJE);
                $("#txtDomicilio").val('');

                // HABILITAR OPCION DE CARGAR DOMICILIO
                styleText("", "#txtDomicilio", false);
                $("#btnPopUpDom").prop('hidden', false);
                deshabilitarBoton("#btnGuardar", true);
            }

        // deshabilitarBoton(false);
    })
    // -> Proceso con error
    .fail(function(jqXHR, textStatus, errorThrown) {
        ajaxErrors(jqXHR, textStatus, errorThrown)
    });
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

function carInh(dni) {
    $.ajax({
        method: "POST",
        url: "../../js/form_inhumacion/cargarContribuyente.php",
        data: {dni: dni}
    })
    // -> Proceso correcto
    .done(function(respuesta) {
        switch (respuesta.trim()) {
            case "DATOS NO CARGADOS-0-0-":
                // HABILITAR OPCION DE CARGAR INHUMADO
                styleText(
                    texto="#txtInhumado", 
                    txtbox="#numDniInh", 
                    bool=false
                );
                $("#btnPopUpInh").prop('hidden', false);

                break;
            default:
                styleText(
                    texto="#txtInhumado", 
                    txtbox="#numDniInh", 
                    bool=true
                );
                $("#btnPopUpInh").prop('hidden', true);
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
}
// Titular:
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> CARGAR DATOS DEL EXPEDIENTE
function cargarOpcPopUp(dni){
    $.ajax({
        method: "POST",
        url: "../../js/form_inhumacion/cargarCon.php",
        data: {dni: dni},
        dataType: "json"
    })
    // CARGAR LOS COMBOS Y DEMAS POR AJAX

    // -> Proceso correcto
    .done(function(respuesta) {
        // CODIGO PARA RELLENAR COMBOS
        let $select = $('#miSelect');
        $select.empty(); // Limpia las opciones anteriores
        $select.append('<option value="">Seleccionar</option>');

        $.each(respuesta, function (index, item) {
            $select.append('<option value="' + item.id + '">' + item.nombre + '</option>');
        });
    })
    // -> Proceso con error
    .fail(function(jqXHR, textStatus, errorThrown) {
        ajaxErrors(jqXHR, textStatus, errorThrown)
    });
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

function simularTab() {
  let inputs = $('input, select, textarea, button').filter(':visible:not([disabled])');
  let index = inputs.index(document.activeElement);

  if (index > -1 && index + 1 < inputs.length) {
    inputs.eq(index + 1).focus();
  }
}




