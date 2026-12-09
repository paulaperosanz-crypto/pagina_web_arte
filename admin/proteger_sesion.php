<?php
session_start();

$ahora = time();
$limiteInactividad = 30 * 60;
$limiteTotal = 60 * 60;

if (
    !isset($_SESSION['administradora_id'], $_SESSION['inicio_sesion'], $_SESSION['ultima_actividad'])
    || $ahora - $_SESSION['ultima_actividad'] >= $limiteInactividad
    || $ahora - $_SESSION['inicio_sesion'] >= $limiteTotal
) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

$_SESSION['ultima_actividad'] = $ahora;

?>