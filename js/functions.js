// ingresar
$(document).ready(function() {

    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

    // -> ACTIVACION DE SELECT2

    $('.select2').select2({
        theme: 'bootstrap4', // si usás Bootstrap 4
        placeholder: 'Seleccione una opción',
        allowClear: true
    });

    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

    // SOLO NÚMEROS
    $(document).on("input", ".onlyNum", function (e) { //$(document).on("input", ".onlyNum", function () {
        // Elimina todo lo que no sea número
        let value = $(this).val().replace(/\D/g, "");

        // Si el atributo name existe y contiene "Dni", limitamos a 8 caracteres
        if ($(this).attr("name") && $(this).attr("name").includes("Dni")) {
            value = value.slice(0, 8);
        }
        $(this).val(value);
    });

    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

    // -> FORMATEAR FECHA
    $(document).on("input", ".fecha", function (e) {
        // -> Eliminar todo lo que no sea número
        let value = $(this).val().replace(/\D/g, ""); 
        
        // -> Colocar barras
        if (value.length > 2) value = value.slice(0, 2) + "/" + value.slice(2);
        if (value.length > 5) value = value.slice(0, 5) + "/" + value.slice(5, 9);
        
        $(this).val(value);
    });

    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

    // -> FORMATEAR CUIT
    $(document).on("input", ".cuit", function (e) {
        // -> Eliminar todo lo que no sea número
        let value = $(this).val().replace(/\D/g, ""); 
        
        // -> Colocar guiones
        if (value.length > 2) value = value.slice(0, 2) + "-" + value.slice(2);
        if (value.length > 11) value = value.slice(0, 11) + "-" + value.slice(11, 12);
        
        $(this).val(value);
    });

    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

    // -> FORMATO Y ESTILO DE TABLAS
    $('.table').DataTable({
        "paging": true,
        "searching": true,
        "info": true,
        "lengthChange": false,
        "pageLength": 15,
        "ordering": true,
        "language": {
            "lengthMenu": "Mostrar _MENU_ registros por página",
            "zeroRecords": "No se encontraron resultados",
            "info": "Página _PAGE_ de _PAGES_",
            "infoEmpty": "No hay registros disponibles",
            "infoFiltered": "",
            "search": "Buscar:",
        }
    });
    // Quito Label
    $('.dt-search label').remove();
    // Agregar placeholder al input de búsqueda
    $('.dt-search input').attr('placeholder', 'Buscar...');

    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

    // -> ABRIR POPUP
    $(document).on('click', '.abrirPopup', function (e) {
        e.preventDefault();
        let botonId = $(this).attr('id');  
        // console.log(botonId);
        // cargarDatosInhumado(botonId);

        Swal.fire({
            title: "Detalles de Expediente",
            html: `
                <div class="card" id="divCard">
                    <ul class="list-group list-group-flush">
                        <button id="`+ botonId + `" class="btn-table btnEdit" title="Editar">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                
                        <li class="list-group-item" style="text-align:left;">

                            <input type="number" id="confirmado" hidden></input>

                            <label class="form-label color-cyan">D.N.I. Ihumado N°: </label>
                            <label class="form-label" id="lblDniInh" name="lblDniInh">  </label>
                            <br>
                            <label class="form-label color-cyan">Apellido y Nombre: </label>
                            <label class="form-label" id="lblApeYNomInh" name="lblApeYNomInh">  </label>
                            <br>
                            <label class="form-label color-cyan">Fecha Fallecido: </label>
                            <label class="form-label" id="lblFechaFal" name="lblFechaFal">  </label>
                        </li>
                        <li class="list-group-item" style="text-align:left;">
                            <label class="form-label color-cyan">Ciudad: </label>
                            <label class="form-label" id="lblCiudad" name="lblCiudad">  </label>
                            <br>
                            <label class="form-label color-cyan">Provincia: </label>
                            <label class="form-label" id="lblProvincia" name="lblProvincia">  </label>
                            <br>
                            <label class="form-label color-cyan">Cementerio: </label>
                            <label class="form-label" id="lblCementerio" name="lblCementerio">  </label>
                            <br>
                            <label class="form-label color-cyan">Area de Sepultura: </label>
                            <label class="form-label" id="lblAreaSep" name="lblAreaSep">  </label>
                            <br>
                            <label class="form-label color-cyan">Distribución de Sepultura: </label>
                            <label class="form-label" id="lblDisSep" name="lblDisSep">  </label>
                            <br>
                            <label class="form-label color-cyan">Tipo de Sepultura: </label>
                            <label class="form-label" id="lblTipoSep" name="lblTipoSep">  </label>
                        </li>
                        <li class="list-group-item" style="text-align:left;">
                            <label class="form-label color-cyan">Condicion Encargado: </label>
                            <label class="form-label" id="lblConEnc" name="lblConEnc">  </label>
                            <br>
                            <label class="form-label color-cyan">D.N.I. N°: </label>
                            <label class="form-label" id="lblDniEnc" name="lblDniEnc">  </label>
                            <br>
                            <label class="form-label color-cyan">Apellido y Nombre: </label>
                            <label class="form-label" id="lblApeYNomEnc" name="lblApeYNomEnc">  </label>
                            <br>
                            <label class="form-label color-cyan">Telefono: </label>
                            <label class="form-label" id="lblCelular" name="lblCelular">  </label>
                            <br>
                            <label class="form-label color-cyan">Domicilio: </label>
                            <label class="form-label" id="lblDomicilio" name="lblDomicilio">  </label>
                        </li>
                    </ul>
                </div>
            `,
            showCloseButton: true,
            focusConfirm: true,
            showConfirmButton: true,
            confirmButtonText: "Confirmar Expediente",
            // Carga datos una vez que se abre
            didOpen: () => {
                cargarDatosInhumado(botonId);
            },
            customClass: {
                confirmButton: 'btn rounded-btn btn-primary',
                cancelButton: 'rounded-btn'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '../tratamiento_de_inhumados/procesar_confirmacion.php?idExpForm='+botonId;
            }
        });
        // cargarDatosInhumado(botonId);
    });


    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -


    //CLICK BAJA DE EXPEDIENTE 
    $(document).on('click', '.delete', function (e) {

        e.preventDefault();
        let botonId = $(this).attr('id');  
        cargarDatosInhumado(botonId);

        Swal.fire({
            title: "¿Estas seguro?",
            text: "Esta acción no se podrá revertir",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Si, Eliminar",
            cancelButtonText: "Cancelar",
            customClass: {
                confirmButton: 'btn rounded-btn btn-primary',
                cancelButton: 'rounded-btn'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = ("../../modules/tratamiento_de_inhumados/procesar_baja.php?idExpForm="+botonId);
            }
        });
    });


    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -


    // CLICK EDITAR
    $(document).on('click', '.btnEdit', function () {
        let idExpediente = $(this).attr('id');
        // Cierra Popup
        Swal.close();
        window.location.href = ("../../modules/tratamiento_de_inhumados/modificar_inhumacion.php?idExpForm="+idExpediente);
    });


    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -


    // CLICK EN IMPRIMIR
    $(document).on('click', '.print', function (e) {
        e.preventDefault();
        let idExpediente = $(this).attr('id');  

        // Dimensiones de la ventana
        const ventanaAncho = 800;
        const ventanaAlto = 600;

        // Calcular posición para centrarla
        const left = (window.innerWidth - ventanaAncho) / 2;
        const top = (window.innerHeight - ventanaAlto) / 2;

        var ventana = window.open(
            '../../modules/tratamiento_de_inhumados/generar_comprobante.php?idExpediente=' + idExpediente,
            '_blank',
            `width=${ventanaAncho},height=${ventanaAlto},top=${top},left=${left},toolbar=no,location=no,status=no,menubar=no,scrollbars=no,resizable=no`
        );

        // Usar un intervalo para verificar si el contenido está listo
        let checkReady = setInterval(function () {
            if (ventana.document.readyState === 'complete') {
                clearInterval(checkReady);
                
                // Imprime el contenido de la ventana
                ventana.print();
            }
        }, 400);
        // Después de que termine de imprimir, cierra la ventana emergente
        ventana.onafterprint = function () {
            ventana.close();
        };
    });
    

    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
    
    
    // CLICK EN IMPRIMIR LIQUIDACION
    $(document).on('click', '.print-liquidacion', function (e) {
        e.preventDefault();
        let idExpediente = $(this).attr('id');  

        // Dimensiones de la ventana
        const ventanaAncho = 800;
        const ventanaAlto = 600;

        // Calcular posición para centrarla
        const left = (window.innerWidth - ventanaAncho) / 2;
        const top = (window.innerHeight - ventanaAlto) / 2;

        var ventana = window.open(
            '../../modules/tratamiento_de_inhumados/generar_liquidacion.php?idExpediente=' + idExpediente,
            '_blank',
            `width=${ventanaAncho},height=${ventanaAlto},top=${top},left=${left},toolbar=no,location=no,status=no,menubar=no,scrollbars=yes,resizable=yes`
        );

        // Verificar cuando el contenido esté listo
        let checkReady = setInterval(function () {
            try {
                if (ventana.document.readyState === 'complete') {
                    clearInterval(checkReady);
                    ventana.print();
                }
            } catch (err) {
                // evitar errores por políticas de navegador
            }
        }, 400);

        ventana.onafterprint = function () {
            ventana.close();
        };
    });


    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -


    $('#btnTratamiento').on('click', function (e) {
        window.location.href = ("modules/tratamiento_de_inhumados/form_inhumacion.php");
    });

    $('#btnListado').on('click', function (e) {
        window.location.href = ("modules/listado_inhumados/listado.php");
    });

    $('#btnDocumentos').on('click', function (e) {
        window.location.href = ("modules/documentos_expediente/form_documentos.php");
    });

    $('#btnVerTotalExp').on('click', function (e) {
        window.location.href = ("modules/listado_inhumados/listado.php");
    });

    $('#btnVerExpRev').on('click', function (e) {
        window.location.href = ("modules/listado_inhumados/listado.php?filtrar=pendientes");
    });

    $('#btnVerExpCon').on('click', function (e) {
        window.location.href = ("modules/listado_inhumados/listado.php?filtrar=confirmados");
    });

    $('#btnVerUltExp').on('click', function (e) {
        let id = $("#idExp").val();
        window.location.href = ("modules/listado_inhumados/listado.php?id="+id);
    });

});

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// ESTILIZAR TXT DE ERROR
function styleText(idSpan, idTextBox, bool){
    if (bool == false){
        $(idTextBox).css("border-color", "red");
        $(idSpan).css("color", "red");
    } else {
        $(idTextBox).css("border-color", "turquoise");
        $(idSpan).css("color", "black");
    }
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// ALERTA DE 
function alerta(mensaje){
    Swal.fire({
        title: mensaje,
        icon: "warning"
    });
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// ALERTA DE 
function alertaExito(mensaje){
    Swal.fire({
        title: mensaje,
        icon: "success",
        showConfirmButton: false,
        timer: 1500
    });
}


// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// LIMITAR CARACTERES
function limitarCaracteres(selector, limite) {
    $(selector).on("input", function() {
        var valor = $(this).val();
        if (valor.length > limite) {
            $(this).val(valor.slice(0, limite)); // Limita el valor a 'limite' caracteres
        }
    });
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// ERRORES DE AJAX
function ajaxErrors(jqXHR, textStatus, errorThrown) {
    console.error("Error en AJAX:");
    console.error("Estado:", textStatus); // "error", "timeout", etc.
    console.error("Mensaje:", errorThrown); // Mensaje de error HTTP
    console.error("Respuesta del servidor:", jqXHR.responseText); // Muestra el error del servidor
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// ENVIAR PARAMETROS POR POST
function sendByPost(urlDir, valor){
    // console.log(valor);
    $.ajax({
      url: urlDir,
      method: 'POST',
      contentType: 'application/json',
      data: JSON.stringify({ param: valor }),
      success: function(respuesta) {
        // console.log("Respuesta del servidor:", respuesta);
            window.location.href = urlDir;
      }
    });
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// REMOVER PARAMETROS DE LA URL
function removeQueryParam(param) {
  var url = new URL(window.location.href);
  url.searchParams.delete(param); // Elimina el parámetro específico
  window.history.replaceState({}, '', url); // Actualiza la URL sin recargar la página
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> CARGAR DATOS DE INUHMADO
function cargarDatosInhumado(idExpediente){
    $.ajax({
        method: "POST",
        url: "../../js/form_inhumacion/cargarExpediente.php",
        data: {idExpediente: idExpediente},
        dataType: "json"
    })
    // -> Proceso correcto
    .done(function(respuesta) {
        // console.log(respuesta);

        // Inhumado
        $("#lblApeYNomInh").html(respuesta.Contribuyente[0].Contribuyente);
        $("#lblDniInh").html(respuesta.Contribuyente[0].NroDni);
        $("#lblFechaFal").html(respuesta.Expediente[0].FecFallecido);

        // Localizacion
        $("#lblCementerio").html(respuesta.Cementerio[0].Nombre);
        determinarLoc(respuesta.LocalizacionInhumado[0]);

        // Responsable / Titular
        $("#lblDniEnc").html(respuesta.Contribuyente[1].NroDni);
        $("#lblApeYNomEnc").html(respuesta.Contribuyente[1].Contribuyente);
        $("#lblCelular").html(respuesta.Contribuyente[1].Telefono);
        // $("#lblDomicilio").html(respuesta.Contribuyente[1].Domicilio);

        let domi = (
            " B.° " + respuesta.Domicilio[0].Barrio +
            " ,C/ " + respuesta.Domicilio[0].Calle + 
            " ,N° " + respuesta.Domicilio[0].Altura + 
            " ,Det. " + respuesta.Domicilio[0].Domicilio
        );

        $("#lblDomicilio").html(domi);
        
        $("#lblConEnc").html(respuesta.TipoContribuyente[1].Descripcion);

        // Formulario
        $("#numDniInh").val(respuesta.Contribuyente[0].NroDni);
        setTimeout(function() { 
            $("#numDniInh").blur();
        }, 10);
        $("#txtFechaF").val(respuesta.Expediente[0].FecFallecido);

        // Oculto boton de confirar si ya esta confirmado
        $("#confirmado").val(respuesta.Expediente[0].Confirmado);
        let confirmado = $("#confirmado").val();
        if (confirmado == 1){
            document.querySelector('.swal2-confirm').style.display = 'none';
        }

        $("#hUbicacion").html("Datos de Traslado");
    })
    // -> Proceso con error
    .fail(function(jqXHR, textStatus, errorThrown) {
        ajaxErrors(jqXHR, textStatus, errorThrown)
    });
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> DETERMINAR DATOS DE LOCALIZACION
function determinarLoc(Localizacion) {
    for (var attr in Localizacion) {
        if (Localizacion.hasOwnProperty(attr)) { // Evita propiedades heredadas
            if (Localizacion[attr] != "") {
                $("#lbl"+attr).html(Localizacion[attr]);
                // controlo tipos de localizaciones (no se realizó normalizacion de tabla)
                if (attr == "Sector" || attr == "Solar" || attr == "BajoTierra" ) {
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

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// IMPRIMIT (NO SE USA)
function imprimirContenido(id) {
    fetch(`modules/tratamiento_de_inhumados/generar_comprobante.php?idExpediente=${id}`)
        .then(response => response.text())
        .then(data => {
            const ventana = window.open('', '_blank');
            ventana.document.write(data);
            ventana.document.close();
            ventana.print();
        })
    .catch(error => console.error('Error al cargar el contenido:', error));
}


// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// SELECT2 EN SWEEATALERT
function showSwalConSelect2(config) {
    return Swal.fire({
        ...config,
        didOpen: () => {
            setTimeout(() => {
                $('.select2').each(function () {
                    if (!$(this).hasClass('select2-hidden-accessible')) {
                        $(this).select2({
                            theme: 'bootstrap4',
                            placeholder: 'Seleccione una opción',
                            allowClear: true,
                            dropdownParent: $('.swal2-popup')
                        });
                    }
                });
            }, 100);
        }
    });
}




// ***************************************************************************************************
// ***************************************************************************************************
// ***************************************************************************************************
