<?php
// ngrok config add-authtoken 2XcYridfeDK2oKmuRILG1qXMRGa_2wvrYVNWQHa7ZKKGYi3zw
// ngrok http 80

// cloudflared tunnel --url http://localhost:80
require_once "class/Contribuyente.php";
require_once "class/Expediente.php";

$nivel = 0;

// if (isset($_SESSION['usuario'])){
// 	$nivel = $usuario->getNivel();
// }

$totalExp = Expediente::obtenerCantidadExp();
$ultimoExp = Expediente::obtenerUltimoExp();

$fecha_string = $ultimoExp->getFecExp();
$fecha_ult = (!empty($fecha_string) && $fecha_string !== '0000-00-00')
	? (new DateTime($fecha_string))->format('d/m/Y') : '';

$expPend = Expediente::obtenerCantidadExpPend();
$expConf = Expediente::obtenerCantidadExpConf();

?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" type="image/png" href="images/cementerio-logo.png">

	<title>Cementerio</title>
</head>

<body>

	<ul class="background">
		<?php for ($i = 0; $i < 10; ++$i) {
			echo("<li></li>");
		}?>
	</ul>
	
	<div class="d-flex flex-column min-vh-100 ">
		
		<div class="item" id="header">
			<?php require_once "menu.php";?>
		</div>

		<div class="content">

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

			<?php if ($nivel == 1):?>
				
			<div class="container container-items d-flex flex-wrap justify-content-center">
				<button class="card-button" id="btnTratamiento">
					<h1>Tratamiento <br>de<br> Inhumado</h1>
				</button>

				<button class="card-button" id="btnListado">
					<h1>Listado <br>de<br> Expedientes</h1>
				</button>

				<button class="card-button" id="btnDocumentos">
					<h1>Documentos <br>de<br> Expediente</h1>
				</button>
			</div>

			<!-- <div class="container center">
				<hr>
				<h1>Información Estadística</h1>
				<hr>
			</div>	
			 
			<br>

			<div class="container left">
				<div class="translucido card-stat" id="btnVerTotalExp" style="display: inline-block;">
					<h3>Total de Expedientes</h3>

					<h1><?php //echo($totalExp);?></h1>
					<h5>Expedientes cargados en el sistema</h5>
				</div>
			</div>

			<div class="container right">
				<div class="translucido card-stat" id="btnVerUltExp" style="display: inline-block;">
					<h3>Último expediente cargado</h3>
					<input type="number" id="idExp" value="<?php //echo($ultimoExp->getIdExpForm());?>" hidden>
					<h5><b>ID:</b> <?php //echo($ultimoExp->getIdExpForm());?></h5>
					<h5><b>Expediente:</b> <?php //echo($ultimoExp->getExpediente());?></h5>
					<h5><b>Fecha:</b> <?php //echo($fecha_ult);?></h5>
				</div>
			</div>

			<div class="container left">
				<div class="translucido card-stat" id="btnVerExpRev" style="display: inline-block;">
					<h3>Expedientes Pendientes</h3>

					<h1><?php //echo($expPend);?></h1>
					<h5>Expedientes pendientes de revisión</h5>
				</div>
			</div>

			<div class="container right">
				<div class="translucido card-stat" id="btnVerExpCon" style="display: inline-block;">
					<h3>Expedientes Confirmados</h3>

					<h1><?php //echo($expConf);?></h1>
					<h5>Expedientes están confirmados</h5>
				</div>
			</div> -->

			<div class="container center">
			    <hr>
			    <h1>Información Estadística</h1>
			    <hr>
			</div>

			<div class="stats-grid">
			    <div class="translucido card-stat" id="btnVerTotalExp">
			        <h3>Total de Expedientes</h3>
			        <h1><?php echo($totalExp);?></h1>
			        <h5>Expedientes cargados en el sistema</h5>
			    </div>

			    <div class="translucido card-stat" id="btnVerUltExp">
			        <h3>Último expediente cargado</h3>
			        <input type="number" id="idExp" value="<?php echo($ultimoExp->getIdExpForm());?>" hidden>
			        <h5><b>ID:</b> <?php echo($ultimoExp->getIdExpForm());?></h5>
			        <h5><b>Expediente:</b> <?php echo($ultimoExp->getExpediente());?></h5>
			        <h5><b>Fecha:</b> <?php echo($fecha_ult);?></h5>
			    </div>

			    <div class="translucido card-stat" id="btnVerExpRev">
			        <h3>Expedientes Pendientes</h3>
			        <h1><?php echo($expPend);?></h1>
			        <h5>Expedientes pendientes de revisión</h5>
			    </div>

			    <div class="translucido card-stat" id="btnVerExpCon">
			        <h3>Expedientes Confirmados</h3>
			        <h1><?php echo($expConf);?></h1>
			        <h5>Expedientes están confirmados</h5>
			    </div>
			</div>

			<br>

			<?php elseif($nivel == 2):?>
				<div class="container container-items d-flex flex-wrap justify-content-center">
					<button class="card-button" id="btnTratamiento">
				<h1>Tratamiento <br>de<br> Inhumado</h1>
				</button>
			</div>

			<?php else:?>
				<div class="container center">
				<h1>¡Bienvenido a Cementerio Digital!</h1>
				<form class="row g-2 form-small" method="POST" id="frmLogin" action="<?php echo($rutaForm);?>">
					<div class="card translucido">
						<div class="card-header" >
							<h3>Iniciar Sesión</h3>
						</div>

							<div class="modal-body">
								<br>
								<div class="mb-3" style="text-align: left; margin-inline: 20%;">
									<label for="user" class="form-label">Usuario</label>
									<input required type="text" class="onlyNum form-control" id="user" name="user">
									<span id="msjUser" class="block" name="<?php echo($rutaUser);?>"></span>
								</div>

								<div class="mb-3" style="text-align: left; margin-inline: 20%;">
									<label for="password" class="form-label">Contraseña</label>
									<input required type="password" class="form-control" autocomplete="off" id="password" name="password">
									<span id="msjPassword" class="block" name="<?php echo($rutaPsw);?>"></span>
								</div>
								<br>
							</div>

							<div class="center" >
		 					<button type="button" class="btn btn-secondary rounded-btn" id="ingresar">
									Ingresar
								</button>
							</div>
							<br>
					</div>
				</form>
				
				</div>
			<?php endif;?>
		</div>

		<div class="foot">
			<?php require_once "footer.php"?>
		</div>
	</div>
</body>

</html>