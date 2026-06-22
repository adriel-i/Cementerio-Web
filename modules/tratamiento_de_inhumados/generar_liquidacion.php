<?php

require_once "../../configs.php";
require_once "../../class/Liquidacion.php";
require_once "../../class/Expediente.php";
require_once "../../class/Usuario.php";

$idExpediente = $_GET['idExpediente'];
$objExp = Expediente::obtenerFechaPorId($idExpediente);
$fechaExp = $objExp->getFecExp(); 

$fecha_exp_str =  $objExp->getFecExp();
$fechaExpFormat = (!empty($fecha_exp_str) && $fecha_exp_str !== '0000-00-00')
? (new DateTime($fecha_exp_str))->format('d/m/Y') : '';

$listLiq = Liquidacion::obtenerPorIdExpediente($idExpediente, $fechaExpFormat);

$rutaDestroy = "../usuarios/session_destroy.php";
$rutaForm = "../../modules/usuarios/loguear_usuario.php?redir=../../modules/tratamiento_de_inhumados/form_inhumacion.php";
$rutaUser = "../../js/usuarios/cargarUsuario.php";
$rutaPsw = "../../js/usuarios/validarLogin.php";

session_start(); 
if (isset($_SESSION['usuario'])) {
  $usuario = $_SESSION['usuario'];
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="icon" type="image/png" href="../../images/cementerio-logo.png">
  <title>Liquidacion – Expte – <?php echo($idExpediente);?> </title>


<!-- JQuery -->
  <script src="../../js/jQuery-3.7.1.js"></script>
  <!-- Bootstrap -->
  <link rel="stylesheet" href="../../css/bootstrap/bootstrap.css">
  <script src="../../js/bootstrap/bootstrap.js"></script>
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="../../images/bootstrap-icons-1.11.3">
  <link rel="stylesheet" href="../../images/bootstrap-icons-1.11.3/font/bootstrap-icons.css">
  <!-- Sweet Alert -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- DataTables -->
  <link rel="stylesheet" href="../../css/datatables.css"/>
  <script src="../../js/datatables.js"></script>
  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

  <!-- Select2 -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" defer></script>

  <script src="../../js/functions.js"></script>
  <script src="../../js/usuarios/functions.js"></script>
  <!-- CSS -->
  <link rel="stylesheet" href="../../css/style.css">
  <script src="../../js/generar_comprobante/functions.js" defer></script>
</head>
<body>

  <?php foreach ($listLiq as $liq) :
    $id = $liq->getIdRegistro();

    $fecha_liq_str =  $liq->getprimerv();
    $fechaLiquidacion = (!empty($fecha_liq_str) && $fecha_liq_str !== '0000-00-00')
    ? (new DateTime($fecha_liq_str))->format('d/m/Y') : '';
  ?>
  
    <div class="liquidacion-sheet">
      <!-- Encabezado principal -->
      <div class="liquidacion-header">
        <div class="liquidacion-logo"><img src="../../images/logo-tren.png" alt="Logo-Muni"></div>
        <div class="liquidacion-entity">
          <h1>Municipalidad de la Ciudad de Formosa<br>
            <span style="font-weight:500">Administración de Ingresos Municipales</span></h1>
        </div>
      </div>

      <!-- ==== TALON DEL CONTRIBUYENTE ==== -->
      <div id="talon">
        <div class="liquidacion-line">
          <small class="liquidacion-muted" >Talón para el Contribuyente</small>
        </div> 
        <section class="liquidacion-coupon">
          <div class="liquidacion-rubro">Rubro: <span class="liquidacion-value">DER. CEMENTERIO - CONTRIB. POR SERV. RELATIVOS A LOS CEMENTERIOS</span></div>
          <div class="liquidacion-line">
            <div class="liquidacion-badge min-w">
              Contribuyente: <strong><span class="contribuyente<?php echo($id);?>"><?php echo($liq->getnomraz());?></span></strong> &nbsp; • &nbsp; Nro. DNI: <strong><span class="dni<?php echo($id);?>"><?php echo($liq->getnro_doc());?></span></strong>
            </div>

            <div class="liquidacion-chip chip-margin-l">CUOTA: <strong><span class="cuota<?php echo($id);?>">Única</span></strong></div>
            <div class="liquidacion-chip">AÑO: <strong><span class="anio<?php echo($id);?>"><?php echo($liq->getCodBar41());?></span></strong></div>
          </div>
          <div class="liquidacion-line just-cont">
            <span class="liquidacion-badge">CUIM: <strong><span class="cuim<?php echo($id);?>"><?php echo($liq->getCuim());?></span></strong></span>
            <span class="liquidacion-badge"> &nbsp; • &nbsp; Tipo Documento: <strong>DNI</strong></span>
          </div>
          <div class="liquidacion-detail">Detalle: <span class="font-800"><span class="detalle<?php echo($id);?>"><?php echo($liq->getObservaciones());?></span></span></div>
          <div class="grid-importe">
            <div class="liquidacion-chip chip-margin-r">
              Vto: <strong><span class="liquidacion-value"><span class="vto<?php echo($id);?>"><?php echo($fechaLiquidacion);?></span></span></strong>
            </div>
            <div class="liquidacion-chip">
              Importe: <strong><span class="liquidacion-value"><span class="importe<?php echo($id);?>"><?php echo($liq->getmonto1v());?></span></span></strong>
            </div>
          </div> 

          <div class="liquidacion-payments">
            <strong>Lugares de Pago:</strong> Oficinas de Pago Fácil y BAPRO, Banco Formosa S.A., Administración de Ingresos Municipales, Dirección de Tránsito, Rapipago.
          </div>
          <div class="liquidacion-grid mar-top">
            <div class="liquidacion-field gc-s4">
              <b>Nro Cobro</b>
              <div class="liquidacion-value"><span class="nro-cobro<?php echo($id);?>"><?php echo($liq->getCodBar41()." - ".$liq->getCodBar42());?></span></div>
            </div>
            <div class="liquidacion-field gc-s4">
              <b>Liquidación</b>
              <div class="liquidacion-value"><span class="liquidacion<?php echo($id);?>"><?php echo($liq->getIdRegistro());?></span></div>
            </div>
            <div class="liquidacion-field gc-s4">
              <b>U</b>
              <div class="liquidacion-value">(<span class="usuario<?php echo($id);?>"><?php echo($liq->getcodusuimprime());?></span>)</div>
            </div>
          </div>
        </section>
      </div>

      <!-- ==== TALON DEL AREA DE CONTROL ==== -->
      <div id="talon">
        <div class="liquidacion-line">
          <small class="liquidacion-muted dash">Talón para el Area de Control</small>
        </div>
        <section class="liquidacion-coupon">
          <div class="liquidacion-rubro">Rubro: <span class="liquidacion-value">DER. CEMENTERIO - CONTRIB. POR SERV. RELATIVOS A LOS CEMENTERIOS</span></div>
          <div class="liquidacion-line">
            <div class="liquidacion-badge min-w">
              Contribuyente: <strong><span class="contribuyente<?php echo($id);?>"><?php echo($liq->getnomraz());?></span></strong> &nbsp; • &nbsp; Nro. DNI: <strong><span class="dni<?php echo($id);?>"><?php echo($liq->getnro_doc());?></span></strong>
            </div>
            <div class="liquidacion-chip chip-margin-l">CUOTA: <strong><span class="cuota<?php echo($id);?>">Única</span></strong></div>
            <div class="liquidacion-chip">AÑO: <strong><span class="anio<?php echo($id);?>"><?php echo($liq->getCodBar41());?></span></strong></div>
          </div>
          <div class="liquidacion-line just-cont">
            <span class="liquidacion-badge">CUIM: <strong><span class="cuim<?php echo($id);?>"><?php echo($liq->getCuim());?></span></strong></span>
            <span class="liquidacion-badge"> &nbsp; • &nbsp; Tipo Documento: <strong>DNI</strong></span>
          </div>
          <div class="liquidacion-detail">Detalle: <span class="font-800"><span class="detalle<?php echo($id);?>"><?php echo($liq->getObservaciones());?></span></span></div>
          <div class="grid-importe">
            <div class="liquidacion-chip chip-margin-r">
              Vto: <strong><span class="liquidacion-value"><span class="vto<?php echo($id);?>"><?php echo($fechaLiquidacion);?></span></span></strong>
            </div>
            <div class="liquidacion-chip">
              Importe: <strong><span class="liquidacion-value"><span class="importe<?php echo($id);?>"><?php echo($liq->getmonto1v());?></span></span></strong>
            </div>
          </div> 
          <div class="liquidacion-grid mar-top">
            <div class="liquidacion-field gc-s4">
              <b>Nro Cobro</b>
              <div class="liquidacion-value"><span class="nro-cobro<?php echo($id);?>"><?php echo($liq->getCodBar41()." - ".$liq->getCodBar42());?></span></div>
            </div>
            <div class="liquidacion-field gc-s4">
              <b>Liquidación</b>
              <div class="liquidacion-value"><span class="liquidacion<?php echo($id);?>"><?php echo($liq->getIdRegistro());?></span></div>
            </div>
            <div class="liquidacion-field gc-s4">
              <b>U</b>
              <div class="liquidacion-value">(<span class="usuario<?php echo($id);?>"><?php echo($liq->getcodusuimprime());?></span>)</div>
            </div>
          </div>
          <div class="liquidacion-barcodeBox">
            <svg class="liquidacion-barcode barcode<?php echo($id);?>"></svg>
          </div>
        </section>
      </div>

      <!-- ==== TALON DEL ARCHIVO DE LA MUNICIPALIDAD ==== -->

      <div id="talon">
       <div class="liquidacion-line">
          <small class="liquidacion-muted dash">Talón para el Archivo de la Municipalidad</small>
        </div> 
        <section class="liquidacion-coupon">
          <div class="liquidacion-rubro">Rubro: <span class="liquidacion-value">DER. CEMENTERIO - CONTRIB. POR SERV. RELATIVOS A LOS CEMENTERIOS</span></div>
          <div class="liquidacion-line">
            <div class="liquidacion-badge min-w">
              Contribuyente: <strong><span class="contribuyente<?php echo($id);?>"><?php echo($liq->getnomraz());?></span></strong> &nbsp; • &nbsp; Nro. DNI: <strong><span class="dni<?php echo($id);?>"><?php echo($liq->getnro_doc());?></span></strong>
            </div>
            <div class="liquidacion-chip chip-margin-l">CUOTA: <strong><span class="cuota<?php echo($id);?>">Única</span></strong></div>
            <div class="liquidacion-chip">AÑO: <strong><span class="anio<?php echo($id);?>"><?php echo($liq->getCodBar41());?></span></strong></div>
          </div>
          <div class="liquidacion-line just-cont">
            <span class="liquidacion-badge">CUIM: <strong><span class="cuim<?php echo($id);?>"><?php echo($liq->getCuim());?></span></strong></span>
            <span class="liquidacion-badge"> &nbsp; • &nbsp; Tipo Documento: <strong>DNI</strong></span>
          </div>
          <div class="liquidacion-detail">Detalle: <span class="font-800"><span class="detalle<?php echo($id);?>"><?php echo($liq->getObservaciones());?></span></span></div>
          <div class="grid-importe">
            <div class="liquidacion-chip chip-margin-r">
              Vto: <strong><span class="liquidacion-value"><span class="vto<?php echo($id);?>"><?php echo($fechaLiquidacion);?></span></span></strong>
            </div>
            <div class="liquidacion-chip">
              Importe: <strong><span class="liquidacion-value"><span class="importe<?php echo($id);?>"><?php echo($liq->getmonto1v());?></span></span></strong>
            </div>
          </div> 
          <div class="liquidacion-grid mar-top">
            <div class="liquidacion-field gc-s4">
              <b>Nro Cobro</b>
              <div class="liquidacion-value"><span class="nro-cobro<?php echo($id);?>"><?php echo($liq->getCodBar41()." - ".$liq->getCodBar42());?></span></div>
            </div>
            <div class="liquidacion-field gc-s4">
              <b>Liquidación</b>
              <div class="liquidacion-value"><span class="liquidacion<?php echo($id);?>"><?php echo($liq->getIdRegistro());?></span></div>
            </div>
            <div class="liquidacion-field gc-s4">
              <b>U</b>
              <div class="liquidacion-value">(<span class="usuario<?php echo($id);?>"><?php echo($liq->getcodusuimprime());?></span>)</div>
            </div>
          </div>
          <div class="liquidacion-barcodeBox">
            <svg class="liquidacion-barcode barcode<?php echo($id);?>"></svg> 
          </div>
        </section>
      </div>

      <!-- ==== TALON DEL ENTE RECAUDADOR ==== -->

      <div id="talon">
        <div class="liquidacion-line">
          <small class="liquidacion-muted dash">Talón para el Ente Recaudador</small>
        </div> 
        <section class="liquidacion-coupon">
          <div class="liquidacion-rubro">Rubro: <span class="liquidacion-value">DER. CEMENTERIO - CONTRIB. POR SERV. RELATIVOS A LOS CEMENTERIOS</span></div>
          <div class="liquidacion-line">
            <div class="liquidacion-badge min-w">
              Contribuyente: <strong><span class="contribuyente<?php echo($id);?>"><?php echo($liq->getnomraz());?></span></strong> &nbsp; • &nbsp; Nro. DNI: <strong><span class="dni<?php echo($id);?>"><?php echo($liq->getnro_doc());?></span></strong>
            </div>
            <div class="liquidacion-chip chip-margin-l">CUOTA: <strong><span class="cuota<?php echo($id);?>">Única</span></strong></div>
            <div class="liquidacion-chip">AÑO: <strong><span class="anio<?php echo($id);?>"><?php echo($liq->getCodBar41());?></span></strong></div>
          </div>
          <div class="liquidacion-line just-cont">
            <span class="liquidacion-badge">CUIM: <strong><span class="cuim<?php echo($id);?>"><?php echo($liq->getCuim());?></span></strong></span>
            <span class="liquidacion-badge"> &nbsp; • &nbsp; Tipo Documento: <strong>DNI</strong></span>
          </div>
          <div class="liquidacion-detail">Detalle: <span class="font-800"><span class="detalle<?php echo($id);?>"><?php echo($liq->getObservaciones());?></span></span></div>
          <div class="grid-importe">
            <div class="liquidacion-chip chip-margin-r">
              Vto: <strong><span class="liquidacion-value"><span class="vto<?php echo($id);?>"><?php echo($fechaLiquidacion);?></span></span></strong>
            </div>
            <div class="liquidacion-chip">
              Importe: <strong><span class="liquidacion-value"><span class="importe<?php echo($id);?>"><?php echo($liq->getmonto1v());?></span></span></strong>
            </div>
          </div> 
          <div class="liquidacion-grid mar-top">
            <div class="liquidacion-field gc-s4">
              <b>Nro Cobro</b>
              <div class="liquidacion-value"><span class="nro-cobro<?php echo($id);?>"><?php echo($liq->getCodBar41()." - ".$liq->getCodBar42());?></span></div>
            </div>
            <div class="liquidacion-field gc-s4">
              <b>Liquidación</b>
              <div class="liquidacion-value"><span class="liquidacion<?php echo($id);?>"><?php echo($liq->getIdRegistro());?></span></div>
            </div>
            <div class="liquidacion-field gc-s4">
              <b>U</b>
              <div class="liquidacion-value">(<span class="usuario<?php echo($id);?>"><?php echo($liq->getcodusuimprime());?></span>)</div>
            </div>
          </div>
          <div class="liquidacion-barcodeBox">
            <svg class="liquidacion-barcode barcode<?php echo($id);?>"></svg>
          </div>
        </section>
      </div>

      <div id="cupones"></div>

    </div>

    <script>
      JsBarcode(".barcode"+<?php echo($id);?>, <?php echo json_encode((string)$liq->getcodbarf()); ?>, {
        format: "CODE128",
        lineColor: "#111",
        width: 1,
        height: 30,
        displayValue: true,
        fontSize: 12,
      });
    </script>
  <?php endforeach; ?>


  <div class="liquidacion-no-print">
    <button onclick="window.print()">Imprimir</button>
  </div>
</body>

<script>

  window.onload = function () {
    window.print();
    window.onafterprint = function () {
        window.close();
    };
  };


</script>
</html>
