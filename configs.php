<?php

setlocale(LC_TIME, "es_ES.UTF-8"); // Configura el idioma a español

define('BASE_PATH', __DIR__ . '/');

// DEFINIMOS CONSTANTES 
const ERROR_LOGIN_CODE = 1;
const ERROR_LOGIN_MENSAJE = "Login Incorrecto. Intente nuevamente";

// MENSAJE DE ERROR DE ACCESO
const MENSAJE_CODE = 20;
const MENSAJE_NECESITA_LOGIN = "Acceso denegado. Necesita loguearse.";

// ARRAY DE TRADUCCION
$meses = [
    "January" => "Enero",
    "February" => "Febrero",
    "March" => "Marzo",
    "April" => "Abril",
    "May" => "Mayo",
    "June" => "Junio",
    "July" => "Julio",
    "August" => "Agosto",
    "September" => "Septiembre",
    "October" => "Octubre",
    "November" => "Noviembre",
    "December" => "Diciembre"
];


?>