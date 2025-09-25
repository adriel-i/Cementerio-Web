<?php

require_once "../../class/Contribuyente.php";

// -> Recibo parametro
$dni = $_POST['dni'];

// -> Ejecuto funcion para traer dato
$contribuyente = Contribuyente::obtenerPorDNI($dni);

$nombre = "DATOS NO CARGADOS";
$id = 0;
$telefono = 0;
$domicilio = "";

if ($contribuyente !== NULL) {
    $nombre = $contribuyente->getNombre();
    $id = $contribuyente->getIdContribuyente();
    $telefono = $contribuyente->getTelefono();
    $domicilio = $contribuyente->getDomicilio();
}

echo ($nombre."-".$id."-".$telefono."-".$domicilio);

?>

