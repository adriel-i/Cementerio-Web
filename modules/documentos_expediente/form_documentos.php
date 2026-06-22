<?php
require_once "../../class/Expediente.php";
require_once "../../class/Contribuyente.php";
require_once "../../class/DocumentoExpediente.php";

$listaExpedientes = Expediente::obtenerTodos();
$nivel = 0;

if (isset($_SESSION['usuario'])){
	$nivel = $usuario->getNivel();
}

?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" type="image/png" href="../../images/cementerio-logo.png">
	<title>Documentos Expedientes</title>

	<script src="../../js/documentos_expediente/functions.js" defer></script>
</head>

<body>

	<div class="d-flex flex-column min-vh-100">
		<div class="item" id="header">
	 		<?php require_once "../../menuSub.php";?>
		</div>
		<?php if (isset($_GET['proceso'])):
			$mensaje = $_GET['msj'];
			$proc = $_GET['proceso'];
			?>
			<script>
				Swal.fire({
					icon: <?php echo"'".($proc)."'";?>,
				 	title: <?php echo"'".($mensaje)."'";?>,
				 	showConfirmButton: false,
				 	timer: 1500
				});
				removeQueryParam('proceso');
				removeQueryParam('msj');
			</script>
		<?php endif; ?>

		<div class="container">		
			<h1 class="cont-center">Documentación de Expedientes</h1>
			<hr>
			<div class="item" id="main">
                <form class="row g-2" id="formDocumentos" method="POST" action="procesar_carga.php" enctype="multipart/form-data" onkeydown="return event.key != 'Enter';">
					<input type="number" name="idExpForm" id="idExpForm" hidden value="">

					<div class="col-12 col-md-5 translucido" id="divNroExp">
						<h4>Buscar Documentos</h4>
						<div class="cont-hr">
							<hr class="hr-corta">
						</div>

					    <div class="cont-center">
					        <div class="cont-nro-exp text-center"> 
					            
					            <label for="txtExpediente" id="lblNroExp" class="form-label w-100">N° Expediente</label>
					            
					            <div class="mx-auto" style="max-width: 184px;"> 
					                <input 
					                    type="text" 
					                    class="form-control text-center" 
					                    id="txtExpediente" 
					                    name="txtExpediente" 
					                    placeholder="LETRA-NUMERO-AÑO" 
					                    maxlength="15"
					                >
					            </div>
					            
					            <input type="number" name="idExpediente" id="idExpediente" hidden>
					            <button type="button" id="btnBuscarExp" class="btn btn-primary rounded-btn" 
								        style="margin-top: 10px; width: 50%; display: inline-flex; align-items: center; justify-content: center; height: 45px;">
								    Buscar
								</button>
					        </div>
					    </div>
					</div>

					<div class="card col-12 col-md-7" id="divCard" hidden>
						<div class="card-header" style="text-align: center;">
							Información del Expediente
						</div>

						<ul class="list-group list-group-flush">
						  <li class="list-group-item">
						  	<label class="form-label color-cyan">D.N.I. Ihumado N°: </label>
						  	<label class="form-label" id="lblDniInh" name="lblDniInh"> X </label>
						  	<br>
						  	<label class="form-label color-cyan">Apellido y Nombre: </label>
								<label class="form-label" id="lblApeYNomInh" name="lblApeYNomInh"> X </label>
						  	<br>
						  	<label class="form-label color-cyan">Fecha de Fallecimiento: </label>
								<label class="form-label" id="lblFechaFal" name="lblFechaFal"> X </label>
							</li>
					 	</ul>
					</div>

					<div class="col-12 text-center" id="loaderContainer" hidden>
					    <div class="spinner-border text-primary" role="status">
					        <span class="visually-hidden">Cargando...</span>
					    </div>
					    <p class="mt-2">Buscando documentos...</p>
					</div>

					<div class="container container-items" id="cont-docs">

					</div>
					
				</form>
			</div>
		</div>

		<?php require_once "../../footerSub.php"?>

	</div>	
</body>

</html>