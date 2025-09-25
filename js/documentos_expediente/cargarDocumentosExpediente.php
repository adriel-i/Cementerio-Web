<?php

require_once "../../class/DocumentoExpediente.php";

// Recibir parámetro
$idExpediente = $_POST['idExpediente'] ?? null;

$respuesta = [
    "DocExp" => []
];

if ($idExpediente) {
    // Ejecutar función
    $docExp = DocumentoExpediente::listarPorExpediente($idExpediente);

    if (!empty($docExp)) {
        foreach ($docExp as $doc) {
            $respuesta["DocExp"][] = [
                "IdDocExp" => $doc->getIdDocExp(),
                "NombreArchivo" => $doc->getNombreArchivo(),
                "Tipo" => $doc->getTipo(),
                // "Contenido" => $doc->getContenido() 
                "Contenido" => base64_encode($doc->getContenido()) // Opcional: si es binario
            ];
        }
    }
}

// Enviar respuesta JSON
header('Content-Type: application/json');
echo json_encode($respuesta);
exit();
?>
