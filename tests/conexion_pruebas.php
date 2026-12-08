<?php

$servidor = getenv('DB_HOST') ?: '127.0.0.1';
$puerto = getenv('DB_PORT') ?: '3306';
$baseDatos = getenv('DB_NAME') ?: 'inventariopruebas';
$usuario = getenv('DB_USER') ?: 'root';

$contrasena = getenv('DB_PASSWORD');

if ($contrasena === false) {
    $contrasena = '';
}

$conexion = new PDO(
    "mysql:host=$servidor;port=$puerto;dbname=$baseDatos;charset=utf8mb4",
    $usuario,
    $contrasena,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);
