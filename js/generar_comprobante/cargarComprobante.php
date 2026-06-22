<?php
header('Content-Type: application/json; charset=UTF-8');
require_once "../../class/Expediente.php";
require_once "../../class/Contribuyente.php";
require_once "../../class/LocalizacionInhumado.php";
require_once "../../class/Cementerio.php";
require_once "../../class/ContribuyenteExpForm.php";

// -> Recibo parametro
$idExpediente = $_POST['idExpediente'];
// -> Ejecuto funcion para traer dato
$expediente = Expediente::obtenerDatosComprobante($idExpediente);

if ($expediente[0] !== NULL) {

    $respuesta = [
        "Contribuyente" => [],
        "Expediente" => [],
        "LocalizacionInhumado" => [],
        "Cementerio" => [],
        "ContribuyenteExpForm" => []
    ];

    foreach ($expediente as $exp) {
        
        $respuesta["Contribuyente"][] = [
            "IdContribuyente" => $exp->Contribuyente->getIdContribuyente(),
            "Contribuyente" => $exp->Contribuyente->getNombre(),
            "NroDni" => $exp->Contribuyente->getNroDni(),
            "Domicilio" => $exp->Contribuyente->getDomicilio(),
            "Telefono" => $exp->Contribuyente->getTelefono()
        ];


        $fecha_fall_str =  $exp->getFecExp();
        $fechaFallFormat = (!empty($fecha_fall_str) && $fecha_fall_str !== '0000-00-00')
        ? (new DateTime($fecha_fall_str))->format('d/m/Y') : '';

        $fecha_exp_str =  $exp->getFecExp();
        $fechaExpFormat = (!empty($fecha_exp_str) && $fecha_exp_str !== '0000-00-00')
        ? (new DateTime($fecha_exp_str))->format('d/m/Y') : '';

        $respuesta["Expediente"][] = [
            "IdExpForm" => $exp->getIdExpForm(),
            "FecFallecido" => $fechaFallFormat,
            "Letra" => $exp->getLetra(),
            "Numero" => $exp->getNumero(),
            "Anio" => $exp->getAnio(),
            "Expediente" => $exp->getExpediente(),
            "FechaExpediente" => $fechaExpFormat,
            "IdExpFormAnterior" => $exp->getIdExpFormAnterior()
        ];

        $respuesta["LocalizacionInhumado"][] = [
            "IdLocInhumado" => $exp->LocalizacionInhumado->getIdLocInhumado(),
            "Ciudad" => $exp->LocalizacionInhumado->getCiudad(),
            "Provincia" => $exp->LocalizacionInhumado->getProvincia(),
            "Tumba" => $exp->LocalizacionInhumado->getTumba(),
            "Nicho" => $exp->LocalizacionInhumado->getNicho(),
            "Parcela" => $exp->LocalizacionInhumado->getParcela(),
            "Lado" => $exp->LocalizacionInhumado->getLado(),
            "Fila" => $exp->LocalizacionInhumado->getFila(),
            "Sector" => $exp->LocalizacionInhumado->getSector(),
            "Solar" => $exp->LocalizacionInhumado->getSolar(),
            "Nichera" => $exp->LocalizacionInhumado->getNichera(),
            "Panteon" => $exp->LocalizacionInhumado->getPanteon(),
            "Libre" => $exp->LocalizacionInhumado->getLibre()
        ];

        $respuesta["Cementerio"][] = [
            "IdCementerio" => $exp->Cementerio->getIdCementerio(),
            "Nombre" => $exp->Cementerio->getNombre()
        ];

        $respuesta["ContribuyenteExpForm"][] = [
            "IdConExpForm" => $exp->ContribuyenteExpForm->getIdConExpForm(),
            "IdTipoCon" => $exp->ContribuyenteExpForm->getIdTipoCon()
        ];
    }
}

// var_dump($respuesta);
// exit();

// Convertir a JSON y enviar
if (!isset($respuesta)) {
    $respuesta = [
        "error" => true,
        "mensaje" => "No se encontraron datos para el expediente indicado."
    ];
}

function convertirUtf8Recursivo($array) {
    foreach ($array as $key => $value) {
        if (is_array($value)) {
            $array[$key] = convertirUtf8Recursivo($value);
        } elseif (is_string($value)) {
            if (!mb_check_encoding($value, 'UTF-8')) {
                $array[$key] = mb_convert_encoding($value, 'UTF-8', 'auto');
            }
        }
    }
    return $array;
}

$respuesta = convertirUtf8Recursivo($respuesta);
echo json_encode($respuesta, JSON_UNESCAPED_UNICODE);

exit();

?>
