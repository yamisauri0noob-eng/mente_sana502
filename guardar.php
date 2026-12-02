<?php
declare(strict_types=1);

/**
 * Sirve para validar los datos del formulario y guardar el registro emocional en la base de datos.
 * Autora: Heydi Yamilet Ramírez Gallardo del 502 de programacion
 *
 * @param string $token Token de seguridad enviado desde el formulario
 * @param string $emocionSaludMental Emocion elegida por el usuario
 * @param int $intensidad Nivel de intensidad de una emocion
 */

session_start(); // Inicia la sesion para revisar el token
require_once __DIR__ . "/conexion.php"; // Conecta con la base de datos

// Revisa que los datos lleguen por POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$token = $_POST["token"] ?? ""; // Guarda el token recibido

// Comprueba que el token sea valido
if (
    !isset($_SESSION["token"]) ||
    !is_string($_SESSION["token"]) ||
    !hash_equals($_SESSION["token"], $token)
) {
    http_response_code(403);
    exit("Solicitud no válida. Regresa a la página principal.");
}

$emocionesPermitidas = [ // Lista de emociones validas
    "Feliz",
    "Tranquilo/a",
    "Triste",
    "Estresado/a",
    "Preocupado/a",
    "Enojado/a",
];

$emocionSaludMental = $_POST["emocion"] ?? ""; // Guarda la emocion seleccionada
$intensidad = filter_var( // Convierte y valida la intensidad como numero entero
    $_POST["intensidad"] ?? null,
    FILTER_VALIDATE_INT
);

// Revisa que la emocion este en la lista permitida
if (!in_array($emocionSaludMental, $emocionesPermitidas, true)) {
    exit("Selecciona una emoción válida.");
}

// Revisa que la intensidad sea un numero del 1 al 5
if ($intensidad === false || $intensidad < 1 || $intensidad > 5) {
    exit("La intensidad debe estar entre 1 y 5.");
}

try {
    // Prepara y guarda el registro en la tabla emociones
    $sql = "INSERT INTO emociones (emocion, intensidad) VALUES (:emocion, :intensidad)";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([
        ":emocion" => $emocionSaludMental,
        ":intensidad" => $intensidad,
    ]);

    header("Location: index.php?registro=exito#emociones");
    exit;
} catch (PDOException $error) { // Captura el error si falla al guardar
    error_log($error->getMessage());
    http_response_code(500);
    exit("No se pudo guardar el registro. Inténtalo nuevamente.");
}