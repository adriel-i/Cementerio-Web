<?php

require_once "../../class/Contribuyente.php";
require_once "../../class/TipoContribuyenteExpForm.php";
require_once "../../class/ContribuyenteDomicilio.php";
require_once "../../class/Calle.php";
require_once "../../class/Barrio.php";
require_once "../../class/Provincia.php";

// -> Recibo parametro
$dni = $_POST['dni'];

// -> Ejecuto funcion para traer dato
$contribuyente = Contribuyente::obtenerPorDNI($dni);
$domicilio = null;

if ($contribuyente !== null) {
    $domicilio = ContribuyenteDomicilio::obtenerPorIdContribuyente($contribuyente->getIdContribuyente());
}

$calle = new Calle;
$barrio = new Barrio;
$provincia = new Provincia;

$respuesta = [
    "Contribuyente" => [],
    "Domicilio" => []
];

if ($contribuyente !== null && !is_null($contribuyente->getIdContribuyente())) {
    $respuesta["Contribuyente"][] = [
        "IdContribuyente" => $contribuyente->getIdContribuyente(),
        "Contribuyente" => $contribuyente->getNombre(),
        "NroDni" => $contribuyente->getNroDni(),
        "Domicilio" => $contribuyente->getDomicilio(),
        "Telefono" => $contribuyente->getTelefono()
    ];
} else {
    $respuesta["Contribuyente"][] = [
        "MENSAJE" => "El contribuyente no se encuentra cargado"
    ];
}

if ($domicilio !== null && !is_null($domicilio->getId())) {
    $respuesta["Domicilio"][] = [
        "Id" => $domicilio->getId(),
        "Domicilio" => $domicilio->getDomicilio(),
        "Altura" => $domicilio->getAltura(),
        "Calle" => trim($domicilio->getCalle() ? $domicilio->getCalle()->getDetalle() : ""),
        "Barrio" => trim($domicilio->getBarrio() ? $domicilio->getBarrio()->getDetalle() : ""),
        "Provincia" => trim($domicilio->getProvincia() ? $domicilio->getProvincia()->getProvincia() : "")
    ];
} else {
    $respuesta["Domicilio"][] = [
        "MENSAJE" => "El domicilio no se encuentra cargado"
    ];
}


// Convertir a JSON y enviar
header('Content-Type: application/json');
echo json_encode($respuesta);
exit();

?>
