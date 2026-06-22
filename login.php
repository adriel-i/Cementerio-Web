
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Login</title>
	<link rel="stylesheet" href="">
	<link rel="icon" type="image/png" href="images/cementerio-logo.png">
	
</head>
<body>
	
	<form class="row g-3" method="POST" id="frmLoginModal" action="<?php echo($rutaForm);?>">
		<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<h1 class="modal-title fs-5" id="staticBackdropLabel">Iniciar Sesión</h1>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		      		</div>

			      	<div class="modal-body">
		      			<?php if (isset($_SESSION["usuario"])) : ?>

							<i class="bi bi-person-badge tarjeta"></i>
							<h3><?php echo($usuario->getNombre());?></h3>

						<?php endif; ?>
		      			
		    		</div>

			      	<div class="modal-footer">
			      		<?php if (isset($_SESSION["usuario"])) : ?>
							<a href="<?php echo($rutaDestroy);?>" class="btn btn-secondary rounded-btn red">
	      						Cerrar Sesion
	      					</a>
		
						<?php endif; ?>
			      	</div>
		    	</div>
		  	</div>
		</div>
	</form>
	
</body>
</html>