<?php
require_once "../../class/Expediente.php";
require_once "../../class/Contribuyente.php";

$listaExpedientes = Expediente::obtenerTodos();
// var_dump($listaExpedientes);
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
	<title>Listado Inhumados</title>

	<!-- JS -->
	<script src="../../js/listado_inhumados/functions.js" defer></script>
</head>

<body>
	<ul class="background">
		<?php for ($i = 0; $i < 10; ++$i) {
			echo("<li></li>");
		}?>
	</ul>

	<div class="d-flex flex-column min-vh-100 ">
		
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
			<h1 class="cont-center">Lista de Expedientes</h1>
			<hr>
			<div class="container d-flex flex-column min-vh-100">
				  
			    <!-- Filtros en línea -->
			    <div class="d-flex align-items-center mb-4">
			      
			      	<!-- Filtrar -->
					<div class="divMitad">
						<h5>Filtrar</h5>
				        <hr>
				        <div class="col-md-4">
							<select class="form-select" id="filtroEstado">
					            <option value="">Estado</option>
					            <option value="Confirmado">Confirmados</option>
					            <option value="Pendiente">Pendientes</option>
					        </select>
				        </div>
					</div>
			    </div>

				<table class="dataTable table table-striped table-bordered table-hover translucido" id="tblInhumaciones" style="font-size: 15px;">
					<thead>
						<tr>
							<th class="text-center" scope="col">ID</th>
							<th class="text-center" scope="col">EXPEDIENTE</th>
							<th class="text-center" scope="col">FECHA CARGA</th>
							<th class="text-center" scope="col">INHUMADO</th>
							<th class="text-center" scope="col">DNI</th>
							<th class="text-center" scope="col">ESTADO</th>
							<th class="text-center" scope="col">OPCIONES</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach  ($listaExpedientes as $expte): ?>
							<tr class="py-0 <?php echo $expte->getConfirmado() == 1 ? 'row-confirmado' : 'row-pendiente' ?>">
								<td class="py-0"><?php echo $expte->getIdExpForm();?></td>
								<td class="py-0"><?php echo $expte->getExpediente();?></td>
								<td data-order="<?= $expte->getFecExp()->format('Y-m-d') ?>">
								  <?= $expte->getFecExp()->format('d/m/Y') ?>
								</td>
								<td class="py-0"><?php echo $expte->Contribuyente->getNombre();?></td>
								<td class="py-0"><?php echo $expte->Contribuyente->getNroDni();?></td>
								<td class="py-0"><?php echo $expte->getConfirmado() == 1 ? 'Confirmado' : 'Pendiente' ?></td>

								<td class="py-0">
									<button class="btn-table abrirPopup" 
										name="btnVer" 
										title="Ver Detalle" 
										id="<?php echo $expte->getIdExpForm();?>">
										<i class="bi bi-eye-fill"></i>
									</button>

									<button class="btn-table print" 
										name="btnPrint" 
										title="Imprimir Expediente" 
										id="<?php echo $expte->getIdExpForm();?>">
										<i class="bi bi-file-earmark-pdf-fill"></i>
									</button>

									<button class="btn-table print-liquidacion" 
										name="btnPrint" 
										title="Imprimir Liquidacion" 
										id="<?php echo $expte->getIdExpForm();?>">
										<i class="bi bi-file-earmark-binary-fill"></i>
									</button>

									<button class="btn-table delete" 
										name="btnDelete" 
										title="Eliminar" 
										id="<?php echo $expte->getIdExpForm();?>">
										<i class="bi bi-trash-fill"></i>
									</button>
								</td>
							</tr>
						<?php endforeach ?>
					</tbody>
				</table>
			</div>
		</div>

		<?php require_once "../../footerSub.php"?>
		
	</div>

</body>
	
</html>
