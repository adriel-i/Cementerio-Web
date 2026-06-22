<?php

require_once "../../class/Expediente.php";
require_once "../../class/Contribuyente.php";
require_once "../../class/ContribuyenteExpForm.php";


// -> Recibo parametro
$idExpediente = $_POST['idExpediente'];

// -> Ejecuto funcion para traer dato
$expediente = Expediente::obtenerPorId($idExpediente);

if ($expediente[0] !== NULL) {

    $respuesta = [
        "Contribuyente" => [],
        "Expediente" => []
    ];

    foreach ($expediente as $exp) {
        // CONTRIBUYENTE
        $respuesta["Contribuyente"][] = [
            "IdContribuyente" => $exp->Contribuyente->getIdContribuyente(),
            "Contribuyente" => $exp->Contribuyente->getNombre(),
            "NroDni" => $exp->Contribuyente->getNroDni(),
            "Domicilio" => $exp->Contribuyente->getDomicilio(),
            "Telefono" => $exp->Contribuyente->getTelefono()
        ];

        // EXPEDIENTE

        $fecha_string =  $exp->getFecFallecido();

        // Usa la validación para manejar cadenas vacías, NULL o '0000-00-00'
        $fecha_formateada = (!empty($fecha_string) && $fecha_string !== '0000-00-00')
            ? (new DateTime($fecha_string))->format('d/m/Y')
            : '';



        $respuesta["Expediente"][] = [
            "IdExpForm" => $exp->getIdExpForm(),
            "IdExpFormAnterior" => $exp->getIdExpFormAnterior(),
            "FecFallecido" => $fecha_formateada,
            "Confirmado" => $exp->getConfirmado()
        ];
    }

}






// Convertir a JSON y enviar
header('Content-Type: application/json');
echo json_encode($respuesta);
exit();

?>
