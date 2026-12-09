<?php
session_start();

$tokenEnviado = $_POST['token_salida'] ?? '';

if (
    $_SERVER['REQUEST_METHOD'] !== 'POST'
    || !isset($_SESSION['token_salida'])
    || !is_string($tokenEnviado)
    || !hash_equals($_SESSION['token_salida'], $tokenEnviado)
) {
    http_response_code(403);
    exit('Petición no válida.');
}

$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;