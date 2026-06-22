// ENTER
$(document).ready(function() {



    // -> LIMITAR CARACTERES
    limitarCaracteres("#txtLetra",1);
    limitarCaracteres("#txtAnio",4);

    // deshabilitarBoton("#btnGuardar", true);


    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
    // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

    // // -> CARGA EL EXPEDIENTE SI 
    // $("#txtLetra").on("change", function() {
    //     var valor = $("#txtAnio").val();
    //     if ($("#txtLetra").val().length > 0 && $("#txtAnio").val().length > 0 && $("#txtAnio").val().length === 4) {
    //         validarExpediente();
    //     }
    //     $("#txtNumero").focus();

    // });

    // // -> CARGA EL EXPEDIENTE SI 
    // $("#txtNumero").on("blur", function() {
    //     var valor = $("#txtAnio").val();
    //     if ($("#txtLetra").val().length > 0 && $("#txtAnio").val().length > 0 && $("#txtAnio").val().length === 4) {
    //         validarExpediente()
    //     }
    // });

    // // -> CARGA EL EXPEDIENTE SI EXISTE
    // $("#txtAnio").on("input", function() {
    //     var valor = $(this).val();
    //     if ($("#txtLetra").val().length > 0 && $("#txtAnio").val().length > 0 && $("#txtAnio").val().length === 4) {
    //         validarExpediente()
    //     }
    // });

    // // -> CARGA EL EXPEDIENTE SI 
    // $("#txtExpediente").on("change", function() {
    //     var valor = $("#txtExpediente").val();
    //     if ($("#txtExpediente").val().length > 0 ) {
    //         validExpediente();
    //     }

    // });

    // -> CARGA EL EXPEDIENTE SI 
    // $("#txtExpediente").on("blur", function() {
    //     var valor = $("#txtExpediente").val();
    //     if ($("#txtExpediente").val().length > 0 ) {
    //         validExpediente()
    //     }
    // });

    // // -> CARGA EL EXPEDIENTE SI EXISTE
    // $("#txtExpediente").on("input", function() {
    //     var valor = $(this).val();
    //     if ($("#txtExpediente").val().length > 0 ) {
    //         validExpediente()
    //     }
    // });


});

document.addEventListener('DOMContentLoaded', () => {
    // 1. Obtener el elemento input una sola vez
    const inputExpediente = document.getElementById('txtExpediente');

    if (inputExpediente) {
        
        // --- Lógica 1: Formato (Reemplazar espacio por guion y forzar mayúsculas) ---
        inputExpediente.addEventListener('input', function() {
            // Se utiliza 'this.value' para obtener y establecer el valor del input
            let valor = this.value;

            // Optimización: Reemplaza espacios por guiones Y convierte a mayúsculas
            // La asignación se hace directamente sin la verificación 'if (valorActual !== valorModificado)'
            // porque la lógica del reemplazo y toUpperCase se ejecuta de todos modos 
            // y actualizar el valor es muy rápido.
            this.value = valor.replace(/ /g, '-').toUpperCase();
        });

        // --- Lógica 2: Ejecutar Acción al Dar Enter (keyup) ---
        inputExpediente.addEventListener('keyup', function(event) {
            // Verificar si la tecla presionada es Enter (código 13)
            // Usamos 'event.key' para la compatibilidad moderna
            if (event.key === 'Enter') {
                // Prevenir la acción por defecto del navegador (ej. envío de formulario)
                event.preventDefault();
                
                // Asegúrate de que la función 'validExpediente()' esté definida
                validExpediente(); 
            }
        });
    }
});


 // $("#btnBuscarExp").on("click touchend", function() {
 //    validExpediente();

 // });

 // Usamos delegación de eventos para asegurar que capture el clic sin importar el Z-index
$(document).on('click touchend', '#btnBuscarExp', function(e) {
    // Si el evento es touchend, prevenimos el clic fantasma del navegador
    if (e.type === 'touchend') {
        e.preventDefault();
    }
    
    console.log("Evento capturado en dispositivo");
    
    // Ejecutamos la validación
    validExpediente();
});

// IMPORTANTE: Asegúrate de que validExpediente no dependa de variables globales 
// que no existan al momento del clic.


// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -


// -> VALIDAR EXPEDIENTE
function validarExpediente() {
    var letra = $("#txtLetra").val();
    var numero = $("#txtNumero").val();
    var anio = $("#txtAnio").val();

    var nroExpediente = letra + "-" + numero + "-" + anio;
    if (letra.length > 0 && numero.length > 0 && anio.length >0) {
         $.ajax({
            method: "POST",
            url: "../../js/documentos_expediente/cargarExpedienteId.php",
            data: {nroExpediente: nroExpediente}
        })
        // -> Proceso correcto
        .done(function(respuesta) {
            switch (respuesta.trim()) {
                case "0":
                    styleErrorExp();
                    alerta("Expediente inexistente");
                    // Limpiar cartas
                    $("#cont-docs").html("");
                    break;
                default:
                    cargarDatosExpediente(respuesta.trim());
                    cargarDocumentosExpediente(respuesta.trim());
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
    // else alerta("COMPLETE TODOS LOS CAMPOS");
}

// -> VALIDAR EXPEDIENTE
function validExpediente() {

    var expediente = $("#txtExpediente").val();

    if (expediente.length > 0) {
         $.ajax({
            method: "POST",
            url: "../../js/documentos_expediente/cargarExpedienteId.php",
            data: {nroExpediente: expediente}
        })
        // -> Proceso correcto
        .done(function(respuesta) {
            switch (respuesta.trim()) {
                case "0":
                    styleErrorExp();
                    alerta("Expediente inexistente");
                    // Limpiar cartas
                    $("#cont-docs").html("");
                    break;
                default:
                    cargarDatosExpediente(respuesta.trim());
                    cargarDocumentosExpediente(respuesta.trim());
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
    // else alerta("COMPLETE TODOS LOS CAMPOS");
}


// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> OBTENER ICONO
function obtenerIconoClase(tipo) {
    tipo = tipo.toLowerCase();
    if (tipo.includes("pdf")) return "bi-file-pdf-fill ico-pdf";
    if (tipo.includes("word") || tipo.includes("doc")) return "bi-file-earmark-word-fill ico-word";
    if (tipo.includes("excel") || tipo.includes("xls")) return "bi-file-earmark-excel-fill ico-excel";
    if (tipo.includes("imagen") || tipo.includes("jpg")|| tipo.includes("jpeg") || tipo.includes("png")) return "bi-file-earmark-image-fill ico-img";
    return "bi-file-earmark-fill ico-default";
}


// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> CARGAR DOCUEMNTOS DEL EXPEDIENTE
function cargarDocumentosExpediente(idExpediente){
    mostrarLoader();
    $.ajax({
        method: "POST",
        url: "../../js/documentos_expediente/cargarDocumentosExpediente.php",
        data: {idExpediente: idExpediente},
        dataType: "json"
    })
    .done(function(respuesta) {
        $("#cont-docs").html(""); // Limpiar contenedor

        const documentos = respuesta.DocExp;

        documentos.forEach((doc, index) => {
            const iconoClase = obtenerIconoClase(doc.Tipo);

            // CREAR BLOB
            const byteCharacters = atob(doc.Contenido);
            const byteNumbers = new Array(byteCharacters.length);
            for (let i = 0; i < byteCharacters.length; i++) {
                byteNumbers[i] = byteCharacters.charCodeAt(i);
            }
            const byteArray = new Uint8Array(byteNumbers);

            // DETERMINAR ICONO
            let mimeType = "application/octet-stream";
            if (doc.Tipo.toLowerCase().includes("pdf")) mimeType = "application/pdf";
            if (doc.Tipo.toLowerCase().includes("jpg") || doc.Tipo.toLowerCase().includes("jpeg")) mimeType = "image/jpeg";
            if (doc.Tipo.toLowerCase().includes("png")) mimeType = "image/png";
            if (doc.Tipo.toLowerCase().includes("doc")) mimeType = "application/msword";
            if (doc.Tipo.toLowerCase().includes("docx")) mimeType = "application/vnd.openxmlformats-officedocument.wordprocessingml.document";

            const blob = new Blob([byteArray], { type: mimeType });
            const url = URL.createObjectURL(blob);

            // CREAR TARJETA ico-pdf
            const html = `
                <div class="card-archivo">
                    <button type="button" class="btn-eliminar" data-id="${doc.IdDocExp}">
                        <i class="bi bi-x"></i>
                    </button>
                    <div class="card-imagen">
                        <i class="bi ${iconoClase}"></i>
                    </div>
                    <div class="card-contenido">
                        <h4>${doc.NombreArchivo}</h4>
                        <button class="btn-ver" type="button" data-url="${url}" data-tipo="${doc.Tipo}" data-nombre="${doc.NombreArchivo}">Ver</button>
                        <a href="${url}" download="${doc.NombreArchivo}" class="btn-descargar">Descargar</a>
                    </div>
                </div>
            `;
            // INSERTAR TRAJETA
            $("#cont-docs").append(html);
        });

        // TRAJETA DE AGREGAR ARCHIVO
        const htmlAdd = `
            <div class="card-archivo card-upload">
                <label for="inputArchivo" class="upload-label">
                    <div class="card-imagen mas-icono">
                        <i class="bi bi-plus-square"></i>
                    </div>
                    <h4>Agregar archivo</h4>
                </label>

                <input type="file" id="inputArchivo" name="archivo" hidden>
                <button type="submit" id="btnAdd" class="btn-ver btn-add" hidden>Agregar</button>
            </div>
        `;
        $("#cont-docs").append(htmlAdd);

        // OCULTAR LOADER EN CASO DE EXITO
        ocultarLoader(); 
        
        // ESCUCHAR TARJETA ADD RECIEN AGREGADA
        escucharInFile();        

        // EVENTO DE CLICK EN VER
        addEventClickVer();

        // EVENTO DE CLICK GUARDAR
        addEventClickAdd();
        // EVENTO DE CLICK EN ELIMINAR
        addEventClickEliminar()
    })
    .fail(function(jqXHR, textStatus, errorThrown) {
        ajaxErrors(jqXHR, textStatus, errorThrown);

        // OCULTAR LOADER EN CASO DE FALLO
        ocultarLoader(); 
    });
}

14693538
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -


// -> ECUCHAR CAMBIO EN INPUT FILE (NO CAMBIA LA LÓGICA DE SUBIDA, SOLO LA VISTA PREVIA)
function escucharInFile() {
    document.getElementById("inputArchivo").addEventListener("change", function(e) {
        const archivo = e.target.files[0];
        if (!archivo) return;

        const nombreArchivo = archivo.name;
        const extension = nombreArchivo.split('.').pop().toLowerCase();

        // Obtener clase de ícono
        let iconoClase = "bi-file-earmark-fill";
        if (extension === "pdf") iconoClase = "bi-file-pdf-fill ico-pdf";
        else if (["jpg", "jpeg", "png"].includes(extension)) iconoClase = "bi-file-earmark-image-fill ico-img";
        else if (["doc", "docx"].includes(extension)) iconoClase = "bi-file-earmark-word-fill ico-word";
        else if (["xls", "xlsx"].includes(extension)) iconoClase = "bi-file-earmark-excel-fill ico-excel";

        // Reemplazar ícono
        const iconoDiv = document.querySelector(".card-upload .mas-icono");
        iconoDiv.innerHTML = `<i class="bi ${iconoClase}" style="font-size: 50px;"></i>`;

        // Reemplazar título
        const titulo = document.querySelector(".card-upload h4");
        titulo.textContent = nombreArchivo; // Muestra el nombre original

        $("#btnAdd").prop('hidden', false);
    });
}


// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -


// -> EVENTO CLICK AGREGAR
function addEventClickAdd() {
    $(document).on("click", "#btnAdd", function(e) {
        e.preventDefault(); // Evita el envío del formulario por defecto

        const inputArchivo = document.getElementById("inputArchivo");
        if (!inputArchivo.files.length) {
            alertaError("Debe seleccionar un archivo primero.");
            return;
        }

        const archivoOriginal = inputArchivo.files[0];
        const nombreOriginal = archivoOriginal.name.split('.');
        const extension = nombreOriginal.pop();
        const nombreBase = nombreOriginal.join('.');

        Swal.fire({
            title: "Indique el Nombre del Archivo",
            input: 'text',
            inputLabel: 'Nombre (sin extensión)',
            inputValue: nombreBase, // Nombre original sugerido
            showCancelButton: true,
            confirmButtonText: 'Guardar',
            cancelButtonText: 'Cancelar',
            reverseButtons: true,
            customClass: {
                confirmButton: 'btn rounded-btn btn-primary',
                cancelButton: 'btn rounded-btn btn-primary'
            },
            inputValidator: (value) => {
                if (!value) {
                    return 'Debe ingresar un nombre para el archivo.'
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const nuevoNombre = result.value.trim() + '.' + extension;
                
                // 1. Crear un nuevo objeto File con el nombre modificado
                const nuevoArchivo = new File([archivoOriginal], nuevoNombre, { type: archivoOriginal.type });
                
                // 2. Crear un nuevo DataTransfer y reemplazar el archivo en el input
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(nuevoArchivo);
                inputArchivo.files = dataTransfer.files;
                
                // 3. Opcional: Actualizar la vista previa con el nuevo nombre
                const titulo = document.querySelector(".card-upload h4");
                titulo.textContent = nuevoNombre;

                // 4. Enviar el formulario AHORA
                $("#formDocumentos").submit();
            } else {
                // Si cancela, limpiamos el input para que no quede pendiente
                inputArchivo.value = "";
                const titulo = document.querySelector(".card-upload h4");
                titulo.textContent = "Agregar archivo";
                const iconoDiv = document.querySelector(".card-upload .mas-icono");
                iconoDiv.innerHTML = `<i class="bi bi-plus-square" style="font-size: 80px; color: #333;"></i>`;
                $("#btnAdd").prop('hidden', true);
            }
        });
    });
}


// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -


// -> EVENTO CLICK VER
function addEventClickVer() {
    // Evento para botón "Ver"
    $(".btn-ver").on("click", function() {
        const url = $(this).data("url");
        const tipo = $(this).data("tipo").toLowerCase();
        const nombre = $(this).data("nombre");

        let contenidoHTML = "";


        if (tipo.includes("pdf")) {
            contenidoHTML = `<embed src="${url}" type="application/pdf" style="width:100%; height:800px;">`;
        } else if (tipo.includes("jpg") || tipo.includes("jpeg") || tipo.includes("png")) {
            contenidoHTML = `<img src="${url}" style="width:100%; height:auto;">`;
        } else {
            contenidoHTML = `<p>No se puede previsualizar este tipo de archivo.</p>`;
        }

        Swal.fire({
            title: nombre,
            html: contenidoHTML,
            width: '40%',
            showCloseButton: true,
            focusConfirm: false,
            showConfirmButton: false
        });
    });
}


// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -


// -> EVENTO CLICK ELEIMINAR
function addEventClickEliminar() {
    $(document).on("click", ".btn-eliminar", function() {
        const boton = $(this); // 🔒 Guardamos referencia al botón
        const id = boton.data("id");

        Swal.fire({
            title: "¿Estás seguro?",
            text: "Esta acción no se podrá revertir",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "Cancelar",
            customClass: {
                confirmButton: 'btn rounded-btn btn-primary',
                cancelButton: 'btn rounded-btn btn-primary'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    method: "POST",
                    url: "../../modules/documentos_expediente/procesar_baja.php",
                    data: { id: id },
                    success: function(res) {
                        alertaExito("Documento eliminado con éxito!");

                        // 🔥 Eliminamos la tarjeta del DOM
                        boton.closest(".card-archivo").remove();
                    },
                    error: function() {
                        alertaError("Hubo un error al eliminar el documento.");
                    }
                });
            }
        });
    });
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> CARGAR DATOS DEL EXPEDIENTE
function cargarDatosExpediente(idExpediente){
    $.ajax({
        method: "POST",
        url: "../../js/documentos_expediente/cargarExpediente.php",
        data: {idExpediente: idExpediente},
        dataType: "json"
    })

    // -> Proceso correcto
    .done(function(respuesta) {

        // Inhumado
        $("#lblDniInh").html(respuesta.Contribuyente[0].NroDni);
        $("#lblFechaFal").html(respuesta.Expediente[0].FecFallecido);
        $("#lblApeYNomInh").html(respuesta.Contribuyente[0].Contribuyente);

        // Formulario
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
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> ESTILO ERROR
function styleErrorExp() {
    styleText("#numExpediente", "#txtLetra", false);
    styleText("#numExpediente", "#txtNumero", false);
    styleText("#numExpediente", "#txtAnio", false);
    $("#numExpediente").html("EXPEDIENTE INEXISTENTE");
    $("#divCard").prop('hidden', true);
    $(".card-upload").prop('hidden', true);

    $("#numDniInh").val("");
    $("#txtInhumado").html("");
    $("#txtFechaF").val("");

    deshabilitarBoton("#btnGuardar", true)
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> ESTILO CORRECTO
function styleExitoExp() {
    styleText("#numExpediente", "#txtLetra", true);
    styleText("#numExpediente", "#txtNumero", true);
    styleText("#numExpediente", "#txtAnio", true);
    $("#numExpediente").html("");
    $("#divCard").prop('hidden', false);
    $(".card-upload").prop('hidden', false);

    deshabilitarBoton("#btnGuardar", false)
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> DESHABILITAR O HABILITAR BOTON
function deshabilitarBoton(btn, bool) {
    $(btn).prop("readonly", bool);
    $(btn).prop("hidden", bool);
}


// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

// -> GESTIONAR LOADER
function mostrarLoader() {
    $("#loaderContainer").prop('hidden', false);
    $("#cont-docs").html(""); // Limpiamos el contenedor mientras carga
}

function ocultarLoader() {
    $("#loaderContainer").prop('hidden', true);
}