// print
let tabla;

$(document).ready(function() {

  const tabla = $('#tblInhumaciones').DataTable();

  // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
  // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

  // FILTRAR POR ESTADO
  $('#filtroEstado').on('change', function () {
    let valor = $(this).val(); 
    tabla.column(5).search(valor).draw();
  });

  // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
  // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

  // FILTRAR SI HAY GET

  // Obtiene la URL completa de la ventana actual
  const urlParams = new URLSearchParams(window.location.search);

  // Obtener el valor de un parámetro específico (ej. 'estado')
  if (urlParams.has('filtrar')) {
    const estado = urlParams.get('filtrar');
    if (estado == 'pendientes') {
      $('#filtroEstado').val('Pendiente').trigger('change');
    } else if (estado == 'confirmados'){
      $('#filtroEstado').val('Confirmado').trigger('change');
    } else {
      $('#filtroEstado').val('').trigger('change');
    }
    removeQueryParam('filtrar');
  }

  if (urlParams.has('id')) {
    const id = urlParams.get('id');
    // $("#"+id).click();

    $(".abrirPopup").filter("#"+id);
    // button.click();

    removeQueryParam('id');
  }


  // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
  // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

  // OCULTAR BOTON SI ESTA PENDIENTE

  tabla.on('draw', function () {
    tabla.rows().every(function () {
        var datosFila = this.data();
        var estado = datosFila[5];

        if (estado === "Pendiente") {

            $(this.node()).find('.print-liquidacion')
            .prop('disabled', true)
            .removeClass('btn-table')
            .addClass('btn-disabled');

            $(this.node()).find('.print')
            .prop('disabled', true)
            .removeClass('btn-table')
            .addClass('btn-disabled');
        }
    });
  });


  // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -
  // - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° - ° -

  // Simula clic en la primera columna (índice 0)
  $('#tblInhumaciones thead th').eq(0).trigger('click');



});



