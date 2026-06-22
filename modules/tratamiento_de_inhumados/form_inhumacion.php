<?php

require_once "../../class/Contribuyente.php";
require_once "../../class/TipoTramiteExpediente.php";
require_once "../../class/Cementerio.php";
require_once "../../class/TipoContribuyenteExpForm.php";
require_once "../../class/TipoEstadoCivil.php";
require_once "../../class/Barrio.php";
require_once "../../class/Calle.php";

$listadoTiposTramites = TipoTramiteExpediente::obtenerTodos();
$listadoCementerios = Cementerio::obtenerTodos();
$listadoTiposContribuyentes = TipoContribuyenteExpForm::obtenerTodos();

// COMBO ESTADO CIVIL PARA SWALERT
$listadoTiposEstadoCivil = TipoEstadoCivil::obtenerTodos();
$opcEstadoCivil = '';
foreach ($listadoTiposEstadoCivil as $estCivil) {
	$opcEstadoCivil .= '<option value="' . $estCivil->getId() . '">' . $estCivil->getDescripcion() . '</option>';
}

// COMBO BARRIO PARA SWALERT
$listadoBarrios = Barrio::obtenerTodos();
$opcBarrios = '';
foreach ($listadoBarrios as $barrio) {
	$opcBarrios .= '<option value="' . $barrio->getId() . '">' . $barrio->getDetalle() . '</option>';
}

// COMBO CALLE PARA SWALERT
$listadoCalles = Calle::obtenerTodos();
$opcCalles = '';
foreach ($listadoCalles as $calle) {
	$opcCalles .= '<option value="' . $calle->getId() . '">' . $calle->getDetalle() . '</option>';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$idExpForm = $_POST['id'] ?? '';
} else {
	$idExpForm = 0;
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" type="image/png" href="../../images/cementerio-logo.png">

	<title>Tratamiento de Inhumado</title>

	<script src="../../js/form_inhumacion/functions.js" defer></script>
</head>

<body>

	<ul class="background">
		<?php for ($i = 0; $i < 10; ++$i) {
			echo("<li></li>");
		}?>
	</ul>

	<div class="d-flex flex-column min-vh-100">
		<div class="item" id="header">
	 		<?php require_once "../../menuSub.php";?>
		</div>
		<?php if (isset($_GET['exito'])):
			$mensaje = $_GET['msj'];
			?>
			<script>
				Swal.fire({
					icon: "success",
				 	title: <?php echo"'".($mensaje)."'";?>,
				 	showConfirmButton: false,
				 	timer: 1500
				});
				removeQueryParam('exito');
				removeQueryParam('msj');
			</script>
		<?php endif; ?>

		<div class="container">

			<h1 class="cont-center">Tratamiento de Inhumado</h1>		
			<hr>
			<div class="item" id="main">
				<form class="row g-2" id="formInhumacion" autocomplete="off" method="POST" action="procesar_carga.php">
					<input type="number" name="idExpForm" id="idExpForm" hidden value="<?php echo($idExpForm); ?>">

					<h4>Tipo de Tratamiento</h4>
					<div class="cont-hr">
						<hr class="hr-corta">
					</div>

					<?php foreach ($listadoTiposTramites as $tramite): ?>
						<div class="form-check form-switch">
					 		 <input class="form-check-input required listTramites" type="checkbox" role="switch" name="itemsTramites[]"
					 		id="<?php echo $tramite->getIdTipoTraForm(); ?>" value="<?php echo $tramite->getIdTipoTraForm(); ?>">
					 		<label class="form-check-label" for="<?php echo $tramite->getIdTipoTraForm(); ?>">
					 			<?php echo $tramite->getDescripcion(); ?>
					 		</label>
						</div>
					<?php endforeach ?>

					<div class="col-md-5 col-12 translucido" id="divNroExp" hidden>
						<h4>Expediente</h4>
						<div class="cont-hr">
							<hr class="hr-corta">
						</div>

						<label for="txtLetra" id="lblNroExp" class="form-label">N° Expediente</label>
						<br>
						<div class="d-flex justify-content-between align-items-center">
							<input type="text" class="form-control" id="txtLetra" name="txtLetra" placeholder="LETRA" style="width: 30%;">
							<span>-</span>
							<input type="text" class="form-control onlyNum" id="txtNumero" name="txtNumero" placeholder="NUMERO" style="width: 30%;">
							<span>-</span>
							<input type="text" class="form-control onlyNum" id="txtAnio" name="txtAnio" placeholder="AÑO" style="width: 30%;">
						</div>
						<input type="number" name="idExpediente" id="idExpediente" value="0" hidden>
					</div>

					<div class="card" style=" display: block;" id="divCard" hidden>
						<div class="card-header" style="text-align: center;">
							Información del Expediente
						</div>

						<ul class="list-group list-group-flush">
							<li class="list-group-item">
								<span class="form-label color-cyan">D.N.I. Ihumado N°: </span>
								<span class="form-label" id="lblDniInh" name="lblDniInh"></span>
								<br>
								<span class="form-label color-cyan">Apellido y Nombre: </span>
								<span class="form-label" id="lblApeYNomInh" name="lblApeYNomInh"></span>
								<br>
								<span class="form-label color-cyan">Fecha de Fallecimiento: </span>
								<span class="form-label" id="lblFechaFal" name="lblFechaFal"></span>
							</li>

							<li class="list-group-item">
								<span class="form-label color-cyan">Ciudad: </span>
								<span class="form-label" id="lblCiudad" name="lblCiudad"></span>
								<br>
								<span class="form-label color-cyan">Localidad: </span>
								<span class="form-label" id="lblProvincia" name="lblProvincia"></span>
								<br>
								<span class="form-label color-cyan">Cementerio: </span>
								<span class="form-label" id="lblCementerio" name="lblCementerio"></span>
								<br>
								<span class="form-label color-cyan">Area de Sepultura: </span>
								<span class="form-label" id="lblAreaSep" name="lblAreaSep"></span>
								<br>
								<span class="form-label color-cyan">Distribución de Sepultura: </span>
								<span class="form-label" id="lblDisSep" name="lblDisSep"></span>
								<br>
								<span class="form-label color-cyan">Tipo de Sepultura: </span>
								<span class="form-label" id="lblTipoSep" name="lblTipoSep"></span>
							</li>

							<li class="list-group-item">
								<span class="form-label color-cyan">Condicion Encargado: </span>
								<span class="form-label" id="lblConEnc" name="lblConEnc"></span>
								<br>
								<span class="form-label color-cyan">D.N.I. N°: </span>
								<span class="form-label" id="lblDniEnc" name="lblDniEnc"></span>
								<br>
								<span class="form-label color-cyan">Apellido y Nombre: </span>
								<span class="form-label" id="lblApeYNomEnc" name="lblApeYNomEnc"></span>
								<br>
								<span class="form-label color-cyan">Telefono: </span>
								<span class="form-label" id="lblCelular" name="lblCelular"></span>
								<br>
								<span class="form-label color-cyan">Domicilio: </span>
								<span class="form-label" id="lblDomicilio" name="lblDomicilio"></span>
							</li>
					 	</ul>
					</div>

					<h4>Datos de Inhumado</h4>
					<div class="cont-hr">
						<hr class="hr-corta">
					</div>
					
					<div class="row">
						<div class="col-md-6 col-12 translucido">
							<label for="numDniInh" class="form-label">D.N.I. Ihumado N°</label>
							<input type="text" name="numDniInh" class="onlyNum form-control" id="numDniInh" placeholder="SIN PUNTOS" required>
							<span id="txtInhumado"></span>
							<input type="number" name="numIdInhumado" id="numIdInhumado" hidden>

							<button type="button" class="btn btn-primary rounded-btn" id="btnPopUpInh" hidden>
								Cargar Datos
							</button>
						</div>
						<div class="col-md-6 col-12 translucido">
							<label for="txtFechaF" class="form-label fecha ">Fecha Fallecido</label>
							<input type="text" class="form-control fecha" id="txtFechaF" name="txtFechaF" onblur="validarFecha(this.value)" placeholder="DD/MM/AAAA" required>
							<span class="errorFecha" style="color: red;" hidden></span>
						</div>
					</div>
					
					<h4 id="hUbicacion" class="translucido">Datos de Ubicación</h4>
					<div class="cont-hr">
						<hr class="hr-corta">
					</div>

					<div class="row">
						<div class="col-md-6 col-12 translucido">
							<label for="txtCiudad" class="form-label">Ciudad</label>
							<input type="text" class="form-control" id="txtCiudad" name="txtCiudad" placeholder="Ej: Formosa" required>
						</div>
						<div class="col-md-6 col-12 translucido">
							<label for="txtProvincia" class="form-label">Localidad</label>
							<input type="text" class="form-control" id="txtProvincia" name="txtProvincia" placeholder="Ej: Formosa" required>
						</div>
					</div>

					<div class="row">
						<div class="mb-3 translucido col-12">
							<label for="cboCementerio" class="form-label">Cementerio</label>
							<select class="form-select" id="cboCementerio" name="cboCementerio" required>
								<?php foreach ($listadoCementerios as $cementerio): ?>
									<option value="<?php echo $cementerio->getIdCementerio(); ?>">
										<?php echo $cementerio->getNombre();?>
									</option>
								<?php endforeach ?>
							</select>
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 col-12 translucido">
							<label for="cboAreaSepultura" class="form-label">Área de Sepultura</label>
							<select id="cboAreaSepultura" class="form-select" name="cboAreaSepultura" required>
								<option selected>Seleccionar</option>
								<option value="SECTOR">Sector</option>
								<option value="SOLAR">Solar</option>
								<option value="BAJOTIERRA">Bajo Tierra</option>

							</select>
						</div>
						<div class="col-md-6 col-12 translucido">
							<label for="txtAreaSepultura" class="form-label">Valor</label>
							<input type="text" class="form-control" id="txtAreaSepultura" name="txtAreaSepultura" placeholder="X" required>
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 col-12 translucido">
							<label for="cboDisSepultura" class="form-label">Distribución de Sepultura</label>
							<select id="cboDisSepultura" class="form-select" name="cboDisSepultura" required>
								<option selected>Seleccionar</option>
								<option value="LADO">Lado</option>
								<option value="FILA">Fila</option>
							</select>
						</div>
						<div class="col-md-6 col-12 translucido">
							<label for="txtDisSepultura" class="form-label">Valor</label>
							<input type="text" class="form-control" id="txtDisSepultura" name="txtDisSepultura" placeholder="X" required>
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 col-12 translucido">
							<label for="cboTipoSepultura" class="form-label">Tipo de Sepultura</label>
							<select id="cboTipoSepultura" class="form-select" name="cboTipoSepultura" required>
								<option selected>Seleccionar</option>
								<option value="TUMBA">Tumba</option>
								<option value="NICHO">Nicho</option>
								<option value="PARCELA">Parcela</option>
								<option value="NICHERA">Nichera</option>
								<option value="PANTEON">Panteon</option>
							</select>
						</div>
						<div class="col-md-6 col-12 translucido">
							<label for="txtTipoSepultura" class="form-label">Valor</label>
							<input type="text" class="form-control" id="txtTipoSepultura" name="txtTipoSepultura" placeholder="X" required>
						</div>
					</div>
					
					<h4>Datos de Responsable</h4>
					<div class="cont-hr">
						<hr class="hr-corta">
					</div>
					
					<div class="row">
						<div class="mb-3 translucido col-12">
							<label for="cboTipoContribuyente" class="form-label">Condicion</label>
							<select class="form-select" id="cboTipoContribuyente" name="cboTipoContribuyente" aria-label="ejemplo" required>
									<option value="NULL" selected>Seleccionar</option>
							 	<?php foreach ($listadoTiposContribuyentes as $tipo): ?>
									<option value="<?php echo $tipo->getIdTipoCon(); ?>">
										<?php echo $tipo->getDescripcion();?>
									</option>
								<?php endforeach ?>
							</select>
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 col-12 translucido">
							<label for="numDniRes" class="form-label">D.N.I. N°</label>
							<input type="text" class="onlyNum form-control" id="numDniRes" name="numDniRes" placeholder="SIN PUNTOS" required>
							<span id="spanResponsable"></span>
							<br>
							<button type="button" class="btn btn-primary rounded-btn" id="btnPopUpRes" hidden>
								Cargar Datos de Contribuyente
							</button>
						</div>

						<div class="col-md-6 col-12 translucido">
							<label for="txtResponsable" class="form-label">Apellido y Nombre</label>
							<input type="text" class="form-control" id="txtResponsable" name="txtResponsable" required>
							<input type="number" name="numIdResponsable" id="numIdResponsable" hidden>
						</div>
					</div>

					<div class="row">
						<div class="col-md-6 col-12 translucido">
							<label for="numCelular" class="form-label ">Celular</label>
							<input type="text" class="onlyNum form-control" id="numCelular" name="numCelular" placeholder="SIN 0 NI 15" required>
							<br>
							<button type="button" class="btn btn-primary rounded-btn" id="btnPopUpCel" hidden>
								Cargar Datos de Comunicacion
							</button>
						</div>
						<div class="col-md-6 col-12 translucido">
							<label for="txtDomicilio" class="form-label">Domicilio</label>
							<input type="text" class="form-control" id="txtDomicilio" name="txtDomicilio" required>
							<br>
							<button type="button" class="btn btn-primary rounded-btn form-control" id="btnPopUpDom" hidden>
								Cargar Datos de Domicilio
							</button>
						</div>
					</div>

					<div class="col-12 no-print margin-bottom">
						<button type="submit" class="btn btn-primary rounded-btn" id="btnGuardar">
							Guardar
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
		<div id="comprobanteContainer" style="display: none;"></div>

		<?php require_once "../../footerSub.php"?>

	</div>	
	<script>
		const opcEstadoCivilHTML = `<?= $opcEstadoCivil ?>`;
		const opcBarriosHTML = `<?= $opcBarrios ?>`;
		const opcCallesHTML = `<?= $opcCalles ?>`;
	</script>

</body>
</html>