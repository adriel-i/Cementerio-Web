// print-liquidacion
$(document).ready(function() {
            // window.opener.postMessage('readyToPrint', '*');
    const urlParams = new URLSearchParams(window.location.search);
    const idExpediente = urlParams.get("idExpediente");

    if (idExpediente) {
        cargarDatosComprobante(idExpediente);
    }

    $("#btnPrint").click(function() {

        var contenido = $("#contenido").html(); // Obtiene el HTML del div
        var estilos = $(".menu link, .menu style").clone(); // Obtiene solo los estilos

        var ventana = window.open('', '', 'width=800,height=600');
        ventana.document.write('<html><head><title>Imprimir</title></head><body>');
        
        // Agregar los estilos a la nueva ventana
        $(ventana.document.head).append(estilos);

        ventana.document.write(contenido);
        ventana.document.write('</body></html>');
        ventana.document.close();

        setTimeout(function() {
            ventana.print();
            ventana.close();
        }, 100);
    });
});


// -> CARGAR DATOS DEL EXPEDIENTE
function cargarDatosComprobante(idExpediente){
    $.ajax({
        method: "POST",
        url: "../../js/generar_comprobante/cargarComprobante.php",
        data: {idExpediente: idExpediente},
        dataType: "json"
    })
    // -> Proceso correcto
    .done(function(respuesta) {
        // console.log(respuesta);
        
        // Expediente
        $("#expLetra").html(respuesta.Expediente[0].Letra);
        $("#expNro").html(respuesta.Expediente[0].Numero);
        $("#expAnio").html(respuesta.Expediente[0].Anio);
        $("#fechaExp").html(respuesta.Expediente[0].FechaExpediente);

        // Inhumado
        $("#inhNombre").html(respuesta.Contribuyente[0].Contribuyente);
        $("#fechaFal").html(respuesta.Expediente[0].FecFallecido);

        // Lista de archivos adjuntos
        // ...

        // Responsable
        $("#conNombre").html(respuesta.Contribuyente[1].Contribuyente);
        $("#conDni").html(respuesta.Contribuyente[1].NroDni);
        $("#conDomicilio").html(respuesta.Contribuyente[1].Domicilio);
        $("#conTelefono").html(respuesta.Contribuyente[1].Telefono);

        // Localizacion traslado (cargo ultimo porque reescribe datos de expediente)
        if (respuesta.Expediente[0].IdExpFormAnterior > 0) {

	        
	        // Localizacion
	        $(".traslado #ciudad").html(respuesta.LocalizacionInhumado[0].Ciudad);
	        $(".traslado #provincia").html(respuesta.LocalizacionInhumado[0].Provincia);
	        $(".traslado #cementerio").html(respuesta.Cementerio[0].Nombre);
	        determinarLocalizacionComprobante(respuesta.LocalizacionInhumado[0], ".traslado");

            cargarDatosExpFormAnterior(respuesta.Expediente[0].IdExpFormAnterior);
            $("p.traslado").css("display","inline-block");
        }
        else {
            $("p.traslado").css("display","none");
            $(".general #ciudad").html(respuesta.LocalizacionInhumado[0].Ciudad);
	        $(".general #provincia").html(respuesta.LocalizacionInhumado[0].Provincia);
	        $(".general #cementerio").html(respuesta.Cementerio[0].Nombre);
	        determinarLocalizacionComprobante(respuesta.LocalizacionInhumado[0], ".general");
        }
                
    })
    // -> Proceso con error
    .fail(function(jqXHR, textStatus, errorThrown) {
        console.log("ERROR EN cargarDatosComprobante");

        ajaxErrors(jqXHR, textStatus, errorThrown)
    });
}


// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - 


// -> CARGAR DATOS DEL EXPEDIENTE
function cargarDatosLiquidacion(idExp, fechaExp) {
    console.log("Fecha recibida:", fechaExp);

    $.ajax({
        method: "POST",
        url: "../../js/generar_comprobante/cargarLiquidacion.php",
        data: {
            idExp: idExp,
            fechaExp: fechaExp
        },
        dataType: "json"
    })
    // -> Proceso correcto
    .done(function (respuesta) {
        console.log("Respuesta del servidor:", respuesta);

        if (respuesta.error) {
            // Manejo cuando no hay datos
            alert(respuesta.mensaje);
            return;
        }

        if (respuesta.Liquidacion && respuesta.Liquidacion.length > 0) {

            $.each(respuesta.Liquidacion, function(index, valor) {
                // console.log(index + ": " + valor);
                let liq = respuesta.Liquidacion[index]
                let id = liq.idRegistro

                $(".contribuyente"+id).text(liq.Contribuyente);
                $(".dni"+id).text(liq.Dni);
                $(".cuota"+id).text("Única");
                $(".anio"+id).text(liq.CodBar41);
                $(".cuim"+id).text(liq.Cuim);
                $(".detalle"+id).text(liq.Descripcion);
                $(".vto"+id).text(liq.Vencimiento);
                $(".importe"+id).text("$ " + liq.Importe);
                $(".nro-cobro"+id).text(liq.CodBar41 + " - " + liq.CodBar42);
                $(".liquidacion"+id).text(liq.idRegistro);
                $(".usuario"+id).text(liq.Usuario);
                $(".barcode-num"+id).text(liq.CodBarF);

                JsBarcode(".barcode"+id, liq.CodBarF, {
                  format: "CODE128",
                  lineColor: "#111",
                  width: 1,
                  height: 30,
                  displayValue: true,
                  fontSize: 12,
                });

            });

        } else {
            alert("NO HAY DATOS");
        }
    })
    // -> Proceso con error de AJAX (servidor/JSON)
    .fail(function (jqXHR, textStatus, errorThrown) {
        console.log("ERROR EN cargarDatosLiquidacion");
        ajaxErrors(jqXHR, textStatus, errorThrown);
    });
}



// SELECT idregistro, cuim,nro_doc,nomraz,monto1v,primerv,codbar41,codbar42,codbar43,codbarf,codusuimprime,fechahora,codigoobjeto,nrocuota,nroparacaja,SubRubro,Observaciones 
//             FROM municipio..tasaanualLiquidacion WHERE codigoobjeto = '45' AND primerv = '02-09-2025'


//             select * FROM municipio..tasaanualLiquidacion WHERE codigoobjeto = '43' AND primerv = '29-08-2025 00:00:00' order by idregistro desc

//             select * from SeguridadWEB..Contribuyentes order by id desc



// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - 

// CARGAR DATOS DE TRASLADO
function cargarDatosExpFormAnterior(IdExpFormAnterior){
    $.ajax({
        method: "POST",
        url: "../../js/generar_comprobante/cargarComprobante.php",
        data: {idExpediente: IdExpFormAnterior},
        dataType: "json"
    })
    // -> Proceso correcto
    .done(function(respuesta) {
        // console.log(respuesta);

        // Localizacion
	    $(".traslado #expedienteNew").html(respuesta.Expediente[0].Expediente);
        $(".general #ciudad").html(respuesta.LocalizacionInhumado[0].Ciudad);
        $(".general #provincia").html(respuesta.LocalizacionInhumado[0].Provincia);
        $(".general #cementerio").html(respuesta.Cementerio[0].Nombre);
        determinarLocalizacionComprobante(respuesta.LocalizacionInhumado[0], ".general");

    })
    // -> Proceso con error
    .fail(function(jqXHR, textStatus, errorThrown) {
        console.log("ERROR EN cargarDatosExpFormAnterior");
        ajaxErrors(jqXHR, textStatus, errorThrown)
    });
}

// - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - 

// -> DETERMINAR DATOS DE LOCALIZACION
function determinarLocalizacionComprobante(Localizacion, grupo) {
    for (var attr in Localizacion) {
        if (Localizacion.hasOwnProperty(attr)) { // Evita propiedades heredadas
            if (Localizacion[attr] != "") {
                $(grupo +" #"+attr).html(Localizacion[attr]);
                // controlo tipos de localizaciones (no se realizó normalizacion de tabla)
                if (attr == "Sector" || attr == "Solar") {
                    $(grupo + " #area-sepultura").html(attr.toUpperCase())
                    $(grupo + " #valor-area-sepultura").html(Localizacion[attr]);
                }
                if (attr == "Lado" || attr == "Fila") {
                    $(grupo + " #dist-sepultura").html(attr.toUpperCase())
                    $(grupo + " #valor-dist-sepultura").html(Localizacion[attr]);
                }
                if (attr == "Tumba" || attr == "Nicho" || attr == "Parcela" || attr == "Nichera" || attr == "Panteon") {
                    $(grupo + " #tipo-sepultura").html(attr.toUpperCase())
                    $(grupo + " #valor-tipo-sepultura").html(Localizacion[attr]);
                }
            }
        }
    }
}

// $(document).ready(function() {
  
// });
