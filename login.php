
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Login</title>
	<link rel="stylesheet" href="">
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
							<span><?php echo($usuario->getNombre());?></span>
							
						<?php else : ?>
								
						<!-- 	<label for="user" class="form-label">Usuario</label>
							<input required type="text" class="onlyNum form-control" id="user" name="user">
							<span id="msjUser" class="block" name="<?php// echo($rutaUser);?>"></span>

							<label for="password" class="form-label">Contraseña</label>
							<input required type="password" class="form-control" id="password" name="password">
							<span id="msjPassword" class="block" name="<?php// echo($rutaPsw);?>"></span>
 -->
						<?php endif; ?>
		      			
		    		</div>

			      	<div class="modal-footer">
			      		<?php if (isset($_SESSION["usuario"])) : ?>
							<a href="<?php echo($rutaDestroy);?>" class="btn btn-secondary rounded-btn red">
	      						Cerrar Sesion
	      					</a>
						<?php else :  ?>
	
						<!-- 	<button type="button" class="btn btn-secondary rounded-btn red" data-bs-dismiss="modal" id="cancelar">
	      						Cancelar
	      					</button>

	      					<button type="submit" class="btn btn-secondary rounded-btn" id="ingresar">
								Ingresar
							</button> -->
						<?php endif; ?>
			      	</div>
		    	</div>
		  	</div>
		</div>
	</form>
	
</body>
</html>