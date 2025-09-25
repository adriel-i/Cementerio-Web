<?php
header('Content-Type: application/json; charset=UTF-8');
require_once "../../class/Liquidacion.php";
require_once "../../class/Contribuyente.php";
require_once "../../class/LocalizacionInhumado.php";
require_once "../../class/Cementerio.php";
require_once "../../class/ContribuyenteExpForm.php";

// -> Recibo parametro
$idExpediente = $_POST['idExp'];
$fechaExp = $_POST['fechaExp'];

// echo($fechaExp);

// exit();



// -> Ejecuto funcion para traer dato
$liquidacion = Liquidacion::obtenerPorIdExpediente($idExpediente, $fechaExp);

if ($liquidacion[0] !== null) {
    $respuesta = [
        "Liquidacion" => []
    ];

    foreach ($liquidacion as $liq) {
        $respuesta["Liquidacion"][] = [
            "idRegistro"    => $liq->getIdRegistro(),
            "Cuim"          => $liq->getcuim(),
            "Dni"           => $liq->getnro_doc(),
            "Contribuyente" => $liq->getnomraz(),
            "Importe"       => $liq->getmonto1v(),
            "Vencimiento"   => $liq->getprimerv()->format("d/m/Y"),
            "CodBar41"      => $liq->getcodbar41(),
            "CodBar42"      => $liq->getcodbar42(),
            "CodBar43"      => $liq->getcodbar43(),
            "CodBarF"       => $liq->getcodbarf(),
            "Usuario"       => $liq->getcodusuimprime(),
            "Fecha"         => $liq->getprimerv(),
            "CodigoObjeto"  => $liq->getcodigoobjeto(),
            "NroCuotra"     => $liq->getnrocuota(),
            "NroCaja"       => $liq->getnroparacaja(),
            "IdSubrubro"    => $liq->getSubRubro(),
            "Descripcion"   => $liq->getObservaciones()
        ];
    }
} else {
    $respuesta = [
        "error"   => true,
        "mensaje" => "No se encontraron datos para la liquidacion indicada."
    ];
}


// var_dump($respuesta);
// exit();

// Convertir a JSON y enviar
if (!isset($respuesta)) {
    $respuesta = [
        "error" => true,
        "mensaje" => "No se encontraron datos para la liquidacion indicada."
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