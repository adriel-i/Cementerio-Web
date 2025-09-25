<?php
// require_once "../../class/DocumentoExpediente.php";
// require_once "../../class/SQLServer.php";


// // Validar el parámetro
// if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
//     die("ID inválido");
// }

// $id = (int) $_GET['id'];

// // Crear instancia de objeto
// $documento = DocumentoExpediente::obtenerPorIdExpForm($id);

// if (!$documento) {
//     die("Archivo no encontrado.");
// }

// // Mostrar el archivo
// foreach ($documento as $doc) {
//     header("Content-Type: " . $doc->getTipo());
//     header("Content-Disposition: inline; filename=\"" . $doc->getNombreArchivo() . "\"");
//     echo $doc->getContenido();
// }

?>

<?php
require_once "../../class/DocumentoExpediente.php";

$idExpForm = $_GET['id']; // Pasás el ID del expediente por GET

$documentos = DocumentoExpediente::listarPorExpediente($idExpForm);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Documentos del expediente</title>
    <style>
        .card-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: flex-start;
        }

        .card {
            width: 250px;
            border: 1px solid #ccc;
            border-radius: 12px;
            padding: 15px;
            background-color: #f5f5f5;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }

        .card h3 {
            font-size: 18px;
            margin: 0 0 10px;
        }

        .card p {
            font-size: 14px;
            margin: 4px 0;
        }

        .card a {
            display: inline-block;
            margin-top: 10px;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
        }

        .card a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<h2>Documentos del expediente #<?= htmlspecialchars($idExpForm) ?></h2>

<div class="card-container">
    <?php foreach ($documentos as $doc): ?>
       <div class="card">
        <h3><?= htmlspecialchars($doc->getNombreArchivo()) ?></h3>
        <p><strong>Tipo:</strong> <?= htmlspecialchars($doc->getTipo()) ?></p>

        <a href="descargar_documento.php?id=<?= $doc->getId() ?>" download>Descargar</a>
    </div>
    <?php endforeach; ?>
</div>




</body>
</html>



