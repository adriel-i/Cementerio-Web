<?php

require_once "configs.php";
require_once "class/Usuario.php";

$mensaje = "";
	// SI LA VARIABLE ERROR EXISTE 
if (isset($_GET['error'])) {
	$error = $_GET['error'];

	if ($error == ERROR_LOGIN_CODE) {
		$mensaje = ERROR_LOGIN_MENSAJE;
		// SI EL ERROR ES = AL CODIGO DE ERROR DE MENSAJE
	} else if ($error == MENSAJE_CODE) {
		$mensaje = MENSAJE_NECESITA_LOGIN;	
	}
}

$rutaDestroy = "modules/usuarios/session_destroy.php";
$rutaForm = "modules/usuarios/loguear_usuario.php?redir=../../index.php";
$rutaUser = "js/usuarios/cargarUsuario.php";
$rutaPsw = "js/usuarios/validarLogin.php";
$nivel = 0;

session_start(); 
if (isset($_SESSION['usuario'])) {
	$usuario = $_SESSION['usuario'];
	$nivel = $usuario->getNivel();
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>menu</title>
	<!-- JQuery -->
	<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
	<script src="js/jQuery-3.7.1.js"></script>
	<!-- Bootstrap -->
	<link rel="stylesheet" href="css/bootstrap/bootstrap.css">
	<script src="js/bootstrap/bootstrap.js"></script>
	<!-- Bootstrap Icons -->
	<link rel="stylesheet" href="images/bootstrap-icons-1.11.3">
	<link rel="stylesheet" href="images/bootstrap-icons-1.11.3/font/bootstrap-icons.css">
	<!-- Sweet Alert -->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<!-- DataTables -->
	<link rel="stylesheet" href="css/datatables.css"/>
	<script src="js/datatables.js"></script>
	<!-- Select2 -->
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" defer></script>
	<!-- JS -->
	<script src="js/functions.js"></script>
	<script src="js/usuarios/functions.js"></script>
	<!-- CSS -->
	<link rel="stylesheet" href="css/new-style.css">
</head>
<body>

	<div class="btn-group menu">
		<a href="#" class="">
			<img class="img-menu" src="images/cementerio-logo.png" alt="Cementerio">
		</a>
		<h2 class="title-header">Cementerio Digital</h2>
		<?php if (isset($_SESSION['usuario'])) { ?>
			<span id="username" name="username" class="">
				<?php echo ($usuario->getNombre());	?>
			</span>
			<button type="button" class="btnImg" data-bs-toggle="modal" id="btnLogin" data-bs-target="#staticBackdrop"> 
				<i class="bi bi-person-circle"></i>
			</button>
		<?php } ?>
			

			
		
		

		<!-- VENTANA MODAL LOGIN -->
		<?php require_once "login.php"?>
	
	</div>		
</body>
</html>
