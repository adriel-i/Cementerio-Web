<?php
require_once "../../class/DocumentoExpediente.php";

$id = $_GET['id'];

$doc = DocumentoExpediente::obtenerPorId($id);

if ($doc) {
    header("Content-Type: application/octet-stream");
    header("Content-Disposition: attachment; filename=\"" . $doc
?>