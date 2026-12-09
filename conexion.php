<?php

$host = getenv('WEB_ARTE_HOST') ?: '127.0.0.1';
$puerto = getenv('WEB_ARTE_PUERTO') ?: '3306';
$baseDeDatos = getenv('WEB_ARTE_BD') ?: 'web_arte';

$conexion = new PDO(
    "mysql:host={$host};port={$puerto};dbname={$baseDeDatos};charset=utf8mb4",
    getenv('WEB_ARTE_USUARIO'),
    getenv('WEB_ARTE_CLAVE')
);

