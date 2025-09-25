<?php

require_once "../../class/Expediente.php";

// -> Recibo parametro
$nroExpediente = $_POST['nroExpediente'];

// -> Ejecuto funcion para traer dato
$expediente = Expediente::obtenerPorExpediente($nroExpediente);

$id = 0;

if ($expediente !== NULL) {
    $id = $expediente->getIdExpForm();
}

echo ($id);

?>

