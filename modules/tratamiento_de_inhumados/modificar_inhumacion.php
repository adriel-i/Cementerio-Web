<?php

require_once "../../class/Contribuyente.php";
require_once "../../class/TipoTramiteExpediente.php";
require_once "../../class/Cementerio.php";
require_once "../../class/TipoContribuyenteExpForm.php";

$listadoCementerios = Cementerio::obtenerTodos();
$listadoTiposContribuyentes = TipoContribuyenteExpForm::obtenerTodos();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $idExpForm = $_GET['idExpForm'] ?? '';
} else {
    $idExpForm = 0;
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Modificar Expediente</title>
	<!-- JS -->
	<script src="../../js/modificar_inhumacion/functions.js" defer></script>
	<script>
		document.addEventListener("DOMContentLoaded", function () {
	        cargarExpedienteMod(<?php echo($idExpForm); ?>);
	    });
	</script>

</head>
<body>
	<div class="d-flex flex-column min-vh-100">

		<div class="item" id="header">
	  		<?php require_once "../../menuSub.php";?>
		</div>

		<div class="container">		
			<div class="item" id="main">
				<form class="row g-3" id="formInhumacion" method="POST" action="procesar_modificacion.php">
					<input type="number" name="idExpForm" id="idExpForm" hidden value="<?php echo($idExpForm); ?>">

					<h4>Datos de Inhumado</h4>
					<hr>
				
					<div class="col-md-6">
						<label for="numDniInh" class="form-label">D.N.I. Ihumado N°</label>
						<input  type="text"  name="numDniInh" class="onlyNum form-control" id="numDniInh" placeholder="SIN PUNTOS">
						<span id="txtInhumado"></span>
						<input type="number" name="numIdInhumado" id="numIdInhumado" hidden>
					</div>
					<div class="col-md-6">
						<label for="txtFechaF" class="form-label">Fecha Fallecido</label>
						<input  type="text" class="form-control fecha" id="txtFechaF" name="txtFechaF" placeholder="DD/MM/AAAA">
					</div>

					<h4 id="hUbicacion">Datos de Ubicación</h4>
					<input type="number" name="idLocInhumado" id="idLocInhumado" hidden>
					<hr>

					<!-- CUIDAD Y PROVINCIA -->
					<div class="col-md-6">
						<label for="txtCiudad" class="form-label">Ciudad</label>
						<input  type="text" class="form-control" id="txtCiudad" name="txtCiudad" placeholder="Argentina">
					</div>
					<div class="col-md-6">
						<label for="txtProvincia" class="form-label">Provincia</label>
						<input  type="text" class="form-control" id="txtProvincia" name="txtProvincia" placeholder="Formosa">
					</div>

					<!-- CEMENTERIO -->
					<div class="mb-3">
						<label for="cboCementerio" class="form-label">Cementerio</label>
						<select class="form-select" id="cboCementerio" name="cboCementerio">
							<?php foreach ($listadoCementerios as $cementerio): ?>
								<option value="<?php echo $cementerio->getIdCementerio(); ?>">
									<?php echo $cementerio->getNombre();?>
								</option>
							<?php endforeach ?>
						</select>
					</div>

					<!-- AREA DE SEPULTURA -->
					<div class="col-md-6">
						<label for="cboAreaSepultura" class="form-label">Área de Sepultura</label>
						<select id="cboAreaSepultura" class="form-select" name="cboAreaSepultura">
							<option selected>Seleccionar</option>
							<option value="SECTOR">Sector</option>
							<option value="SOLAR">Solar</option>
						</select>
					</div>
					<div class="col-md-6">
						<label for="txtAreaSepultura" class="form-label">Valor</label>
						<input  type="text" class="form-control" id="txtAreaSepultura" name="txtAreaSepultura" placeholder="X">
					</div>

					<!-- DISTRIBUCION DE SEPULTURA -->
					<div class="col-md-6">
						<label for="cboDisSepultura" class="form-label">Distribución de Sepultura</label>
						<select id="cboDisSepultura" class="form-select" name="cboDisSepultura">
							<option selected>Seleccionar</option>
							<option value="LADO">Lado</option>
							<option value="FILA">Fila</option>
						</select>
					</div>
					<div class="col-md-6">
						<label for="txtDisSepultura" class="form-label">Valor</label>
						<input  type="text" class="form-control" id="txtDisSepultura" name="txtDisSepultura" placeholder="X">
					</div>

					<!-- TIPO DE SEPULTURA -->
					<div class="col-md-6">
						<label for="cboTipoSepultura" class="form-label">Tipo de Sepultura</label>
						<select id="cboTipoSepultura" class="form-select" name="cboTipoSepultura">
							<option selected>Seleccionar</option>
							<option value="TUMBA">Tumba</option>
							<option value="NICHO">Nicho</option>
							<option value="PARCELA">Parcela</option>
							<option value="NICHERA">Nichera</option>
							<option value="PANTEON">Panteon</option>
						</select>
					</div>
					<div class="col-md-6">
						<label for="txtTipoSepultura" class="form-label">Valor</label>
						<input  type="text" class="form-control" id="txtTipoSepultura" name="txtTipoSepultura" placeholder="X">
					</div>

					<h4>Datos de Responsable</h4>
					<hr>
					
					<!-- DNI Y DOMICILIO RESPONSABLE -->
					<div class="mb-3">
						<label for="cboTipoContribuyente" class="form-label">Condicion</label>
						<select class="form-select" id="cboTipoContribuyente" name="cboTipoContribuyente" aria-label="ejemplo">
								<option value="NULL" selected>Seleccionar</option>
						 	<?php foreach ($listadoTiposContribuyentes as $tipo): ?>
								<option value="<?php echo $tipo->getIdTipoCon(); ?>">
									<?php echo $tipo->getDescripcion();?>
								</option>
							<?php endforeach ?>
						</select>
					</div>
					<div class="col-md-6">
						<label for="numDniRes" class="form-label">D.N.I. N°</label>
						<input  type="text" class="onlyNum form-control" id="numDniRes" name="numDniRes" placeholder="SIN PUNTOS">
					</div>
					<!--  -->
					<div class="col-md-6">
						<label for="txtResponsable" class="form-label">Apellido y Nombre</label>
						<input type="text" class="form-control" id="txtResponsable" name="txtResponsable">
						<input type="number" name="numIdResponsable" id="numIdResponsable" hidden>
					</div>

					<!-- DOMICILIO Y CELULAR -->
					<div class="col-md-6">
						<label for="numCelular" class="form-label ">Celular</label>
						<input type="text"  class="onlyNum form-control" id="numCelular" name="numCelular" placeholder="SIN 0 NI 15">
					</div>
					<div class="col-md-6">
						<label for="txtDomicilio" class="form-label">Domicilio</label>
						<input type="text" class="form-control" id="txtDomicilio" name="txtDomicilio">
					</div>

					<div class="col-12 no-print margin-bottom">
						<button type="submit" class="btn btn-primary rounded-btn" id="btnGuardar">
							Aplicar Cambios
						</button>
					</div>
					<button hidden type="button" class="btn btn-primary rounded-btn" id="btnComprobante">
						<a class="a-button" id="comprobante">
							Comprobante
						</a>
					</button>
				</form>
			</div>
		</div>
		<!-- Div oculto para imprimir -->
		<div id="comprobanteContainer" style="display: none;"></div>

		<?php require_once "../../footerSub.php"?>

	</div>	
	
</body>
</html>