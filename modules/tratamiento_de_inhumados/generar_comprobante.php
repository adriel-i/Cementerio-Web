<?php

require_once "../../configs.php";
require_once "../../class/TipoTramiteExpediente.php";
require_once "../../class/Usuario.php";

// *****************************************************************************************************
require_once "../../class/Liquidacion.php";
require_once "../../class/Expediente.php";
// *****************************************************************************************************



$fechaNow = date("d-m-Y");
$dia = date("d", strtotime($fechaNow)); 
$mes_en = strftime("%B", strtotime($fechaNow));
$anio = date("Y", strtotime($fechaNow)); 

$idExpediente = $_GET['idExpediente'];
// -> Cargo tramites realizados sobre el expediente
$listadoTiposTramites = TipoTramiteExpediente::obtenerTramitesExpediente($idExpediente);


$rutaDestroy = "../usuarios/session_destroy.php";
$rutaForm = "../../modules/usuarios/loguear_usuario.php?redir=../../modules/tratamiento_de_inhumados/form_inhumacion.php";
$rutaUser = "../../js/usuarios/cargarUsuario.php";
$rutaPsw = "../../js/usuarios/validarLogin.php";


// *****************************************************************************************************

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

// *****************************************************************************************************


session_start(); 
if (isset($_SESSION['usuario'])) {
	$usuario = $_SESSION['usuario'];
}


?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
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
	<script src="../../js/functions.js"></script>
	<script src="../../js/usuarios/functions.js"></script>
	<!-- CSS -->
	<link rel="stylesheet" href="../../css/style.css">



	<script src="../../js/generar_comprobante/functions.js" defer></script>

	<link rel="icon" type="image/png" href="../../images/cementerio-logo.png">
	<title>Expediente – <?php echo($idExpediente);?></title>
	
</head>
<body>

	<div id="contenido">
		
		<div class="item com-header">
		    <header class="header" style="display: flex; justify-content: space-between; align-items: center;">
		        <div class="logo-container" style="display: flex; align-items: center;">
		            <img src="../../images/logo-muni-blanco.png" alt="Logo-Muni">
		            <div class="text-container">
		                <span class="bold">Municipalidad de la Ciudad de Formosa</span>
		                <span>Secretaría de Obras Públicas</span>
		                <span>Dirección de Obras Privadas</span>
		                <span>Departamento de Cementerio</span>
		            </div>
		        </div>
		        <img class="i-right" src="../../images/tu-ciudad-digital.png" alt="Ciudad-Digital">
		    </header>
		</div>
		
		<div class="item com-main">
			<div class="right">
				Formosa, <?php echo($dia);?> de <?php echo $meses[$mes_en]; ?> de <?php echo($anio);?>
			</div>

			<div class="left membrete">
				<p class="m-0">
					SEÑOR INTENDENTE
					<br>
					DE LA MUNICIPALIDAD
					<br>
					DE LA CIUDAD DE FORMOSA
					<br>
					<b>ING. JORGE JOFRE</b>
					<br>
					<span class="italic">SU DESPACHO:</span>
				</p>
			</div>

			<div class="center">
				ME DIRIJO A USTED PARA SOLICITAR:
			</div>
			
			<div class="container-grid-2">
				<div class="col-grid">
					<ul>
						<?php foreach ($listadoTiposTramites as $tramite): ?>
							<li>
								<?php echo $tramite->getDescripcion(); ?>
							</li>
						<?php endforeach ?>
					</ul>
				</div>
				<div class="col-grid">
					<div class="box-exp">
						<ul class="list-group box-exp">
							<li class="list-group-item item-center">
						  		EXPEDIENTE INTERNO
							</li>
						  	<li class="list-group-item">
							  	<b>Letra:</b> <span id="expLetra"></span>
							  	<b>- N°:</b> <span id="expNro"></span>
							  	<b>- Año:</b> <span id="expAnio"></span>
							</li>
						  	<li class="list-group-item">
								<b>Fecha:</b> <span id="fechaExp"></span>
						  	</li>
						</ul>
					</div>
				</div>
			</div>

			<div class="justify">
				<p class="general">
					De los restos de <b><span id="inhNombre"></span></b>, Fallecido el <b><span id="fechaFal"></span></b>, localizado en la Ciudad de <b><span id="ciudad"></span></b>, Provincia de <b><span id="provincia"></span></b>. En el cementerio <b><span id="cementerio"></span></b><span id="area-sepultura">:</span> <b><span id="valor-area-sepultura"></span></b>, <span id="dist-sepultura">:</span> <b><span id="valor-dist-sepultura"></span></b>, <span id="tipo-sepultura">:</span> <b><span id="valor-tipo-sepultura"></span></b>.
				</p>
				<p class="traslado">
					Traslado a la Ciudad de <b><span id="ciudad"></span></b>, Provincia de <b><span id="provincia"></span></b>. En el cementerio <b><span id="cementerio"></span></b>, <span id="area-sepultura">:</span> <b><span id="valor-area-sepultura"></span></b>, <span id="dist-sepultura">:</span> <b><span id="valor-dist-sepultura"></span></b>, <span id="tipo-sepultura">:</span> <b><span id="valor-tipo-sepultura"></span></b>. Expediente: <b><span id="expedienteNew"></span></b>, F.O. N°______.
				</p>
			</div>

			<div class="center adjuntos">
				SE ACOMPAÑA A LA PRESENTE:
			</div>

			<div class="left adjuntos">
				<ul>
					<li>
						<label>
							<input type="checkbox" name="item1"/>
							CERTIFICADO DE DEFUNCIÓN
						</label>
					</li>
				</ul>
				<ul>
					<li>
						<label>
							<input type="checkbox" name="item2"/>
							COPIA DE DNI DEL SOLICITANTE
						</label>
					</li>
				</ul>
				<ul>
					<li>
						<label>
							<input type="checkbox" name="item3"/>
							VERIFICACION DEL ENCARGADO DEL CEMENTERIO
						</label>
					</li>
				</ul>
				<ul>
					<li>
						<label>
							<input type="checkbox" name="item4"/>
							CERTIFICADO DE CREMACION
						</label>
					</li>
				</ul>
			</div>

			<div class="center">
				SIN OTRO PARTICULAR SALUDO A UD., ATENTAMENTE
			</div>

			<div class="left firma">
				<p>
					Firma: _____________________
				</p>
				<p>
					Aclaración: <b><span id="conNombre"></span></b>
				</p>
				<p>
					Documento: <b><span id="conDni"></span></b>
				</p>
				<p>
					Domicilio: <b><span id="conDomicilio"></span></b>
				</p>
				<p>
					Cel: <b><span id="conTelefono"></span></b>
				</p>
			</div>

		</div>		

		<div class="center no-print" id="print" > 
			<button class="btn btn-primary rounded-btn" type="button" id="btnPrint">
				Imprimir
			</button>
		</div>

		<div class="item com-footer">
			<footer class="footer">
		        <img src="../../images/logo-tren.png" alt="Logo-Muni">
	    	</footer>
		</div> 
	</div>

	<script>
        $(document).ready(function() {
			cargarDatosComprobante(<?php echo($idExpediente);?>);

			window.addEventListener('DOMContentLoaded', function () {
			    setTimeout(() => {
			        window.print();
			        window.onafterprint = function () {
			            window.close();
			        };
			    }, 400); // Ajustar según la carga dinámica
			});
        });
    </script>

</body>
</html>